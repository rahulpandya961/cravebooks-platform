<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import api from '../services/api';
import AlertBanner from '../components/AlertBanner.vue';

const route = useRoute();

const book = ref(null);
const loading = ref(false);
const errorMsg = ref('');

async function loadBook(id) {
    if (!id) return;
    loading.value = true;
    errorMsg.value = '';
    book.value = null;
    try {
        const { data } = await api.get(`/books/${id}`);
        book.value = data.data;
    } catch (err) {
        errorMsg.value =
            err.response?.status === 404
                ? 'Book not found.'
                : err.response?.data?.message || 'Could not load book details.';
    } finally {
        loading.value = false;
    }
}

watch(() => route.params.id, loadBook, { immediate: true });
</script>

<template>
    <div class="space-y-6">
        <RouterLink to="/books" class="inline-block text-sm font-medium text-indigo-600 hover:underline">
            &larr; Back to All Books
        </RouterLink>

        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <div v-if="loading" class="text-sm text-slate-500 py-8 text-center">
            Loading book details...
        </div>

        <div
            v-else-if="book"
            class="bg-white rounded-2xl border border-slate-200 overflow-hidden grid md:grid-cols-3 gap-6 p-6 md:p-8"
        >
            <div class="md:col-span-1">
                <img
                    :src="book.cover_url"
                    :alt="book.title"
                    class="w-full max-h-96 object-cover rounded-xl bg-slate-100"
                />
            </div>

            <div class="md:col-span-2 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ book.title }}</h1>
                    <p v-if="book.author?.name" class="text-sm text-slate-500">
                        by <span class="font-medium text-slate-700">{{ book.author.name }}</span>
                    </p>
                    <p class="text-2xl font-bold text-indigo-600">{{ book.formatted_price }}</p>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ book.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>