const hamburgerMobileNavBtn = document.querySelector('header .hamburger-btn');
const windowPanelHamburger = document.querySelector('header .navigation-mobile');
const closeWindowPanelBtn = document.querySelector('.navigation-mobile .close-section .close-mobile-window');

hamburgerMobileNavBtn.addEventListener('click', () => {
    windowPanelHamburger.style.width = '280px';
})

closeWindowPanelBtn.addEventListener('click', () => {
    windowPanelHamburger.style.width = '0px';
})