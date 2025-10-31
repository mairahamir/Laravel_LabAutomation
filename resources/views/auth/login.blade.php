@extends('layouts.app')

@section('content')
<div class="container mt-5" >
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card shadow" style="background-color:transparent;border:none">
              

                <div class="card-body" style="color: white;">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autofocus autocomplete="username" style="background-color:transparent">

                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="current-password"   style="background-color:transparent">

                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                            <label class="form-check-label" for="remember_me">{{ __('Remember me') }}</label>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none small" href="{{ route('password.request') }}" style="color: white;">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif

                            <button type="submit" class="btn " style="background: white;color:#197278;font-weight:bold">
                                {{ __('Log in') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<style>

    .form-control{
     box-shadow:none;
     border-top: none;
     border-left: none;
     border-right: none;
     border-radius: 0px;
    }
    .form-control:hover , .form-control:focus , .form-control:active {
     box-shadow:none;
     border-top: none;
     border-left: none;
     border-right: none;
     border-radius: 0px;
    }

.form-control {
    color: white !important;
    opacity: 1;
}

   
</style>
@endsection
