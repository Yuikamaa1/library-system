@extends('layouts.app')
@section('content')

<div id="admin-content">
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Monthly Report</h2>
                <p class="text-muted small">Analyze issuance and return activity for a specific month.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 1.25rem;">
            <div class="card-body p-4">
                <form action="{{ route('reports.month_wise') }}" method="POST" class="row align-items-end g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="small text-muted font-weight-bold text-uppercase mb-2">Select Month</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0" style="border-radius: 0.75rem 0 0 0.75rem;">
                                <i data-lucide="bar-chart-3" style="width: 16px;"></i>
                            </span>
                            <input type="month" name="month" class="form-control border-start-0" 
                                   value="{{ request('month', date('Y-m')) }}" required
                                   style="border-radius: 0 0.75rem 0.75rem 0;">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-danger w-100" style="background: var(--primary-red); border-radius: 0.75rem; padding: 0.6rem;">
                            Fetch Report
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($books)
        <div class="card border-0 shadow-sm" style="border-radius: 1.25rem;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="content-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Adm</th>
                                <th>Book Name</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $index => $book)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->student_adm_no }}</td>
                                <td>{{ $book->book_name }}</td>
                                <td>{{ $book->issue_date }}</td>
                                <td>{{ $book->return_date }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No records found for this month.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
