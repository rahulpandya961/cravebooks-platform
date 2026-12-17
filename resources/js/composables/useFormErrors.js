import { reactive, ref, isRef, watch, nextTick } from 'vue';

export function useFormErrors(sources, extraKeys = [], rules = {}) {
    const errors = reactive({});
    const errorMsg = ref('');
    const touched = new Set();
    let isClearing = false;
    let clearToken = 0;

    const target = isRef(sources) ? sources.value : sources;
    const keys = Object.keys(target);
    const knownKeys = [...keys, ...extraKeys];

    const getValue = (key) => {
        const value = isRef(sources) ? sources.value[key] : sources[key];
        return isRef(value) ? value.value : value;
    };

    const runRule = (key) => {
        const rule = rules[key];
        if (!rule) return true;
        const message = rule(getValue(key), target);
        if (message) {
            errors[key] = message;
            return false;
        }
        delete errors[key];
        return true;
    };

    const clearField = (key) => {
        if (isClearing) return;
        errorMsg.value = '';

        if (rules[key]) {
            touched.add(key);
            runRule(key);
        } else {
            delete errors[key];
        }

        const paired = key.endsWith('_confirmation')
            ? key.slice(0, -'_confirmation'.length)
            : `${key}_confirmation`;

        if (touched.has(paired) && rules[paired]) {
            runRule(paired);
        } else {
            delete errors[paired];
        }
    };

    const clearErrors = () => {
        touched.clear();
        Object.keys(errors).forEach((key) => delete errors[key]);
        errorMsg.value = '';
        isClearing = true;
        const token = ++clearToken;
        nextTick(() => {
            if (token === clearToken) isClearing = false;
        });
    };

    const validate = () => {
        isClearing = false;
        ++clearToken;
        Object.keys(errors).forEach((key) => delete errors[key]);
        errorMsg.value = '';
        let valid = true;
        Object.keys(rules).forEach((key) => {
            touched.add(key);
            if (!runRule(key)) valid = false;
        });
        return valid;
    };

    keys.forEach((key) => {
        const value = target[key];
        const source = isRef(value)
            ? value
            : () => (isRef(sources) ? sources.value[key] : sources[key]);

        watch(source, () => clearField(key), { flush: 'sync' });
    });

    const handleApiError = (err, fallback = 'Something went wrong. Please try again.') => {
        Object.keys(errors).forEach((key) => delete errors[key]);
        errorMsg.value = '';
        const apiErrors = err.response?.data?.errors || {};

        Object.entries(apiErrors).forEach(([key, messages]) => {
            errors[key] = Array.isArray(messages) ? messages[0] : messages;
        });

        const hasMapped = knownKeys.some((key) => Boolean(errors[key]));
        if (!hasMapped) {
            errorMsg.value = err.response?.data?.message || fallback;
        }
    };

    return { errors, errorMsg, clearField, clearErrors, validate, handleApiError };
}