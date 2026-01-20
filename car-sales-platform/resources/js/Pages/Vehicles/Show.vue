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
                        <p class="text-yellow-700 text-sm">Showing sample data. Database connection will be restored automatically.</p>
                    </div>
                </div>
            </div>

            <Link :href="route('home')" class="inline-flex items-center text-primary-600 hover:text-primary-700 mb-6">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Gallery
            </Link>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Image Section -->
                    <div class="relative h-96 lg:h-full bg-linear-to-br from-gray-100 to-gray-200">
                        <img
                            v-if="vehicle.image"
                            :src="vehicle.image.startsWith('http') ? vehicle.image : `/storage/${vehicle.image}`"
                            :alt="`${vehicle.year} ${vehicle.make} ${vehicle.model}`"
                            class="w-full h-full object-contain p-8"
                        />
                        <div v-else class="flex items-center justify-center h-full text-gray-400">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span
                            class="absolute top-4 right-4 px-3 py-1 rounded-full text-sm font-semibold"
                            :class="statusClass(vehicle.status)"
                        >
                            {{ vehicle.status }}
                        </span>
                    </div>

                    <!-- Details Section -->
                    <div class="p-8">
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">
                            {{ vehicle.year }} {{ vehicle.make }} {{ vehicle.model }}
                        </h1>

                        <div class="text-3xl font-bold text-primary-600 mb-6">
                            ${{ formatPrice(vehicle.price) }}
                        </div>

                        <!-- Specifications Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Year</div>
                                <div class="font-semibold text-gray-900">{{ vehicle.year }}</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Mileage</div>
                                <div class="font-semibold text-gray-900">{{ formatMileage(vehicle.mileage) }} miles</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Transmission</div>
                                <div class="font-semibold text-gray-900 capitalize">{{ vehicle.transmission }}</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Fuel Type</div>
                                <div class="font-semibold text-gray-900 capitalize">{{ vehicle.fuel_type }}</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Color</div>
                                <div class="font-semibold text-gray-900 capitalize">{{ vehicle.color }}</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">VIN</div>
                                <div class="font-semibold text-gray-900 text-sm">{{ vehicle.vin }}</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-3">Description</h2>
                            <p class="text-gray-700 leading-relaxed">{{ vehicle.description }}</p>
                        </div>

                        <!-- Contact Button -->
                        <button
                            class="w-full bg-primary-600 text-white py-3 px-6 rounded-lg hover:bg-primary-700 transition-colors font-semibold text-lg"
                            :disabled="vehicle.status !== 'available'"
                            :class="{ 'opacity-50 cursor-not-allowed': vehicle.status !== 'available' }"
                        >
                            {{ vehicle.status === 'available' ? 'Contact Us' : 'Not Available' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    vehicle: Object,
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

const statusClass = (status) => {
    const classes = {
        'available': 'bg-green-500 text-white',
        'sold': 'bg-red-500 text-white',
        'reserved': 'bg-yellow-500 text-white',
    };
    return classes[status] || 'bg-gray-500 text-white';
};
</script>
