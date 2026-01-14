<template>
    <LoadingComponent :props="loading" />
    
    <section v-if="categoryTree.length > 0" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container">
            <!-- Section Header -->
            <div class="text-center mb-10 sm:mb-14">
                <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 rounded-full mb-3">
                    {{ $t('label.explore') }}
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-secondary mb-3">
                    {{ $t('label.shop_by_category') }}
                </h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    {{ $t('message.browse_collections') }}
                </p>
            </div>

            <!-- Hierarchical Category Grid (Mega Menu Style) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- Top Level Categories (Parents) -->
                <div 
                    v-for="parentCategory in categoryTree" 
                    :key="parentCategory.id"
                    class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-shadow duration-300 overflow-hidden"
                >
                    <!-- Parent Category Header with Image -->
                    <router-link 
                        :to="{ name: 'frontend.product', query: { category: parentCategory.slug } }"
                        class="group relative block"
                    >
                        <div class="relative h-40 overflow-hidden">
                            <img 
                                :src="parentCategory.cover || defaultCategoryImage" 
                                :alt="parentCategory.name"
                                @error="handleCategoryImageError($event)"
                                class="w-full h-full object-cover object-center transform group-hover:scale-110 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4">
                                <h3 class="text-xl font-bold text-white group-hover:text-primary transition-colors">
                                    {{ getCategoryName(parentCategory.name) }}
                                </h3>
                                <span v-if="parentCategory.products_count" class="text-sm text-white/80">
                                    {{ parentCategory.products_count }} {{ $t('label.items') }}
                                </span>
                            </div>
                        </div>
                    </router-link>

                    <!-- Children Categories (Sub-categories) -->
                    <div v-if="parentCategory.children && parentCategory.children.length > 0" class="p-4">
                        <ul class="space-y-1">
                            <template v-for="childCategory in parentCategory.children.slice(0, 6)" :key="childCategory.id">
                                <li>
                                    <router-link 
                                        :to="{ name: 'frontend.product', query: { category: childCategory.slug } }"
                                        class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors"
                                    >
                                        <span class="text-sm text-gray-700 group-hover:text-primary transition-colors font-medium">
                                            {{ getCategoryName(childCategory.name) }}
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <span v-if="childCategory.products_count" class="text-xs text-gray-400">
                                                {{ childCategory.products_count }}
                                            </span>
                                            <i class="lab-line-chevron-right text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all text-xs rtl:rotate-180"></i>
                                        </div>
                                    </router-link>

                                    <!-- Grandchildren (3rd level) - show on hover or as nested -->
                                    <ul v-if="childCategory.children && childCategory.children.length > 0" class="ml-4 mt-1 space-y-1 border-l-2 border-gray-100 pl-3">
                                        <li v-for="grandChild in childCategory.children.slice(0, 4)" :key="grandChild.id">
                                            <router-link 
                                                :to="{ name: 'frontend.product', query: { category: grandChild.slug } }"
                                                class="group flex items-center justify-between py-1.5 px-2 rounded hover:bg-gray-50 transition-colors"
                                            >
                                                <span class="text-xs text-gray-500 group-hover:text-primary transition-colors">
                                                    {{ getCategoryName(grandChild.name) }}
                                                </span>
                                                <span v-if="grandChild.products_count" class="text-xs text-gray-300">
                                                    {{ grandChild.products_count }}
                                                </span>
                                            </router-link>
                                        </li>
                                        <!-- Show more link if there are more grandchildren -->
                                        <li v-if="childCategory.children.length > 4">
                                            <router-link 
                                                :to="{ name: 'frontend.product', query: { category: childCategory.slug } }"
                                                class="text-xs text-primary hover:underline py-1 px-2 block"
                                            >
                                                +{{ childCategory.children.length - 4 }} {{ $t('label.more') }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </li>
                            </template>
                            <!-- Show more link if there are more children -->
                            <li v-if="parentCategory.children.length > 6" class="pt-2 border-t border-gray-100 mt-2">
                                <router-link 
                                    :to="{ name: 'frontend.product', query: { category: parentCategory.slug } }"
                                    class="flex items-center gap-1 text-sm text-primary hover:underline font-medium"
                                >
                                    {{ $t('label.view_all') }} {{ getCategoryName(parentCategory.name) }}
                                    <i class="lab-line-arrow-right text-xs rtl:rotate-180"></i>
                                </router-link>
                            </li>
                        </ul>
                    </div>

                    <!-- Shop All Button -->
                    <div class="px-4 pb-4">
                        <router-link 
                            :to="{ name: 'frontend.product', query: { category: parentCategory.slug } }"
                            class="block w-full py-2.5 text-center text-sm font-semibold text-white bg-secondary hover:bg-primary rounded-lg transition-colors"
                        >
                            {{ $t('button.shop_all') }} {{ getCategoryName(parentCategory.name) }}
                        </router-link>
                    </div>
                </div>
            </div>

            <!-- View All Categories Button -->
            <div class="text-center mt-10">
                <router-link 
                    :to="{ name: 'frontend.product' }"
                    class="inline-flex items-center gap-2 px-8 py-4 text-base font-semibold text-white bg-secondary rounded-full hover:bg-primary transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                >
                    {{ $t('button.browse_all_categories') }}
                    <i class="lab-line-arrow-right rtl:rotate-180"></i>
                </router-link>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent";
import ImageService from "../../../services/imageService";

export default {
    name: "ShopByCategoryComponent",
    components: {
        LoadingComponent,
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            defaultCategoryImage: ImageService.getDefault('category', 'cover'),
        };
    },
    computed: {
        categoryTree() {
            // Get hierarchical category tree (parent -> children -> grandchildren)
            return this.$store.getters["frontendProductCategory/trees"] || [];
        }
    },
    methods: {
        getCategoryName(name) {
            // Return the category name directly
            return name;
        },
        handleCategoryImageError(event) {
            ImageService.handleImageError(event, 'category', 'cover');
        }
    },
    mounted() {
        this.loading.isActive = true;
        // Use 'trees' action which returns nested category structure
        this.$store
            .dispatch("frontendProductCategory/trees")
            .then(() => {
                this.loading.isActive = false;
            })
            .catch(() => {
                this.loading.isActive = false;
            });
    },
};
</script>
