/* main.js — Shared UI behaviours for all orhues pages */

function initNav() {
    var nav = document.getElementById('main-nav');
    if (!nav) return;
    function update() {
        nav.classList.toggle('nav-scrolled', window.scrollY > 12);
    }
    update();
    window.addEventListener('scroll', update, { passive: true });
}

function initMobileMenu() {
    var hamburgerBtn = document.getElementById('hamburger-btn');
    var mobileMenu   = document.getElementById('mobile-menu');
    if (!hamburgerBtn || !mobileMenu) return;

    function isOpen() { return mobileMenu.classList.contains('mobile-menu-open'); }
    function openMenu() {
        mobileMenu.classList.remove('mobile-menu-hidden');
        mobileMenu.classList.add('mobile-menu-open');
        mobileMenu.setAttribute('aria-hidden', 'false');
        hamburgerBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('menu-open');
        var closeBtn = document.getElementById('mobile-menu-close');
        if (closeBtn) closeBtn.focus();
    }
    function closeMenu() {
        if (!isOpen()) return;
        mobileMenu.classList.remove('mobile-menu-open');
        mobileMenu.classList.add('mobile-menu-hidden');
        mobileMenu.setAttribute('aria-hidden', 'true');
        hamburgerBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('menu-open');
        hamburgerBtn.focus();
    }

    hamburgerBtn.addEventListener('click', openMenu);
    mobileMenu.querySelectorAll('a, [data-menu-close]').forEach(function(el) {
        el.addEventListener('click', closeMenu);
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });
    // The drawer is only reachable below the desktop breakpoint; don't leave
    // the page scroll-locked if the window is widened while it is open.
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) closeMenu();
    });
}

function initReveal() {
    var selector = '.reveal, .reveal-right, .reveal-left, .reveal-zoom, .reveal-clip, .reveal-stagger';

    // Stagger children by index without per-item markup.
    document.querySelectorAll('.reveal-stagger').forEach(function(group) {
        Array.prototype.forEach.call(group.children, function(child, i) {
            child.style.setProperty('--i', Math.min(i, 8));
        });
    });

    if (!('IntersectionObserver' in window)) {
        document.querySelectorAll(selector).forEach(function(el) { el.classList.add('active'); });
        return;
    }

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            el.classList.add('active');
            observer.unobserve(el);
            // After the entrance, drop the stagger delay so hovers respond instantly.
            if (el.classList.contains('reveal-stagger')) {
                setTimeout(function() { el.classList.add('settled'); }, 1600);
            }
        });
    }, { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    document.querySelectorAll(selector).forEach(function(el) { observer.observe(el); });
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
    // With no headline there is nothing to type, and the loop below would append
    // the string "undefined" into the <h1>.
    if (!fullText) return;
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

/*
 * One rAF-throttled scroll loop for everything that tracks scroll position:
 * the header progress hairline and the hero image drift. Heroes are only
 * worked on while an IntersectionObserver says they are on screen.
 */
function initScrollEffects() {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var progress = document.querySelector('.scroll-progress');
    var heroes = reduced ? [] : Array.prototype.slice.call(document.querySelectorAll('.hero-parallax'));
    var visible = new Set();
    var ticking = false;

    if (heroes.length && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) visible.add(e.target); else visible.delete(e.target);
            });
            request();
        });
        heroes.forEach(function(img) { io.observe(img.parentElement); });
    }

    function update() {
        ticking = false;
        var vh = window.innerHeight;

        if (progress) {
            var max = document.documentElement.scrollHeight - vh;
            progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, window.scrollY / max) : 0) + ')';
        }

        visible.forEach(function(frame) {
            var rect = frame.getBoundingClientRect();
            // -1 as the frame enters at the bottom, +1 as it leaves at the top.
            var t = (vh / 2 - (rect.top + rect.height / 2)) / (vh / 2 + rect.height / 2);
            var img = frame.querySelector('.hero-parallax');
            if (img) img.style.setProperty('--py', (Math.max(-1, Math.min(1, t)) * 30).toFixed(1) + 'px');
        });
    }
    function request() {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }

    if (!progress && !heroes.length) return;
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request, { passive: true });
    request();
}

/* Header dropdowns: hover is pure CSS; this adds click (touch) and keyboard. */
function initNavDropdowns() {
    var dropdowns = document.querySelectorAll('.nav-dd');
    if (!dropdowns.length) return;

    function closeAll(except) {
        dropdowns.forEach(function(dd) {
            if (dd === except) return;
            dd.classList.remove('is-open');
            var t = dd.querySelector('[data-dd-toggle]');
            if (t) t.setAttribute('aria-expanded', 'false');
        });
    }

    dropdowns.forEach(function(dd) {
        var toggle = dd.querySelector('[data-dd-toggle]');
        if (!toggle) return;
        toggle.addEventListener('click', function(e) {
            // A link parent (Our Services) navigates; only a button parent toggles.
            if (toggle.tagName === 'A') return;
            e.preventDefault();
            var open = !dd.classList.contains('is-open');
            closeAll(dd);
            dd.classList.toggle('is-open', open);
            dd.classList.toggle('is-closed', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        dd.addEventListener('mouseenter', function() { dd.classList.remove('is-closed'); toggle.setAttribute('aria-expanded', 'true'); });
        dd.addEventListener('mouseleave', function() { dd.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); });
        dd.addEventListener('focusin', function() { toggle.setAttribute('aria-expanded', 'true'); });
        dd.addEventListener('focusout', function(e) {
            if (!dd.contains(e.relatedTarget)) { dd.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); }
        });
        dd.addEventListener('keydown', function(e) {
            if (e.key !== 'Escape') return;
            dd.classList.remove('is-open');
            dd.classList.add('is-closed');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-dd')) closeAll(null);
    });
}

/*
 * Themed dropdowns (partials/theme-select). The hidden native <select> is
 * the source of truth: picking an option sets its value and fires `change`.
 */
function initThemeSelects() {
    var all = Array.prototype.slice.call(document.querySelectorAll('[data-theme-select]'));
    if (!all.length) return;

    function closeAll(except) {
        all.forEach(function(w) { if (w !== except && w._close) w._close(false); });
    }

    all.forEach(function(wrap) {
        var select = wrap.querySelector('select');
        var trigger = wrap.querySelector('.ts-trigger');
        var list = wrap.querySelector('.ts-panel');
        var label = wrap.querySelector('[data-ts-label]');
        var options = Array.prototype.slice.call(wrap.querySelectorAll('.ts-option'));
        var active = -1;
        if (!select || !trigger || !list) return;

        options.forEach(function(opt, i) { opt.id = select.id + '-opt-' + i; });

        function selectedIndex() {
            for (var i = 0; i < options.length; i++) if (options[i].dataset.value === select.value) return i;
            return 0;
        }
        function setActive(i) {
            active = Math.max(0, Math.min(options.length - 1, i));
            options.forEach(function(o, j) { o.classList.toggle('is-active', j === active); });
            list.setAttribute('aria-activedescendant', options[active].id);
            options[active].scrollIntoView({ block: 'nearest' });
        }
        function open() {
            closeAll(wrap);
            wrap.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            setActive(selectedIndex());
            list.focus({ preventScroll: true });
        }
        function close(refocus) {
            if (!wrap.classList.contains('is-open')) return;
            wrap.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            if (refocus) trigger.focus();
        }
        function choose(i) {
            var opt = options[i];
            if (!opt) return;
            var changed = select.value !== opt.dataset.value;
            select.value = opt.dataset.value;
            options.forEach(function(o) { o.setAttribute('aria-selected', o === opt ? 'true' : 'false'); });
            label.textContent = opt.textContent.trim();
            close(true);
            if (changed) select.dispatchEvent(new Event('change', { bubbles: true }));
        }
        wrap._close = close;

        trigger.addEventListener('click', function() {
            wrap.classList.contains('is-open') ? close(true) : open();
        });
        trigger.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); }
        });
        options.forEach(function(opt, i) {
            opt.addEventListener('click', function() { choose(i); });
            opt.addEventListener('mousemove', function() { if (active !== i) setActive(i); });
        });
        list.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
            else if (e.key === 'Home') { e.preventDefault(); setActive(0); }
            else if (e.key === 'End') { e.preventDefault(); setActive(options.length - 1); }
            else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); choose(active); }
            else if (e.key === 'Escape') { e.preventDefault(); close(true); }
            else if (e.key === 'Tab') { close(false); }
        });
        // Keep the trigger in step if something else sets the select (e.g. form reset).
        select.addEventListener('change', function() {
            var i = selectedIndex();
            label.textContent = options[i] ? options[i].textContent.trim() : '';
            options.forEach(function(o, j) { o.setAttribute('aria-selected', j === i ? 'true' : 'false'); });
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('[data-theme-select]')) closeAll(null);
    });
}

/*
 * Scroll-snap sliders ([data-slider]): arrows scroll by one card, dots show
 * and jump to the current card, arrows disable at either end.
 */
function initSliders() {
    document.querySelectorAll('[data-slider]').forEach(function(slider) {
        var track = slider.querySelector('[data-slider-track]');
        var prev = slider.querySelector('[data-slider-prev]');
        var next = slider.querySelector('[data-slider-next]');
        var dotsWrap = slider.querySelector('[data-slider-dots]');
        if (!track) return;
        var items = Array.prototype.slice.call(track.children);
        var dots = [];
        var ticking = false;

        function step() {
            if (items.length < 2) return track.clientWidth;
            return items[1].offsetLeft - items[0].offsetLeft;
        }
        function current() {
            return Math.round(track.scrollLeft / Math.max(1, step()));
        }
        function go(i) {
            track.scrollTo({ left: Math.max(0, i) * step(), behavior: 'smooth' });
        }
        function update() {
            ticking = false;
            var max = track.scrollWidth - track.clientWidth - 2;
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= max;
            var idx = track.scrollLeft >= max ? items.length - 1 : current();
            dots.forEach(function(d, i) {
                d.setAttribute('aria-current', i === idx ? 'true' : 'false');
                d.classList.toggle('is-current', i === idx);
            });
        }

        if (dotsWrap) {
            items.forEach(function(_, i) {
                var d = document.createElement('button');
                d.type = 'button';
                d.className = 'slider-dot';
                d.setAttribute('aria-label', 'Go to item ' + (i + 1));
                d.addEventListener('click', function() { go(i); });
                dotsWrap.appendChild(d);
                dots.push(d);
            });
        }
        if (prev) prev.addEventListener('click', function() { go(current() - 1); });
        if (next) next.addEventListener('click', function() { go(current() + 1); });
        track.addEventListener('scroll', function() {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
        }, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    });
}

/*
 * [data-share] buttons: the native share sheet where there is one (phones),
 * otherwise copy the link and flash "Link copied".
 * Optional: data-share-url, data-share-title, data-share-mode="copy" to skip the sheet.
 */
function initShare() {
    function flash(btn, note) {
        btn.setAttribute('data-share-note', note);
        btn.classList.add('is-copied');
        clearTimeout(btn._shareTimer);
        btn._shareTimer = setTimeout(function() { btn.classList.remove('is-copied'); }, 2000);
    }
    function copy(text) {
        if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
        return new Promise(function(resolve, reject) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy') ? resolve() : reject(); } catch (err) { reject(err); }
            document.body.removeChild(ta);
        });
    }

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-share]');
        if (!btn) return;
        e.preventDefault();
        var url = btn.getAttribute('data-share-url') || window.location.href;
        var title = btn.getAttribute('data-share-title') || document.title;

        if (btn.getAttribute('data-share-mode') !== 'copy' && navigator.share) {
            navigator.share({ title: title, url: url }).catch(function() {});
            return;
        }
        copy(url).then(function() { flash(btn, 'Link copied'); }, function() { flash(btn, 'Copy failed'); });
    });
}

/*
 * Home hero ([data-hero-slider]): crossfading slides with dots. Autoplays
 * unless the visitor prefers reduced motion; pauses on hover, while focus is
 * inside, while the tab is hidden and while the hero is scrolled away.
 * Swipe left/right on touch screens.
 */
function initHeroSlider() {
    var hero = document.querySelector('[data-hero-slider]');
    if (!hero) return;
    var slides = Array.prototype.slice.call(hero.querySelectorAll('[data-hero-slide]'));
    var dots = Array.prototype.slice.call(hero.querySelectorAll('[data-hero-dot]'));
    if (slides.length < 2) return;

    var DELAY = 6000;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var current = 0;
    var timer = null;
    var paused = { hover: false, focus: false, hidden: document.hidden, offscreen: false };

    function go(i) {
        current = (i + slides.length) % slides.length;
        slides.forEach(function(slide, j) {
            var on = j === current;
            slide.classList.toggle('is-active', on);
            if (on) { slide.removeAttribute('aria-hidden'); slide.removeAttribute('inert'); }
            else { slide.setAttribute('aria-hidden', 'true'); slide.setAttribute('inert', ''); }
        });
        dots.forEach(function(dot, j) {
            dot.classList.toggle('is-current', j === current);
            dot.setAttribute('aria-current', j === current ? 'true' : 'false');
        });
    }
    function isPaused() {
        return paused.hover || paused.focus || paused.hidden || paused.offscreen;
    }
    function schedule() {
        clearTimeout(timer);
        if (reduced || isPaused()) return;
        timer = setTimeout(function() { go(current + 1); schedule(); }, DELAY);
    }
    function set(key, value) { paused[key] = value; schedule(); }

    dots.forEach(function(dot, j) {
        dot.addEventListener('click', function() { go(j); schedule(); });
    });

    if (window.matchMedia('(hover: hover)').matches) {
        hero.addEventListener('mouseenter', function() { set('hover', true); });
        hero.addEventListener('mouseleave', function() { set('hover', false); });
    }
    hero.addEventListener('focusin', function() { set('focus', true); });
    hero.addEventListener('focusout', function(e) {
        if (!hero.contains(e.relatedTarget)) set('focus', false);
    });
    document.addEventListener('visibilitychange', function() { set('hidden', document.hidden); });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function(entries) {
            set('offscreen', !entries[0].isIntersecting);
        }, { threshold: 0.25 }).observe(hero);
    }

    var startX = null, startY = null;
    hero.addEventListener('touchstart', function(e) {
        startX = e.touches[0].clientX;
        startY = e.touches[0].clientY;
    }, { passive: true });
    hero.addEventListener('touchend', function(e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        var dy = e.changedTouches[0].clientY - startY;
        startX = null;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
            go(current + (dx < 0 ? 1 : -1));
            schedule();
        }
    }, { passive: true });

    go(0);
    schedule();
}

/*
 * Dialogs ([data-modal], see .site-modal): open/close with focus kept inside,
 * Escape and the backdrop close, focus goes back to whatever opened it.
 * Returns { open(trigger), close() } for the element.
 */
function makeModal(modal, hooks) {
    hooks = hooks || {};
    var lastFocus = null;
    var FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), iframe, [tabindex]:not([tabindex="-1"])';

    function visibleFocusable() {
        return Array.prototype.filter.call(modal.querySelectorAll(FOCUSABLE), function(el) {
            return el.offsetParent !== null && !el.closest('[aria-hidden="true"]:not(.site-modal)');
        });
    }
    function isOpen() { return modal.classList.contains('open'); }
    function open(trigger) {
        lastFocus = trigger || document.activeElement;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        if (hooks.onOpen) hooks.onOpen(trigger);
        var first = modal.querySelector('[data-autofocus]') || visibleFocusable()[0];
        if (first) setTimeout(function() { first.focus({ preventScroll: true }); }, 60);
    }
    function close() {
        if (!isOpen()) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        if (hooks.onClose) hooks.onClose();
        if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    }

    modal.addEventListener('click', function(e) {
        if (e.target.closest('[data-modal-close]')) close();
    });
    document.addEventListener('keydown', function(e) {
        if (!isOpen()) return;
        if (e.key === 'Escape' && !e.defaultPrevented) { close(); return; }
        if (e.key !== 'Tab') return;
        var items = visibleFocusable();
        if (!items.length) return;
        var first = items[0], last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        else if (!modal.contains(document.activeElement)) { e.preventDefault(); first.focus(); }
    });

    return { open: open, close: close, isOpen: isOpen };
}

/*
 * Class booking (partials/class-booking-form, class-enquiry, class-callback).
 *
 * Every [data-booking] box holds a [data-booking-form] and its thank-you panel:
 * the inline form on the Class page (#book), the header popup (#enquiryModal,
 * opened by [data-enquiry-open]) and the call-back popup (#callbackModal,
 * opened by [data-callback-open]). Each form posts with fetch and shows field
 * errors or the thank-you panel; a seat booking then opens WhatsApp with the
 * details typed out, keeping a button for when the browser blocks the popup.
 *
 * [data-book-format="offline"] / [data-book-batch="3"] on a trigger or a #book
 * link pre-select that format or batch in the form it leads to.
 */
function initBookingForms() {
    var PHONE = /^[\d\s()+\-.]{6,}$/;
    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    // The popups this file owns: modal id -> the attribute that opens it.
    var POPUPS = {
        enquiryModal: 'data-enquiry-open',
        callbackModal: 'data-callback-open',
        ceoCallModal: 'data-ceo-call-open'
    };
    // What each kind of form must have before a round trip is worth making,
    // and the wording for fields where "This field is required." reads oddly.
    var REQUIRED = {
        booking: ['name', 'phone', 'email', 'format', 'city'],
        callback: ['name', 'phone'],
        ceo_call: ['name', 'phone', 'email', 'preferred_date', 'preferred_time']
    };
    var MISSING = {
        format: 'Please choose a training format.',
        preferred_date: 'Please pick a date.',
        preferred_time: 'Please choose a slot.'
    };
    var dialogs = {};

    function setSelect(form, name, value) {
        var select = form.querySelector('select[name="' + name + '"]');
        if (!select || select.value === value) return;
        if (!Array.prototype.some.call(select.options, function(o) { return o.value === value; })) return;
        select.value = value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
    }
    function preselect(box, trigger) {
        var form = box && box.querySelector('[data-booking-form]');
        if (!form || !trigger) return;
        var format = trigger.getAttribute('data-book-format');
        var batch = trigger.getAttribute('data-book-batch');
        if (batch) setSelect(form, 'class_batch_id', batch);
        if (format) setSelect(form, 'format', format);
        // Which card opened the CEO popup, recorded for the admin.
        var context = form.querySelector('input[type="hidden"][name="context"]');
        if (context) context.value = trigger.getAttribute('data-ceo-context') || '';
    }

    function bind(box) {
        var form = box.querySelector('[data-booking-form]');
        if (!form) return;
        var kind = form.getAttribute('data-booking-kind') || 'booking';
        var inModal = !!box.closest('.site-modal');
        var done = box.querySelector('[data-booking-done]');
        var doneText = box.querySelector('[data-booking-done-text]');
        var whatsapp = box.querySelector('[data-booking-whatsapp]');
        var alertBox = form.querySelector('[data-booking-alert]');
        var alertText = form.querySelector('[data-booking-alert-text]');
        var submit = form.querySelector('[data-booking-submit]');
        var submitLabel = form.querySelector('[data-booking-submit-label]');
        var defaultAlert = alertText.textContent;
        var defaultLabel = submitLabel.textContent;
        var batchFormats = {};
        try { batchFormats = JSON.parse(form.getAttribute('data-batch-formats') || '{}'); } catch (err) {}

        // The visible element to mark for a field: the themed dropdown's
        // button for a hidden <select>, the stepper box for the seat count.
        function markTarget(field) {
            if (field.tagName === 'SELECT') return document.getElementById(field.id + '-trigger');
            return field.closest('[data-seat-stepper]') || field;
        }
        function clearErrors() {
            alertBox.classList.add('hidden');
            alertText.textContent = defaultAlert;
            form.querySelectorAll('[data-error-for]').forEach(function(p) { p.textContent = ''; p.classList.add('hidden'); });
            form.querySelectorAll('[aria-invalid]').forEach(function(el) { el.removeAttribute('aria-invalid'); });
            Array.prototype.slice.call(form.getElementsByClassName('!border-error')).forEach(function(el) { el.classList.remove('!border-error'); });
        }
        function showErrors(errors) {
            var first = null;
            Object.keys(errors).forEach(function(key) {
                var p = form.querySelector('[data-error-for="' + key + '"]');
                var field = form.querySelector('[name="' + key + '"]');
                if (p) { p.textContent = errors[key][0]; p.classList.remove('hidden'); }
                if (field && field.type !== 'hidden') {
                    var target = markTarget(field);
                    field.setAttribute('aria-invalid', 'true');
                    if (target) {
                        target.classList.add('!border-error');
                        if (!first) first = field.tagName === 'SELECT' ? target : field;
                    }
                }
            });
            alertBox.classList.remove('hidden');
            if (first) first.focus();
        }
        function busy(on) {
            submit.disabled = on;
            submitLabel.textContent = on ? 'Sending…' : defaultLabel;
        }
        function reset() {
            box._sent = false;
            form.reset();
            form.querySelectorAll('select').forEach(function(s) { s.dispatchEvent(new Event('change', { bubbles: true })); });
            clearErrors();
            if (whatsapp) { whatsapp.classList.add('hidden'); whatsapp.setAttribute('href', '#'); }
            done.classList.add('hidden');
            form.classList.remove('hidden');
        }
        box._reset = reset;
        box._sent = !done.classList.contains('hidden');

        // A batch belongs to one format: picking it sets the format, and
        // switching to the other format clears a batch that no longer fits.
        form.addEventListener('change', function(e) {
            var name = e.target.name;
            var batch = form.elements.class_batch_id;
            if (!batch) return;
            if (name === 'class_batch_id' && batch.value && batchFormats[batch.value]) {
                setSelect(form, 'format', batchFormats[batch.value]);
            } else if (name === 'format' && batch.value && batchFormats[batch.value] !== e.target.value) {
                setSelect(form, 'class_batch_id', '');
            }
        });

        // Seat stepper
        form.addEventListener('click', function(e) {
            var step = e.target.closest('[data-seat-step]');
            if (!step) return;
            var input = step.closest('[data-seat-stepper]').querySelector('input');
            var max = parseInt(input.max, 10) || 20;
            var next = (parseInt(input.value, 10) || 1) + parseInt(step.getAttribute('data-seat-step'), 10);
            input.value = Math.max(1, Math.min(max, next));
        });

        var resetBtn = box.querySelector('[data-booking-reset]');
        if (resetBtn) resetBtn.addEventListener('click', function() {
            reset();
            var first = form.querySelector('input:not([type="hidden"]):not([tabindex="-1"])');
            if (first) first.focus();
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (submit.disabled) return;
            clearErrors();

            // Quick checks before the round trip; the server has the final word.
            var errors = {};
            (REQUIRED[kind] || REQUIRED.booking).forEach(function(key) {
                var field = form.elements[key];
                if (field && !field.value.trim()) errors[key] = [MISSING[key] || 'This field is required.'];
            });
            var phone = form.elements.phone.value.trim();
            if (phone && !PHONE.test(phone)) errors.phone = ['Please enter a valid phone number.'];
            if (form.elements.email) {
                var email = form.elements.email.value.trim();
                if (email && !EMAIL.test(email)) errors.email = ['Please enter a valid email address.'];
            }
            if (form.elements.seats) {
                var seats = parseInt(form.elements.seats.value, 10);
                var max = parseInt(form.elements.seats.max, 10) || 20;
                if (!(seats >= 1)) errors.seats = ['Please enter at least 1 seat.'];
                else if (seats > max) errors.seats = ['For more than ' + max + ' seats, please call us.'];
            }
            if (Object.keys(errors).length) { showErrors(errors); return; }

            busy(true);
            fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
                credentials: 'same-origin'
            }).then(function(res) {
                return res.json().catch(function() { return {}; }).then(function(data) { return { status: res.status, data: data }; });
            }).then(function(r) {
                busy(false);
                if (r.status === 200 && r.data.ok) {
                    box._sent = true;
                    if (r.data.message) doneText.textContent = r.data.message;
                    form.classList.add('hidden');
                    done.classList.remove('hidden');
                    if (whatsapp && r.data.whatsapp_url) {
                        whatsapp.setAttribute('href', r.data.whatsapp_url);
                        whatsapp.classList.remove('hidden');
                        window.open(r.data.whatsapp_url, '_blank', 'noopener');
                    }
                    if (!inModal) done.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    var focusEl = done.querySelector('a:not(.hidden), button');
                    if (focusEl) focusEl.focus({ preventScroll: true });
                } else if (r.status === 422 && r.data.errors) {
                    showErrors(r.data.errors);
                } else {
                    alertText.textContent = r.status === 429
                        ? 'Too many attempts. Please wait a minute and try again.'
                        : r.status === 419
                            ? 'Your session expired. Please refresh the page and try again.'
                            : 'Something went wrong. Please try again, or reach us on the Contact page.';
                    alertBox.classList.remove('hidden');
                }
            }).catch(function() {
                busy(false);
                alertText.textContent = 'Could not send. Please check your connection and try again.';
                alertBox.classList.remove('hidden');
            });
        });
    }

    document.querySelectorAll('[data-booking]').forEach(bind);

    Object.keys(POPUPS).forEach(function(id) {
        var modal = document.getElementById(id);
        if (!modal) return;
        var box = modal.querySelector('[data-booking]');
        dialogs[id] = makeModal(modal, {
            // After a successful send, the next open starts with a fresh form.
            onClose: function() { if (box && box._sent) setTimeout(box._reset, 400); }
        });
        // Back from a no-JS post: reopen on the result.
        if (modal.hasAttribute('data-modal-autoopen')) {
            modal.classList.remove('open');
            dialogs[id].open(null);
        }
    });

    var popupSelector = Object.keys(POPUPS).map(function(id) { return '[' + POPUPS[id] + ']'; }).join(', ');

    document.addEventListener('click', function(e) {
        var trigger = e.target.closest(popupSelector);
        if (trigger) {
            var id = Object.keys(POPUPS).filter(function(k) { return trigger.hasAttribute(POPUPS[k]); })[0];
            if (!id || !dialogs[id]) return;
            e.preventDefault();
            // The mobile menu or the cart may be open underneath.
            var menuClose = document.getElementById('mobile-menu-close');
            if (document.body.classList.contains('menu-open') && menuClose) menuClose.click();
            var cartClose = document.getElementById('closeCart');
            if (document.body.classList.contains('cart-open') && cartClose) cartClose.click();
            // One popup at a time (the booking form links to the call-back one).
            Object.keys(dialogs).forEach(function(k) { if (k !== id && dialogs[k].isOpen()) dialogs[k].close(); });
            document.querySelectorAll('.site-modal.open[data-modal-generic]').forEach(function(m) {
                if (m._dialog) m._dialog.close();
            });
            var modalBox = document.getElementById(id).querySelector('[data-booking]');
            if (modalBox && modalBox._sent) modalBox._reset();
            preselect(modalBox, trigger);
            dialogs[id].open(trigger);
            return;
        }
        // In-page "Book this batch / format" links: pre-select, then let the anchor scroll.
        var link = e.target.closest('a[data-book-format], a[data-book-batch]');
        var href = link && link.getAttribute('href');
        var target = href && href.charAt(0) === '#' ? document.querySelector(href) : null;
        if (target) {
            var inlineBox = target.querySelector('[data-booking]');
            if (inlineBox && inlineBox._sent) inlineBox._reset();
            preselect(inlineBox, link);
        }
    });
}

/*
 * Student video cards (Class page, [data-student-video]): hovering a card
 * plays its muted clip, leaving stops it; the round button (and a tap on touch
 * screens) toggles it. Only one plays at a time.
 */
function initStudentVideos() {
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-student-video]'));
    if (!cards.length) return;
    var canHover = window.matchMedia('(hover: hover)').matches;

    function set(card, on) {
        var video = card.querySelector('video');
        var icon = card.querySelector('[data-student-video-icon]');
        var toggle = card.querySelector('[data-student-video-toggle]');
        if (!video) return;
        if (on) {
            cards.forEach(function(other) { if (other !== card) set(other, false); });
            var played = video.play();
            if (played && played.catch) played.catch(function() {});
            video.classList.remove('opacity-0');
        } else {
            video.pause();
            try { video.currentTime = 0; } catch (err) {}
            video.classList.add('opacity-0');
        }
        card.classList.toggle('is-playing', on);
        if (icon) icon.textContent = on ? 'pause' : 'play_arrow';
        if (toggle) toggle.setAttribute('aria-pressed', on ? 'true' : 'false');
    }

    cards.forEach(function(card) {
        if (!card.querySelector('video')) return;
        if (canHover) {
            card.addEventListener('mouseenter', function() { set(card, true); });
            card.addEventListener('mouseleave', function() { set(card, false); });
        }
        card.addEventListener('click', function(e) {
            // Mouse users already get playback from hover; clicks on the
            // button (or anywhere, on touch screens) toggle it.
            if (canHover && !e.target.closest('[data-student-video-toggle]')) return;
            set(card, !card.classList.contains('is-playing'));
        });
    });
}

/*
 * Plain dialogs ([data-modal-generic], e.g. the Class page's module list):
 * any [data-modal-open="<id>"] opens the one with that id.
 */
function initDialogs() {
    var dialogs = {};
    document.querySelectorAll('[data-modal-generic]').forEach(function(modal) {
        dialogs[modal.id] = modal._dialog = makeModal(modal);
    });
    document.addEventListener('click', function(e) {
        var trigger = e.target.closest('[data-modal-open]');
        if (!trigger) return;
        var dialog = dialogs[trigger.getAttribute('data-modal-open')];
        if (!dialog) return;
        e.preventDefault();
        dialog.open(trigger);
    });
}

/*
 * Photo lightbox ([data-image-lightbox]): [data-lightbox-src] triggers open
 * the photo; triggers sharing a data-lightbox-group page with arrows / keys.
 */
function initImageLightbox() {
    var modal = document.querySelector('[data-image-lightbox]');
    if (!modal) return;
    var img = modal.querySelector('[data-lightbox-img]');
    var caption = modal.querySelector('[data-lightbox-caption]');
    var counter = modal.querySelector('[data-lightbox-count]');
    var prev = modal.querySelector('[data-lightbox-prev]');
    var next = modal.querySelector('[data-lightbox-next]');
    var group = [];
    var index = 0;

    var dialog = makeModal(modal);

    function show(i) {
        index = (i + group.length) % group.length;
        var t = group[index];
        img.src = t.getAttribute('data-lightbox-src');
        img.alt = t.getAttribute('data-lightbox-caption') || '';
        caption.textContent = t.getAttribute('data-lightbox-caption') || '';
        counter.textContent = group.length > 1 ? (index + 1) + ' / ' + group.length : '';
        prev.classList.toggle('hidden', group.length < 2);
        next.classList.toggle('hidden', group.length < 2);
    }

    document.addEventListener('click', function(e) {
        var trigger = e.target.closest('[data-lightbox-src]');
        if (!trigger) return;
        e.preventDefault();
        var name = trigger.getAttribute('data-lightbox-group');
        group = name
            ? Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-group="' + name + '"]'))
            : [trigger];
        show(group.indexOf(trigger));
        dialog.open(trigger);
    });
    prev.addEventListener('click', function() { show(index - 1); });
    next.addEventListener('click', function() { show(index + 1); });
    modal.addEventListener('keydown', function(e) {
        if (group.length < 2) return;
        if (e.key === 'ArrowLeft') { e.preventDefault(); show(index - 1); }
        else if (e.key === 'ArrowRight') { e.preventDefault(); show(index + 1); }
    });
}

/*
 * Video lightbox (partials/video-lightbox): [data-video-embed] buttons play
 * that URL in an iframe; closing blanks the iframe so the sound stops.
 */
function initVideoLightbox() {
    var modal = document.querySelector('[data-video-lightbox]');
    if (!modal) return;
    var frame = modal.querySelector('[data-video-frame]');
    var title = modal.querySelector('[data-video-title]');

    var dialog = makeModal(modal, {
        onClose: function() { setTimeout(function() { frame.src = 'about:blank'; }, 300); }
    });

    document.addEventListener('click', function(e) {
        var trigger = e.target.closest('[data-video-embed]');
        if (!trigger) return;
        e.preventDefault();
        var url = trigger.getAttribute('data-video-embed');
        var name = trigger.getAttribute('data-video-title') || 'Video';
        frame.src = url + (url.indexOf('?') === -1 ? '?' : '&') + 'autoplay=1&rel=0';
        frame.title = name;
        title.textContent = name;
        modal.setAttribute('aria-label', name);
        dialog.open(trigger);
    });
}

/* Press page filters: All / News / Videos. */
function initPressFilters() {
    var bar = document.querySelector('[data-press-filters]');
    if (!bar) return;
    var buttons = Array.prototype.slice.call(bar.querySelectorAll('[data-press-filter]'));
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-press-item]'));

    buttons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var type = btn.getAttribute('data-press-filter');
            buttons.forEach(function(b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
            items.forEach(function(item) {
                var show = type === 'all' || item.getAttribute('data-press-item') === type;
                item.hidden = !show;
                // Cards revealed by a filter may never have scrolled into view.
                if (show) item.classList.add('active');
            });
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initHeroSlider();
    initBookingForms();
    initDialogs();
    initImageLightbox();
    initStudentVideos();
    initVideoLightbox();
    initPressFilters();
    initNav();
    initNavDropdowns();
    initShare();
    initThemeSelects();
    initSliders();
    initScrollEffects();
    initMobileMenu();
    initReveal();
    initStatsCountUp();
    initScrollIndicator();
    initBadgeGlow();
    initTypewriter();

});
