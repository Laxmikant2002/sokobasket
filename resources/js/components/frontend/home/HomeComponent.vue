<template>
    <!-- Promo Bar - Thin top banner with rotating messages -->
    <PromoBarComponent />

    <!-- Hero Section - Full-width auto-rotating banner -->
    <HeroSliderComponent />

    <!-- New Arrivals - Right after hero (impulse buys) -->
    <NewArrivalsComponent />

    <!-- Shop by Category - Hierarchical Mega Menu Style -->
    <ShopByCategoryComponent />

    <!-- Promotional Banners - Side by side promo cards -->
    <PromoBannersComponent />

    <!-- Product Sections from Admin -->
    <ProductSectionComponent />

    <!-- Flash Sale Section -->
    <FlashSaleComponent />

    <!-- Popular Brands -->
    <ProductBrandComponent />

    <!-- Benefits Section -->
    <BenefitComponent />
</template>

<script>
// New Modern Components
import PromoBarComponent from "./PromoBarComponent.vue";
import HeroSliderComponent from "./HeroSliderComponent.vue";
import NewArrivalsComponent from "./NewArrivalsComponent.vue";
import ShopByCategoryComponent from "./ShopByCategoryComponent.vue";
import PromoBannersComponent from "./PromoBannersComponent.vue";

// Existing Components
import BenefitComponent from "./BenefitComponent.vue";
import ProductSectionComponent from "./ProductSectionComponent.vue";
import FlashSaleComponent from "./FlashSaleComponent.vue";
import ProductBrandComponent from "./ProductBrandComponent.vue";

export default {
    name: "HomeComponent",
    components: {
        // New Components
        PromoBarComponent,
        HeroSliderComponent,
        NewArrivalsComponent,
        ShopByCategoryComponent,
        PromoBannersComponent,
        // Existing Components
        FlashSaleComponent,
        BenefitComponent,
        ProductSectionComponent,
        ProductBrandComponent
    }
};
</script>
