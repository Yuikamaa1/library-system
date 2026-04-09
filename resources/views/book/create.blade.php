    <!-- Add Book Button -->
    <button class="btn btn-primary add-new d-flex align-items-center gap-2" id="add-book-btn" style="background: var(--primary-yellow); color: #000 !important; border: none; border-radius: 2rem; padding: 0.6rem 1.5rem; font-weight: 600;">
        <i data-lucide="plus-circle" style="width: 18px;"></i>
        <span>Add Book</span>
    </button>
 
    <!-- Add Book Modal -->
    <div id="add-book-modal" class="modal-overlay">
        <div class="modal-card shadow-lg">
            <div class="modal-header d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Add New Book</h2>
                <button class="close-btn border-0 bg-transparent p-2 text-muted" style="cursor: pointer;" onclick="document.getElementById('add-book-modal').style.display='none'">
                    <i data-lucide="x" style="width: 24px; height: 24px;"></i>
                </button>
            </div>
            
            <form id="add-book-form" action="{{ route('books.store') }}" method="post" autocomplete="off">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Book Name</label>
                        <input type="text" class="form-control" placeholder="Title of the book" name="book_name" value="{{ old('book_name') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Book Number / ISBN</label>
                        <input type="text" class="form-control" placeholder="Unique identifier" name="book_number" value="{{ old('book_number') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Subject / Category</label>
                        <select name="subject" class="form-control" required>
                            <option value="" selected disabled>Select subject..</option>
                            <option value="Math">Math</option>
                            <option value="Physics">Physics</option>
                            <option value="Literature">Literature</option>
                            <option value="History">History</option>
                            <option value="Science">Science</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Edition</label>
                        <input type="text" class="form-control" placeholder="e.g. 5th Edition" name="edition" value="{{ old('edition') }}" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-light border" style="border-radius: 0.75rem;" onclick="document.getElementById('add-book-modal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" style="background: var(--primary-red); border-radius: 0.75rem;">
                        <i data-lucide="save" style="width: 18px; margin-right: 8px;"></i>
                        <span>Save Book</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
 
    <!-- JavaScript for Modal using Event Delegation -->
    <script>
        document.addEventListener('click', (e) => {
            if (e.target.closest('#add-book-btn')) {
                const modal = document.getElementById('add-book-modal');
                if (modal) {
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            }
            
            if (e.target.classList.contains('modal-overlay')) {
                e.target.style.display = 'none';
                document.body.style.overflow = '';
            }
        });
    </script>

