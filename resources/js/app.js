import './bootstrap';
import { createApp } from 'vue';
import ProductWidget from './components/ProductWidget.vue';

const app = createApp({});

// Example mount (you can create a div with id="app" in your Blade)
app.component('product-widget', ProductWidget);

app.mount('#app');
