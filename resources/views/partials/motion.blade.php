{{-- Site-wide motion: scroll progress, hero Ken Burns + parallax + floating petals, word-wipe headings,
     3D card tilt, shimmer buttons, image parallax, staggered trust strip. All of it switches off for
     visitors who ask for reduced motion. Pure CSS + ~150 lines of JS, no libraries. --}}
<style>
.mo-progress{position:fixed;top:0;left:0;width:100%;height:3px;transform:scaleX(0);transform-origin:0 50%;background:linear-gradient(90deg,#944a00,#e67e22,#fed65b);z-index:9999;pointer-events:none}
body.site{animation:moPage .8s ease both}
@keyframes moPage{from{opacity:0}to{opacity:1}}

/* hero: slow Ken Burns on the active slide, parallax handled in JS through `translate` */
@keyframes moKen{from{scale:1.02}to{scale:1.13}}
.hero-slide.is-active>video,.hero-slide.is-active>img{animation:moKen 18s ease-in-out infinite alternate;will-change:scale,translate}

/* floating petals + saffron threads over the hero */
.mo-petals{position:absolute;inset:0;z-index:-5;overflow:hidden;pointer-events:none}
.mo-petal{position:absolute;top:-6%;left:var(--x);width:var(--s);height:calc(var(--s)*1.55);border-radius:80% 0 80% 0;background:radial-gradient(ellipse at 30% 25%,#d9b8ff,#8a46d8 70%);opacity:0;filter:blur(.3px);animation:moFall var(--d) linear var(--delay) infinite}
.mo-petal.mo-thread{width:2px;height:calc(var(--s)*3.2);border-radius:2px;background:linear-gradient(#ff5a2a,#b3120c)}
@keyframes moFall{0%{transform:translate3d(0,-8vh,0) rotate(0);opacity:0}10%{opacity:.75}88%{opacity:.55}100%{transform:translate3d(var(--dx),112vh,0) rotate(520deg);opacity:0}}

/* headings wipe in from the left */
.mo-wipe{clip-path:inset(-10% 100% -10% -2%);transition:clip-path 1.15s cubic-bezier(.2,.7,.2,1)}
.mo-wipe.mo-in{clip-path:inset(-10% -2% -10% -2%)}

/* buttons: light sweep on hover, slow glow on the hero call to action */
.cta{position:relative;overflow:hidden}
.cta::after{content:"";position:absolute;top:0;left:0;width:100%;height:100%;background:linear-gradient(110deg,transparent 32%,rgba(255,255,255,.55) 50%,transparent 68%);transform:translateX(-130%);pointer-events:none}
.cta:hover::after{transform:translateX(130%);transition:transform .9s ease}
#hero .hero-slide.is-active .cta-light{animation:moGlow 3.2s ease-in-out infinite}
@keyframes moGlow{0%,100%{box-shadow:0 0 0 0 rgba(254,214,91,.0)}50%{box-shadow:0 0 0 12px rgba(254,214,91,.22)}}

/* cards: 3D tilt with a soft light */
.mo-tilt{transform-style:preserve-3d;will-change:transform;transition:transform .25s ease-out}
.mo-tilt.mo-tilting{transition:transform .08s linear}
.mo-glare{position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .3s;background:radial-gradient(420px circle at var(--gx,50%) var(--gy,50%),rgba(255,255,255,.22),transparent 55%);z-index:3}
.mo-tilt:hover .mo-glare{opacity:1}

/* trust strip: items pop in one after another */
.mo-pop>li{opacity:0;transform:translateY(12px) scale(.96);transition:opacity .6s ease,transform .6s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--i,0)*90ms)}
.mo-pop.mo-in>li{opacity:1;transform:none}

/* WhatsApp button breathes */
a[href*="wa.me"][class*="fixed"]{animation:moPing 2.8s ease-out infinite}
@keyframes moPing{0%{box-shadow:0 0 0 0 rgba(37,211,102,.45)}70%,100%{box-shadow:0 0 0 22px rgba(37,211,102,0)}}

@media (prefers-reduced-motion:reduce){
  body.site{animation:none}
  .hero-slide.is-active>video,.hero-slide.is-active>img,.mo-petal,#hero .cta-light,a[href*="wa.me"][class*="fixed"]{animation:none!important}
  .mo-wipe{clip-path:none;transition:none}.mo-pop>li{opacity:1;transform:none;transition:none}
  .mo-petals,.mo-progress{display:none}
}
</style>

<div class="mo-progress" id="moProgress" aria-hidden="true"></div>

<script>
(function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) { return; }
    var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var $ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    /* ---------- scroll progress + parallax ---------- */
    var bar = document.getElementById('moProgress');
    var parallax = $('.svc-card > img, .bs-tile > img').filter(function (el) { return !el.closest('#hero'); });
    var heroMedia = $('#hero .hero-slide > video, #hero .hero-slide > img');
    var ticking = false;

    function frame() {
        ticking = false;
        var y = window.pageYOffset || document.documentElement.scrollTop;
        var max = document.documentElement.scrollHeight - window.innerHeight;
        if (bar) { bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')'; }
        if (y < window.innerHeight * 1.2) {
            heroMedia.forEach(function (el) { el.style.translate = '0 ' + (y * 0.18) + 'px'; });
        }
        var vh = window.innerHeight;
        parallax.forEach(function (el) {
            var r = el.parentNode.getBoundingClientRect();
            if (r.bottom < -80 || r.top > vh + 80) { return; }
            var p = (r.top + r.height / 2 - vh / 2) / vh;
            el.style.translate = '0 ' + (p * -22).toFixed(1) + 'px';
        });
    }
    function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    parallax.forEach(function (el) { el.style.scale = '1.08'; });
    frame();

    /* ---------- hero petals and threads ---------- */
    var hero = document.getElementById('hero');
    if (hero) {
        var box = document.createElement('div');
        box.className = 'mo-petals';
        box.setAttribute('aria-hidden', 'true');
        var n = window.innerWidth < 700 ? 9 : 16;
        for (var i = 0; i < n; i++) {
            var s = document.createElement('span');
            var thread = i % 4 === 3;
            s.className = 'mo-petal' + (thread ? ' mo-thread' : '');
            s.style.setProperty('--x', (Math.random() * 100).toFixed(1) + '%');
            s.style.setProperty('--s', (thread ? 6 + Math.random() * 6 : 10 + Math.random() * 14).toFixed(1) + 'px');
            s.style.setProperty('--d', (11 + Math.random() * 12).toFixed(1) + 's');
            s.style.setProperty('--delay', (-Math.random() * 20).toFixed(1) + 's');
            s.style.setProperty('--dx', ((Math.random() - 0.5) * 240).toFixed(0) + 'px');
            box.appendChild(s);
        }
        hero.appendChild(box);
    }

    /* ---------- headings wipe + trust strip stagger ---------- */
    var targets = $('section:not(#hero) h2, main h1').filter(function (el) { return !el.closest('#hero'); });
    targets.forEach(function (el) { el.classList.add('mo-wipe'); });
    var pops = $('ul.flex.flex-wrap').filter(function (ul) { return ul.querySelector('li .material-symbols-outlined') && ul.children.length > 3; });
    pops.forEach(function (ul) {
        ul.classList.add('mo-pop');
        Array.prototype.forEach.call(ul.children, function (li, i) { li.style.setProperty('--i', i); });
    });
    var watch = targets.concat(pops);
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) { return; }
                var el = e.target;
                el.classList.add('mo-in');
                if (el.classList.contains('mo-wipe')) {
                    setTimeout(function () { el.style.clipPath = 'none'; }, 1300);
                }
                io.unobserve(el);
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -6% 0px' });
        watch.forEach(function (el) { io.observe(el); });
    } else {
        watch.forEach(function (el) { el.classList.add('mo-in'); el.style.clipPath = 'none'; });
    }

    /* ---------- card tilt with glare (mouse only) ---------- */
    if (fine) {
        $('.svc-card, .gx-item, .bs-tile').forEach(function (card) {
            if (card.closest('#hero') || card.closest('.gx-lb') || card.tagName === 'IMG') { return; }
            if (card.classList.contains('bs-tile') && card.closest('.svc-card')) { return; }
            card.classList.add('mo-tilt');
            if (getComputedStyle(card).position === 'static') { card.style.position = 'relative'; }
            var glare = document.createElement('span');
            glare.className = 'mo-glare';
            glare.setAttribute('aria-hidden', 'true');
            card.appendChild(glare);
            card.addEventListener('pointermove', function (e) {
                var r = card.getBoundingClientRect();
                var px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
                card.classList.add('mo-tilting');
                card.style.transform = 'perspective(900px) rotateX(' + ((0.5 - py) * 7).toFixed(2) + 'deg) rotateY(' + ((px - 0.5) * 9).toFixed(2) + 'deg) translateZ(0)';
                glare.style.setProperty('--gx', (px * 100) + '%');
                glare.style.setProperty('--gy', (py * 100) + '%');
            });
            card.addEventListener('pointerleave', function () {
                card.classList.remove('mo-tilting');
                card.style.transform = '';
            });
        });
    }
})();
</script>
