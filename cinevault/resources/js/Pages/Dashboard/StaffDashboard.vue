<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head } from '@inertiajs/vue3';

const stats = [
    { label: 'Movies Added', value: '12', color: 'from-cyan-600 to-cyan-700' },
    { label: 'Today\'s Bookings', value: '24', color: 'from-amber-600 to-orange-600' },
    { label: 'Pending Approvals', value: '5', color: 'from-purple-600 to-pink-600' },
];

const tasks = [
    { title: 'Movie Added: Dune Part Two', status: 'pending', time: '30 mins ago' },
    { title: 'Booking Confirmed: John Doe', status: 'completed', time: '1 hour ago' },
    { title: 'Movie Update Requested', status: 'pending', time: '2 hours ago' },
];
</script>

<template>
    <Head title="Staff Dashboard" />
    <DashboardLayout>
        <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-stone-100">Staff Dashboard</h1>
                <p class="mt-2 text-stone-400">Manage assigned movies and track bookings</p>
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

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Actions -->
                <div class="lg:col-span-1">
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <h2 class="text-lg font-semibold text-stone-100 mb-4">My Tasks</h2>
                        <div class="space-y-3">
                            <button
                                class="w-full rounded-lg bg-gradient-to-r from-amber-700 via-yellow-600 to-amber-800 px-4 py-3 font-semibold text-stone-950 hover:shadow-[0_0_20px_rgba(180,140,90,0.4)] transition-all duration-200"
                            >
                                Add New Movie
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                View My Movies
                            </button>
                            <button
                                class="w-full rounded-lg bg-stone-700/50 border border-stone-600/60 px-4 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 transition-all duration-200"
                            >
                                Daily Report
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Task List -->
                <div class="lg:col-span-2">
                    <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-purple-500/10 text-purple-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9h12M6 13h8M6 17h8" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-semibold text-stone-100">Assigned Tasks</h2>
                        </div>
                        <div class="space-y-3">
                            <template v-for="task in tasks" :key="task.title">
                                <div class="flex items-center justify-between border-b border-stone-700/50 pb-3 last:border-0">
                                    <div class="flex-1">
                                        <p class="font-medium text-stone-100">{{ task.title }}</p>
                                        <p class="text-xs text-stone-500 mt-1">{{ task.time }}</p>
                                    </div>
                                    <span
                                        :class="[
                                            'px-3 py-1 text-xs font-semibold rounded-full',
                                            task.status === 'completed'
                                                ? 'bg-emerald-500/20 text-emerald-400'
                                                : 'bg-amber-500/20 text-amber-400',
                                        ]"
                                    >
                                        {{ task.status }}
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
