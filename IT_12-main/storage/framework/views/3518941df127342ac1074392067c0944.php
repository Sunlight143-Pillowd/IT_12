<div class="store-buying-assistant" x-data="storeBuyingAssistant"
     data-products-url="<?php echo e(route('store.categories')); ?>"
     data-cart-url="<?php echo e(route('cart.index')); ?>">
    <section id="store-buying-assistant-panel" class="store-buying-assistant__panel" x-cloak x-show="isOpen"
             x-transition role="dialog" aria-label="Shopping assistant" aria-modal="false"
             @keydown.escape.stop="close()">
        <header class="store-buying-assistant__header">
            <div>
                <p class="store-buying-assistant__eyebrow">Computer Boss Davao</p>
                <h2>Shopping assistant</h2>
            </div>
            <button type="button" class="store-buying-assistant__close" aria-label="Close shopping assistant"
                    @click="close()">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </header>

        <div class="store-buying-assistant__messages" x-ref="messageLog" role="log" aria-live="polite" aria-relevant="additions">
            <template x-for="(message, index) in messages" :key="index">
                <article class="store-buying-assistant__message"
                         :class="message.role === 'customer' ? 'store-buying-assistant__message-customer' : 'store-buying-assistant__message-assistant'">
                    <p x-text="message.text"></p>
                    <a x-cloak x-show="message.actionUrl" :href="message.actionUrl" class="store-buying-assistant__action"
                       x-text="message.actionLabel"></a>
                </article>
            </template>
        </div>

        <div class="store-buying-assistant__prompts" x-show="messages.length === 1" aria-label="Suggested questions">
            <button type="button" @click="sendQuestion('How do I buy a product?')">How do I buy?</button>
            <button type="button" @click="sendQuestion('How do I use my cart and checkout?')">Cart &amp; checkout</button>
            <button type="button" @click="sendQuestion('How do delivery and payment work?')">Delivery &amp; payment</button>
        </div>

        <form class="store-buying-assistant__form" @submit.prevent="submitQuestion()">
            <label class="sr-only" for="store-buying-assistant-input">Ask about buying a product</label>
            <input id="store-buying-assistant-input" x-ref="input" x-model="input" type="text" maxlength="240"
                   placeholder="Ask how to place an order..." autocomplete="off">
            <button type="submit" :disabled="!input.trim()" aria-label="Send question">
                <span>Send</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6" /></svg>
            </button>
        </form>
    </section>

    <button type="button" class="store-buying-assistant__toggle" x-show="!isOpen" x-transition
            x-ref="toggle"
            aria-controls="store-buying-assistant-panel" :aria-expanded="isOpen.toString()"
            aria-label="Open shopping assistant" @click="toggle()">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2v-6a7.5 7.5 0 1 1 17-3.5Z" /><path d="M8 11h.01M12 11h.01M16 11h.01" /></svg>
        <span>Buying help</span>
    </button>
</div>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-main (3)\IT_12-main\resources\views\components\store\buying-assistant.blade.php ENDPATH**/ ?>