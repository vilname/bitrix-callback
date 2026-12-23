import { createApp } from 'vue';
import CallbackForm from './CallbackForm.vue';

document.querySelectorAll('#callback-form-root').forEach(el => {
    const formData = JSON.parse(el.dataset.form);
    createApp(CallbackForm, { formData, openDelay: 20 }).mount(el);
});