<template>
        <div class="">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <a
                    v-for="tab in tabs"
                    :key="tab.name"
                    href="#"
                    @click.prevent="selectedTab = tab.name"
                    :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                        'group inline-flex items-center border-b-2 px-1 pb-4 text-sm font-medium']"
                    :aria-current="selectedTab === tab.name ? 'page' : undefined">
                    <span>{{ tab.name }}</span>
                </a>
            </nav>
        </div>
    </div>

    <br>
    <div class="flex" v-if="selectedTab === 'Feedback'">
        <aside class="flex overflow-x-auto border-b z-10 border-gray-900/5 lg:block lg:w-64 pr-8 lg:flex-none  lg:border-0">
            <div class="px-2 py-0 ">
            <div>
               <div class="flex items-center justify-between">
                   <h2 class="font-medium text-gray-900">Type</h2>
                   <div v-if="selectedType || selectedStatus" class="">
                       <button @click="clearFilters" class="text-sm text-indigo-600 hover:underline">Clear Filters</button>
                   </div>
               </div>
                <ul class="mt-4">
                    <li
                        v-for="option in typeOptions"
                        :key="option.value">
                        <div @click="getFeedbacks('type', option.value)" class="text-sm/6 flex items-center text-gray-700 whitespace-nowrap cursor-pointer hover:text-indigo-600 hover:bg-gray-50 font-medium rounded-md mb-1 px-3 py-2" :class="{ 'bg-gray-50 font-medium text-indigo-600': selectedType === option.value }">
                            <component :is="option.icon" class="h-5 w-5 mr-1.5" :class="option.iconColor" aria-hidden="true"/>
                            {{ option.label }}
                            <span v-if="option.count > 0" class="ml-1.5 h-5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">
                                {{ option.count }}
                            </span>
                        </div>
                    </li>

                </ul>
            </div>

            <div class="relative my-10">
                <div class="flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-gray-300" />
                </div>
            </div>
            <div>
                <h2 class="font-medium text-gray-900">Status</h2>
                <ul class="mt-4">
                    <li v-for="option in statusOptions" :key="option.value">
                        <div @click="getFeedbacks('status', option.value)" class="text-sm/6 flex items-center text-gray-700 whitespace-nowrap cursor-pointer hover:text-indigo-600 hover:bg-gray-50 font-medium rounded-md mb-1 px-3 py-2" :class="{ 'bg-gray-50 font-medium text-indigo-600': selectedStatus === option.value }">
                            <component :is="option.icon" class="h-4 w-4 mr-1.5" :class="option.iconColor" aria-hidden="true"/>
                            {{ option.label }}
                            <span v-if="option.count > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ option.count }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        </aside>
        <main class="px-4 sm:px-6 lg:flex-auto lg:px-0">
            <div class="grid max-w-4xl w-full  min-h-[90vh]  grid-cols-1 gap-x-8 gap-y-10 px-4 py-0 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="pb-12 col-span-full">
                <h2 class="text-xl font-semibold leading-7 text-gray-900">Feedbacks</h2>
                <p class="mt-1 text-sm/6 text-gray-500 ">Manage and update feedbacks for your business.</p>
                <div class="py-2 flex items-center justify-end gap-x-3 mb-5">
                    <button  v-has-permission="'create-feedback'"
                             type="button"
                        @click="openFeedbackDrawer(null)"
                        class="flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    >
                        <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                        Submit Feedback
                    </button>
                </div>
                <div v-for="(feedback, index) in feedbacks" :key="feedback?.id"  class="cursor-pointer flex items-start gap-4 p-4 py-6 bg-white border-b border-gray-200 min-h-40" :class="{ 'border-t': index === 0 }">
                    <div class="flex flex-col justify-between h-full">
                        <div class="flex flex-col items-center justify-center w-16 h-20 bg-gray-50 rounded-lg border border-gray-300 shadow-sm">
                            <ChevronUpIcon   @click.stop="checkUserAlreadyVoted(feedback) === 'upvote' ? '': submitVote(true, feedback.id) " :class="[checkUserAlreadyVoted(feedback) === 'upvote' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']" class="w-5 h-5 text-gray-500 hover:text-indigo-600 " aria-hidden="true" />
                            <span class="text-gray-900 font-semibold text-lg">{{ Math.max(0, feedback.votes.filter(v => v.is_upvote === 1).length - feedback.votes.filter(v => v.is_upvote === 0).length) }}</span>
                            <ChevronDownIcon @click.stop="checkUserAlreadyVoted(feedback) === 'downvote' ? '' : submitVote(false, feedback.id) " :class="[checkUserAlreadyVoted(feedback) === 'downvote' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']" class="w-5 h-5 text-gray-500 hover:text-indigo-600 " aria-hidden="true" />
                        </div>
                    </div>
                    <div class="flex-1" @click="openFeedbackCommentDrawer(feedback)">
                       <div class="">
                        <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                             <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10" v-if="feedback?.status">{{ $titleCase(feedback?.status) }}</span>
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10"><BugAntIcon  v-if="feedback.type === 'bug'" class="h-4 w-4 text-red-500 pr-1" aria-hidden="true" /><LightBulbIcon v-if="feedback.type === 'suggestion'" class="h-4 w-4 text-yellow-500 pr-1" aria-hidden="true" /><StarIcon v-if="feedback.type === 'feedback'" class="h-4 w-4 text-green-500 pr-1" aria-hidden="true" /> {{ $titleCase(feedback?.type) }}</span
                        </div></div>
                            <p class="text-sm text-gray-500">{{feedback.uid}}</p>
                            
                        </div>
                         <div class="flex gap-2 items-center">
                               <h2  :class="[feedback?.created_by?.user_id === user?.id ? 'cursor-pointer':'', 'block font-medium text-gray-900 my-2']">{{ feedback?.title }}</h2>
                           </div>
                       </div>
<!-- <span v-if="feedback.type === 'bug'">
                            <BugAntIcon class="h-5 w-5 text-red-500 my-2" aria-hidden="true" />
                            </span>
                               <span v-if="feedback.type === 'suggestion'">
                                <LightBulbIcon class="h-5 w-5 text-yellow-500 my-2" aria-hidden="true" />
                            </span>
                               <span v-if="feedback.type === 'feedback'">
                            <StarIcon class="h-5 w-5 text-green-500 my-2" aria-hidden="true" />
                           </span> -->
                        <div v-html="feedback.comment" class="text-sm text-gray-500"></div>
                        <div class="flex flex-col">
                            <div class="flex items-center gap-3">
                                <div class="text-sm font-medium text-gray-900 mt-2">{{ feedback?.created_by?.user_name }} </div>
                                <div class="text-sm text-gray-500 mt-2">
                                    {{ new Date(feedback?.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' , hour: 'numeric', minute: 'numeric' }) }}
                                </div>
                                <div class="flex justify-end  flex-1 items-end">
                                    <ChatBubbleBottomCenterIcon @click.stop="openFeedbackCommentDrawer(feedback)" class="h-5 w-5   cursor-pointer text-gray-700 ">  </ChatBubbleBottomCenterIcon> <span class="text-gray-500 text-sm pl-1">{{feedback.replies?.length}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>
                 <div v-if="feedbackPaginationLoading" class="py-6 w-full flex justify-center items-center flex-col " :class="[feedbackPaginationLoading ? '' : 'min-h-48']">
                     <Loader  :isLoading="feedbackPaginationLoading" />
                  </div>
            </div>
        </div>
        </main>
    </div>
    <FeedbackDrawer :open="feedbackDrawerOpen" @close="closeFeedbackDrawer" :selectedFeedbackForEdit="selectedFeedbackForEdit" />
    <FeedbackCommentDrawer :open="feedbackCommentDrawerOpen" @close="closeFeedbackCommentDrawer" :feedback="selectedFeedbackForComment" />
</template>

<script setup>
import FeedbackCommentDrawer from "./FeedbackCommentDrawer.vue";
import { ref, onMounted, inject, computed, onUnmounted } from 'vue';
import { PlusIcon, ChevronDownIcon, ChevronUpIcon ,BugAntIcon,LightBulbIcon, StarIcon, ChatBubbleBottomCenterIcon} from '@heroicons/vue/24/outline/index.js';
import FeedbackDrawer from './FeedbackDrawer.vue';
import '@vueup/vue-quill/dist/vue-quill.snow.css';
const user = computed(()=> store.state.user.data);
import Loader from "../reuseable/Loader.vue";
import store from '../../store';
import 'quill/dist/quill.snow.css';
import {HashtagIcon} from "@heroicons/vue/16/solid/index.js";
const feedbackDrawerOpen = ref(false);
const feedbackCommentDrawerOpen = ref(false);
const selectedFeedbackForComment = ref(false);
const setBreadcrumbs = inject('setBreadcrumbs');
const feedbacks = computed(() => store.state.feedback.data);
const stats = computed(() => store.state.feedback.stats);
const selectedFeedbackForEdit =  ref(null);
const feedbackScrollContainer = ref(null);
const feedbackPaginationLoading = ref(false);
const feedbackNextPage = computed(() => store.state.feedback.meta?.next);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Feedback', to: { name: 'FeedbackService' }, current: true },
    ]);
    store.dispatch('feedback/getFeedbacks');
    window.addEventListener('scroll', handleFeedbackScroll);
});
onUnmounted(() => {
   window.removeEventListener('scroll', handleFeedbackScroll);
});
const selectedType = ref(null);
const selectedStatus = ref(null);
const tabs = ref([
    { name: 'Feedback',  },
    { name: 'Road Map',  },
    { name: 'Announcment', },
    // { name: 'Reports', icon: DocumentChartBarIcon },
    // { name: 'Admin', icon: DocumentChartBarIcon },
])

const selectedTab = ref('Feedback')
const typeOptions = computed(() => {
    const types = [
        { value: 'bug', label: 'Bug', icon: BugAntIcon, iconColor: 'text-red-500' },
        { value: 'suggestion', label: 'Suggestion', icon: LightBulbIcon, iconColor: 'text-yellow-500' },
        { value: 'feedback', label: 'Feedback', icon: StarIcon, iconColor: 'text-green-500' }
    ];
    return types.map(type => ({
        ...type,
        count: stats.value.types?.[type.value] || 0
    }));
});

const statusOptions = computed(() => {
    const statuses = [
        { value: 'submitted', label: 'Submitted' },
        { value: 'under review', label: 'Under Review' },
        { value: 'planned', label: 'Planned' },
        { value: 'in development', label: 'In Development' },
        { value: 'delivered', label: 'Delivered' }
    ];
    return statuses.map(status => ({
        ...status,
        icon: HashtagIcon,
        iconColor: 'text-gray-500',
        count: stats.value.statuses?.[status.value] || 0
    }));
});
const openFeedbackDrawer = (feedback) => {
    if(!feedback){
        feedbackDrawerOpen.value = true;
        return
    }
    if(feedback && feedback.created_by?.user_id === user.value.id){
        feedbackDrawerOpen.value = true;
        selectedFeedbackForEdit.value = feedback
    }
};

const closeFeedbackDrawer = () => {
    feedbackDrawerOpen.value = false;
    selectedFeedbackForEdit.value= null
};
const openFeedbackCommentDrawer = (feedback) => {
    feedbackCommentDrawerOpen.value = true;
    selectedFeedbackForComment.value = feedback
};

const closeFeedbackCommentDrawer = () => {
    feedbackCommentDrawerOpen.value = false;
    selectedFeedbackForComment.value= null
};

function checkUserAlreadyVoted(feedback) {
     const userAlreadyVoted = feedback?.votes?.find(vote => vote?.user_id === user.value?.id);
    if(!userAlreadyVoted) return
    return userAlreadyVoted.is_upvote ? 'upvote' : 'downvote';

}
function submitVote(vote,feedbackId) {
    const payload = {
        feedback_id: feedbackId,
        data: {
            is_upvote: vote,
            votable_id: feedbackId,
            user_id: user.value?.id,
            user_type: 'tenant',
            tenant_id: null
        }
    }
    store.dispatch('feedback/voteFeedback', payload).then(() => {
    store.dispatch('notification/showSuccessNotification', { message: 'Voted Successfully' }, { root: true });
    }).catch(()=>{
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}

function getFeedbacks(triggeredType, value) {
    if (triggeredType === 'type') {
        selectedType.value = value;
    } else if (triggeredType === 'status') {
        selectedStatus.value = value;
    }

    let query = [];
    if (selectedType.value) query.push(`type=${selectedType.value}`);
    if (selectedStatus.value) query.push(`status=${selectedStatus.value}`);

    const url = `/feedbacks?${query.join('&')}`;
    store.commit('app/SetIsLoading', true, { root: true })
    store.dispatch('feedback/getFeedbacks', { url }).finally(() => {
        store.commit('app/SetIsLoading', false, { root: true });
    });
}

function clearFilters() {
    selectedType.value = null;
    selectedStatus.value = null;
    store.dispatch('feedback/getFeedbacks');
}


function handleFeedbackScroll() {
    const el = document.documentElement || document.body;
     
    if (!el || feedbackPaginationLoading.value) return;
    const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 20;
    if (nearBottom && feedbackNextPage.value) {
        feedbackPaginationLoading.value = true;
       store.dispatch('feedback/getFeedbacks', { url: feedbackNextPage.value })
        .finally(() => {
            feedbackPaginationLoading.value = false;
        });
    }
}

</script>
