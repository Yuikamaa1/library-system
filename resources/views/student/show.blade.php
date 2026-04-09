@extends('layouts.app')
@section('content')
<div id="admin-content">
    <div class="container-fluid mb-4">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('students.index') }}" class="btn btn-light shadow-sm me-3" style="border-radius: 0.75rem;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
            </a>
            <div>
                <h2 class="admin-heading mb-0">Student Profile</h2>
                <p class="text-muted small mb-0">Complete historical activity & fines mapping</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Panel: Fast Stats & Identity -->
            <div class="col-md-4">
                <!-- Identity Card -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 1.25rem;">
                    <div class="card-body p-4 text-center">
                        <div class="bg-light rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                            <i data-lucide="user" style="width: 40px; height: 40px; color: var(--primary-red)"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark mb-1">{{ $student->name }}</h4>
                        <p class="text-muted mb-3">{{ $student->admission_no }}</p>

                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-light text-dark px-3 py-2" style="border-radius: 0.75rem;">Class: {{ $student->class }}</span>
                            <span class="badge bg-light text-dark px-3 py-2" style="border-radius: 0.75rem;">{{ ucfirst($student->gender) }}</span>
                        </div>

                        <div class="text-start p-3 bg-light" style="border-radius: 1rem;">
                            <div class="d-flex align-items-center mb-2">
                                <i data-lucide="phone" class="text-muted me-2" style="width: 16px;"></i>
                                <span class="small font-weight-600">Parent:</span>
                                <span class="ms-auto small">{{ $student->parent_phone }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i data-lucide="calendar-check" class="text-muted me-2" style="width: 16px;"></i>
                                <span class="small font-weight-600">Enrolled:</span>
                                <span class="ms-auto small">{{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Fines Card -->
                <div class="card border-0 shadow-sm {{ $totalFine > 0 ? 'bg-danger text-white' : 'bg-success text-white' }}" style="border-radius: 1.25rem;">
                    <div class="card-body p-4 position-relative overflow-hidden">
                        <i data-lucide="{{ $totalFine > 0 ? 'alert-triangle' : 'check-circle' }}" class="position-absolute" style="width: 120px; height: 120px; opacity: 0.1; right: -20px; top: -20px;"></i>
                        <h6 class="text-uppercase font-weight-bold mb-1" style="letter-spacing: 1px; opacity: 0.9;">Total Fines Accumulated</h6>
                        <h2 class="display-5 font-weight-bold mb-0">KES {{ number_format($totalFine, 2) }}</h2>
                        @if($totalFine > 0)
                            <p class="small mt-2 mb-0" style="opacity: 0.9;">Require student to clear dues immediately.</p>
                        @else
                            <p class="small mt-2 mb-0" style="opacity: 0.9;">Good standing. No outstanding fines.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Panel: History Table -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1.25rem;">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="font-weight-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i data-lucide="book-open" style="width: 20px; color: var(--primary-yellow)"></i>
                            Borrowing History
                        </h5>
                    </div>
                    <div class="card-body px-0">
                        <div class="table-responsive">
                            <table class="content-table mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Book Details</th>
                                        <th>Issued</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Calculated Fine</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($student->bookIssues as $issue)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="font-weight-600 text-dark">{{ $issue->book_name }}</div>
                                            <div class="small text-muted">ID: {{ $issue->book_number }}</div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($issue->issue_date)->format('M d, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($issue->return_date)->format('M d, Y') }}</td>
                                        <td>
                                            @if($issue->issue_status === 'Y')
                                                <span class="badge bg-success" style="border-radius: 0.5rem;"><i data-lucide="check" style="width:12px"></i> Returned</span>
                                                <div class="small text-muted mt-1">{{ \Carbon\Carbon::parse($issue->actual_return_date)->format('M d, Y') }}</div>
                                            @else
                                                <span class="badge bg-warning text-dark" style="border-radius: 0.5rem;"><i data-lucide="book-up" style="width:12px"></i> Active</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($issue->fine_amount > 0)
                                                <span class="font-weight-bold text-danger">KES {{ number_format($issue->fine_amount, 2) }}</span>
                                            @else
                                                <span class="text-muted small">None</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i data-lucide="inbox" class="mb-2" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                                <p class="mb-0">No historical activity for this student.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Re-initialize icons since this is a new page load -->
<script>
    if (window.lucide) window.lucide.createIcons();
</script>
@endsection
