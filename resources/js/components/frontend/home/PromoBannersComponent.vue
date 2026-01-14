<template>
    <LoadingComponent :props="loading" />
    
    <section v-if="promotions.length > 0" class="py-12 sm:py-16">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <router-link
                    v-for="(promotion, index) in promotions.slice(0, 2)"
                    :key="promotion.id"
                    :to="{ name: 'frontend.promotion.products', params: { slug: promotion.slug } }"
                    class="group relative overflow-hidden rounded-2xl h-[280px] sm:h-[320px]"
                >
                    <!-- Background Image -->
                    <div class="absolute inset-0 w-full h-full">
                        <img 
                            :src="promotion.cover || promotion.preview" 
                            :alt="promotion.name"
                            class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700"
                        />
                        <!-- Gradient Overlay -->
                        <div :class="[
                            'absolute inset-0',
                            index === 0 ? 'bg-gradient-to-r from-primary/80 to-primary/40' : 'bg-gradient-to-r from-secondary/80 to-secondary/40'
                        ]"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative z-10 h-full flex flex-col justify-center p-6 sm:p-10">
                        <!-- Promo Badge -->
                        <span class="inline-block w-fit px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white bg-white/20 backdrop-blur-sm rounded-full mb-4">
                            {{ $t('label.limited_offer') }}
                        </span>

                        <!-- Title -->
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-3 max-w-md">
                            {{ promotion.name }}
                        </h3>

                        <!-- Description -->
                        <p v-if="promotion.description" class="text-white/90 mb-6 max-w-sm text-sm sm:text-base">
                            {{ promotion.description }}
                        </p>

                        <!-- CTA Button -->
                        <button class="inline-flex items-center gap-2 w-fit px-6 py-3 text-sm font-semibold bg-white text-secondary rounded-full hover:bg-secondary hover:text-white transition-all duration-300 shadow-lg">
                            {{ $t('button.shop_now') }}
                            <i class="lab-line-arrow-right transform group-hover:translate-x-1 transition-transform rtl:rotate-180"></i>
                        </button>
                    </div>

                    <!-- Decorative Element -->
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                </router-link>
            </div>
        </div>
    </section>
</template>

<script>
import statusEnum from "../../../enums/modules/statusEnum";
import promotionTypeEnum from "../../../enums/modules/promotionTypeEnum";
import LoadingComponent from "../components/LoadingComponent";

export default {
    name: "PromoBannersComponent",
    components: {
        LoadingComponent,
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
        };
    },
    computed: {
        promotions() {
            return this.$store.getters["frontendPromotion/lists"] || [];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.$store
            .dispatch("frontendPromotion/lists", {
                paginate: 0,
                order_column: "id",
                order_type: "asc",
                type: promotionTypeEnum.SMALL,
                status: statusEnum.ACTIVE,
            })
            .then(() => {
                this.loading.isActive = false;
            })
            .catch(() => {
                this.loading.isActive = false;
            });
    },
};
</script>
