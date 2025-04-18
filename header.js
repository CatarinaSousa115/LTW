// header.js
function initHeaderEvents() {
    const loginBtn = document.querySelector('#header-placeholder #login-btn');
    const menuBtn = document.querySelector('#header-placeholder #mobile-menu');
    const nav = document.querySelector('#header-placeholder #nav-items');
    const tutorsLink = document.querySelector('#header-placeholder #nav-tutors');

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

    if (tutorsLink) {
        tutorsLink.classList.add('active');
        tutorsLink.addEventListener('click', (e) => {
            e.preventDefault();
            alert('You clicked Tutors!');
        });
    }
}
