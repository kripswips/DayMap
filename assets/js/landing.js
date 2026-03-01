'use strict';

/* Nav scroll effect */
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
}, { passive: true });

/* Mobile hamburger  */
const hamburger = document.getElementById('navHamburger');
const mobileNav = document.getElementById('navMobile');
hamburger?.addEventListener('click', () => {
    mobileNav.classList.toggle('open');
});
// Close on link click
mobileNav?.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => mobileNav.classList.remove('open'));
});

/* Scroll reveal */
const revealEls = document.querySelectorAll('[data-reveal]');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            // Stagger cards in a grid
            const siblings = entry.target.parentElement?.querySelectorAll('[data-reveal]');
            let delay = 0;
            if (siblings && siblings.length > 1) {
                siblings.forEach((el, idx) => { if (el === entry.target) delay = idx * 80; });
            }
            setTimeout(() => entry.target.classList.add('revealed'), delay);
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

revealEls.forEach(el => revealObserver.observe(el));

/* Strip duplication for seamless marquee */
const strip = document.querySelector('.strip-inner');
if (strip) {
    strip.innerHTML += strip.innerHTML; // duplicate for seamless loop
}

/* Smooth anchor scroll */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
