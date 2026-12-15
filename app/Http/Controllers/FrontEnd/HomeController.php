<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Website\Configuration\WebsiteSettingsService;
use Illuminate\Http\Request;

/**
 * The only pages a client site shows itself. The real website is a separate
 * front-end that reads the API (/api/v1); these are its placeholder page and the
 * page customers land on after paying when the order has no return_url.
 */
class HomeController extends Controller
{
    public function index(Request $request, WebsiteSettingsService $settings)
    {
        return view('site.landing', [
            'siteName' => tenant('name') ?: config('app.name'),
            'tagline' => $settings->profile()->company_tagline, // Website Settings > Tagline
            'websiteUrl' => $this->websiteUrl($request),
        ]);
    }

    public function thankYou(Request $request)
    {
        $status = $request->query('payment');
        $order = $request->query('order');

        return view('site.thank-you', [
            'siteName' => tenant('name') ?: config('app.name'),
            'websiteUrl' => $this->websiteUrl($request),
            'status' => in_array($status, [PaymentGateway::PAID, PaymentGateway::FAILED], true) ? $status : PaymentGateway::PENDING,
            'order' => is_string($order) && preg_match('/^[A-Za-z0-9\-]{1,40}$/', $order) ? $order : null,
        ]);
    }

    /** The client's front-end, or null when none is set (or it is this very address). */
    private function websiteUrl(Request $request): ?string
    {
        $url = (string) tenant('frontend_url');
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return preg_match('#^https?://#i', $url) && $host !== strtolower($request->getHost()) ? $url : null;
    }
}
