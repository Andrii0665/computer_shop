(function () {
    const form = document.getElementById('category-filter');

    if (!form) {
        return;
    }

    const onCatalog = location.pathname === new URL(form.action).pathname;
    let request = null;

    async function load(url) {
        if (request) {
            request.abort();
        }

        request = new AbortController();

        const response = await fetch(url, { signal: request.signal });

        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');

        document.getElementById('main').innerHTML = page.getElementById('main').innerHTML;
    }

    form.addEventListener('change', async () => {
        if (!onCatalog) {
            form.submit();
            return;
        }

        const query = new URLSearchParams(new FormData(form)).toString();
        const url = form.action + (query ? '?' + query : '');

        try {
            await load(url);
            history.pushState(null, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') {
                form.submit();
            }
        }
    });

    window.addEventListener('popstate', () => {
        const selected = [...new URLSearchParams(location.search)]
            .filter(([key]) => key.startsWith('category'))
            .map(([, value]) => value);

        form.querySelectorAll('input[type="checkbox"]').forEach((box) => {
            box.checked = selected.includes(box.value);
        });

        load(location.href).catch((error) => {
            if (error.name !== 'AbortError') {
                location.reload();
            }
        });
    });
})();
