@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h1 style="margin-bottom:0;">Courses</h1>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">+ Add Course</a>
    </div>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <div id="course-search-error" class="error-box" style="display:none;" role="alert"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>£{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        @if($course->is_active)
                            <span class="badge badge-yes">Yes</span>
                        @else
                            <span class="badge badge-no">No</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('courses.show', $course) }}" class="rounded-md px-3 py-2 font-medium text-blue-700 hover:bg-blue-50">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-3 py-2 font-medium text-slate-700 hover:bg-slate-100">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 font-medium text-red-700 hover:bg-red-50"
                                    onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:var(--muted); padding:2rem;">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseSearchError = document.querySelector('#course-search-error');
    let searchTimeout = null;
    let courseController = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showCourseError(message) {
        courseSearchError.textContent = message;
        courseSearchError.style.display = 'block';
    }

    function clearCourseError() {
        courseSearchError.textContent = '';
        courseSearchError.style.display = 'none';
    }

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const activeBadge = course.is_active
            ? '<span class="badge badge-yes">Yes</span>'
            : '<span class="badge badge-no">No</span>';

        return `
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)}</td>
                <td>£${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${activeBadge}</td>
                <td>
                    <div class="flex items-center gap-1">
                        <a href="/courses/${encodeURIComponent(course.id)}" class="rounded-md px-3 py-2 font-medium text-blue-700 hover:bg-blue-50">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit" class="rounded-md px-3 py-2 font-medium text-slate-700 hover:bg-slate-100">Edit</a>
                        <form action="/courses/${encodeURIComponent(course.id)}" method="POST" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md px-3 py-2 font-medium text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();
        clearCourseError();

        const params = new URLSearchParams({ search });
        const url = `{{ route('courses.search') }}?${params.toString()}`;

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned status ${response.status}`);
            }

            const courses = await response.json();

            if (!Array.isArray(courses) || courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--muted); padding:2rem;">
                            No courses found.
                        </td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            showCourseError('Unable to load courses right now. Please try again.');
        }
    }

    searchInput.addEventListener('input', function () {
        const query = this.value;
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchCourses(query);
        }, 300);
    });
</script>
@endsection
