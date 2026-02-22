<template>
    <div>
        <!-- Render the Listbox without a label -->
        <Listbox v-model="value">
            <div class="relative mt-2">
                <ListboxButton
                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                >
          <span class="block truncate">
            {{ value ? (employees.find((emp)=> emp.id === value)?.full_name) : ('none') }}
          </span>
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
          </span>
                </ListboxButton>
                <transition
                    leave-active-class="transition ease-in duration-100"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <ListboxOptions
                        class="absolute z-10 mt-1  max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                    >
                        <!-- Option for 'none' -->
                        <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                            <li :class="[ active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                <div class="flex items-center">
                                  <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                    {{ ('none') }}
                                  </span>
                                </div>
                                <span
                                    v-if="selected"
                                    :class="[ active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                  <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                </span>
                            </li>
                        </ListboxOption>

                        <ListboxOption
                            as="template"
                            v-for="(emp, key) in employees"
                            :key="key"
                            :value="emp.id"
                            v-slot="{ active, selected }"
                        >
                            <li  :key="key"
                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9 flex']">
                                <div>
                                    <div class="flex items-center gap-2 ">
                                        <img
                                            v-if="emp?.image?.content"
                                            :src="emp.image.content"
                                            alt=""
                                            class="inline-flex object-cover h-7 w-7 rounded-full bg-gray-500"
                                        />
                                        <span
                                            v-else
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500"
                                        >
                                          <span class="text-xs font-medium leading-none text-white p-1">
                                            {{ emp?.name_prefix || 'WC' }}
                                          </span>
                                        </span>
                                                            <div>
                                          <span
                                              :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate']"
                                          >
                                            {{ (emp.full_name) }}
                                          </span>
                                            <p
                                                class="text-xs text-gray-600 "
                                                :class="[active ? 'text-white' : 'text-gray-600']"
                                                aria-hidden="true"
                                            >
                                                {{ (emp?.role?.name) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <span
                                    v-if="selected"
                                    :class="[
                    active ? 'text-white' : 'text-indigo-600',
                    'absolute inset-y-0 right-0 flex items-center pr-4'
                  ]"
                                >
                  <CheckIcon class="h-5 w-5" aria-hidden="true" />
                </span>
                            </li>
                        </ListboxOption>
                    </ListboxOptions>
                </transition>
            </div>
        </Listbox>
    </div>
</template>

<script setup>
import {computed} from 'vue'
import { Listbox, ListboxButton, ListboxOptions, ListboxOption } from '@headlessui/vue'
import ChevronUpDownIcon from '@heroicons/vue/24/outline/ChevronUpDownIcon'
import CheckIcon from '@heroicons/vue/20/solid/CheckIcon'
import store from "../../../../store/index.js";
let employees = computed(() => store.state.users.data)

const props = defineProps({
    context: { type: Object, required: true }
})

const value = computed({
    get() {
        return props.context._value
    },
    set(val) {
        props.context.node.input(val)
    }
})
</script>
