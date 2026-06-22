<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const stats = [
    { label: 'Total Movies', value: '45', color: 'from-cyan-600 to-cyan-700' },
    { label: 'Active Bookings', value: '128', color: 'from-amber-600 to-orange-600' },
    { label: 'Total Earnings', value: '$12,450', color: 'from-emerald-600 to-green-600' },
    { label: 'Pending Requests', value: '8', color: 'from-purple-600 to-pink-600' },
];

const recentActivity = [
    { type: 'Movie Added', description: 'Avatar: The Way of Water', time: '2 hours ago', status: 'Completed' },
    { type: 'Booking', description: 'John Doe rented Inception', time: '5 hours ago', status: 'Completed' },
    { type: 'Payment', description: '$15.99 received from Jane Smith', time: '8 hours ago', status: 'Completed' },
    { type: 'Movie Deleted', description: 'Old Movie Removed', time: '1 day ago', status: 'Warning' },
];
</script>

<template>
    <Head title="Admin Dashboard" />
    <DashboardLayout>
        <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-stone-100">Admin Dashboard</h1>
                <p class="mt-2 text-stone-400">Manage movies, bookings, and track system activity</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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
                                Add Movie
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                View Requests
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                Generate Report
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                View Audit Logs
                            </button>
                        </div>
                    </div>

                    <!-- Earnings Summary -->
                    <div class="mt-6 bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 8v8M8 12h8" />
                                    <path d="M4 16h16" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Earnings This Month</h2>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-400">Revenue:</span>
                                <span class="text-emerald-400 font-semibold">$12,450</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-400">Bookings:</span>
                                <span class="text-amber-400 font-semibold">128</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-400">Avg Rental:</span>
                                <span class="text-cyan-400 font-semibold">$97.27</span>
                            </div>
                            <button
                                class="mt-4 w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-3 py-2 text-sm font-medium text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                View Detailed Report
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="lg:col-span-2">
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Recent Activity</h2>
                        </div>
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            <template v-for="activity in recentActivity" :key="activity.type">
                                <div class="flex items-start justify-between border-b border-stone-700/50 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <p class="font-medium text-stone-100">{{ activity.type }}</p>
                                        <p class="text-sm text-stone-400">{{ activity.description }}</p>
                                        <p class="text-xs text-stone-500 mt-1">{{ activity.time }}</p>
                                    </div>
                                    <span class="text-xl">{{ activity.status }}</span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- System Health -->
                    <div class="mt-6 bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5v14" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">System Health</h2>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-stone-300">Database</span>
                                <span class="text-green-400 font-semibold">Healthy</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-stone-300">API Response Time</span>
                                <span class="text-green-400 font-semibold">45ms</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-stone-300">Storage Used</span>
                                <span class="text-amber-400 font-semibold">62%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
