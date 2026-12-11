</main>
<footer class="site-footer">Gestion Quincaillerie · <?= date('Y') ?></footer>
<script src="/js/network.js" defer></script>
<script>
    document.addEventListener('input', function (event) {
        const field = event.target;
        if (!field.matches('[data-debounce-search]')) {
            return;
        }

        window.clearTimeout(field.searchTimer);
        field.searchTimer = window.setTimeout(function () {
            field.form.requestSubmit();
        }, 350);
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post') {
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) {
            return;
        }

        button.dataset.originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Traitement en cours…';
        form.setAttribute('aria-busy', 'true');
        window.setTimeout(function () {
            button.disabled = false;
            button.textContent = button.dataset.originalText;
            form.removeAttribute('aria-busy');
        }, 10000);
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[aria-busy="true"]').forEach(function (form) {
            const button = form.querySelector('button[type="submit"]');
            if (button && button.dataset.originalText) {
                button.disabled = false;
                button.textContent = button.dataset.originalText;
            }
            form.removeAttribute('aria-busy');
        });
    });
</script>
