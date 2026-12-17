<script setup>
import { ref, reactive, watch } from 'vue';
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

const form = reactive({ email: '', password: '' });
const { errors, errorMsg, validate, handleApiError } = useFormErrors(form, [], {
    email: (v) =>
        !String(v ?? '').trim()
            ? 'Email is required.'
            : !String(v).includes('@')
                ? 'Valid email is required.'
                : '',
    password: (v) => (!v ? 'Password is required.' : ''),
});
const loading = ref(false);

// Clear server credential errors on `email` when the user edits `password` too
watch(() => form.password, () => {
    if (errors.email && String(form.email ?? '').trim().includes('@')) {
        delete errors.email;
    }
});

async function submit() {
    if (!validate()) return;

    loading.value = true;
    try {
        const user = await auth.login(form);
        const roleLabel = user?.role === 'admin' ? 'Admin' : 'Author';
        showFlash(`${roleLabel} logged in successfully!`);
        router.push('/');
    } catch (err) {
        handleApiError(err, 'Login failed. Please check your credentials.');
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 p-8 space-y-5">
        <h1 class="text-2xl font-bold text-slate-900">Sign In</h1>
        <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

        <form @submit.prevent="submit" novalidate class="space-y-4">
            <BaseInput v-model="form.email" label="Email" type="email" required :error="errors.email" />
            <BaseInput v-model="form.password" label="Password" type="password" required :error="errors.password" />
            <BaseButton type="submit" :loading="loading" class="w-full">Login</BaseButton>
        </form>

        <p class="text-sm text-center text-slate-600">
            New author? <RouterLink to="/register" class="text-indigo-600 font-medium hover:underline">Create an account</RouterLink>
        </p>
    </div>
</template>