/**
 * Global progressive enhancement:
 * Membuat semua form pencarian/filter (method="GET") dan link paginasi di dalam
 * #main-content bekerja secara langsung tanpa reload halaman penuh.
 */
export function initLiveSearch() {
    const mainEl = document.getElementById('main-content');
    if (!mainEl) {
        return;
    }

    let activeController = null;
    let debounceTimer = null;

    const isEligibleGetForm = (form) => {
        if (!form || form.tagName !== 'FORM') {
            return false;
        }
        if (!mainEl.contains(form)) {
            return false;
        }
        if (form.hasAttribute('data-no-ajax') || form.getAttribute('target')) {
            return false;
        }
        return (form.getAttribute('method') || 'GET').toUpperCase() === 'GET';
    };

    const captureFocusInfo = () => {
        const el = document.activeElement;
        if (!el || !mainEl.contains(el)) {
            return null;
        }
        if (!['INPUT', 'SELECT', 'TEXTAREA'].includes(el.tagName)) {
            return null;
        }

        let selectionStart = null;
        let selectionEnd = null;
        try {
            if (typeof el.selectionStart === 'number') {
                selectionStart = el.selectionStart;
                selectionEnd = el.selectionEnd;
            }
        } catch {
            // Some input types (e.g., date, number) do not support selectionStart
        }

        return {
            id: el.id || null,
            name: el.getAttribute('name') || null,
            tagName: el.tagName,
            selectionStart,
            selectionEnd,
        };
    };

    const restoreFocus = (focusInfo) => {
        if (!focusInfo) {
            return;
        }

        let target = null;
        if (focusInfo.id) {
            target = mainEl.querySelector(`#${CSS.escape(focusInfo.id)}`);
        }
        if (!target && focusInfo.name) {
            target = mainEl.querySelector(
                `form[method="GET" i] ${focusInfo.tagName.toLowerCase()}[name="${CSS.escape(focusInfo.name)}"]`
            );
        }
        if (!target) {
            return;
        }

        target.focus({ preventScroll: true });
        if (focusInfo.selectionStart !== null && typeof target.setSelectionRange === 'function') {
            try {
                target.setSelectionRange(focusInfo.selectionStart, focusInfo.selectionEnd);
            } catch {
                // Ignore if input type does not support setSelectionRange
            }
        }
    };

    const buildFormUrl = (form) => {
        const action = form.getAttribute('action') || window.location.pathname;
        const url = new URL(action, window.location.origin);
        const params = new URLSearchParams(new FormData(form));
        url.search = params.toString();
        return url.toString();
    };

    const setLoading = (loading) => {
        mainEl.classList.toggle('opacity-70', loading);
        mainEl.classList.toggle('transition-opacity', loading);
        mainEl.classList.toggle('duration-150', loading);
        mainEl.setAttribute('aria-busy', loading ? 'true' : 'false');
    };

    const fetchAndSwap = async (url, { pushHistory = true, replaceHistory = false, focusInfo = null } = {}) => {
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        const { signal } = activeController;

        setLoading(true);

        try {
            const response = await fetch(url, {
                method: 'GET',
                signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'text/html',
                },
            });

            if (!response.ok) {
                window.location.href = url;
                return;
            }

            // If redirected to login or outside current path unexpectedly, do full navigation
            if (response.redirected && new URL(response.url).pathname === '/login') {
                window.location.href = response.url;
                return;
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newMain = doc.getElementById('main-content');

            if (!newMain) {
                window.location.href = url;
                return;
            }

            mainEl.innerHTML = newMain.innerHTML;
            if (doc.title) {
                document.title = doc.title;
            }

            const finalUrl = response.url || url;
            if (pushHistory) {
                window.history.pushState({ liveSearch: true }, '', finalUrl);
            } else if (replaceHistory) {
                window.history.replaceState({ liveSearch: true }, '', finalUrl);
            }

            restoreFocus(focusInfo);
        } catch (err) {
            if (err.name === 'AbortError') {
                return;
            }
            window.location.href = url;
        } finally {
            if (activeController?.signal === signal) {
                setLoading(false);
                activeController = null;
            }
        }
    };

    // 1. Intercept form GET submission (Enter / klik tombol Filter/Cari)
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!isEligibleGetForm(form)) {
            return;
        }

        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchAndSwap(buildFormUrl(form), {
            pushHistory: true,
            focusInfo: captureFocusInfo(),
        });
    });

    // 2. Live search saat mengetik (debounced 300ms)
    document.addEventListener('input', (e) => {
        const target = e.target;
        if (!target || !['INPUT', 'TEXTAREA'].includes(target.tagName)) {
            return;
        }
        if (!isEligibleGetForm(target.form) || !target.getAttribute('name')) {
            return;
        }

        const type = (target.getAttribute('type') || 'text').toLowerCase();
        if (['date', 'month', 'week', 'time', 'datetime-local', 'checkbox', 'radio', 'file', 'hidden'].includes(type)) {
            return;
        }

        clearTimeout(debounceTimer);
        const form = target.form;
        debounceTimer = setTimeout(() => {
            fetchAndSwap(buildFormUrl(form), {
                pushHistory: false,
                replaceHistory: true,
                focusInfo: captureFocusInfo(),
            });
        }, 300);
    });

    // 3. Instant filter saat select / tanggal / checkbox berubah
    document.addEventListener('change', (e) => {
        const target = e.target;
        if (!target || !['SELECT', 'INPUT'].includes(target.tagName)) {
            return;
        }
        if (!isEligibleGetForm(target.form) || !target.getAttribute('name')) {
            return;
        }

        if (target.tagName === 'INPUT') {
            const type = (target.getAttribute('type') || 'text').toLowerCase();
            if (!['date', 'month', 'week', 'time', 'datetime-local', 'checkbox', 'radio', 'hidden'].includes(type)) {
                return;
            }
        }

        clearTimeout(debounceTimer);
        fetchAndSwap(buildFormUrl(target.form), {
            pushHistory: true,
            focusInfo: captureFocusInfo(),
        });
    });

    // 4. Intercept tombol Reset / tab filter di dalam form GET & link paginasi
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
            return;
        }

        const link = e.target.closest('a[href]');
        if (!link || !mainEl.contains(link)) {
            return;
        }
        if (link.hasAttribute('download') || link.getAttribute('target') || link.hasAttribute('data-no-ajax')) {
            return;
        }
        if (link.origin !== window.location.origin) {
            return;
        }

        const inGetForm = isEligibleGetForm(link.closest('form'));
        const inPagination = Boolean(link.closest('nav[aria-label*="Pagination"], .pagination'));

        if (!inGetForm && !inPagination) {
            return;
        }

        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchAndSwap(link.href, { pushHistory: true });
    });

    // 5. Dukung tombol Back / Forward browser
    window.addEventListener('popstate', () => {
        fetchAndSwap(window.location.href, { pushHistory: false });
    });
}

