<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Tableau de bord') · Administration Dokkena</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('favicon.ico') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Template d'administration AdminLTE 4 (licence MIT), puis le thème Dokkena --}}
    <link href="{{ asset('adminlte/css/adminlte.min.css') }}" rel="stylesheet">
    <link href="{{ asset('adminlte/css/dokkena-admin.css') }}" rel="stylesheet">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        {{-- Barre du haut --}}
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Menu">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page.home') }}" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Voir le site
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <span class="nav-link text-secondary">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            <span class="badge badge-soft badge-blue ms-1">{{ auth()->user()->getRoleNames()->first() }}</span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light ms-2">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- Menu latéral --}}
        <aside class="app-sidebar bg-body shadow-none border-end">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <span class="brand-mark"><i class="bi bi-shop"></i></span>
                    <span class="brand-text">Dokkena</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" role="navigation">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Tableau de bord</p>
                            </a>
                        </li>

                        {{-- @can n'affiche que les liens autorisés ; les routes restent protégées par permission: --}}
                        @canany(['category.manage', 'dish.manage'])
                            <li class="nav-header">CARTE</li>
                        @endcanany
                        @can('category.manage')
                            <li class="nav-item">
                                <a href="{{ route('admin.category.index') }}" class="nav-link {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tags"></i>
                                    <p>Catégories</p>
                                </a>
                            </li>
                        @endcan
                        @can('dish.manage')
                            <li class="nav-item">
                                <a href="{{ route('admin.dish.index') }}" class="nav-link {{ request()->routeIs('admin.dish.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-egg-fried"></i>
                                    <p>Plats</p>
                                </a>
                            </li>
                        @endcan

                        @can('order.manage')
                            <li class="nav-header">COMMANDES</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.order.index') }}" class="nav-link {{ request()->routeIs('admin.order.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-receipt"></i>
                                    <p>Commandes</p>
                                </a>
                            </li>
                        @endcan

                        @canany(['review.moderate', 'contact.view'])
                            <li class="nav-header">SERVICE CLIENT</li>
                        @endcanany
                        @can('review.moderate')
                            <li class="nav-item">
                                <a href="{{ route('admin.review.index') }}" class="nav-link {{ request()->routeIs('admin.review.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-star"></i>
                                    <p>Avis</p>
                                </a>
                            </li>
                        @endcan
                        @can('contact.view')
                            <li class="nav-item">
                                <a href="{{ route('admin.message.index') }}" class="nav-link {{ request()->routeIs('admin.message.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-envelope"></i>
                                    <p>Messages</p>
                                </a>
                            </li>
                        @endcan

                        @can('role.manage')
                            <li class="nav-header">ADMINISTRATION</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.role.index') }}" class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-shield-lock"></i>
                                    <p>Rôles et droits</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Comptes</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </nav>
            </div>
        </aside>

        {{-- Contenu --}}
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h3 class="mb-0">@yield('title', 'Tableau de bord')</h3>
                        @yield('actions')
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @if (session('success'))
                        <x-alert><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</x-alert>
                    @endif
                    @if (session('error'))
                        <x-alert type="danger"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</x-alert>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>Dokkena</strong> · back-office
            <span class="float-end d-none d-sm-inline">Template <a href="https://adminlte.io" target="_blank" rel="noopener">AdminLTE</a> (MIT)</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
</body>

</html>
