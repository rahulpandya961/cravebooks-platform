<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';
import BookCard from '../components/BookCard.vue';
import AlertBanner from '../components/AlertBanner.vue';
import BasePagination from '../components/BasePagination.vue';

const books = ref([]);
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

async function loadBooks(page = 1, isPageChange = false) {
    if (
        loading.value ||
        page < 1 ||
        page > meta.value.last_page ||
        (isPageChange && page === meta.value.current_page)
    ) {
        return;
    }

    loading.value = true;
    errorMsg.value = '';
    try {
        const { data } = await api.get('/books', { params: { page } });
        books.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        errorMsg.value = err.response?.data?.message || 'Could not load books.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadBooks(1));
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">All Books</h1>
            <p v-if="meta.total > 0" class="text-sm text-slate-500">
                Showing {{ meta.from ?? 0 }}–{{ meta.to ?? books.length }} of {{ meta.total }} books
            </p>
        </div>

        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <div v-if="loading && !books.length" class="text-sm text-slate-500 py-8 text-center">
            Loading books...
        </div>

        <div
            v-else-if="books.length"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 transition-opacity"
            :class="loading ? 'opacity-60 pointer-events-none' : ''"
        >
            <BookCard v-for="book in books" :key="book.id" :book="book" />
        </div>

        <p v-else class="text-sm text-slate-500 py-8 text-center">
            No books found.
        </p>

        <BasePagination :meta="meta" :loading="loading" @change="loadBooks($event, true)" class="pt-4" />
    </div>
</template>