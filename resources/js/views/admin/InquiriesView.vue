<script setup>
import { ref, onMounted } from 'vue';
import api from '../../services/api';
import { useFormErrors } from '../../composables/useFormErrors';
import BaseButton from '../../components/BaseButton.vue';
import AlertBanner from '../../components/AlertBanner.vue';
import BasePagination from '../../components/BasePagination.vue';

const inquiries = ref([]);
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

const activeInquiry = ref(null);
const replyText = ref('');
const sending = ref(false);
const message = ref('');

const { errors, errorMsg, clearErrors, validate, handleApiError } = useFormErrors(
    { reply: replyText },
    [],
    {
        reply: (v) => {
            const length = String(v ?? '').trim().length;
            if (!length) return 'Reply message is required.';
            if (length < 5) return 'Reply must be at least 5 characters.';
            return '';
        },
    }
);

async function loadInquiries(page = 1, isPageChange = false) {
    if (loading.value || page < 1 || page > meta.value.last_page || (isPageChange && page === meta.value.current_page)) {
        return;
    }

    if (isPageChange) {
        closeReply();
        message.value = '';
    }

    loading.value = true;
    listErrorMsg.value = '';
    try {
        const { data } = await api.get('/admin/inquiries', { params: { page } });
        inquiries.value = data.data;
        if (data.meta) {
            meta.value = data.meta;
        }
        if (isPageChange) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        listErrorMsg.value = err.response?.data?.message || 'Could not load inquiries.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadInquiries(1));

function openReply(inquiry) {
    clearErrors();
    replyText.value = '';
    message.value = '';
    activeInquiry.value = inquiry;
}

function closeReply() {
    clearErrors();
    replyText.value = '';
    activeInquiry.value = null;
}

async function sendReply() {
    if (!validate()) return;

    sending.value = true;
    try {
        const { data } = await api.post(`/admin/inquiries/${activeInquiry.value.id}/reply`, {
            reply: replyText.value.trim(),
        });
        message.value = data.message;
        closeReply();
        await loadInquiries(meta.value.current_page);
    } catch (err) {
        handleApiError(err, 'Failed to send reply. Please try again.');
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Contact Inquiries</h1>
                <p v-if="meta.total > 0" class="text-sm text-slate-500 mt-0.5">
                    Showing {{ meta.from ?? 0 }}–{{ meta.to ?? inquiries.length }} of {{ meta.total }} inquiries
                </p>
            </div>

            <AlertBanner type="success" :message="message" @dismiss="message = ''" />
            <AlertBanner type="error" :message="listErrorMsg" @dismiss="listErrorMsg = ''" />

            <div class="divide-y divide-slate-200 transition-opacity" :class="loading ? 'opacity-60 pointer-events-none' : ''">
                <p v-if="loading && !inquiries.length" class="py-6 text-center text-sm text-slate-500">
                    Loading inquiries...
                </p>
                <template v-else-if="inquiries.length">
                    <div v-for="item in inquiries" :key="item.id" class="py-4 space-y-2">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <span class="font-semibold text-slate-900">{{ item.name }}</span>
                                <span class="text-sm text-slate-500 ml-2">({{ item.email }})</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize" :class="item.status === 'replied' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                            >
                                {{ item.status }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-700">{{ item.message }}</p>

                        <div v-if="item.admin_reply" class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm text-slate-600">
                            <strong>Admin Reply:</strong> {{ item.admin_reply }}
                        </div>

                        <div v-if="item.status !== 'replied'" class="pt-1">
                            <BaseButton v-if="activeInquiry?.id !== item.id" variant="secondary" @click="openReply(item)">
                                Reply
                            </BaseButton>

                            <form v-else @submit.prevent="sendReply" novalidate class="bg-indigo-50/40 rounded-xl border-2 border-indigo-500 p-4 space-y-3">
                                <h2 class="text-sm font-bold text-slate-900">
                                    Reply to {{ item.name }} ({{ item.email }})
                                </h2>
                                <AlertBanner type="error" :message="errorMsg" @dismiss="errorMsg = ''" />
                                <div class="space-y-1">
                                    <textarea v-model="replyText" rows="4" placeholder="Type your reply..." class="w-full rounded-lg border bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" :class="errors.reply ? 'border-red-500' : 'border-slate-300'"></textarea>
                                    <p v-if="errors.reply" class="text-xs text-red-600">{{ errors.reply }}</p>
                                </div>
                                <div class="flex gap-3">
                                    <BaseButton type="submit" :loading="sending">Send Email Reply</BaseButton>
                                    <BaseButton type="button" variant="secondary" @click="closeReply">Cancel</BaseButton>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
                <p v-else class="py-6 text-center text-sm text-slate-500">No inquiries yet.</p>
            </div>
            <BasePagination :meta="meta" :loading="loading" @change="loadInquiries($event, true)" />
        </div>
    </div>
</template>