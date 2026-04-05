<script setup>
import { ref, onMounted } from "vue";
import api from "../../utils/api";
import { useRouter } from "vue-router";

const router = useRouter();

const umkmName = ref("");
const umkmDescription = ref("");
const umkmAddress = ref("");
const umkmPhone = ref("");
const umkmUserId = ref("");
const users = ref([]);
const errors = ref({});

const getUsers = async () => {
    await api
        .get("/v1/users")
        .then((response) => {
            users.value = response.data.data ?? [];
            console.log("Fetched users:", users.value);
        })
        .catch((error) => {
            console.error("Error fetching users:", error);
        });
};

const storePost = async () => {
    //init formData
    let formData = new FormData();

    //assign state value to formData
    formData.append("name", umkmName.value);
    formData.append("description", umkmDescription.value);
    formData.append("address", umkmAddress.value);
    formData.append("phone", umkmPhone.value);
    formData.append("user_id", umkmUserId.value);

    //store data with API
    await api
        .post("/v1/umkm", formData)
        .then((response) => {
            console.log(response.data);
            if (response?.data?.success) {
                //redirect
                router.push({ path: "/umkm" });
            } else {
                errors.value = response?.data?.message || {};
                console.log(errors.value);
            }
            //redirect
            // router.push({ path: "/umkm" });
        })
        .catch((error) => {
            //assign response error data to state "errors"
            console.log(error);
            // errors.value = error.response.data;
        });
};

onMounted(() => {
    getUsers();
});
</script>

<template>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Tambah UMKM</h1>
        <!-- Form untuk menambahkan UMKM baru -->
        <form @submit.prevent="storePost">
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
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.name"
                    :key="idx"
                >
                    {{ error }}
                </div>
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
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.description"
                    :key="idx"
                >
                    {{ error }}
                </div>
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
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.address"
                    :key="idx"
                >
                    {{ error }}
                </div>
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
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.phone"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <div class="mb-4">
                <label
                    for="user_id"
                    class="block text-gray-700 font-medium mb-2"
                    >Pengguna</label
                >
                <select
                    id="user_id"
                    v-model="umkmUserId"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="" disabled>Pilih pengguna</option>
                    <option
                        v-for="(user, index) in users"
                        :key="index"
                        :value="user.id"
                    >
                        {{ user.name }}
                    </option>
                </select>
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.user_id"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <button
                type="submit"
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
            >
                Simpan
            </button>
        </form>
    </div>
</template>
