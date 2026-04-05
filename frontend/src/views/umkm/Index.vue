<script setup>
import { useAuth } from "../../utils/auth";
import { useRouter } from "vue-router";
import { ref, onMounted, computed } from "vue";
import api from "../../utils/api";

const { hasRole, logout } = useAuth();
const router = useRouter();

// State untuk data UMKM
const umkmData = ref([]);
const loading = ref(false);
const error = ref(null);
const pagination = ref([]);
const currentPage = ref(1);

// Fungsi untuk mengambil data UMKM dari API
const fetchUmkmData = async (page = 1) => {
    loading.value = true;
    error.value = null;

    try {
        const response = await api.get(`/v1/umkm?page=${page}`);

        if (response.data.success) {
            umkmData.value = response.data.data;
            pagination.value = response.data.pagination;
            currentPage.value = page;
            console.log("Data UMKM:", response.data.data);
        } else {
            throw new Error(response.data.message || "Gagal mengambil data");
        }
    } catch (err) {
        error.value =
            err.response?.data?.message ||
            err.message ||
            "Gagal mengambil data";
        console.error("Error fetching UMKM data:", err);
    } finally {
        loading.value = false;
    }
};

// Fungsi untuk mengambil detail UMKM by ID
const fetchUmkmDetail = async (id) => {
    try {
        const response = await api.get(`/v1/umkm/${id}`);
        return response.data;
    } catch (err) {
        console.error("Error fetching UMKM detail:", err);
        throw err;
    }
};

// sungsi untuk hapus UMKM by ID
const deleteUmkm = async (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus UMKM ini?")) {
        try {
            await api.delete(`/v1/umkm/${id}`);
            alert("UMKM berhasil dihapus!");
            fetchUmkmData(currentPage.value); // Refresh data setelah hapus
        } catch (err) {
            console.error("Error deleting UMKM:", err);
            alert("Gagal menghapus UMKM. Silakan coba lagi.");
        }
    }
};

const editUmkm = async (item) => {
    try {
        const detail = await fetchUmkmDetail(item.id);
        console.log("UMKM Detail:", detail);
        router.push({ name: "umkm-update", params: { id: item.id } });
    } catch (err) {
        console.error("Error fetching UMKM detail for edit:", err);
        alert("Gagal mengambil detail UMKM. Silakan coba lagi.");
    }
};

const showUmkmDetail = async (id) => {
    try {
        let detail = await fetchUmkmDetail(id);
        console.log("UMKM Detail:", detail);
        router.push({ name: "umkm-show", params: { id } });
    } catch (err) {
        console.error("Error fetching UMKM detail:", err);
        alert("Gagal mengambil detail UMKM. Silakan coba lagi.");
    }
};

// Pagination handlers
const nextPage = () => {
    const nextPageItem = pagination.value.find(
        (item) => item.label === "Next &raquo;" && item.url,
    );
    if (nextPageItem && nextPageItem.url) {
        const pageMatch = nextPageItem.url.match(/page=(\d+)/);
        if (pageMatch) {
            fetchUmkmData(pageMatch[1]);
        }
    }
};

const previousPage = () => {
    const prevPageItem = pagination.value.find(
        (item) => item.label === "&laquo; Previous" && item.url,
    );
    if (prevPageItem && prevPageItem.url) {
        const pageMatch = prevPageItem.url.match(/page=(\d+)/);
        if (pageMatch) {
            fetchUmkmData(pageMatch[1]);
        }
    }
};

const goToPage = (page) => {
    fetchUmkmData(page);
};

// Hitung total pages dari pagination
const totalPages = computed(() => {
    const pageNumbers = pagination.value
        .filter((item) => !isNaN(parseInt(item.label)))
        .map((item) => parseInt(item.label));
    return Math.max(...pageNumbers, 1);
});

// Panggil API saat komponen dimuat
onMounted(() => {
    fetchUmkmData();
});
</script>

<template>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">UMKM</h1>
        <p class="mb-4">Selamat datang di UMKM!</p>

        <!-- Tampilkan berdasarkan role -->
        <div v-if="hasRole('super-admin')" class="mt-4 p-4 bg-blue-100 rounded">
            <p>Anda login sebagai Super Admin</p>
        </div>

        <div v-else-if="hasRole('umkm')" class="mt-4 p-4 bg-green-100 rounded">
            <p>Anda login sebagai User UMKM</p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="mt-4 p-4 bg-yellow-100 rounded">
            <div class="flex items-center">
                <svg
                    class="animate-spin h-5 w-5 mr-3 text-yellow-600"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                    ></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                </svg>
                <p>Loading data UMKM...</p>
            </div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="mt-4 p-4 bg-red-100 rounded text-red-700">
            <p class="font-semibold">Error: {{ error }}</p>
            <button
                @click="fetchUmkmData(currentPage)"
                class="mt-2 px-3 py-1 bg-red-500 text-white rounded text-sm hover:bg-red-600 transition"
            >
                Coba Lagi
            </button>
        </div>

        <!-- Tampilkan Data UMKM -->
        <div v-else-if="umkmData.length > 0" class="mt-4">
            <h2 class="text-xl font-semibold mb-3">Daftar UMKM</h2>
            <RouterLink
                to="/umkm/add"
                class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
            >
                Tambah UMKM
            </RouterLink>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="item in umkmData"
                    :key="item.id"
                    class="p-4 border rounded-lg shadow-sm hover:shadow-md transition bg-white relative"
                >
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-lg text-blue-600">
                            {{ item.name }}
                        </h3>
                        <span class="text-xs text-gray-500">{{
                            item.formattedCreatedAt
                        }}</span>
                    </div>

                    <p class="text-gray-600 mt-2 text-sm">
                        {{ item.description || "Tidak ada deskripsi" }}
                    </p>

                    <div class="mt-3 space-y-1">
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold">Alamat:</span>
                            {{ item.address }}
                        </p>
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold">Telepon:</span>
                            {{ item.phone }}
                        </p>
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold">Pemilik:</span>
                            {{ item.user?.name || "Tidak diketahui" }}
                        </p>
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold">Email Pemilik:</span>
                            {{ item.user?.email || "-" }}
                        </p>
                    </div>

                    <div v-if="item.photo_store" class="mt-3">
                        <img
                            :src="item.photo_store"
                            alt="Foto Toko"
                            class="w-full h-32 object-cover rounded"
                        />
                    </div>

                    <div
                        class="mt-3 text-xs text-gray-400 flex justify-between items-center"
                    >
                        <p>Diperbarui: {{ item.formattedUpdatedAt }}</p>
                        <button
                            @click="deleteUmkm(item.id)"
                            class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 transition"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                />
                            </svg>
                            Delete
                        </button>

                        <button
                            @click="editUmkm(item)"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1 transition"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                />
                            </svg>
                            Edit
                        </button>
                        <button
                            @click="showUmkmDetail(item.id)"
                            class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center gap-1 transition"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 8.024 5 12 5c3.976 0 8.268 2.943 9.542 7-1.274 4.057-5.566 7-9.542 7-3.976 0-8.268-2.943-9.542-7z"
                                />
                            </svg>
                            Detail
                        </button>
                    </div>
                </div>
            </div>
            <!-- Pagination -->
            <div class="mt-6 flex justify-center space-x-2">
                <button
                    @click="previousPage"
                    :disabled="
                        !pagination.find(
                            (item) => item.label === '&laquo; Previous',
                        )?.url
                    "
                    class="px-3 py-1 border rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition"
                >
                    Previous
                </button>

                <div class="flex space-x-1">
                    <button
                        v-for="page in pagination.filter(
                            (item) => !isNaN(parseInt(item.label)),
                        )"
                        :key="page.label"
                        @click="goToPage(parseInt(page.label))"
                        :class="[
                            'px-3 py-1 border rounded transition',
                            page.active
                                ? 'bg-blue-500 text-white'
                                : 'hover:bg-gray-100',
                        ]"
                    >
                        {{ page.label }}
                    </button>
                </div>

                <button
                    @click="nextPage"
                    :disabled="
                        !pagination.find(
                            (item) => item.label === 'Next &raquo;',
                        )?.url
                    "
                    class="px-3 py-1 border rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition"
                >
                    Next
                </button>
            </div>
        </div>

        <!-- Jika data kosong -->
        <div
            v-else-if="!loading && !error"
            class="mt-4 p-4 bg-gray-100 rounded text-center"
        >
            <p class="text-gray-600">Tidak ada data UMKM</p>
            <p class="text-sm text-gray-500 mt-1">
                Silakan tambah data UMKM terlebih dahulu
            </p>
        </div>
    </div>
</template>
