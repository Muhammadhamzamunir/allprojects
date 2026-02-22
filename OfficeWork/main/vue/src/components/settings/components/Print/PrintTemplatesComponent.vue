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
                                        <ListboxOption as="template" v-for="(type, key) in documentTypes.filter((i)=>i.type === 'print')" :key="key" :value="type"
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

                <div>
                    <Editor
                      
                        :id="documentType.id"
                        v-model="documentType.html"
                        :init="{
                        setup(editor) {
                          editorRef = editor;
                          editor.on('Change Input Undo Redo', () => {
                            documentType.html = editor.getContent();
                          });
                        },
                        skin: false,
                        width:'98%',
                        height:'13.20in',
                        content_css: false,
                        branding: false,
                        promotion: false,
                        toolbar_mode: 'sliding',
                         plugins: [
                          'anchor', 'advlist', 'autolink', 'charmap', 'code', 'codesample', 'fullscreen',
                          'insertdatetime', 'image', 'link', 'lists',  'searchreplace',
                          'table', 'visualblocks', 'wordcount'
                        ],
                         resize: false,
                        toolbar: 'undo redo | styles | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',

                        tinycomments_mode: 'embedded',
                        tinycomments_author: 'Fixitize',
                        file_picker_callback: imageFilePicker,
                      }"
                    />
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
    <DocumentTypeDrawer :open="documentTypeDrawerOpen"  :selectedType="selectedDocumentType" @documentTypeCreated="documentTypeCreated" @close="closeDocumentTypeDrawer" />
</template>

<script setup>
import {computed, nextTick, onMounted, ref, watch} from "vue";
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
import Editor  from '@tinymce/tinymce-vue'
import DocumentTypeDrawer from "./DocumentTypeDrawer.vue";
import store from "../../../../store/index.js";
import {MinusIcon, PlusIcon} from "@heroicons/vue/20/solid/index.js";
const documentTypes = computed(() => store.state.printDocument.documentTypes);
const variables = computed(() => store.state.printDocument.variables);
const documentType = ref({
    id:null,
    name:null,
    html:null,
    type: 'print',
    metadata: {
        size: 'A4',
        height_unit: 'in',
        width_unit: 'in',
        height: 11.69,
        width: 8.27,
    }
});
const editorRef = ref(null);
const documentTypeDrawerOpen = ref(false)
const selectedDocumentType = ref(null)
onMounted(() => {
   Promise.all([ getDocumentTypes(), getVariables()])
})
watch(() => documentType.value.id, () => {
    nextTick(() => {
        setTimeout(()=>{
            if (editorRef.value) {
                editorRef.value?.setContent(documentType.value.html || '');
            }
        }, 50)
    });
});
watch(
    () => [documentType.value.id,documentType.value.metadata?.size, documentType.value.metadata?.width, documentType.value.metadata?.height, documentType.value.metadata?.width_unit, documentType.value.metadata?.height_unit],
    ([,, w, h, wu, hu]) => {
        nextTick(() => {
            setTimeout(()=>{
                if (editorRef.value) {
                    const widthStr = w + wu;
                    const heightStr = h + hu;
                    const container = editorRef.value.getContainer?.();
                    const iframe = editorRef.value?.iframeElement;
                    if (container) {
                        container.style.width = '98%';
                        container.style.height = '13.20in';
                    }
                    if (iframe && iframe.contentDocument && iframe.contentDocument.body) {
                        iframe.contentDocument.body.style.width = widthStr;
                        iframe.contentDocument.body.style.height = heightStr;
                        iframe.contentDocument.body.style.overflow = 'auto';
                        iframe.contentDocument.body.style.border = '1px dashed rgba(169, 169, 169, 0.5)';
                        iframe.contentDocument.body.style.margin = 'auto';
                        iframe.contentDocument.body.style.marginTop = '2px';
                        // iframe.contentDocument.body.style.display = 'flex';
                        // // iframe.contentDocument.body.style.justifyContent = 'center';
                        // // iframe.contentDocument.body.style.alignItems = 'center';

                    }
                }
            }, 50)
        });
    }
);



function openDocumentTypeDrawer(type) {
    documentTypeDrawerOpen.value = true;
    selectedDocumentType.value = type;
}
function closeDocumentTypeDrawer() {
    documentTypeDrawerOpen.value = false;
    selectedDocumentType.value = null;
}

function documentTypeCreated(type){
    documentType.value = type
    nextTick(() => {
       setTimeout(()=>{
           if (editorRef.value) {
               editorRef.value?.setContent(type.html || '');
           }
       }, 50)
    });
}

function imageFilePicker(callback, value, meta) {
    if (meta.filetype === 'image') {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');

        input.onchange = function () {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function () {
                callback(reader.result, { alt: file.name });
            };
            reader.readAsDataURL(file);
        };

        input.click();
    }
}

function handleCancel(){
    if(!documentType.value?.id) return
    store.dispatch('printDocument/getDocumentType', documentType.value.id).then((res)=>{
        const data = res.data.data
        documentType.value.html = data.html || '';
        nextTick(() => {
            setTimeout(()=>{
                if (editorRef.value) {
                    editorRef.value?.setContent(data.html || '');
                }
            }, 50)
        });
    })
}

function getDocumentTypes() {
    store.dispatch('printDocument/getDocumentTypes',{url: `/templates?type=print`}).then((res)=>{
        const firstDoc = res.data?.data?.find(i => i.type === 'print') || { id: null, name: null, html: null };
        documentType.value = firstDoc;

        nextTick(() => {
           setTimeout(()=>{
               if (editorRef.value && firstDoc) {
                   editorRef.value?.setContent(firstDoc.html || '');
               }
           }, 50)
        });
    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    });
}

function saveDocument(){
    if(documentType.value && !documentType.value?.id){
        store.dispatch('notification/showErrorNotification', { message: 'Please select document or create new.' }, { root: true });
        return
    }
    store.dispatch('printDocument/createOrUpdateDocumentType', documentType.value)
        .then(() => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        })
        .catch((error) => {
            console.error('Error:', error);
            store.dispatch('notification/showErrorNotification', { message: error.message || 'Error saving document.' }, { root: true });
        });
}
// function processBase64ImagesAndReplace(html) {
//     const base64ImgRegex = /<img[^>]+src="data:image\/([^;]+);base64,([^"]+)"[^>]*>/g;
//     const matches = [...html.matchAll(base64ImgRegex)];
//
//     // Use Promise chaining for sequential processing
//     let promise = Promise.resolve(html);
//
//     matches.forEach((match) => {
//         const fullTag = match[0];
//         const fileType = match[1];
//         const base64Data = match[2];
//         const dataUrl = `data:image/${fileType};base64,${base64Data}`;
//
//         const byteString = atob(base64Data);
//         const byteLength = byteString.length;
//         const sizeInKB = byteLength / 1024;
//         const sizeInMB = sizeInKB / 1024;
//         const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;
//
//         const fileData = {
//             name: `${Date.now()}.${fileType}`,
//             type: `image/${fileType}`,
//             size: formattedSize,
//             content: dataUrl
//         };
//
//         promise = promise.then((currentHtml) => {
//             return store.dispatch('image/uploadImage', fileData).then((response) => {
//                 const uploadedUrl = response.data.url;
//                 return currentHtml.replace(dataUrl, uploadedUrl);
//             });
//         });
//     });
//
//     return promise;
// }
// function processBase64ImagesAndReplace(html) {
//     const base64ImgRegex = /<img[^>]+src="(data:image\/[^;]+;base64,[^"]+)"[^>]*>/g;
//     const matches = [...html.matchAll(base64ImgRegex)];
//
//     if (!matches.length) return Promise.resolve(html); // No base64 images
//
//     const timestamp = Date.now();
//
//     const base64Images = matches.map((match, index) => {
//         const dataUrl = match[1];
//         const base64Data = dataUrl.split(',')[1];
//         const fileType = dataUrl.match(/data:image\/([^;]+);/)[1];
//         const byteString = atob(base64Data);
//         const sizeInKB = byteString.length / 1024;
//         const formattedSize = sizeInKB > 1024
//             ? `${(sizeInKB / 1024).toFixed(2)} MB`
//             : `${sizeInKB.toFixed(2)} KB`;
//
//         const name = `${timestamp}-${index}.${fileType}`;
//
//         return {
//             index,
//             name,
//             type: `image/${fileType}`,
//             size: formattedSize,
//             content: dataUrl,
//         };
//     });
//
//     return store.dispatch('image/uploadMultiple', base64Images)
//         .then((response) => {
//             const updatedHtml = base64Images.reduce((htmlAcc, img) => {
//                 const uploaded = response.data.find(file => file.name === img.name);
//                 if (uploaded) {
//                     return htmlAcc.replace(img.original, uploaded.content);
//                 }
//                 return htmlAcc;
//             }, html);
//
//             return updatedHtml;
//         })
//         .catch((error) => {
//             console.error("Image upload failed:", error);
//             throw new Error("Batch image upload failed");
//         });
// }

function getVariables(){
  store.dispatch('printDocument/getVariable').then((res)=>{

  }).catch(() => {
    store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
  });
}
</script>
