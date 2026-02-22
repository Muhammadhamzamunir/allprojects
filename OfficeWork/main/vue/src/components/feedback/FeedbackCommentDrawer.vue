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
                            <DialogPanel class="pointer-events-auto w-screen max-w-3xl">
                                <form @submit.prevent="handleSubmit" class="flex h-full flex-col bg-white shadow-xl">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Feedback
                                                    </DialogTitle>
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
                                       <div class="flex-1 outline-none overflow-y-auto px-6 py-6 space-y-3 flex flex-col gap-x-6 gap-y-3 sm:max-w-full">
                                           <div v-if="feedback" class="w-full" >
                                                <div class="flex-1"> 
                                                    <div class="">
                                                        <div class="flex items-center justify-between">
                                                        <div class="flex items-center gap-2">
                                                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10" v-if="feedback?.status">{{ $titleCase(feedback?.status) }}</span>
                                                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10"><BugAntIcon  v-if="feedback.type === 'bug'" class="h-4 w-4 text-red-500 pr-1" aria-hidden="true" /><LightBulbIcon v-if="feedback.type === 'suggestion'" class="h-4 w-4 text-yellow-500 pr-1" aria-hidden="true" /><StarIcon v-if="feedback.type === 'feedback'" class="h-4 w-4 text-green-500 pr-1" aria-hidden="true" /> {{ $titleCase(feedback?.type) }}</span
                                                        </div></div>
                                                            <p class="text-sm text-gray-500">{{ feedback.uid }}</p>
                                                            
                                                        </div>
                                                        <div class="flex gap-2 items-center">
                                                            <h2 :class="[feedback?.created_by?.user_id === user?.id ? 'cursor-pointer':'', 'block font-medium text-gray-900 my-2']">{{ feedback?.title }}</h2>
                                                        </div>
                                                    </div>
                                                        <div v-html="feedback.comment" class="text-sm text-gray-500"></div>
                                                        <div class="flex flex-col">
                                                            <div class="flex items-center gap-3">
                                                                <div class="text-sm font-medium text-gray-900 mt-2">{{ feedback?.created_by?.user_name }} </div>
                                                                <div class="text-sm text-gray-500 mt-2">
                                                                    {{ new Date(feedback?.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' , hour: 'numeric', minute: 'numeric' }) }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                           </div>
                                           <div class="">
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
                                                        branding: false,
                                                        toolbar: 'undo redo | bold italic underline | bullist numlist | removeformat',
                                                        menubar: false,
                                                        height: 180,
                                                      }"
                                               />
                                           </div>
                                           <p v-if="v$.comment.$errors.length" v-for="error in v$.comment.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                           <p v-if="validation_errors?.comment" v-for="error in validation_errors?.comment" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                           <div class="flex-shrink-0   pt-5  bg-white z-10">
                                               <div class="flex justify-end space-x-3">
                                                   <button type="submit"
                                                           class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Submit</button>
                                               </div>
                                           </div>
                                       </div>
                                           <div class="relative w-full ">
                                               <div class=" flex items-center" aria-hidden="true">
                                                   <div class="w-full border-t border-gray-200" />
                                               </div>
                                           </div>
                                           <div class="w-full">
                                               <h2 class="block font-medium text-gray-900">
                                                   Activity
                                               </h2>
                                           </div>
                                           <div class="w-full">
                                               <div v-if="feedback && feedback.replies && feedback.replies.length"
                                                    class="flex flex-col items-start bg-white border-gray-200">
                                                   <div v-for="(reply, index) in feedback.replies.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))" :key="reply.id" :class="[ 'w-full py-4','flex flex-col gap-2 border-b border-gray-200', index === 0 ? 'border-t': '']" >
                                                       <div v-if="editingReplyId === reply.id">
                                                           <Editor
                                                               v-model="editableContent"
                                                               :init="{
                                                                skin: false,
                                                                content_css: false,
                                                                branding: false,
                                                                toolbar: 'undo redo | bold italic underline | bullist numlist | removeformat',
                                                                menubar: false
                                                              }"
                                                           />
                                                           <div class="mt-3 flex items-center  justify-end gap-2">
                                                               <button @click="cancelEditing"
                                                                       class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</button>
                                                               <button @click="saveEditedReply(reply)"
                                                                       class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                                           </div>
                                                       </div>
                                                       <div v-else class="group relative w-full">
                                                           <div v-html="reply.comment" class="text-sm text-gray-600"></div>
                                                           <div class="flex items-center gap-3 mt-1">
                                                               <div class="text-sm font-medium text-gray-900">{{ reply?.created_by?.user_name }}</div>
                                                               <div class="text-sm text-gray-500">
                                                                   {{ new Date(reply?.created_at).toLocaleDateString('en-US', {
                                                                   year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric'
                                                               }) }}
                                                               </div>

                                                               <!-- <div v-if="reply?.created_by?.user_id === user?.id"
                                                                    class="ml-auto opacity-0 mb-2 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
                                                                    @click="startEditing(reply)">
                                                                   <PencilSquareIcon class="h-5 w-5 text-gray-400"/>
                                                               </div> -->
                                                           </div> </div>
                                                   </div>
                                               </div>
                                               <div v-else class="text-sm border-t border-gray-200 text-gray-400 italic py-4">
                                                   No replies yet.
                                               </div>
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
import { ref, watch,reactive,computed } from 'vue'
const props = defineProps(['open','feedback'])
const emit = defineEmits(['close']);
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {BugAntIcon, LightBulbIcon, StarIcon,PencilSquareIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../store/index.js";
const editorRef = ref(null);
import Editor from "@tinymce/tinymce-vue";
const user = computed(() => store.state.user.data);
const editingReplyId = ref(null);
const editableContent = ref('');
const closeDrawer = () => {
    Object.assign(model,initialStates())
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
const startEditing = (reply) => {
    editingReplyId.value = reply.id;
    editableContent.value = reply.comment;
};

const cancelEditing = () => {
    editingReplyId.value = null;
    editableContent.value = '';
};
function initialStates() {
    return {
        id: null,
        type: 'comment',
        comment: null,
        user_id: user.value?.id,
        user_type:'tenant',
        parent_id: null,
        tenant_id:null,
        created_by: {
            user_id: user.value?.id,
            user_name:user.value?.full_name,
        }
    }

}

const model = reactive(initialStates())
const rules = computed(() => ({
            comment: {
                required: helpers.withMessage('Comment is required', required),
            },
        }))
const v$ = useVuelidate(rules, model)
const validation_errors = ref({});
watch(user, (newUser) => {
    model.user_id = newUser?.id
    model.created_by = {
        user_id: newUser?.id,
        user_name: newUser?.full_name,
    }
})

watch(()=>props.feedback, (newVal) => {
     if(newVal){
         model.parent_id = newVal?.id
     }
})
const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if(result){
        store.dispatch('feedback/createOrUpdateFeedback', model).then((res) => {
            if (props.feedback && Array.isArray(props.feedback.replies)) {
                props.feedback.replies.push(res.data.data);
            } else if (props.feedback) {
                props.feedback.replies = [res.data.data];
            }
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            store.dispatch('feedback/getFeedbacks');
            editorRef.value?.setContent('');
            v$.value.$reset();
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
const saveEditedReply = (reply) => {
    store.dispatch('feedback/createOrUpdateFeedback', {
        id: reply.id,
        comment: editableContent.value,
    }).then(() => {
        reply.comment = editableContent.value;
        editingReplyId.value = null;
        editableContent.value = '';
        v$.value.$reset();
        store.dispatch('notification/showSuccessNotification', { message: 'Updated Successfully' }, { root: true });
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
};

</script>
