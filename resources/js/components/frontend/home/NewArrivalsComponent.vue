<template>
    <LoadingComponent :props="loading" />
    
    <section v-if="products.length > 0" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-white to-gray-50">
        <div class="container">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8 sm:mb-12">
                <div>
                    <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 rounded-full mb-3">
                        {{ $t('label.just_landed') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-secondary">
                        {{ $t('label.new_arrivals') }}
                    </h2>
                    <p class="text-gray-500 mt-2 text-sm sm:text-base">
                        {{ $t('message.discover_latest_additions') }}
                    </p>
                </div>
                
                <router-link 
                    :to="{ name: 'frontend.product', query: { sort: 'newest' } }"
                    class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-primary border-2 border-primary rounded-full hover:bg-primary hover:text-white transition-all duration-300"
                >
                    {{ $t('label.view_all') }}
                    <i class="lab-line-arrow-right group-hover:translate-x-1 transition-transform rtl:rotate-180"></i>
                </router-link>
            </div>

            <!-- Products Carousel -->
            <Swiper
                dir="ltr"
                :speed="800"
                :loop="products.length > 4"
                :navigation="{
                    nextEl: '.arrivals-next',
                    prevEl: '.arrivals-prev'
                }"
                :modules="modules"
                :breakpoints="breakpoints"
                class="arrivals-swiper !pb-4"
            >
                <SwiperSlide v-for="product in products" :key="product.id">
                    <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 overflow-hidden">
                        <!-- Product Image -->
                        <div class="relative overflow-hidden aspect-[3/4]">
                            <!-- New Badge -->
                            <span class="absolute top-3 left-3 z-10 px-3 py-1 text-xs font-bold uppercase text-white bg-gradient-to-r from-green-500 to-emerald-500 rounded-full">
                                {{ $t('label.new') }}
                            </span>

                            <!-- Wishlist Button -->
                            <button 
                                type="button" 
                                @click.prevent="toggleWishlist(product)"
                                :class="product.wishlist ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:text-primary'"
                                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full shadow-md flex items-center justify-center transition-all duration-300 opacity-0 group-hover:opacity-100"
                            >
                                <i :class="product.wishlist ? 'lab-fill-heart' : 'lab-line-heart'" class="text-lg"></i>
                            </button>

                            <!-- Product Image -->
                            <router-link :to="{ name: 'frontend.product.details', params: { slug: product.slug } }">
                                <img 
                                    :src="product.cover" 
                                    :alt="product.name"
                                    class="w-full h-full object-cover object-center transform group-hover:scale-110 transition-transform duration-700"
                                />
                            </router-link>

                            <!-- Quick View Button -->
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                <router-link 
                                    :to="{ name: 'frontend.product.details', params: { slug: product.slug } }"
                                    class="flex items-center justify-center w-full py-3 bg-secondary text-white text-sm font-semibold rounded-lg hover:bg-primary transition-colors duration-300"
                                >
                                    <i class="lab-line-eye mr-2"></i>
                                    {{ $t('button.quick_view') }}
                                </router-link>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="p-4">
                            <!-- Product Name -->
                            <h3 class="font-semibold text-secondary mb-2 line-clamp-2 min-h-[48px] group-hover:text-primary transition-colors">
                                <router-link :to="{ name: 'frontend.product.details', params: { slug: product.slug } }">
                                    {{ product.name }}
                                </router-link>
                            </h3>

                            <!-- Rating -->
                            <div v-if="product.rating_star_count > 0" class="flex items-center gap-2 mb-3">
                                <div class="flex items-center">
                                    <i v-for="star in 5" :key="star" 
                                       :class="star <= Math.round(product.rating_star / product.rating_star_count) ? 'text-yellow-400' : 'text-gray-300'"
                                       class="lab-fill-star text-sm"></i>
                                </div>
                                <span class="text-xs text-gray-500">({{ product.rating_star_count }})</span>
                            </div>

                            <!-- Price -->
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-primary">
                                    {{ product.is_offer ? product.discounted_price : product.currency_price }}
                                </span>
                                <span v-if="product.is_offer" class="text-sm text-gray-400 line-through">
                                    {{ product.currency_price }}
                                </span>
                            </div>
                        </div>
                    </div>
                </SwiperSlide>
            </Swiper>

            <!-- Navigation Buttons -->
            <div class="flex items-center justify-center gap-3 mt-8">
                <button class="arrivals-prev w-12 h-12 rounded-full border-2 border-gray-200 text-gray-400 hover:border-primary hover:text-primary hover:bg-primary/5 transition-all duration-300 flex items-center justify-center">
                    <i class="lab-line-arrow-left text-xl rtl:rotate-180"></i>
                </button>
                <button class="arrivals-next w-12 h-12 rounded-full border-2 border-gray-200 text-gray-400 hover:border-primary hover:text-primary hover:bg-primary/5 transition-all duration-300 flex items-center justify-center">
                    <i class="lab-line-arrow-right text-xl rtl:rotate-180"></i>
                </button>
            </div>
        </div>
    </section>
</template>

<script>
import { Navigation } from "swiper/modules";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/navigation";
import LoadingComponent from "../components/LoadingComponent";
import router from "../../../router";

export default {
    name: "NewArrivalsComponent",
    components: {
        Swiper,
        SwiperSlide,
        LoadingComponent,
    },
    setup() {
        return {
            modules: [Navigation],
        };
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            breakpoints: {
                0: { slidesPerView: 1.5, spaceBetween: 12 },
                480: { slidesPerView: 2, spaceBetween: 16 },
                640: { slidesPerView: 2.5, spaceBetween: 20 },
                768: { slidesPerView: 3, spaceBetween: 24 },
                1024: { slidesPerView: 4, spaceBetween: 24 },
                1280: { slidesPerView: 4, spaceBetween: 30 },
            },
        };
    },
    computed: {
        products() {
            return this.$store.getters["frontendProduct/newArrivals"] || [];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.$store.dispatch("frontendProduct/newArrivals", {
            paginate: 0,
            rand: 12,
            order_column: "id",
            order_type: "desc"
        }).then(() => {
            this.loading.isActive = false;
        }).catch(() => {
            this.loading.isActive = false;
        });
    },
    methods: {
        toggleWishlist(product) {
            this.$store.dispatch("frontendWishlist/toggle", {
                product_id: product.id,
                toggle: !product.wishlist
            }).then(() => {
                product.wishlist = !product.wishlist;
            }).catch((err) => {
                if (err.response?.status === 401) {
                    router.push({ name: "auth.login" });
                }
            });
        }
    }
};
</script>
