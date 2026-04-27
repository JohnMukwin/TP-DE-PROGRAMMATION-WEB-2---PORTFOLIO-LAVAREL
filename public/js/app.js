// app.js
document.addEventListener('DOMContentLoaded', () => {
    const slide = document.querySelector('.slide');
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');

    if (!slide || !nextBtn || !prevBtn) {
        console.warn("Carrousel elements not found");
        return;
    }

    function moveNext() {
        const items = slide.querySelectorAll('.item');
        if (items.length < 3) return;
        slide.appendChild(items[0]); // premier → dernier
    }

    function movePrev() {
        const items = slide.querySelectorAll('.item');
        if (items.length < 3) return;
        slide.insertBefore(items[items.length - 1], items[0]); // dernier → premier
    }

    nextBtn.addEventListener('click', moveNext);
    prevBtn.addEventListener('click', movePrev);

    // Optionnel : auto-slide (décommente si voulu)
    // let auto = setInterval(moveNext, 5000);
    // slide.addEventListener('mouseenter', () => clearInterval(auto));
    // slide.addEventListener('mouseleave', () => auto = setInterval(moveNext, 5000));
});