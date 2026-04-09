@extends("layouts.app")
@section('content')
    <div id="admin-content">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="admin-heading">Reports & Analytics</h2>
                    <p class="text-muted mt-2">Access detailed library usage and return reports.</p>
                </div>
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <a href="{{ route('reports.date_wise') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 py-3 text-center" style="border-radius: 1.25rem;">
                            <div class="card-body">
                                <div class="bg-light rounded-circle p-3 d-inline-block mb-3">
                                    <i data-lucide="calendar-range" style="width: 32px; height: 32px; color: var(--primary-red)"></i>
                                </div>
                                <h5 class="card-title font-weight-bold text-dark mb-2">Date Wise Report</h5>
                                <p class="text-muted small px-3">Filter issuances and returns within specific date ranges.</p>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="{{ route('reports.month_wise') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 py-3 text-center" style="border-radius: 1.25rem;">
                            <div class="card-body">
                                <div class="bg-light rounded-circle p-3 d-inline-block mb-3">
                                    <i data-lucide="bar-chart-3" style="width: 32px; height: 32px; color: var(--primary-red)"></i>
                                </div>
                                <h5 class="card-title font-weight-bold text-dark mb-2">Monthly Wise Report</h5>
                                <p class="text-muted small px-3">View aggregated library activity for any specific month.</p>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="{{ route('reports.not_returned') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 py-3 text-center" style="border-radius: 1.25rem;">
                            <div class="card-body">
                                <div class="bg-light rounded-circle p-3 d-inline-block mb-3">
                                    <i data-lucide="clock-alert" style="width: 32px; height: 32px; color: #ef4444"></i>
                                </div>
                                <h5 class="card-title font-weight-bold text-dark mb-2">Not Returned</h5>
                                <p class="text-muted small px-3">Track books that have exceeded their return deadlines.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
