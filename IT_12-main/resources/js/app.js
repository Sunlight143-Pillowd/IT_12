import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('storeBuyingAssistant', () => ({
    isOpen: false,
    input: '',
    messages: [
        {
            role: 'assistant',
            text: 'Hi! I can guide you through choosing a product, using your cart, and placing an order.',
        },
    ],

    toggle() {
        this.isOpen = !this.isOpen;

        if (this.isOpen) {
            this.$nextTick(() => {
                this.$refs.input?.focus();
                this.scrollToLatest();
            });
        }
    },

    close() {
        this.isOpen = false;
        this.$nextTick(() => this.$refs.toggle?.focus());
    },

    submitQuestion() {
        const question = this.input;
        this.input = '';
        this.sendQuestion(question);
    },

    sendQuestion(question) {
        const text = question.trim();

        if (!text) {
            return;
        }

        this.messages.push({ role: 'customer', text });

        const normalizedQuestion = text.toLowerCase();
        const productsUrl = this.$root.dataset.productsUrl;
        const cartUrl = this.$root.dataset.cartUrl;
        let reply;

        if (/\b(buy|order|purchase|add)\b/.test(normalizedQuestion)) {
            reply = {
                text: '1. Browse products and check the stock shown on an item.\n2. Choose Add to cart.\n3. Open your cart from the top menu, review quantities, then choose Proceed to checkout.\n4. Enter your contact details, choose pickup or delivery, and select Place order.\nYour order will be pending until staff confirms it.',
                actionLabel: 'Browse products',
                actionUrl: productsUrl,
            };
        } else if (/\b(delivery|shipping|payment|pay|pickup)\b/.test(normalizedQuestion)) {
            reply = {
                text: 'At checkout, choose store pickup or delivery. For Davao City delivery, enter the distance to calculate the shipping fee. Staff will confirm shipping outside Davao City. Select a payment preference; online payment is not enabled yet. Orders stay pending until staff confirms them.',
                actionLabel: 'Open your cart',
                actionUrl: cartUrl,
            };
        } else if (/\b(cart|checkout|quantity|remove)\b/.test(normalizedQuestion)) {
            reply = {
                text: 'Open your cart from the top menu. Use the increase or decrease buttons to change quantities, or Remove to delete an item. When ready, choose Proceed to checkout and fill in your contact and fulfillment details.',
                actionLabel: 'Open your cart',
                actionUrl: cartUrl,
            };
        } else if (/\b(product|browse|find|category|categories|laptop|desktop|accessory)\b/.test(normalizedQuestion)) {
            reply = {
                text: 'Browse the product categories to see what is available. Open an item to review its details and stock, then choose Add to cart.',
                actionLabel: 'Browse products',
                actionUrl: productsUrl,
            };
        } else {
            reply = {
                text: 'I can help with buying a product, your cart and checkout, delivery and payment, or finding products. Try one of the suggested questions or ask me about a step.',
                actionLabel: 'Browse products',
                actionUrl: productsUrl,
            };
        }

        this.messages.push({ role: 'assistant', ...reply });
        this.scrollToLatest();
        this.$nextTick(() => this.$refs.input?.focus());
    },

    scrollToLatest() {
        this.$nextTick(() => {
            if (this.$refs.messageLog) {
                this.$refs.messageLog.scrollTop = this.$refs.messageLog.scrollHeight;
            }
        });
    },
}));

Alpine.data('storeProductImageViewer', () => ({
    isOpen: false,
    src: '',
    alt: 'Product photo',
    zoom: 1,
    opener: null,
    previousBodyOverflow: '',

    open(image, opener) {
        this.src = image.src;
        this.alt = image.alt || 'Product photo';
        this.zoom = 1;
        this.opener = opener;
        this.previousBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        this.isOpen = true;
        this.$nextTick(() => this.$refs.closeButton?.focus());
    },

    close() {
        if (!this.isOpen) {
            return;
        }

        this.isOpen = false;
        document.body.style.overflow = this.previousBodyOverflow;
        this.$nextTick(() => this.opener?.focus());
    },

    zoomBy(amount) {
        this.zoom = Math.min(3, Math.max(0.5, Math.round((this.zoom + amount) * 100) / 100));
    },
}));

Alpine.start();
