<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import AlertBanner from '../../components/AlertBanner.vue';
import BasePagination from '../../components/BasePagination.vue';

const orders = ref([]);
const meta = ref({
    current_page: 1,
    last_page: 1,
    per_page: 2,
    total: 0,
    from: 0,
    to: 0,
});
const loading = ref(false);
const errorMsg = ref('');

async function loadOrders(page = 1, isPageChange = false) {
    if (loading.value || page < 1 || page > meta.value.last_page || (isPageChange && page === meta.value.current_page)) {
        return;
    }

    loading.value = true;
    errorMsg.value = '';
    try {
        const { data } = await api.get('/author/promotions', { params: { page } });
        orders.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        errorMsg.value = err.response?.data?.message || 'Could not load promotions.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadOrders(1));
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">My Promotions</h1>
                <p v-if="meta.total > 0" class="text-sm text-slate-500 mt-0.5">
                    Showing {{ meta.from ?? 0 }}–{{ meta.to ?? orders.length }} of {{ meta.total }} promotions
                </p>
            </div>
            <RouterLink to="/author/promotions" class="text-sm font-medium text-indigo-600 hover:underline">
                + Book New Promotion
            </RouterLink>
        </div>

        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Book</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody
                    class="divide-y divide-slate-200 transition-opacity"
                    :class="loading ? 'opacity-60 pointer-events-none' : ''"
                >
                    <tr v-if="loading && !orders.length">
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Loading promotions...</td>
                    </tr>
                    <template v-else-if="orders.length">
                        <tr v-for="order in orders" :key="order.id">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ order.book?.title }}</td>
                            <td class="px-4 py-3">{{ order.plan?.name }}</td>
                            <td class="px-4 py-3">{{ order.promotion_date }}</td>
                            <td class="px-4 py-3">{{ order.formatted_amount }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 capitalize">
                                    {{ order.status }}
                                </span>
                            </td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">No promotions booked yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BasePagination :meta="meta" :loading="loading" @change="loadOrders($event, true)" />
    </div>
</template>