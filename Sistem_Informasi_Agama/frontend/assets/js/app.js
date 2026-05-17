// frontend/assets/js/app.js
(function(){
    // Sidebar toggle (mobile)
    const t = document.getElementById('sidebarToggle');
    if (t) t.addEventListener('click', () => {
        document.querySelector('.sidebar')?.classList.toggle('show');
    });

    // Loading bar
    const bar = document.createElement('div');
    bar.className = 'loading-bar';
    document.body.appendChild(bar);
    window.addEventListener('beforeunload', () => bar.classList.add('show'));
    requestAnimationFrame(() => bar.classList.add('done'));
})();

// Toast helper global
window.toast = function(msg, type){
    let c = document.getElementById('toast-container');
    if (!c) { c = document.createElement('div'); c.id='toast-container'; document.body.appendChild(c); }
    const el = document.createElement('div');
    el.className = 'toast-item ' + (type || '');
    el.textContent = msg;
    c.appendChild(el);
    setTimeout(() => { el.style.opacity='0'; el.style.transform='translateX(20px)'; }, 3500);
    setTimeout(() => el.remove(), 4000);
};
