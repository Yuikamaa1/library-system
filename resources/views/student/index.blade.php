@extends('layouts.app')
@section('content')

<div id="admin-content">
    @include('message.message')
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="admin-heading mb-0">Student Registry</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-3 align-items-center">
                <div class="premium-search-wrapper">
                    <input type="text" id="search-bar" class="form-control premium-search-input" placeholder="Search students...">
                    <i data-lucide="search" class="premium-search-icon"></i>
                </div>
                @include('student.create')
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 1.25rem;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="content-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Admission No</th>
                                <th>Admission Date</th>
                                <th>Class</th>
                                <th>Gender</th>
                                <th>Parent Phone</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody id="student-table-body">
                            @if ($students != null && count($students) > 0)
                                @foreach ($students as $index => $student)
                                    <tr class="student-row" data-adm-no="{{ $student->admission_no }}" 
                                        ondblclick="window.location='{{ route('students.show', $student->id) }}'"
                                        style="cursor: pointer; transition: background-color 0.2s;"
                                        onmouseover="this.style.backgroundColor='#f9fafb';"
                                        onmouseout="this.style.backgroundColor='';">
                                        <td><span class="text-muted small">#{{ $index + 1 }}</span></td>
                                        <td class="font-weight-600">{{ $student->name }}</td>
                                        <td><span class="badge bg-light text-dark px-2 py-1" style="border-radius: 0.5rem;">{{ $student->admission_no }}</span></td>
                                        <td>{{ $student->admission_date }}</td>
                                        <td>{{ $student->class }}</td>
                                        <td>{{ $student->gender }}</td>
                                        <td>{{ $student->parent_phone }}</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0" 
                                                            onclick="return confirm('Are you sure you want to delete this student?')"
                                                            title="Delete Student">
                                                        <i data-lucide="trash-2" style="width: 18px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i data-lucide="inbox" class="mb-2" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                            <p class="mb-0">No students found in the registry.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                            <!-- No Search Results Placeholder -->
                            <tr id="no-results-match" style="display: none;">
                                <td colspan="8" class="no-results-row">
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <i data-lucide="search-x" style="width: 32px; height: 32px;"></i>
                                        <span>No matching student records found</span>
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
        const rows = document.querySelectorAll('#student-table-body tr.student-row');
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

