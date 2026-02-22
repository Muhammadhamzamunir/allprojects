<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="close">
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-30 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95"
                        enter-to="opacity-100 translate-y-0 md:scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 translate-y-0 md:scale-100"
                        leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95"
                    >
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-xl md:px-4">
                            <div class="relative min-h-[24rem] rounded-lg flex w-full flex-col bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-6">
                                <button type="button" class="absolute right-4 top-4 rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                                <p class="font-semibold text-md">Signature</p>
                                <div class="flex flex-col mt-3 w-full h-full">
                                    <vue3-signature-pad
                                        ref="signaturePad"
                                        class="border border-gray-200 rounded-md"
                                        :options="{ penColor: '#000', backgroundColor: '#fff'}"
                                        :customStyle="{ borderRadius: '12px', overflow: 'hidden' }"
                                        :style="{ height: '100%', width: '100%'}"
                                    />
                                    <p class="mt-2 text-sm text-red-600" v-if="showErrorMsg">Please provide a signature.</p>
                                </div>
                                <div class="mt-4 flex w-full justify-end space-x-3">
                                    <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="clearSignature">
                                        Clear
                                    </button>
                                    <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="close">
                                        Cancel
                                    </button>
                                    <button type="button" @click="saveSignature" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>

                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {ref, watch} from 'vue';
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import Vue3SignaturePad from 'vue3-signature-pad';
const signatureDetail = ref(null)
const props = defineProps(['open']);
const emit = defineEmits(['close', 'signatureCreated']);
const showErrorMsg = ref(false);
const signaturePad = ref(null);

const close = () => {
    emit('close');
    showErrorMsg.value = false;
    signatureDetail.value = null;
    clearSignature()
};
watch(signaturePad, (newValue, oldValue)=>{
    if( newValue){
        showErrorMsg.value = false;
    }
})

const clearSignature = () => {
    signaturePad.value.signaturePad.clear();
};

const saveSignature = () => {
    if (signaturePad.value.signaturePad.isEmpty()) {
        showErrorMsg.value = true;
        return;
    }
    showErrorMsg.value = false;
    handleSignatureCapture(signaturePad)
    emit('signatureCreated', signatureDetail.value);
    close();
};

function handleSignatureCapture(signaturePadRef) {
    const canvas = signaturePadRef.value.signaturePad.canvas;

    // Compress to JPEG or use PNG
    const mimeType = 'image/png'; // Or 'image/jpeg'
    const quality = 0.8; // JPEG quality, ignored by PNG
    const dataUrl = canvas.toDataURL(mimeType, quality);

    // Extract base64 content for size calculation
    const base64String = dataUrl.split(',')[1];
    const byteLength = atob(base64String).length;
    const sizeInKB = byteLength / 1024;
    const sizeInMB = sizeInKB / 1024;
    const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

    // Set the final signature object
    signatureDetail.value = {
        name: new Date().getTime() + '.' + mimeType.split('/')[1],
        type: mimeType,
        size: formattedSize,
        content: dataUrl,
    };
}

</script>
