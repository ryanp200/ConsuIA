window.addEventListener('scroll', function () {
    const navTexto = document.querySelectorAll('nav a');
    const hamburgerMenu = document.getElementById('menu-hamburguer');
    const fontSize = parseFloat(getComputedStyle(document.body).fontSize);
    const tamanhoTela = fontSize * 78;

    navTexto.forEach(link => {
        if (window.scrollY > tamanhoTela) {
            link.classList.add('scroll');
        } else {
            link.classList.remove('scroll');
        }
    });

    if (hamburgerMenu) {
        if (window.scrollY > tamanhoTela) {
            hamburgerMenu.classList.add('scroll');
        } else {
            hamburgerMenu.classList.remove('scroll');
        }
    }
});
