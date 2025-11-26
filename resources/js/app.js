import './bootstrap';
import { createApp } from 'vue';
import TicketForm from './components/TicketForm/TicketForm.vue';

// Initialize Vue app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const ticketFormElement = document.getElementById('ticket-form');
    if (ticketFormElement) {
        createApp(TicketForm).mount('#ticket-form');
    }
});
