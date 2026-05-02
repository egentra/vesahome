@php
    $productsOpen = request()->routeIs([
        'admin.products.*',
        'admin.product-comments.*',
    ]);

    $catalogOpen = request()->routeIs([
        'admin.categories.*',
        'admin.size-packages.*',
        'admin.brands.*',
        'admin.collections.*',
    ]);

    $marketingOpen = request()->routeIs([
        'admin.banners.*',
        'admin.coupons.*',
        'admin.pages.*',
    ]);
@endphp
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ asset('admin/dist/assets/img/VesaHome.png') }}" alt="VesaHome Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">VesaHome</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->


    <div class="sidebar-wrapper">
        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- PRODUCTS --}}
                <li class="nav-item {{ $productsOpen ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $productsOpen ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag"></i>
                        <p>
                            Ürünler
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}"
                                class="nav-link {{ request()->routeIs('admin.products.*') && ! request()->routeIs('admin.products.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Ürünler (liste)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.products.create') }}"
                                class="nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Yeni ürün</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.product-comments.index') }}"
                                class="nav-link {{ request()->routeIs('admin.product-comments.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Ürün yorumları</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- CATALOG / DEFINITIONS --}}
                <li class="nav-item {{ $catalogOpen ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $catalogOpen ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>
                            Katalog
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}"
                                class="nav-link {{ request()->routeIs('admin.categories.*') && ! request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Kategoriler (liste)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.categories.create') }}"
                                class="nav-link {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Yeni kategori</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.size-packages.index') }}"
                                class="nav-link {{ request()->routeIs('admin.size-packages.*') && ! request()->routeIs('admin.size-packages.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Ölçü paketleri (liste)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.size-packages.create') }}"
                                class="nav-link {{ request()->routeIs('admin.size-packages.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Yeni ölçü paketi</p>
                            </a>
                        </li>

                        <li class="nav-item mt-2">
                            <span class="nav-link text-uppercase small opacity-75">
                                Marka & Koleksiyon
                            </span>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.brands.index') }}"
                                class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Markalar</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.collections.index') }}"
                                class="nav-link {{ request()->routeIs('admin.collections.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Koleksiyonlar</p>
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- MARKETING --}}
                <li class="nav-item {{ $marketingOpen ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $marketingOpen ? 'active' : '' }}">
                        <i class="nav-icon bi bi-megaphone"></i>
                        <p>
                            Pazarlama
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.pages.index') }}"
                                class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Sayfalar</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.banners.index') }}"
                                class="nav-link {{ request()->routeIs('admin.banners.*') && ! request()->routeIs('admin.banners.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Bannerlar (liste)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.banners.create') }}"
                                class="nav-link {{ request()->routeIs('admin.banners.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Yeni banner</p>
                            </a>
                        </li>

                        <li class="nav-item mt-2">
                            <span class="nav-link text-uppercase small opacity-75">
                                Kampanya
                            </span>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.index') }}"
                                class="nav-link {{ request()->routeIs('admin.coupons.*') && ! request()->routeIs('admin.coupons.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Kuponlar (liste)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.coupons.create') }}"
                                class="nav-link {{ request()->routeIs('admin.coupons.create') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Yeni kupon</p>
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- ORDERS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}"
                           class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag-check"></i>
                        <p>Siparişler</p>
                    </a>
                </li>

                {{-- CUSTOMERS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.customers.index') }}"
                        class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Müşteriler</p>
                    </a>
                </li>

            </ul>

        </nav>
    </div>

</aside>
