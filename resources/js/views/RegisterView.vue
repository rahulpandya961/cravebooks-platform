<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useFormErrors } from '../composables/useFormErrors';
import { useFlash } from '../composables/useFlash';
import BaseInput from '../components/BaseInput.vue';
import BaseButton from '../components/BaseButton.vue';
import AlertBanner from '../components/AlertBanner.vue';

const auth = useAuthStore();
const router = useRouter();
const { showFlash } = useFlash();

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});
const { errors, errorMsg, validate, handleApiError } = useFormErrors(form, [], {
    name: (v) => (!String(v ?? '').trim() ? 'Name is required.' : ''),
    email: (v) =>
        !String(v ?? '').trim()
            ? 'Email is required.'
            : !String(v).includes('@')
                ? 'Valid email is required.'
                : '',
    password: (v) =>
        String(v ?? '').length < 8 ? 'Password must be at least 8 characters.' : '',
    password_confirmation: (v, f) =>
        v !== f.password ? 'Passwords do not match.' : '',
});
const loading = ref(false);

async function submit() {
    if (!validate()) return;

    loading.value = true;
    try {
        await auth.register(form);
        showFlash('Author registered successfully!');
        router.push('/');
    } catch (err) {
        handleApiError(err, 'Registration failed. Please try again.');
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 p-8 space-y-5">
        <h1 class="text-2xl font-bold text-slate-900">Author Registration</h1>
        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <form @submit.prevent="submit" novalidate class="space-y-4">
            <BaseInput v-model="form.name" label="Full Name" required :error="errors.name" />
            <BaseInput v-model="form.email" label="Email" type="email" required :error="errors.email" />
            <BaseInput v-model="form.password" label="Password" type="password" required :error="errors.password" />
            <BaseInput v-model="form.password_confirmation" label="Confirm Password" type="password" required :error="errors.password_confirmation" />
            <BaseButton type="submit" :loading="loading" class="w-full">Register as Author</BaseButton>
        </form>

        <p class="text-sm text-center text-slate-600">
            Already have an account? <RouterLink to="/login" class="text-indigo-600 font-medium hover:underline">Sign in</RouterLink>
        </p>
    </div>
</template>