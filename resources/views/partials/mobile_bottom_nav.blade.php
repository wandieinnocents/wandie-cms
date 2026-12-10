{{--
    App-like bottom tab bar for phones/tablets. Hidden on desktop widths via CSS
    (see the style block below), shown fixed to the bottom on every page that
    includes this partial. Items are gated behind the same module + permission
    checks used everywhere else in the sidebar, so a tab never links somewhere
    the current user can't actually use.

    Layout is a few tabs, then "Actions", which opens a bottom sheet with
    less-frequent shortcuts instead of crowding the bar with more icons.
--}}
@php
    $leftItems = [];
    $rightItems = [];

    if (Auth::user()->can('admin-dashboard-list')) {
        $leftItems[] = ['route' => 'dashboard.index', 'label' => 'Dashboard', 'icon' => 'home'];
    }

    if (Auth::user()->can('client-create')) {
        $rightItems[] = ['route' => 'clients.create', 'label' => 'Client', 'icon' => 'user-plus'];
    }

    // Less-frequent shortcuts, tucked behind "Actions" instead of taking a
    // permanent slot on the bar. Each is still gated the same way.
    $moreActions = [];
    if (Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin')) {
        $moreActions[] = ['route' => 'menu.administration', 'label' => 'Administration', 'icon' => 'sidebar'];
    }
    if (Auth::user()->can('supplier-create')) {
        $moreActions[] = ['route' => 'suppliers.create', 'label' => 'Add Supplier', 'icon' => 'truck'];
    }
    if (is_module_active(10) && Auth::user()->can('purchase-create')) {
        $moreActions[] = ['route' => 'purchases.create', 'label' => 'New Purchase', 'icon' => 'shopping-bag'];
    }

    $hasAnyItem = count($leftItems) > 0 || count($rightItems) > 0 || count($moreActions) > 0;
@endphp

@if ($hasAnyItem)
    <nav class="mobile-bottom-nav" aria-label="Mobile navigation">
        @foreach ($leftItems as $item)
            <a href="{{ route($item['route']) }}"
                class="mobile-bottom-nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                <i data-feather="{{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach


        @foreach ($rightItems as $item)
            <a href="{{ route($item['route']) }}"
                class="mobile-bottom-nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                <i data-feather="{{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        @if (count($moreActions) > 0)
            <button type="button" class="mobile-bottom-nav-item" id="mobileActionsTrigger"
                aria-controls="mobileActionsSheet" aria-expanded="false">
                <i data-feather="more-horizontal"></i>
                <span>Actions</span>
            </button>
        @endif
    </nav>

    @if (count($moreActions) > 0)
        {{-- Deliberately not a Bootstrap Offcanvas — something elsewhere on
             this page was swallowing its dismiss click before it reached
             document, so open/close here is plain, self-contained JS with no
             dependency on Bootstrap's component/event-delegation at all. --}}
        <div class="mobile-actions-backdrop" id="mobileActionsBackdrop"></div>
        <div class="mobile-actions-sheet" id="mobileActionsSheet" role="dialog" aria-modal="true"
            aria-labelledby="mobileActionsSheetLabel">
            <div class="mobile-actions-header">
                <h5 class="mobile-actions-title" id="mobileActionsSheetLabel">Quick Actions</h5>
                <button type="button" class="mobile-actions-close" id="mobileActionsCloseBtn" aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="mobile-actions-body">
                <div class="mobile-actions-grid">
                    @foreach ($moreActions as $action)
                        <a href="{{ route($action['route']) }}" class="mobile-action-item">
                            <span class="mobile-action-icon"><i data-feather="{{ $action['icon'] }}"></i></span>
                            <span>{{ $action['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endif

<style>
    .mobile-bottom-nav,
    .mobile-actions-backdrop,
    .mobile-actions-sheet {
        display: none;
    }

    {{--
        (hover: none) and (pointer: coarse) catches phones and Android
        tablets directly, in either orientation. It does NOT reliably catch
        iPads: since iPadOS 13, Safari presents itself like a desktop browser
        by default and can report pointer: fine / hover: hover even though
        the device is touch-only. The width clause is the real fallback that
        makes tablets work — sized to 1366px so it still covers an iPad Pro
        12.9" in landscape, the widest common tablet.
    --}}
    @media (hover: none) and (pointer: coarse), (max-width: 1366px) {
        .mobile-bottom-nav {
            display: flex;
            align-items: flex-end;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            overflow: visible;
            background: linear-gradient(180deg, #16324a 0%, #102033 100%);
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 18px 18px 0 0;
            box-shadow: 0 -4px 16px rgba(9, 17, 28, 0.35);
            padding-bottom: env(safe-area-inset-bottom, 0);
        }

        body {
            padding-bottom: calc(58px + env(safe-area-inset-bottom, 0));
        }

        .mobile-bottom-nav-item {
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            padding: 7px 2px 5px;
            font-size: 0.68rem;
            font-weight: 600;
            line-height: 1.1;
            color: #8eb0c8;
            text-decoration: none;
            text-align: center;
            background: none;
            border: none;
            transition: color 0.15s ease;
        }

        .mobile-bottom-nav-item svg {
            width: 20px;
            height: 20px;
            stroke-width: 2;
        }

        .mobile-bottom-nav-item:active {
            color: #eef5fb;
        }

        .mobile-bottom-nav-item.active {
            color: #00c194;
        }

        .mobile-bottom-nav-item.active svg {
            filter: drop-shadow(0 0 6px rgba(0, 193, 148, 0.45));
        }

        .mobile-actions-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 1044;
            background: rgba(9, 17, 28, 0.55);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .mobile-actions-backdrop.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .mobile-actions-sheet {
            display: block;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1045;
            max-height: 80vh;
            overflow-y: auto;
            background: #16324a;
            color: #eef5fb;
            border-radius: 18px 18px 0 0;
            box-shadow: 0 -8px 24px rgba(9, 17, 28, 0.45);
            padding-bottom: env(safe-area-inset-bottom, 0);
            transform: translateY(100%);
            transition: transform 0.25s ease;
        }

        .mobile-actions-sheet.is-open {
            transform: translateY(0);
        }

        .mobile-actions-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .mobile-actions-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #eef5fb;
        }

        .mobile-actions-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex: 0 0 auto;
            border: none;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            color: #eef5fb;
            padding: 0;
            transition: background 0.15s ease;
        }

        .mobile-actions-close svg {
            width: 18px;
            height: 18px;
            stroke-width: 2.3;
        }

        .mobile-actions-close:active,
        .mobile-actions-close:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .mobile-actions-body {
            padding: 0 18px;
        }

        .mobile-actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            padding: 6px 0 18px;
        }

        .mobile-action-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            text-align: center;
            font-size: 0.75rem;
            font-weight: 600;
            color: #d7e8f5;
            text-decoration: none;
        }

        .mobile-action-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
        }

        .mobile-action-icon svg {
            width: 22px;
            height: 22px;
            color: #00c194;
            stroke: #00c194;
            stroke-width: 2;
        }
    }
</style>

<script>
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // Plain, self-contained open/close — no Bootstrap component, no
    // delegated document-level listener for something else on the page to
    // intercept. Each handler is bound directly to the element it belongs to.
    (function () {
        var trigger = document.getElementById('mobileActionsTrigger');
        var closeBtn = document.getElementById('mobileActionsCloseBtn');
        var backdrop = document.getElementById('mobileActionsBackdrop');
        var sheet = document.getElementById('mobileActionsSheet');
        if (!trigger || !sheet || !backdrop) {
            return;
        }

        function openSheet() {
            sheet.classList.add('is-open');
            backdrop.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeSheet() {
            sheet.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        trigger.addEventListener('click', openSheet);
        backdrop.addEventListener('click', closeSheet);
        if (closeBtn) {
            closeBtn.addEventListener('click', closeSheet);
        }
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sheet.classList.contains('is-open')) {
                closeSheet();
            }
        });
    })();
</script>
