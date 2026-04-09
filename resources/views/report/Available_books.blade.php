@extends('layouts.app')
@section('content')

<div id="admin-content">
    @include('message.message')
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Available Inventory</h2>
                <p class="text-muted small mb-0">Browse and issue books to students.</p>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                <div class="premium-search-wrapper">
                    <input type="text" id="search-bar" class="form-control premium-search-input" placeholder="Search by name, subject, or number...">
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
                                <th>Book Details</th>
                                <th>Book Number</th>
                                <th>Subject</th>
                                <th>Edition</th>
                                <th class="text-end">Operation</th>
                            </tr>
                        </thead>
                        <tbody id="book-issue-table-body">
                            @forelse ($availableBooks as $index => $book)
                                <tr class="book-available-row">
                                    <td><span class="text-muted small">#{{ $index + 1 }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 bg-light rounded-circle" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                                <i data-lucide="book" style="width: 18px; color: var(--primary-red)"></i>
                                            </div>
                                            <span class="font-weight-600">{{ $book->book_name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark px-2 py-1" style="border-radius: 0.5rem;">{{ $book->book_number }}</span></td>
                                    <td>{{ $book->subject }}</td>
                                    <td><span class="text-muted small">{{ $book->edition }}</span></td>
                                    <td class="text-end">
                                        @include('book.issueBook_add')
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i data-lucide="inbox" class="mb-2" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                            <p class="mb-0">No books currently available for issue.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <!-- No Search Results Placeholder -->
                            <tr id="no-results-match" style="display: none;">
                                <td colspan="6" class="no-results-row">
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <i data-lucide="search-x" style="width: 32px; height: 32px;"></i>
                                        <span>No matching books currently available</span>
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

<!-- Shared Issue Book Modal Overlay (Single Instance) -->
<div id="issue-book-modal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.5rem; color: #111;">Issue Book</h2>
            <button class="close-btn border-0 bg-transparent p-2 text-muted" style="cursor: pointer;">
                <i data-lucide="x" style="width: 24px; height: 24px;"></i>
            </button>
        </div>
        
        <form id="issue-book-form" action="{{ route('book_issue.store') }}" method="post" autocomplete="off">
            @csrf
            <div class="row g-3">
                <div class="col-md-6 form-group">
                    <label class="small text-muted font-weight-bold text-uppercase mb-1">Student Admission No.</label>
                    <input type="text" class="form-control" placeholder="Search by ADM No." name="student_adm_no" value="{{ old('student_adm_no') }}" required>
                </div>
                <div class="col-md-6 form-group">
                    <label class="small text-muted font-weight-bold text-uppercase mb-1">Book Name</label>
                    <input readonly type="text" class="form-control bg-light" name="book_name" id="modal_book_name">
                </div>
                <div class="col-md-6 form-group">
                    <label class="small text-muted font-weight-bold text-uppercase mb-1">Book Number</label>
                    <input readonly type="text" class="form-control bg-light" name="book_number" id="modal_book_number">
                </div>
                <div class="col-md-6 form-group">
                    <label class="small text-muted font-weight-bold text-uppercase mb-1">Issue Date</label>
                    <input type="date" class="form-control" name="issue_date" id="issue_date"
                        value="{{ old('issue_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6 form-group">
                    <label class="small text-muted font-weight-bold text-uppercase mb-1">Return Deadline</label>
                    <input type="date" class="form-control" name="return_date" id="return_date"
                        value="{{ old('return_date', date('Y-m-d', strtotime('+10 days'))) }}" required>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-5 pt-3 border-top">
                <button type="button" class="btn btn-light border close-btn" style="border-radius: 0.75rem;">Cancel</button>
                <button type="submit" class="btn btn-danger px-4" style="background: var(--primary-red); border-radius: 0.75rem;">
                    <i data-lucide="check-circle" style="width: 18px; margin-right: 8px;"></i>
                    <span>Confirm Issuance</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        // Search functionality
        const searchBar = document.getElementById('search-bar');
        if (searchBar) {
            searchBar.addEventListener('input', function(e) {
                const filter = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('#book-issue-table-body tr.book-available-row');
                const noResultsRow = document.getElementById('no-results-match');
                let hasMatch = false;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const match = text.includes(filter);
                    row.style.display = match ? '' : 'none';
                    if (match) hasMatch = true;
                });

                if (noResultsRow) {
                    noResultsRow.style.display = (filter !== "" && !hasMatch) ? 'table-row' : 'none';
                }
            });
        }

        // Modal functionality
        const modal = document.getElementById('issue-book-modal');
        const closeBtns = document.querySelectorAll('.close-btn');
        const form = document.getElementById('issue-book-form');

        const openModal = () => {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            if (window.lucide) window.lucide.createIcons();
        };

        const closeModal = () => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        };

        // Event delegation for all Issue buttons
        document.addEventListener('click', (e) => {
            const issueBtn = e.target.closest('.issue-btn');
            if (issueBtn) {
                const bookName = issueBtn.getAttribute('data-book-name');
                const bookNumber = issueBtn.getAttribute('data-book-number');
                const bookId = issueBtn.getAttribute('data-book-id');

                const nameInput = document.getElementById('modal_book_name');
                const numberInput = document.getElementById('modal_book_number');
                
                if(nameInput) nameInput.value = bookName;
                if(numberInput) numberInput.value = bookNumber;

                let bookIdInput = form.querySelector('input[name="book_id"]');
                if (!bookIdInput) {
                    bookIdInput = document.createElement('input');
                    bookIdInput.type = 'hidden';
                    bookIdInput.name = 'book_id';
                    form.appendChild(bookIdInput);
                }
                bookIdInput.value = bookId;

                openModal();
            }
        });

        closeBtns.forEach(btn => btn.addEventListener('click', (e) => {
            e.preventDefault();
            closeModal();
        }));

        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    })();
</script>
@endsection

