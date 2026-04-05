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
const tenorMonth = ref("");
const loanPurpose = ref("");
const umkmName = ref("");
const status = ref("");
const createdAt = ref("");
const updatedAt = ref("");
const isLoading = ref(true);
const error = ref(null);

const fetchLoanData = async () => {
    isLoading.value = true;
    error.value = null;

    try {
        let response = await api.get(
            `/v1/loan-applications/${route.params.id}`,
        );
        let {
            umkm_id,
            amount,
            interest_rate,
            tenor_month,
            purpose,
            umkm,
            status: loanStatus,
            formattedCreatedAt,
            formattedUpdatedAt,
        } = response.data.data ?? {};

        umkmId.value = umkm_id;
        loanAmount.value = amount;
        interestRate.value = interest_rate;
        tenorMonth.value = tenor_month;
        loanPurpose.value = purpose;
        umkmName.value = umkm?.name || "Unknown UMKM";
        status.value = loanStatus || "N/A";
        createdAt.value = formattedCreatedAt;
        updatedAt.value = formattedUpdatedAt;

        console.log("Fetched Loan data:", response.data.data);
    } catch (err) {
        console.error("Error fetching Loan data:", err);
        error.value = "Gagal memuat data pinjaman. Silakan coba lagi nanti.";
    } finally {
        isLoading.value = false;
    }
};

const goBack = () => {
    router.push("/loan");
};

const goToEdit = () => {
    router.push(`/loan/${loanId}/edit`);
};

onMounted(() => {
    fetchLoanData();
});
</script>

<template>
    <div class="container mt-5">
        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Detail Loan Application</h1>
            <div class="space-x-2">
                <button
                    @click="goBack"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded transition duration-200"
                >
                    Back to List
                </button>
                <button
                    @click="goToEdit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded transition duration-200"
                >
                    Edit Loan
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-8">
            <div
                class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"
            ></div>
            <p class="mt-2 text-gray-600">Loading loan data...</p>
        </div>

        <!-- Error State -->
        <div
            v-else-if="error"
            class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"
        >
            <p>{{ error }}</p>
            <button
                @click="fetchLoanData"
                class="mt-2 bg-red-500 hover:bg-red-600 text-white font-medium py-1 px-3 rounded text-sm"
            >
                Try Again
            </button>
        </div>

        <!-- Loan Details -->
        <div v-else class="bg-white shadow-md rounded-lg overflow-hidden">
            <!-- Status Banner -->
            <div
                :class="[
                    'px-6 py-3',
                    status === 'approved'
                        ? 'bg-green-100 text-green-800'
                        : status === 'rejected'
                          ? 'bg-red-100 text-red-800'
                          : 'bg-yellow-100 text-yellow-800',
                ]"
            >
                <div class="flex items-center">
                    <span class="font-semibold">Status: </span>
                    <span class="capitalize font-medium">{{ status }}</span>
                </div>
            </div>

            <!-- Details Table -->
            <div class="divide-y divide-gray-200">
                <!-- UMKM Info -->
                <div class="px-6 py-4">
                    <div class="flex flex-col md:flex-row md:justify-between">
                        <div class="mb-2 md:mb-0">
                            <label
                                class="block text-sm font-medium text-gray-500"
                                >UMKM Name</label
                            >
                            <div
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                {{ umkmName }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loan Amount -->
                <div class="px-6 py-4">
                    <label class="block text-sm font-medium text-gray-500"
                        >Loan Amount</label
                    >
                    <div class="mt-1 text-2xl font-bold text-blue-600">
                        Rp
                        {{ new Intl.NumberFormat("id-ID").format(loanAmount) }}
                    </div>
                </div>

                <!-- Interest Rate & Tenor -->
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-500"
                                >Interest Rate</label
                            >
                            <div class="mt-1 text-lg text-gray-900">
                                {{ interestRate }}%
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-500"
                                >Tenor (Months)</label
                            >
                            <div class="mt-1 text-lg text-gray-900">
                                {{ tenorMonth }} months
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purpose -->
                <div class="px-6 py-4">
                    <label class="block text-sm font-medium text-gray-500"
                        >Purpose</label
                    >
                    <div class="mt-1 text-gray-900 whitespace-pre-wrap">
                        {{ loanPurpose || "-" }}
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="px-6 py-4 bg-gray-50">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Created at:</span>
                            <span class="ml-2 text-gray-900">{{
                                createdAt
                            }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Last updated:</span>
                            <span class="ml-2 text-gray-900">{{
                                updatedAt
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div
                class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3"
            >
                <button
                    @click="goBack"
                    class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded transition duration-200"
                >
                    Back
                </button>
                <button
                    @click="goToEdit"
                    class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded transition duration-200"
                >
                    Edit Loan
                </button>
            </div>
        </div>
    </div>
</template>
