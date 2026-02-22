<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="handleSubmit"
                                      class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Feedback </DialogTitle>
                                                    <p class="text-sm text-gray-500">Help us improve your experience by sharing your thoughts.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6  ">
                                            <div class="sm:col-span-3">
                                                <label for="type" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                                <div class="mt-2.5 sm:flex sm:items-center sm:space-x-10 sm:space-y-0">
                                                    <div v-for="option in options" :key="option.value" class="flex items-center">
                                                        <input :id="option.value" name="notification-method" type="radio" :value="option.value" v-model="model.type" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                        <label :for="option.value" class="ml-3  text-sm/6 flex  font-medium text-gray-900 whitespace-nowrap">
                                                            {{ option.label }}
                                                           <span v-if="option.icon" class="ml-1.5 text-gray-500" >
                                                                <component :is="option.icon" class="h-5 w-5" :class="option.iconColor" aria-hidden="true" />
                                                           </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-full">
                                                <ValidatedInput type="text" name="title" label="Title of your post"
                                                                placeholder="" v-model="model.title" :isRequired="true" :client-validation-errors="v$.title.$errors"
                                                                :validation-errors="validation_errors?.title" />
                                            </div>
                                            <div class="sm:col-span-full h-full">
                                                <label for="type" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Leave your comments here <span class="text-red-600 text-[15px]">*</span></label>
                                                <div>
                                                    <Editor
                                                        :id="model.id"
                                                        v-model="model.comment"
                                                        :init="{
                                                            setup(editor) {
                                                              editorRef = editor;
                                                            },
                                                            skin: false,
                                                            content_css: false,
                                                            height: 250,
                                                            branding: false,
                                                            promotion: false,
                                                            toolbar_mode: 'sliding',
                                                             plugins: [
                                                              'anchor', 'advlist', 'autolink', 'charmap', 'code', 'codesample', 'fullscreen',
                                                              'insertdatetime', 'image', 'link', 'lists', 'searchreplace',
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
<!--                                                <QuillEditor ref="quillEditorRef" theme="snow" class="rounded-b-md"  v-model:content="model.comment"  />-->
                                                <p v-if="v$.comment.$errors.length" v-for="error in v$.comment.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                <p v-if="validation_errors?.comment" v-for="error in validation_errors?.comment" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6 bg-white z-10">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit" v-show="saveButtonRef"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { ref, watch, reactive, computed, inject} from 'vue'
const props = defineProps(['open','selectedFeedbackForEdit'])
const emit = defineEmits(['close']);
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {BugAntIcon,LightBulbIcon, StarIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../store/index.js";
import Editor from "@tinymce/tinymce-vue";
const user = computed(() => store.state.user.data);
const quillEditorRef = ref(null);
const editorRef = ref(null);
const options = [
    {
        value: 'bug',
        label: 'Report a bug',
        iconColor: 'text-red-500',
        icon: BugAntIcon,
    },
    {
        value: 'suggestion',
        label: 'Make a suggestion',
        iconColor: 'text-yellow-500',
        icon: LightBulbIcon,
    },
    {
        value: 'feedback',
        label: 'Feedback for founders',
        iconColor: 'text-green-500',
        icon: StarIcon,
    },
]
const closeDrawer = () => {
    Object.assign(model,initialStates())
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
function initialStates() {
    return {
        id: null,
        type: 'bug',
        status: 'submitted',
        title:'',
        comment: null,
        created_by: {
            user_id: user.value?.id,
            user_name:user.value?.full_name,
        }
    }

}

const model = reactive(initialStates())
const rules = computed(() => ({
            title: {
                required: helpers.withMessage('Title is required', required),
            },
            comment: {
                required: helpers.withMessage('Comment is required', required),
            },
        }))
const v$ = useVuelidate(rules, model)
const validation_errors = ref({});

watch(user, (newUser) => {
      model.created_by = {
          user_id: newUser?.id,
          user_name: newUser?.full_name,
      }
})
watch(()=>props.selectedFeedbackForEdit, (newVal) => {
      Object.assign(model, newVal);
})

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



const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if(result){
        return  store.dispatch('feedback/createOrUpdateFeedback',  model).then(() => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            closeDrawer()
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });

    }
}

const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal)=>{
    const hasCreatePermission = checkPermission('create-feedback');
    const hasEditPermission = checkPermission('edit-feedback');
    const hasFeedback = props.selectedFeedbackForEdit;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasFeedback ==='object' ? Object.keys(hasFeedback).length === 0 : !hasFeedback)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasFeedback ==='object' ? Object.keys(hasFeedback).length > 0 : hasFeedback)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>
