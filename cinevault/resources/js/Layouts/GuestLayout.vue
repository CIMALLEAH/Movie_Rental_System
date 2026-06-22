<script setup>
import { useTheme } from '@/Composables/useTheme';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';

const { isDark, toggleTheme } = useTheme();
</script>

<template>
    <div
        :class="[
            'relative flex min-h-screen flex-col items-center pt-6 sm:justify-center sm:pt-0 transition-colors duration-300',
            isDark ? 'bg-slate-950 text-slate-100' : 'bg-slate-100 text-slate-900',
        ]"
    >
        <button
            type="button"
            @click="toggleTheme"
            class="absolute top-4 right-4 inline-flex h-11 w-11 items-center justify-center rounded-full border shadow-sm transition duration-150"
            :class="isDark ? 'border-slate-700 bg-slate-900 text-amber-300 hover:bg-slate-800' : 'border-slate-200 bg-white text-slate-900 hover:bg-slate-50'"
            aria-label="Toggle theme"
        >
            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.485-11.485l-.707.707M4.222 19.778l-.707.707M21 12h-1M4 12H3m16.485 4.485l-.707-.707M4.222 4.222l-.707-.707M12 5a7 7 0 000 14" />
            </svg>
        </button>

        <div>
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current" />
            </Link>
        </div>

        <div
            :class="[
                'mt-6 w-full overflow-hidden px-6 py-4 shadow-md sm:max-w-md sm:rounded-3xl transition duration-300',
                isDark ? 'bg-slate-900 border border-slate-700' : 'bg-white border border-slate-200',
            ]"
        >
            <slot />
        </div>
    </div>
</template>
