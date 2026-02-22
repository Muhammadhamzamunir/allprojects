<template>
    <div class="">
        <div class="lg:w-3/4 w-full">
                <!-- Order Details Information-->
            <div class="w-full ">
                    <div class="flex flex-wrap w-full gap-x-4 pt-4 rounded-b-lg">
                        <div class="grid grid-cols-12 gap-4 w-full justify-between border-b border-gray-100 pb-6">
                            <Listbox class="col-span-3" as="div" v-model="orderType">
                                <ListboxLabel class=" text-sm flex items-center justify-between font-medium leading-6 text-gray-900">
                                    <div class="flex items-center">
                                        <WrenchScrewdriverIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                        Order Type
                                    </div>
                                    <div>
                                        <button @click="openOrderTypeDrawer(null)"  type="button" class="font-semibold text-indigo-600 hover:text-indigo-500 text-xs">+ New Type</button>
                                    </div>
                                </ListboxLabel>
                                <div class="relative mt-2">
                                    <ListboxButton
                                        class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <span class="block truncate min-h-5" >{{ (orderTypes?.find((item)=>item.id === orderType)?.name)  }}</span>
                                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                      </span>
                                    </ListboxButton>
                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                                                leave-to-class="opacity-0">
                                        <ListboxOptions
                                            class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                            <ListboxOption as="template" v-for="(type, key) in orderTypes" :key="key" :value="type.id"
                                                           v-slot="{ active, selected }">
                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate cursor-pointer']">{{ (type.name) }}</span>
                                                    <span :class="[active ? 'text-white block ' : 'hidden', 'absolute inset-y-0 flex items-center pr-4 cursor-pointer right-0']" @click.stop="openOrderTypeDrawer(type)">
                                              <span class="inline-flex items-center rounded-lg bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                         </span>
                                                </li>
                                            </ListboxOption>
                                        </ListboxOptions>
                                    </transition>
                                </div>
                            </Listbox>
                        </div>
                    </div>
            </div>

            <div class="w-full gap-x-8 grid grid-cols-12">
                <!-- Customer Information-->
                <div class="w-full mb-6 border-b border-gray-100 col-span-6">
                    <div class="flex flex-wrap w-full gap-x-4 py-6 rounded-b-lg">
                        <div  class="font-semibold flex-1 w-full text-sm text-gray-900 flex items-center justify-between mb-2">
                            <div class="flex flex-1 items-center">
                                <UserCircleIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" /> Customer <span class="ml-1 text-red-600">*</span>
                            </div>
                            <button  class="mr-4 text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Search</span>
                                <MagnifyingGlassIcon class="h-6 w-5" aria-hidden="true" />
                            </button>
                        </div>
                        <div class="grid grid-cols-6 px-2 gap-4 w-full justify-between" :class="[formFields.customer.length > 0 ? 'py-3' : '']">
                            <div  class="mb-2 mt-2 col-span-full">
                                <div  class="h-32 bg-gray-50 group relative mt-4 w-full flex items-center justify-center">
                                    <h1 class="text-gray-900 font-semibold text-sm">Customer Information</h1>
                                </div>
                            </div>
<!--                            <draggable v-model="formFields.customer" tag="div" group="people"-->
<!--                                       class="col-span-full grid grid-cols-6 w-full gap-4" @start="drag = true" @end="drag = false" >-->
<!--                                <transition-group>-->
<!--                                    <div v-for="(field, index) in formFields.customer" :key="field.id" class="relative group"  :class="[field.position ? `col-span-${field.position*3}` : 'col-span-3',]">-->
<!--                                        <div class="absolute -left-4 top-0.5 flex flex-col items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">-->
<!--                                            <button class="cursor-pointer">-->
<!--                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="#6b7282" xmlns="http://www.w3.org/2000/svg">-->
<!--                                                    <circle cx="8" cy="5" r="2" />-->
<!--                                                    <circle cx="16" cy="5" r="2" />-->
<!--                                                    <circle cx="8" cy="12" r="2" />-->
<!--                                                    <circle cx="16" cy="12" r="2" />-->
<!--                                                    <circle cx="8" cy="19" r="2" />-->
<!--                                                    <circle cx="16" cy="19" r="2" />-->
<!--                                                </svg>-->
<!--                                            </button>-->
<!--                                        </div>-->
<!--                                        <div class="absolute right-0 top-1 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">-->
<!--                                            <button  @click="openCustomFormElementDrawer(field, index, 'customer')"-->
<!--                                                    class="cursor-pointer">-->
<!--                                                <PencilSquareIcon class="h-4 w-4 text-gray-500" />-->
<!--                                            </button>-->
<!--                                            <button @click="deleteField(index, 'customer')" class="cursor-pointer">-->
<!--                                                <TrashIcon class="h-4 w-4 text-gray-500" />-->
<!--                                            </button>-->
<!--                                        </div>-->
<!--                                        <FormKit-->
<!--                                             :key="`${field.id}-${field.type}-${field.options.length}`"-->
<!--                                            :type="getInputType(field)"-->
<!--                                            :name="field.label"-->
<!--                                            :label="field.label"-->
<!--                                            :options="field.options || []"-->
<!--                                            :accept="(field.fileTypes || '').split(',').map(ext => ext.trim().startsWith('.') ? ext.trim() : '.' + ext.trim()).join(',')"-->
<!--                                            :validation="field.required ? 'required' : ''"-->
<!--                                            :decorator-icon="'none'"-->
<!--                                            :select-icon="'none'"-->
<!--                                            label-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"-->
<!--                                            legend-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"-->
<!--                                            inner-class="$reset"-->
<!--                                            outer-class="$reset"-->
<!--                                            asterisk-class="text-red-600 ml-1"-->
<!--                                            options-class="$reset flex pl-1 flex-wrap gap-4 items-center mt-2"-->
<!--                                            option-class="$reset"-->
<!--                                            :wrapper-class="`${(field.type === 'radio' || field.type === 'checkbox') ? '$reset flex items-center gap-2 w-full' : ''}`"-->
<!--                                            fieldset-class="$reset w-full"-->
<!--                                            :input-class="applyInputClass(field.type)"-->
<!--                                        />-->
<!--                                    </div>-->
<!--                                </transition-group>-->
<!--                            </draggable>-->
                        </div>
<!--                        <button class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 cursor-pointer"-->
<!--                                @click="openCustomFormElementDrawer(null, null, 'customer')">-->
<!--                            <span aria-hidden="true">+</span> Add Field-->
<!--                        </button>-->
                    </div>
                </div>
                 <!-- Asset Information-->
                <div class="w-full  col-start-1  col-span-6">
                    <div class="flex flex-wrap flex-col w-full gap-x-4 py-4 rounded-b-lg">
                        <div  class="font-semibold flex-1 w-full text-sm text-gray-900 flex items-center justify-between mb-2">
                            <div class="flex flex-1 items-center">
                                <WrenchScrewdriverIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" /> Item/Service
                            </div>
                            <button  class="mr-4 text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Search</span>
                                <MagnifyingGlassIcon class="h-6 w-5" aria-hidden="true" />
                            </button>
                        </div>
                        <div  v-for="(info,  key) in formFields.assets_other_information" :key="info.value" class="mb-2  mt-4 bg-gray-50" :class="[info.visible ? 'p-3' : '']">
                           <div v-if="info.visible"  class="px-2 group relative mt-4 w-full ">
                               <div class="absolute right-0 -top-12 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                   <button @click="changeVisibility(key)" class="cursor-pointer">
                                       <TrashIcon class="h-4 w-4 text-gray-500" />
                                   </button>
                               </div>
                               <div class="relative col-span-6 flex gap-x-3 mt-2">
                                   <div class="flex h-6 items-center">
                                       <input name="add_to_asset"  type="checkbox"
                                              class="h-4 w-4 rounded  bg-gray-50 border-gray-300 text-indigo-600 focus:ring-indigo-600 disabled:cursor-not-allowed disabled:opacity-50"
                                       />
                                   </div>
                                   <div class="text-sm leading-6">
                                       <label for="active" class="font-medium text-gray-900">Add to Asset Records</label>
                                       <p class="text-gray-500">When enabled, the asset will be  tracked.</p>
                                   </div>
                               </div>
                               <div class="flex mt-3">
                                   <div class="flex-auto relative" >
                                       <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                           <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                       </div>
                                       <input type="text" class="hidden bg-gray-50 w-full rounded-l-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block" placeholder="Search OR add a new serial number..." autocomplete="off"/>
                                       <button type="button" class="absolute inset-y-0 right-0 flex items-center px-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50">
                                           <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                       </button>
                                   </div>
                                   <button
                                       type="button"
                                       class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                                       <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" /> Auto Generate
                                   </button>
                               </div>
                               <div class="relative col-span-6 my-6" ref="scroll_ref">
                                   <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                       <div class="w-full border-t border-gray-300" />
                                   </div>
                                   <div class="relative flex justify-center">
                                                                    <span class="bg-white px-2 text-sm text-gray-500"> Device/Assets
                                                                        Information</span>
                                   </div>
                               </div>
                               <nav class="flex pb-6 w-full" aria-label="Breadcrumb">
                                   <ol role="list" class="flex items-center space-x-2 justify-between w-full">
                                       <div class="flex space-x-4 flex-wrap max-w-[75%]">
                                           <li  >
                                               <div class="flex items-center cursor-pointer">
                                                   <a :class="[' text-xs font-medium hover:text-gray-700',  key>0 ?'ml-2':'']" >Group</a>
                                               </div>
                                           </li><span class="text-red-600 text-[15px] relative -left-2 -mt-1">*</span>
                                       </div>
                                       <input type="search" placeholder="Search..." class="w-36 bg-gray-50 rounded-md border-0 py-1.5 pl-3 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block">
                                   </ol>
                               </nav>
                               <div class="flex-none text-center max-h-96 overflow-y-scroll py-3 px-2">
                                   <ul role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
                                       <li  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-gray-50 text-center shadow-lg ">
                                           <div class="flex flex-1 flex-col p-2 ">
                                               <PlusIcon class="mx-auto h-12 w-12 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                               <h3 class="mt-2 text-sm font-medium">Create New</h3>
                                           </div>
                                       </li>
                                       <li  v-for="(_, index) in 4"  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-gray-50 text-center shadow-lg  ">
                                           <div class="flex flex-1 flex-col p-2 ">
                                               <img class="mx-auto h-16 w-16 flex-shrink-0 rounded object-contain"  :src="placeholderImage" alt="" />
                                               <h3 class="mt-2 text-sm font-medium">Example {{index + 1}}</h3>
                                           </div>
                                       </li>
                                   </ul>
                               </div>
                           </div>
                        </div>

                       <template v-for="(info,  key) in formFields.assets_other_information">
                            <span v-if="!info.visible" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 cursor-pointer"
                                  @click="changeVisibility(key)">
                            <span aria-hidden="true">+</span> Add {{info.label}}
                        </span>
                       </template>
                        <div class="relative col-span-6 my-6" ref="scroll_ref">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-gray-300" />
                            </div>
                            <div class="relative flex justify-center">
                                                                    <span class="bg-white px-2 text-sm text-gray-500"> Other
                                                                        Information</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-6 px-2 gap-4 w-full justify-between" :class="[formFields.assets.length > 0 ? 'py-0' : '']">
                            <draggable v-model="formFields.assets" tag="div" group="people"
                                       class="col-span-full grid grid-cols-6 w-full gap-4" @start="drag = true" @end="drag = false" >
                                <transition-group>
                                    <div v-for="(field, index) in formFields.assets" :key="field.id" class="relative group"  :class="[field.position ? `col-span-${field.position*3}` : 'col-span-3',]">
                                        <!-- Drag Icon -->
                                        <div class="absolute -left-4 top-0.5 flex flex-col items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button class="cursor-pointer">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="#6b7282" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="8" cy="5" r="2" />
                                                    <circle cx="16" cy="5" r="2" />
                                                    <circle cx="8" cy="12" r="2" />
                                                    <circle cx="16" cy="12" r="2" />
                                                    <circle cx="8" cy="19" r="2" />
                                                    <circle cx="16" cy="19" r="2" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="absolute right-0 top-1 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button  @click="openCustomFormElementDrawer(field, index, 'assets')"
                                                    class="cursor-pointer">
                                                <PencilSquareIcon class="h-4 w-4 text-gray-500" />
                                            </button>
                                            <button @click="deleteField(index, 'assets')" v-if="!field.not_delete_able" class="cursor-pointer">
                                                <TrashIcon class="h-4 w-4 text-gray-500" />
                                            </button>
                                        </div>
                                        <FormKit
                                            :validation-visibility="'submit'"
                                            :key="`${field.id}-${field.type}-${field.options.length}-${field.is_single_select_catalog}--asset`"
                                            :type="getInputType(field)"
                                            :name="field.label"
                                            :label="field.label"
                                            :options="field.options || []"
                                            :accept="(field.fileTypes || '').split(',').map(ext => ext.trim().startsWith('.') ? ext.trim() : '.' + ext.trim()).join(',')"
                                            :validation="field.required ? 'required' : ''"
                                            :decorator-icon="'none'"
                                            :select-icon="'none'"
                                            label-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                                            legend-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                                            inner-class="$reset"
                                            outer-class="$reset"
                                            asterisk-class="text-red-600 ml-1"
                                            options-class="$reset flex pl-1 flex-wrap gap-4 items-center mt-2"
                                            option-class="$reset"
                                            :wrapper-class="`${(field.type === 'radio' || field.type === 'checkbox') ? '$reset flex items-center gap-2 w-full' : ''}`"
                                            fieldset-class="$reset w-full"
                                            :input-class="applyInputClass(field.type)"
                                        />
                                    </div>
                                </transition-group>
                            </draggable>
                        </div>
                        <span class="text-sm font-semibold leading-6 mt-4 text-indigo-600 hover:text-indigo-500 cursor-pointer"
                                @click="openCustomFormElementDrawer(null, null, 'assets')">
                            <span aria-hidden="true">+</span> Add Field
                        </span>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-100 py-6">
                <div class="grid grid-cols-12 gap-4 w-full justify-between">
                    <draggable v-model="formFields.order_details" tag="div" group="people"
                               class="col-span-full grid gap-4 grid-cols-12" @start="drag = true" @end="drag = false">
                        <transition-group>
                            <div v-for="(field, index) in formFields.order_details" :key="field.id" class="relative group"  :class="[field.position ? `col-span-${field.position*3}` : 'col-span-3',]">
                                <div class="absolute -left-4 top-0.5 flex flex-col items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="cursor-pointer">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#6b7282" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="8" cy="5" r="2" />
                                            <circle cx="16" cy="5" r="2" />
                                            <circle cx="8" cy="12" r="2" />
                                            <circle cx="16" cy="12" r="2" />
                                            <circle cx="8" cy="19" r="2" />
                                            <circle cx="16" cy="19" r="2" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="absolute right-0 top-1 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button  @click="openCustomFormElementDrawer(field, index, 'order_details')"
                                             class="cursor-pointer">
                                        <PencilSquareIcon class="h-4 w-4 text-gray-500" />
                                    </button>
                                    <button @click="deleteField(index, 'order_details')" class="cursor-pointer">
                                        <TrashIcon class="h-4 w-4 text-gray-500" />
                                    </button>
                                </div>
                                <FormKit
                                    :validation-visibility="'submit'"
                                    :key="`${field.id}-${field.type}-${field.options.length}--orderdetails`"
                                    :type="getInputType(field)"
                                    :name="field.label"
                                    :label="field.label"
                                    :options="field.options || []"
                                    :accept="(field.fileTypes || '').split(',').map(ext => ext.trim().startsWith('.') ? ext.trim() : '.' + ext.trim()).join(',')"
                                    :validation="field.required ? 'required' : ''"
                                    :decorator-icon="'none'"
                                    :select-icon="'none'"
                                    label-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                                    legend-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                                    inner-class="$reset"
                                    outer-class="$reset"
                                    asterisk-class="text-red-600 ml-1"
                                    options-class="$reset flex pl-1 flex-wrap gap-4 items-center mt-2"
                                    option-class="$reset"
                                    :wrapper-class="`${(field.type === 'radio' || field.type === 'checkbox') ? '$reset flex items-center gap-2 w-full' : ''}`"
                                    fieldset-class="$reset w-full"
                                    :input-class="applyInputClass(field.type)"
                                />
                            </div>

                        </transition-group>
                    </draggable>
                </div>
                <button :class="[formFields.order_details.length === 0 ? 'mt-0' : 'mt-4']" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 cursor-pointer"
                        @click="openCustomFormElementDrawer(null, null, 'order_details')">
                    <span aria-hidden="true">+</span> Add Field
                </button>
            </div>
            <div class="py-4 border-t border-gray-100 flex justify-end">
                <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50"
                        @click="">Cancel</button>
                <button type="submit" class="ml-3 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                        @click="saveFormFields">Save</button>
            </div>
        </div>
    </div>
    <AddCustomFormElementDrawer :selectedField="selectedField" :formFields="formFields" :selectedSection="selectedSection" :open="customFormElementDrawerOpen" @close="closeCustomFormElementDrawer" @customField="customField"/>
    <OrderTypeDrawer :open="orderTypeDrawerOpen" :selectedType="selectedOrderType" @orderTypeCreated="orderTypeCreated" @close="closeOrderTypeDrawer" @deleteOrderType="deleteOrderType" />
</template>

<script setup>
import { computed, ref, watch, onMounted } from "vue";
import { MagnifyingGlassIcon,
    UserCircleIcon,
} from "@heroicons/vue/20/solid/index.js";
import { PlusIcon, TrashIcon, PencilSquareIcon } from "@heroicons/vue/20/solid";
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from "@headlessui/vue";
import {ChevronUpDownIcon, WrenchScrewdriverIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../../../store/index.js";
import AddCustomFormElementDrawer from "./AddCustomFormElementDrawer.vue";
import SelectEmployeeComponent from "../../../reuseable/form/inputs/SelectEmployeeComponent.vue";
import { VueDraggableNext as Draggable } from "vue-draggable-next";
import { FormKit, createInput } from "@formkit/vue";
import DatePickerComponent from "../../../reuseable/form/inputs/DatePickerComponent.vue";
import PhoneInputComponent from "../../../reuseable/form/inputs/PhoneInputComponent.vue";
import AssetLocationComponent from "../../../reuseable/form/inputs/AssetLocationComponent.vue";
import PriorityComponent from "../../../reuseable/form/inputs/PriorityComponent.vue";
import OrderTypeDrawer from "../../../work-order/OrderTypeDrawer.vue";
import MultiSelectFormInputComponent from "../../../reuseable/form/inputs/MultiSelectFormInputComponent.vue";
import ToggleComponent from "../../../reuseable/form/inputs/ToggleComponent.vue";
import SingleSelectFormInputComponent from "../../../reuseable/form/inputs/SingleSelectFormInputComponent.vue";
// State and computed values
const priorities = computed(() => store.state.workorder.priority);
const orderTypes = computed(() => store.state.workorder.order_types);
const orderType = ref('None');
const employee = ref(null);
const dueDate = ref(null);
const priority = ref("normal");
const drag = ref(false);
const customFormElementDrawerOpen = ref(false);
const selectedField = ref(null);
const selectedIndex = ref(null);
const selectedOrderType = ref(null);
const orderTypeDrawerOpen = ref(false)
const formFields = ref(initialValues());
const placeholderImage = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
function initialValues(){
    return {
        order_details: [],
        customer: [],
        assets: [
            { "label": "Service Detail", "print_label": "{Assets Service Detail}" , "type": "service_detail", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2 ,  "visible": true, "is_single_select_catalog": true},
            { "label": "Location", "print_label": "{Assets Location}" , "type": "asset_location", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 1 , "visible": true, "is_single_select_catalog": true},
            { "label": "Note(s)", "print_label": "{Assets Note(s)}" , "type": "textarea", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2 , "visible": true},
        ],
        assets_other_information:  [
            {id: 1, label:'Device/Assets Information', value: 'device_asset_information', visible: true,  height: 24},
        ]
    }
}
const expandStates = ref({
    order_details: true,
    customer: true,
    assets: true
});

const selectedSection = ref(null);
const formFieldsFromBackend = computed(() => store.state.formCustomization.formFields);
watch(formFieldsFromBackend, (newVal) => {
    if (newVal?.id) {
        const dynamicAttributes = newVal.dynamic_attributes || {};
        Object.keys(formFields.value).forEach((key) => {
            formFields.value[key] = dynamicAttributes[key] || formFields.value[key];
        });
    } else {
        formFields.value = initialValues()
    }
});
watch(orderType, (newVal) => {
    if (newVal) {
       getCustomFields()
    }
});
function orderTypeCreated(type){
    orderType.value = type?.id
}
onMounted(() => {
    getOrderTypes();
});

function toggleExpand(section) {
    expandStates.value[section] = !expandStates.value[section];
}

const openCustomFormElementDrawer = (field = null, index = null, section) => {
    selectedField.value = field;
    selectedIndex.value = index;
    selectedSection.value = section;
    customFormElementDrawerOpen.value = true;
};

const openOrderTypeDrawer = (type =null)=>{
    selectedOrderType.value = type;
    orderTypeDrawerOpen.value = true;
}
const closeOrderTypeDrawer = ()=>{
    selectedOrderType.value = null;
    orderTypeDrawerOpen.value = false;
}
const closeCustomFormElementDrawer = () => {
    selectedField.value = null;
    selectedIndex.value = null;
    selectedSection.value = null;
    customFormElementDrawerOpen.value = false;
};


function customField(field) {
    field.section = selectedSection.value;
    if (selectedIndex.value !== null && selectedIndex.value !== undefined) {
        formFields.value[selectedSection.value].splice(selectedIndex.value, 1, field);
    } else {
        formFields.value[selectedSection.value].push({
            ...field,
            id: formFields.value[selectedSection.value].length + 1
        });
    }
}
function deleteOrderType(item){
    if(item.id === orderType.value){
        orderType.value = orderTypes.value[0]?.id
    }
}

function deleteField(index, section) {
    formFields.value[section].splice(index, 1);
}
const changeVisibility = (key) => {
    const item = formFields.value.assets_other_information[key];
    if (item) {
        item.visible = !item.visible;
    }
};
function applyInputClass(type) {
    if (type === "checkbox") {
        return "$reset h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600";
    } else if (type === "radio") {
        return "$reset h-4 w-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600";
    } else if (type === "file") {
        return "$reset w-full text-gray-900 ring-gray-300 mt-2 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6";
    } else {
        return "$reset w-full text-gray-900 ring-gray-300 mt-2 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6";
    }
}
function getInputType(field) {
    if (field?.is_single_select_catalog !== undefined) {
        return createInput(
            field.is_single_select_catalog ? SingleSelectFormInputComponent : MultiSelectFormInputComponent,
            { props: ['data'] }
        );
    }
    if (field.type === 'date') return createInput(DatePickerComponent);
    if (field.type === 'tel') return createInput(PhoneInputComponent);
    if (field.type === 'employee') return createInput(SelectEmployeeComponent);
    if (field.type === 'priority') return createInput(PriorityComponent);
    // if (field.type === 'asset_location') return createInput(AssetLocationComponent);
    // if (field.type === 'service_detail') return createInput(ServiceDetailComponent);
    if (field.type === 'toggle') return createInput(ToggleComponent);
    return field.type;
}
function saveFormFields() {
    const payload = {
        id: null,
        custom_form_name: "work_order",
        order_type_id: orderType.value,
        dynamic_attributes: formFields.value
    };
    store.dispatch("formCustomization/createOrUpdateFormFields", payload)
        .then((res) => {
            store.dispatch("notification/showSuccessNotification", { message: "Saved Successfully" }, { root: true });
        })
        .catch((error) => {
            if (error.response && (error.response.status === 422 || error.response.status === 403) && error.response?.data?.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = { ...JSON.parse(JSON.stringify(errors)) };
            } else {
                console.error("Error:", error.message || "Unknown error");
            }
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}

function getCustomFields() {
    store
        .dispatch("formCustomization/getFormField", {
            url: `/customer-forms?custom_form_name=work_order&order_type_id=${orderType.value}`
        })
        .then((res) => {})
        .catch((error) => {
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}
function getOrderTypes() {
    store
        .dispatch("workorder/getOrderTypes", )
        .then((res) => {
            if(res.data){
                orderType.value = store.state.workorder?.order_types[0]?.id || null;
            }
        })
        .catch((error) => {
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}
</script>
