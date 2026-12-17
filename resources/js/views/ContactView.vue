<script setup>
import { ref, reactive } from 'vue';
import api from '../services/api';
import { useFormErrors } from '../composables/useFormErrors';
import BaseInput from '../components/BaseInput.vue';
import BaseButton from '../components/BaseButton.vue';
import AlertBanner from '../components/AlertBanner.vue';

const form = reactive({
    name: '',
    email: '',
    subject: '',
    message: '',
});
const { errors, errorMsg, clearErrors, validate, handleApiError } = useFormErrors(form, [], {
    name: (v) => (!String(v ?? '').trim() ? 'Name is required.' : ''),
    email: (v) =>
        !String(v ?? '').trim()
            ? 'Email is required.'
            : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v))
                ? 'Valid email is required.'
                : '',
    subject: (v) => (!String(v ?? '').trim() ? 'Subject is required.' : ''),
    message: (v) =>
        String(v ?? '').trim().length < 10
            ? 'Message must be at least 10 characters.'
            : '',
});
const successMsg = ref('');
const loading = ref(false);

async function submit() {
    successMsg.value = '';
    if (!validate()) return;

    loading.value = true;
    try {
        // Keep your existing contact/inquiry API endpoint if different
        const { data } = await api.post('/contact', form);
        clearErrors();
        Object.assign(form, { name: '', email: '', subject: '', message: '' });
        successMsg.value = data.message || 'Your message has been sent successfully.';
    } catch (err) {
        handleApiError(err, 'Could not send your message. Please try again.');
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 space-y-5">
        <h1 class="text-2xl font-bold text-slate-900">Contact Us</h1>
        <AlertBanner type="success" :message="successMsg" @dismiss="successMsg = ''" />
        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <form @submit.prevent="submit" novalidate class="space-y-4">
            <BaseInput v-model="form.name" label="Full Name" required :error="errors.name" />
            <BaseInput v-model="form.email" label="Email" type="email" required :error="errors.email" />
            <BaseInput v-model="form.subject" label="Subject" required :error="errors.subject" />

            <div class="space-y-1">
                <label class="block text-sm font-medium text-slate-700">Message <span class="text-red-500">*</span></label>
                <textarea
                    v-model="form.message"
                    rows="4"
                    class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="errors.message ? 'border-red-500' : 'border-slate-300'"
                ></textarea>
                <p v-if="errors.message" class="text-xs text-red-600">{{ errors.message }}</p>
            </div>

            <BaseButton type="submit" :loading="loading" class="w-full">Send Message</BaseButton>
        </form>
    </div>
</template>