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