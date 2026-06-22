<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};
</script>

<template>
    <Head title="Log in" />

    <GuestLayout>
        <div class="relative w-full max-w-md">
            <!-- Animated background glow -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-amber-900/20 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-amber-800/20 rounded-full blur-3xl opacity-50"></div>
            </div>

            <!-- Login Card -->
            <div class="relative w-full max-w-md">
                <div class="bg-stone-900/80 backdrop-blur-md border border-stone-700/50 rounded-2xl shadow-2xl p-8 focus-within:shadow-[0_0_30px_rgba(180,140,90,0.3)] transition-shadow duration-300">
                
                <!-- Logo & Branding -->
                <div class="flex flex-col items-center mb-8">
                    <img
                        src="/build/assets/favicon.ico"
                        alt="Logo"
                        class="h-32 w-32 object-contain drop-shadow-lg"
                    />
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-4 p-3 rounded-lg bg-emerald-950/50 border border-emerald-800/30 text-emerald-300 text-sm text-center">
                    {{ status }}
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-stone-300 mb-2">
                            Email Address
                        </label>
                        <div class="relative">
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full px-4 py-3 bg-stone-950 border border-stone-700/60 rounded-lg text-stone-100 placeholder-stone-600 focus:outline-none focus:border-amber-600/60 focus:shadow-[0_0_15px_rgba(180,140,90,0.2)] transition-all duration-200"
                                placeholder="admin@cinevault.com"
                            />
                            <svg class="absolute right-3 top-3.5 w-5 h-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-400">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-stone-300 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                class="w-full px-4 py-3 bg-stone-950 border border-stone-700/60 rounded-lg text-stone-100 placeholder-stone-600 focus:outline-none focus:border-amber-600/60 focus:shadow-[0_0_15px_rgba(180,140,90,0.2)] transition-all duration-200 pr-12"
                                placeholder="••••••••"
                            />
                            <button
                                type="button"
                                @click="togglePassword"
                                class="absolute right-3 top-3.5 text-stone-500 hover:text-amber-500 transition-colors duration-200"
                            >
                                <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-1 text-sm text-red-400">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input
                            id="remember"
                            type="checkbox"
                            v-model="form.remember"
                            class="w-4 h-4 bg-stone-950 border-stone-700 rounded focus:ring-amber-600/50 cursor-pointer"
                        />
                        <label for="remember" class="ms-2 text-sm text-stone-400 cursor-pointer hover:text-stone-300 transition-colors">
                            Remember this device
                        </label>
                    </div>

                    <!-- Sign In Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 mt-6 font-semibold uppercase tracking-wider text-stone-900 bg-gradient-to-r from-amber-700 via-yellow-600 to-amber-800 rounded-lg hover:shadow-[0_0_20px_rgba(180,140,90,0.4)] hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                    >
                        <span v-if="!form.processing">Sign In</span>
                        <span v-else class="opacity-75">Signing in...</span>
                    </button>

                    <!-- Forgot Password Link -->
                    <div v-if="canResetPassword" class="text-center">
                        <Link
                            :href="route('password.request')"
                            class="text-sm text-stone-500 hover:text-amber-600 transition-colors duration-200"
                        >
                            Forgot your password?
                        </Link>
                    </div>
                </form>

                <!-- Footer Link -->
                <div class="mt-8 pt-6 border-t border-stone-700/30 text-center">
                    <p class="text-sm text-stone-500">
                        Are you a customer?
                        <Link
                            href="/"
                            class="text-amber-600 hover:text-amber-500 underline font-medium transition-colors duration-200"
                        >
                            Visit our rental site
                        </Link>
                    </p>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
