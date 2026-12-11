(function() {
    const statusBanner = document.getElementById('network-status-banner');
    const statusText = document.getElementById('network-status-text');
    const statusIcon = document.getElementById('network-status-icon');

    function updateOnlineStatus() {
        if (navigator.onLine) {
            if (statusBanner) {
                statusBanner.classList.remove('offline');
                statusBanner.classList.add('online');
                statusBanner.style.display = 'none';
            }
        } else {
            if (statusBanner) {
                statusBanner.classList.remove('online');
                statusBanner.classList.add('offline');
                statusBanner.style.display = 'block';
            }
        }
    }

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);

    updateOnlineStatus();

    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form[data-safe-submit]');

        forms.forEach(function(form) {
            const submitButton = form.querySelector('button[type="submit"]');
            const originalAction = form.action;
            const originalMethod = form.method;

            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                if (!navigator.onLine) {
                    alert('Vous êtes hors ligne. Vérifiez votre connexion et réessayez.');
                    return;
                }

                const formData = new FormData(form);
                const submitData = Object.fromEntries(formData.entries());

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Envoi en cours...';
                }

                try {
                    const response = await fetch(originalAction, {
                        method: originalMethod.toUpperCase(),
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams(submitData)
                    });

                    const contentType = response.headers.get('content-type');
                    let responseData;

                    if (contentType && contentType.includes('application/json')) {
                        responseData = await response.json();
                    } else {
                        responseData = await response.text();
                    }

                    if (response.ok || response.redirected) {
                        if (response.redirected) {
                            window.location.href = response.url;
                        } else if (responseData.redirect) {
                            window.location.href = responseData.redirect;
                        } else {
                            window.location.reload();
                        }
                    } else {
                        throw new Error(responseData.error || responseData.message || 'Erreur lors de l\'envoi');
                    }
                } catch (error) {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = 'Réessayer';
                    }

                    alert('Erreur réseau : ' + error.message + '. Veuillez réessayer.');
                }
            });
        });
    });
})();
