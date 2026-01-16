<template>
    <LoadingComponent :props="loading" />
    
    <!-- Modern Full-Width Hero Section -->
    <section class="relative w-full h-[60vh] sm:h-[70vh] lg:h-[85vh] overflow-hidden">
        <Swiper
            v-if="sliders.length > 0"
            dir="ltr"
            :slides-per-view="1"
            :speed="1200"
            :loop="true"
            :navigation="{
                nextEl: '.hero-next',
                prevEl: '.hero-prev'
            }"
            :pagination="{ 
                clickable: true,
                el: '.hero-pagination',
                bulletClass: 'hero-bullet',
                bulletActiveClass: 'hero-bullet-active'
            }"
            :autoplay="{ 
                delay: 6000, 
                disableOnInteraction: false,
                pauseOnMouseEnter: true 
            }"
            :effect="'fade'"
            :fadeEffect="{ crossFade: true }"
            :modules="modules"
            class="w-full h-full"
            @slideChange="onSlideChange"
        >
            <SwiperSlide v-for="(slider, index) in sliders" :key="slider.id" class="relative">
                <!-- Background Image Only -->
                <div class="absolute inset-0 w-full h-full">
                    <OptimizedImage
                        :src="slider.image_url"
                        :alt="slider.title || 'Hero Banner'"
                        :loading="index === 0 ? 'eager' : 'lazy'"
                        :fetchpriority="index === 0 ? 'high' : 'low'"
                        :width="1920"
                        :height="1080"
                        img-class="w-full h-full object-cover object-center"
                    />
                </div>
            </SwiperSlide>

            <!-- Custom Navigation Arrows -->
            <div class="hidden sm:block">
                <button class="hero-prev absolute left-4 lg:left-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white hover:text-secondary transition-all duration-300 flex items-center justify-center group">
                    <i class="lab-line-arrow-left text-xl lg:text-2xl group-hover:scale-110 transition-transform rtl:rotate-180"></i>
                </button>
                <button class="hero-next absolute right-4 lg:right-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white hover:text-secondary transition-all duration-300 flex items-center justify-center group">
                    <i class="lab-line-arrow-right text-xl lg:text-2xl group-hover:scale-110 transition-transform rtl:rotate-180"></i>
                </button>
            </div>
        </Swiper>

        <!-- Fallback Hero with Static Slider Images -->
        <Swiper
            v-else
            dir="ltr"
            :slides-per-view="1"
            :speed="1200"
            :loop="true"
            :navigation="{
                nextEl: '.hero-next',
                prevEl: '.hero-prev'
            }"
            :pagination="{ 
                clickable: true,
                el: '.hero-pagination',
                bulletClass: 'hero-bullet',
                bulletActiveClass: 'hero-bullet-active'
            }"
            :autoplay="{ 
                delay: 5000, 
                disableOnInteraction: false,
                pauseOnMouseEnter: true 
            }"
            :effect="'fade'"
            :fadeEffect="{ crossFade: true }"
            :modules="modules"
            class="w-full h-full"
        >
            <SwiperSlide v-for="(slide, index) in fallbackSliders" :key="index" class="relative">
                <!-- Background Image Only -->
                <div class="absolute inset-0 w-full h-full">
                    <img
                        :src="slide.image"
                        :alt="'Hero Banner'"
                        class="w-full h-full object-cover object-center"
                    />
                </div>
            </SwiperSlide>

            <!-- Custom Navigation Arrows for Fallback -->
            <div class="hidden sm:block">
                <button class="hero-prev absolute left-4 lg:left-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white hover:text-secondary transition-all duration-300 flex items-center justify-center group">
                    <i class="lab-line-arrow-left text-xl lg:text-2xl group-hover:scale-110 transition-transform rtl:rotate-180"></i>
                </button>
                <button class="hero-next absolute right-4 lg:right-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white hover:text-secondary transition-all duration-300 flex items-center justify-center group">
                    <i class="lab-line-arrow-right text-xl lg:text-2xl group-hover:scale-110 transition-transform rtl:rotate-180"></i>
                </button>
            </div>
        </Swiper>

        <!-- Custom Pagination Dots -->
        <div class="hero-pagination absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 sm:gap-3"></div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 hidden lg:flex flex-col items-center animate-bounce">
            <span class="text-white/60 text-xs uppercase tracking-widest mb-2">Scroll</span>
            <i class="lab-line-arrow-down text-white/60 text-lg"></i>
        </div>
    </section>
</template>

<script>
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import "swiper/css/effect-fade";
import { Navigation, Pagination, Autoplay, EffectFade } from "swiper/modules";
import { Swiper, SwiperSlide } from "swiper/vue";
import statusEnum from "../../../enums/modules/statusEnum";
import LoadingComponent from "../components/LoadingComponent";

export default {
    name: "HeroSliderComponent",
    components: {
        Swiper,
        SwiperSlide,
        LoadingComponent,
    },
    setup() {
        return {
            modules: [Navigation, Pagination, Autoplay, EffectFade],
        };
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            currentSlide: 0,
            sliderProps: {
                search: {
                    paginate: 0,
                    order_column: "id",
                    order_type: "desc",
                    status: statusEnum.ACTIVE,
                },
            },
            // Fallback sliders using static images
            fallbackSliders: [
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
            ],
        };
    },
    computed: {
        sliders() {
            return this.$store.getters["frontendSlider/lists"];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.$store
            .dispatch("frontendSlider/lists", this.sliderProps.search)
            .then((res) => {
                this.loading.isActive = false;
            })
            .catch((err) => {
                this.loading.isActive = false;
            });
    },
    methods: {
        onSlideChange(swiper) {
            this.currentSlide = swiper.realIndex;
        }
    }
};
</script>

<style scoped>
/* Custom Hero Pagination */
:deep(.hero-bullet) {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    transition: all 0.3s ease;
}

:deep(.hero-bullet-active) {
    width: 36px;
    border-radius: 6px;
    background: white;
}

/* Slide-in Animation */
.animate-slide-in {
    animation: slideIn 0.8s ease-out forwards;
}

@keyframes slideIn {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Navigation hover effects */
.hero-prev:hover,
.hero-next:hover {
    transform: translateY(-50%) scale(1.1);
}
</style>
