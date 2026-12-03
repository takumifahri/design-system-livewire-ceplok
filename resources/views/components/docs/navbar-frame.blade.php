@props([
    'title' => null,
    'src',
    'width' => 1440,
    'height' => 94,
    'dark' => false,
    'loading' => 'lazy',
    'centered' => false,
])

{{-- Navbar diuji pada viewport consumer yang sebenarnya, lalu diperkecil agar muat di docs. --}}
<div
    x-data="{
        scale: 1,
        observer: null,
        intersectionObserver: null,
        loaded: @js($loading === 'eager'),
        fit() { this.scale = Math.min(1, Math.max(0.1, this.$refs.viewport.clientWidth / {{ (int) $width }})) },
        init() {
            this.fit()
            this.observer = new ResizeObserver(() => this.fit())
            this.observer.observe(this.$refs.viewport)
            if (! this.loaded && 'IntersectionObserver' in window) {
                this.intersectionObserver = new IntersectionObserver(([entry]) => {
                    if (! entry?.isIntersecting) return
                    this.loaded = true
                    this.intersectionObserver?.disconnect()
                }, { rootMargin: '300px 0px' })
                this.intersectionObserver.observe(this.$el)
            } else {
                this.loaded = true
            }
        },
        destroy() {
            this.observer?.disconnect()
            this.intersectionObserver?.disconnect()
        },
    }"
    class="space-y-2"
>
    @if ($title)
        <p class="text-sm font-black text-gray-900 dark:text-white">{{ $title }}</p>
    @endif
    <div @class([
        'max-w-full overflow-hidden rounded-xl border p-3',
        $dark ? 'border-gray-800 bg-gray-900 dark:border-gray-700' : 'border-border bg-surface-subtle',
    ])>
        <div x-ref="viewport">
            <div
                @class(['relative', 'flex justify-center' => $centered])
                x-bind:style="{ height: ({{ (int) $height }} * scale) + 'px' }"
            >
                <template x-if="loaded">
                    <iframe
                        title="{{ $title ?? 'Navbar preview' }}"
                        src="{{ $src }}"
                        x-bind:src="(() => { const url = new URL(@js($src), window.location.origin); url.searchParams.set('font', $store.preview.font); return url.toString() })()"
                        width="{{ $width }}"
                        height="{{ $height }}"
                        loading="{{ $loading }}"
                        @class([
                            'block max-w-none border-0',
                            'relative shrink-0 origin-top' => $centered,
                            'absolute top-0 left-0 origin-top-left' => ! $centered,
                        ])
                        x-bind:style="`transform: scale(${scale})`"
                    ></iframe>
                </template>
            </div>
        </div>
    </div>
</div>
