import './bootstrap';
import { createApp } from 'vue';
import TicketList from './components/TicketList.vue';

const app = createApp({});
app.component('ticket-list', TicketList);
app.mount('#app');