<template>
    <header
        :class="[
            'transition-all duration-300 z-40',
            isSticky 
                ? 'fixed top-0 left-0 w-full shadow-lg bg-white' 
                : 'relative shadow-xs bg-white'
        ]"
    >
        <div class="container py-3.5 px-4 lg:py-0">
            <div class="flex items-center justify-between gap-2">
                <!--  Logo & Mobile Responsive Start -->
                <div class="flex items-center flex-shrink-0 gap-2">
                    <button
                        type="button"
                        class="leading-none block lg:hidden"
                        @click.prevent="showTarget('mobile-sidebar-canvas', 'canvas-active')"
                    >
                        <i class="lab-line-humburger text-xl"></i>
                    </button>

                    <router-link
                        :to="{ name: 'frontend.home' }"
                        class="router-link-active router-link-exact-active flex-shrink-0"
                    >
                        <img
                            class="w-28 sm:w-32"
                            :src="setting.theme_logo"
                            alt="logo"
                        />
                    </router-link>
                </div>

                <button
                    type="button"
                    class="leading-none block lg:hidden"
                    @click.prevent="showTarget('search', 'search-active')"
                >
                    <i class="lab-line-search text-xl"></i>
                </button>
                <!--  Logo & Mobile Responsive End -->

                <!-- MenuBar Start -->
                <nav class="header-nav hidden lg:block">
                    <ul class="header-nav-list">
                        <li class="header-nav-item">
                            <router-link
                                class="header-nav-menu"
                                :class="
                                    checkIsPathAndRoutePathSame('/home')
                                        ? 'router-link-active router-link-exact-active'
                                        : ''
                                "
                                :to="{ name: 'frontend.home' }"
                            >
                                {{ $t("label.home") }}
                            </router-link>
                        </li>

                        <li
                            class="header-nav-item gap-2"
                            @mouseleave="showDropdown = false"
                        >
                            <!-- Button to Toggle the Dropdown -->
                            <button
                                type="button"
                                @mouseover="showDropdown = true"
                                class="header-nav-menu down-arrow"
                                @click="showDropdown = !showDropdown"
                            >
                                {{ $t("label.categories") }}
                            </button>

                            <!-- Dropdown Menu -->
                            <transition name="fade">
                                <div
                                    v-if="showDropdown"
                                    class="absolute ltr:left-0 rtl:right-0 z-10 origin-top transition-all duration-300 top-full"
                                    style="min-width: 500px;"
                                >
                                    <div
                                        @mouseleave="showDropdown = false"
                                    >
                                        <div
                                            class="rounded-b-2xl shadow-paper bg-white"
                                        >
                                            <nav
                                                class="w-full flex items-center justify-center"
                                            >
                                                <div
                                                    v-for="(category, index) in categories"
                                                    :key="index"
                                                    @click.prevent="handleCategoryClick(category.slug)"
                                                    @mouseover="activeTab = 'category_' + category.slug"
                                                    class="text-center capitalize text-sm font-semibold tracking-wide px-8 py-4 transition-all duration-300 relative before:content-[''] before:absolute before:bottom-0 before:left-0 before:h-0.5 before:bg-primary hover:text-primary cursor-pointer"
                                                    :class="{
                                                        'text-center text-primary before:w-full before:transition-all before:duration-300':
                                                            activeTab === 'category_' + category.slug,
                                                    }"
                                                >
                                                    {{ category.name }}
                                                </div>
                                            </nav>
                                            <div
                                                v-for="category in categories"
                                                :key="category.slug"
                                            >
                                                <div
                                                    v-if="category.children && category.children.length > 0"
                                                    :class="{
                                                        block: activeTab === 'category_' + category.slug,
                                                        hidden: activeTab !== 'category_' + category.slug,
                                                    }"
                                                    class="flex items-start gap-4 p-4 border-t border-gray-200"
                                                >
                                                    <div class="w-32 h-40 flex-shrink-0">
                                                        <img
                                                            class="w-full h-full object-top object-cover rounded-lg"
                                                            :src="category.cover || '/images/default/category/cover.png'"
                                                            alt="category"
                                                            @error="$event.target.src = '/images/default/category/cover.png'"
                                                    </div>
                                                    <div class="flex-1">
                                                        <div class="grid gap-3 grid-cols-2">
                                                            <div
                                                                v-for="children in category.children"
                                                                :key="children.slug"
                                                                class="self-start"
                                                            >
                                                                <h3 class="text-sm font-semibold capitalize pb-2 border-b border-slate-200">
                                                                    <router-link
                                                                        :to="{
                                                                            name: 'frontend.product',
                                                                            query: { category: children.slug },
                                                                        }"
                                                                        class="hover:text-primary transition-all duration-300"
                                                                        @click="showDropdown = false"
                                                                    >
                                                                        {{ children.name }}
                                                                    </router-link>
                                                                </h3>
                                                                <nav
                                                                    v-if="children.children && children.children.length > 0"
                                                                    class="flex flex-col mt-2"
                                                                >
                                                                    <MenuChildrenComponent :categories="children.children" />
                                                                </nav>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Show message if category has no subcategories -->
                                                <div
                                                    v-else-if="activeTab === 'category_' + category.slug"
                                                    class="p-4 border-t border-gray-200 text-center"
                                                >
                                                    <router-link
                                                        :to="{
                                                            name: 'frontend.product',
                                                            query: { category: category.slug },
                                                        }"
                                                        class="text-primary hover:underline"
                                                        @click="showDropdown = false"
                                                    >
                                                        View all {{ category.name }} products →
                                                    </router-link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </transition>
                        </li>

                        <li class="header-nav-item">
                            <router-link
                                class="header-nav-menu"
                                :class="
                                    checkIsPathAndRoutePathSame('/offers')
                                        ? 'router-link-active router-link-exact-active'
                                        : ''
                                "
                                :to="{ name: 'frontend.offers' }"
                            >
                                {{ $t("label.offers") }}
                            </router-link>
                        </li>
                        <li class="header-nav-item">
                            <router-link
                                class="header-nav-menu"
                                :class="
                                    checkIsPathAndRoutePathSame('/flash-sale')
                                        ? 'router-link-active router-link-exact-active'
                                        : ''
                                "
                                :to="{ name: 'frontend.flashSale.products' }"
                            >
                                {{ $t("label.flash_sale") }}
                            </router-link>
                        </li>
                    </ul>
                </nav>
                <!-- MenuBar End -->

                <!-- Desktop Search Start -->
                <form
                    @submit.prevent="search"
                    class="place-item-center justify-center hidden md:w-full lg:w-96 h-10 rounded-3xl lg:flex items-center gap-2 px-4 pb-2 border border-gray-100 bg-gray-100 transition-all duration-300 focus-within:border-primary focus-within:bg-white"
                    style="margin: 0 auto"
                >
                    <button class="lab-line-search text-lg flex-shrink-0"></button>
                    <input
                        v-model="searchProduct"
                        class="w-full h-full"
                        type="search"
                        :placeholder="$t('label.search') + '...'"
                    />
                </form>
                <!-- Desktop Search End -->

                <!-- Language Selector Start -->
                <div class="hidden lg:block relative group" @mouseleave="showLanguage = false">
                    <button
                        type="button"
                        @mouseover="showLanguage = true"
                        class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-heading hover:text-primary transition-all duration-300"
                    >
                        <i class="fa-solid fa-globe text-lg"></i>
                        <span class="uppercase">{{ currentLanguageCode }}</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <transition name="fade">
                        <div
                            v-if="showLanguage"
                            class="absolute top-full ltr:right-0 rtl:left-0 w-40 pt-2 z-10"
                        >
                            <div class="w-full rounded-lg shadow-paper bg-white py-2">
                                <button
                                    v-for="language in languages"
                                    :key="language.id"
                                    @click="changeLanguage(language.id, language.code, language.display_mode)"
                                    class="w-full flex items-center gap-2 text-sm font-medium capitalize py-2 px-4 hover:bg-gray-100 transition-all duration-300"
                                    :class="{ 'text-primary': defaultLanguage === language.id }"
                                >
                                    <img v-if="language.image" :src="language.image" :alt="language.name" class="w-5 h-4 object-cover rounded" />
                                    {{ language.name }}
                                </button>
                            </div>
                        </div>
                    </transition>
                </div>
                <!-- Language Selector End -->

                <!-- Wishlist Start -->
                <router-link
                    :to="{ name: 'frontend.wishlist' }"
                    class="hidden lg:flex flex-shrink-0 relative"
                >
                    <i class="lab-line-heart text-xl w-10 h-10 !leading-10 text-center rounded-full bg-gray-100 text-heading hover:bg-primary hover:text-white transition-all duration-300"></i>
                </router-link>
                <!-- Wishlist End -->

                <!-- My Account Start -->
                <div class="hidden lg:block relative group" @mouseleave="showAccount = false">
                    <button
                        type="button"
                        @mouseover="showAccount = true"
                        class="flex items-center gap-2"
                    >
                        <i class="lab-line-user text-xl w-10 h-10 !leading-10 text-center rounded-full bg-gray-100 text-heading group-hover:bg-primary group-hover:text-white transition-all duration-300"></i>
                    </button>
                    <transition name="fade">
                        <div
                            v-if="showAccount"
                            class="absolute top-full ltr:right-0 rtl:left-0 w-56 pt-2 z-10"
                        >
                            <div class="w-full rounded-lg shadow-paper bg-white p-4">
                                <div v-if="logged" class="flex flex-col gap-2">
                                    <router-link
                                        :to="{ name: 'frontend.account' }"
                                        class="flex items-center gap-2 text-sm font-medium capitalize py-2 px-3 rounded-lg hover:bg-gray-100 transition-all duration-300"
                                    >
                                        <i class="lab-line-user text-lg"></i>
                                        {{ $t("label.my_account") }}
                                    </router-link>
                                    <router-link
                                        :to="{ name: 'frontend.account.orderHistory' }"
                                        class="flex items-center gap-2 text-sm font-medium capitalize py-2 px-3 rounded-lg hover:bg-gray-100 transition-all duration-300"
                                    >
                                        <i class="lab-line-bag text-lg"></i>
                                        {{ $t("label.order_history") }}
                                    </router-link>
                                    <button
                                        @click="logout"
                                        class="flex items-center gap-2 text-sm font-medium capitalize py-2 px-3 rounded-lg hover:bg-gray-100 transition-all duration-300 text-danger"
                                    >
                                        <i class="lab-line-logout text-lg"></i>
                                        {{ $t("button.logout") }}
                                    </button>
                                </div>
                                <div v-else class="flex flex-col gap-2">
                                    <router-link
                                        :to="{ name: 'auth.login' }"
                                        class="w-full py-2.5 text-sm font-semibold text-center capitalize rounded-lg bg-primary text-white hover:bg-primary-dark transition-all duration-300"
                                    >
                                        {{ $t("button.login_to_your_account") }}
                                    </router-link>
                                </div>
                            </div>
                        </div>
                    </transition>
                </div>
                <!-- My Account End -->

                <!-- Vendor Site Button Start -->
                <a
                    v-if="setting.vendor_site_url"
                    :href="setting.vendor_site_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden lg:inline-flex flex-shrink-0 px-4 py-2.5 text-sm font-semibold capitalize rounded-lg bg-yellow-400 text-gray-800 hover:bg-yellow-500 transition-all duration-300"
                >
                    {{ $t("label.vendor_site") || "Vendor Site" }}
                </a>
                <!-- Vendor Site Button End -->

                <!-- Cart Button Start -->
                <button
                    @click.prevent="showTarget('cart-canvas', 'canvas-active')"
                    type="button"
                    class="hidden lg:block flex-shrink-0 relative"
                >
                    <i class="lab-line-bag text-xl w-10 h-10 !leading-10 text-center rounded-full bg-secondary text-white"></i>
                    <span
                        v-if="carts.length > 0"
                        class="absolute top-4 ltr:right-1 rtl:left-1 text-[10px] font-medium h-4 px-1 leading-[14px] text-center rounded-full border border-heading text-white bg-primary"
                    >
                        {{ carts.length }}
                    </span>
                </button>
                <!-- Cart Button End -->
            </div>
        </div>
    </header>

    <!-- Mobile Search Start -->
    <form
        @submit.prevent="search"
        id="search"
        class="w-full lg:w-auto fixed inset-0 z-50 py-5 px-4 bg-white transition-all duration-500 origin-top scale-y-0"
    >
        <div class="flex items-center justify-between mb-4">
            <router-link
                :to="{ name: 'frontend.home' }"
                class="router-link-active router-link-exact-active flex-shrink-0"
            >
                <img
                    class="w-28 sm:w-32"
                    :src="setting.theme_logo"
                    alt="logo"
                />
            </router-link>
            <button type="button">
                <i
                    @click.prevent="hideTarget('search', 'search-active')"
                    class="lab-line-circle-cross text-xl text-danger"
                ></i>
            </button>
        </div>
        <div
            class="w-full h-10 rounded-3xl flex items-center gap-2 px-4 mb-4 border border-gray-100 bg-gray-100 transition-all duration-300 focus-within:border-primary focus-within:bg-white"
        >
            <button class="lab-line-search text-lg flex-shrink-0"></button>
            <input
                id="searchSomething"
                v-model="searchProduct"
                @keyup="searchElement"
                class="w-full h-full"
                type="search"
                :placeholder="$t('label.search') + '...'"
            />
        </div>
        <ul class="search-product-list" v-if="searchProductLists.length > 0">
            <li
                v-for="product in searchProductLists"
                :key="product.id"
                class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-none cursor-pointer hover:bg-gray-50 px-2 rounded"
                @click="goSearchProduct(product.slug)"
            >
                <img :src="product.thumb" alt="product" class="w-12 h-12 rounded object-cover" />
                <div>
                    <h4 class="text-sm font-medium capitalize">{{ product.name }}</h4>
                    <span class="text-xs text-primary font-semibold">{{ product.currency_price }}</span>
                </div>
            </li>
        </ul>
    </form>
    <!-- Mobile Search End -->

    <!-- Spacer for sticky header -->
    <div v-if="isSticky" class="h-[64px] lg:h-[64px]"></div>
</template>

<script>
import targetService from "../../../services/targetService";
import activityEnum from "../../../enums/modules/activityEnum";
import roleEnum from "../../../enums/modules/roleEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import MenuChildrenComponent from "../../frontend/components/MenuChildrenComponent.vue";

export default {
    name: "FrontendNavBarComponent",
    components: {
        MenuChildrenComponent,
    },
    data() {
        return {
            isSticky: false,
            showDropdown: false,
            showAccount: false,
            showLanguage: false,
            activeTab: "",
            mydata: null,
            loading: {
                isActive: false,
            },
            searchProductLists: [],
            currentRoute: "",
            defaultLanguage: null,
            enums: {
                activityEnum: activityEnum,
                roleEnum: roleEnum,
            },
            languageProps: {
                paginate: 0,
                order_column: "id",
                order_type: "asc",
                status: statusEnum.ACTIVE,
            },
            categoryTabStatus: false,
            searchProduct: "",
            orderNotificationStatus: false,
            orderNotificationMessage: "",
            orderNotification: {
                permission: false,
                url: "",
            },
        };
    },
    computed: {
        logged: function () {
            return this.$store.getters.authStatus;
        },
        authDefaultPermission: function () {
            return this.$store.getters.authDefaultPermission;
        },
        profile: function () {
            return this.$store.getters.authInfo;
        },
        setting: function () {
            return this.$store.getters["frontendSetting/lists"];
        },
        categories: function () {
            return this.$store.getters["frontendProductCategory/trees"];
        },
        languages: function () {
            return this.$store.getters["frontendLanguage/lists"];
        },
        carts: function () {
            return this.$store.getters["frontendCart/lists"];
        },
        currentLanguageCode: function () {
            return this.$i18n.locale || 'en';
        },
    },
    mounted() {
        this.currentRoute = this.$route.path;
        this.handleScroll();
        window.addEventListener("scroll", this.handleScroll);
        
        // Set initial active tab if categories exist
        if (this.categories.length > 0) {
            this.activeTab = "category_" + this.categories[0].slug;
        }
        
        // Load languages if not already loaded
        if (this.languages.length === 0) {
            this.$store.dispatch("frontendLanguage/lists", this.languageProps);
        }
        
        // Set default language from store
        const globalState = this.$store.getters["globalState/lists"];
        if (globalState && globalState.language_id) {
            this.defaultLanguage = globalState.language_id;
        }
    },
    beforeUnmount() {
        window.removeEventListener("scroll", this.handleScroll);
    },
    methods: {
        handleScroll() {
            this.isSticky = window.scrollY > 100;
        },
        handleCategoryClick(slug) {
            this.activeTab = "category_" + slug;
        },
        checkIsPathAndRoutePathSame(path) {
            if (this.currentRoute === path) {
                return true;
            }
        },
        changeLanguage: function (id, code, mode) {
            this.showLanguage = false;
            this.defaultLanguage = id;
            this.$store
                .dispatch("globalState/set", {
                    language_id: id,
                    language_code: code,
                    display_mode: mode,
                })
                .then((res) => {
                    this.$store
                        .dispatch("frontendLanguage/show", id)
                        .then((res) => {
                            this.$i18n.locale = res.data.data.code;
                            // Reload the page to apply language changes
                            window.location.reload();
                        })
                        .catch((err) => {
                            console.error('Language change error:', err);
                        });
                })
                .catch((err) => {
                    console.error('Global state error:', err);
                });
        },
        logout: function () {
            this.$store
                .dispatch("logout")
                .then((res) => {
                    this.$router.push({ name: "frontend.home" });
                })
                .catch();
        },
        search: function () {
            if (
                typeof this.searchProduct !== "undefined" &&
                this.searchProduct !== ""
            ) {
                this.$router.push({
                    name: "frontend.product",
                    query: { name: this.searchProduct },
                });
                this.searchProduct = "";
                targetService.hideTarget("search", "search-active");
            }
        },
        searchElement: function () {
            if (
                typeof this.searchProduct !== "undefined" &&
                this.searchProduct !== ""
            ) {
                this.$store
                    .dispatch("frontendProduct/simpleSearch", {
                        name: this.searchProduct,
                        status: statusEnum.ACTIVE,
                    })
                    .then((res) => {
                        this.searchProductLists = res.data.data;
                    })
                    .catch();
            } else {
                this.searchProductLists = [];
            }
        },
        showTarget: function (id, cClass) {
            targetService.showTarget(id, cClass);
        },
        hideTarget: function (id, cClass) {
            targetService.hideTarget(id, cClass);
        },
        goSearchProduct: function (slug) {
            targetService.hideTarget("search", "search-active");
            this.$router.push({
                name: "frontend.product.details",
                params: { slug: slug },
            });
        },
    },
    watch: {
        $route(to, from) {
            this.currentRoute = to.path;
        },
        categories: {
            handler(newCategories) {
                if (newCategories.length > 0 && !this.activeTab) {
                    this.activeTab = "category_" + newCategories[0].slug;
                }
            },
            immediate: true,
        },
    },
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.header-nav {
    @apply flex items-center;
}

.header-nav-list {
    @apply flex items-center gap-1;
}

.header-nav-item {
    @apply relative;
}

.header-nav-menu {
    @apply block px-4 py-5 text-sm font-semibold capitalize text-heading transition-all duration-300;
}

.header-nav-menu:hover,
.header-nav-menu.router-link-active,
.header-nav-menu.router-link-exact-active {
    @apply text-primary;
}

.header-nav-menu.down-arrow::after {
    content: "";
    display: inline-block;
    width: 0;
    height: 0;
    margin-left: 6px;
    vertical-align: middle;
    border-top: 5px solid currentColor;
    border-right: 5px solid transparent;
    border-left: 5px solid transparent;
}

.thin-scrolling {
    overflow-y: auto;
}

.thin-scrolling::-webkit-scrollbar {
    width: 4px;
}

.thin-scrolling::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.thin-scrolling::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}

.thin-scrolling::-webkit-scrollbar-thumb:hover {
    background: #aaa;
}

.search-product-list {
    max-height: 400px;
    overflow-y: auto;
}
</style>
