/* main.js — Shared UI behaviours for all orhues pages */

function initNav() {
    var nav = document.getElementById('main-nav');
    if (!nav) return;
    var shrink = nav.dataset.navShrink === 'true';
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            nav.classList.add('nav-scrolled');
            if (shrink) { nav.classList.remove('py-base'); nav.classList.add('py-2'); }
        } else {
            nav.classList.remove('nav-scrolled');
            if (shrink) { nav.classList.add('py-base'); nav.classList.remove('py-2'); }
        }
    }, { passive: true });
}

function initMobileMenu() {
    var hamburgerBtn = document.getElementById('hamburger-btn');
    var mobileMenu   = document.getElementById('mobile-menu');
    var mobileClose  = document.getElementById('mobile-menu-close');
    if (!hamburgerBtn || !mobileMenu) return;

    function openMenu() {
        mobileMenu.classList.remove('mobile-menu-hidden');
        mobileMenu.classList.add('mobile-menu-open');
        hamburgerBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('menu-open');
    }
    function closeMenu() {
        mobileMenu.classList.remove('mobile-menu-open');
        mobileMenu.classList.add('mobile-menu-hidden');
        hamburgerBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('menu-open');
    }

    hamburgerBtn.addEventListener('click', openMenu);
    if (mobileClose) mobileClose.addEventListener('click', closeMenu);
    mobileMenu.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', closeMenu);
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });
}

function initReveal() {
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) entry.target.classList.add('active');
        });
    }, { root: null, rootMargin: '0px', threshold: 0.15 });
    document.querySelectorAll('.reveal, .reveal-right').forEach(function(el) { observer.observe(el); });
}

function initStatsCountUp() {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var statNumbers = document.querySelectorAll('[data-count-target]');
    if (!statNumbers.length) return;

    var statsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (!entry.isIntersecting) return;
            statsObserver.unobserve(entry.target);
            var el = entry.target;
            var label = el.nextElementSibling;
            el.classList.add('counting');
            if (label) label.classList.add('counting');
            var targetVal = parseInt(el.dataset.countTarget, 10);
            var suffix    = el.dataset.countSuffix || '';
            var pad       = parseInt(el.dataset.countPad || '0', 10);
            if (reduced) {
                el.textContent = String(targetVal).padStart(pad, '0') + suffix;
                return;
            }
            var duration  = 1600;
            var startTime = performance.now();
            function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
            function tick(now) {
                var progress = Math.min((now - startTime) / duration, 1);
                var current  = Math.round(easeOut(progress) * targetVal);
                el.textContent = String(current).padStart(pad, '0') + suffix;
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });
    }, { threshold: 0.4 });
    statNumbers.forEach(function(el) { statsObserver.observe(el); });
}

function initScrollIndicator() {
    var scrollIndicator = document.querySelector('.scroll-indicator');
    if (!scrollIndicator) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 80) scrollIndicator.classList.add('hidden-indicator');
        else                      scrollIndicator.classList.remove('hidden-indicator');
    }, { passive: true });
}

function initBadgeGlow() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var badge = document.getElementById('badge-pill');
    if (badge) badge.classList.add('badge-pulse');
}

function initTypewriter() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var target = document.getElementById('typewriter-target');
    if (!target) return;
    var fullText = target.textContent.trim();
    target.textContent = '';
    setTimeout(function() {
        var charIndex = 0;
        var typeInterval = setInterval(function() {
            target.textContent += fullText[charIndex];
            charIndex++;
            if (charIndex >= fullText.length) {
                clearInterval(typeInterval);
                setTimeout(function() { target.classList.add('typing-done'); }, 1200);
            }
        }, 55);
    }, 200);
}

function initParallax() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.addEventListener('scroll', function() {
        document.querySelectorAll('[data-parallax]').forEach(function(el) {
            var speed = parseFloat(el.getAttribute('data-parallax'));
            el.style.transform = 'translateY(' + (window.scrollY * speed) + 'px)';
        });
    }, { passive: true });
}

document.addEventListener('DOMContentLoaded', function() {
    initNav();
    initMobileMenu();
    initReveal();
    initStatsCountUp();
    initScrollIndicator();
    initBadgeGlow();
    initTypewriter();
    initParallax();
});
