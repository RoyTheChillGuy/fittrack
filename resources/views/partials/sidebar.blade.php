<nav class="sidebar sidebar-offcanvas" id="sidebar">

    @if (!Auth::check())
        @php return; @endphp
    @endif

    <ul class="nav">

        {{-- PROFILE --}}
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ asset('assets/Logo.png') }}" alt="profile" />
                    <span class="login-status online"></span>
                </div>

                <div class="nav-profile-text">
                    <span class="font-weight-bold mb-2">{{ Auth::user()->name }}</span>
                    <br>
                    <span class="text-secondary text-small">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>

                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>



        {{-- USER ONLY --}}
        @if(auth()->user()->role === 'user')
            {{-- DASHBOARD --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <span class="menu-title">Dashboard</span>
                    <i class="mdi mdi-home menu-icon"></i>
                </a>
            </li>

            {{-- WORKOUT --}}
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#workout-menu" aria-expanded="false"
                    aria-controls="workout-menu">
                    <span class="menu-title">Workout</span>
                    <i class="menu-arrow"></i>
                    <i class="mdi mdi-dumbbell menu-icon"></i>
                </a>

                <div class="collapse" id="workout-menu">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('workouts') }}">Daftar Workout</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('schedules') }}">Jadwal Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.tasks') }}">
                                <span class="menu-title">Tugas Saya</span>
                                {{-- <i class="mdi mdi-clipboard-check menu-icon"></i> --}}
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- PROGRESS --}}
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#progress-menu" aria-expanded="false"
                    aria-controls="progress-menu">
                    <span class="menu-title">Progress</span>
                    <i class="menu-arrow"></i>
                    <i class="mdi mdi-chart-line menu-icon"></i>
                </a>

                <div class="collapse" id="progress-menu">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('progress') }}">Progress Harian</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('bmi') }}">Hitung BMI</a>
                        </li>
                    </ul>
                </div>
            </li>
        @endif

        {{-- TRAINER ONLY --}}
        @if(auth()->user()->role === 'trainer')
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#trainer-menu" aria-expanded="false"
                    aria-controls="trainer-menu">
                    <span class="menu-title">Trainer Menu</span>
                    <i class="menu-arrow"></i>
                </a>

                <div class="collapse" id="trainer-menu">
                    <ul class="nav flex-column sub-menu">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('trainer.progress') }}">
                                <span class="menu-title">Users Progress</span>
                                <i class="mdi mdi-chart-line menu-icon"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('trainer.assign') }}">
                                <span class="menu-title">Assign Workout</span>
                                <i class="mdi mdi-clipboard-check menu-icon"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('trainer.monitor') }}">
                                <span class="menu-title">Task Monitoring</span>
                                <i class="mdi mdi-account-multiple-check menu-icon"></i>
                            </a>
                        </li>

                    </ul>
                </div>
            </li>
        @endif



    </ul>
</nav>