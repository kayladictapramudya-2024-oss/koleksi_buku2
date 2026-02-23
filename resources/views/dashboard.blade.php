@extends('layouts.app')

@section('content')

<div class="page-header">
    <h3 class="page-title">
        Dashboard
    </h3>
</div>

<div class="row">
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-gradient-danger text-white">
            <div class="card-body">
                <h4>Weekly Sales</h4>
                <h2>$15,000</h2>
                <p>Increased by 60%</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h4>Weekly Orders</h4>
                <h2>45,633</h2>
                <p>Decreased by 10%</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 grid-margin stretch-card">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h4>Visitors Online</h4>
                <h2>95,574</h2>
                <p>Increased by 5%</p>
            </div>
        </div>
    </div>
</div>

@endsection