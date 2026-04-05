<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import api from "../../utils/api";

const route = useRoute();
const router = useRouter();

const loanId = route.params.id;

const umkmId = ref("");
const loanAmount = ref("");
const interestRate = ref("");
const tenorMonth = ref({});
const loanPurpose = ref("");
const umkm = ref([]);
const umkmName = ref("");
const errors = ref({});

const fetchLoanData = async () => {
    try {
        let response = await api.get(
            `/v1/loan-applications/${route.params.id}`,
        );
        let { umkm_id, amount, interest_rate, tenor_month, purpose, umkm } =
            response.data.data ?? [];
        umkmId.value = umkm_id;
        loanAmount.value = amount;
        interestRate.value = interest_rate;
        tenorMonth.value = tenor_month;
        loanPurpose.value = purpose;
        umkmName.value = umkm.name;
        console.log("Fetched Loan data:", response.data.data);
    } catch (err) {
        console.error("Error fetching Loan data:", err);
    }
};

const getUmkm = async () => {
    try {
        let response = await api.get("/v1/umkm");
        umkm.value = response.data.data ?? [];
        console.log("Fetched UMKM:", umkm.value);
    } catch (err) {
        console.error("Error fetching UMKM:", err);
    }
};

const updatePost = async () => {
    try {
        await api.put(`/v1/loan-applications/${loanId}`, {
            umkm_id: umkmId.value,
            amount: loanAmount.value,
            interest_rate: interestRate.value,
            tenor_month: tenorMonth.value,
            purpose: loanPurpose.value,
        });
        alert("Loan berhasil diperbarui!");
        router.push("/loan");
    } catch (err) {
        console.error("Error updating Loan:", err);
        alert("Gagal memperbarui Loan. Silakan coba lagi.");
    }
};

onMounted(() => {
    fetchLoanData();
    getUmkm();
});
</script>

<template>
    <div class="container mt-5">
        <h1 class="text-2xl font-bold mb-4">Update Loan</h1>
        <form @submit.prevent="updatePost" class="mt-4">
            <div class="mb-3">
                <label for="umkm" class="block text-gray-700 font-medium mb-2"
                    >UMKM</label
                >
                <select
                    v-model="umkmId"
                    id="umkm"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
                    <option value="" disabled>Pilih UMKM</option>
                    <option
                        v-for="(umkm, index) in umkm"
                        :key="index"
                        :value="umkm.id"
                    >
                        {{ umkm.name }}
                    </option>
                </select>
            </div>
            <div class="mb-3">
                <label for="amount" class="block text-gray-700 font-medium mb-2"
                    >Amount</label
                >
                <input
                    type="number"
                    v-model="loanAmount"
                    id="amount"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>
            <div class="mb-3">
                <label for="interest_rate" class="form-label"
                    >Interest Rate (%)</label
                >
                <input
                    type="number"
                    step="0.01"
                    v-model="interestRate"
                    id="interest_rate"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>
            <div class="mb-3">
                <label for="tenor_month" class="block text-gray-700 font-medium mb-2"
                    >Tenor (Months)</label
                >
                <input
                    type="number"
                    v-model="tenorMonth"
                    id="tenor_month"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>
            <div class="mb-3">
                <label for="purpose" class="block text-gray-700 font-medium mb-2"
                    >Purpose</label
                >
                <textarea
                    v-model="loanPurpose"
                    id="purpose"
                    class="border border-gray-300 rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    rows="3"
                ></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Loan</button>
        </form>
    </div>
</template>
