const installButton = document.getElementById('sr-install-app');
let installPrompt = null;

if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' })
            .catch((error) => {
                console.error('SafeRoute offline support could not be enabled.', error);
            });
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
    if (installButton) installButton.hidden = false;
});

window.addEventListener('appinstalled', () => {
    installPrompt = null;
    if (installButton) installButton.hidden = true;
});

if (installButton) {
    installButton.addEventListener('click', async () => {
        if (!installPrompt) return;
        installButton.disabled = true;

        try {
            await installPrompt.prompt();
            await installPrompt.userChoice;
        } catch (error) {
            console.error('SafeRoute installation prompt failed.', error);
        } finally {
            installPrompt = null;
            installButton.hidden = true;
            installButton.disabled = false;
        }
    });
}