import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '../services/api';

export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem('auth_token') || null);
    const user = ref(JSON.parse(localStorage.getItem('auth_user') || 'null'));

    const isAuthenticated = computed(() => Boolean(token.value && user.value));
    const isAdmin = computed(() => user.value?.role === 'admin');
    const isAuthor = computed(() => user.value?.role === 'author');

    function setSession(newToken, newUser) {
        token.value = newToken;
        user.value = newUser;
        localStorage.setItem('auth_token', newToken);
        localStorage.setItem('auth_user', JSON.stringify(newUser));
    }

    function clearSession() {
        token.value = null;
        user.value = null;
        localStorage.removeItem('auth_token');
        localStorage.removeItem('auth_user');
    }

    async function register(payload) {
        const { data } = await api.post('/auth/register', payload);
        setSession(data.token, data.user);
        return data.user;
    }

    async function login(payload) {
        const { data } = await api.post('/auth/login', payload);
        setSession(data.token, data.user);
        return data.user;
    }

    async function fetchUser() {
        if (!token.value) return;
        try {
            const { data } = await api.get('/auth/me');
            user.value = data.user;
            localStorage.setItem('auth_user', JSON.stringify(data.user));
        } catch {
            clearSession();
        }
    }

    async function logout() {
        try {
            await api.post('/auth/logout');
        } finally {
            clearSession();
        }
    }

    return {
        token,
        user,
        isAuthenticated,
        isAdmin,
        isAuthor,
        register,
        login,
        fetchUser,
        logout,
    };
});