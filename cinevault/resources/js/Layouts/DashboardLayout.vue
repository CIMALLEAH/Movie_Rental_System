<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useTheme } from '@/Composables/useTheme';

const sidebarOpen = ref(true);
const page = usePage();
const user = computed(() => page.props.auth.user);

const roleMap = {
    1: 'admin',
    2: 'staff',
    3: 'user',
};

const userRole = computed(() => {
    return user.value?.role?.name || roleMap[user.value?.role_id] || 'user';
});

const { isDark, toggleTheme } = useTheme();

const menuItems = computed(() => {
    const baseItems = [
        { label: 'Dashboard', icon: 'dashboard', route: 'dashboard', roles: ['admin', 'staff', 'user'] },
    ];

    const adminItems = [
        { label: 'Movies', icon: 'film', route: 'movies.index', roles: ['admin', 'staff'] },
        { label: 'Bookings', icon: 'booking', route: 'bookings.index', roles: ['admin', 'staff'] },
        { label: 'Reports', icon: 'report', route: 'reports.index', roles: ['admin'] },
        { label: 'Audit Logs', icon: 'audit', route: 'audit-logs.index', roles: ['admin'] },
        { label: 'Users', icon: 'users', route: 'users.index', roles: ['admin'] },
    ];

    const userItems = [
        { label: 'My Rentals', icon: 'rentals', route: 'rentals.index', roles: ['user'] },
        { label: 'Payment History', icon: 'payment', route: 'payments.index', roles: ['user'] },
    ];

    return [...baseItems, ...adminItems, ...userItems].filter(item => item.roles.includes(userRole.value));
});

const icons = {
    dashboard: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 13h8V3H3v10z"></path>
            <path d="M13 21h8V11h-8v10z"></path>
            <path d="M13 3v8h8"></path>
            <path d="M3 13v8h8"></path>
        </svg>
    `,
    film: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2" ry="2" />
            <path d="M7 4v16" />
            <path d="M17 4v16" />
        </svg>
    `,
    booking: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 5h16" />
            <path d="M4 9h16" />
            <path d="M8 13h8" />
            <path d="M6 17h12" />
            <path d="M7 4v4" />
            <path d="M17 4v4" />
        </svg>
    `,
    report: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 20h16" />
            <path d="M8 20V10" />
            <path d="M16 20V4" />
            <path d="M12 20V14" />
        </svg>
    `,
    audit: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 5h16" />
            <path d="M4 12h16" />
            <path d="M4 19h10" />
        </svg>
    `,
    users: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 00-3-3.87" />
            <path d="M16 3.13a4 4 0 010 7.75" />
        </svg>
    `,
    rentals: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 12h16" />
            <path d="M4 6h16" />
            <path d="M4 18h16" />
        </svg>
    `,
    payment: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
            <path d="M2 11h20" />
            <path d="M6 7v14" />
        </svg>
    `,
    profile: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 00-3-3.87" />
            <path d="M4 21v-2a4 4 0 013-3.87" />
            <circle cx="12" cy="7" r="4" />
        </svg>
    `,
    logout: `
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
            <path d="M16 17l5-5-5-5" />
            <path d="M21 12H9" />
        </svg>
    `,
};

const isActive = (route) => {
    return page.url.includes(route.split('.')[0]);
};
</script>

<template>
    <div :class="['flex h-screen transition-colors duration-300', isDark ? 'bg-slate-950 text-stone-100' : 'bg-slate-100 text-slate-900']">
        <div
            :class="[
                'fixed inset-y-0 left-0 z-50 w-72 border-r transition-transform duration-300 lg:relative lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                isDark ? 'bg-slate-950 border-slate-700 text-stone-100' : 'bg-white border-slate-200 text-slate-900',
            ]"
        >
            <div class="flex h-full flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b px-5 py-5"
                        :class="isDark ? 'border-slate-700' : 'border-slate-200'"
                    >
                        <div class="flex items-center gap-3">
                            <img src="/build/assets/favicon.ico" alt="Logo" class="h-10 w-10" />
                            <div>
                                <p class="text-sm font-semibold">CINEMATIC HUB</p>
                                <p class="text-xs text-slate-400">Control Center</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="toggleTheme"
                            class="rounded-full border px-3 py-2 text-xs font-semibold transition duration-150"
                            :class="isDark ? 'border-slate-600 bg-slate-900 text-stone-100 hover:bg-slate-800' : 'border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100'"
                        >
                            {{ isDark ? 'Light' : 'Dark' }}
                        </button>
                    </div>

                    <div class="border-b px-5 py-6"
                        :class="isDark ? 'border-slate-700' : 'border-slate-200'"
                    >
                        <p class="text-sm font-semibold">{{ user.name }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.2em] text-amber-400">
                            {{ userRole }}
                        </p>
                    </div>

                    <nav class="space-y-1 px-2 py-4">
                        <template v-for="item in menuItems" :key="item.route">
                            <Link
                                :href="route(item.route)"
                                :class="[
                                    'flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200',
                                    isActive(item.route)
                                        ? isDark
                                            ? 'bg-amber-900/30 border-l-2 border-amber-500 text-amber-300'
                                            : 'bg-amber-100 border-l-2 border-amber-500 text-amber-700'
                                        : isDark
                                            ? 'text-slate-300 hover:bg-slate-800/70 hover:text-amber-300'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-amber-700',
                                ]"
                            >
                                <span class="flex h-7 w-7 items-center justify-center rounded-md"
                                    :class="isDark ? 'bg-slate-800 text-amber-300' : 'bg-slate-100 text-amber-700'"
                                    v-html="icons[item.icon]"
                                />
                                <span class="text-sm font-medium">{{ item.label }}</span>
                            </Link>
                        </template>
                    </nav>
                </div>

                <div class="px-5 py-4">
                    <div class="space-y-2 rounded-2xl border px-4 py-4"
                        :class="isDark ? 'border-slate-700 bg-slate-900/70' : 'border-slate-200 bg-slate-50'"
                    >
                        <Link
                            :href="route('profile.edit')"
                            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition"
                            :class="isDark ? 'text-slate-200 hover:bg-slate-800' : 'text-slate-700 hover:bg-slate-100'"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-slate-200 text-slate-900" v-html="icons.profile" />
                            Profile
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="flex w-full items-center justify-center rounded-lg border px-3 py-3 text-sm font-semibold transition"
                            :class="isDark ? 'border-slate-700 bg-slate-900 text-amber-300 hover:bg-slate-800' : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-50'"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-slate-200 text-slate-900" v-html="icons.logout" />
                            Log Out
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <button
            v-if="!sidebarOpen"
            type="button"
            @click="sidebarOpen = true"
            class="fixed top-4 left-4 z-40 rounded-full border px-3 py-2 text-sm font-semibold shadow-lg lg:hidden"
            :class="isDark ? 'border-slate-700 bg-slate-900 text-stone-100' : 'border-slate-300 bg-white text-slate-900'"
        >
            Menu
        </button>

        <div class="flex-1 flex overflow-hidden">
            <div class="flex-1 overflow-auto">
                <slot />
            </div>
        </div>
    </div>
</template>
