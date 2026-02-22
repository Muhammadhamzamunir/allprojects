<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95" enter-to="opacity-100 translate-y-0 md:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 md:scale-100" leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95">
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
                            <div class="relative rounded-lg min-h-80 flex w-full items-center overflow-hidden bg-white shadow-lg sm:px-6 md:p-6 lg:p-8">
<!--                                <button type="button" class="absolute right-4 top-4 text-gray-500 hover:text-gray-700" @click="close" aria-label="Close modal">-->
<!--                                    <XMarkIcon class="h-6 w-6" />-->
<!--                                </button>-->
                                <div class="text-center flex flex-col justify-center items-center w-full p-6">
                                    <LockClosedIcon class="h-32 w-32 text-gray-600" />
                                    <h3 class="mt-4 text-xl font-semibold text-gray-800">Screen Locked</h3>
                                    <p class="mt-2 text-sm text-gray-600">Your screen is currently locked. You can unlock it at any time to continue working.</p>

                                    <div class="mt-10">
                                        <p @click="openUnlockModal=true" class="text-sm text-gray-500 flex justify-center items-center cursor-pointer hover:text-gray-700 underline">
                                            <LockOpenIcon class="h-6 w-6 mr-2" aria-hidden="true" />
                                             Unlock your screen.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <UnlockProfileModal :action="'unlock'" :open="openUnlockModal" @close="close" />
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { ref, computed} from 'vue';
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { LockClosedIcon, LockOpenIcon } from '@heroicons/vue/20/solid';
import UnlockProfileModal from "./UnlockProfileModal.vue";
import store from "../../store/index.js";
const props = defineProps(['open']);
const emit = defineEmits(['close']);
const openUnlockModal = ref(false);
const appLock = computed(()=>  store.state.app.appLock)
const close = () => {
    openUnlockModal.value=false
    if(appLock.value == 0){
         emit('close');
    }

};
</script>

