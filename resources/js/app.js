

import '../css/app.css';

import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');
const sidebarOverlay = document.getElementById('sidebarOverlay');

const setSidebarState = (isOpen) => {
    document.body.classList.toggle('sidebar-open', isOpen);
};

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => setSidebarState(true));
}

if (sidebarClose) {
    sidebarClose.addEventListener('click', () => setSidebarState(false));
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', () => setSidebarState(false));
}

document.querySelectorAll('.sidebar a').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 992) {
            setSidebarState(false);
        }
    });
});
