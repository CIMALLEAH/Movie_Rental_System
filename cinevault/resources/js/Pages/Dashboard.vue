<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminDashboard from './Dashboard/AdminDashboard.vue';
import StaffDashboard from './Dashboard/StaffDashboard.vue';
import UserDashboard from './Dashboard/UserDashboard.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const userRole = computed(() => {
    // Check role relationship first, fallback to role_id if needed
    if (user.value?.role?.name) {
        return user.value.role.name;
    }
    // Fallback: map role_id to role name
    const roleMap = { 1: 'admin', 2: 'staff', 3: 'user' };
    return roleMap[user.value?.role_id] || 'user';
});

const dashboardComponent = computed(() => {
    switch (userRole.value) {
        case 'admin':
            return AdminDashboard;
        case 'staff':
            return StaffDashboard;
        default:
            return UserDashboard;
    }
});
</script>

<template>
    <Head title="Dashboard" />
    <component :is="dashboardComponent" />
</template>
