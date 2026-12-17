<script setup>
import { onMounted } from 'vue';
import Navbar from './components/Navbar.vue';
import { useAuthStore } from './stores/auth.js';

const auth = useAuthStore();

onMounted(() => {
    auth.fetchUser();
});
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <Navbar />
        <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
            <RouterView />
        </main>
        <footer class="bg-white border-t border-slate-200 py-6 text-center text-sm text-slate-500">
            &copy; {{ new Date().getFullYear() }} CraveBooks. All rights reserved.
        </footer>
    </div>
</template>