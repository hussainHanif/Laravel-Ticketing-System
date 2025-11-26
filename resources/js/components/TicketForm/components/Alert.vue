<template>
    <transition name="slide-up">
        <div v-if="message" :class="['alert', `alert-${type}`]">
            <div class="alert-content">
                <p class="alert-title">{{ computedTitle }}</p>
                <p class="alert-message">{{ message }}</p>
            </div>
        </div>
    </transition>
</template>

<script>
export default {
    name: 'Alert',
    props: {
        message: {
            type: String,
            default: '',
        },
        type: {
            type: String,
            default: 'success',
            validator: (value) => ['success', 'error', 'warning', 'info'].includes(value),
        },
        title: {
            type: String,
            default: '',
        },
    },
    computed: {
        computedTitle() {
            if (this.title) return this.title;
            return this.type === 'success' ? 'Success!' : this.type === 'error' ? 'Error' : 'Notice';
        },
    },
};
</script>

<style scoped src="../styles/components.css"></style>

