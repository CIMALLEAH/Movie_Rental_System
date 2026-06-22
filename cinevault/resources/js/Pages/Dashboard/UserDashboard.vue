<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head } from '@inertiajs/vue3';

const stats = [
    { label: 'Active Rentals', value: '2', color: 'from-cyan-600 to-cyan-700' },
    { label: 'Total Spent', value: '$45.99', color: 'from-emerald-600 to-green-600' },
    { label: 'Favorites', value: '8', color: 'from-purple-600 to-pink-600' },
];

const activeRentals = [
    { title: 'Inception', daysLeft: 3 },
    { title: 'The Dark Knight', daysLeft: 1 },
];

const rentalHistory = [
    { title: 'Avatar: The Way of Water', date: '2 days ago', cost: '$5.99', status: 'Completed' },
    { title: 'Oppenheimer', date: '1 week ago', cost: '$6.99', status: 'Completed' },
    { title: 'Barbie', date: '2 weeks ago', cost: '$4.99', status: 'Completed' },
];
</script>

<template>
    <Head title="User Dashboard" />
    <DashboardLayout>
        <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-stone-100">My Dashboard</h1>
                <p class="mt-2 text-stone-400">Manage your rentals and account</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <template v-for="stat in stats" :key="stat.label">
                    <div
                        class="relative overflow-hidden rounded-xl bg-gradient-to-br p-6 text-white shadow-lg hover:shadow-xl transition-shadow duration-300"
                        :class="stat.color"
                    >
                        <div class="absolute inset-0 opacity-10"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm font-medium opacity-80">{{ stat.label }}</p>
                                <span class="text-3xl">{{ stat.icon }}</span>
                            </div>
                            <p class="text-3xl font-bold">{{ stat.value }}</p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Actions -->
                <div class="lg:col-span-1">
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <h2 class="text-lg font-semibold text-stone-100 mb-4">Quick Actions</h2>
                        <div class="space-y-3">
                            <button
                                class="w-full rounded-lg bg-gradient-to-r from-amber-700 via-yellow-600 to-amber-800 px-4 py-3 font-semibold text-stone-950 hover:shadow-[0_0_20px_rgba(180,140,90,0.4)] transition-all duration-200"
                            >
                                Browse Movies
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                My Favorites
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                Payment Methods
                            </button>
                        </div>
                    </div>

                    <!-- Account Info -->
                    <div class="mt-6 bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
                                    <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Account</h2>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs text-stone-400 uppercase">Membership Status</p>
                                <p class="text-sm font-semibold text-amber-400 mt-1">Standard Member</p>
                            </div>
                            <div>
                                <p class="text-xs text-stone-400 uppercase">Join Date</p>
                                <p class="text-sm font-semibold text-stone-200 mt-1">Jan 15, 2024</p>
                            </div>
                            <button
                                class="mt-4 w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-3 py-2 text-sm font-medium text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                Account Settings
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Active Rentals & History -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Active Rentals -->
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M23 7l-7.5 4.85V3.5a1.5 1.5 0 00-3 0v8.35L2 7v10l7.5-4.85V20.5a1.5 1.5 0 003 0v-8.35L23 17V7z" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Currently Renting</h2>
                        </div>
                        <div class="space-y-3">
                            <template v-for="rental in activeRentals" :key="rental.title">
                                <div class="flex items-center justify-between border-b border-stone-700/50 pb-3 last:border-0">
                                    <div>
                                        <p class="font-medium text-stone-100">{{ rental.title }}</p>
                                        <p class="text-xs text-stone-500">
                                            <span class="text-amber-400">{{ rental.daysLeft }} days left</span>
                                        </p>
                                    </div>
                                    <button class="text-xs font-semibold text-stone-300 hover:text-amber-400 transition">
                                        Watch
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Rental History -->
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 4h18v4H3zm0 6h18v10H3z" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Rental History</h2>
                        </div>
                        <div class="space-y-3 max-h-64 overflow-y-auto">
                            <template v-for="rental in rentalHistory" :key="rental.title">
                                <div class="flex items-center justify-between border-b border-stone-700/50 pb-3 last:border-0">
                                    <div>
                                        <p class="font-medium text-stone-100">{{ rental.title }}</p>
                                        <p class="text-xs text-stone-500">{{ rental.date }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-emerald-400">{{ rental.cost }}</p>
                                        <p class="text-xs text-stone-500">{{ rental.status }}</p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
