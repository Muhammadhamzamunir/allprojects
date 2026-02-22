<template>
    <div class="flex">
        <div class="lg:w-3/4 w-full">
            <div class="w-full  pb-5 ">
                <div class="flex items-end justify-between gap-x-4 py-5 border-b border-gray-100 w-[98%] mb-5">
                    <div class="grid grid-cols-12 gap-4 w-full justify-between  ">
                        <Listbox class="xl:col-span-3 lg:col-span-6" as="div" v-model="documentType">
                            <div class="flex justify-between items-center">
                                <ListboxLabel class="text-sm whitespace-nowrap flex items-center justify-center font-medium leading-6 text-gray-900">
                                    <DocumentChartBarIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                    Template Name
                                </ListboxLabel>
                                <ListboxLabel class="text-sm flex items-center justify-center font-medium leading-6 text-gray-900">
                                <button
                                    @click.stop="openDocumentTypeDrawer(null)"
                                    type="button"
                                    class="font-semibold whitespace-nowrap text-indigo-600 hover:text-indigo-500 text-xs"
                                >
                                    + New Templates
                                </button>
                                </ListboxLabel>
                            </div>
                            <div class="relative mt-2">
                                <ListboxButton
                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                    <span class="block truncate min-h-5" >{{ (documentType?.name || 'None')  }}</span>
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                      </span>
                                </ListboxButton>
                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                                            leave-to-class="opacity-0">
                                    <ListboxOptions
                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                        <ListboxOption as="template" v-for="(type, key) in documentTypes.filter((i)=>i.type === 'notification')" :key="key" :value="type"
                                                       v-slot="{ active, selected }">
                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate cursor-pointer']">{{ (type.name) }}</span>
                                                <span :class="[active ? 'text-white block ' : 'hidden', 'absolute inset-y-0 flex items-center pr-4 cursor-pointer right-0']" @click.stop="openDocumentTypeDrawer(type)">
                                              <span class="inline-flex items-center rounded-lg bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                         </span>
                                            </li>
                                        </ListboxOption>
                                    </ListboxOptions>
                                </transition>
                            </div>
                        </Listbox>
                    </div>
                    <div class="flex justify-end ">
                        <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50"
                                @click="handleCancel">Cancel</button>
                        <button type="submit" :disabled="!documentType.id" :class="[!documentType.id ? 'cursor-not-allowed opacity-50': '']" class="ml-3 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                                @click="saveDocument">Save</button>
                    </div>
                </div>

                <div class="mb-6 w-1/2" v-if="documentType.metadata?.type && documentType.metadata?.type === 'email'">
                    <ValidatedInput type="text" name="subject" label="Subject"
                                    v-model="documentType.metadata.subject"/>
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium leading-6 text-gray-900">Message </label>
                   <div class="w-[98%] mt-2">
                       <MdEditor
                           v-model="documentType.html"
                           language="en-US"
                           :onUploadImg="handleImageUpload"
                       />
                   </div>
<!--                    <textarea rows="6" name="receipt_note" id="receipt_note" v-model="documentType.html" class="block w-[98%] mt-2 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />-->
                </div>
            </div>

        </div>
        <div class="lg:w-1/4 w-full pt-6">
            <div class="sm:col-span-full">
                <label class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Variables</label>

                <Disclosure v-for="(group, index) in variables" :key="group.group_name" as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
                    <h3 class="-my-3 flow-root">
                        <DisclosureButton class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
                            <div class="flex items-center">
                                <label  class="ml-2 font-medium cursor-pointer text-gray-900">
                                    {{ (group.group_name) }}
                                </label>
                            </div>

                            <span class="ml-6 flex items-center">
                            <PlusIcon v-if="!open" class="h-5 w-5" aria-hidden="true" />
                            <MinusIcon v-else class="h-5 w-5" aria-hidden="true" />
                          </span>
                        </DisclosureButton>
                    </h3>
                    <DisclosurePanel class="pt-6">
                        <div class="space-y-4">
                            <div v-for="(placeholder, placeholderIndex) in group.placeholders" :key="placeholder" class="flex items-center">
                                <label :for="`permission-${group.group_name}-${placeholderIndex}`" class="ml-3 text-sm text-gray-600">
                                    {{ placeholder }}
                                </label>
                            </div>
                        </div>
                    </DisclosurePanel>
                </Disclosure>
            </div>
        </div>
    </div>
    <NotificationTemplateDrawer :open="documentTypeDrawerOpen" :selectedType="selectedDocumentType" @documentTypeCreated="documentTypeCreated" @close="closeDocumentTypeDrawer" />
</template>

<script setup>
import {computed, onMounted, ref} from "vue";
import {
    Disclosure, DisclosureButton,
    DisclosurePanel,
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions
} from "@headlessui/vue";
import {ChevronUpDownIcon, DocumentChartBarIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../../../../store/index.js";
import {MinusIcon, PlusIcon} from "@heroicons/vue/20/solid/index.js";
import NotificationTemplateDrawer from "./NotificationTemplateDrawer.vue";
import ValidatedInput from "../../../../reuseable/form/inputs/ValidatedInput.vue";
const documentTypes = computed(() => store.state.printDocument.documentTypes);
const variables = computed(() => store.state.printDocument.variables);
import { MdEditor } from 'md-editor-v3';
import 'md-editor-v3/lib/style.css';
function initialValues(){
    return {
        id:null,
        name:null,
        html:'',
        type:'notification',
        metadata: {
            type: 'sms',
        }
    }
}
const documentType = ref(initialValues());
const documentTypeDrawerOpen = ref(false)
const selectedDocumentType = ref(null)
function openDocumentTypeDrawer(type) {
    documentTypeDrawerOpen.value = true;
    selectedDocumentType.value = type;
}
function closeDocumentTypeDrawer() {
    documentTypeDrawerOpen.value = false;
    selectedDocumentType.value = null;
}

function documentTypeCreated(type){
    if(type && !type.html){
        type.html = ''
    }
    documentType.value = type
}


function handleCancel(){
    if(!documentType.value?.id) return
    store.dispatch('printDocument/getDocumentType', documentType.value.id).then((res)=>{
        const data = res.data.data
        documentType.value.html = data.html || '';
    })
}

function saveDocument(){
    if(documentType.value && !documentType.value?.id){
        store.dispatch('notification/showErrorNotification', { message: 'Please select document or create new.' }, { root: true });
        return
    }

       store.dispatch('printDocument/createOrUpdateDocumentType', documentType.value).then((res) => {
           documentType.value = res.data.data;
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        })
        .catch((error) => {
            console.error('Error:', error);
            store.dispatch('notification/showErrorNotification', { message: error.message || 'Error saving document.' }, { root: true });
        });
}
onMounted(() => {
    Promise.all([ getDocumentTypes(), getVariables()])
})
function getVariables(){
    store.dispatch('printDocument/getVariable').then((res)=>{

    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    });
}
function getDocumentTypes() {
    store.dispatch('printDocument/getDocumentTypes', {url: `/templates?type=notification`}).then((res)=>{
        const firstDoc = res.data?.data?.find(i => i.type === 'notification') || { id: null, name: null, html: '' };
        if(firstDoc && !firstDoc.html){
            firstDoc.html = ''
        }
        documentType.value = firstDoc;
    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    });
}
function handleImageUpload(files, callback) {
    const promises = Array.from(files).map((file) => {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                resolve(e.target.result);
            };
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    });

    Promise.all(promises).then((base64Images) => {
        callback(base64Images);
    }).catch((err) => {
        console.error('Image to base64 failed', err);
        store.dispatch("notification/showErrorNotification", { message: "Image upload failed" }, { root: true });
    });
}

</script>
