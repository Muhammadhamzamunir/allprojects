<template>
    <div class="">
        <!-- Download Format Section -->
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Download Format</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Download a sample format for importing inventory.</p>
            </div>
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="sm:col-span-3">
                    <button @click="downloadSampleSheet" type="button" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Download Sample Sheet
                    </button>
                </div>
            </div>
        </div>

        <!-- Instructions Section -->
<!--        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">-->
<!--            <div>-->
<!--                <h2 class="text-base font-semibold leading-7 text-gray-900">Instructions</h2>-->
<!--                <p class="mt-1 text-sm leading-6 text-gray-600">Use a permanent address where you can receive mail.</p>-->
<!--            </div>-->
<!--            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">-->
<!--                <div class="sm:col-span-3">-->
<!--                    <label for="currency" class="block text-sm font-medium leading-6 text-gray-900">-->
<!--                        Default Currency-->
<!--                    </label>-->
<!--                    <div class="mt-2">-->
<!--                        <select id="currency" name="currency" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">-->
<!--                            <option value="$"> US Dollar (USD) - $</option>-->
<!--                            <option value="$">Australian Dollar (AUD) - $</option>-->
<!--                        </select>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->

        <!-- Import Inventory Section -->
        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Import Inventory</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Upload your inventory file for bulk import.</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="col-span-full">
                    <div
                        class="mt-2  rounded-lg border border-dashed border-gray-900/25  pb-10 pt-0.5"
                        :class="{ 'bg-blue-100': isDragging }"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop"
                    >
                        <div id="progressBar" v-if="isUploading"   :style="{ width: progress + '%' }"  class="group border-l-4    border-indigo-600 py-2 pl-4  pb-10 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4"/>

                        <div class="text-center pt-10 flex justify-center px-6">

                            </div>
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v20c0 4.418 7.163 8 16 8 1.381 0 2.721-.087 4-.252M8 14c0 4.418 7.163 8 16 8s16-3.582 16-8M8 14c0-4.418 7.163-8 16-8s16 3.582 16 8m0 0v14m0-4c0 4.418-7.163 8-16 8S8 28.418 8 24m32 10v6m0 0v6m0-6h6m-6 0h-6" />
                            </svg>
                            <div class="mt-4 flex text-sm justify-center leading-6 text-gray-600">
                                <label for="file-upload" class="relative cursor-pointer rounded-md bg-white font-semibold text-indigo-600  hover:text-indigo-500">
                                    <input
                                        id="file-upload"
                                        name="file-upload"
                                        accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                        type="file"
                                        class="sr-only"
                                       ref="fileInput"
                                        @change="handleFileChange"
                                    />
                                    <span  v-if="!selectedFile">Upload a file </span>
                                </label>
                                <div v-if="selectedFile" class="mt-4 text-center">
                                    <p class="text-lg font-semibold text-gray-900">{{ selectedFile.name }}</p>
                                    <p class="text-sm text-gray-500">{{ selectedFile.type }}, {{ selectedFile.size }}</p>
                                    <button type="button" @click="selectedFile = null; formError=null" class="mt-2 text-sm  text-center font-semibold text-indigo-600 hover:text-indigo-900">Change file</button>
                                </div>
                                <div v-else>
                                    <span class="mx-1"> or drag and drop</span>
                                </div>


                             </div>
                    </div>
                    <div v-if="formError" class="rounded-md mt-2 bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <XCircleIcon class="h-5 w-5 text-red-400" aria-hidden="true" />
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">{{  formError.message }}</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul role="list" class="list-disc space-y-1 pl-5">
                                        <li v-for="err in formError.errors">
                                            <span v-for="e in err.errors">{{ e }} - row: {{ err.row }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p v-if="errorMessage" :key="errorMessage" class="mt-2 text-sm text-red-600">{{ errorMessage }}</p>
                </div>
            </div>

        </div>

        <!-- Action Buttons -->
        <div class="mt-6 grid-cols-1 flex items-center justify-end gap-x-6">
            <router-link to="/inventory" type="button" class="text-sm font-semibold leading-6 text-gray-900">
                Cancel
            </router-link>
            <button @click="uploadFile" type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Import
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref,inject,onMounted } from "vue";
import { XCircleIcon } from "@heroicons/vue/24/solid";
import store from "../../../store/index.js";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const fileInput = ref(null);
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Import', to: {name: 'ImportInventory'}, current: true },
        ]);
    }
});
const progress = ref(0);

const isDragging = ref(false);
const selectedFile = ref(null);

const handleDrop = (event) => {
    isDragging.value = false;
    const droppedFiles = Array.from(event.dataTransfer.files);
    if (droppedFiles.length > 0) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(droppedFiles[0]);
        fileInput.value.files = dataTransfer.files;
        selectedFile.value = {
            name: droppedFiles[0].name,
            type: droppedFiles[0].type,
            size: `${(droppedFiles[0].size / 1024).toFixed(2)} KB`
        };
        errorMessage.value = null;
    }
};
const errorMessage = ref(null);
const formError = ref(null);
const isUploading = ref(false);
const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        progressUploadFile(file);
        selectedFile.value = {
            name: file.name,
            type: file.type,
            size: `${(file.size / 1024).toFixed(2)} KB`
        };
        errorMessage.value = null;
        progress.value=0
    }
};

const progressUploadFile = (file) => {
    isUploading.value = true;
    progress.value = 0;

    const reader = new FileReader();

    reader.onloadstart = () => {
        progress.value = 0;
    };

    reader.onprogress = (e) => {
        if (e.lengthComputable) {
            progress.value = Math.round((e.loaded / e.total) * 100);

        }
    };

    reader.onload = () => {
        progress.value = 100;
        isUploading.value = false;

    };

    reader.onerror = () => {
        console.error('Error uploading file');
        isUploading.value = false;
    };


    reader.readAsArrayBuffer(file);
};



function uploadFile() {
    if (!selectedFile.value) {
        errorMessage.value = 'No file has been selected.';
        return;
    }
    const formData = new FormData();
    formData.append('file', fileInput.value.files[0]);

    store.dispatch('inventory/importInventory', formData).then( res => {
        selectedFile.value = null;
        fileInput.value=null
        store.dispatch('notification/showSuccessNotification', { message: 'Import Successful' }, { root: true });
        store.dispatch('inventory/searchInventoryPage');
    }).catch(error => {
        if (error.response && error.response.status === 422) {
            store.dispatch('notification/showErrorNotification', { message: error.response.data.message }, { root: true });
            formError.value = error.response.data;
        } else {
            console.error(error.message);
            store.dispatch('notification/showErrorNotification', { message: 'Something went Wrong' }, { root: true });
        }
    });
}


function downloadSampleSheet(){
    store.dispatch('inventory/downloadSampleSheet').then( res => {
        const fileBlob = new Blob([res.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const url = window.URL.createObjectURL(fileBlob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'sample_inventory.xlsx');
        document.body.appendChild(link);
        link.click();
        link.parentNode.removeChild(link);
        store.dispatch('notification/showSuccessNotification', { message: 'Download Successful' }, { root: true });
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went Wrong' }, { root: true });
    });
}
</script>

