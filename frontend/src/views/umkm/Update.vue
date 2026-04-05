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
const users = ref([]);
const umkmUserId = ref("");

const fetchUmkmDetail = async () => {
    try {
        let response = await api.get(`/v1/umkm/${umkmId}`);
        let { name, description, address, phone, user_id, user } = response.data.data ?? [];
        umkmName.value = name;
        umkmDescription.value = description;
        umkmAddress.value = address;
        umkmPhone.value = phone;
        ownerName.value = user.name;
        umkmUserId.value = user_id;
        console.log("Fetched UMKM detail:", response.data.data);
    } catch (err) {
        console.error("Error fetching UMKM detail:", err);
    }
};

const getUsers = async () => {
    try {
        const response = await api.get("/v1/users");
        users.value = response.data.data ?? [];
        console.log("Fetched users:", users.value);
    } catch (err) {
        console.error("Error fetching users:", err);
    }
};

const updatePost = async () => {
    try {
        await api.put(`/v1/umkm/${umkmId}`, {
            name: umkmName.value,
            description: umkmDescription.value,
            address: umkmAddress.value,
            phone: umkmPhone.value,
            user_id: umkmUserId.value
        });
        alert("UMKM berhasil diperbarui!");
        router.push("/umkm");
    } catch (err) {
        console.error("Error updating UMKM:", err);
        alert("Gagal memperbarui UMKM. Silakan coba lagi.");
    }
};

onMounted(() => {
    fetchUmkmDetail();
        getUsers();
});
</script>

<template>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Update UMKM</h1>
        <!-- Form untuk mengupdate UMKM -->
        <form @submit.prevent="updatePost">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2"
                    >Nama UMKM</label
                >
                <input
                    id="name"
                    v-model="umkmName"
                    type="text"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan nama UMKM"
                />
            </div>
            <div class="mb-4">
                <label
                    for="description"
                    class="block text-gray-700 font-medium mb-2"
                    >Deskripsi</label
                >
                <textarea
                    id="description"
                    v-model="umkmDescription"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan deskripsi UMKM"
                ></textarea>
            </div>
            <div class="mb-4">
                <label
                    for="address"
                    class="block text-gray-700 font-medium mb-2"
                    >Alamat</label
                >
                <textarea
                    id="address"
                    v-model="umkmAddress"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan alamat UMKM"
                ></textarea>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-medium mb-2"
                    >Telepon</label
                >
                <input
                    id="phone"
                    v-model="umkmPhone"
                    type="text"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan telepon UMKM"
                />
            </div>
            <div class="mb-4">
                <label for="owner" class="block text-gray-700 font-medium mb-2"
                    >Pemilik</label
                >
                <!-- <input
                    id="owner"
                    type="text"
                    v-model="ownerName"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Pemilik UMKM tidak dapat diubah"
                    disabled
                /> -->
                <select
                    id="user_id"
                    v-model="umkmUserId"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    
                >
                    <option value="" disabled>Pilih Pemilik UMKM</option>
                    <option v-for="(user, index) in users" :key="index" :value="user.id">
                        {{ user.name }}
                    </option>
                </select>
            </div>
            <button
                type="submit"
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
            >
                Update UMKM
            </button>
        </form>
    </div>
</template>
