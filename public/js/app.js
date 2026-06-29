const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
const appUrl = document.querySelector('meta[name="app-url"]')?.getAttribute('content') || '';

document.querySelectorAll('.ajax-form').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = form.querySelector('.ajax-message');
        const action = form.dataset.action;
        const response = await fetch(`${appUrl}/ajax/${action}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: new FormData(form),
        });
        const data = await response.json();
        if (message) {
            message.textContent = data.message || 'Saved';
            message.classList.toggle('is-error', !data.ok);
        }
    });
});

document.querySelectorAll('[data-ajax-action]').forEach((button) => {
    button.addEventListener('click', async () => {
        const action = button.dataset.ajaxAction;
        const body = new FormData();
        body.append('resource', button.dataset.resource || 'general');

        if (action === 'export') {
            window.location.href = `${appUrl}/ajax/${action}?resource=${encodeURIComponent(button.dataset.resource || 'general')}`;
            return;
        }

        const response = await fetch(`${appUrl}/ajax/${action}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body,
        });
        const data = await response.json();
        button.textContent = data.ok ? 'Done' : 'Failed';
    });
});
