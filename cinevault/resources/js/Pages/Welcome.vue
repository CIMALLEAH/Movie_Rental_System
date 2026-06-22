<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Welcome" />

    <GuestLayout>
        <div class="relative w-full max-w-2xl">
            <!-- Animated background glow -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-amber-900/20 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-amber-800/20 rounded-full blur-3xl opacity-50"></div>
            </div>

        <!-- Welcome Card -->
        <div class="relative w-full max-w-2xl">
            <div class="bg-stone-800/60 backdrop-blur-md border border-stone-600/40 rounded-2xl shadow-2xl p-12 focus-within:shadow-[0_0_30px_rgba(180,140,90,0.3)] transition-shadow duration-300">
                
                <!-- Logo -->
                <div class="flex flex-col items-center mb-8">
                    <img
                        src="/build/assets/favicon.ico"
                        alt="Logo"
                        class="h-40 w-40 object-contain drop-shadow-lg"
                    />
                </div>

                <!-- Content -->
                <p class="mt-4 max-w-3xl text-center text-lg leading-8 text-stone-200">
                    Welcome! Sign in or register to start browsing movies, renting your favorites, and managing your account.
                </p>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-10">
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-amber-700 via-yellow-600 to-amber-800 px-6 py-3 font-semibold text-stone-900 hover:shadow-[0_0_20px_rgba(180,140,90,0.4)] hover:scale-[1.02] transition-all duration-200"
                    >
                        Sign In
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="inline-flex items-center justify-center rounded-lg bg-stone-700/50 border border-stone-600/60 px-6 py-3 font-semibold text-stone-200 hover:bg-stone-700/70 hover:shadow-[0_0_20px_rgba(180,140,90,0.2)] transition-all duration-200"
                    >
                        Create Account
                    </Link>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
