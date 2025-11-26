<template>
    <div class="form-group">
        <label :for="id" class="form-label">
            {{ label }}
            <span v-if="required" class="required">*</span>
            <span v-else-if="optional" class="optional">(Optional)</span>
        </label>
        <input
            :type="type"
            :id="id"
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
            :class="['form-input', { 'input-error': error }]"
            :placeholder="placeholder"
            :required="required"
        />
        <transition name="fade">
            <p v-if="error" class="error-message">{{ error }}</p>
        </transition>
    </div>
</template>

<script>
export default {
    name: 'FormInput',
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
        type: {
            type: String,
            default: 'text',
        },
        placeholder: {
            type: String,
            default: '',
        },
        required: {
            type: Boolean,
            default: false,
        },
        optional: {
            type: Boolean,
            default: false,
        },
        error: {
            type: String,
            default: '',
        },
    },
    emits: ['update:modelValue'],
};
</script>

<style scoped src="../styles/components.css"></style>

