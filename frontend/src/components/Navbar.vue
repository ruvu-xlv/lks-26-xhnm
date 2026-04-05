<script setup>
import { ref, onMounted, computed } from "vue";
import { RouterLink, useRouter } from "vue-router";

const router = useRouter();
const isMobileMenuOpen = ref(false);
const isUserMenuOpen = ref(false);

// Ambil user dari localStorage
const user = ref(null);

onMounted(() => {
    const storedUser = localStorage.getItem("user");
    if (storedUser) {
        user.value = JSON.parse(storedUser);
    }
});

// Fungsi logout
const logout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    user.value = null;
    router.push("/");
};

// Menu untuk semua user (guest & login)
const publicMenuItems = [
    { name: "Home", path: "/" },
    { name: "About", path: "/about" },
];

// Menu khusus yang sudah login
const privateMenuItems = [
    { name: "Umkm", path: "/umkm" },
    { name: "Loan", path: "/loan" },
    { name: "Payment", path: "/payment" },
];

// Gabungkan menu berdasarkan status login
const menuItems = computed(() => {
    if (user.value) {
        return [...publicMenuItems, ...privateMenuItems];
    }
    return publicMenuItems;
});
</script>

<template>
    <nav
        class="fixed top-0 md:top-2 left-0 right-0 z-50 w-full md:max-w-7xl md:mx-auto bg-blue-600 backdrop-blur-md md:rounded-3xl rounded-none shadow-md md:shadow-xl py-3 px-4 transition-all duration-300"
    >
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <RouterLink to="/" class="flex items-center space-x-2">
                <div
                    class="w-8 h-8 bg-white rounded-lg flex items-center justify-center"
                >
                    <span class="text-blue-600 font-bold">B</span>
                </div>
                <span class="text-xl font-bold text-white">Brand</span>
            </RouterLink>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <RouterLink
                    v-for="item in menuItems"
                    :key="item.name"
                    :to="item.path"
                    class="text-white/90 hover:text-white transition-colors font-medium"
                    :class="{
                        'border-b-2 border-white': $route.path === item.path,
                    }"
                >
                    {{ item.name }}
                </RouterLink>

                <!-- User / Auth -->
                <div v-if="!user">
                    <RouterLink
                        to="/auth/sign-in"
                        class="px-5 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 shadow-md hover:shadow-lg"
                    >
                        Sign In
                    </RouterLink>
                </div>

                <div v-else class="relative">
                    <button
                        @click="isUserMenuOpen = !isUserMenuOpen"
                        class="px-5 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 shadow-md hover:shadow-lg flex items-center space-x-2"
                    >
                        <span>{{ user.name }}</span>
                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div
                        v-if="isUserMenuOpen"
                        class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-2 z-50"
                    >
                        <button
                            @click="logout"
                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Button -->
            <button
                @click="isMobileMenuOpen = !isMobileMenuOpen"
                class="md:hidden p-2 rounded-lg text-white hover:bg-white/10 transition-colors"
            >
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        v-if="!isMobileMenuOpen"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                    <path
                        v-else
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="transform -translate-y-2 opacity-0"
            enter-to-class="transform translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="transform translate-y-0 opacity-100"
            leave-to-class="transform -translate-y-2 opacity-0"
        >
            <div
                v-if="isMobileMenuOpen"
                class="md:hidden absolute top-full left-0 right-0 bg-blue-600 shadow-xl rounded-b-2xl py-4 px-4"
            >
                <div class="flex flex-col space-y-3">
                    <RouterLink
                        v-for="item in menuItems"
                        :key="item.name"
                        :to="item.path"
                        class="px-4 py-2 text-white/90 hover:text-white hover:bg-white/10 rounded-lg transition-colors"
                        :class="{
                            'text-white bg-white/10': $route.path === item.path,
                        }"
                        @click="isMobileMenuOpen = false"
                    >
                        {{ item.name }}
                    </RouterLink>

                    <!-- Auth -->
                    <div v-if="!user">
                        <RouterLink
                            to="/auth/sign-in"
                            class="mx-4 px-9 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 text-center"
                            @click="isMobileMenuOpen = false"
                        >
                            Sign In
                        </RouterLink>
                    </div>
                    <div v-else>
                        <button
                            @click="logout"
                            class="py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 text-center w-full"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </nav>
</template>
