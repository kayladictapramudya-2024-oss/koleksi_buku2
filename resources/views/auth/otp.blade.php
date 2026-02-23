@extends('layouts.auth')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card p-4" style="width:400px;">
        <h4 class="text-center">Verifikasi OTP</h4>
        <p class="text-center">Kode sudah dikirim ke email kamu</p>

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif
        <form method="POST" action="/verifikasi-otp">
            @csrf

            <input type="text" name="otp"
                   maxlength="6"
                   class="form-control text-center"
                   style="font-size:24px; letter-spacing:10px;"
                   placeholder="______"
                   required>

            <button class="btn btn-primary w-100 mt-3">
                Verifikasi
            </button>
        </form>
    </div>
</div>
@endsection