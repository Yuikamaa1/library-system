    <!-- Add Student Button -->
    <button class="btn btn-primary add-new d-flex align-items-center gap-2" id="add-student-btn" style="background: var(--primary-yellow); color: #000 !important; border: none; border-radius: 2rem; padding: 0.6rem 1.5rem; font-weight: 600;">
        <i data-lucide="plus-circle" style="width: 18px;"></i>
        <span>Add Student</span>
    </button>

    <!-- Add Student Modal -->
    <div id="add-student-modal" class="modal-overlay">
        <div class="modal-card shadow-lg">
            <div class="modal-header d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Add Student</h2>
                <button class="close-btn border-0 bg-transparent p-2 text-muted" style="cursor: pointer;" onclick="document.getElementById('add-student-modal').style.display='none'">
                    <i data-lucide="x" style="width: 24px; height: 24px;"></i>
                </button>
            </div>
            
            <form id="add-student-form" action="{{ route('students.store') }}" method="post" autocomplete="off">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Student Name</label>
                        <input type="text" class="form-control" placeholder="Full name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Class</label>
                        <input type="text" class="form-control" placeholder="e.g. Form 4A" name="class" value="{{ old('class') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Admission Number</label>
                        <input type="text" class="form-control" placeholder="ADM-000" name="admission_no" value="{{ old('admission_no') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Admission Date</label>
                        <input type="date" class="form-control" name="admission_date" value="{{ old('admission_date') }}" required>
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
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Parent Phone Number</label>
                        <input type="text" class="form-control" placeholder="+254..." name="parent_phone" value="{{ old('parent_phone') }}" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-light border" style="border-radius: 0.75rem;" onclick="document.getElementById('add-student-modal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" style="background: var(--primary-red); border-radius: 0.75rem;">
                        <i data-lucide="save" style="width: 18px; margin-right: 8px;"></i>
                        <span>Register Student</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript for Modal using Event Delegation -->
    <script>
        document.addEventListener('click', (e) => {
            if (e.target.closest('#add-student-btn')) {
                const modal = document.getElementById('add-student-modal');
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

