<div class="store-image-viewer" x-data="storeProductImageViewer"
     @store-product-image-open.window="open($event.detail, $event.target)">
    <div class="store-image-viewer__overlay" x-cloak x-show="isOpen" x-transition.opacity
         @click.self="close()" @keydown.escape.window="close()">
        <section class="store-image-viewer__dialog" role="dialog" aria-modal="true" aria-label="Product photo viewer">
            <header class="store-image-viewer__header">
                <p x-text="alt"></p>
                <button type="button" class="store-image-viewer__close" x-ref="closeButton"
                        aria-label="Close photo viewer" @click="close()">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
                </button>
            </header>

            <div class="store-image-viewer__stage" x-ref="stage" @wheel.prevent="zoomBy($event.deltaY < 0 ? 0.2 : -0.2)">
                <img x-ref="image" :src="src" :alt="alt"
                     :class="{ 'is-zoomed': zoom > 1, 'is-panning': isPanning }"
                     :style="'transform: translate(' + panX + 'px, ' + panY + 'px) scale(' + zoom + ')'"
                     @pointerdown="startPan($event)" @pointermove="panImage($event)"
                     @pointerup="stopPan($event)" @pointercancel="stopPan($event)"
                     @lostpointercapture="isPanning = false; panStart = null" draggable="false">
            </div>

            <div class="store-image-viewer__controls" aria-label="Photo zoom controls">
                <button type="button" aria-label="Zoom out" title="Zoom out" :disabled="zoom <= 0.5" @click="zoomBy(-0.25)">−</button>
                <span x-text="Math.round(zoom * 100) + '%'" aria-live="polite"></span>
                <button type="button" aria-label="Zoom in" title="Zoom in" :disabled="zoom >= 3" @click="zoomBy(0.25)">+</button>
                <button type="button" class="store-image-viewer__reset" @click="resetZoom()">Reset</button>
            </div>
        </section>
    </div>
</div>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-main (3)\IT_12-main\resources\views/components/store/image-viewer.blade.php ENDPATH**/ ?>