document.addEventListener('DOMContentLoaded', () => {
    const containerWelcome = document.getElementById('container_welcome');
    if (!containerWelcome) return;

    setTimeout(() => {
        containerWelcome.style.opacity = '0';

        setTimeout(() => {
            containerWelcome.style.display = 'none';
        }, 400); // mesmo tempo da transition (0.4s)
    }, 2000);
});