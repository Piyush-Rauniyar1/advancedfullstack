@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h1 style="margin-bottom:0;">Students</h1>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">+ Add Student</a>
    </div>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <div id="student-fetch-error" class="error-box" style="display:none;" role="alert"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="display:flex; justify-content:space-between; align-items:center; margin-top:1.25rem;">
        <button
            type="button"
            id="student-previous"
            class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
            disabled
        >
            Previous
        </button>

        <span id="student-page" style="font-size:.9rem; font-weight:600; color:var(--muted);">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
            disabled
        >
            Next
        </button>
    </div>
</div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout = null;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentErrorBox = document.querySelector('#student-fetch-error');

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showStudentError(message) {
        studentErrorBox.textContent = message;
        studentErrorBox.style.display = 'block';
    }

    function clearStudentError() {
        studentErrorBox.textContent = '';
        studentErrorBox.style.display = 'none';
    }

    function renderStudents(data) {
        if (!Array.isArray(data.students) || data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5" style="text-align:center; color:var(--muted); padding:2rem;">
                        No students found.
                    </td>
                </tr>
            `;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        let studentTableRows = '';

        data.students.forEach((student) => {
            studentTableRows += `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="/students/${encodeURIComponent(student.id)}" class="rounded-md px-3 py-2 font-medium text-blue-700 hover:bg-blue-50">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit" class="rounded-md px-3 py-2 font-medium text-slate-700 hover:bg-slate-100">Edit</a>
                            <form action="/students/${encodeURIComponent(student.id)}" method="POST" onsubmit="return confirm('Delete this student?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 font-medium text-red-700 hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentPage, lastPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();
        clearStudentError();

        const search = studentSearchInput.value.trim();
        const params = new URLSearchParams({
            search,
            page: String(page),
        });
        const url = `{{ route('students.data') }}?${params.toString()}`;

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned status ${response.status}`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);
            currentStudentPage = Number(data.current_page) || 1;
            lastStudentPage = Number(data.last_page) || 1;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            showStudentError('Unable to load students right now. Please try again.');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
</script>
@endsection
