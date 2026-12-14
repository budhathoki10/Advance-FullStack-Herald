<x-layouts.app title="Students">
    <h1 class="mb-2 text-3xl font-bold">Students</h1>
<p class="mb-5 text-slate-600">Browse and manage student records.</p>
    <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Create Student</a>

    <div class="mt-6 max-w-md">
        <label class="mb-1 block text-sm font-medium" for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm"><table class="w-full min-w-[700px] border-collapse text-left text-sm">
        <thead>
            <tr class="hover:bg-slate-50">
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">ID</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Name</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Email</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Phone</th>
                <th class="border-b bg-slate-100 px-4 py-3 font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table></div>

    <div id="student-pagination" class="mt-5 flex flex-wrap items-center gap-3">
        <button type="button" id="student-previous" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page" role="status" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50" disabled>Next</button>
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
                <tr class="hover:bg-slate-50">
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        let studentTableRows = '';

        data.students.forEach(student => {
            const id = encodeURIComponent(student.id);
            studentTableRows += `
                <tr class="hover:bg-slate-50">
                    <td class="border-b px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="border-b px-4 py-3">${escapeHtml(student.name)}</td>
                    <td class="border-b px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="border-b px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">
                        <a class="font-medium text-blue-700 hover:underline" href="/students/${id}">View</a>
                        <a class="font-medium text-blue-700 hover:underline" href="/students/${id}/edit">Edit</a>
                        <form action="/students/${id}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Delete</button>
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
                <tr class="hover:bg-slate-50">
                    <td colspan="5" class="px-4 py-3 text-red-600">Could not load students. Please check your connection and try again.</td>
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
