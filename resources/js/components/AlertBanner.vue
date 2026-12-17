<script setup>
import { watch, onBeforeUnmount } from 'vue';

const props = defineProps({
    type: { type: String, default: 'success' },
    message: { type: String, default: '' },
});

const emit = defineEmits(['dismiss']);
let timer = null;

watch(
    () => props.message,
    (val) => {
        clearTimeout(timer);
        if (val && props.type === 'success') {
            timer = setTimeout(() => emit('dismiss'), 4000);
        }
    },
    { immediate: true }
);

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <div v-if="message" class="rounded-lg px-4 py-3 text-sm font-medium border" :class="type === 'error' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'">
        {{ message }}
    </div>
</template>