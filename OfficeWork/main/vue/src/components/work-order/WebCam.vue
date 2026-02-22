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
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-xl md:px-4 ">
                            <div class="relative min-h-96 rounded-lg flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-6">
                                <button
                                    type="button"
                                    class="absolute right-4 top-4 rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    @click="close"
                                >
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>

                                <div v-if="!error" class="grid w-full grid-cols-1  ">
                                    <div class="h-full rounded-lg  flex flex-col justify-center items-center mt-4">
                                        <div  class="w-full flex justify-center flex-col gap-y-3">
                                            <SimpleVueCamera
                                                ref="camera"
                                                @capture="captureImage"
                                                :facingMode="'environment'"
                                                @error="onError"
                                            />
                                        </div>
                                    </div>
                                    <div class="rounded-lg border mt-6 border-dashed  max-w-full h-32  overflow-auto" :class="[capturedImages.length >= 3 ? 'border-red-500' : 'border-gray-900/25 ']">
                                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4  p-3 ">
                                            <div
                                                v-for="(image, index) in capturedImages"
                                                :key="index"
                                                class="relative w-full h-24  rounded-lg "
                                            >
                                                <img
                                                    :src="image?.content"
                                                    class="object-cover w-full h-full rounded-lg"
                                                    alt="Captured Image"
                                                />
                                                <XMarkIcon class="h-4 w-4 absolute -top-1 -right-1 cursor-pointer bg-gray-900 text-white     rounded-full" @click="capturedImages.splice(index, 1)" aria-hidden="true" />
                                            </div>
                                        </div>
                                    </div>
                                    <p v-if="capturedImages.length >= 3" class="text-sm text-red-600">Maximum 3 images </p>
                                    <div  class="mt-5 sm:flex gap-3 sm:flex-row-reverse">
                                        <button v-if="capturedImages.length > 0" @click="handleSave" type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Attach</button>
                                        <button @click="takeSnapshot"
                                                type="submit"
                                                :disabled="capturedImages.length >= 3"
                                                :class="{ 'opacity-50 cursor-not-allowed': capturedImages.length >= 3 }"
                                                class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Capture</button>
                                        <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">Cancel</button>
                                    </div>
                                </div>
                                <div v-else class="mt-4 text-red-500 p-2 text-center w-full mx-auto">
                                    <p>{{ error }}</p>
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
import {computed, ref, watch} from 'vue';
import SimpleVueCamera from 'simple-vue-camera'; // Import the SimpleVueCamera component
import {Dialog, DialogPanel, TransitionChild, TransitionRoot} from '@headlessui/vue';
import {XMarkIcon} from '@heroicons/vue/24/outline';
import Compressor from 'compressorjs';
import store from "../../store/index.js";
const error = ref('');
const props = defineProps(['open','fault_item_id']);
const emit = defineEmits(['close']);
const user = computed(() => store.state.user.data);
const close = () => {
    emit('close');
};
const capturedImages = ref([]);
const camera = ref(null);

const captureImage = (imageDataUrl) => {
    capturedImages.value.push(imageDataUrl);
};

const takeSnapshot = async () => {
    if (camera.value) {
        const file = await camera.value?.snapshot();

        new Compressor(file, {
            quality: 0.8,
            maxWidth: 800,
            maxHeight: 800,
            success(result) {

                const reader = new FileReader();
                reader.onloadend = () => {
                    const sizeInKB = result.size / 1024;
                    const sizeInMB = sizeInKB / 1024;

                    const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

                    capturedImages.value.push({
                        name: new Date().getTime(),
                        type: result.type,
                        size: formattedSize,
                        content: reader.result
                    });
                };
                reader.readAsDataURL(result);
            },
            error(err) {
                console.error('Compression failed', err);
            },
        });
    }
};

watch(() => props.open, (newVal, oldVal) => {
    if(newVal){
        capturedImages.value = [];
    }
})

const handleSave = ()=> {
    store.dispatch('timeline/createActivity', {
        id: null,
        type: 'attachment',
        fault_item_id: props.fault_item_id,
        metadata: {
            created_by: user.value,
            files: capturedImages.value
        },
        created_at: new Date()
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
    close()
}
function onError(err) {
    error.value = `[${err.name}]: `;

    if (err.name === 'NotAllowedError') {
        error.value += 'You need to grant camera access permission.';
    } else if (err.name === 'NotFoundError') {
        error.value += 'No camera on this device.';
    } else if (err.name === 'NotSupportedError') {
        error.value += 'Secure context required (HTTPS, localhost).';
    } else if (err.name === 'NotReadableError') {
        error.value += 'Is the camera already in use?';
    } else if (err.name === 'OverconstrainedError') {
        error.value += 'Installed cameras are not suitable.';
    } else if (err.name === 'StreamApiNotSupportedError') {
        error.value += 'Stream API is not supported in this browser.';
    } else if (err.name === 'InsecureContextError') {
        error.value += 'Camera access is only permitted in secure context. Use HTTPS or localhost.';
    } else {
        error.value += err.message;
    }
}
</script>


