<script setup>
import { computed } from 'vue';

const props = defineProps({
    meta: {
        type: Object,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['change']);

const pages = computed(() => {
    const current = props.meta.current_page || 1;
    const last = props.meta.last_page || 1;

    if (last <= 7) {
        return Array.from({ length: last }, (_, i) => i + 1);
    }

    const result = [1];
    const start = Math.max(2, current - 1);
    const end = Math.min(last - 1, current + 1);

    if (start > 2) result.push('...');
    for (let i = start; i <= end; i++) {
        result.push(i);
    }
    if (end < last - 1) result.push('...');
    result.push(last);

    return result;
});

function changePage(page) {
    if (
        props.loading ||
        typeof page !== 'number' ||
        page < 1 ||
        page > props.meta.last_page ||
        page === props.meta.current_page
    ) {
        return;
    }

    emit('change', page);
}
</script>

<template>
    <nav
        v-if="meta.last_page > 1"
        aria-label="Pagination"
        class="flex flex-wrap items-center justify-center gap-2 pt-2"
    >
        <button
            type="button"
            @click="changePage(meta.current_page - 1)"
            :disabled="loading || meta.current_page <= 1"
            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
        >
            Previous
        </button>

        <template v-for="(page, index) in pages" :key="`${page}-${index}`">
            <span
                v-if="page === '...'"
                class="px-2 text-sm text-slate-400 select-none"
                aria-hidden="true"
            >
                ...
            </span>

            <button
                v-else
                type="button"
                @click="changePage(page)"
                :disabled="loading"
                :aria-current="page === meta.current_page ? 'page' : undefined"
                class="min-w-[2.25rem] px-3 py-1.5 rounded-lg border text-sm font-medium transition disabled:cursor-not-allowed"
                :class="
                    page === meta.current_page
                        ? 'bg-indigo-600 border-indigo-600 text-white'
                        : 'bg-white border-slate-300 text-slate-700 hover:bg-slate-50 disabled:opacity-60'
                "
            >
                {{ page }}
            </button>
        </template>

        <button
            type="button"
            @click="changePage(meta.current_page + 1)"
            :disabled="loading || meta.current_page >= meta.last_page"
            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
        >
            Next
        </button>
    </nav>
</template>