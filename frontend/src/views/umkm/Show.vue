<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import api from "../../utils/api";

const route = useRoute();
const router = useRouter();

const umkmId = route.params.id;

const umkmName = ref("");
const umkmDescription = ref("");
const umkmAddress = ref("");
const umkmPhone = ref("");
const ownerName = ref("");
const createdAt = ref("");
const updatedAt = ref("");
const isLoading = ref(true);
const error = ref(null);

const fetchUmkmDetail = async () => {
    isLoading.value = true;
    error.value = null;

    try {
        let response = await api.get(`/v1/umkm/${umkmId}`);
        let {
            name,
            description,
            address,
            phone,
            user_id,
            user,
            formattedCreatedAt,
            formattedUpdatedAt,
        } = response.data.data ?? [];

        umkmName.value = name || "-";
        umkmDescription.value = description || "-";
        umkmAddress.value = address || "-";
        umkmPhone.value = phone || "-";
        ownerName.value = user?.name || "Unknown Owner";
        createdAt.value = formattedCreatedAt;
        updatedAt.value = formattedUpdatedAt;

        console.log("Fetched UMKM detail:", response.data.data);
    } catch (err) {
        console.error("Error fetching UMKM detail:", err);
        error.value = "Gagal memuat data UMKM. Silakan coba lagi nanti.";
    } finally {
        isLoading.value = false;
    }
};

const goBack = () => {
    router.push("/umkm");
};

const goToEdit = () => {
    router.push(`/umkm/${umkmId}/edit`);
};

onMounted(() => {
    fetchUmkmDetail();
});
</script>

<template>
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail UMKM</h1>
            <div class="space-x-3">
                <button
                    @click="goBack"
                    class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200"
                >
                    Back to List
                </button>
                <button
                    @click="goToEdit"
                    class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition duration-200"
                >
                    Edit UMKM
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-12">
            <div
                class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"
            ></div>
            <p class="mt-4 text-gray-600">Loading UMKM data...</p>
        </div>

        <!-- Error State -->
        <div
            v-else-if="error"
            class="bg-red-50 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-4"
        >
            <div class="flex items-center">
                <svg
                    class="w-6 h-6 mr-2"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                </svg>
                <p class="flex-1">{{ error }}</p>
            </div>
            <button
                @click="fetchUmkmDetail"
                class="mt-3 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition duration-200"
            >
                Try Again
            </button>
        </div>

        <!-- UMKM Details Card -->
        <div v-else class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header with UMKM Name -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Nama Umkm: {{ umkmName }}</h2>
            </div>

            <!-- Details Section -->
            <div class="divide-y divide-gray-200">
                <!-- Description -->
                <div class="px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <label class="text-sm font-medium text-gray-500"
                                >Deskripsi</label
                            >
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-900 whitespace-pre-wrap">
                                {{ umkmDescription }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <label class="text-sm font-medium text-gray-500"
                                >Alamat</label
                            >
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start">
                                <svg
                                    class="w-5 h-5 text-gray-400 mr-2 mt-0.5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                    ></path>
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                    ></path>
                                </svg>
                                <p class="text-gray-900 whitespace-pre-wrap">
                                    {{ umkmAddress }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="w-32 flex-shrink-0">
                            <label class="text-sm font-medium text-gray-500"
                                >Telepon</label
                            >
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center">
                                <svg
                                    class="w-5 h-5 text-gray-400 mr-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                    ></path>
                                </svg>
                                <a
                                    :href="`tel:${umkmPhone}`"
                                    class="text-blue-600 hover:text-blue-800 hover:underline"
                                >
                                    {{ umkmPhone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Owner -->
                <div class="px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="w-32 flex-shrink-0">
                            <label class="text-sm font-medium text-gray-500"
                                >Pemilik</label
                            >
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center">
                                <svg
                                    class="w-5 h-5 text-gray-400 mr-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    ></path>
                                </svg>
                                <span class="text-gray-900 font-medium">{{
                                    ownerName
                                }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="px-6 py-4 bg-gray-50">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center">
                            <svg
                                class="w-4 h-4 text-gray-400 mr-2"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                ></path>
                            </svg>
                            <span class="text-gray-500">Dibuat pada:</span>
                            <span class="ml-2 text-gray-900">{{
                                createdAt
                            }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg
                                class="w-4 h-4 text-gray-400 mr-2"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                ></path>
                            </svg>
                            <span class="text-gray-500"
                                >Terakhir diupdate:</span
                            >
                            <span class="ml-2 text-gray-900">{{
                                updatedAt
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Footer -->
            <div
                class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3"
            >
                <button
                    @click="goBack"
                    class="px-5 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition duration-200"
                >
                    Back
                </button>
                <button
                    @click="goToEdit"
                    class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition duration-200"
                >
                    Edit UMKM
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
