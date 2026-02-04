import {createRouter, createWebHistory} from 'vue-router';
import TranslatorsList from './TranslatorsList.vue';
import TranslatorItem from './TranslatorItem.vue';
import TranslatorForm from './TranslatorForm.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            name: 'translators',
            path: '/',
            component: TranslatorsList,
        },
        {
            name: 'translator-form',
            path: '/translators/edit/:translatorId?',
            component: TranslatorForm,
            props: true,
            alias: '/translator/add'
        },
        {
            name: 'translator-item',
            path: '/translators/:translatorId(\\d+)',
            component: TranslatorItem,
            props: true
        },
    ],
});

export default router;
