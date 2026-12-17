<script setup>
defineProps({
    label: String,
    modelValue: [String, Number],
    type: { type: String, default: 'text' },
    placeholder: { type: String, default: '' },
    error: { type: String, default: '' },
    required: { type: Boolean, default: false },
    min: [String, Number],
    step: [String, Number],
});

defineEmits(['update:modelValue']);
</script>

<template>
    <div class="space-y-1">
        <label v-if="label" class="block text-sm font-medium text-slate-700">
            {{ label }} <span v-if="required" class="text-red-500">*</span>
        </label>
        <input :type="type" :value="modelValue" :placeholder="placeholder" :min="min"
            :step="step" @input="$emit('update:modelValue', $event.target.value)"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" :class="error ? 'border-red-500' : 'border-slate-300'"
        />
        <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
    </div>
</template>