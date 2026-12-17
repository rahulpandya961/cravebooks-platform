<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../../services/api';
import { useFormErrors } from '../../composables/useFormErrors';
import BaseButton from '../../components/BaseButton.vue';
import AlertBanner from '../../components/AlertBanner.vue';

const router = useRouter();

const plans = ref([]);
const books = ref([]);
const step = ref('select');
const submitting = ref(false);

const now = new Date();
const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

const form = reactive({
    promotion_plan_id: null,
    book_id: '',
    promotion_date: '',
});

const { errors, errorMsg, validate, handleApiError } = useFormErrors(
    form,
    [],
    {
        promotion_plan_id: (v) => (!v ? 'Please select a promotion plan.' : ''),
        book_id: (v) => (!v ? 'Please select a book.' : ''),
        promotion_date: (v) => {
            const value = String(v ?? '').trim();
            if (!value) return 'Please select a promotion date.';
            if (value < today) return 'Promotion date cannot be in the past.';
            return '';
        },
    }
);

const selectedPlan = computed(() => plans.value.find((p) => p.id === form.promotion_plan_id));
const selectedBook = computed(() => books.value.find((b) => b.id === Number(form.book_id)));

onMounted(async () => {
    const [plansRes, booksRes] = await Promise.all([
        api.get('/author/promotion-plans'),
        api.get('/author/books', { params: { all: 1 } }),
    ]);
    plans.value = plansRes.data.data;
    books.value = booksRes.data.data;
});

function goToCheckout() {
    errorMsg.value = '';
    if (!validate()) return;
    step.value = 'checkout';
}

async function confirmDummyBooking() {
    errorMsg.value = '';
    submitting.value = true;
    try {
        await api.post('/author/promotions', {
            promotion_plan_id: form.promotion_plan_id,
            book_id: form.book_id,
            promotion_date: form.promotion_date,
        });
        router.push({ name: 'author-my-promotions' });
    } catch (err) {
        const apiErrors = err.response?.data?.errors;
        handleApiError(err, 'Could not complete booking.');
        if (apiErrors?.promotion_plan_id || apiErrors?.book_id || apiErrors?.promotion_date) {
            step.value = 'select';
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-slate-900">Book a Promotion</h1>
        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <form v-if="step === 'select'" @submit.prevent="goToCheckout" novalidate class="space-y-6">
            <div class="space-y-2">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div v-for="plan in plans" :key="plan.id" @click="form.promotion_plan_id = plan.id" class="cursor-pointer rounded-xl border p-5 bg-white transition"
                        :class=" form.promotion_plan_id === plan.id ? 'border-indigo-600 ring-2 ring-indigo-500' : errors.promotion_plan_id ? 'border-red-400 hover:border-red-500': 'border-slate-200 hover:border-indigo-300'">
                        <h3 class="font-bold text-slate-900">{{ plan.name }}</h3>
                        <p class="text-2xl font-bold text-indigo-600 mt-2">{{ plan.formatted_price }}</p>
                        <p class="text-xs text-slate-500 mt-2">{{ plan.description }}</p>
                    </div>
                </div>
                <p v-if="errors.promotion_plan_id" class="text-xs text-red-600">
                    {{ errors.promotion_plan_id }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 grid md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">
                        Choose Your Book <span class="text-red-500">*</span>
                    </label>
                    <select v-model="form.book_id" class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2" :class=" errors.book_id ? 'border-red-500 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'">
                        <option value="">-- Select a book --</option>
                        <option v-for="book in books" :key="book.id" :value="book.id">{{ book.title }}</option>
                    </select>
                    <p v-if="errors.book_id" class="text-xs text-red-600">{{ errors.book_id }}</p>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">
                        Promotion Start Date <span class="text-red-500">*</span>
                    </label>
                    <input v-model="form.promotion_date" type="date" :min="today" class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2" :class=" errors.promotion_date ? 'border-red-500 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'"/>
                    <p v-if="errors.promotion_date" class="text-xs text-red-600">{{ errors.promotion_date }}</p>
                </div>

                <div class="md:col-span-2">
                    <BaseButton type="submit">Proceed to Checkout</BaseButton>
                </div>
            </div>
        </form>

        <div v-else class="max-w-lg mx-auto bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            <h2 class="text-xl font-bold text-slate-900">Checkout Summary</h2>
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="py-3 flex justify-between">
                    <dt class="text-slate-500">Promotion Plan</dt>
                    <dd class="font-semibold text-slate-900">{{ selectedPlan?.name }}</dd>
                </div>
                <div class="py-3 flex justify-between">
                    <dt class="text-slate-500">Book</dt>
                    <dd class="font-semibold text-slate-900">{{ selectedBook?.title }}</dd>
                </div>
                <div class="py-3 flex justify-between">
                    <dt class="text-slate-500">Promotion Date</dt>
                    <dd class="font-semibold text-slate-900">{{ form.promotion_date }}</dd>
                </div>
                <div class="py-3 flex justify-between text-base">
                    <dt class="font-bold text-slate-900">Total</dt>
                    <dd class="font-bold text-indigo-600">{{ selectedPlan?.formatted_price }}</dd>
                </div>
            </dl>
            <div class="flex gap-3">
                <BaseButton @click="confirmDummyBooking" :loading="submitting" class="flex-1">
                    Confirm (Dummy Payment)
                </BaseButton>
                <BaseButton variant="secondary" @click="step = 'select'" :disabled="submitting">
                    Back
                </BaseButton>
            </div>
        </div>
    </div>
</template>