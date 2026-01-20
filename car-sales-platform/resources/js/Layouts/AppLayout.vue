<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link :href="route('home')" class="text-2xl font-bold text-primary-600">
                            🚗 CarSales
                        </Link>
                    </div>

                    <div class="flex items-center space-x-4">
                        <Link
                            :href="route('home')"
                            class="text-gray-700 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium"
                        >
                            Browse Vehicles
                        </Link>

                        <div v-if="$page.props.auth.user">
                            <Link
                                :href="route('admin.dashboard')"
                                class="text-gray-700 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium"
                            >
                                Dashboard
                            </Link>
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="bg-red-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-600"
                            >
                                Logout
                            </Link>
                        </div>
                        <Link
                            v-else
                            :href="route('login')"
                            class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-primary-700"
                        >
                            Admin Login
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <div v-if="$page.props.flash.success" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded">
                <p class="text-green-700">{{ $page.props.flash.success }}</p>
            </div>
        </div>

        <div v-if="$page.props.flash.error" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded">
                <p class="text-red-700">{{ $page.props.flash.error }}</p>
            </div>
        </div>

        <!-- Page Content -->
        <main class="py-8">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="text-center">
                    <p>&copy; {{ new Date().getFullYear() }} CarSales Platform. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
