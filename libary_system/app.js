document.querySelectorAll('.flash').forEach((flash) => {
    window.setTimeout(() => {
        flash.style.opacity = '0';
        flash.style.transform = 'translateY(-8px)';
    }, 3000);
});
