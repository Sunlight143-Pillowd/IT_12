@props(['category', 'allowUpload' => false])

<article class="store-category-card" x-data="{ preview: null }">
    <a href="{{ $category['route'] }}">
        <div class="store-category-media">
            @if ($category['image_path'])
                <img src="{{ asset('storage/'.$category['image_path']) }}" alt="" class="object-contain" loading="lazy">
            @else
                <template x-if="preview">
                    <img :src="preview" alt="" class="object-contain">
                </template>
                <span x-show="!preview" class="store-image-fallback"><x-store.icon name="box" /></span>
            @endif
        </div>
        <span class="store-category-label">{{ $category['label'] }} <x-store.icon name="arrow-right" /></span>
    </a>

    @if ($allowUpload && ! $category['image_path'])
        <form method="POST" action="{{ route('inventory.categories.image', $category['slug']) }}" enctype="multipart/form-data" class="store-category-upload">
            @csrf
            <label>
                <span>Upload Photo</span>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp" required class="sr-only"
                       @change="if (preview) URL.revokeObjectURL(preview); preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
            </label>
            <button type="submit" x-show="preview" x-cloak>Save Photo</button>
        </form>
    @endif
</article>
