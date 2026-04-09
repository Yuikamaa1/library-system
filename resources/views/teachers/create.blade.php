    <!-- Add Teacher Button -->
    <button class="btn btn-primary add-new d-flex align-items-center gap-2" id="add-teacher-btn" style="background: var(--primary-yellow); color: #000 !important; border: none; border-radius: 2rem; padding: 0.6rem 1.5rem; font-weight: 600;">
        <i data-lucide="plus-circle" style="width: 18px;"></i>
        <span>Add Teacher</span>
    </button>

    <!-- Add Teacher Modal -->
    <div id="add-teacher-modal" class="modal-overlay">
        <div class="modal-card shadow-lg">
            <div class="modal-header d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Add Teacher</h2>
                <button class="close-btn border-0 bg-transparent p-2 text-muted" style="cursor: pointer;" onclick="document.getElementById('add-teacher-modal').style.display='none'">
                    <i data-lucide="x" style="width: 24px; height: 24px;"></i>
                </button>
            </div>
            
            <form id="add-teacher-form" action="{{ route('teachers.store') }}" method="post" autocomplete="off">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Teacher Name</label>
                        <input type="text" class="form-control" placeholder="Full name" name="teacher_name" value="{{ old('teacher_name') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">TSC Number</label>
                        <input type="text" class="form-control" placeholder="TSC No." name="tsc_no" value="{{ old('tsc_no') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="" selected disabled>Select gender..</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Position</label>
                        <select name="position" class="form-control" required>
                            <option value="" selected disabled>Select position..</option>
                            <option value="Senior Teacher">Senior Teacher</option>
                            <option value="Teacher">Teacher</option>
                            <option value="Teacher on Practice">Teacher on Practice</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-light border" style="border-radius: 0.75rem;" onclick="document.getElementById('add-teacher-modal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" style="background: var(--primary-red); border-radius: 0.75rem;">
                        <i data-lucide="save" style="width: 18px; margin-right: 8px;"></i>
                        <span>Register Teacher</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript for Modal using Event Delegation -->
    <script>
        document.addEventListener('click', (e) => {
            if (e.target.closest('#add-teacher-btn')) {
                const modal = document.getElementById('add-teacher-modal');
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

