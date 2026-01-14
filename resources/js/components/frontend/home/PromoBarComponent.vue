<template>
    <div v-if="showPromoBar" class="bg-gradient-to-r from-primary via-primary-dark to-primary text-white py-2.5 relative overflow-hidden">
        <div class="container">
            <div class="flex items-center justify-center gap-4">
                <!-- Animated sparkle effect -->
                <span class="hidden sm:inline-flex items-center gap-2 animate-pulse">
                    <i class="lab-line-star text-yellow-300"></i>
                </span>
                
                <!-- Promo messages carousel -->
                <div class="flex items-center justify-center overflow-hidden">
                    <transition name="slide-fade" mode="out-in">
                        <p :key="currentPromoIndex" class="text-xs sm:text-sm font-medium text-center whitespace-nowrap">
                            {{ promoMessages[currentPromoIndex] }}
                        </p>
                    </transition>
                </div>

                <span class="hidden sm:inline-flex items-center gap-2 animate-pulse">
                    <i class="lab-line-star text-yellow-300"></i>
                </span>

                <!-- Close button -->
                <button 
                    @click="closePromoBar" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white transition-colors duration-200"
                    aria-label="Close promo bar"
                >
                    <i class="lab-line-circle-cross text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Animated background decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -left-4 top-0 w-24 h-full bg-white/5 transform -skew-x-12 animate-shimmer"></div>
        </div>
    </div>
</template>

<script>
export default {
    name: "PromoBarComponent",
    data() {
        return {
            showPromoBar: true,
            currentPromoIndex: 0,
            promoMessages: [
                "🚚 Free Shipping on Orders Over KES 2,999 | Shop Now!",
                "🔥 New Arrivals - Fresh Styles Just Dropped!",
                "⚡ Flash Sale - Up to 50% Off Selected Items!",
                "💳 Easy Returns & Secure Payment Guaranteed"
            ],
            intervalId: null
        };
    },
    mounted() {
        // Check if promo bar was previously closed
        const promoClosed = localStorage.getItem('promoBarClosed');
        const closedTime = localStorage.getItem('promoBarClosedTime');
        
        // Show again after 24 hours
        if (promoClosed && closedTime) {
            const hoursSinceClosed = (Date.now() - parseInt(closedTime)) / (1000 * 60 * 60);
            if (hoursSinceClosed < 24) {
                this.showPromoBar = false;
            } else {
                localStorage.removeItem('promoBarClosed');
                localStorage.removeItem('promoBarClosedTime');
            }
        }

        // Auto-rotate promo messages
        this.intervalId = setInterval(() => {
            this.currentPromoIndex = (this.currentPromoIndex + 1) % this.promoMessages.length;
        }, 4000);
    },
    beforeUnmount() {
        if (this.intervalId) {
            clearInterval(this.intervalId);
        }
    },
    methods: {
        closePromoBar() {
            this.showPromoBar = false;
            localStorage.setItem('promoBarClosed', 'true');
            localStorage.setItem('promoBarClosedTime', Date.now().toString());
        }
    }
};
</script>

<style scoped>
.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: all 0.4s ease;
}

.slide-fade-enter-from {
    transform: translateY(10px);
    opacity: 0;
}

.slide-fade-leave-to {
    transform: translateY(-10px);
    opacity: 0;
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%) skewX(-12deg);
    }
    100% {
        transform: translateX(400%) skewX(-12deg);
    }
}

.animate-shimmer {
    animation: shimmer 3s infinite;
}
</style>
