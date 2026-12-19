@php
    $isHome = request()->routeIs('home');
    $account = Auth::user();
    $cartCount = array_sum(session('cart', []));
    $productLinks = [
        'store.desktops' => 'Desktops',
        'store.laptops' => 'Laptops',
        'store.accessories' => 'Accessories',
    ];
    $otherLinks = [
        'store.top-selling' => 'Top Selling',
        'buildpc.customer' => 'Build PC',
        'store.special-offers' => 'Special offers',
    ];
    $staffLinks = [
        ['inventory.manage', 'inventory.index', 'Inventory'],
        ['stock_in.manage', 'stock-in.index', 'Stock In'],
        ['sales.create', 'pos.index', 'POS'],
        ['quotations.manage', 'quotation.index', 'Quotations'],
        ['builds.manage', 'buildpc.index', 'Build PC'],
        ['customers.manage', 'customers.index', 'Customers'],
        ['suppliers.manage', 'suppliers.index', 'Suppliers'],
        ['warranty.verify', 'warranty.index', 'Warranty & Service'],
        ['expenses.manage', 'expenses.index', 'Expenses'],
        ['reports.view', 'reports.index', 'Reports'],
        ['staff.directory', 'employees.index', 'Staff Directory'],
    ];
@endphp

<a href="#main-content" class="store-skip-link">Skip to content</a>

<header class="store-header">
    @unless ($account?->isEmployee())
        <div class="store-utility">
            <div class="store-container store-utility-inner">
                <span><x-store.icon name="pin" /> Davao City, Philippines</span>
                <a href="tel:{{ config('store.phone') }}"><x-store.icon name="phone" /> {{ config('store.phone') }}</a>
            </div>
        </div>

        <div class="store-container store-header-inner">
            <a href="{{ route('home') }}" class="store-brand-link" aria-label="Computer Boss Davao home">
                <x-application-logo />
            </a>

            <nav aria-label="{{ $isHome ? 'Product navigation' : 'Primary navigation' }}" class="app-desktop-navigation store-navigation">
                @unless ($isHome)
                    <a href="{{ route('home') }}" class="store-nav-link">Store</a>
                @endunless

                @foreach ($productLinks as $routeName => $label)
                    <a href="{{ route($routeName) }}" class="store-nav-link" @if (request()->routeIs($routeName)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach

                <details class="store-disclosure" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                    <summary @class(['store-nav-link', 'store-nav-active' => request()->routeIs('store.categories', 'store.category')])>Categories <x-store.icon name="chevron-down" /></summary>
                    <div class="store-menu store-category-menu">
                        <a href="{{ route('store.categories') }}" @if (request()->routeIs('store.categories')) aria-current="page" @endif>All categories</a>
                        @foreach ($navigationCategories as $category)
                            <a href="{{ route('store.category', ['categorySlug' => $category->slug]) }}"
                               @if (request()->routeIs('store.category') && request()->route('categorySlug') === $category->slug) aria-current="page" @endif>{{ $category->name }}</a>
                        @endforeach
                    </div>
                </details>

                @foreach ($otherLinks as $routeName => $label)
                    <a href="{{ route($routeName) }}"
                       @class(['store-nav-link', 'store-nav-offer' => $routeName === 'store.special-offers'])
                       @if (request()->routeIs($routeName) || ($routeName === 'buildpc.customer' && request()->routeIs('buildpc.customer.*'))) aria-current="page" @endif>{{ $label }}</a>
                @endforeach

                @auth
                    <a href="{{ route('dashboard') }}" class="store-nav-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif>{{ $account->canManageOrders() ? 'Dashboard' : 'My Orders' }}</a>
                @endauth
            </nav>

            <div class="store-header-actions">
                @if (($account && ! $account->canManageOrders()) || $cartCount > 0)
                    <a href="{{ route('cart.index') }}" class="store-cart-link"
                       aria-label="Shopping cart, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}"
                       @if (request()->routeIs('cart.*', 'checkout.*')) aria-current="page" @endif>
                        <x-store.icon name="cart" />
                        <span>{{ $cartCount }}</span>
                    </a>
                @endif

                @guest
                    <a href="{{ route('login') }}" class="store-sign-in">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="store-register">Register</a>
                    @endif
                @else
                    <details class="store-disclosure" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                        <summary class="store-account-trigger" aria-label="Account for {{ $account->name }}">
                            <x-store.icon name="user" />
                            <span>{{ $account->name }}</span>
                            <x-store.icon name="chevron-down" />
                        </summary>
                        <div class="store-menu store-account-menu">
                            <a href="{{ route('profile.edit') }}">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Log Out</button>
                            </form>
                        </div>
                    </details>
                @endguest
            </div>
        </div>
    @endunless

    @if ($account?->isEmployee())
        <nav aria-label="Back office" class="store-staff-navigation store-staff-navigation-single">
            <div class="store-container store-staff-links">
                @if ($account->isAdmin())
                    <span class="store-brand-link" role="img" aria-label="Computer Boss Davao">
                        <x-application-logo />
                    </span>
                @else
                    <a href="{{ route('home') }}" class="store-brand-link" aria-label="Computer Boss Davao home">
                        <x-application-logo />
                    </a>
                @endif
                <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                @foreach ($staffLinks as [$permission, $routeName, $label])
                    @if ($permission === 'staff.directory' ? $account->is_active && $account->isEmployee() : $account->hasPermission($permission))
                        <a href="{{ route($routeName) }}" @if (request()->routeIs(Str::before($routeName, '.').'.*') && ! request()->routeIs('buildpc.customer*')) aria-current="true" @endif>{{ $label }}</a>
                    @endif
                @endforeach
                <details class="store-disclosure store-staff-account" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                    <summary class="store-account-trigger" aria-label="Account for {{ $account->name }}">
                        <x-store.icon name="user" />
                        <span>{{ $account->name }}</span>
                        <x-store.icon name="chevron-down" />
                    </summary>
                    <div class="store-menu store-account-menu">
                        <a href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Log Out</button>
                        </form>
                    </div>
                </details>
            </div>
        </nav>
    @endif
</header>
