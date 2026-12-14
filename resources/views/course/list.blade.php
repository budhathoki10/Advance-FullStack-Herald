@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1 class="mb-2 text-3xl font-bold">Courses</h1>
<p class="mb-5 text-slate-600">Browse and manage course records.</p>
    <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Create Course</a>

    <div class="mt-6 max-w-md">
        <label class="mb-1 block text-sm font-medium" for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>
    <p id="course-status" class="search-status" role="status" aria-live="polite"></p>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm"><table class="w-full min-w-[700px] border-collapse text-left text-sm">
        <thead>
            <tr class="hover:bg-slate-50">
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">ID</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Name</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Created By</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Duration</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Fee</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Difficulty</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Active</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="hover:bg-slate-50">
                    <td class="border-b px-4 py-3">{{ $course->id }}</td>
                    <td class="border-b px-4 py-3">{{ $course->name }}</td>
                    <td class="border-b px-4 py-3">{{ $course->user->name }}</td>
                    <td class="border-b px-4 py-3">{{ $course->duration }} weeks</td>
                    <td class="border-b px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                    <td class="border-b px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="border-b px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">
                        <a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr class="hover:bg-slate-50">
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div>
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
    return `<tr class="hover:bg-slate-50"><td colspan="8" class="${extraClass}">${escapeHtml(text)}</td></tr>`;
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
        <tr class="hover:bg-slate-50">
            <td class="border-b px-4 py-3">${escapeHtml(course.id)}</td>
            <td class="border-b px-4 py-3">${escapeHtml(course.name)}</td>
            <td class="border-b px-4 py-3">${escapeHtml(course.created_by)}</td>
            <td class="border-b px-4 py-3">${escapeHtml(course.duration)} weeks</td>
            <td class="border-b px-4 py-3">${Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
            <td class="border-b px-4 py-3">${escapeHtml(course.difficulty)}</td>
            <td class="border-b px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
            <td class="border-b px-4 py-3">
                <a class="font-medium text-blue-700 hover:underline" href="/courses/${id}">View</a>
                <a class="font-medium text-blue-700 hover:underline" href="/courses/${id}/edit">Edit</a>
                <form action="/courses/${id}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Delete</button>
                </form>
            </td>
        </tr>
    `;
}
</script>
@endpush
