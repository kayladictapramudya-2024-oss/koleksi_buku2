@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="col-lg-4 mx-auto">
    <div class="auth-form-light text-left p-5">

        <h4 class="text-center mb-4">Login</h4>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group mb-3">
                <input type="email" 
                       class="form-control form-control-lg" 
                       name="email" 
                       placeholder="Email"
                       required>
            </div>

            <div class="form-group mb-3">
                <input type="password" 
                       class="form-control form-control-lg" 
                       name="password" 
                       placeholder="Password"
                       required>
            </div>

            <div class="mt-3 d-grid gap-2">
                <button type="submit" class="btn btn-gradient-primary btn-lg font-weight-medium">
                    LOGIN
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
