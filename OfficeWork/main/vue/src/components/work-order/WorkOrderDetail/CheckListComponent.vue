<template>
    <div class="w-full flex-none gap-x-4">
        <div class="flex gap-x-3 pb-2">
            <Listbox class="w-1/2" as="div" v-model="item.checklist">
                <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Checklist Type</ListboxLabel>
                <div class="relative mt-2">
                    <ListboxButton @click="getChecklists"
                        class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm sm:leading-6">
                        <span class="flex items-center">
                            <span class="ml-3 block truncate">{{
                                (item?.checklist?.type ?? 'None')
                                }}</span>
                        </span>
                        <span class="pointer-events-none absolute inset-y-0 right-0 ml-3 flex items-center pr-2">
                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                        </span>
                    </ListboxButton>

                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                        leave-to-class="opacity-0">
                        <ListboxOptions 
                            class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                            <ListboxOption v-if="!loading" as="template" :value="null" v-slot="{ active, selected }">
                                <li
                                    :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                    <div class="flex items-center">
                                        <span
                                            :class="[selected ? 'font-semibold' : 'font-normal', 'ml-3 block truncate']">{{
                                                $titleCase('none')
                                            }}</span>
                                    </div>
                                    <span v-if="selected"
                                        :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                    </span>
                                </li>
                            </ListboxOption>
                            <ListboxOption v-if="!loading" as="template" v-for="(type, key) in checklist_types" :key="key" :value="type"
                                v-slot="{ active, selected }">
                                <li
                                    :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                    <div class="flex items-center">
                                        <span
                                            :class="[selected ? 'font-semibold' : 'font-normal', 'ml-3 block truncate']">{{
                                                (type.type)
                                            }}</span>
                                    </div>

                                    <span v-if="selected"
                                        :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                    </span>
                                </li>
                            </ListboxOption>
                            <ListboxOption v-if="loading"  class=" inset-0 py-6 min-h-16 flex items-center justify-center">
                            <Loader :isLoading="loading"></Loader>
                        </ListboxOption>
                        </ListboxOptions>

                    </transition>
                </div>
            </Listbox>
            <div class="w-1/2">
                <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Items(s)</label>
                <div class="mt-2 flex rounded-md shadow-sm">
                    <div class="relative flex flex-grow items-stretch focus-within:z-10">
                        <input type="text" name="new-item" v-model="newTask"
                            class="block w-full rounded-none rounded-l-md border-0 py-1.5 pl-4 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            placeholder="i.e New Task" />
                    </div>
                    <button type="button" @click="addNewTask"
                        class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                        Add
                    </button>
                </div>
            </div>
        </div>
        <template v-if="item?.tasks?.length > 0">
            <div class="w-full px-3">
                <div :class="['ring-1 ring-inset ring-gray-200', isExpanded ? 'rounded-t rounded-br' : ' rounded']">
                    <div class="flex justify-between items-center text-sm leading-6" @click="isExpanded = !isExpanded">
                        <strong class="font-semibold ps-2">
                            Tasks
                            <span class="ml-4 text-gray-700">
                                <span class="text-green-400">{{ checkedCount }}</span> / {{ item?.tasks.length }}
                            </span>
                        </strong>
                        <span
                            class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md  px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            <BarsArrowDownIcon v-if="!isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400"
                                aria-hidden="true" />
                            <BarsArrowUpIcon v-if="isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400"
                                aria-hidden="true" />
                        </span>
                    </div>
                </div>

                <Collapse :when="isExpanded" class="rounded-bottom ring-1 ring-inset ring-gray-200 mr-[41px]">
                    <div class="px-4 py-2 ">
                        <div v-for="(task, index) in item?.tasks" :key="task?.id"
                            class="relative mb-2 flex items-center gap-x-1 px-2 py-2 hover:bg-gray-100 border-gray-400 rounded border-l-4">
                            <div class="flex h-6 items-center">
                                <input id="offers" aria-describedby="offers-description" :name="task?.name"
                                    type="checkbox" :checked="task?.checked" @change="updateTask(index)"
                                    class="h-5 w-5 cursor-pointer rounded border-gray-300 text-gray-600 focus:ring-gray-600" />
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <span :id="task?.id" class="font-medium text-gray-900">{{ (task?.name) }}</span>
                            </div>
                        </div>
                    </div>
                </Collapse>

            </div>
        </template>

        <template v-if="item?.checklist?.groups">
            <div v-for="list in item.checklist.groups">
                <Checklist class="w-full pt-2 px-3" :checklists="list.groups || {}" @updateChecklist="updateChecklist"><template #title>{{ (list.name)
                }}</template>
                </Checklist>
            </div>
        </template>
    </div>
</template>

<script setup>
import { PlusIcon, BarsArrowDownIcon, BarsArrowUpIcon } from '@heroicons/vue/20/solid'
import { CheckIcon, ChevronUpDownIcon } from '@heroicons/vue/20/solid'
import { ref, computed, onMounted } from 'vue'
import { Listbox, ListboxButton, ListboxOptions, ListboxOption, ListboxLabel } from '@headlessui/vue'
import Checklist from '../../reuseable/Checklist.vue';
import { Collapse } from 'vue-collapsed';
import Loader from '../../reuseable/Loader.vue';
import store from '../../../store';
const props = defineProps(['item']);
const isExpanded = ref(true);
const checklist_types = computed(() => {
    return store.state.checklists.data
})
const loading = ref(false);
onMounted(() => {
    // getChecklists()
})
const checkedCount = computed(() => {
    return Array.isArray(props.item?.tasks)
        ? props.item.tasks.filter(task => task.checked).length
        : 0;
});
const newTask = ref(null);
const addNewTask = () => {
    if (newTask.value) {
        if (!props.item.tasks) {
            props.item.tasks = []
        }
        props.item.tasks?.push({
            id: null,
            name: newTask.value,
            checked: false
        })
        newTask.value = null
    }
}
function getChecklists() {
    loading.value = true;
    store.dispatch('checklists/get').catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Checklists' }, { root: true });
    }).finally(() => {
        loading.value = false;
    });
}
function updateTask(index) {
    props.item.tasks[index].checked = !props.item.tasks[index].checked
}

function updateChecklist(data) {
     props.item.checklist.groups.map( group => {
            return replaceValueInChecklistItem(group.groups, data)
        })
}
function replaceValueInChecklistItem(groups, data){
    return groups.filter(item => {
        if (item.is_type_of === "group") {
            item.items = replaceValueInChecklistItem(item.items, data);
            return true;
        }
        if (item.is_type_of === "item") {
            if (item.id === data.data.id) {

                if (data.key === 'remove'){
                    return false;
                }
                item[data.key] = data.value;
                if (!data.value) {
                    item.users = [];
                    return true;
                }

                const userExists = item.users.find(user => user.id === data.user.id);
                if (!userExists) {
                    item.users.push(data.user);
                }
            }
        }
        return true;
    });
}
</script>
