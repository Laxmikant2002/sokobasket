<template>
    <transition name="fade">
        <div v-if="isLoading" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-white/95 backdrop-blur-sm">
            <!-- Animated Logo/Loader -->
            <div class="relative">
                <!-- Outer Ring Animation -->
                <div class="absolute inset-0 rounded-full border-4 border-primary/20 animate-ping"></div>
                
                <!-- Main Logo Container -->
                <div class="relative w-24 h-24 rounded-full bg-white shadow-xl flex items-center justify-center animate-pulse-slow">
                    <img 
                        v-if="logoUrl"
                        :src="logoUrl" 
                        :alt="siteName"
                        class="w-16 h-16 object-contain"
                        @error="handleLogoError"
                    />
                    <div v-else class="w-12 h-12 rounded-full bg-gradient-to-r from-primary to-primary/60 animate-spin-slow"></div>
                </div>
                
                <!-- Spinning Border -->
                <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-primary animate-spin"></div>
            </div>

            <!-- Loading Text -->
            <div class="mt-8 text-center">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ loadingText }}</h3>
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 bg-primary rounded-full animate-bounce" style="animation-delay: 0ms;"></span>
                    <span class="w-2 h-2 bg-primary rounded-full animate-bounce" style="animation-delay: 150ms;"></span>
                    <span class="w-2 h-2 bg-primary rounded-full animate-bounce" style="animation-delay: 300ms;"></span>
                </div>
            </div>

            <!-- Progress Bar (optional) -->
            <div v-if="showProgress && progress > 0" class="mt-6 w-64">
                <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                    <div 
                        class="h-full bg-primary rounded-full transition-all duration-300 ease-out"
                        :style="{ width: progress + '%' }"
                    ></div>
                </div>
                <p class="text-xs text-gray-500 text-center mt-2">{{ progress }}%</p>
            </div>

            <!-- Loading Tips -->
            <div v-if="showTips" class="absolute bottom-10 left-1/2 -translate-x-1/2 max-w-sm text-center px-4">
                <p class="text-sm text-gray-500 italic">
                    <span class="inline-block animate-fade-in">{{ currentTip }}</span>
                </p>
            </div>
        </div>
    </transition>
</template>

<script>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { useStore } from 'vuex';

export default {
    name: "GlobalLoaderComponent",
    props: {
        forceShow: {
            type: Boolean,
            default: false
        },
        text: {
            type: String,
            default: ''
        },
        showProgress: {
            type: Boolean,
            default: false
        },
        progress: {
            type: Number,
            default: 0
        },
        showTips: {
            type: Boolean,
            default: true
        }
    },
    setup(props) {
        const store = useStore();
        const logoFailed = ref(false);
        const currentTipIndex = ref(0);
        let tipInterval = null;

        const tips = [
            'Did you know? We offer free shipping on orders over $50!',
            'Tip: Save your favorites to your wishlist for quick access.',
            'New arrivals are added weekly. Check back often!',
            'Join our newsletter for exclusive discounts.',
            'Need help? Our customer support is available 24/7.',
            'Shop confidently with our 30-day return policy.'
        ];

        const isLoading = computed(() => {
            if (props.forceShow) return true;
            return store.state.frontendGlobalLoader || false;
        });

        const setting = computed(() => store.state.frontendSetting?.value || {});

        const siteName = computed(() => setting.value.company_name || 'Loading...');

        const logoUrl = computed(() => {
            if (logoFailed.value) return null;
            return setting.value.theme_logo || '/images/default/logo/logo.png';
        });

        const loadingText = computed(() => {
            if (props.text) return props.text;
            return 'Loading...';
        });

        const currentTip = computed(() => tips[currentTipIndex.value]);

        const handleLogoError = () => {
            logoFailed.value = true;
        };

        onMounted(() => {
            if (props.showTips) {
                tipInterval = setInterval(() => {
                    currentTipIndex.value = (currentTipIndex.value + 1) % tips.length;
                }, 5000);
            }
        });

        onUnmounted(() => {
            if (tipInterval) {
                clearInterval(tipInterval);
            }
        });

        return {
            isLoading,
            logoUrl,
            siteName,
            loadingText,
            currentTip,
            handleLogoError
        };
    }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

@keyframes pulse-slow {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(0.95);
    }
}

@keyframes spin-slow {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 2s ease-in-out infinite;
}

.animate-spin-slow {
    animation: spin-slow 3s linear infinite;
}

.animate-fade-in {
    animation: fade-in 0.5s ease-out forwards;
}
</style>
