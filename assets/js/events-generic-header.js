///////////////  Events Generic / Header Resizes  \\\\\\\\\\\\\\\\
const generic_header = document.querySelector('.main-text h1');

window.addEventListener('scroll', () => {
    const scrollPos = window.scrollY;
    if (scrollPos > 50) {
        generic_header.classList.add('header-resize')
    } else {
        generic_header.classList.remove('header-resize')
    }
});