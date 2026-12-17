import { ref } from 'vue';

const flashMsg = ref('');
const flashType = ref('success');
let timer = null;

export function useFlash() {
    function clearFlash() {
        clearTimeout(timer);
        flashMsg.value = '';
    }

    function showFlash(message, type = 'success', duration = 4000) {
        flashMsg.value = message;
        flashType.value = type;
        clearTimeout(timer);
        if (duration > 0) {
            timer = setTimeout(clearFlash, duration);
        }
    }

    return { flashMsg, flashType, showFlash, clearFlash };
}