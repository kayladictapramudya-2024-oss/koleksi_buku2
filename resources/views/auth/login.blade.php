@extends('layouts.auth')

@section('title', 'Login')

@section('content')


<h4>Hello! let's get started</h4>
<h6 class="font-weight-light">Sign in to continue.</h6>

<form class="pt-3" method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <input type="email"
               class="form-control form-control-lg"
               name="email"
               placeholder="Email"
               required>
    </div>

    <div class="form-group">
        <input type="password"
               class="form-control form-control-lg"
               name="password"
               placeholder="Password"
               required>
    </div>

    <div class="mt-3">
        <button type="submit"
                class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
            SIGN IN
        </button>
    </div>
    
    <div class="mt-3">
    <a href="{{ url('auth/google') }}" class="btn btn-google btn-block">
        Login dengan Google
    </a>
    </div>


    <div class="my-2 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input type="checkbox" name="remember" class="form-check-input">
            <label class="form-check-label text-muted">
                Keep me signed in
            </label>
        </div>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="auth-link text-black">
                Forgot password?
            </a>
        @endif
    </div>

    <div class="text-center mt-4 font-weight-light">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary">
            Create
        </a>
    </div>
</form>

    
@endsection