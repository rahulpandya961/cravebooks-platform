import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

import HomeView from '../views/HomeView.vue';
import BooksView from '../views/BooksView.vue';
import BookDetailView from '../views/BookDetailView.vue';
import ContactView from '../views/ContactView.vue';
import LoginView from '../views/LoginView.vue';
import RegisterView from '../views/RegisterView.vue';

import BooksManageView from '../views/author/BooksManageView.vue';
import PromotionsView from '../views/author/PromotionsView.vue';
import MyPromotionsView from '../views/author/MyPromotionsView.vue';

import AuthorsView from '../views/admin/AuthorsView.vue';
import OrdersView from '../views/admin/OrdersView.vue';
import InquiriesView from '../views/admin/InquiriesView.vue';
import SubscribersView from '../views/admin/SubscribersView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/books', name: 'books', component: BooksView },
    { path: '/books/:id', name: 'book-detail', component: BookDetailView },
    { path: '/contact', name: 'contact', component: ContactView },
    { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
    { path: '/register', name: 'register', component: RegisterView, meta: { guestOnly: true } },

    // Author routes
    { path: '/author/books', name: 'author-books', component: BooksManageView, meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/promotions', name: 'author-promotions', component: PromotionsView, meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/my-promotions', name: 'author-my-promotions', component: MyPromotionsView, meta: { requiresAuth: true, role: 'author' } },

    // Admin routes
    { path: '/admin/authors', name: 'admin-authors', component: AuthorsView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/orders', name: 'admin-orders', component: OrdersView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/inquiries', name: 'admin-inquiries', component: InquiriesView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/subscribers', name: 'admin-subscribers', component: SubscribersView, meta: { requiresAuth: true, role: 'admin' } },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to) => {
    const auth = useAuthStore();

    if (to.meta.guestOnly && auth.isAuthenticated) {
        return auth.isAdmin ? { name: 'admin-authors' } : { name: 'author-books' };
    }

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login' };
    }

    if (to.meta.role && auth.user?.role !== to.meta.role) {
        return auth.isAdmin ? { name: 'admin-authors' } : { name: 'author-books' };
    }
});

export default router;