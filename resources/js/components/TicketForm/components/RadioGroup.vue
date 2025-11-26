<template>
    <div class="form-group">
        <label class="form-label">
            {{ label }}
            <span v-if="required" class="required">*</span>
        </label>
        <div class="radio-group">
            <label
                v-for="option in options"
                :key="option.value"
                class="radio-option"
                :class="{ 'radio-selected': modelValue === option.value }"
            >
                <input
                    type="radio"
                    :value="option.value"
                    :checked="modelValue === option.value"
                    @change="handleChange($event, option.value)"
                    class="radio-input"
                    :required="required"
                />
                <span class="radio-label">{{ option.label }}</span>
            </label>
        </div>
        <transition name="fade">
            <p v-if="error" class="error-message">{{ error }}</p>
        </transition>
    </div>
</template>

<script>
export default {
    name: 'RadioGroup',
    props: {
        label: {
            type: String,
            required: true,
        },
        modelValue: {
            type: String,
            default: '',
        },
        options: {
            type: Array,
            required: true,
            validator: (options) => {
                return options.every(opt => opt.hasOwnProperty('value') && opt.hasOwnProperty('label'));
            },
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
    emits: ['update:modelValue', 'change'],
    methods: {
        handleChange(event, value) {
            this.$emit('update:modelValue', value);
            this.$emit('change', value);
        },
    },
};
</script>

<style scoped src="../styles/components.css"></style>

