<template>
    <MenuButton class="-m-1.5 flex items-center text-sm text-gray-400 relative hover:text-gray-500  justify-between p-1.5">
        <div class="flex items-center ">
            <BellIcon class="h-6 w-6 mr-1 font-medium" aria-hidden="true" />
        </div>
        <span class="hidden lg:flex lg:items-center">
          <div v-if="is_unread_notifications" class="absolute block w-3 h-3 bg-indigo-600 border-2 border-white rounded-full top-0.5 right-3 dark:border-gray-900"></div>
        </span>
    </MenuButton>
    <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
        <MenuItems class="absolute right-0 z-10 mt-2.5 w-96 origin-top-right rounded-md bg-white pt-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none ">
            <div class="flex items-center border-b px-3 border-gray-100 p-2 pt-1 justify-end gap-4 divide-x divide-gray-200 ">
                <SwitchGroup as="div" class=" cursor-pointer flex gap-2 items-center">
                    <Switch  v-model="only_show_unread"  :class="[only_show_unread ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-5 w-10 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                        <span class="sr-only">Use setting</span>
                        <span :class="[only_show_unread ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none  relative inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                              <span :class="[only_show_unread ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                <svg class="h-3 cursor-pointer w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                  <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                              </span>
                              <span :class="[only_show_unread ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                <svg class="h-3 cursor-pointer w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                  <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                </svg>
                              </span>
                             </span>
                    </Switch>
                    <SwitchLabel  as="span" class="text-sm" >
                        <span class="block text-xs font-normal leading-6 text-gray-400">Only show unread</span>
                    </SwitchLabel>
                </SwitchGroup>
                <p @click.stop="markAllAsRead" class="text-xs flex gap-2 items-center pl-4 cursor-pointer font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                    <svg v-if="markAllAsReadLoader" class="animate-spin h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Mark all as read
                </p>

            </div>
            <div v-if="toggleLoading"   class="py-20 w-full flex justify-center items-center flex-col max-h-64">
                <Loader :isLoading="toggleLoading" />
            </div>
            <div v-if="!toggleLoading"  class="py-1 relative divide-y divide-gray-100 dark:divide-gray-700 max-h-96 overflow-y-auto" ref="notificationList" @scroll="handleScroll">
                <MenuItem v-if="notifications.length > 0" v-for="(notification, index) in notifications" :key="notification.id || index" v-slot="{ active }"  >
                    <a  class="relative gap-3 flex px-4 py-3 group hover:bg-gray-100 dark:hover:bg-gray-700" :class="[ active ? 'bg-gray-100 text-gray-500' : 'text-gray-500']">
<!--                        <div class="shrink-0 pt-1">-->
<!--                            <img v-if="notification.message?.image?.content " :src="notification.message?.image?.content " alt="" class="inline-flex object-cover min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">-->
<!--                            <span v-else class="inline-flex h-8 w-8 items-center justify-center  rounded-full text-gray-500">-->
<!--                             <component :is="icons[notification.message?.icon]" class="h-full w-full" aria-hidden="true"/>-->
<!--                            </span>-->
<!--&lt;!&ndash;                            <div class="absolute flex items-center justify-center w-6 h-6 ms-6 -mt-5 bg-indigo-600 border border-white rounded-full dark:border-gray-800">&ndash;&gt;-->
<!--&lt;!&ndash;                                <BellIconFilled class="h-4 w-4 text-white" aria-hidden="true" />&ndash;&gt;-->
<!--&lt;!&ndash;                            </div>&ndash;&gt;-->

<!--                        </div>-->
                        <div class="w-full">
                            <div class="flex items-center gap-2">
                                <h2 class="font-semibold text-gray-700 text-sm leading-6">{{notification.message?.title}}</h2>
                                <div class="text-sm">
                                    <span class="text-gray-400">•</span>
                                    {{ formatDistanceToNowStrict(parseISO(notification.created_at)).replace(" seconds", "s").replace(" minutes", "m").replace(" minute", "m").replace(" hours", "h").replace(" hour", "h").replace(" days", "d").replace(" day", "d") }}
                                </div>
                            </div>
                            <div v-html="notification.message?.content" class="text-gray-500 text-sm  dark:text-gray-400"></div>
                        </div>
                        <svg v-if="markAsReadLoader && selectedNotificationId === notification.id"  class="absolute top-2 right-6 animate-spin h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <div v-if="!notification.is_read" v-tooltip="'Mark as read'" @click.stop="markAsRead(notification)" class="absolute cursor-pointer block w-3 h-3 group-hover:border-gray-100 border-2 border-white rounded-full top-2 right-3 dark:border-gray-900 bg-indigo-600" ></div>
                    </a>
                </MenuItem>
                <div v-if="isLoading && !toggleLoading" :class="[nextCursor ? 'py-3' : 'py-20']"  class=" w-full flex justify-center items-center flex-col max-h-64">
                    <Loader :isLoading="isLoading" />
                </div>
                <div v-if="notifications.length === 0 && !isLoading" class="text-center py-16">
                    <NoSymbolIcon class="mx-auto h-8 w-8 text-gray-400" />
                    <p class="mt-1 text-sm text-gray-500">No unread notifications.</p>
                </div>
            </div>
        </MenuItems>
    </transition>
</template>

<script setup>
import {computed, nextTick, onMounted, ref, watch} from 'vue'
import store from "../../store/index.js";
import {NoSymbolIcon, UserPlusIcon,BoltIcon } from '@heroicons/vue/24/outline'
import {MenuButton, MenuItem, MenuItems, Switch, SwitchGroup, SwitchLabel} from "@headlessui/vue";
import {BellIcon} from "@heroicons/vue/24/outline/index.js";
import {formatDistanceToNowStrict, parseISO} from "date-fns";
import Loader from "../reuseable/Loader.vue";
const icons = {
    UserPlusIcon,
    BoltIcon
};
const notificationList = ref(null);
const nextCursor = computed({
    get() {
        return store.state.notification.next_cursor;
    },
    set(value) {
        store.state.notification.next_cursor = value;
    }
});
const only_show_unread = computed({
    get() {
        return store.state.notification.only_show_unread;
    },
    set(value) {
        store.state.notification.only_show_unread = value;
    }
});
const isLoading = ref(false);
const toggleLoading = ref(false);
const notifications = computed(() => store.state.notification.notifications.filter((i)=> only_show_unread.value ?  !i.is_read : i));
const is_unread_notifications = computed(() =>
    store.state.notification.notifications.some((notification) => !notification.is_read)
);
watch(only_show_unread, (newVal)=>{
    nextCursor.value = null;
    toggleLoading.value = true
    getNotifications()
})
onMounted(() => {
    isLoading.value = true
    getNotifications()
});
const handleScroll = () => {
    if (!notificationList.value) return;

    const { scrollTop, scrollHeight, clientHeight } = notificationList.value;

    if (scrollTop + clientHeight >= scrollHeight - 20 && nextCursor.value) {
        if (nextCursor.value) {
            isLoading.value = true
            getNotifications();
        }
    }
};
const isAPIInProgress = ref(false)
function getNotifications(){
    if(isAPIInProgress.value) return
    isAPIInProgress.value = true
    store.dispatch('notification/fetchNotifications', {url: `/notifications?show_only_unread=${only_show_unread.value}&cursor=${nextCursor.value}`}).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(()=>{
        toggleLoading.value = false
        isLoading.value = false
        isAPIInProgress.value = false
    });
}
const markAsReadLoader = ref(false);
const selectedNotificationId = ref(null);
function markAsRead(notification) {
    markAsReadLoader.value = true;
    selectedNotificationId.value = notification.id;
    nextTick(()=>{
       store.dispatch('notification/markAsRead', {
           data: [notification.id]
       }).catch(() => {
           store.dispatch('notification/showErrorNotification',
               { message: 'Something went wrong' }, { root: true });
       }).finally(()=>{
           markAsReadLoader.value = false
           selectedNotificationId.value = null;
       });
   })
}
const markAllAsReadLoader = ref(false);
function markAllAsRead() {
    const unreadIds = notifications.value
        .filter(item => !item.is_read)
        .map(item => item.id);
      if(unreadIds.length > 0){
          markAllAsReadLoader.value = true
          store.dispatch('notification/markAsRead', {
              data: unreadIds
          }).then(() => {
              store.dispatch('notification/fetchNotifications', {url: `/notifications?show_only_unread=${only_show_unread.value}&cursor=${nextCursor.value}`}).catch(() => {
                  store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
              })
          }).catch(() => {
              store.dispatch('notification/showErrorNotification',
                  { message: 'Something went wrong' }, { root: true });
          }).finally(()=>{
              markAllAsReadLoader.value = false
          });
      }

}

</script>
