<template>
    <div class="form-group">
        <label :for="id" class="form-label">
            {{ label }}
            <span v-if="required" class="required">*</span>
        </label>
        <select
            :id="id"
            :value="modelValue"
            @change="$emit('update:modelValue', $event.target.value)"
            :class="['form-input', 'form-select', { 'input-error': error }]"
            :required="required"
        >
            <option value="">{{ placeholder }}</option>
            <option v-for="option in options" :key="option.value" :value="option.value">
                {{ option.label }}
            </option>
        </select>
        <transition name="fade">
            <p v-if="error" class="error-message">{{ error }}</p>
        </transition>
    </div>
</template>

<script>
export default {
    name: 'FormSelect',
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
            type: [String, Number],
            default: '',
        },
        options: {
            type: Array,
            required: true,
            validator: (options) => {
                return options.every(opt => opt.hasOwnProperty('value') && opt.hasOwnProperty('label'));
            },
        },
        placeholder: {
            type: String,
            default: 'Please select...',
        },
        required: {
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

