import '../css/app.css';
import './bootstrap';

const CART_STORAGE_KEY = 'shirt_store_cart';
const REDIRECT_MESSAGE_KEY = 'shirt_store_redirect_message';

const getCart = () => {
    try {
        const cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
        return Array.isArray(cart) ? cart : [];
    } catch (error) {
        return [];
    }
};

const setCart = (cart) => {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
};

const showRedirectMessage = () => {
    const message = sessionStorage.getItem(REDIRECT_MESSAGE_KEY);
    if (!message) return;
    sessionStorage.removeItem(REDIRECT_MESSAGE_KEY);

    const box = document.createElement('div');
    box.className =
        'fixed top-5 right-5 z-[9999] rounded-xl bg-rose-600 text-white px-5 py-3 shadow-2xl text-sm font-semibold';
    box.textContent = message;
    document.body.appendChild(box);

    setTimeout(() => {
        box.classList.add('opacity-0', 'transition', 'duration-300');
    }, 2200);
    setTimeout(() => box.remove(), 2600);
};

const formatCurrency = (value) => `$${Number(value).toFixed(2)}`;

const totalCartCount = (cart) => cart.reduce((sum, item) => sum + Number(item.quantity || 0), 0);
const totalCartPrice = (cart) =>
    cart.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 0), 0);

const updateCartBadge = () => {
    const count = totalCartCount(getCart());
    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
        badge.textContent = count;
    });
};

const addToCart = (product) => {
    const cart = getCart();
    const existing = cart.find((item) => String(item.id) === String(product.id));

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }

    setCart(cart);
    updateCartBadge();
};

const bindAddToCartButtons = () => {
    document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
        if (button.dataset.boundCart === 'true') return;
        button.dataset.boundCart = 'true';

        button.addEventListener('click', () => {
            const product = {
                id: button.dataset.id,
                name: button.dataset.name,
                price: Number(button.dataset.price || 0),
                image: button.dataset.image,
                category: button.dataset.category || 'General',
            };

            addToCart(product);

            const previousText = button.textContent;
            button.textContent = 'Added!';
            setTimeout(() => {
                button.textContent = previousText;
            }, 900);
        });
    });
};

const renderCartPage = () => {
    const itemsContainer = document.getElementById('cart-items');
    const emptyState = document.getElementById('cart-empty');
    const wrapper = document.getElementById('cart-wrapper');
    const countEl = document.getElementById('cart-items-count');
    const subtotalEl = document.getElementById('cart-subtotal');
    const totalEl = document.getElementById('cart-total');
    const messageEl = document.getElementById('cart-message');
    const updateButton = document.getElementById('update-cart');
    const checkoutButton = document.getElementById('checkout-cart');

    if (!itemsContainer || !emptyState || !wrapper) return;

    const cart = getCart();

    if (!cart.length) {
        emptyState.classList.remove('hidden');
        wrapper.classList.add('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    wrapper.classList.remove('hidden');

    itemsContainer.innerHTML = cart
        .map(
            (item) => `
            <article class="p-5 flex flex-col sm:flex-row gap-5 items-start sm:items-center">
                <img src="${item.image}" alt="${item.name}" class="h-24 w-24 rounded-xl object-cover bg-gray-100 border border-gray-200">
                <div class="flex-1">
                    <h4 class="text-lg font-semibold text-gray-900">${item.name}</h4>
                    <p class="text-sm text-gray-500 mt-1">${item.category}</p>
                    <p class="text-sm text-gray-700 mt-2">Price: <span class="font-semibold">${formatCurrency(item.price)}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" data-cart-action="decrease" data-id="${item.id}" class="h-9 w-9 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">-</button>
                    <span class="min-w-[24px] text-center font-semibold">${item.quantity}</span>
                    <button type="button" data-cart-action="increase" data-id="${item.id}" class="h-9 w-9 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">+</button>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">${formatCurrency(Number(item.price) * Number(item.quantity))}</p>
                    <button type="button" data-cart-action="remove" data-id="${item.id}" class="mt-2 text-sm text-rose-600 hover:text-rose-700">Remove</button>
                </div>
            </article>
        `
        )
        .join('');

    const count = totalCartCount(cart);
    const total = totalCartPrice(cart);

    countEl.textContent = count;
    subtotalEl.textContent = formatCurrency(total);
    totalEl.textContent = formatCurrency(total);

    if (itemsContainer.dataset.boundCartEvents !== 'true') {
        itemsContainer.dataset.boundCartEvents = 'true';

        itemsContainer.addEventListener('click', (event) => {
            const actionButton = event.target.closest('[data-cart-action]');
            if (!actionButton) return;

            const action = actionButton.dataset.cartAction;
            const id = actionButton.dataset.id;
            const nextCart = getCart();
            const item = nextCart.find((cartItem) => String(cartItem.id) === String(id));

            if (!item) return;

            if (action === 'increase') item.quantity += 1;
            if (action === 'decrease') item.quantity -= 1;
            if (action === 'remove' || item.quantity <= 0) {
                const filtered = nextCart.filter((cartItem) => String(cartItem.id) !== String(id));
                setCart(filtered);
            } else {
                setCart(nextCart);
            }

            updateCartBadge();
            renderCartPage();
        });
    }

    if (updateButton && updateButton.dataset.boundCartUpdate !== 'true') {
        updateButton.dataset.boundCartUpdate = 'true';
        updateButton.addEventListener('click', () => {
            setCart(getCart());
            updateCartBadge();
            renderCartPage();
            if (messageEl) {
                messageEl.textContent = 'Cart updated successfully.';
                messageEl.classList.remove('hidden');
            }
        });
    }

    if (checkoutButton && checkoutButton.dataset.boundCartCheckout !== 'true') {
        checkoutButton.dataset.boundCartCheckout = 'true';
        checkoutButton.addEventListener('click', () => {
            const checkoutUrl = checkoutButton.dataset.checkoutUrl || '/shop/checkout';
            if (!getCart().length) {
                if (messageEl) {
                    messageEl.textContent = 'Your cart is empty.';
                    messageEl.classList.remove('hidden');
                }
                return;
            }
            window.location.href = checkoutUrl;
        });
    }
};

const renderCheckoutSummary = () => {
    const itemsCountEl = document.getElementById('checkout-items-count');
    const subtotalEl = document.getElementById('checkout-subtotal');
    const totalEl = document.getElementById('checkout-total');
    if (!itemsCountEl || !subtotalEl || !totalEl) return;

    const cart = getCart();
    const count = totalCartCount(cart);
    const total = totalCartPrice(cart);

    itemsCountEl.textContent = count;
    subtotalEl.textContent = formatCurrency(total);
    totalEl.textContent = formatCurrency(total);
};

const enforceCheckoutGuard = () => {
    const checkoutPage = document.getElementById('checkout-page');
    if (!checkoutPage) return;
    if (checkoutPage.dataset.orderPlaced === '1') return;

    const cart = getCart();
    if (cart.length > 0) return;

    const shopUrl = checkoutPage.dataset.shopUrl || '/shop';
    sessionStorage.setItem(REDIRECT_MESSAGE_KEY, 'Your cart is empty. Please add items before checkout.');
    window.location.href = shopUrl;
};

const bindCheckoutForm = () => {
    const checkoutPage = document.getElementById('checkout-page');
    const checkoutForm = document.getElementById('checkout-form');
    const payloadInput = document.getElementById('cart-payload-input');
    if (!checkoutPage || !checkoutForm || !payloadInput) return;

    if (checkoutPage.dataset.orderPlaced === '1') {
        setCart([]);
        updateCartBadge();
    }

    payloadInput.value = JSON.stringify(getCart());

    if (checkoutForm.dataset.boundCheckoutSubmit === 'true') return;
    checkoutForm.dataset.boundCheckoutSubmit = 'true';

    checkoutForm.addEventListener('submit', (event) => {
        const cart = getCart();
        if (!cart.length) {
            event.preventDefault();
            const shopUrl = checkoutPage.dataset.shopUrl || '/shop';
            sessionStorage.setItem(REDIRECT_MESSAGE_KEY, 'Your cart is empty. Please add items before checkout.');
            window.location.href = shopUrl;
            return;
        }

        payloadInput.value = JSON.stringify(cart);
    });
};

const initCart = () => {
    showRedirectMessage();
    updateCartBadge();
    bindAddToCartButtons();
    enforceCheckoutGuard();
    bindCheckoutForm();
    renderCartPage();
    renderCheckoutSummary();
};

document.addEventListener('DOMContentLoaded', initCart);
document.addEventListener('livewire:navigated', initCart);
