<template>
    <!-- Skeleton Product Card -->
    <div v-if="type === 'product'" class="rounded-2xl overflow-hidden bg-white animate-pulse">
        <div class="aspect-[3/4] bg-gray-200"></div>
        <div class="p-4">
            <div class="h-4 bg-gray-200 rounded w-1/4 mb-2"></div>
            <div class="h-5 bg-gray-200 rounded w-3/4 mb-2"></div>
            <div class="h-5 bg-gray-200 rounded w-1/2 mb-3"></div>
            <div class="flex items-center gap-2 mb-3">
                <div class="h-4 bg-gray-200 rounded w-20"></div>
            </div>
            <div class="h-6 bg-gray-200 rounded w-24"></div>
        </div>
    </div>

    <!-- Skeleton Category Card -->
    <div v-else-if="type === 'category'" class="rounded-2xl overflow-hidden bg-white animate-pulse">
        <div class="h-40 bg-gray-200"></div>
        <div class="p-4 space-y-3">
            <div class="h-5 bg-gray-200 rounded w-3/4"></div>
            <div class="h-4 bg-gray-200 rounded w-1/2"></div>
            <div class="h-4 bg-gray-200 rounded w-2/3"></div>
            <div class="h-10 bg-gray-200 rounded w-full"></div>
        </div>
    </div>

    <!-- Skeleton Banner -->
    <div v-else-if="type === 'banner'" class="rounded-2xl overflow-hidden bg-white animate-pulse">
        <div class="h-[280px] sm:h-[320px] bg-gray-200"></div>
    </div>

    <!-- Skeleton Slider -->
    <div v-else-if="type === 'slider'" class="w-full h-[60vh] sm:h-[70vh] lg:h-[85vh] bg-gray-200 animate-pulse">
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
            <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
            <div class="w-8 h-3 bg-gray-300 rounded"></div>
            <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
        </div>
    </div>

    <!-- Skeleton Brand Card -->
    <div v-else-if="type === 'brand'" class="rounded-2xl overflow-hidden bg-white shadow-sm animate-pulse">
        <div class="h-[120px] bg-gray-200 flex items-center justify-center">
            <div class="w-14 h-14 bg-gray-300 rounded"></div>
        </div>
        <div class="py-3 px-4 text-center">
            <div class="h-4 bg-gray-200 rounded w-20 mx-auto"></div>
        </div>
    </div>

    <!-- Skeleton Benefit Item -->
    <div v-else-if="type === 'benefit'" class="flex items-start gap-4 animate-pulse">
        <div class="w-12 h-12 bg-gray-200 rounded-lg flex-shrink-0"></div>
        <div class="flex-1">
            <div class="h-5 bg-gray-200 rounded w-1/2 mb-2"></div>
            <div class="h-4 bg-gray-200 rounded w-3/4"></div>
        </div>
    </div>

    <!-- Skeleton Table Row -->
    <div v-else-if="type === 'table-row'" class="flex items-center gap-4 py-4 px-6 animate-pulse">
        <div class="w-12 h-12 bg-gray-200 rounded"></div>
        <div class="flex-1 space-y-2">
            <div class="h-4 bg-gray-200 rounded w-3/4"></div>
            <div class="h-3 bg-gray-200 rounded w-1/2"></div>
        </div>
        <div class="h-8 bg-gray-200 rounded w-20"></div>
    </div>

    <!-- Skeleton Order Item -->
    <div v-else-if="type === 'order'" class="rounded-xl border border-gray-100 p-4 animate-pulse">
        <div class="flex items-center justify-between mb-4">
            <div class="h-5 bg-gray-200 rounded w-32"></div>
            <div class="h-6 bg-gray-200 rounded w-24"></div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gray-200 rounded"></div>
            <div class="flex-1">
                <div class="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
            </div>
        </div>
    </div>

    <!-- Skeleton Text Block -->
    <div v-else-if="type === 'text'" class="space-y-3 animate-pulse">
        <div class="h-4 bg-gray-200 rounded w-full"></div>
        <div class="h-4 bg-gray-200 rounded w-5/6"></div>
        <div class="h-4 bg-gray-200 rounded w-4/6"></div>
    </div>

    <!-- Default Skeleton -->
    <div v-else class="rounded-2xl overflow-hidden bg-gray-200 animate-pulse" :style="{ height: height + 'px' }">
    </div>
</template>

<script>
export default {
    name: "SkeletonLoaderComponent",
    props: {
        type: {
            type: String,
            default: 'default',
            validator: (value) => [
                'product', 
                'category', 
                'banner', 
                'slider', 
                'brand',
                'benefit',
                'table-row',
                'order',
                'text',
                'default'
            ].includes(value)
        },
        height: {
            type: Number,
            default: 200
        }
    }
};
</script>

<style scoped>
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
