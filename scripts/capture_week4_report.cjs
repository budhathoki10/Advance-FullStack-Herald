const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const baseUrl = process.argv[2] || 'http://127.0.0.1:8001';
const outputDir = path.resolve(process.argv[3] || 'storage/app/week4-report-assets');
const edgePath = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const profileDir = path.join(outputDir, 'edge-profile-capture');
const debugPort = 9333;

const userA = {
    name: 'Week 4 User A',
    email: 'week4.usera@example.com',
    password: 'Password123!',
};
const userB = {
    name: 'Week 4 User B',
    email: 'week4.userb@example.com',
    password: 'Password123!',
};
const admin = {
    email: 'admin@example.com',
    password: 'Admin@123',
};

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

class CdpClient {
    constructor(url) {
        this.url = url;
        this.nextId = 1;
        this.pending = new Map();
    }

    async connect() {
        this.ws = new WebSocket(this.url);
        await new Promise((resolve, reject) => {
            this.ws.addEventListener('open', resolve, { once: true });
            this.ws.addEventListener('error', reject, { once: true });
        });
        this.ws.addEventListener('message', (event) => {
            const message = JSON.parse(event.data);
            if (!message.id) return;
            const pending = this.pending.get(message.id);
            if (!pending) return;
            this.pending.delete(message.id);
            if (message.error) pending.reject(new Error(JSON.stringify(message.error)));
            else pending.resolve(message.result);
        });
    }

    send(method, params = {}) {
        const id = this.nextId++;
        return new Promise((resolve, reject) => {
            this.pending.set(id, { resolve, reject });
            this.ws.send(JSON.stringify({ id, method, params }));
        });
    }

    close() {
        this.ws.close();
    }
}

async function waitForDebugEndpoint() {
    for (let attempt = 0; attempt < 100; attempt += 1) {
        try {
            const response = await fetch(`http://127.0.0.1:${debugPort}/json/version`);
            if (response.ok) return;
        } catch (_) {
            // Edge is still starting.
        }
        await sleep(100);
    }
    throw new Error('Edge debugging endpoint did not start.');
}

async function main() {
    fs.mkdirSync(outputDir, { recursive: true });
    if (!profileDir.startsWith(outputDir)) throw new Error('Unsafe profile path.');
    fs.rmSync(profileDir, { recursive: true, force: true });

    const edge = spawn(edgePath, [
        '--headless=new',
        '--disable-gpu',
        '--no-first-run',
        '--no-default-browser-check',
        `--remote-debugging-port=${debugPort}`,
        `--user-data-dir=${profileDir}`,
        '--window-size=1440,900',
        'about:blank',
    ], { windowsHide: true, stdio: 'ignore' });

    try {
        await waitForDebugEndpoint();
        const targetResponse = await fetch(
            `http://127.0.0.1:${debugPort}/json/new?${encodeURIComponent(baseUrl + '/register')}`,
            { method: 'PUT' },
        );
        const target = await targetResponse.json();
        const cdp = new CdpClient(target.webSocketDebuggerUrl);
        await cdp.connect();

        await cdp.send('Page.enable');
        await cdp.send('Runtime.enable');
        await cdp.send('Network.enable');
        await cdp.send('Emulation.setDeviceMetricsOverride', {
            width: 1440,
            height: 900,
            deviceScaleFactor: 1,
            mobile: false,
        });

        const evaluate = async (expression) => {
            const result = await cdp.send('Runtime.evaluate', {
                expression,
                awaitPromise: true,
                returnByValue: true,
            });
            if (result.exceptionDetails) {
                const detail = result.exceptionDetails.exception?.description
                    || result.exceptionDetails.text
                    || 'Browser evaluation failed.';
                throw new Error(detail);
            }
            return result.result.value;
        };

        const waitForReady = async () => {
            for (let attempt = 0; attempt < 100; attempt += 1) {
                try {
                    if (await evaluate('document.readyState === "complete"')) {
                        await sleep(300);
                        return;
                    }
                } catch (_) {
                    // The previous document is being replaced.
                }
                await sleep(100);
            }
            throw new Error('Page did not finish loading.');
        };

        const navigate = async (pathname) => {
            const url = pathname.startsWith('http') ? pathname : baseUrl + pathname;
            await cdp.send('Page.navigate', { url });
            await waitForReady();
        };

        const screenshot = async (name) => {
            await waitForReady();
            const result = await cdp.send('Page.captureScreenshot', {
                format: 'png',
                fromSurface: true,
                captureBeyondViewport: false,
            });
            fs.writeFileSync(path.join(outputDir, name), Buffer.from(result.data, 'base64'));
        };

        const submitForm = async (values, selector = 'main form') => {
            const payload = JSON.stringify(values);
            await evaluate(`(() => {
                const values = ${payload};
                for (const [name, value] of Object.entries(values)) {
                    const matches = [...document.querySelectorAll('[name="' + name + '"]')];
                    const element = matches.find((candidate) => candidate.type === 'checkbox') || matches[0];
                    if (!element) throw new Error('Missing field: ' + name);
                    if (element.type === 'checkbox') element.checked = Boolean(value);
                    else element.value = value;
                    element.dispatchEvent(new Event('input', { bubbles: true }));
                    element.dispatchEvent(new Event('change', { bubbles: true }));
                }
                const form = document.querySelector(${JSON.stringify(selector)});
                if (!form) throw new Error('Form not found: ' + ${JSON.stringify(selector)});
                form.requestSubmit();
                return true;
            })()`);
            await sleep(900);
            await waitForReady();
        };

        const fillForm = async (values) => {
            const payload = JSON.stringify(values);
            await evaluate(`(() => {
                const values = ${payload};
                for (const [name, value] of Object.entries(values)) {
                    const matches = [...document.querySelectorAll('[name="' + name + '"]')];
                    const element = matches.find((candidate) => candidate.type === 'checkbox') || matches[0];
                    if (!element) throw new Error('Missing field: ' + name);
                    if (element.type === 'checkbox') element.checked = Boolean(value);
                    else element.value = value;
                    element.dispatchEvent(new Event('input', { bubbles: true }));
                    element.dispatchEvent(new Event('change', { bubbles: true }));
                }
                return true;
            })()`);
            await sleep(150);
        };

        const logout = async () => {
            await evaluate(`(() => {
                const form = document.querySelector('form[action$="/logout"]');
                if (!form) throw new Error('Logout form not found.');
                form.requestSubmit();
                return true;
            })()`);
            await sleep(800);
            await waitForReady();
        };

        const login = async (account) => {
            await navigate('/login');
            await submitForm({ email: account.email, password: account.password });
        };

        const register = async (account) => {
            await navigate('/register');
            await submitForm({
                name: account.name,
                email: account.email,
                password: account.password,
                password_confirmation: account.password,
            });
        };

        const courseValues = (name, description) => ({
            name,
            description,
            duration: '8',
            fee: '15000.50',
            difficulty: 'medium',
            is_active: true,
        });

        const getSessionCookie = async () => {
            const result = await cdp.send('Network.getAllCookies');
            const cookie = result.cookies.find((item) => item.name.includes('session'));
            return cookie ? cookie.value : null;
        };

        await navigate('/register');
        await screenshot('01-registration-form.png');

        await submitForm({
            name: '',
            email: 'invalid-email',
            password: 'short',
            password_confirmation: 'different',
        });
        await screenshot('02-registration-validation.png');

        await register(userA);
        await screenshot('03-user-a-registration-success.png');

        await navigate('/courses/create');
        await fillForm(courseValues('User A Laravel Course', 'Course created and owned by Week 4 User A.'));
        await screenshot('04-user-a-course-form.png');
        await submitForm(courseValues('User A Laravel Course', 'Course created and owned by Week 4 User A.'));
        await screenshot('05-user-a-course-created.png');
        const userACourseUrl = await evaluate(`[...document.querySelectorAll('main a')].find((link) => link.textContent.trim() === 'View')?.href`);
        const userAEditUrl = await evaluate(`[...document.querySelectorAll('main a')].find((link) => link.textContent.trim() === 'Edit')?.href`);

        await navigate(userAEditUrl);
        await fillForm(courseValues('User A Laravel Course - Edited', 'User A edited this course successfully.'));
        await screenshot('06-user-a-course-edit-form.png');
        await submitForm(courseValues('User A Laravel Course - Edited', 'User A edited this course successfully.'));
        await screenshot('07-user-a-course-edited.png');
        await logout();

        await register(userB);
        await screenshot('08-user-b-registration-success.png');

        await navigate('/courses/create');
        await submitForm(courseValues('User B PHP Course', 'Course created and owned by Week 4 User B.'));
        await screenshot('09-user-b-course-created.png');
        const userBCourseUrl = await evaluate(`[...document.querySelectorAll('main a')].find((link) => link.textContent.trim() === 'View')?.href`);
        const userBEditUrl = await evaluate(`[...document.querySelectorAll('main a')].find((link) => link.textContent.trim() === 'Edit')?.href`);

        await navigate(userBEditUrl);
        await submitForm(courseValues('User B PHP Course - Edited', 'User B edited this course successfully.'));
        await screenshot('10-user-b-course-edited.png');
        await logout();

        await navigate('/login');
        const guestSession = await getSessionCookie();
        await submitForm({ email: userA.email, password: 'IncorrectPassword!' });
        await screenshot('11-invalid-login.png');

        await submitForm({ email: userA.email, password: userA.password });
        const authenticatedSession = await getSessionCookie();
        await screenshot('12-user-a-login-success.png');

        await navigate(userBCourseUrl);
        await screenshot('13-owner-isolation-forbidden.png');

        await navigate('/courses');
        await logout();
        await login(admin);
        await screenshot('14-admin-login-all-courses.png');

        await navigate(userAEditUrl);
        await submitForm(courseValues('User A Course - Admin Reviewed', 'Administrator edited User A course.'));
        await screenshot('15-admin-edited-user-a-course.png');

        await navigate(userBEditUrl);
        await submitForm(courseValues('User B Course - Admin Reviewed', 'Administrator edited User B course.'));
        await screenshot('16-admin-edited-user-b-course.png');

        await navigate('/courses');
        await screenshot('17-admin-final-course-list.png');
        await logout();
        await screenshot('18-logout-success.png');

        await navigate('/courses');
        await screenshot('19-protected-route-redirect.png');

        fs.writeFileSync(
            path.join(outputDir, 'browser-evidence.json'),
            JSON.stringify({
                sessionRegenerated: Boolean(
                    guestSession
                    && authenticatedSession
                    && guestSession !== authenticatedSession
                ),
                userACourseUrl,
                userBCourseUrl,
                finalUrl: await evaluate('location.href'),
            }, null, 2),
        );

        cdp.close();
    } finally {
        edge.kill();
    }
}

main().catch((error) => {
    console.error(error.stack || error.message || error);
    process.exitCode = 1;
});
