<nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
    <a href="{{ route('page.home') }}" class="navbar-brand p-0">
        <span class="brand-mark"><i class="fa fa-utensils"></i></span>
        <span class="brand-name">Dokkena</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="Ouvrir le menu">
        <span class="fa fa-bars"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0 pe-lg-4">
            <a href="{{ route('page.home') }}" class="nav-item nav-link {{ request()->routeIs('page.home') ? 'active' : '' }}">Accueil</a>
            <a href="{{ route('page.about') }}" class="nav-item nav-link {{ request()->routeIs('page.about') ? 'active' : '' }}">À propos</a>
            <a href="{{ route('dish.index') }}" class="nav-item nav-link {{ request()->routeIs('dish.*', 'category.*') ? 'active' : '' }}">La carte</a>
            <a href="{{ route('ansahni.index') }}" class="nav-item nav-link {{ request()->routeIs('ansahni.*') ? 'active' : '' }}"><i class="fa fa-magic me-1"></i>Ansahni</a>
            <a href="{{ route('contact.create') }}" class="nav-item nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact</a>
        </div>

        <div class="d-flex align-items-center gap-2 nav-actions">
            {{-- Panier : nombre d'articles en session --}}
            <a href="{{ route('cart.index') }}" class="btn btn-light-outline cart-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" aria-label="Panier">
                <i class="fa fa-shopping-basket"></i>
                <span class="cart-count">{{ array_sum(session('cart', [])) }}</span>
            </a>

            @auth
                <div class="dropdown">
                    <button class="btn btn-light-outline dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user-circle me-1"></i>{{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('order.index') }}"><i class="fa fa-receipt me-2"></i>Mes commandes</a></li>
                        <li><hr class="dropdown-divider"></li>
                        @canany(['category.manage', 'dish.manage', 'order.manage', 'review.moderate', 'contact.view', 'role.manage'])
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa fa-cog me-2"></i>Espace gestion</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endcanany
                        <li>
                            {{-- la déconnexion est un formulaire POST, jamais un lien GET --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="fa fa-sign-out-alt me-2"></i>Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="btn btn-light-outline">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
            @endguest
        </div>
    </div>
</nav>
