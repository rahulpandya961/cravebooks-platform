<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import AlertBanner from '../../components/AlertBanner.vue';
import BasePagination from '../../components/BasePagination.vue';

const authors = ref([]);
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

async function loadAuthors(page = 1, isPageChange = false) {
    if (loading.value || page < 1 || page > meta.value.last_page || (isPageChange && page === meta.value.current_page)) {
        return;
    }

    loading.value = true;
    errorMsg.value = '';
    try {
        const { data } = await api.get('/admin/authors', { params: { page } });
        authors.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        errorMsg.value = err.response?.data?.message || 'Could not load authors.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadAuthors(1));
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Authors</h1>
            <p v-if="meta.total > 0" class="text-sm text-slate-500 mt-0.5">
                Showing {{ meta.from ?? 0 }}–{{ meta.to ?? authors.length }} of {{ meta.total }} authors
            </p>
        </div>

        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Books</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 transition-opacity" :class="loading ? 'opacity-60 pointer-events-none' : ''">
                    <tr v-if="loading && !authors.length">
                        <td colspan="3" class="px-4 py-6 text-center text-slate-500">Loading authors...</td>
                    </tr>
                    <template v-else-if="authors.length">
                        <tr v-for="author in authors" :key="author.id">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ author.name }}</td>
                            <td class="px-4 py-3">{{ author.email }}</td>
                            <td class="px-4 py-3">{{ author.books_count }}</td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td colspan="3" class="px-4 py-6 text-center text-slate-500">No authors registered yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <BasePagination :meta="meta" :loading="loading" @change="loadAuthors($event, true)" />
    </div>
</template>