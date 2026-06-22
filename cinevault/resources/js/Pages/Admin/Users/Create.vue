<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    roles: Array,
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role_id: '',
});

const submit = () => {
    form.post(route('users.store'));
};
</script>

<template>
    <Head title="Create User" />

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="mx-auto w-full max-w-3xl rounded-3xl bg-slate-900/80 p-8 shadow-2xl border border-slate-700/60">
            <h1 class="text-3xl font-semibold text-stone-100">Create New User</h1>
            <p class="mt-2 text-sm text-slate-400">Add users and assign admin, staff, or user roles.</p>

            <form @submit.prevent="submit" class="mt-8 space-y-6">
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Name</label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-stone-100 outline-none focus:border-amber-500"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Email</label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-stone-100 outline-none focus:border-amber-500"
                        />
                    </div>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Password</label>
                        <input
                            v-model="form.password"
                            type="password"
                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-stone-100 outline-none focus:border-amber-500"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Confirm Password</label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-stone-100 outline-none focus:border-amber-500"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300">Role</label>
                    <select
                        v-model="form.role_id"
                        class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-stone-100 outline-none focus:border-amber-500"
                    >
                        <option value="" disabled>Select role</option>
                        <option v-for="role in props.roles" :key="role.id" :value="role.id">{{ role.label || role.name }}</option>
                    </select>
                </div>

                <div class="flex items-center justify-between gap-3 pt-4">
                    <button
                        type="submit"
                        class="inline-flex justify-center rounded-2xl bg-amber-600 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-500"
                    >
                        Save User
                    </button>
                    <Link href="/users" class="text-sm text-slate-400 hover:text-amber-300">Cancel</Link>
                </div>
            </form>
        </div>
    </div>
</template>
