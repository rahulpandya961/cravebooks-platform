<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import AlertBanner from '../../components/AlertBanner.vue';
import BasePagination from '../../components/BasePagination.vue';

const subscribers = ref([]);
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

async function loadSubscribers(page = 1, isPageChange = false) {
    if (loading.value || page < 1 || page > meta.value.last_page || (isPageChange && page === meta.value.current_page)) {
        return;
    }

    loading.value = true;
    errorMsg.value = '';
    try {
        const { data } = await api.get('/admin/subscribers', { params: { page } });
        subscribers.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        errorMsg.value = err.response?.data?.message || 'Could not load subscribers.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadSubscribers(1));
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Newsletter Subscribers</h1>
            <p v-if="meta.total > 0" class="text-sm text-slate-500 mt-0.5">
                Showing {{ meta.from ?? 0 }}–{{ meta.to ?? subscribers.length }} of {{ meta.total }} subscribers
            </p>
        </div>

        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Date Subscribed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 transition-opacity" :class="loading ? 'opacity-60 pointer-events-none' : ''">
                    <tr v-if="loading && !subscribers.length">
                        <td colspan="2" class="px-4 py-6 text-center text-slate-500">Loading subscribers...</td>
                    </tr>
                    <template v-else-if="subscribers.length">
                        <tr v-for="sub in subscribers" :key="sub.id">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ sub.email }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ sub.subscribed_at }}</td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td colspan="2" class="px-4 py-6 text-center text-slate-500">No subscribers yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BasePagination :meta="meta" :loading="loading" @change="loadSubscribers($event, true)" />
    </div>
</template>