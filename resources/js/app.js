import './bootstrap';
import { createApp } from 'vue';
import BookingCalendar from './components/BookingCalendar.vue';

const app = createApp({});
app.component('BookingCalendar', BookingCalendar);
app.mount('#app');
