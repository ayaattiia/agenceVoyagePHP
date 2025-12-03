// ANIMATIONS FADE-IN ET SLIDE-UP AU SCROLL

const fadeElements = document.querySelectorAll('.fade-in');
const slideElements = document.querySelectorAll('.slide-up');

function showOnScroll() {
    let trigger = window.innerHeight * 0.85;

    fadeElements.forEach(el => {
        if (el.getBoundingClientRect().top < trigger) {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }
    });

    slideElements.forEach(el => {
        if (el.getBoundingClientRect().top < trigger) {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }
    });
}

window.addEventListener('scroll', showOnScroll);
window.addEventListener('load', showOnScroll);
