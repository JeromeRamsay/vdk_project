<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <Link :href="route('admin.dashboard')" class="inline-flex items-center text-primary-600 hover:text-primary-700 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Dashboard
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">Edit Vehicle</h1>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-lg shadow p-8 space-y-6">
                <!-- Current Image -->
                <div v-if="vehicle.image" class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                    <img
                        :src="`/storage/${vehicle.image}`"
                        :alt="`${vehicle.make} ${vehicle.model}`"
                        class="h-48 w-auto object-cover rounded-lg"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Make -->
                    <div>
                        <label for="make" class="block text-sm font-medium text-gray-700 mb-1">
                            Make <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="make"
                            v-model="form.make"
                            type="text"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.make" class="text-red-600 text-sm mt-1">
                            {{ form.errors.make }}
                        </div>
                    </div>

                    <!-- Model -->
                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700 mb-1">
                            Model <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="model"
                            v-model="form.model"
                            type="text"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.model" class="text-red-600 text-sm mt-1">
                            {{ form.errors.model }}
                        </div>
                    </div>

                    <!-- Year -->
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">
                            Year <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="year"
                            v-model="form.year"
                            type="number"
                            required
                            min="1900"
                            :max="new Date().getFullYear() + 1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.year" class="text-red-600 text-sm mt-1">
                            {{ form.errors.year }}
                        </div>
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                            Price ($) <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="price"
                            v-model="form.price"
                            type="number"
                            required
                            min="0"
                            step="0.01"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.price" class="text-red-600 text-sm mt-1">
                            {{ form.errors.price }}
                        </div>
                    </div>

                    <!-- Mileage -->
                    <div>
                        <label for="mileage" class="block text-sm font-medium text-gray-700 mb-1">
                            Mileage <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="mileage"
                            v-model="form.mileage"
                            type="number"
                            required
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.mileage" class="text-red-600 text-sm mt-1">
                            {{ form.errors.mileage }}
                        </div>
                    </div>

                    <!-- Color -->
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">
                            Color <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="color"
                            v-model="form.color"
                            type="text"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.color" class="text-red-600 text-sm mt-1">
                            {{ form.errors.color }}
                        </div>
                    </div>

                    <!-- Transmission -->
                    <div>
                        <label for="transmission" class="block text-sm font-medium text-gray-700 mb-1">
                            Transmission <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="transmission"
                            v-model="form.transmission"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        >
                            <option value="">Select...</option>
                            <option value="automatic">Automatic</option>
                            <option value="manual">Manual</option>
                        </select>
                        <div v-if="form.errors.transmission" class="text-red-600 text-sm mt-1">
                            {{ form.errors.transmission }}
                        </div>
                    </div>

                    <!-- Fuel Type -->
                    <div>
                        <label for="fuel_type" class="block text-sm font-medium text-gray-700 mb-1">
                            Fuel Type <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="fuel_type"
                            v-model="form.fuel_type"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        >
                            <option value="">Select...</option>
                            <option value="petrol">Petrol</option>
                            <option value="diesel">Diesel</option>
                            <option value="electric">Electric</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                        <div v-if="form.errors.fuel_type" class="text-red-600 text-sm mt-1">
                            {{ form.errors.fuel_type }}
                        </div>
                    </div>

                    <!-- VIN -->
                    <div>
                        <label for="vin" class="block text-sm font-medium text-gray-700 mb-1">
                            VIN <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="vin"
                            v-model="form.vin"
                            type="text"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        />
                        <div v-if="form.errors.vin" class="text-red-600 text-sm mt-1">
                            {{ form.errors.vin }}
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                        >
                            <option value="available">Available</option>
                            <option value="sold">Sold</option>
                            <option value="reserved">Reserved</option>
                        </select>
                        <div v-if="form.errors.status" class="text-red-600 text-sm mt-1">
                            {{ form.errors.status }}
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        required
                        rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                    ></textarea>
                    <div v-if="form.errors.description" class="text-red-600 text-sm mt-1">
                        {{ form.errors.description }}
                    </div>
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                        Update Vehicle Image
                    </label>
                    <input
                        id="image"
                        type="file"
                        accept="image/*"
                        @change="handleFileChange"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                    />
                    <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image. Max file size: 2MB</p>
                    <div v-if="form.errors.image" class="text-red-600 text-sm mt-1">
                        {{ form.errors.image }}
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-4">
                    <Link
                        :href="route('admin.dashboard')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-6 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 disabled:opacity-50 font-medium"
                    >
                        <span v-if="form.processing">Updating...</span>
                        <span v-else>Update Vehicle</span>
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    vehicle: Object,
});

const form = useForm({
    make: props.vehicle.make,
    model: props.vehicle.model,
    year: props.vehicle.year,
    price: props.vehicle.price,
    mileage: props.vehicle.mileage,
    color: props.vehicle.color,
    transmission: props.vehicle.transmission,
    fuel_type: props.vehicle.fuel_type,
    description: props.vehicle.description,
    image: null,
    vin: props.vehicle.vin,
    status: props.vehicle.status,
    _method: 'PUT',
});

const handleFileChange = (event) => {
    form.image = event.target.files[0];
};

const submit = () => {
    form.post(route('admin.vehicles.update', props.vehicle.id));
};
</script>
