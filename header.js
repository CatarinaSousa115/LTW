function initHeaderEvents() {
    const loginBtn = document.querySelector('#header-placeholder #login-btn');
    const menuBtn = document.querySelector('#header-placeholder #mobile-menu');
    const nav = document.querySelector('#header-placeholder #nav-items');

    const navLinks = document.querySelectorAll('#header-placeholder nav a');

    if (loginBtn) {
        loginBtn.addEventListener('click', () => {
            window.location.href = 'login.html';
        });
    }

    if (menuBtn && nav) {
        menuBtn.addEventListener('click', () => {
            nav.classList.toggle('show');
        });
    }

    const currentPage = window.location.pathname.split('/').pop();

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });

}
