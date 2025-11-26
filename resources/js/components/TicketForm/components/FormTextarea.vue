<template>
    <div class="form-group">
        <label :for="id" class="form-label">
            {{ label }}
            <span v-if="required" class="required">*</span>
        </label>
        <div class="textarea-wrapper">
            <textarea
                :id="id"
                :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)"
                :class="['form-textarea', { 'input-error': error }]"
                :placeholder="placeholder"
                :required="required"
                :minlength="minlength"
                :rows="rows"
            ></textarea>
            <div v-if="showCharCount" class="char-count">
                {{ modelValue.length }}/{{ minlength }}
            </div>
        </div>
        <transition name="fade">
            <p v-if="error" class="error-message">{{ error }}</p>
        </transition>
        <p v-if="helpText" class="help-text">{{ helpText }}</p>
    </div>
</template>

<script>
export default {
    name: 'FormTextarea',
    props: {
        id: {
            type: String,
            required: true,
        },
        label: {
            type: String,
            required: true,
        },
        modelValue: {
            type: String,
            default: '',
        },
        placeholder: {
            type: String,
            default: '',
        },
        required: {
            type: Boolean,
            default: false,
        },
        error: {
            type: String,
            default: '',
        },
        helpText: {
            type: String,
            default: '',
        },
        minlength: {
            type: Number,
            default: 0,
        },
        rows: {
            type: Number,
            default: 5,
        },
        showCharCount: {
            type: Boolean,
            default: false,
        },
    },
    emits: ['update:modelValue'],
};
</script>

<style scoped src="../styles/components.css"></style>

