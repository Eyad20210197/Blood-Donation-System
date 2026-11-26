<nav class="navbar navbar-expand-lg navbar-dark bg-blood shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold me-lg-3" href="{{ route('public.home') }}">
            <span class="navbar-brand-badge">+</span>
            <span>{{ config('app.name', 'Blood Donation System') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}"
                           href="{{ route('public.home') }}">
                            Centers
                        </a>
                    </li>
                @else
                    @php($roleName = auth()->user()?->role?->name)

                    @if($roleName === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}"
                               href="{{ route('admin.cities.index') }}">
                                Cities
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.centers.*') ? 'active' : '' }}"
                               href="{{ route('admin.centers.index') }}">
                                Centers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.donation-types.*') ? 'active' : '' }}"
                               href="{{ route('admin.donation-types.index') }}">
                                Types
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.donors.*') ? 'active' : '' }}"
                               href="{{ route('admin.donors.index') }}">
                                Donors
                            </a>
                        </li>
                    @elseif($roleName === 'donor')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.dashboard') ? 'active' : '' }}"
                               href="{{ route('donor.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.centers.*') ? 'active' : '' }}"
                               href="{{ route('donor.centers.index') }}">
                                Centers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.reservations.create') ? 'active' : '' }}"
                               href="{{ route('donor.reservations.create') }}">
                                Book
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.reservations.index') || request()->routeIs('donor.reservations.show') ? 'active' : '' }}"
                               href="{{ route('donor.reservations.index') }}">
                                Reservations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.certificates.*') ? 'active' : '' }}"
                               href="{{ route('donor.certificates.index') }}">
                                Certificates
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('donor.donation-types.*') ? 'active' : '' }}"
                               href="{{ route('donor.donation-types.index') }}">
                                Types
                            </a>
                        </li>
                    @elseif($roleName === 'bbc')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bbc.dashboard') ? 'active' : '' }}"
                               href="{{ route('bbc.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bbc.reservations.*') ? 'active' : '' }}"
                               href="{{ route('bbc.reservations.index') }}">
                                Schedule
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}"
                               href="{{ route('public.home') }}">
                                Centers
                            </a>
                        </li>
                    @endif
                @endguest
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-danger fw-semibold text-nowrap" href="{{ route('register') }}">
                            Register as Donor
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-2 text-white"
                           href="#"
                           id="userAccountDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <span class="navbar-user-name">{{ auth()->user()->name }}</span>
                            @if(auth()->user()?->role?->name)
                                <span class="badge bg-light text-danger text-uppercase">
                                    {{ auth()->user()->role->name }}
                                </span>
                            @endif
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userAccountDropdown">
                            @if(auth()->user()->isDonor())
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('donor.profile.*') ? 'active' : '' }}"
                                       href="{{ route('donor.profile.edit') }}">
                                        My Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-semibold">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
