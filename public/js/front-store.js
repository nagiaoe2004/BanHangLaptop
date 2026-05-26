document.addEventListener('DOMContentLoaded', () => {
    const heroMain = document.querySelector('.hero-main');
    const slides = heroMain ? [...heroMain.querySelectorAll('.slide')] : [];
    const dots = heroMain ? [...heroMain.querySelectorAll('.slider-dots .dot')] : [];
    let current = 0;

    const showSlide = (index) => {
        if (!slides.length) return;
        const i = ((index % slides.length) + slides.length) % slides.length;
        slides.forEach((slide, j) => slide.classList.toggle('active', j === i));
        dots.forEach((dot, j) => dot.classList.toggle('active', j === i));
        current = i;
    };

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index));
    });

    if (slides.length > 1) {
        setInterval(() => {
            showSlide(current + 1);
        }, 3500);
    }

    const endTime = Date.now() + (22 * 60 * 60 + 3 * 60 + 5) * 1000;
    const timerEls = {
        h: document.querySelector('[data-timer="h"]'),
        m: document.querySelector('[data-timer="m"]'),
        s: document.querySelector('[data-timer="s"]'),
    };

    const updateTimer = () => {
        const remain = Math.max(0, endTime - Date.now());
        const hours = Math.floor(remain / 3600000);
        const minutes = Math.floor((remain % 3600000) / 60000);
        const seconds = Math.floor((remain % 60000) / 1000);
        if (timerEls.h) timerEls.h.textContent = String(hours).padStart(2, '0');
        if (timerEls.m) timerEls.m.textContent = String(minutes).padStart(2, '0');
        if (timerEls.s) timerEls.s.textContent = String(seconds).padStart(2, '0');
    };

    updateTimer();
    setInterval(updateTimer, 1000);
});
