<script setup>
import { router } from '@inertiajs/vue3';

const signOut = () => {
    router.post(route('logout'), {}, {
        onBefore: () => {
            return confirm('Are you sure you want to log out?');
        },
    });
};
</script>

<template>
    <div class="p-8 text-center">
        <h1 class="text-4xl font-bold text-blue-600">CRM App Ready!</h1>
        <p class="mt-4 text-gray-600">Laravel + Inertia + Vue + Tailwind</p>
        <button @click="signOut">Logout</button>
    </div>
</template>