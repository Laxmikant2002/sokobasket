<template>
    <LoadingComponent :props="loading" />
    
    <section class="py-12 sm:py-20">
        <div class="container max-w-2xl">
            <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-12 text-center">
                <!-- Success Animation/Image -->
                <div class="mb-8">
                    <img 
                        :src="setting.image_confirm || '/images/required/confirm.gif'" 
                        alt="Order Confirmed"
                        class="w-32 h-32 sm:w-40 sm:h-40 mx-auto"
                    />
                </div>

                <!-- Success Message -->
                <div class="mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-secondary mb-3">
                        {{ $t('message.order_confirmed') }}
                    </h1>
                    <p class="text-gray-500 text-lg">
                        {{ $t('message.thank_you_for_order') }}
                    </p>
                </div>

                <!-- Order Details Card -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 text-left">
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
                        <span class="text-gray-500">{{ $t('label.order_number') }}</span>
                        <span class="font-bold text-secondary">#{{ orderSerialNo }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200" v-if="orderDate">
                        <span class="text-gray-500">{{ $t('label.order_date') }}</span>
                        <span class="font-medium text-secondary">{{ orderDate }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200" v-if="totalAmount">
                        <span class="text-gray-500">{{ $t('label.total_amount') }}</span>
                        <span class="font-bold text-primary text-lg">{{ totalAmount }}</span>
                    </div>

                    <div class="flex items-center justify-between" v-if="paymentMethod">
                        <span class="text-gray-500">{{ $t('label.payment_method') }}</span>
                        <span class="font-medium text-secondary">{{ paymentMethod }}</span>
                    </div>
                </div>

                <!-- Status Timeline -->
                <div class="mb-8">
                    <div class="flex items-center justify-center gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                                <i class="lab-fill-save text-lg"></i>
                            </div>
                            <span class="text-xs text-green-600 font-medium">{{ $t('label.order_placed') }}</span>
                        </div>
                        
                        <div class="flex-1 h-1 bg-gray-200 rounded-full relative">
                            <div class="absolute inset-y-0 left-0 w-1/3 bg-green-500 rounded-full"></div>
                        </div>
                        
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center mb-2">
                                <i class="lab-line-delivery text-lg"></i>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">{{ $t('label.processing') }}</span>
                        </div>
                        
                        <div class="flex-1 h-1 bg-gray-200 rounded-full"></div>
                        
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center mb-2">
                                <i class="lab-fill-bag text-lg"></i>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">{{ $t('label.delivered') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Email Notification -->
                <div class="bg-blue-50 rounded-lg p-4 mb-8 flex items-start gap-3 text-left">
                    <i class="lab-line-mail text-blue-500 text-xl flex-shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-sm text-blue-800">
                            {{ $t('message.order_confirmation_email') }}
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <router-link 
                        :to="{ name: 'frontend.account.orderHistory' }"
                        class="flex-1 py-3 px-6 bg-secondary text-white font-semibold rounded-full hover:bg-secondary-dark transition-colors duration-300"
                    >
                        <i class="lab-line-bag mr-2"></i>
                        {{ $t('button.view_orders') }}
                    </router-link>
                    
                    <router-link 
                        :to="{ name: 'frontend.home' }"
                        class="flex-1 py-3 px-6 border-2 border-primary text-primary font-semibold rounded-full hover:bg-primary hover:text-white transition-colors duration-300"
                    >
                        {{ $t('button.continue_shopping') }}
                    </router-link>
                </div>
            </div>

            <!-- Recommendations Section -->
            <div class="mt-12" v-if="recommendedProducts.length > 0">
                <h2 class="text-xl font-bold text-secondary mb-6 text-center">
                    {{ $t('label.you_may_also_like') }}
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <ProductListComponent :products="recommendedProducts.slice(0, 4)" />
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent";
import ProductListComponent from "../components/ProductListComponent";
import notificationService from "../../../services/notificationService";

export default {
    name: "OrderConfirmationComponent",
    components: {
        LoadingComponent,
        ProductListComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            orderSerialNo: '',
            orderDate: '',
            totalAmount: '',
            paymentMethod: ''
        };
    },
    computed: {
        setting() {
            return this.$store.getters['frontendSetting/lists'];
        },
        recommendedProducts() {
            return this.$store.getters['frontendProduct/flashSaleProducts'] || [];
        }
    },
    mounted() {
        // Play success sound on mount
        notificationService.playSuccessSound();
        
        // Get order details from route params or query
        this.orderSerialNo = this.$route.query.order_id || this.$route.params.orderId || '';
        this.orderDate = this.$route.query.date || new Date().toLocaleDateString();
        this.totalAmount = this.$route.query.total || '';
        this.paymentMethod = this.$route.query.payment || '';
        
        // Fetch recommended products
        this.fetchRecommendedProducts();
    },
    methods: {
        fetchRecommendedProducts() {
            this.$store.dispatch("frontendProduct/flashSaleProducts", {
                paginate: 0,
                rand: 4
            }).catch(() => {});
        }
    }
};
</script>
