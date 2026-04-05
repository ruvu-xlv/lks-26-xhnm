<script setup>
import Navbar from "../components/Navbar.vue";
</script>

<template>
    <div class="bg-gray-100 min-h-screen">
        <Navbar />

        <main class="pt-28 px-4">
            <div class="max-w-6xl mx-auto">
                <router-view />
            </div>
        </main>
    </div>
</template>
