<script setup>
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

function isActive(path, exact = false) {
    if (exact) {
        return route.path === path;
    }
    return route.path === path || route.path.startsWith(`${path}/`);
}

function navLinkClass(path, exact = false) {
    return isActive(path, exact) ? 'px-2.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 font-semibold transition' : 'px-2.5 py-1.5 rounded-lg text-slate-700 hover:text-indigo-600 hover:bg-slate-50 transition';
}

async function handleLogout() {
    await auth.logout();
    router.push({ name: 'home' });
}
</script>

<template>
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
            <RouterLink to="/" class="text-xl font-bold text-indigo-600">CraveBooks</RouterLink>

            <nav class="flex items-center gap-2 text-sm font-medium flex-wrap">
                <RouterLink to="/" :class="navLinkClass('/', true)"
                    :aria-current="isActive('/', true) ? 'page' : undefined">
                    Home
                </RouterLink>
                <RouterLink to="/books" :class="navLinkClass('/books')"
                    :aria-current="isActive('/books') ? 'page' : undefined">
                    Books
                </RouterLink>
                <RouterLink to="/contact" :class="navLinkClass('/contact')"
                    :aria-current="isActive('/contact') ? 'page' : undefined">
                    Contact
                </RouterLink>

                <template v-if="auth.isAuthor">
                    <span class="text-slate-300 px-1">|</span>
                    <RouterLink to="/author/books" :class="navLinkClass('/author/books')"
                        :aria-current="isActive('/author/books') ? 'page' : undefined">
                        My Books
                    </RouterLink>
                    <RouterLink to="/author/promotions" :class="navLinkClass('/author/promotions')"
                        :aria-current="isActive('/author/promotions') ? 'page' : undefined">
                        Promotions
                    </RouterLink>
                    <RouterLink to="/author/my-promotions" :class="navLinkClass('/author/my-promotions')"
                        :aria-current="isActive('/author/my-promotions') ? 'page' : undefined">
                        My Promotions
                    </RouterLink>
                </template>

                <template v-if="auth.isAdmin">
                    <span class="text-slate-300 px-1">|</span>
                    <RouterLink to="/admin/authors" :class="navLinkClass('/admin/authors')"
                        :aria-current="isActive('/admin/authors') ? 'page' : undefined">
                        Authors
                    </RouterLink>
                    <RouterLink to="/admin/orders" :class="navLinkClass('/admin/orders')"
                        :aria-current="isActive('/admin/orders') ? 'page' : undefined">
                        Orders
                    </RouterLink>
                    <RouterLink to="/admin/inquiries" :class="navLinkClass('/admin/inquiries')"
                        :aria-current="isActive('/admin/inquiries') ? 'page' : undefined">
                        Inquiries
                    </RouterLink>
                    <RouterLink to="/admin/subscribers" :class="navLinkClass('/admin/subscribers')"
                        :aria-current="isActive('/admin/subscribers') ? 'page' : undefined">
                        Subscribers
                    </RouterLink>
                </template>
            </nav>

            <div class="flex items-center gap-3 text-sm">
                <template v-if="auth.isAuthenticated">
                    <span class="text-slate-500 hidden sm:inline">{{ auth.user?.name }}</span>
                    <button @click="handleLogout" class="text-red-600 hover:underline font-medium cursor-pointer">
                        Logout
                    </button>
                </template>
                <template v-else>
                    <RouterLink to="/login" :class="navLinkClass('/login')"
                        :aria-current="isActive('/login') ? 'page' : undefined">
                        Login
                    </RouterLink>
                    <RouterLink to="/register" class="text-white px-3 py-1.5 rounded-lg font-medium transition"
                        :class="isActive('/register') ? 'bg-indigo-700 ring-2 ring-indigo-300 ring-offset-1' : 'bg-indigo-600 hover:bg-indigo-700'"
                        :aria-current="isActive('/register') ? 'page' : undefined">
                        Author Sign Up
                    </RouterLink>
                </template>
            </div>
        </div>
    </header>
</template>