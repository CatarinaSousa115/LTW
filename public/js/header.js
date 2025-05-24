document.addEventListener('DOMContentLoaded', () => {
    loadHeader(initHeaderEvents);
  });

function initHeaderEvents() {
    const loginBtn = document.querySelector('#header-placeholder #login-btn');
    const logoutBtn = document.querySelector('#header-placeholder #profile-btn');
    const menuBtn = document.querySelector('#header-placeholder #mobile-menu');
    const nav = document.querySelector('#header-placeholder nav.pages');
    const navLinks = document.querySelectorAll('#header-placeholder nav a');

    setupLogin(loginBtn);
    setupLogout(logoutBtn, initHeaderEvents);
    setupMobileMenu(menuBtn, nav);
    initSessionButtons(loginBtn, logoutBtn);
    highlightCurrentPage(navLinks);
}

function setupLogin(loginBtn) {
    if (!loginBtn) return;
    
    loginBtn.addEventListener('click', () => {
        window.location.href = 'pages/login.php';
    });
}

function setupLogout(logoutBtn, callback) {
    if (!logoutBtn) return;
    
    logoutBtn.addEventListener('click', (e) => {
        e.preventDefault();
        sessionStorage.removeItem('isLoggedIn');
        
        fetch('../../pages/logout.php')
        .then(() => callback && callback())
        .catch(err => console.error("Logout failed:", err));
    });
}
    
function setupMobileMenu(menuBtn, nav) {
    if (!menuBtn || !nav) return;
    
    menuBtn.addEventListener('click', () => {
        nav.classList.toggle('show');
    });
}

function highlightCurrentPage(navLinks) {
    const currentPage = window.location.pathname.split('/').filter(segment => segment).pop();
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });
}

function isUserLoggedIn() {
    const phpLoggedIn = document.getElementById('php-session-check')?.value === 'true';
    const jsLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
    return phpLoggedIn || jsLoggedIn;
}

function updateLoginState(loginBtn, logoutBtn) {
    const isLoggedIn = isUserLoggedIn();
    
    if (loginBtn && logoutBtn) {
        loginBtn.style.display = isLoggedIn ? 'none' : 'block';
        logoutBtn.style.display = isLoggedIn ? 'block' : 'none';
    }
}

function handleLoginRedirect() {
    if (window.location.search.includes('from_login=1')) {
        sessionStorage.setItem('isLoggedIn', 'true');
        history.replaceState({}, '', window.location.pathname);
    }
}

function initSessionButtons(loginBtn, logoutBtn) {
    handleLoginRedirect();
    updateLoginState(loginBtn, logoutBtn);
}

function loadHeader(callback) {
    fetch('/public/pages/header.php')
    .then(res => res.text())
    .then(html => {
        document.getElementById('header-placeholder').innerHTML = html;
        callback();
    })
    .catch(err => console.error("Erro ao carregar o header:", err));
}
 