<div class="store-chatbot" x-data="shoppingAssistant()" data-store-chatbot>
    <button type="button"
            class="store-chatbot-launcher"
            @click="open = !open"
            :aria-expanded="open"
            aria-controls="shopping-assistant-panel"
            :aria-label="open ? 'Close shopping assistant' : 'Open shopping assistant'">
        <span class="store-chatbot-launcher-icon" aria-hidden="true">
            <span x-show="!open">?</span>
            <span x-show="open" x-cloak>×</span>
        </span>
        <span x-show="!open" class="store-chatbot-launcher-label">Shopping help</span>
    </button>

    <section id="shopping-assistant-panel"
             class="store-chatbot-panel"
             x-show="open"
             x-cloak
             x-transition
             aria-label="Shopping assistant"
             @keydown.escape.window="open = false">
        <header class="store-chatbot-header">
            <div class="store-chatbot-avatar" aria-hidden="true">CB</div>
            <div>
                <h2>Shopping Assistant</h2>
                <p><span aria-hidden="true"></span> Ready to help</p>
            </div>
            <button type="button" @click="open = false" aria-label="Close shopping assistant">×</button>
        </header>

        <div class="store-chatbot-messages" x-ref="messages" aria-live="polite">
            <template x-for="(message, index) in messages" :key="index">
                <div :class="message.from === 'assistant' ? 'store-chatbot-message store-chatbot-message-assistant' : 'store-chatbot-message store-chatbot-message-user'">
                    <p x-text="message.text"></p>
                </div>
            </template>
        </div>

        <div class="store-chatbot-actions" aria-label="Suggested questions">
            <button type="button" @click="ask('How do I choose a product?')">Choose a product</button>
            <button type="button" @click="ask('How do I add it to my cart?')">Add to cart</button>
            <button type="button" @click="ask('How do I checkout?')">Checkout help</button>
            <button type="button" @click="ask('What payment methods are available?')">Payments</button>
        </div>

        <form class="store-chatbot-form" @submit.prevent="submit">
            <label for="shopping-assistant-input" class="sr-only">Ask the shopping assistant</label>
            <input id="shopping-assistant-input"
                   type="text"
                   x-model="question"
                   maxlength="240"
                   autocomplete="off"
                   placeholder="Ask about products or buying">
            <button type="submit" aria-label="Send message">
                <span aria-hidden="true">→</span>
            </button>
        </form>
    </section>
</div>

<?php if (! $__env->hasRenderedOnce('e0bb0b4c-e46d-4de1-9273-967ffda9371d')): $__env->markAsRenderedOnce('e0bb0b4c-e46d-4de1-9273-967ffda9371d');
$__env->startPush('scripts'); ?>
    <script>
        window.shoppingAssistant = window.shoppingAssistant || function () {
            return {
                open: false,
                question: '',
                messages: [
                    {
                        from: 'assistant',
                        text: 'Hi! I can help you find a product and guide you from cart to checkout.'
                    }
                ],
                links: {
                    categories: <?php echo \Illuminate\Support\Js::from(route('store.categories'))->toHtml() ?>,
                    desktops: <?php echo \Illuminate\Support\Js::from(route('store.desktops'))->toHtml() ?>,
                    laptops: <?php echo \Illuminate\Support\Js::from(route('store.laptops'))->toHtml() ?>,
                    accessories: <?php echo \Illuminate\Support\Js::from(route('store.accessories'))->toHtml() ?>,
                    build: <?php echo \Illuminate\Support\Js::from(route('buildpc.customer'))->toHtml() ?>,
                    cart: <?php echo \Illuminate\Support\Js::from(route('cart.index'))->toHtml() ?>,
                    checkout: <?php echo \Illuminate\Support\Js::from(route('checkout.index'))->toHtml() ?>,
                    contact: <?php echo \Illuminate\Support\Js::from(route('home'))->toHtml() ?>
                },
                ask(question) {
                    this.question = question;
                    this.submit();
                },
                submit() {
                    const question = this.question.trim();
                    if (!question) {
                        return;
                    }

                    this.messages.push({ from: 'user', text: question });
                    this.question = '';

                    const response = this.reply(question);
                    this.messages.push({ from: 'assistant', text: response });
                    this.$nextTick(() => {
                        const messages = this.$refs.messages;
                        messages.scrollTop = messages.scrollHeight;
                    });
                },
                reply(question) {
                    const text = question.toLowerCase();

                    if (text.includes('payment') || text.includes('pay') || text.includes('gcash') || text.includes('cash')) {
                        return 'At checkout, choose cash, GCash, bank transfer, or another listed payment option. Available options may depend on your fulfillment method.';
                    }

                    if (text.includes('delivery') || text.includes('pickup') || text.includes('shipping') || text.includes('address')) {
                        return 'Choose pickup or delivery at checkout. For delivery, complete the address and shipping-zone fields, then review the displayed shipping details.';
                    }

                    if (text.includes('checkout') || text.includes('place') || text.includes('order')) {
                        return 'Open your cart, review quantities and prices, then select “Proceed to checkout.” Enter your details, choose fulfillment and payment, and place the order.';
                    }

                    if (text.includes('cart') || text.includes('add') || text.includes('buy')) {
                        return 'Choose a product in a category, set the quantity if needed, and select “Add to cart.” Open the cart at the top of the page to review or remove items.';
                    }

                    if (text.includes('build') || text.includes('custom pc')) {
                        return 'For a custom PC, open “Build PC.” Select or request the components you want, review the build, and submit it as a build request.';
                    }

                    if (text.includes('desktop') || text.includes('gaming pc')) {
                        return 'Browse ready-to-ship and gaming desktops under Desktops. Filter by category, compare the stock and price, then add your preferred unit to the cart.';
                    }

                    if (text.includes('laptop') || text.includes('portable')) {
                        return 'Open Laptops to see thin-and-light or performance models. Compare stock and price, then add the laptop that fits your use case.';
                    }

                    if (text.includes('accessory') || text.includes('mouse') || text.includes('keyboard') || text.includes('component')) {
                        return 'Open Accessories or Components to browse PC parts, peripherals, and monitors. You can filter the selection before adding an item to the cart.';
                    }

                    if (text.includes('choose') || text.includes('find') || text.includes('which') || text.includes('recommend')) {
                        return 'Start with Categories. Tell me whether you need a desktop, laptop, PC component, or accessory. Then compare the in-stock models and prices.';
                    }

                    if (text.includes('stock') || text.includes('available')) {
                        return 'The quantity shown on each product is the available stock. If it says 0 or is unavailable, choose a similar in-stock item or contact the store.';
                    }

                    if (text.includes('contact') || text.includes('phone') || text.includes('store')) {
                        return 'You can call or visit the store using the contact links in the footer. For order questions, keep your order or cart details ready.';
                    }

                    return 'I can guide you through choosing a product, adding it to your cart, checkout, delivery or pickup, and payment. Try one of the quick options below.';
                }
            };
        };
    </script>
<?php $__env->stopPush(); endif; ?>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-jailani\IT_12-jailani\resources\views/layouts/store-chatbot.blade.php ENDPATH**/ ?>