<template>
    <div>
        <div class="py-4 flex items-center justify-end gap-x-3 mt-2">
            <a @click="openNotificationDrawer({})"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                New Notification
            </a>
        </div>
        <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Name
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Template
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                       For
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">

                    </th>
                </tr>
                </thead>
                <tbody>
                <tr  v-if="notifications?.length > 0 &&!isLoading" v-for="(notification, key) in notifications" :key="key"  class="border-b py-6  cursor-pointer border-gray-900/10 text-sm">
                    <td class="px-3 py-6 font-normal text-sm text-gray-500">
                       {{(notification?.name)}}
                    </td>
                    <td class="px-3 py-6 font-normal text-sm text-gray-500">
                        {{(notification?.template?.name)}}
                    </td>
                    <td class="px-3 py-6 font-normal text-sm text-gray-500">
                        {{(notification?.for)}}
                    </td>
                    <td class="px-4 py-5 text-sm text-gray-500  flex justify-end items-center">
                        <button @click="openNotificationDrawer(notification)" type="button"
                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"> View
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
            <div v-if="notifications?.length === 0 && !isLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
            <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                <Loader :isLoading="isLoading" />
            </div>
        </div>
    </div>
    <NotificationDrawer :open="notificationDrawerOpen" :selectedType="selectedNotification" @documentTypeCreated="documentTypeCreated" @close="closeDocumentTypeDrawer" />
</template>

<script setup>
import Loader from '../../../../reuseable/Loader.vue';
import {computed, onMounted, ref} from "vue";
import store from "../../../../../store/index.js";
import {PlusIcon} from "@heroicons/vue/24/outline/index.js";
import NotificationDrawer from "./NotificationDrawer.vue";
const isLoading = ref(false);
const notifications = computed(() => store.state.notification_template.messageNotification);
const notificationDrawerOpen = ref(false);
const selectedNotification = ref(null);
onMounted(() => {
    getNotifications()
})

function openNotificationDrawer(notification) {
    selectedNotification.value = notification;
    notificationDrawerOpen.value = true;
}
function closeDocumentTypeDrawer() {
    notificationDrawerOpen.value = false;
    selectedNotification.value = null;
}
function documentTypeCreated(){
    // store.dispatch('notification_template/getNotifications').catch(error => {
    //     store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    // })
}
function getNotifications() {
    isLoading.value = true;
    store.dispatch('notification_template/getNotifications').catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(()=> isLoading.value = false);
}
</script>
