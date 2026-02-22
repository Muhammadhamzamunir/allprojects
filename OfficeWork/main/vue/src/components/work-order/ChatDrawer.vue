```vue
<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild
                            as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full"
                            enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0"
                            leave-to="translate-x-full"
                        >
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col bg-white shadow-xl">
                                    <!-- Header -->
                                    <div>
                                        <div class="px-4 py-3 sm:px-6 border-b border-gray-100">
                                            <div class="flex items-center justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <div class="flex items-center">
                                                        <span v-if="customer?.image" class="inline-flex h-10 w-10 items-center justify-center rounded-full">
                                                          <img :src="customer?.image.content" class="h-10 w-10 rounded-full"/>
                                                        </span>
                                                            <span v-else class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gray-500">
                                                          <span class="text-sm font-medium text-white">
                                                            {{ customer?.name_prefix }}
                                                          </span>
                                                        </span>
                                                        <div class="ml-3">
                                                            <div class="font-medium text-gray-900">
                                                                {{ customer?.full_name }}
                                                            </div>
                                                            <div class="text-gray-500">{{ customer?.phone }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div ref="chatContainer" class="flex-1 overflow-y-auto p-6 pb-8 bg-cover bg-center" @scroll="handleScroll">
                                        <div class="space-y-4">
                                            <div v-if="isLoading || isPaginationLoaderRunning " class="py-4 text-center">
                                                <Loader :isLoading="true" />
                                            </div>
                                            <div v-if="sortedMessages.length > 0" v-for="(msg, index) in sortedMessages" :key="msg.sid" :data-message-id="msg.sid" :class="msg.to === customer.phone ? 'flex justify-end' : 'flex justify-start'" class="space-x-3"
                                            >
                                                <div>
                                                    <div :class="msg.to === customer.phone ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-black' " class="p-3 rounded-lg shadow max-w-xs sm:max-w-md text-sm">
                                                        {{ msg.body }}
                                                    </div>
                                                    <div class="text-xs flex justify-end items-center gap-x-1 text-gray-500 leading-none mt-2">
                                                    <span>
                                                      <CheckIcon class="h-3 w-3" aria-hidden="true" />
                                                    </span>
                                                       <span>
                                                      {{ (msg?.sender) }}
                                                    </span>
                                                      <span>
                                                      {{ $updateTime(msg.date_sent) }}
                                                    </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="sortedMessages.length === 0 && !isLoading" class="text-center py-14">
                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    We couldn't find anything. Please try again.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 px-6 py-5 sm:px-6">
                                        <form @submit.prevent="sendMessage" class="relative w-full">
                                            <div class="overflow-hidden rounded-lg border border-gray-300 shadow-sm focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500">
                                            <textarea rows="4" name="message" id="message" v-model="message" class="block pt-2.5 w-full resize-none border-0 py-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" placeholder="Type a message"/>
                                                <div aria-hidden="true">
                                                    <div class="py-2">
                                                        <div class="h-9" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="absolute inset-x-px bottom-0">
                                                <div class="flex flex-row-reverse items-center justify-between border-t border-gray-200 px-2 py-2 sm:px-3">
                                                    <div class="flex-shrink-0 flex-row-reverse flex gap-3">
                                                        <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                            Send
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import {
    Dialog,
    DialogPanel,
    TransitionChild,
    TransitionRoot,
} from '@headlessui/vue';
import store from '../../store/index.js';
import { NoSymbolIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import Loader from '../reuseable/Loader.vue';

const props = defineProps(['open']);
const emit = defineEmits(['close', 'task']);
const customer = computed(() => store.state.workOrderDetail.data.lead.client.clientable);
const workorder_id = computed(() => store.state.workOrderDetail.data.id);
const messages = computed(() => store.state.sms.data);
const isLoading = ref(false);
const sortedMessages = computed(() =>
    messages.value.slice().sort((a, b) => new Date(a.date_sent) - new Date(b.date_sent))
);
const nextCursor = computed({
    get() {
        return store.state.sms.next_cursor;
    },
    set(value) {
        store.state.sms.next_cursor = value;
    },
});
const chatContainer = ref(null);
const message = ref('');
const scrollTop = ref(0);
const isScrolledToBottom = ref(true);

// Debounce function for scroll handling
const debounce = (func, wait) => {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
};

// Scroll to bottom instantly
const scrollToBottom = () => {
    if (chatContainer.value) {
        chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
        isScrolledToBottom.value = true;
    }
};


watch(() => props.open, async (newValue) => {
        if (newValue) {
            isScrolledToBottom.value = true;
            isLoading.value = true
            await store.dispatch('sms/get', {
                url: `/sms?phone=${customer.value?.phone ?? null}`,
            }).finally(()=> isLoading.value = false);
            await nextTick();
            scrollToBottom();
        } else {
            store.commit('sms/reset');
        }
    },
    { immediate: true }
);

watch(messages, async (newVal, oldVal) => {
    if (!chatContainer.value) return;

    const wasAtBottom =
        oldVal.length === 0 ||
        Math.abs(
            chatContainer.value.scrollHeight -
            chatContainer.value.scrollTop -
            chatContainer.value.clientHeight
        ) < 10;

    await nextTick();

    if (wasAtBottom || isScrolledToBottom.value) {
        scrollToBottom();
    }
});

// Handle scroll to fetch more messages
const handleScroll = debounce(() => {
    if (!chatContainer.value) return;
    const { scrollTop: currentScrollTop, scrollHeight, clientHeight } = chatContainer.value;
    scrollTop.value = currentScrollTop;
    isScrolledToBottom.value =
        Math.abs(scrollHeight - currentScrollTop - clientHeight) < 10;
    if (currentScrollTop <= 10 && nextCursor.value) {
        getSMS();
    }
}, 200);
const isPaginationLoaderRunning = ref(false);

async function getSMS() {
    let topMessageSid = null;
    if (sortedMessages.value.length > 0) {
        topMessageSid = sortedMessages.value[0].sid;
    }

    try {
        isPaginationLoaderRunning.value = true
        await store.dispatch('sms/get', {
            url: `/sms?phone=${customer.value?.phone ?? null}&nextPageToken=${nextCursor.value}`,
        }).finally(()=>{
            isPaginationLoaderRunning.value = false
        });

        await nextTick();

        if (topMessageSid) {
            const topMessageElement = document.querySelector(
                `[data-message-id="${topMessageSid}"]`
            );
            if (topMessageElement) {
                const rect = topMessageElement.getBoundingClientRect();
                const containerRect = chatContainer.value.getBoundingClientRect();
                const offset = rect.top - containerRect.top + chatContainer.value.scrollTop;
                chatContainer.value.scrollTop = offset;
            }
        }
    } catch (error) {
        store.dispatch('notification/showErrorNotification', {
            message: 'Error fetching SMS',
        });
    }
}

// Close the drawer
const closeDrawer = () => {
    emit('close');
};

// Send a new message
const sendMessage = async () => {
    if (!message.value.trim()) return;
    const wasAtBottom = isScrolledToBottom.value;
    try {
        await store.dispatch('sms/send', {
            message: message.value,
            phone: customer.value?.phone,
            workorder_id: workorder_id.value,
        });
        message.value = '';
        if (wasAtBottom) {
            await nextTick();
            scrollToBottom();
        }
    } catch (error) {
        store.dispatch('notification/showErrorNotification', {
            message: 'Error sending SMS',
        });
    }
};
</script>
