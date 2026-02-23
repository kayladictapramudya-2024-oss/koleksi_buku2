@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<h4>Create Account</h4>
<h6 class="font-weight-light">Sign up to continue.</h6>

<form class="pt-3" method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <input type="text"
               class="form-control form-control-lg"
               name="name"
               placeholder="Username"
               required>
    </div>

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

    <div class="form-group">
        <input type="password"
               class="form-control form-control-lg"
               name="password_confirmation"
               placeholder="Confirm Password"
               required>
    </div>

    <div class="mt-3">
        <button type="submit"
                class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
            SIGN UP
        </button>
    </div>

    <div class="text-center mt-4 font-weight-light">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary">
            Login
        </a>
    </div>
</form>

@endsection