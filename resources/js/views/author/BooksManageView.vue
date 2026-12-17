<script setup>
import { ref, reactive, onMounted } from 'vue';
import Swal from 'sweetalert2';
import api from '../../services/api';
import { useFormErrors } from '../../composables/useFormErrors';
import BaseInput from '../../components/BaseInput.vue';
import BaseButton from '../../components/BaseButton.vue';
import AlertBanner from '../../components/AlertBanner.vue';
import BasePagination from '../../components/BasePagination.vue';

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
const listErrorMsg = ref('');
const listSection = ref(null);

const editingId = ref(null);
const coverFile = ref(null);
const fileInput = ref(null);
const form = reactive({ title: '', description: '', price: '' });
const { errors, errorMsg, clearField, clearErrors, validate, handleApiError } = useFormErrors(
    form,
    ['cover_image'],
    {
        title: (v) => (!String(v ?? '').trim() ? 'Title is required.' : ''),
        price: (v) => String(v ?? '').trim() === '' || Number(v) < 0 || Number.isNaN(Number(v)) ? 'Valid price is required.' : '',
        description: (v) => String(v ?? '').trim().length < 10 ? 'Description must be at least 10 characters.' : '',
    }
);
const alertMsg = ref('');
const listAlertMsg = ref('');
const saving = ref(false);

const clearCoverInput = () => {
    coverFile.value = null;
    if (fileInput.value) fileInput.value.value = '';
};

async function loadBooks(page = 1, isPageChange = false) {
    if ( loading.value || page < 1 || page > meta.value.last_page || (isPageChange && page === meta.value.current_page)) {
        return;
    }

    if (isPageChange) {
        listAlertMsg.value = '';
    }

    loading.value = true;
    listErrorMsg.value = '';
    try {
        const { data } = await api.get('/author/books', { params: { page } });
        books.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            listSection.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (err) {
        listErrorMsg.value = err.response?.data?.message || 'Could not load your books.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadBooks(1));

function onFileChange(e) {
    coverFile.value = e.target.files?.[0] || null;
    clearField('cover_image');
}

function startEdit(book) {
    clearErrors();
    alertMsg.value = '';
    listAlertMsg.value = '';
    editingId.value = book.id;
    Object.assign(form, {
        title: book.title,
        description: book.description,
        price: book.price,
    });
    clearCoverInput();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    editingId.value = null;
    clearErrors();
    Object.assign(form, { title: '', description: '', price: '' });
    clearCoverInput();
}

async function saveBook() {
    alertMsg.value = '';
    listAlertMsg.value = '';
    if (!validate()) return;

    const isEditing = Boolean(editingId.value);
    const targetPage = isEditing ? meta.value.current_page : 1;

    const fd = new FormData();
    Object.entries(form).forEach(([key, value]) => fd.append(key, value));
    if (coverFile.value) fd.append('cover_image', coverFile.value);
    if (isEditing) fd.append('_method', 'PUT');

    const url = isEditing ? `/author/books/${editingId.value}` : '/author/books';

    saving.value = true;
    try {
        const { data } = await api.post(url, fd);
        alertMsg.value = data.message;
        resetForm();
        await loadBooks(targetPage);
    } catch (err) {
        handleApiError(err, 'Unable to save this book. Please try again.');
    } finally {
        saving.value = false;
    }
}

async function deleteBook(book) {
    const { isConfirmed } = await Swal.fire({
        title: 'Delete this book?',
        text: `"${book.title}" will be permanently removed.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Delete',
        reverseButtons: true,
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading(),
        preConfirm: async () => {
            try {
                await api.delete(`/author/books/${book.id}`);
            } catch (err) {
                Swal.showValidationMessage(
                    err.response?.data?.message || 'Failed to delete this book.'
                );
                return false;
            }
        },
    });

    if (!isConfirmed) return;

    if (editingId.value === book.id) resetForm();
    const targetPage =
        books.value.length === 1 && meta.value.current_page > 1
            ? meta.value.current_page - 1
            : meta.value.current_page;

    alertMsg.value = '';
    await loadBooks(targetPage);
    listAlertMsg.value = 'Book deleted successfully.';
}
</script>

<template>
    <div class="space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h1 class="text-xl font-bold text-slate-900">
                {{ editingId ? 'Edit Book' : 'Add New Book' }}
            </h1>
            <AlertBanner type="success" :message="alertMsg" @dismiss="alertMsg = ''" />
            <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />

            <form @submit.prevent="saveBook" novalidate class="grid md:grid-cols-2 gap-4">
                <BaseInput v-model="form.title" label="Title" required :error="errors.title"/>
                <BaseInput v-model="form.price" label="Price ($)" type="number" step="0.01" min="0" required :error="errors.price"/>

                <div class="md:col-span-2 space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Description <span class="text-red-500">*</span></label>
                    <textarea v-model="form.description" rows="3" class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" :class="errors.description ? 'border-red-500' : 'border-slate-300'"></textarea>
                    <p v-if="errors.description" class="text-xs text-red-600">{{ errors.description }}</p>
                </div>

                <div class="md:col-span-2 space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Cover Image (optional)</label>
                    <input ref="fileInput" type="file" accept="image/*" @change="onFileChange" class="text-sm text-slate-600" />
                    <p v-if="errors.cover_image" class="text-xs text-red-600">{{ errors.cover_image }}</p>
                </div>

                <div class="md:col-span-2 flex gap-3">
                    <BaseButton type="submit" :loading="saving">
                        {{ editingId ? 'Update Book' : 'Create Book' }}
                    </BaseButton>
                    <BaseButton v-if="editingId" type="button" variant="secondary" @click="resetForm">Cancel</BaseButton>
                </div>
            </form>
        </div>

        <div ref="listSection" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">My Books</h2>
                <p v-if="meta.total > 0" class="text-sm text-slate-500 mt-0.5">
                    Showing {{ meta.from ?? 0 }}–{{ meta.to ?? books.length }} of {{ meta.total }} books
                </p>
            </div>
            <AlertBanner type="success" :message="listAlertMsg" @dismiss="listAlertMsg = ''" />
            <AlertBanner type="error" :message="listErrorMsg" @dismiss="listErrorMsg = ''" />

            <p v-if="loading && !books.length" class="text-sm text-slate-500 py-6 text-center">
                Loading books...
            </p>
            <div v-else-if="books.length" class="divide-y divide-slate-200 transition-opacity" :class="loading ? 'opacity-60 pointer-events-none' : ''">
                <div v-for="book in books" :key="book.id" class="py-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img :src="book.cover_url" :alt="book.title" class="w-14 h-20 object-cover rounded-md bg-slate-100" />
                        <div>
                            <h3 class="font-semibold text-slate-900">{{ book.title }}</h3>
                            <p class="text-sm text-indigo-600 font-medium">{{ book.formatted_price }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <BaseButton variant="secondary" @click="startEdit(book)">Edit</BaseButton>
                        <BaseButton variant="danger" @click="deleteBook(book)">Delete</BaseButton>
                    </div>
                </div>
            </div>
            <p v-else class="text-sm text-slate-500">You haven't added any books yet.</p>

            <BasePagination :meta="meta" :loading="loading" @change="loadBooks($event, true)" />
        </div>
    </div>
</template>