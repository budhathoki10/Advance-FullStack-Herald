@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group search-group">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
    </div>
    <p id="course-status" class="search-status" role="status" aria-live="polite"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Created By</th>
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
                    <td>{{ $course->user->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseStatus = document.querySelector('#course-status');
const courseSearchUrl = @json(route('courses.search'));
const SEARCH_DELAY_MS = 300;

let searchTimeout;
let searchController = null;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[ch]));
}
// It's a small function that builds one table row containing a message, used when there are no courses to show
function messageRow(text, extraClass = '') {
    return `<tr><td colspan="8" class="${extraClass}">${escapeHtml(text)}</td></tr>`;
}

async function searchCourses(search) {
    // Cancel any in-flight request so an older response can never overwrite a newer one.
    if (searchController) {
        searchController.abort();
    }
    searchController = new AbortController();

    const params = new URLSearchParams({ search });
    courseStatus.textContent = 'Searching...';

    try {
        const response = await fetch(`${courseSearchUrl}?${params}`, {
            //"It tells Laravel that this request was made by JavaScript, not by normal page browsing, so Laravel can reply with JSON or an error code instead of redirecting to a page.
            //"It marks the request as an AJAX request."
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: searchController.signal,
        });

        if (!response.ok) {
            throw new Error(`The server responded with status ${response.status}.`);
        }

        const courses = await response.json();

        courseResults.innerHTML = courses.length === 0
            ? messageRow('No courses found.')
            : courses.map(buildTableRow).join('');
        courseStatus.textContent = '';
    } catch (error) {
        if (error.name === 'AbortError') {
            return; // a newer search replaced this one
        }
        courseResults.innerHTML = messageRow('Could not load courses. Please check your connection and try again.', 'error');
        courseStatus.textContent = '';
        console.error('Course search failed:', error);
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchCourses(this.value.trim()), SEARCH_DELAY_MS);
});

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const id = encodeURIComponent(course.id);

    return `
        <tr>
            <td>${escapeHtml(course.id)}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${escapeHtml(course.created_by)}</td>
            <td>${escapeHtml(course.duration)} weeks</td>
            <td>${Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${course.is_active ? 'Yes' : 'No'}</td>
            <td>
                <a href="/courses/${id}">View</a>
                <a href="/courses/${id}/edit">Edit</a>
                <form action="/courses/${id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    `;
}
</script>
@endpush
