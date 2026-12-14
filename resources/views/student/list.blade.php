<x-layouts.app title="Students">
    <h1 class="mb-2 text-3xl font-bold">Students</h1>

    <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Create Student</a>

    <div class="mt-4 max-w-[400px]">
        <label class="mb-1 block text-sm font-medium" for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off" class="w-full max-w-[400px] border border-gray-300 bg-white p-1.5 focus:outline-2 focus:outline-offset-2 focus:outline-blue-700">
    </div>

    <div class="mt-4 overflow-x-auto"><table class="w-full min-w-[700px] border-collapse text-left">
        <thead>
            <tr>
                <th class="border border-gray-300 px-2 py-2 font-bold">ID</th>
                <th class="border border-gray-300 px-2 py-2 font-bold">Name</th>
                <th class="border border-gray-300 px-2 py-2 font-bold">Email</th>
                <th class="border border-gray-300 px-2 py-2 font-bold">Phone</th>
                <th class="border border-gray-300 px-2 py-2 font-bold">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table></div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-4">
        <button type="button" id="student-previous" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400" disabled>Previous</button>
        <span id="student-page" role="status" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400" disabled>Next</button>
    </div>

    @push('scripts')
    <script>
    const studentDataUrl = @json(route('students.data'));
    const SEARCH_DELAY_MS = 300;

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, ch => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[ch]));
    }

    function renderStudents(data) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        let studentTableRows = '';

        data.students.forEach(student => {
            const id = encodeURIComponent(student.id);
            studentTableRows += `
                <tr>
                    <td class="border border-gray-300 px-2 py-2">${escapeHtml(student.id)}</td>
                    <td class="border border-gray-300 px-2 py-2">${escapeHtml(student.name)}</td>
                    <td class="border border-gray-300 px-2 py-2">${escapeHtml(student.email)}</td>
                    <td class="border border-gray-300 px-2 py-2">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap border border-gray-300 px-2 py-2">
                        <a class="text-blue-700 underline" href="/students/${id}">View</a>
                        <a class="text-blue-700 underline" href="/students/${id}/edit">Edit</a>
                        <form action="/students/${id}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off" class="w-full max-w-[400px] border border-gray-300 bg-white p-1.5 focus:outline-2 focus:outline-offset-2 focus:outline-blue-700">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        // Disable Previous on the first page.
        previousButton.disabled = currentStudentPage <= 1;

        // Disable Next on the last page.
        nextButton.disabled = currentStudentPage >= lastStudentPage;

        // Display the current page.
        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    async function loadStudents(page = 1) {
        const search = studentSearchInput.value.trim();

        const params = new URLSearchParams({ page });
        if (search !== '') {
            params.set('search', search);
        }

        // Abort the previous request, then create a new controller for this one.
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        try {
            const response = await fetch(`${studentDataUrl}?${params}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`The server responded with status ${response.status}.`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="border border-gray-300 px-2 py-2 text-red-700">Could not load students. Please check your connection and try again.</td>
                </tr>
            `;
            updateStudentPagination(1, 1);
            console.error('Student load failed:', error);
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
        studentSearchTimeout = setTimeout(() => loadStudents(1), SEARCH_DELAY_MS);
    });
    </script>
    @endpush
</x-layouts.app>
