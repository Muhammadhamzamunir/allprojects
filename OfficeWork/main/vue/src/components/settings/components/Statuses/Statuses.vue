    <template>
    <div class="pb-6 border-b border-gray-300">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Statuses</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Create and manage work order and lead statuses.</p>
    </div>
    <div>
        <div class="sm:hidden">
            <label for="tabs" class="sr-only">Select a tab</label>
            <select @change="switchTab($event)" id="tabs" name="tabs"
                    class="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                <option v-for="tab in tabs" :key="tab.name" :value="tab.name" :selected="tab.current">{{tab.name}}
                </option>
            </select>
        </div>
        <div class="hidden sm:block">
            <div class=" ">
                <nav class="border-b border-gray-300 -mb-px flex space-x-8" aria-label="Tabs">
                    <a v-for="tab in tabs" :key="tab.name" @click.prevent="selectTab(tab)"
                       :class="[tab.current ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 px-1 cursor-pointer py-4 text-sm font-medium']"
                       :aria-current="tab.current ? 'page' : undefined">{{ tab.name }}</a>
                </nav>
            </div>
        </div>
        <button @click="openAddOrEditDrawer" v-has-permission="'create-status-groups'"
                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-4 "> + Add Status Group
        </button>
        <div class="">
            <div class="my-3" v-for="(group, key) in statusGroups" :key="key">
                <div class="bg-gray-100 px-3 py-3 flex justify-between  ">
                    <div class="flex items-center">
                        <h2 class="font-semibold text-sm text-gray-900 ">
                            {{ (group.name) }}
                        </h2>
                    </div>

                    <Menu  as="div" class="relative  inline-block text-left">
                        <div>
                            <MenuButton class="flex items-center rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                <span class="sr-only">Open options</span>
                                <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                            </MenuButton>
                        </div>
                        <transition enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95">
                            <MenuItems
                                class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <div class="py-1">
                                    <MenuItem v-slot="{ active }">
                                        <a href="#"
                                           :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']"
                                           @click="editGroup(group)">Edit</a>
                                    </MenuItem>
                                    <MenuItem  v-if="!group.default" v-slot="{ active }">
                                        <a href="#"
                                           :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']"
                                           @click="deleteGroup(group)">Delete</a>
                                    </MenuItem>

                                </div>
                            </MenuItems>
                        </transition>
                    </Menu>
                </div>
                <div class="  px-4">
                    <ul role="list" class=" divide-y divide-gray-100  border-gray-200 text-sm leading-6 ">

                        <li v-if="group.statuses.length>0" v-for="status in group.statuses" :key="status.id"
                            class="flex justify-between gap-x-6 py-2 px-2 hover:bg-gray-50">
                            <div class="font-normal  flex-1">
                                <span
                                    class="inline-flex items-center justify-center min-w-64 rounded-md bg-gray-400/10 px-2 py-1 text-xs font-medium ring-1 ring-inset ring-gray-400/20 text-white  "
                                    :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                <span v-if="status.default" class="text-[11px] text-gray-400 ml-2">(Default)</span>
                            </div>
                            <div  class="font-normal text-gray-500 flex items-center gap-2  text-sm">

<!--                                <button v-if="!status.default" @click="deleteStatus(status)" type="button"-->
<!--                                        class="px-3 font-semibold text-indigo-600 hover:text-indigo-500 ">Delete-->
<!--                                </button>-->
                                <button @click="openDrawer(status,group)" type="button"
                                        class="font-semibold text-indigo-600 hover:text-indigo-500  ">
                                    View
                                </button>
                            </div>
                        </li>
                    </ul>
                    <div class="flex border-t border-gray-100 pt-2">
                        <button @click="openDrawer({},group)" type="button" v-has-permission="'create-statuses'"
                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span
                            aria-hidden="true">+</span> Add status
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="statusGroups.length <= 0" class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
            <p class="mt-4 font-semibold text-gray-900">No records found</p>
            <p class="mt-2 text-gray-500">We couldn’t find status group. Please add new status group.</p>
        </div>
    </div>
    <AddorEditStatuesDrawer :open="addOrEditDrawer" :selectedTab="selectedTab" @close="closeAddOrEditDrawer"/>
    <StatusDrawer :open="drawerOpen" :selectedStatus="selectedStatus" :statusArray="statusGroups"
                  :selectedGroup="selectedGroup" @close="closeDrawer" @updateData="updateData"/>
</template>

<script setup>
import {ref, computed, inject, onMounted, watch} from 'vue';
import {Menu, MenuButton, MenuItem, MenuItems, Switch, SwitchGroup, SwitchLabel} from '@headlessui/vue'
import { EllipsisVerticalIcon      } from '@heroicons/vue/20/solid'
import StatusDrawer from "../Statuses/StatusDrawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import AddorEditStatuesDrawer from "./AddorEditStatuesDrawer.vue";
import store from "../../../../store/index.js";
import router from "../../../../router/router.js";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    // getStatusGroups('work_order')
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Statuses', to: { name: 'StatusesSetting' }, current: true },
    ]);
});

function getStatusGroups(type){
    store.dispatch('statusGroup/get', { url: `/status-groups?groupable_type=${type}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

let statusGroupsArray = computed((() => store.state.statusGroup.data))

watch(() => store.state.statusGroup.data, (newVal, oldVal) => {
    statusGroupsArray.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
})

const selectedGroup= ref()
const statusGroups = ref(statusGroupsArray)
const tabs = ref([
    { name: 'Work Order', value: 'work_order',  current: true },
    { name: 'Leads', value: 'leads',  current: false },
    { name: 'Estimate', value: 'estimate',  current: false },
    { name: 'Invoice', value: 'invoice',  current: false },
    { name: 'Sale', value: 'sale',  current: false },
]);
const selectedTab = computed(() => {
    return tabs.value.find(tab => tab.current);
});
function switchTab(event) {
    const selectedTabName = event.target.value;
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTabName;
    });
    switchTabData(selectedTabName)
}
function selectTab(selectedTab) {
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTab.name;
    })
    switchTabData(selectedTab)
}

function switchTabData(selectedTab){
    router.push({ path: '/settings/statuses', hash: `#${selectedTab.name}` });
    // getStatusGroups(selectedTab.value)
}

function updateData(data){
     statusGroups.value = data.value
}

const addOrEditDrawer = ref(false)
const drawerOpen = ref(false);
const selectedStatus = ref(null);
const openAddOrEditDrawer=()=>{
    store.state.statusGroup.status_group = {}
    addOrEditDrawer.value = true;
}
const closeAddOrEditDrawer=()=>{
    addOrEditDrawer.value = false;
}
const openDrawer = (status,group) => {
    selectedStatus.value = status;
    selectedGroup.value=group.id
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedStatus.value=null
    selectedGroup.value =null
};
const editableGroup = ref(null)
function editGroup(group){
    store.state.statusGroup.status_group = group
    addOrEditDrawer.value = true;
}
function updateVisibility(value, status){
    store.dispatch('status/updateOrCreate', {...status, is_visible:value}).then( () => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

function deleteStatus(status) {
    store.dispatch('status/delete', status).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        closeDrawer();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Status' }, { root: true });
    });
}
function deleteGroup(group){
    console.log(group);
    store.dispatch('statusGroup/delete', group).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Status' }, { root: true });
    });
}
function setActiveTabFromHash() {
    const hash = router.currentRoute.value.hash.replace('#', '');
    if (tabs.value.some((tab) => tab.name === hash)) {
        tabs.value.forEach(tab => {
            tab.current = tab.name === hash;
        });
        getStatusGroups(selectedTab.value.value)
    } else {
        tabs.value.forEach(tab => {
            tab.current = tab.name === 'Work Order';
        });
        getStatusGroups(selectedTab.value.value)
    }
}

watch(() => router.currentRoute.value.hash, (newHash) => {
    if(newHash) setActiveTabFromHash();

}, { immediate: true });
</script>
