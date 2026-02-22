<template>
    <div class="w-full max-w-4x">
        <div class="space-y-1">

                <Combobox    name="items" multiple>
                    <ComboboxLabel v-if="!dontShowtitle" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">
                        {{ title }}
                    </ComboboxLabel>

                    <div class="relative">
                        <span class="inline-block w-full rounded-md shadow-sm">
                            <div style="z-index: 10"
                                class="relative w-full cursor-default z-10 rounded-md border border-gray-300 bg-white py-1.5 pl-3 pr-10 text-left transition duration-150 ease-in-out focus-within:border-blue-700 focus-within:outline-none focus-within:ring-1 focus-within:ring-blue-700 sm:text-sm sm:leading-5"
                            >
                                <span class="block flex flex-wrap gap-2">
                                    <span
                                        v-for="(person,index) in activeItemsList"
                                        :key="person?.id"
                                        class="flex items-center gap-1 rounded bg-blue-50 px-2 py-0.5"
                                    >
                                        <span>{{ person?.name }}</span>
                                        <svg
                                            class="h-4 w-4 cursor-pointer"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg"
                                            @click.stop.prevent="removePerson(index)"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"
                                            />
                                        </svg>
                                    </span>

                                    <ComboboxInput
                                        @change="query = $event.target.value"
                                        @focus="query = ''"
                                        class="border-none p-0 focus:ring-0 placeholder:text-gray-400 placeholder:text-sm"
                                        placeholder="Search or press enter to add..."
                                        @keydown.enter.prevent="onSelect({
                                            id: null,
                                            name: query.trim(),
                                        })"
                                    />
                                </span>
                                <ComboboxButton class="absolute inset-y-0 right-0 flex items-center pr-2">
                                    <svg
                                        class="h-5 w-5 text-gray-400"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        stroke="currentColor"
                                    >
                                        <path
                                            d="M7 7l3-3 3 3m0 6l-3 3-3-3"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </ComboboxButton>
                            </div>
                        </span>


                        <div class="absolute mt-1 w-full rounded-md bg-white shadow-lg" style="z-index: 30">
                            <ComboboxOptions
                                class="shadow-xs max-h-60 overflow-auto z-30 rounded-md py-1 text-base leading-6 focus:outline-none sm:text-sm sm:leading-5"
                            >
                                <ComboboxOption @click="onSelect(person)"
                                    v-for="person in items.filter((p) =>
                                        p.name.toLowerCase().includes(query.toLowerCase())
                                    )"
                                    :key="person.id"
                                    :value="person"
                                    as="template"
                                    v-slot="{ active }"
                                >
                                    <li
                                        class="relative cursor-default select-none py-2 pl-3 pr-9 focus:outline-none"
                                        :class="active ? 'bg-indigo-600 text-white' : 'text-gray-900'"
                                    >
                                        <span
                                            class="block truncate"

                                        >
                                            {{ person.name }}
                                        </span>
                                        <span
                                            v-if="activeItemsList.find(p => p.id === person.id)"
                                            class="absolute inset-y-0 right-0 flex items-center pr-4"
                                            :class="{ 'text-white': active, 'text-indigo-600': !active }"
                                        >
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </span>
                                    </li>
                                </ComboboxOption>
                            </ComboboxOptions>
                        </div>
                    </div>
                </Combobox>

        </div>
    </div>
</template>

<script setup>
import {ref,watchEffect} from 'vue';
import {
    Combobox,
    ComboboxLabel,
    ComboboxInput,
    ComboboxButton,
    ComboboxOptions,
    ComboboxOption,
} from '@headlessui/vue';

const props = defineProps(['title', 'data','activeItemsList','dontShowtitle']);
const emit = defineEmits(['selectedItems','removeItem']);
let query = ref('');
const items = ref([]);
const comboboxInput = ref(null);
watchEffect(() => {
    items.value = Array.isArray(props.data) ? props.data : [];
});

const selected= ref([]);
function removePerson(index) {
    const updatedList = props.activeItemsList?.filter((person,key) => key !== index);
    emit('removeItem', updatedList);
}
function onSelect(item) {
    let updatedList = null;
    const exists = props.activeItemsList.find(p => p?.name.toLowerCase() === item?.name.toLowerCase());
    if(!exists){
        updatedList = [...props.activeItemsList,item];
    }else{
        updatedList = props.activeItemsList.filter(p => p?.name.toLowerCase() !== item?.name.toLowerCase());
    }
    emit('selectedItems', updatedList);
}
</script>
