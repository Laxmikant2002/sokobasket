<template>
    <div class="product-card group relative bg-white rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-xl">
        <!-- Product Image Container -->
        <div class="relative overflow-hidden aspect-[3/4]">
            <!-- Badges -->
            <div class="absolute top-3 left-3 z-10 flex flex-col gap-2">
                <!-- Flash Sale Badge -->
                <span 
                    v-if="product.is_offer && product.flash_sale"
                    class="px-3 py-1 text-xs font-bold text-white bg-gradient-to-r from-red-500 to-orange-500 rounded-full shadow-lg"
                >
                    {{ $t('label.flash_sale') }}
                </span>
                
                <!-- Discount Badge -->
                <span 
                    v-else-if="product.is_offer && product.discount"
                    class="px-3 py-1 text-xs font-bold text-white bg-red-500 rounded-full"
                >
                    -{{ product.discount }}%
                </span>
                
                <!-- New Badge -->
                <span 
                    v-if="isNew"
                    class="px-3 py-1 text-xs font-bold text-white bg-green-500 rounded-full"
                >
                    {{ $t('label.new') }}
                </span>
            </div>

            <!-- Wishlist Button -->
            <button 
                type="button" 
                @click.prevent="toggleWishlist"
                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full shadow-md flex items-center justify-center transition-all duration-300 opacity-0 group-hover:opacity-100"
                :class="product.wishlist ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:text-primary'"
            >
                <i :class="product.wishlist ? 'lab-fill-heart' : 'lab-line-heart'" class="text-lg"></i>
            </button>

            <!-- Product Image -->
            <router-link 
                :to="{ name: 'frontend.product.details', params: { slug: product.slug } }"
                class="block w-full h-full"
            >
                <img 
                    :src="productImage" 
                    :alt="product.name"
                    @error="handleImageError"
                    class="w-full h-full object-cover object-center transform group-hover:scale-110 transition-transform duration-700"
                    loading="lazy"
                />
            </router-link>

            <!-- Quick Actions Overlay -->
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-black/60 to-transparent">
                <div class="flex items-center justify-center gap-3">
                    <!-- Quick View -->
                    <router-link 
                        :to="{ name: 'frontend.product.details', params: { slug: product.slug } }"
                        class="w-10 h-10 rounded-full bg-white text-secondary flex items-center justify-center hover:bg-primary hover:text-white transition-colors duration-300"
                        :title="$t('button.quick_view')"
                    >
                        <i class="lab-line-eye text-lg"></i>
                    </router-link>

                    <!-- Add to Cart -->
                    <button 
                        v-if="product.stock > 0"
                        @click.prevent="addToCart"
                        class="flex-1 py-2.5 px-4 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors duration-300"
                    >
                        <i class="lab-line-bag mr-1"></i>
                        {{ $t('button.add_to_cart') }}
                    </button>
                    <span v-else class="flex-1 py-2.5 px-4 bg-gray-400 text-white text-sm font-semibold rounded-lg text-center">
                        {{ $t('label.out_of_stock') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="p-4">
            <!-- Brand -->
            <p v-if="product.brand" class="text-xs text-gray-500 uppercase tracking-wide mb-1">
                {{ product.brand.name }}
            </p>

            <!-- Product Name -->
            <h3 class="font-semibold text-secondary mb-2 line-clamp-2 min-h-[48px] group-hover:text-primary transition-colors">
                <router-link :to="{ name: 'frontend.product.details', params: { slug: product.slug } }">
                    {{ product.name }}
                </router-link>
            </h3>

            <!-- Rating -->
            <div v-if="product.rating_star_count > 0" class="flex items-center gap-2 mb-3">
                <div class="flex items-center">
                    <i 
                        v-for="star in 5" 
                        :key="star" 
                        :class="star <= Math.round(product.rating_star / product.rating_star_count) ? 'text-yellow-400' : 'text-gray-300'"
                        class="lab-fill-star text-sm"
                    ></i>
                </div>
                <span class="text-xs text-gray-500">
                    ({{ product.rating_star_count }})
                </span>
            </div>

            <!-- Price -->
            <div class="flex items-center gap-2">
                <span class="text-lg font-bold" :class="product.is_offer ? 'text-red-500' : 'text-primary'">
                    {{ product.is_offer ? product.discounted_price : product.currency_price }}
                </span>
                <span v-if="product.is_offer" class="text-sm text-gray-400 line-through">
                    {{ product.currency_price }}
                </span>
            </div>

            <!-- Stock Status -->
            <div v-if="product.stock <= 5 && product.stock > 0" class="mt-2">
                <span class="text-xs text-orange-500 font-medium">
                    {{ $t('label.only') }} {{ product.stock }} {{ $t('label.left') }}!
                </span>
            </div>
        </div>
    </div>
</template>

<script>
import ImageService from "../../../services/imageService";
import notificationService from "../../../services/notificationService";
import router from "../../../router";

export default {
    name: "ProductCardComponent",
    props: {
        product: {
            type: Object,
            required: true
        }
    },
    data() {
        return {
            imageError: false
        };
    },
    computed: {
        productImage() {
            if (this.imageError) {
                return ImageService.getDefault('product', 'cover');
            }
            return this.product.cover || ImageService.getDefault('product', 'cover');
        },
        isNew() {
            // Consider product new if created within last 30 days
            if (!this.product.created_at) return false;
            const created = new Date(this.product.created_at);
            const now = new Date();
            const diffDays = Math.floor((now - created) / (1000 * 60 * 60 * 24));
            return diffDays <= 30;
        }
    },
    methods: {
        handleImageError(event) {
            this.imageError = true;
            event.target.src = ImageService.getDefault('product', 'cover');
        },
        toggleWishlist() {
            this.$store.dispatch("frontendWishlist/toggle", {
                product_id: this.product.id,
                toggle: !this.product.wishlist
            }).then(() => {
                this.product.wishlist = !this.product.wishlist;
            }).catch((err) => {
                if (err.response?.status === 401) {
                    router.push({ name: "auth.login" });
                }
            });
        },
        addToCart() {
            // Play add to cart sound
            notificationService.playAddToCartSound();
            
            this.$store.dispatch("frontendCart/add", {
                product_id: this.product.id,
                quantity: 1,
                variation_id: null,
            }).then(() => {
                // Show success feedback
                this.$emit('added-to-cart', this.product);
            }).catch((err) => {
                if (err.response?.status === 401) {
                    router.push({ name: "auth.login" });
                }
            });
        }
    }
};
</script>

<style scoped>
.product-card {
    container-type: inline-size;
}

/* Responsive adjustments based on card width */
@container (max-width: 200px) {
    .product-card .min-h-\[48px\] {
        min-height: 40px;
    }
}
</style>
