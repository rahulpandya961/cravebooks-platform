<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';

const orders = ref([]);

onMounted(async () => {
    const { data } = await api.get('/admin/orders');
    orders.value = data.data;
});
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h1 class="text-2xl font-bold text-slate-900">Promotion Orders</h1>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Author</th>
                        <th class="px-4 py-3">Book</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr v-for="order in orders" :key="order.id">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ order.author?.name }}</td>
                        <td class="px-4 py-3">{{ order.book?.title }}</td>
                        <td class="px-4 py-3">{{ order.plan?.name }}</td>
                        <td class="px-4 py-3">{{ order.promotion_date }}</td>
                        <td class="px-4 py-3 font-semibold text-indigo-600">{{ order.formatted_amount }}</td>
                    </tr>
                    <tr v-if="!orders.length">
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">No orders yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>