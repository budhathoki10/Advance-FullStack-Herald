<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group search-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off">
    </div>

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

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page" role="status" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="btn" disabled>Next</button>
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
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${id}">View</a>
                        <a href="/students/${id}/edit">Edit</a>
                        <form action="/students/${id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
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
                    <td colspan="5" class="error">Could not load students. Please check your connection and try again.</td>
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
