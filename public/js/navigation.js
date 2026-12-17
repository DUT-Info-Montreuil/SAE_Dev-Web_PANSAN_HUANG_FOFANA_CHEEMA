
const additionalContentBtnOpen = document.querySelector('.form-search-advanced .btn-additional-info')
const additionalContentBtnClose = document.querySelector('.form-search-advanced .wrap-additional-search-submit .additional-close-btn');
const additionalContentDiv  = document.querySelector('.form-search-advanced .wrapper-search-additional');

additionalContentBtnOpen.addEventListener('click', () => {
	additionalContentBtnOpen.style.display = 'none';
	additionalContentDiv.classList.add('add-active');
})

additionalContentBtnClose.addEventListener('click', () => {
	additionalContentBtnOpen.style.display = 'inline-block';
	additionalContentDiv.classList.remove('add-active');
})

const hamburgerMobileNavBtn = document.querySelector('header .hamburger-btn');
const windowPanelHamburger = document.querySelector('header .navigation-mobile');
const closeWindowPanelBtn = document.querySelector('.navigation-mobile .close-section .close-mobile-window');

hamburgerMobileNavBtn.addEventListener('click', () => {
    windowPanelHamburger.style.width = '280px';
})

closeWindowPanelBtn.addEventListener('click', () => {
    windowPanelHamburger.style.width = '0px';

})