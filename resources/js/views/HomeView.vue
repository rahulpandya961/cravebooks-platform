<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import api from '../services/api';
import { useFormErrors } from '../composables/useFormErrors';
import { useFlash } from '../composables/useFlash';
import BookCard from '../components/BookCard.vue';
import BaseInput from '../components/BaseInput.vue';
import BaseButton from '../components/BaseButton.vue';
import AlertBanner from '../components/AlertBanner.vue';

const featuredBooks = ref([]);
const email = ref('');
const { errors, errorMsg, clearErrors, validate, handleApiError } = useFormErrors({ email }, [], {
    email: (v) =>
        !String(v ?? '').trim() || !String(v).includes('@')
            ? 'Please enter a valid email address.'
            : '',
});
const { flashMsg, flashType, clearFlash } = useFlash();
const successMsg = ref('');
const submitting = ref(false);

onMounted(async () => {
    const { data } = await api.get('/books/featured');
    featuredBooks.value = data.data;
});

onUnmounted(clearFlash);

async function subscribe() {
    successMsg.value = '';
    if (!validate()) return;

    submitting.value = true;
    try {
        const { data } = await api.post('/newsletter', { email: email.value.trim() });
        clearErrors();
        email.value = '';
        successMsg.value = data.message;
    } catch (err) {
        handleApiError(err, 'Subscription failed.');
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="space-y-12">
        <AlertBanner :type="flashType" :message="flashMsg" @dismiss="clearFlash" />

        <section class="bg-indigo-600 text-white rounded-2xl p-8 md:p-12 text-center space-y-4">
            <h1 class="text-3xl md:text-4xl font-bold">Discover Your Next Favorite Read</h1>
            <p class="text-indigo-100 max-w-2xl mx-auto">
                CraveBooks connects independent authors with passionate readers through curated book promotions and daily deals.
            </p>
            <div class="pt-2 flex justify-center gap-3">
                <RouterLink to="/books" class="bg-white text-indigo-700 font-semibold px-5 py-2.5 rounded-lg hover:bg-indigo-50">
                    Browse Books
                </RouterLink>
                <RouterLink to="/register" class="bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-indigo-400">
                    Promote Your Book
                </RouterLink>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900">Featured Books</h2>
                <RouterLink to="/books" class="text-sm font-medium text-indigo-600 hover:underline">View all &rarr;</RouterLink>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <BookCard v-for="book in featuredBooks" :key="book.id" :book="book" />
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-8 max-w-2xl mx-auto space-y-4">
            <h2 class="text-xl font-bold text-slate-900">Join Our Reader Newsletter</h2>
            <p class="text-sm text-slate-600">Get weekly hand-picked book deals delivered straight to your inbox.</p>
            <AlertBanner type="success" :message="successMsg" @dismiss="successMsg = ''" />
            <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />
            <form @submit.prevent="subscribe" novalidate class="flex flex-col sm:flex-row gap-3 items-start">
                <div class="flex-1 w-full">
                    <BaseInput
                        v-model="email"
                        type="email"
                        placeholder="you@example.com"
                        :error="errors.email"
                    />
                </div>
                <BaseButton type="submit" :loading="submitting">Subscribe</BaseButton>
            </form>
        </section>
    </div>
</template>