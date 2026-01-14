/**
 * Image Service - Production-level image handling for e-commerce
 * 
 * Centralized image path management and fallback handling
 * Similar to how major e-commerce sites like Amazon handle images
 */

class ImageService {
    /**
     * Default image paths for different types
     */
    static DEFAULT_IMAGES = {
        product: {
            cover: '/images/default/product/cover.png',
            preview: '/images/default/product/preview.png',
            thumb: '/images/default/product/thumb.png',
        },
        category: {
            cover: '/images/default/category/cover.png',
            thumb: '/images/default/category/thumb.png',
        },
        brand: {
            cover: '/images/default/brand/cover.png',
            thumb: '/images/default/brand/thumb.png',
        },
        promotion: {
            cover: '/images/default/promotion/cover.png',
            preview: '/images/default/promotion/preview.png',
        },
        benefit: {
            icon: '/images/default/benefit/icon.png',
        },
        coupon: {
            cover: '/images/default/coupon/cover.png',
        },
        slider: {
            banner: '/images/default/slider/banner.png',
        },
        seo: {
            cover: '/images/default/seo/cover.png',
            thumb: '/images/default/seo/thumb.png',
        },
        profile: {
            avatar: '/images/required/profile.png',
        },
    };

    /**
     * Required system images
     */
    static REQUIRED_IMAGES = {
        error: {
            '403': '/images/required/403.png',
            '404': '/images/required/404.png',
        },
        emptyStates: {
            cart: '/images/required/empty-cart.gif',
            wishlist: '/images/required/empty-wishlist.gif',
        },
        appStores: {
            playStore: '/images/required/play-store.png',
            appStore: '/images/required/app-store.png',
        },
        auth: {
            background: '/images/required/auth.jpg',
        },
        payment: {
            loading: '/images/required/payment-loading.gif',
            confirm: '/images/required/confirm.gif',
        },
        branding: {
            logo: '/images/required/theme-logo.png',
            favicon: '/images/required/theme-favicon-logo.png',
            footerLogo: '/images/required/theme-footer-logo.png',
        },
    };

    /**
     * Seeder image paths for demo data
     */
    static SEEDER_PATHS = {
        slider: '/images/seeder/slider',
        product: '/images/seeder/product',
        category: '/images/seeder/product-category',
        brand: '/images/seeder/brand',
        promotion: '/images/seeder/promotion',
        benefit: '/images/seeder/benefit',
        coupon: '/images/seeder/coupon',
        sizeChart: '/images/seeder/size-chart',
    };

    /**
     * Get default image for a type
     * @param {string} type - Type of image (product, category, etc.)
     * @param {string} variant - Variant (cover, thumb, etc.)
     * @returns {string}
     */
    static getDefault(type, variant = 'cover') {
        if (this.DEFAULT_IMAGES[type] && this.DEFAULT_IMAGES[type][variant]) {
            return this.DEFAULT_IMAGES[type][variant];
        }
        return this.DEFAULT_IMAGES.product.cover;
    }

    /**
     * Get required system image
     * @param {string} category - Category (error, emptyStates, etc.)
     * @param {string} name - Name of the image
     * @returns {string}
     */
    static getRequired(category, name) {
        if (this.REQUIRED_IMAGES[category] && this.REQUIRED_IMAGES[category][name]) {
            return this.REQUIRED_IMAGES[category][name];
        }
        return '';
    }

    /**
     * Get image with fallback
     * @param {string|null} imageSrc - Primary image source
     * @param {string} type - Type for fallback
     * @param {string} variant - Variant for fallback
     * @returns {string}
     */
    static getOrDefault(imageSrc, type, variant = 'cover') {
        if (imageSrc && imageSrc.trim() !== '') {
            return imageSrc;
        }
        return this.getDefault(type, variant);
    }

    /**
     * Handle image load error - set fallback
     * @param {Event} event - Error event
     * @param {string} type - Type for fallback
     * @param {string} variant - Variant for fallback
     */
    static handleImageError(event, type = 'product', variant = 'cover') {
        const fallback = this.getDefault(type, variant);
        if (event.target && event.target.src !== fallback) {
            event.target.src = fallback;
        }
    }

    /**
     * Get fashion slider images
     * @returns {Array}
     */
    static getFashionSliders() {
        return [
            {
                image: '/images/seeder/slider/fashion/slider_one.png',
                title: 'Discover Your Style',
                description: 'Shop the latest trends in fashion and sportswear with amazing deals',
                badge: 'New Collection',
            },
            {
                image: '/images/seeder/slider/fashion/slider_two.png',
                title: 'Premium Quality',
                description: 'Experience the finest quality products at unbeatable prices',
                badge: 'Best Seller',
            },
            {
                image: '/images/seeder/slider/fashion/slider_three.png',
                title: 'Exclusive Offers',
                description: 'Get exclusive discounts on your favorite brands and products',
                badge: 'Limited Time',
            },
        ];
    }

    /**
     * Get benefit images
     * @returns {Object}
     */
    static getBenefitImages() {
        return {
            'Professional Service': '/images/seeder/benefit/professional_service.png',
            'Secure Payment': '/images/seeder/benefit/secure_payment.png',
            'Fast Delivery': '/images/seeder/benefit/fast_delivery.png',
            'Quality & Savings': '/images/seeder/benefit/quality_&_savings.png',
        };
    }

    /**
     * Get promotion images for fashion theme
     * @returns {Object}
     */
    static getPromotionImages() {
        return {
            'winter_exclusive_for_man': '/images/seeder/promotion/fashion/winter_exclusive_for_man.png',
            'winter_exclusive_for_woman': '/images/seeder/promotion/fashion/winter_exclusive_for_woman.png',
            'winter_exclusive_for_kids': '/images/seeder/promotion/fashion/winter_exclusive_for_kids.png',
            'winter_collection': '/images/seeder/promotion/fashion/winter_collection.png',
        };
    }

    /**
     * Get brand images
     * @returns {Object}
     */
    static getBrandImages() {
        const basePath = '/images/seeder/brand/fashion/';
        return {
            'Babymel': basePath + 'babymel.png',
            'Burberry': basePath + 'burberry.png',
            'Camper': basePath + 'camper.png',
            'Chanel': basePath + 'chanel.png',
            'Dr. Martens': basePath + 'dr._martens.png',
            'Fila': basePath + 'fila.png',
            "Levi's": basePath + "levi's.png",
            'puma': basePath + 'puma.png',
        };
    }

    /**
     * Get category images
     * @returns {Object}
     */
    static getCategoryImages() {
        const basePath = '/images/seeder/product-category/fashion/';
        return {
            'Men': basePath + 'men.png',
            'Women': basePath + 'women.png',
            'Juniors': basePath + 'juniors.png',
            'Clothing': basePath + 'clothing.png',
            'Shoes': basePath + 'shoes.png',
            'Accessories': basePath + 'accessories.png',
        };
    }

    /**
     * Create responsive image srcset
     * @param {string} basePath - Base path without extension
     * @param {Array} sizes - Array of size suffixes
     * @returns {string}
     */
    static createSrcSet(basePath, sizes = ['@1x', '@2x', '@3x']) {
        return sizes.map((size, index) => {
            const multiplier = index + 1;
            return `${basePath}${size}.png ${multiplier}x`;
        }).join(', ');
    }

    /**
     * Preload critical images
     * @param {Array} images - Array of image URLs to preload
     */
    static preloadImages(images) {
        images.forEach(src => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = src;
            document.head.appendChild(link);
        });
    }

    /**
     * Create placeholder image URL (for lazy loading)
     * @param {number} width 
     * @param {number} height 
     * @param {string} color 
     * @returns {string}
     */
    static createPlaceholder(width = 300, height = 300, color = 'f0f0f0') {
        // Returns a simple gray placeholder
        return `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='${width}' height='${height}'%3E%3Crect fill='%23${color}' width='100%25' height='100%25'/%3E%3C/svg%3E`;
    }
}

export default ImageService;
