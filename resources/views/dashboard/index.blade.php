

@extends('layouts.app')
@section('content')


<div class="main-content">

                <h3 class="mb-4">Dashboard</h3>

                <!-- STATISTICS -->
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="card bg-primary text-white p-4">
                            <h5>Total Products</h5>
                            <h2>120</h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-success text-white p-4">
                            <h5>Total Categories</h5>
                            <h2>15</h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-warning text-dark p-4">
                            <h5>Total Orders</h5>
                            <h2>85</h2>
                        </div>
                    </div>

                </div>

                <!-- WELCOME CARD -->
                <div class="card p-4 mt-4">

                    <h5>Welcome to Admin Dashboard</h5>

                    <p class="mb-0">
                        Manage your products, categories and orders
                        from this dashboard.
                    </p>

                </div>

            </div>

            @endsection