import './bootstrap';

import { createApp } from 'vue';
import Invoice from './components/Invoice.vue';
import Quote from './components/Quote.vue';

const app = createApp({});

app.component('Invoice', Invoice);
app.component('Quote', Quote);

app.mount('#app');