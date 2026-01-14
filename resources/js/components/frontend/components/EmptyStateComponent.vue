<template>
    <div class="flex flex-col items-center justify-center py-12 px-4 text-center">
        <!-- Empty State Image -->
        <div class="relative mb-6">
            <img 
                v-if="!imageFailed"
                :src="imageUrl" 
                :alt="title"
                class="w-48 h-48 object-contain mx-auto"
                @error="handleImageError"
            />
            <!-- Fallback Icon -->
            <div v-else class="w-48 h-48 flex items-center justify-center text-gray-300">
                <component :is="fallbackIcon" class="w-32 h-32" />
            </div>
        </div>

        <!-- Title -->
        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ title }}</h3>

        <!-- Description -->
        <p class="text-gray-500 max-w-md mb-6">{{ description }}</p>

        <!-- Action Button -->
        <router-link 
            v-if="actionLink"
            :to="actionLink"
            class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-full hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30"
        >
            <component v-if="actionIcon" :is="actionIcon" class="w-5 h-5" />
            {{ actionText }}
        </router-link>

        <button 
            v-else-if="hasAction"
            @click="$emit('action')"
            class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-full hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30"
        >
            <component v-if="actionIcon" :is="actionIcon" class="w-5 h-5" />
            {{ actionText }}
        </button>
    </div>
</template>

<script>
import { ref, computed, h } from 'vue';

// Default SVG icons as components
const EmptyCartIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z'
            })
        ]);
    }
};

const EmptyWishlistIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'
            })
        ]);
    }
};

const EmptyOrdersIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'
            })
        ]);
    }
};

const EmptySearchIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z'
            })
        ]);
    }
};

const EmptyNotificationsIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'
            })
        ]);
    }
};

const EmptyAddressIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z'
            }),
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z'
            })
        ]);
    }
};

const EmptyReviewsIcon = {
    render() {
        return h('svg', { 
            xmlns: 'http://www.w3.org/2000/svg', 
            fill: 'none', 
            viewBox: '0 0 24 24', 
            stroke: 'currentColor' 
        }, [
            h('path', { 
                'stroke-linecap': 'round', 
                'stroke-linejoin': 'round', 
                'stroke-width': '1.5',
                d: 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z'
            })
        ]);
    }
};

export default {
    name: "EmptyStateComponent",
    props: {
        type: {
            type: String,
            default: 'default',
            validator: (value) => [
                'cart',
                'wishlist', 
                'orders',
                'search',
                'products',
                'notifications',
                'addresses',
                'reviews',
                'default'
            ].includes(value)
        },
        title: {
            type: String,
            default: ''
        },
        description: {
            type: String,
            default: ''
        },
        customImage: {
            type: String,
            default: ''
        },
        actionText: {
            type: String,
            default: ''
        },
        actionLink: {
            type: String,
            default: ''
        },
        hasAction: {
            type: Boolean,
            default: false
        }
    },
    emits: ['action'],
    setup(props) {
        const imageFailed = ref(false);

        const config = computed(() => {
            const configs = {
                cart: {
                    image: '/images/required/empty-cart.gif',
                    title: 'Your cart is empty',
                    description: 'Looks like you haven\'t added anything to your cart yet. Start exploring our products!',
                    actionText: 'Start Shopping',
                    actionLink: '/shop',
                    fallbackIcon: EmptyCartIcon
                },
                wishlist: {
                    image: '/images/required/empty-wishlist.gif',
                    title: 'Your wishlist is empty',
                    description: 'Save your favorite items here for later. Click the heart icon on any product to add it!',
                    actionText: 'Explore Products',
                    actionLink: '/shop',
                    fallbackIcon: EmptyWishlistIcon
                },
                orders: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No orders yet',
                    description: 'You haven\'t placed any orders yet. Browse our collection and place your first order!',
                    actionText: 'Start Shopping',
                    actionLink: '/shop',
                    fallbackIcon: EmptyOrdersIcon
                },
                search: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No results found',
                    description: 'We couldn\'t find any products matching your search. Try different keywords or browse our categories.',
                    actionText: 'Browse Categories',
                    actionLink: '/categories',
                    fallbackIcon: EmptySearchIcon
                },
                products: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No products available',
                    description: 'There are no products in this category yet. Check back later or explore other categories.',
                    actionText: 'View All Categories',
                    actionLink: '/categories',
                    fallbackIcon: EmptySearchIcon
                },
                notifications: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No notifications',
                    description: 'You\'re all caught up! We\'ll notify you when there\'s something new.',
                    actionText: '',
                    actionLink: '',
                    fallbackIcon: EmptyNotificationsIcon
                },
                addresses: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No addresses saved',
                    description: 'Add a shipping address to make checkout faster and easier.',
                    actionText: 'Add Address',
                    actionLink: '',
                    fallbackIcon: EmptyAddressIcon
                },
                reviews: {
                    image: '/images/required/empty-cart.gif',
                    title: 'No reviews yet',
                    description: 'Be the first to share your experience with this product!',
                    actionText: 'Write a Review',
                    actionLink: '',
                    fallbackIcon: EmptyReviewsIcon
                },
                default: {
                    image: '/images/required/empty-cart.gif',
                    title: 'Nothing here yet',
                    description: 'This section is empty. Content will appear here once available.',
                    actionText: '',
                    actionLink: '',
                    fallbackIcon: EmptySearchIcon
                }
            };
            return configs[props.type] || configs.default;
        });

        const imageUrl = computed(() => {
            return props.customImage || config.value.image;
        });

        const title = computed(() => {
            return props.title || config.value.title;
        });

        const description = computed(() => {
            return props.description || config.value.description;
        });

        const actionText = computed(() => {
            return props.actionText || config.value.actionText;
        });

        const actionLink = computed(() => {
            return props.actionLink || config.value.actionLink;
        });

        const actionIcon = computed(() => {
            if (actionLink.value?.includes('shop')) {
                return EmptyCartIcon;
            }
            return null;
        });

        const fallbackIcon = computed(() => config.value.fallbackIcon);

        const handleImageError = () => {
            imageFailed.value = true;
        };

        return {
            imageFailed,
            imageUrl,
            title,
            description,
            actionText,
            actionLink,
            actionIcon,
            fallbackIcon,
            handleImageError
        };
    }
};
</script>
