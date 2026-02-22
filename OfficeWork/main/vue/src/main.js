import {computed, createApp, watch} from 'vue'
import './index.css'
import 'floating-vue/dist/style.css'
import '@vuepic/vue-datepicker/dist/main.css'
import App from './App.vue'
import store from "./store/index.js";
import router from "./router/router.js";
import hasPermission from './directives/hasPermission';
import hasGroupPermission from './directives/hasGroupPermission';
import FloatingVue from 'floating-vue'
import { parsePhoneNumberFromString } from 'libphonenumber-js'
import hasPackageFeature from "./directives/hasPackageFeature.js";
import GlobalPropertiesPlugin from "./plugins/globalPropertiesPlugin.js";
import VueDatePicker from '@vuepic/vue-datepicker';
import vueCountryRegionSelect from 'vue-country-region-select'
import intlTelInputPlugin from './plugins/intlTelInput.js';
import 'maz-ui/css/main.css'
import VueHtmlToPaper from 'vue-html-to-paper';
import { VueReCaptcha as VueReCaptchaV3 } from 'vue-recaptcha-v3'
import VueRecaptcha from "vue-recaptcha";
import '@formkit/themes/genesis'
import { plugin, defaultConfig } from '@formkit/vue'
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import formkitConfig from "../formkit.config.js";
import ImageClickPreview from "./plugins/imageClickPreview.js";
import hasBusinessFeature from './directives/hasBusinessFeature.js'
import 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/models/dom';

import 'tinymce/plugins/anchor';
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/autolink';
import 'tinymce/plugins/charmap';
import 'tinymce/plugins/code';
import 'tinymce/plugins/codesample';
import 'tinymce/plugins/fullscreen';
import 'tinymce/plugins/insertdatetime';
import 'tinymce/plugins/emoticons';
import 'tinymce/plugins/image';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/media';
import 'tinymce/plugins/searchreplace';
import 'tinymce/plugins/table';
import 'tinymce/plugins/visualblocks';
import 'tinymce/plugins/wordcount';

import 'tinymce/skins/ui/oxide/skin.min.css';
// import 'tinymce/skins/ui/oxide/content.min.css';


const options = {
    name: '_blank',
    specs: [
        'fullscreen=yes',
        'titlebar=yes',
        'menubar=no',
        'toolbar=no',
        'location=no',
        'status=no',
        'scrollbars=yes',
        'resizable=yes',
        'width=800',
        'height=600',
    ],
    styles: [
        // 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css',
        'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
    ],
};

// Create the Vue application
const app = createApp(App);
app.use(store);
app.use(router);
app.use(FloatingVue);
app.use(GlobalPropertiesPlugin);
app.use(ImageClickPreview);
app.use(plugin, defaultConfig({...formkitConfig, rules: {...formkitConfig?.rules, phoneGlobal: isValidGlobalPhone }}))
app.directive('has-permission', hasPermission);
app.directive('has-package-feature', hasPackageFeature);
app.directive('has-group-permission', hasGroupPermission);
app.directive('has-business-feature', hasBusinessFeature);
app.component('VueDatePicker', VueDatePicker);
app.component('VueRecaptcha', VueRecaptcha);
app.use(intlTelInputPlugin);
app.use(VueHtmlToPaper, options);
app.use(vueCountryRegionSelect)
// app.use(VueReCaptchaV3, { siteKey: '6LdlUm4qAAAAAFcRzvKQN3dWAivnpZofYjpDKIo7',})

app.use(VueReCaptchaV3, { siteKey: '6LdlUm4qAAAAAFcRzvKQN3dWAivnpZofYjpDKIo7',
    loaderOptions:{autoHideBadge: true }})
// Function to initialize WebSockets
let echoTenant = null;
let echoCentral = null;

const initializeWebSockets = async (userId) => {
    console.log("Initializing WebSockets...");

    if (!userId) return;

    const token = store.state.user?.token;
    const business = computed(() => store.state.app.business)
    const work_order = computed(() => store.state.workorder.data)

    if (!token) {
        console.warn("No authentication token available. WebSockets will not connect.");
        return;
    }

    if (echoCentral) {
        echoCentral.disconnect();
        console.log("Existing WebSocket Central instance disconnected.");
    }

    // if (echoTenant) {
    //     echoTenant.disconnect();
    //     console.log("Existing WebSocket Tenant instance disconnected.");
    // }

    window.Pusher = Pusher;

    // echoCentral = new Echo({
    //     broadcaster: "pusher",
    //     key: "17c54a81bdd79b21514e",
    //     wsHost: `${window.location.hostname}`,
    //     wssPort: 443,
    //     forceTLS: true,
    //     disableStats: true,
    //     cluster: "mt1",
    //     enabledTransports: ["ws", "wss"],
    // });

    echoCentral = new Echo({
        broadcaster: "pusher",
        key: "17c54a81bdd79b21514e",
        wsHost: 'demo.localhost',
        wsPort: 6001,
        forceTLS: false,
        disableStats: true,
        cluster: "mt1",
        enabledTransports: ["ws", "wss"],
    });

    // console.log(business.value.id)
    // echoTenant.channel(`business.${business.value.id}.notifications`)
    //     .listen(".new-notification", (event) => {
    //         console.log("New Notification Received via WebSocket:", event.notifications);
    //         store.dispatch('notification/addNotification', event.notifications);
    //     });

    echoCentral.channel(`business.${business?.value?.id}.notifications`)
        .listen(".new-notification", (event) => {
            console.log("New Notification Received via WebSocket:", event.notifications);
            store.dispatch('notification/addNotification', event.notifications);
            event.notifications.forEach(notification => {
                if (notification.notifiable_type.includes('Booking')) {
                    store.dispatch('booking/addBooking', notification);
                }
                else if (notification.notifiable_type.includes('WorkOrder')) {
                    store.dispatch('workorder/addWorkOrder', notification);
                }
            });
        });

    echoCentral.channel(`business.${business?.value?.id}.workorder`)
        .listen('.timer-updated', (event) => {
            // console.log('Timer Updated:', event.workorder);
            // store.dispatch('workorder/updateWorkOrderFromWebSocket', event.workorder);
        });
};

// Watch Vuex store for user authentication changes
watch(
    () => store.state.user.data,
    async (newUser) => {
        if (newUser && newUser?.id) {
            await initializeWebSockets(newUser.id);
        }
    },
    { immediate: true } // Run immediately if user is already available
);

// Reinitialize WebSockets on Token Refresh
watch(
    () => store.state.user.token,
    async (newToken) => {
        if (newToken) {
            console.log("Token refreshed. Reconnecting WebSockets...");
            await initializeWebSockets(store.state.user?.id);
        }
    }
);

// Ensure the DOM is fully loaded before mounting the app and routing
document.addEventListener('DOMContentLoaded', () => {
    app.mount('#app');
    // Navigate to the initial route if specified in the global scope
    if (window.initialRoute) {
        router.push(window.initialRoute);
    }
});


function isValidGlobalPhone(value) {
    if (!value.value) return true
    const phoneNumber = parsePhoneNumberFromString(value.value)
    return phoneNumber ? phoneNumber.isValid() : false
}



