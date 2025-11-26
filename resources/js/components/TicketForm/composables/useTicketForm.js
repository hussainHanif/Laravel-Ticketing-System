import { ref, reactive } from 'vue';
import axios from 'axios';

const projectType = 'App\\Models\\Project';
const donationType = 'App\\Models\\Donation';

export function useTicketForm() {
    // Form state
    const form = reactive({
        user_name: '',
        user_email: '',
        message: '',
        ticketable_type: projectType,
        ticketable_id: '',
    });

    // Component state
    const errors = reactive({});
    const items = ref([]);
    const selectedImages = ref([]);
    const loading = ref(false);
    const successMessage = ref('');
    const errorMessage = ref('');

    // Methods
    const loadItems = async (type) => {
        form.ticketable_id = '';
        items.value = [];
        
        try {
            const endpoint = type === 'project' 
                ? '/api/projects' 
                : '/api/donations';
            
            const response = await axios.get(endpoint);
            items.value = response.data;
        } catch (error) {
            console.error('Error loading items:', error);
            errorMessage.value = 'Failed to load items. Please refresh the page.';
        }
    };

    const resetForm = () => {
        form.user_name = '';
        form.user_email = '';
        form.message = '';
        form.ticketable_type = projectType;
        form.ticketable_id = '';
        selectedImages.value = [];
        items.value = [];
        errors.value = {};
    };

    const submitForm = async () => {
        errors.value = {};
        successMessage.value = '';
        errorMessage.value = '';
        loading.value = true;

        try {
            const formData = new FormData();
            formData.append('user_name', form.user_name);
            formData.append('user_email', form.user_email);
            formData.append('message', form.message);
            formData.append('ticketable_type', form.ticketable_type);
            formData.append('ticketable_id', form.ticketable_id);

            selectedImages.value.forEach((image) => {
                formData.append('images[]', image.file);
            });

            await axios.post('/api/tickets', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            successMessage.value = 'Ticket created successfully! We will get back to you soon.';
            resetForm();
        } catch (error) {
            if (error.response && error.response.data) {
                const status = error.response.status;
                const responseErrors = error.response.data.errors || {};
                if (status === 500) {
                    // Show toast for server error
                    if (typeof window !== 'undefined' && window.$toast) {
                        window.$toast.error('A server error occurred while submitting the ticket. Please try again later.');
                    }
                    errorMessage.value = 'Server error occurred. Please try again later.';
                } else {
                    Object.keys(responseErrors).forEach((key) => {
                        errors[key] = responseErrors[key][0];
                    });
                }
            } else {
                errorMessage.value = 'An error occurred while submitting the ticket. Please try again.';
                if (typeof window !== 'undefined' && window.$toast) {
                    window.$toast.error(errorMessage.value);
                }
            }
        } finally {
            loading.value = false;
        }
    };

    return {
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
    };
}

