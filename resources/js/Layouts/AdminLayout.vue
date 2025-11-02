<script setup>
import Sidebar from '../components/Sidebar.vue';
import Navbar from '../components/Navbar.vue';
</script>

<template>
    <div>
        <Navbar />
        <Sidebar />

        <main class="p-4 sm:ml-64 mt-14 bg-gray-50 min-h-screen">
            <slot />
        </main>
    </div>
</template>