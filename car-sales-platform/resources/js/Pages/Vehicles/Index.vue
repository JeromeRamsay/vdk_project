<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Demo Mode Banner -->
            <div v-if="isDemoMode" class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="text-yellow-800 font-medium">Demo Mode - Database Unavailable</p>
                        <p class="text-yellow-700 text-sm">Showing sample vehicles. Database connection will be restored automatically.</p>
                    </div>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    Find Your Perfect Vehicle
                </h1>
                <p class="text-lg text-gray-600">
                    Browse our premium selection of quality vehicles
                </p>
            </div>

            <!-- Vehicle Grid -->
            <div v-if="vehicles.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="vehicle in vehicles"
                    :key="vehicle.id"
                    class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300"
                >
                    <Link :href="route('vehicles.show', vehicle.id)">
                        <div class="relative h-48 bg-linear-to-br from-gray-100 to-gray-200">
                            <img
                                v-if="vehicle.image"
                                :src="vehicle.image.startsWith('http') ? vehicle.image : `/storage/${vehicle.image}`"
                                :alt="`${vehicle.year} ${vehicle.make} ${vehicle.model}`"
                                class="w-full h-full object-contain p-4"
                            />
                            <div v-else class="flex items-center justify-center h-full text-gray-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span class="absolute top-2 right-2 bg-primary-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                ${{ formatPrice(vehicle.price) }}
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                {{ vehicle.year }} {{ vehicle.make }} {{ vehicle.model }}
                            </h3>

                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    {{ formatMileage(vehicle.mileage) }} miles
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    {{ vehicle.transmission }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                    </svg>
                                    {{ vehicle.color }}
                                </div>
                            </div>

                            <button class="mt-4 w-full bg-primary-600 text-white py-2 px-4 rounded-md hover:bg-primary-700 transition-colors font-medium">
                                View Details
                            </button>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">No vehicles available</h3>
                <p class="mt-1 text-sm text-gray-500">Check back soon for new inventory!</p>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    vehicles: Array,
    isDemoMode: {
        type: Boolean,
        default: false
    }
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US').format(price);
};

const formatMileage = (mileage) => {
    return new Intl.NumberFormat('en-US').format(mileage);
};
</script>
