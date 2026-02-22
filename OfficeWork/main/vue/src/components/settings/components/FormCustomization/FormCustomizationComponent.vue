<template>
    <div class="pb-6 border-b border-gray-300">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Form Customization</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Create and manage dynamic form fields.</p>
    </div>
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
    <div v-if="$equal(selectedTab.value, 'services')">
        <div class="grid sm:grid-cols-2 gap-5 ">
            <div class="mt-4 grid grid-cols-12 gap-5">
                <div class="mt-2 col-span-5">
                    <label for="fieldType" class="block text-sm font-medium text-gray-700">Field Type</label>
                    <select id="fieldType" v-model="newField.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="text">Text</option>
                        <option value="select">Select</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="textarea">Text Area</option>
                    </select>
                </div>
                <div class="mt-2 col-span-5">
                    <label for="fieldName" class="block text-sm font-medium text-gray-700">Field Name</label>
                    <input id="fieldName" v-model="newField.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                </div>
                <div class="mt-2 col-span-5">
                    <input type="checkbox" id="required" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600" v-model="newField.required"
                    />
                    <label for="required" class="ml-2 text-sm font-medium text-gray-700">Is Required</label>
                </div>
                <div v-if="newField.type === 'select'" class="mt-4 col-span-5">
                    <label for="selectOptions" class="block text-sm font-medium text-gray-700">Select Options</label>
                    <input id="selectOptions" v-model="newField.optionInput" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Enter options separated by commas (e.g., Option 1, Option 2)"
                    />
                </div>
                <div class="mt-4 col-span-10">
                    <button @click="addField" class="px-4 py-2 bg-indigo-600 text-white text-sm hover:bg-indigo-500 rounded-md">
                        Add Field
                    </button>
                </div>
            </div>

            <div v-if="formFields.length > 0" class="mt-10">
                <h3 class="text-lg font-semibold">Generated Form</h3>
                <form>
                    <div v-for="(field, index) in formFields" :key="index" class="p-2">
                        <FormKit
                            :type="field.type"
                            :name="field.name"
                            :label="field.name"
                            :required="field.required"
                            :class="field.class"
                            :options="field.options || []"
                        />
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div v-show="$equal(selectedTab.value, 'work_order')">
        <WorkorderFormCustomization  />
    </div>
</template>

<script setup>
import {computed, inject, onMounted, ref} from 'vue';
import { FormKit } from '@formkit/vue';
import WorkorderFormCustomization from "./WorkorderFormCustomization.vue";
const newField = ref({
    type: 'text',
    name: '',
    required: false,
    options: [],
    class: '',
    optionInput: '',
});

const formFields = ref([]);
const tabs = ref([
    { name: 'Work Order', value: 'work_order',  current: true },
    // { name: 'Services', value: 'services',  current: false },
]);
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Form Customization', to: { name: 'FormCustomizationSetting' }, current: true },
    ]);
});
const selectedTab = computed(() => {
    return tabs.value.find(tab => tab.current);
});
function switchTab(event) {
    const selectedTabName = event.target.value;
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTabName;
    });
}
function selectTab(selectedTab) {
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTab.name;
    })
}


const addField = () => {
    if (newField.value.type === 'select' && newField.value.optionInput) {
        newField.value.options = newField.value.optionInput.split(',').map(option => option.trim());
    }
    formFields.value.push({ ...newField.value });
    newField.value.name = '';
    newField.value.required = false;
    newField.value.class = '';
    newField.value.options = [];
    newField.value.optionInput = '';
};

</script>

