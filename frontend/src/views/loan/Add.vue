<script setup>
import { ref, onMounted } from "vue";
import api from "../../utils/api";
import { useRouter } from "vue-router";

const router = useRouter();

const umkmId = ref("");
const amount = ref("");
const interestRate = ref("");
const tenorMonth = ref("");
const purpose = ref("");
const umkm = ref([]);
const errors = ref({});

const getUmkm = async () => {
    await api
        .get("/v1/umkm")
        .then((response) => {
            umkm.value = response.data.data ?? [];
            console.log("Fetched umkm:", umkm.value);
        })
        .catch((error) => {
            console.error("Error fetching umkm:", error);
        });
};

const storePost = async () => {
    //init formData
    let formData = new FormData();

    //assign state value to formData
    formData.append("umkm_id", umkmId.value);
    formData.append("amount", amount.value);
    formData.append("interest_rate", interestRate.value);
    formData.append("tenor_month", tenorMonth.value);
    formData.append("purpose", purpose.value);

    //store data with API
    await api
        .post("/v1/loan-applications", formData)
        .then((response) => {
            console.log(response.data);
            if (response.data.success) {
                //redirect
                router.push({ path: "/loan" });
            } else {
                errors.value = response.data.message || {};
                console.log(errors.value);
            }
            //redirect
            // router.push({ path: "/loan" });
        })
        .catch((error) => {
            //assign response error data to state "errors"
            console.error("Error:", error);
            // errors.value = error.response.data;
        });
};

onMounted(() => {
    getUmkm();
});
</script>

<template>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Tambah Pinjaman</h1>
        <!-- Form untuk menambahkan Pinjaman baru -->
        <form @submit.prevent="storePost">
            <div class="mb-4">
                <label
                    for="umkm_id"
                    class="block text-gray-700 font-medium mb-2"
                    >Nama UMKM</label
                >
                <select
                    id="umkm_id"
                    v-model="umkmId"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="" disabled>Pilih UMKM</option>
                    <option
                        v-for="(umkmItem, index) in umkm"
                        :key="index"
                        :value="umkmItem.id"
                    >
                        {{ umkmItem.name }}
                    </option>
                </select>
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.umkm_id"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-gray-700 font-medium mb-2"
                    >Jumlah Pinjaman</label
                >
                <input
                    id="amount"
                    v-model="amount"
                    type="number"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan jumlah pinjaman"
                />
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.amount"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <div class="mb-4">
                <label
                    for="interest_rate"
                    class="block text-gray-700 font-medium mb-2"
                    >Suku Bunga</label
                >
                <input
                    id="interest_rate"
                    v-model="interestRate"
                    type="number"
                    step="0.01"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan suku bunga"
                />
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.interest_rate"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <div class="mb-4">
                <label
                    for="tenor_month"
                    class="block text-gray-700 font-medium mb-2"
                    >Tenor (Bulan)</label
                >
                <input
                    id="tenor_month"
                    v-model="tenorMonth"
                    type="number"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan tenor dalam bulan"
                />
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.tenor_month"
                    :key="idx"
                >
                    {{ error }}
                </div>
            </div>
            <div class="mb-4">
                <label
                    for="purpose"
                    class="block text-gray-700 font-medium mb-2"
                    >Tujuan Pinjaman</label
                >
                <textarea
                    id="purpose"
                    v-model="purpose"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan tujuan pinjaman"
                ></textarea>
                <div
                    class="text-red-500 mt-2 text-sm w-full"
                    v-for="(error, idx) in errors?.purpose"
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
