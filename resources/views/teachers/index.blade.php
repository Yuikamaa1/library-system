@extends('layouts.app')
@section('content')

<div id="admin-content">
    @include('message.message')
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Teachers Registry</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-3 align-items-center">
                <div class="premium-search-wrapper">
                    <input type="text" id="search-bar" class="form-control premium-search-input" placeholder="Search teachers...">
                    <i data-lucide="search" class="premium-search-icon"></i>
                </div>
                @include('teachers.create')
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 1.25rem;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="content-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Teacher Details</th>
                                <th>TSC Number</th>
                                <th>Gender</th>
                                <th>Position</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody id="teacher-table-body">
                            @forelse ($teachers as $index => $teacher)
                                <tr class="teacher-row">
                                    <td><span class="text-muted small">#{{ $index + 1 }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 bg-light rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <i data-lucide="user-round" style="width: 20px; color: var(--primary-red)"></i>
                                            </div>
                                            <span class="font-weight-600">{{ $teacher->teacher_name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark px-2 py-1" style="border-radius: 0.5rem;">{{ $teacher->tsc_no }}</span></td>
                                    <td>{{ $teacher->gender }}</td>
                                    <td>
                                        <span class="text-muted small font-weight-500">{{ $teacher->position }}</span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('teachers.destroy', $teacher) }}" method="post" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" 
                                                    onclick="return confirm('Are you sure you want to delete this Teacher?')"
                                                    title="Delete Teacher">
                                                <i data-lucide="trash-2" style="width: 18px;"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i data-lucide="inbox" class="mb-2" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                            <p class="mb-0">No teachers found in the registry.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <!-- No Search Results Placeholder -->
                            <tr id="no-results-match" style="display: none;">
                                <td colspan="6" class="no-results-row">
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <i data-lucide="search-x" style="width: 32px; height: 32px;"></i>
                                        <span>No matching teacher records found</span>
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
        const rows = document.querySelectorAll('#teacher-table-body tr.teacher-row');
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

