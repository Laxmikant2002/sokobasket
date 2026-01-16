<template>
    <img
        :src="optimizedSrc"
        :alt="alt"
        :loading="loading"
        :fetchpriority="fetchpriority"
        :width="width"
        :height="height"
        :class="imgClass"
        @load="$emit('load')"
        @error="$emit('error')"
    />
</template>

<script>
export default {
    name: 'OptimizedImage',
    props: {
        src: {
            type: String,
            required: true
        },
        alt: {
            type: String,
            default: ''
        },
        loading: {
            type: String,
            default: 'lazy',
            validator: value => ['lazy', 'eager'].includes(value)
        },
        fetchpriority: {
            type: String,
            default: 'auto',
            validator: value => ['high', 'low', 'auto'].includes(value)
        },
        width: {
            type: [String, Number],
            default: null
        },
        height: {
            type: [String, Number],
            default: null
        },
        imgClass: {
            type: String,
            default: ''
        },
        webp: {
            type: Boolean,
            default: true
        }
    },
    computed: {
        optimizedSrc() {
            if (!this.webp) return this.src;

            // Convert to WebP if supported
            if (this.supportsWebP()) {
                return this.convertToWebP(this.src);
            }

            return this.src;
        }
    },
    methods: {
        supportsWebP() {
            // Check if browser supports WebP
            const canvas = document.createElement('canvas');
            canvas.width = 1;
            canvas.height = 1;
            return canvas.toDataURL('image/webp').indexOf('data:image/webp') === 0;
        },
        convertToWebP(src) {
            // Convert image URL to WebP version
            // This assumes your server serves WebP versions with .webp extension
            if (src.includes('/storage/')) {
                return src.replace(/\.(jpg|jpeg|png|gif)$/i, '.webp');
            }
            return src;
        }
    }
}
</script>

<style scoped>
img {
    transition: opacity 0.3s ease-in-out;
}

img[loading="lazy"] {
    opacity: 0;
}

img[loading="lazy"]:not([data-loaded]) {
    opacity: 0;
}

img[data-loaded] {
    opacity: 1;
}
</style>