<div id="auth">
    <div class="row h-100">
        <div class="col-lg-5 col-12">
            <div id="auth-left">
                <div class="auth-logo">
                    <a href="#" class="bold text-6xl">FitTrack</a>
                </div>
                <h1 class="auth-title">Log in.</h1>
                <p class="auth-subtitle mb-5">Start Your Amazing Schedule!</p>

                {{-- FORM LOGIN --}}
                <form wire:submit.prevent="login">
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="email" wire:model="email" class="form-control form-control-xl" placeholder="Email">
                        <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="password" wire:model="password" class="form-control form-control-xl"
                            placeholder="Password">
                        <div class="form-control-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-check form-check-lg d-flex align-items-end">
                        <input class="form-check-input me-2" type="checkbox" wire:model="remember"
                            id="flexCheckDefault">
                        <label class="form-check-label text-gray-600" for="flexCheckDefault">
                            Keep me logged in
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">
                        <span wire:loading.remove>Log in</span>
                        <span wire:loading>Processing...</span>
                    </button>
                </form>

                <div class="text-center mt-5 text-lg fs-6">
                    <p class="text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-bold">Sign up</a>.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-7 d-none d-lg-block">
            <div id="auth-right">
                <img src="{{ asset('assets/kelly-sikkema-IZOAOjvwhaM-unsplash.jpg') }}" alt="Auth illustration">
            </div>
        </div>
    </div>
</div>