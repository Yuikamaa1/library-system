<!-- Issue Button (Styled for the table) -->
<button class="btn btn-sm btn-primary issue-btn d-flex align-items-center gap-2 px-3 py-1" 
        style="background: var(--primary-yellow); color: #000; border: none; border-radius: 0.5rem; font-weight: 600;"
        data-book-name="{{ $book->book_name }}" 
        data-book-number="{{ $book->book_number }}" 
        data-book-id="{{ $book->id }}">
    <i data-lucide="book-up-2" style="width: 14px;"></i>
    Issue
</button>


