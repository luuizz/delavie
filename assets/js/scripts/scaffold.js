const btnScaffold = document.querySelector('.js-btn-scaffold');
const areaInfos = document.querySelector('.s-ficha .all-ficha-tecnica');
const btnText = btnScaffold.querySelector('.text');
const btnIcon = btnScaffold.querySelector('i');

btnScaffold.addEventListener('click', () => {
    areaInfos.classList.toggle('expanded');

    const isExpanded = areaInfos.classList.contains('expanded');
    btnScaffold.setAttribute('aria-expanded', isExpanded);

    if (isExpanded) {
        btnText.textContent = 'Ver menos';
        btnIcon.classList.replace('fa-chevron-down', 'fa-chevron-up');
    } else {
        btnText.textContent = 'Ver mais';
        btnIcon.classList.replace('fa-chevron-up', 'fa-chevron-down');
    }
});
