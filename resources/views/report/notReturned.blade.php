@extends('layouts.app')
@section('content')

<div id="admin-content">
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Overdue Books</h2>
                <p class="text-muted small">List of books that have not been returned by their due date.</p>
            </div>
        </div>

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
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $index => $book)
                            @php
                                $isOverdue = \Carbon\Carbon::parse($book->return_date)->isPast();
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->student_adm_no }}</td>
                                <td>{{ $book->book_name }}</td>
                                <td>{{ $book->issue_date }}</td>
                                <td>{{ $book->return_date }}</td>
                                <td>
                                    @if($isOverdue)
                                        <span class="badge bg-danger-soft text-danger px-3 py-1" style="background: rgba(220, 53, 69, 0.1); border-radius: 2rem;">Overdue</span>
                                    @else
                                        <span class="badge bg-info-soft text-info px-3 py-1" style="background: rgba(13, 202, 240, 0.1); border-radius: 2rem;">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No overdue books found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
