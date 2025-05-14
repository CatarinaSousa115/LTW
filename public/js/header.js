function initHeaderEvents() {
    const loginBtn = document.querySelector('#header-placeholder #login-btn');
    const logoutBtn = document.querySelector('#header-placeholder #profile-btn');
    const menuBtn = document.querySelector('#header-placeholder #mobile-menu');
    const nav = document.querySelector('#header-placeholder #nav-items');
    const navLinks = document.querySelectorAll('#header-placeholder nav a');

    // Highlight active page
    const currentPage = window.location.pathname.split('/').filter(segment => segment).pop();
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });

    // Login button
    if (loginBtn) {
        loginBtn.addEventListener('click', () => {
            window.location.href = 'pages/login.php';
        });
    }

    // Logout button
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();

            // Clear client-side login flag
            sessionStorage.removeItem('isLoggedIn');

            // Optional: notify server to destroy session
            fetch('../pages/logout.php')  // adjust path if needed
                .then(() => {
                    // Refresh the header state
                    initHeader();
                })
                .catch(err => console.error("Logout failed:", err));
        });
    }

    // Mobile menu toggle
    if (menuBtn && nav) {
        menuBtn.addEventListener('click', () => {
            nav.classList.toggle('show');
        });
    }

    // Initialize the login/logout button visibility
    initHeader();

    function initHeader() {
        const phpLoggedIn = document.getElementById('php-session-check')?.value === 'true';
        const jsLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
        const isLoggedIn = phpLoggedIn || jsLoggedIn;

        const loginBtn = document.getElementById('login-btn');
        const logoutBtn = document.getElementById('profile-btn');

        if (loginBtn && logoutBtn) {
            loginBtn.style.display = isLoggedIn ? 'none' : 'block';
            logoutBtn.style.display = isLoggedIn ? 'block' : 'none';
        }

        // Optional cleanup: remove from URL
        if (window.location.search.includes('from_login=1')) {
            sessionStorage.setItem('isLoggedIn', 'true');
            history.replaceState({}, '', window.location.pathname);
        }
    }
}
