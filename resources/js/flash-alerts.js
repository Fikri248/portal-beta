const initializeFlashAlerts = () => {
    document.querySelectorAll('[data-dismissible-alert]').forEach(alert => {
        const close = alert.querySelector('[data-alert-close]');
        if (!close) return;
        let remaining = Number(alert.dataset.alertTimeout) || 5000;
        let timer = null;
        let startedAt = 0;
        let hovering = false;
        let focused = false;

        const pause = () => {
            if (timer === null) return;
            clearTimeout(timer);
            timer = null;
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
        };
        const dismiss = () => {
            pause();
            alert.remove();
        };
        const resume = () => {
            if (hovering || focused || document.hidden || timer !== null || !alert.isConnected) return;
            startedAt = Date.now();
            timer = setTimeout(dismiss, remaining);
        };
        close.hidden = false;
        close.addEventListener('click', dismiss);
        alert.addEventListener('mouseenter', () => { hovering = true; pause(); });
        alert.addEventListener('mouseleave', () => { hovering = false; resume(); });
        alert.addEventListener('focusin', () => { focused = true; pause(); });
        alert.addEventListener('focusout', event => {
            focused = alert.contains(event.relatedTarget);
            if (!focused) resume();
        });
        document.addEventListener('visibilitychange', () => document.hidden ? pause() : resume());
        resume();
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeFlashAlerts);
} else {
    initializeFlashAlerts();
}
