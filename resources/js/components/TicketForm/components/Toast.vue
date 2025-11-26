<template>
    <transition name="toast">
        <div v-if="show" :class="['toast', `toast-${type}`]">
            <div class="toast-content">
                <div class="toast-icon">
                    <svg v-if="type === 'success'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg v-else-if="type === 'error'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="toast-message">
                    <p class="toast-title">{{ title }}</p>
                    <p v-if="message" class="toast-text">{{ message }}</p>
                </div>
                <button @click="close" class="toast-close" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </transition>
</template>

<script>
export default {
    name: 'Toast',
    props: {
        message: {
            type: String,
            default: '',
        },
        type: {
            type: String,
            default: 'success',
            validator: (value) => ['success', 'error', 'info'].includes(value),
        },
        title: {
            type: String,
            default: '',
        },
        duration: {
            type: Number,
            default: 5000,
        },
    },
    data() {
        return {
            show: false,
            timer: null,
        };
    },
    mounted() {
        this.show = true;
        if (this.duration > 0) {
            this.timer = setTimeout(() => {
                this.close();
            }, this.duration);
        }
    },
    beforeUnmount() {
        if (this.timer) {
            clearTimeout(this.timer);
        }
    },
    methods: {
        close() {
            this.show = false;
            if (this.timer) {
                clearTimeout(this.timer);
            }
            this.$emit('close');
        },
    },
};
</script>

<style scoped src="../styles/toast.css"></style>

