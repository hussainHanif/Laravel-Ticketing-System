import { ref } from 'vue';

const toasts = ref([]);

export function useToast() {
    const showToast = (message, type = 'success', title = '', duration = 5000) => {
        const id = Date.now() + Math.random();
        const toast = {
            id,
            message,
            type,
            title: title || (type === 'success' ? 'Success!' : type === 'error' ? 'Error' : 'Notice'),
            duration,
        };

        toasts.value.push(toast);

        if (duration > 0) {
            setTimeout(() => {
                removeToast(id);
            }, duration);
        }

        return id;
    };

    const removeToast = (id) => {
        const index = toasts.value.findIndex((toast) => toast.id === id);
        if (index > -1) {
            toasts.value.splice(index, 1);
        }
    };

    const success = (message, title = 'Success!', duration = 5000) => {
        return showToast(message, 'success', title, duration);
    };

    const error = (message, title = 'Error', duration = 5000) => {
        return showToast(message, 'error', title, duration);
    };

    const info = (message, title = 'Notice', duration = 5000) => {
        return showToast(message, 'info', title, duration);
    };

    return {
        toasts,
        showToast,
        removeToast,
        success,
        error,
        info,
    };
}

