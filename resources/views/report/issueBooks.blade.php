@extends('layouts.app')
@section('content')

<div id="admin-content">
    @include('message.message')
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Issued Books Registry</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end align-items-center">
                <div class="premium-search-wrapper">
                    <input type="text" id="search-bar" class="form-control premium-search-input" placeholder="Search issued books...">
                    <i data-lucide="search" class="premium-search-icon"></i>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 1.25rem;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="content-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Admission</th>
                                <th>Book Details</th>
                                <th>Book Number</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th class="text-end">Operation</th>
                            </tr>
                        </thead>
                        <tbody id="issued-table-body">
                            @forelse ($issueBooks as $index => $book)
                                <tr class="issued-row">
                                    <td><span class="text-muted small">#{{ $index + 1 }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i data-lucide="user" style="width: 16px; color: var(--text-muted)"></i>
                                            <span class="font-weight-600">{{ $book->student_adm_no }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-500">{{ $book->book_name }}</div>
                                    </td>
                                    <td><span class="badge bg-light text-dark px-2 py-1" style="border-radius: 0.5rem;">{{ $book->book_number }}</span></td>
                                    <td>
                                        <div class="small text-muted">
                                            <i data-lucide="calendar" class="me-1" style="width: 14px;"></i>
                                            {{ \Carbon\Carbon::parse($book->issue_date)->format('M d, Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small font-weight-500 {{ \Carbon\Carbon::parse($book->return_date)->isPast() ? 'text-danger' : 'text-success' }}">
                                            <i data-lucide="clock" class="me-1" style="width: 14px;"></i>
                                            {{ \Carbon\Carbon::parse($book->return_date)->format('M d, Y') }}
                                        </div>
                                    </td>
                                    <td class="text-end" style="min-width: 180px;">
                                        <div class="d-flex flex-column align-items-end gap-1">
                                            @if($book->fine_amount > 0)
                                                <div class="small fw-bold text-danger mb-1"><i data-lucide="alert-triangle" style="width:12px; margin-right:4px;"></i>Fine: KES {{ number_format($book->fine_amount, 2) }}</div>
                                                <form action="{{ route('book_issue.destroy', $book->id) }}" method="POST" class="w-100 m-0 p-0 mb-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="fine_action" value="apply">
                                                    <button type="submit" class="btn btn-sm btn-danger w-100 px-2 py-1 shadow-sm" 
                                                            style="border-radius: 0.5rem; font-weight: 600; font-size: 0.75rem;"
                                                            onclick="return confirm('Confirm returning book and APPLYING fine of KES {{ number_format($book->fine_amount, 2) }} to student record?')">
                                                        Return & Apply Fine
                                                    </button>
                                                </form>
                                                <form action="{{ route('book_issue.destroy', $book->id) }}" method="POST" class="w-100 m-0 p-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="fine_action" value="waive">
                                                    <button type="submit" class="btn btn-sm btn-light w-100 px-2 py-1 shadow-sm" 
                                                            style="border-radius: 0.5rem; font-weight: 600; font-size: 0.75rem; border: 1px solid #dee2e6;"
                                                            onclick="return confirm('Confirm returning book and WAIVING the fine? Minimum impact expected.')">
                                                        Return & Waive Fine
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('book_issue.destroy', $book->id) }}" method="POST" class="w-100 m-0 p-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="fine_action" value="waive">
                                                    <button type="submit" class="btn btn-sm w-100 px-3 py-1 shadow-sm" 
                                                            style="background: var(--primary-yellow); color: #000; border-radius: 0.5rem; font-weight: 600; border: none;"
                                                            onclick="return confirm('Confirm book return process?')">
                                                        Return Book
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i data-lucide="book-check" class="mb-2" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                            <p class="mb-0">No books are currently issued.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <!-- No Search Results Placeholder -->
                            <tr id="no-results-match" style="display: none;">
                                <td colspan="7" class="no-results-row">
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <i data-lucide="search-x" style="width: 32px; height: 32px;"></i>
                                        <span>No matching issued records found</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('search-bar').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#issued-table-body tr.issued-row');
        const noResultsRow = document.getElementById('no-results-match');
        let hasMatch = false;

        rows.forEach(row => {
            const cells = Array.from(row.querySelectorAll('td'));
            const match = cells.some(cell => cell.textContent.toLowerCase().includes(filter));
            row.style.display = match ? '' : 'none';
            if (match) hasMatch = true;
        });

        if (noResultsRow) {
            noResultsRow.style.display = (filter !== "" && !hasMatch) ? 'table-row' : 'none';
        }
    });

    if (window.lucide) window.lucide.createIcons();
</script>
@endsection

