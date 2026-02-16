@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Dashboard</h4>
        <p>Selamat datang, {{ Auth::user()->name }}</p>
    </div>
</div>
@endsection
