@extends('layouts.app')
@section('content')
    <div id="admin-content">
        <div class="container">
            @include('message.message')
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="admin-heading">Overview</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Books -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card bg-white border-0">
                        <div class="card-body stat-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <i data-lucide="book" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                <span class="badge" style="background: rgba(255,255,255,0.2); border-radius: 2rem;">Total Books</span>
                            </div>
                            <p class="card-text text-white">{{ $books }}</p>
                            <h5 class="card-title mb-0 text-white opacity-75">Library Collection</h5>
                        </div>
                    </div>
                </div>

                <!-- Available Books -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card bg-white border-0">
                        <div class="card-body stat-card" style="background: #28a745">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <i data-lucide="check-circle" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                <span class="badge" style="background: rgba(255,255,255,0.2); border-radius: 2rem;">In Stock</span>
                            </div>
                            <p class="card-text text-white">{{ $available_books }}</p>
                            <h5 class="card-title mb-0 text-white opacity-75">Available for Loan</h5>
                        </div>
                    </div>
                </div>

                <!-- Teachers -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card bg-white border-0">
                        <div class="card-body stat-card" style="background: var(--dark-gray)">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <i data-lucide="user-plus" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                <span class="badge" style="background: rgba(255,255,255,0.2); border-radius: 2rem;">Instructors</span>
                            </div>
                            <p class="card-text text-white">{{ $teacher }}</p>
                            <h5 class="card-title mb-0 text-white opacity-75">Registered Teachers</h5>
                        </div>
                    </div>
                </div>

                <!-- Students -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card bg-white border-0">
                        <div class="card-body stat-card" style="background: var(--primary-red)">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <i data-lucide="users" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                <span class="badge" style="background: rgba(255,255,255,0.2); border-radius: 2rem;">Members</span>
                            </div>
                            <p class="card-text text-white">{{ $students }}</p>
                            <h5 class="card-title mb-0 text-white opacity-75">Register Students</h5>
                        </div>
                    </div>
                </div>

                <!-- Issued Books -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card bg-white border-0">
                        <div class="card-body stat-card" style="background: #ef4444">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <i data-lucide="clipboard-list" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                <span class="badge" style="background: rgba(255,255,255,0.2); border-radius: 2rem;">Active Loans</span>
                            </div>
                            <p class="card-text text-white">{{ $issued_books }}</p>
                            <h5 class="card-title mb-0 text-white opacity-75">Books Currently Issued</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
