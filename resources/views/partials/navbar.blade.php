<nav class="navbar p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
        <a class="navbar-brand brand-logo-mini" href="index.html">
            <img src="{{ asset('assets/Logo.png')}}" alt="logo" />
        </a>
    </div>

    <div class="navbar-menu-wrapper grow d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>



        <ul class="navbar-nav navbar-nav-right">

            @if(Auth::check() && Auth::user()->role === 'trainer')
                <div class="main-content mx-3 d-none d-lg-block" style="width: 250px;">
                    <livewire:search-user />
                </div>
            @endif
            {{-- HANYA TAMPIL JIKA SUDAH LOGIN --}}
            @if(Auth::check())
                <li class="nav-item dropdown">
                    <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                        <div class="navbar-profile">
                            <i class="mdi mdi-account-circle" style="font-size: 28px"></i>
                            <p class="mb-0 d-none d-sm-block navbar-profile-name">
                                {{ Auth::user()->name }}
                            </p>
                            <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                        </div>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                        aria-labelledby="profileDropdown">

                        <h6 class="p-3 mb-0">Profile</h6>
                        <div class="dropdown-divider"></div>

                        <a class="dropdown-item preview-item" href="{{ route('profile') }}">
                            <div class="preview-thumbnail">
                                <div class="preview-icon bg-dark rounded-circle">
                                    <i class="mdi mdi-account menu-icon"></i>
                                </div>
                            </div>
                            <div class="preview-item-content">
                                <p class="preview-subject mb-1">Edit Profile</p>
                            </div>
                        </a>

                        <div class="dropdown-divider"></div>

                        <livewire:auth.logout />
                    </div>
                </li>
            @endif
            {{-- END CHECK LOGIN --}}
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="mdi mdi-format-line-spacing"></span>
        </button>
    </div>
</nav>