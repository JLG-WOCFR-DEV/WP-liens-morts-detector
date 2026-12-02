document.querySelectorAll('.blc-page-recheck').forEach((form) => {
    const button = form.querySelector('button');
    const status = form.querySelector('[role="status"]');
    const httpStatus = form.closest('article').querySelector('[data-blc-http-status]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.getAttribute('aria-disabled') === 'true') {
            return;
        }

        button.setAttribute('aria-disabled', 'true');
        status.textContent = status.dataset.pending;
        try {
            const response = await fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form) });
            const result = await response.json();
            const message = result.data?.message || status.dataset.error;
            const code = result.success ? result.data?.http_status : null;
            if (code) {
                httpStatus.textContent = code;
            }
            status.textContent = code ? `${message} HTTP ${code}.` : message;
        } catch {
            status.textContent = status.dataset.error;
        } finally {
            button.removeAttribute('aria-disabled');
        }
    });
});
