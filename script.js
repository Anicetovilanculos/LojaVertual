const toggleBtn = document.getElementById('toggleTheme');
const html = document.documentElement;

function setTheme(theme) {
    html.setAttribute('data-theme', theme);
    document.cookie = `tema=${theme}; path=/; max-age=${60*60*24*365}`;
    if (toggleBtn) toggleBtn.textContent = theme === 'escuro' ? '☀️' : '🌙';
}

if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
        const current = html.getAttribute('data-theme');
        setTheme(current === 'escuro' ? 'claro' : 'escuro');
    });
}

function openFullscreen(imgSrc) {
    const overlay = document.createElement('div');
    overlay.className = 'fullscreen-modal';
    overlay.innerHTML = `<span class="close">&times;</span><img src="${imgSrc}">`;
    document.body.appendChild(overlay);
    overlay.addEventListener('click', (e) => { if(e.target === overlay || e.target.classList.contains('close')) overlay.remove(); });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.img-fullscreen').forEach(img => {
        img.style.cursor = 'pointer';
        img.addEventListener('click', (e) => openFullscreen(img.src));
    });
    setTimeout(() => { document.querySelectorAll('.alert').forEach(a => a.remove()); }, 5000);
});