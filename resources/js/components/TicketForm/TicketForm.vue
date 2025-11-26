<template>
    <div class="ticket-form-wrapper">
        <div class="ticket-form-container">
            <!-- Header Section -->
            <header class="form-header">
                <h1 class="form-title">Create Support Ticket</h1>
                <p class="form-subtitle">Fill out the form below and we'll get back to you as soon as possible</p>
            </header>
            
            <!-- Toast Container -->
            <div class="toast-container">
                <Toast
                    v-for="toast in toasts"
                    :key="toast.id"
                    :message="toast.message"
                    :type="toast.type"
                    :title="toast.title"
                    :duration="toast.duration"
                    @close="removeToast(toast.id)"
                />
            </div>

            <form @submit.prevent="submitForm" class="ticket-form">
                <!-- User Name -->
                <FormInput
                    id="user_name"
                    label="Your Name"
                    v-model="form.user_name"
                    placeholder="Enter your full name"
                    :required="true"
                    :error="errors.user_name"
                />

                <!-- User Email -->
                <FormInput
                    id="user_email"
                    label="Your Email"
                    type="email"
                    v-model="form.user_email"
                    placeholder="your.email@example.com"
                    :required="true"
                    :error="errors.user_email"
                />

                <!-- Ticket Type Selection -->
                <RadioGroup
                    label="Ticket Related To"
                    v-model="form.ticketable_type"
                    :options="ticketTypeOptions"
                    :required="true"
                    :error="errors.ticketable_type"
                    @change="handleTicketTypeChange"
                />

                <!-- Dynamic Dropdown -->
                <transition name="slide">
                    <FormSelect
                        v-if="form.ticketable_type"
                        id="ticketable_id"
                        :label="`Select ${form.ticketable_type === projectType ? 'Project' : 'Donation'}`"
                        v-model="form.ticketable_id"
                        :options="selectOptions"
                        :required="true"
                        :error="errors.ticketable_id"
                    />
                </transition>

                <!-- Message -->
                <FormTextarea
                    id="message"
                    label="Message"
                    v-model="form.message"
                    placeholder="Please describe your issue or question in detail..."
                    :required="true"
                    :minlength="10"
                    :show-char-count="true"
                    help-text="Minimum 10 characters required"
                    :error="errors.message"
                />

                <!-- Image Upload -->
                <FileUpload
                    id="images"
                    label="Attach Images"
                    v-model="selectedImages"
                    :optional="true"
                    :error="errors.images"
                />

                <!-- Submit Button -->
                <div class="form-group">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="submit-button"
                    >
                        <span v-if="loading" class="button-content">
                            <span class="spinner"></span>
                            Submitting...
                        </span>
                        <span v-else class="button-content">
                            Submit Ticket
                        </span>
                    </button>
                </div>

                <!-- Error Message -->
                <Alert
                    :message="errorMessage"
                    type="error"
                    title="Error"
                />
            </form>
        </div>
    </div>
</template>

<script>
import { computed, onMounted } from 'vue';
import { useTicketForm } from './composables/useTicketForm';
import { useToast } from './composables/useToast';
import FormInput from './components/FormInput.vue';
import FormTextarea from './components/FormTextarea.vue';
import FormSelect from './components/FormSelect.vue';
import RadioGroup from './components/RadioGroup.vue';
import FileUpload from './components/FileUpload.vue';
import Alert from './components/Alert.vue';
import Toast from './components/Toast.vue';

export default {
    name: 'TicketForm',
    components: {
        FormInput,
        FormTextarea,
        FormSelect,
        RadioGroup,
        FileUpload,
        Alert,
        Toast,
    },
    setup() {
        const {
            form,
            errors,
            items,
            selectedImages,
            loading,
            successMessage,
            errorMessage,
            projectType,
            donationType,
            loadItems,
            submitForm,
        } = useTicketForm();

        const { toasts, removeToast, success: showSuccess } = useToast();

        const ticketTypeOptions = [
            { value: projectType, label: 'Project' },
            { value: donationType, label: 'Donation' },
        ];

        const selectOptions = computed(() => {
            if (!items.value.length) return [];
            
            return items.value.map(item => ({
                value: item.id,
                label: form.ticketable_type === projectType
                    ? item.name
                    : `$${parseFloat(item.amount).toLocaleString()} - ${item.donor_name}`,
            }));
        });

        const handleTicketTypeChange = (value) => {
            const type = value === projectType ? 'project' : 'donation';
            loadItems(type);
        };

        // Override submitForm to show toast on success
        const handleSubmit = async () => {
            await submitForm();
            // Check successMessage after form submission
            if (successMessage.value) {
                showSuccess(successMessage.value);
                // Clear successMessage after showing toast
                successMessage.value = '';
            }
        };

        // Load projects on mount since Project is the default
        onMounted(() => {
            loadItems('project');
        });

        return {
            form,
            errors,
            selectedImages,
            loading,
            errorMessage,
            projectType,
            donationType,
            ticketTypeOptions,
            selectOptions,
            handleTicketTypeChange,
            submitForm: handleSubmit,
            toasts,
            removeToast,
        };
    },
};
</script>

<style scoped src="./styles/ticket-form.css"></style>
<style scoped src="./styles/components.css"></style>

