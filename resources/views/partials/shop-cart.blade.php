{{-- Site-wide mini-cart (included once, from layouts/app).

     Online payment isn't live yet, so checkout stays disabled. The basket is
     kept in localStorage so it survives moving between pages.

     A bottom sheet on phones, a right-hand drawer from 640px up.

     Hooks:
       [data-add-to-cart]   data-name, data-price, optional data-qty-input (selector)
       [data-cart-open]     opens the cart; hidden while the cart is empty (in-page buttons)
       [data-cart-toggle]   opens the cart; always shown (header icon)
       [data-cart-count]    shows the item count; data-empty="true" while empty --}}

<div class="fixed inset-0 z-[60] hidden bg-on-surface/30 opacity-0 transition-opacity duration-300" id="cartBackdrop"></div>

<aside class="cart-slide-in fixed inset-x-0 bottom-0 z-[70] flex max-h-[85svh] w-full flex-col rounded-t-[1.75rem] border-t bs-hairline bg-background sm:inset-x-auto sm:right-0 sm:top-0 sm:h-full sm:max-h-none sm:w-[400px] sm:rounded-none sm:border-l sm:border-t-0"
       id="cartSidebar" role="dialog" aria-modal="true" aria-labelledby="cartTitle" aria-hidden="true">
<div class="flex justify-center pt-3 sm:hidden" aria-hidden="true"><span class="h-1 w-10 rounded-[999px] bg-outline-variant/70"></span></div>
<div class="flex items-center justify-between border-b bs-hairline px-6 py-4 sm:py-5">
<h2 id="cartTitle" class="flex items-center gap-2 font-serif text-[1.5rem] text-on-surface">
<span class="material-symbols-outlined text-primary" aria-hidden="true">{{ icon('shopping_bag') }}</span>
{{ setting('cart.title') ?: 'Your Cart' }}
</h2>
<button type="button" class="flex h-10 w-10 items-center justify-center rounded-[999px] text-on-surface-variant transition-colors hover:bg-surface-container" id="closeCart" aria-label="Close cart">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>
<div class="flex min-h-[8rem] flex-grow flex-col gap-5 overflow-y-auto overscroll-contain px-6 py-6" id="cartItems"></div>
<div class="border-t bs-hairline px-6 py-5 sm:py-6 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
<div class="mb-2 flex items-center justify-between">
<span class="text-on-surface-variant">{{ setting('cart.subtotal_label') ?: 'Subtotal' }}</span>
<span class="font-serif text-[1.35rem] text-on-surface" id="cartTotal">₹0</span>
</div>
<p class="mb-6 text-[0.8rem] text-on-surface-variant">{{ setting('cart.shipping_note') ?: 'Shipping and taxes are calculated at checkout.' }}</p>
<button type="button" class="cta w-full" id="checkoutBtn" disabled aria-describedby="checkoutNote">
Proceed to Checkout <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('lock') }}</span>
</button>
<p id="checkoutNote" class="mt-3 text-center text-[0.8rem] text-on-surface-variant">{{ setting('cart.payment_note') ?: 'Online payment is coming soon.' }}</p>
</div>
</aside>

@push('scripts')
<script>
(function () {
    var STORAGE_KEY = 'orhues_cart';

    var sidebar  = document.getElementById('cartSidebar');
    var backdrop = document.getElementById('cartBackdrop');
    var itemsEl  = document.getElementById('cartItems');
    var totalEl  = document.getElementById('cartTotal');
    if (!sidebar) return;

    var cart = load();

    function load() {
        try {
            var saved = JSON.parse(window.localStorage.getItem(STORAGE_KEY) || '[]');
            return Array.isArray(saved) ? saved.filter(function (i) {
                return i && typeof i.name === 'string' && isFinite(i.price) && i.qty > 0;
            }) : [];
        } catch (e) { return []; }
    }
    function save() {
        try { window.localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); } catch (e) {}
    }

    // Whole rupees read ₹1,499; anything with paise keeps two places.
    function formatPrice(amount) {
        var digits = Math.round(amount * 100) % 100 === 0 ? 0 : 2;
        return '₹' + amount.toLocaleString('en-IN', { minimumFractionDigits: digits, maximumFractionDigits: digits });
    }
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    function total() {
        return cart.reduce(function (s, i) { return s + i.price * i.qty; }, 0);
    }

    var lastFocus = null;
    var SHOP_URL = @json(route('shop'));

    function open() {
        lastFocus = document.activeElement;
        sidebar.classList.add('open');
        sidebar.setAttribute('aria-hidden', 'false');
        backdrop.classList.remove('hidden');
        document.body.classList.add('cart-open');
        setTimeout(function () { backdrop.classList.remove('opacity-0'); }, 10);
        document.getElementById('closeCart').focus();
    }
    function close() {
        sidebar.classList.remove('open');
        sidebar.setAttribute('aria-hidden', 'true');
        backdrop.classList.add('opacity-0');
        document.body.classList.remove('cart-open');
        setTimeout(function () { backdrop.classList.add('hidden'); }, 300);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    function render() {
        var qty = cart.reduce(function (s, i) { return s + i.qty; }, 0);
        document.querySelectorAll('[data-cart-count]').forEach(function (el) {
            el.textContent = qty;
            el.setAttribute('data-empty', qty === 0 ? 'true' : 'false');
        });
        document.querySelectorAll('[data-cart-open]').forEach(function (el) { el.classList.toggle('hidden', qty === 0); });
        document.querySelectorAll('[data-cart-toggle]').forEach(function (el) {
            el.setAttribute('aria-label', qty ? 'Open cart, ' + qty + (qty === 1 ? ' item' : ' items') : 'Open cart, empty');
        });

        totalEl.textContent = formatPrice(total());

        if (!cart.length) {
            itemsEl.innerHTML = '<div class="my-auto flex flex-col items-center py-6 text-center">'
                + '<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ icon('shopping_bag') }}</span></span>'
                + '<p class="mt-4 font-serif text-[1.25rem] text-on-surface">' + {!! Illuminate\Support\Js::from(setting('cart.empty_title') ?: 'Your cart is empty') !!} + '</p>'
                + '<p class="mt-1 text-sm text-on-surface-variant">' + {!! Illuminate\Support\Js::from(setting('cart.empty_body') ?: 'Pure Kerala saffron is a click away.') !!} + '</p>'
                + '<a href="' + SHOP_URL + '" class="cta cta-sm cta-ghost mt-5">' + {!! Illuminate\Support\Js::from(setting('cart.empty_cta') ?: 'Browse the shop') !!} + '</a>'
                + '</div>';
            return;
        }
        itemsEl.innerHTML = cart.map(function (item, i) {
            return '<div class="flex items-start gap-4 border-b bs-hairline pb-5 last:border-0">'
                +    '<div class="flex-1">'
                +      '<p class="font-serif text-[1.1rem] leading-snug text-on-surface">' + escapeHtml(item.name) + '</p>'
                +      '<div class="mt-2 inline-flex items-center rounded-[999px] border bs-hairline">'
                +        '<button type="button" class="flex h-8 w-8 items-center justify-center text-on-surface-variant hover:text-primary" data-cart-step="-1" data-index="' + i + '" aria-label="Decrease quantity"><span class="material-symbols-outlined text-[16px]">{{ icon('remove') }}</span></button>'
                +        '<span class="min-w-6 text-center text-sm">' + item.qty + '</span>'
                +        '<button type="button" class="flex h-8 w-8 items-center justify-center text-on-surface-variant hover:text-primary" data-cart-step="1" data-index="' + i + '" aria-label="Increase quantity"><span class="material-symbols-outlined text-[16px]">{{ icon('add') }}</span></button>'
                +      '</div>'
                +    '</div>'
                +    '<div class="flex flex-col items-end gap-2">'
                +      '<span class="font-serif text-[1.1rem] text-primary">' + formatPrice(item.price * item.qty) + '</span>'
                +      '<button type="button" class="text-on-surface-variant transition-colors hover:text-error" data-cart-remove data-index="' + i + '" aria-label="Remove item">'
                +        '<span class="material-symbols-outlined text-[18px]">{{ icon('delete') }}</span>'
                +      '</button>'
                +    '</div>'
                +  '</div>';
        }).join('');
    }

    function addFrom(btn) {
        var name  = btn.dataset.name;
        var price = parseFloat(btn.dataset.price);
        var qty   = 1;
        if (btn.dataset.qtyInput) {
            var input = document.querySelector(btn.dataset.qtyInput);
            var max = input ? parseInt(input.max, 10) || 99 : 99;
            qty = input ? Math.min(max, Math.max(1, parseInt(input.value, 10) || 1)) : 1;
        }
        if (!name || !isFinite(price)) return;
        var existing = cart.find(function (i) { return i.name === name; });
        if (existing) existing.qty += qty;
        else cart.push({ name: name, price: price, qty: qty });
        save();
        render();
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-add-to-cart], [data-cart-open], [data-cart-toggle], [data-cart-remove], [data-cart-step]');
        if (!btn || btn.disabled) return;

        if (btn.hasAttribute('data-add-to-cart')) { addFrom(btn); open(); }
        else if (btn.hasAttribute('data-cart-open') || btn.hasAttribute('data-cart-toggle')) { open(); }
        else {
            var i = parseInt(btn.dataset.index, 10);
            if (!cart[i]) return;
            if (btn.hasAttribute('data-cart-remove')) cart.splice(i, 1);
            else {
                cart[i].qty += parseInt(btn.dataset.cartStep, 10);
                if (cart[i].qty < 1) cart.splice(i, 1);
            }
            save();
            render();
        }
    });

    document.getElementById('closeCart').addEventListener('click', close);
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) close();
    });

    // Another tab changed the basket.
    window.addEventListener('storage', function (e) {
        if (e.key === STORAGE_KEY) { cart = load(); render(); }
    });

    render();
})();
</script>
@endpush
