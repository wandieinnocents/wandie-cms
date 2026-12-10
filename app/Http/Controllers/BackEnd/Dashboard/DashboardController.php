<?php

namespace App\Http\Controllers\BackEnd\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\Product;
use App\Models\VolunteerApplication;
use App\Services\Modules\WebsiteModules;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Admin dashboard: cards, charts and lists built only from the modules the
 * signed-in user can reach (module ticked on Activate Modules + list permission),
 * the same rule as the sidebar. Anything the user cannot see is simply not
 * built, and the view closes the gaps so the layout stays tidy.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $modules = app(WebsiteModules::class);
        $all = $modules->all();
        $can = fn (string $key) => isset($all[$key]) && $modules->canAccess($all[$key], $user);
        $route = fn (string $key) => route($all[$key]['route']);

        $canInventory = is_module_active(10) && ($user->hasRole('Super Admin') || $user->can('product-list'));

        $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $monthLabels = $months->map(fn (Carbon $m) => $m->format('M Y'))->all();

        $cards = [];
        $charts = [];
        $lists = [];

        // ---------------- Cards ----------------
        if ($can('contact_inquiries')) {
            $cards[] = $this->card('New inquiries', ContactInquiry::where('status', 'new')->count(), 'mail', 'cyan', $route('contact_inquiries'));
        }
        if ($can('volunteer_applications')) {
            $cards[] = $this->card('Volunteer applications', VolunteerApplication::where('status', 'new')->count(), 'user-check', 'success', $route('volunteer_applications'));
        }
        if ($can('events')) {
            $cards[] = $this->card('Upcoming events', Event::where('is_active', true)->where('start_at', '>=', now())->count(), 'calendar', 'navy', $route('events'));
        }
        if ($can('blogs')) {
            $cards[] = $this->card('Blog posts', Blog::where('is_active', true)->where('status', 'published')->count(), 'edit', 'purple', $route('blogs'));
        }
        if ($can('programs')) {
            $cards[] = $this->card('Programs', \App\Models\Program::where('is_active', true)->count(), 'layers', 'info', $route('programs'));
        }
        if ($can('projects')) {
            $cards[] = $this->card('Projects', \App\Models\WebsiteProject::where('is_active', true)->count(), 'briefcase', 'teal', $route('projects'));
        }
        if ($can('team_members')) {
            $cards[] = $this->card('Team members', \App\Models\TeamMember::where('is_active', true)->count(), 'users', 'navy', $route('team_members'));
        }
        if ($can('partners')) {
            $cards[] = $this->card('Partners', \App\Models\Partner::where('is_active', true)->count(), 'link', 'info', $route('partners'));
        }

        $inventoryCards = [];
        if ($canInventory) {
            $physical = Product::where('product_type', '!=', 'service');
            $low = (clone $physical)->where('product_stock_quantity', '>', 0)->whereColumn('product_stock_quantity', '<', 'product_stock_alert')->count();
            $out = (clone $physical)->where('product_stock_quantity', '<=', 0)->count();
            $total = (clone $physical)->count();

            $inventoryCards[] = $this->card('Products', Product::count(), 'package', 'teal', route('products.index'));
            $inventoryCards[] = $this->card('Running low', $low, 'alert-triangle', 'warning', route('products.running_out_of_stock'));
            $inventoryCards[] = $this->card('Out of stock', $out, 'x-octagon', 'danger', route('products.out_of_stock'));

            if ($total > 0) {
                $charts['stock_health'] = [
                    'title' => 'Stock health',
                    'subtitle' => 'Physical products by stock level',
                    'type' => 'donut',
                    'labels' => ['In stock', 'Running low', 'Out of stock'],
                    'values' => [max(0, $total - $low - $out), $low, $out],
                    'colors' => ['#0ca30c', '#fab219', '#d03b3b'],
                ];
            }

            $byCategory = Product::query()
                ->selectRaw('product_category_id, count(*) as total')
                ->groupBy('product_category_id')
                ->orderByDesc('total')
                ->with('product_category:id,product_category_name')
                ->get();
            if ($byCategory->isNotEmpty()) {
                $top = $byCategory->take(7);
                $labels = $top->map(fn ($row) => trim((string) ($row->product_category->product_category_name ?? 'Uncategorised')))->all();
                $values = $top->pluck('total')->map(fn ($v) => (int) $v)->all();
                if ($byCategory->count() > 7) {
                    $labels[] = 'Other';
                    $values[] = (int) $byCategory->slice(7)->sum('total');
                }
                $charts['product_categories'] = [
                    'title' => 'Products by category',
                    'subtitle' => 'Largest categories',
                    'type' => 'hbar',
                    'labels' => $labels,
                    'values' => $values,
                    'series' => 'Products',
                ];
            }
        }

        // ---------------- Engagement over time (line) ----------------
        $engagement = [];
        if ($can('contact_inquiries')) {
            $engagement[] = ['name' => 'Contact inquiries', 'data' => $this->perMonth(ContactInquiry::query(), 'created_at', $months), 'color' => '#2a78d6'];
        }
        if ($can('volunteer_applications')) {
            $engagement[] = ['name' => 'Volunteer applications', 'data' => $this->perMonth(VolunteerApplication::query(), 'created_at', $months), 'color' => '#eb6834'];
        }
        if ($engagement) {
            $charts['engagement'] = [
                'title' => 'Engagement',
                'subtitle' => 'Messages received each month, last 12 months',
                'type' => 'line',
                'labels' => $monthLabels,
                'series' => $engagement,
            ];
        }

        // ---------------- Status breakdowns (donut) ----------------
        if ($can('contact_inquiries')) {
            $charts['inquiry_status'] = $this->statusDonut('Inquiries by status', 'Where each message is in follow-up',
                ContactInquiry::query(), ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'closed' => 'Closed']);
        }
        if ($can('volunteer_applications')) {
            $charts['volunteer_status'] = $this->statusDonut('Volunteer applications', 'By review status',
                VolunteerApplication::query(), ['new' => 'New', 'reviewing' => 'Reviewing', 'accepted' => 'Accepted', 'declined' => 'Declined']);
        }

        // ---------------- Publishing activity (column) ----------------
        $publishing = [];
        $recent = $months->slice(-6)->values();
        if ($can('blogs')) {
            $publishing[] = ['name' => 'Blog posts', 'data' => $this->perMonth(Blog::where('status', 'published'), 'published_at', $recent), 'color' => '#2a78d6'];
        }
        if ($can('events')) {
            $publishing[] = ['name' => 'Events', 'data' => $this->perMonth(Event::query(), 'start_at', $recent), 'color' => '#eb6834'];
        }
        if ($publishing) {
            $charts['publishing'] = [
                'title' => 'Publishing activity',
                'subtitle' => 'Blog posts published and events held, last 6 months',
                'type' => 'column',
                'labels' => $recent->map(fn (Carbon $m) => $m->format('M Y'))->all(),
                'series' => $publishing,
            ];
        }

        // ---------------- Blog posts by category (pie) ----------------
        if ($can('blogs')) {
            $byCategory = Blog::query()->selectRaw('blog_category_id, count(*) as total')->groupBy('blog_category_id')
                ->orderByDesc('total')->with('category:id,name')->get();
            if ($byCategory->isNotEmpty()) {
                $top = $byCategory->take(5);
                $labels = $top->map(fn ($row) => $row->category->name ?? 'Uncategorised')->all();
                $values = $top->pluck('total')->map(fn ($v) => (int) $v)->all();
                $colors = array_slice(['#2a78d6', '#eb6834', '#1baf7a', '#eda100', '#e87ba4'], 0, count($labels));
                if ($byCategory->count() > 5) {
                    $labels[] = 'Other';
                    $values[] = (int) $byCategory->slice(5)->sum('total');
                    $colors[] = '#a3a29c';
                }
                $charts['blog_categories'] = [
                    'title' => 'Blog posts by category',
                    'subtitle' => 'Share of all posts',
                    'type' => 'pie',
                    'labels' => $labels,
                    'values' => $values,
                    'colors' => $colors,
                ];
            }
        }

        // ---------------- Lists ----------------
        if ($can('contact_inquiries')) {
            $lists['inquiries'] = [
                'title' => 'Latest inquiries',
                'route' => $route('contact_inquiries'),
                'items' => ContactInquiry::latest()->take(5)->get()->map(fn ($i) => [
                    'title' => $i->subject ?: 'Message from '.$i->name,
                    'meta' => $i->name.' · '.optional($i->created_at)->diffForHumans(),
                    'badge' => ucfirst((string) $i->status),
                    'badgeTone' => $i->status === 'new' ? 'primary' : 'secondary',
                    'url' => route('cms.contact_inquiries.show', $i->id),
                ])->all(),
                'empty' => 'No messages yet.',
            ];
        }
        if ($can('events')) {
            $lists['events'] = [
                'title' => 'Upcoming events',
                'route' => $route('events'),
                'items' => Event::where('start_at', '>=', now())->orderBy('start_at')->take(5)->get()->map(fn ($e) => [
                    'title' => $e->title,
                    'meta' => optional($e->start_at)->format('D d M Y, H:i').($e->venue ? ' · '.$e->venue : ''),
                    'badge' => $e->is_active ? 'Published' : 'Hidden',
                    'badgeTone' => $e->is_active ? 'success' : 'secondary',
                    'url' => route('cms.events.show', $e->id),
                ])->all(),
                'empty' => 'No upcoming events.',
            ];
        }

        $charts = array_filter($charts);

        return view('backend.pages_backend.dashboard2.index', compact('cards', 'inventoryCards', 'charts', 'lists'));
    }

    private function card(string $label, int $value, string $icon, string $tone, string $route): array
    {
        return compact('label', 'value', 'icon', 'tone', 'route');
    }

    /** Count rows per month for the given months (oldest first), grouped in PHP so it works on any database. */
    private function perMonth($query, string $column, Collection $months): array
    {
        $counts = (clone $query)
            ->whereNotNull($column)
            ->where($column, '>=', $months->first())
            ->where($column, '<', $months->last()->copy()->addMonth())
            ->pluck($column)
            ->countBy(fn ($date) => Carbon::parse($date)->format('Y-m'));

        return $months->map(fn (Carbon $m) => (int) ($counts[$m->format('Y-m')] ?? 0))->all();
    }

    private function statusDonut(string $title, string $subtitle, $query, array $statuses): ?array
    {
        $counts = (clone $query)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        if ((int) $counts->sum() === 0) {
            return null;
        }

        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'type' => 'donut',
            'labels' => array_values($statuses),
            'values' => array_map(fn ($key) => (int) ($counts[$key] ?? 0), array_keys($statuses)),
            'colors' => array_slice(['#2a78d6', '#eb6834', '#1baf7a', '#eda100'], 0, count($statuses)),
        ];
    }
}
