
<template>
    <div class="w-full">
        <div :class="['ring-1 ring-inset ring-gray-200', isExpanded ? 'rounded-t rounded-br' : ' rounded' ]" v-if="itemStats.t>0">
            <p class="flex justify-between items-center text-sm leading-6">
                <strong class="font-semibold ps-2"><slot name="title"></slot><span class="ml-4 text-gray-900"><span class="text-green-400">{{ itemStats.p ?? 0 }}</span>/{{ itemStats.t ?? 0 }}</span></strong>
                <button type="button" @click="isExpanded = !isExpanded" class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50" data-collapse-target="collapse-1">
                    <BarsArrowUpIcon v-if="isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                    <BarsArrowDownIcon v-if="!isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                </button>
            </p>
        </div>

        <Collapse class="rounded-bottom ring-1 ring-inset ring-gray-200 mr-[41px]" :when="isExpanded" v-if="itemStats.t>0">
            <div class="px-2 py-1 ">
                    <template v-for="(groups, key) in checklists" :key="key" >
                        <div v-if="groups.is_type_of === 'group'" class="px-2 py-2 text-sm text-gray-900 cursor-default ">
                            <span class="font-medium">{{ (groups.name) }}</span>
                            <template v-for="(checklist, key) in groups.items">
                                <div  v-if="checklist.is_type_of === 'item'">
                                    <div class="py-1">
                                        <div :key="checklist.id" :class="['flex items-center justify-between flex-wrap gap-x-1 px-2 py-1 hover:bg-gray-100 rounded border-l-4',
                                                checklist.status === 'pass' ? 'border-green-400' : 'border-gray-400' ,
                                                checklist.status === 'fail' ? 'border-red-400' : 'border-gray-400' ,
                                                checklist.status === 'unknown' ? 'border-blue-400' : 'border-gray-400' ,
                                                ]">
                                            <div class="flex items-center ">
                                                <div class="flex h-6 items-center">
                                                    <input id="comments" name="comments" type="checkbox" :checked="checklist.status !== null" @input="handleInputChange(checklist, 'status', $event.target.checked ? 'none' : null)" class="h-5 w-5 cursor-pointer rounded border-gray-300 text-gray-600 focus:ring-gray-600" />
                                                </div>
                                                <div class="ml-3 leading-6">
                                                    <label for="comments" class="font-normal text-gray-900">{{ checklist.name }}</label>
                                                </div>
                                            </div>
                                            <div class="flex items-center flex-wrap">
                                                <div class="px-1 flex ">
                                                    <div v-if="checklist.users.length !== 0" class="relative h-5 w-5 left-0 mr-2">
                                                        <div class="absolute right-0 flex">
                                                            <button
                                                                type="button"
                                                                v-for="(user, key) in checklist.users"
                                                                :key="user.id"
                                                                v-tooltip="user.full_name"
                                                                class="relative -mr-2 rounded-full p-0 transition-transform duration-200 ease-in-out hover:translate-y-[-4px] hover:z-20"
                                                                :style="{ zIndex: checklist.users.length - key + (user.isHovered ? 10 : 0) }"
                                                                @mouseover="JSON.parse(JSON.stringify(user)).isHovered = true"
                                                                @mouseleave="JSON.parse(JSON.stringify(user)).isHovered = false"
                                                            >
                                                                <img v-if="user.image?.content " :src="user.image?.content " alt="" class="inline-flex object-cover min-h-5 min-w-5 max-h-5 max-w-5 items-center justify-center rounded-full bg-gray-500">
                                                                <UserCircleIcon v-else class="h-5 w-5 text-gray-500 rounded-full" aria-hidden="true" />
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <button type="button" v-tooltip="'Pass'" @click="handleInputChange(checklist, 'status', 'pass')"><CheckCircleIcon :class="['h-5 w-5 ml-2 mr-2', checklist.status === 'pass' ? 'text-green-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                                    <button type="button" v-tooltip="'Fail'" @click="handleInputChange(checklist, 'status', 'fail')"><XCircleIcon :class="['h-5 w-5 mr-2', checklist.status === 'fail' ? 'text-red-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                                    <button type="button" v-tooltip="'Unknown'" @click="handleInputChange(checklist, 'status', 'unknown')"><QuestionMarkCircleIcon :class="['h-5 w-5 mr-2', checklist.status === 'unknown' ? 'text-blue-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                                    <button type="button" v-tooltip="'Remove'" @click="handleInputChange(checklist, 'remove', '')"><MinusCircleIcon class="h-5 w-5 mr-2 text-gray-500" aria-hidden="true" /></button>
                                                </div>
                                                <div class="px-1 ">
                                                    <input type="text" name="remarks" :value="checklist.remarks" @input="handleInputChange(checklist, 'remarks', $event.target.value)" class=" md:min-w-36 md:max-w-36  block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:font-normal placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Remarks" />
                                                </div>
<!--                                                <div class="px-1">-->
<!--                                                    <input type="text" name="service" :value="checklist.service" @input="handleInputChange(checklist, 'service', $event.target.value)" class="  block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:font-normal placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Service" />-->
<!--                                                </div>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div  v-if="groups.is_type_of === 'item'">
                            <div class="px-2 py-1">
                                <div :key="groups.id" :class="['flex items-center justify-between flex-wrap gap-x-1 px-2 py-1 hover:bg-gray-100 rounded border-l-4',
                                                groups.status === 'pass' ? 'border-green-400' : 'border-gray-400' ,
                                                groups.status === 'fail' ? 'border-red-400' : 'border-gray-400' ,
                                                groups.status === 'unknown' ? 'border-blue-400' : 'border-gray-400' ,
                                                ]">
                                    <div class="flex items-center ">
                                        <div class="flex h-6 items-center">
                                            <input id="comments" name="comments" type="checkbox" :checked="groups.status !== null" @input="handleInputChange(groups, 'status', $event.target.checked ? 'none' : null)" class="h-5 w-5 cursor-pointer rounded border-gray-300 text-gray-600 focus:ring-gray-600" />
                                        </div>
                                        <div class="ml-3 text-sm leading-6">
                                            <label for="item" class="font-normal text-gray-900">{{ groups.name }}</label>
                                        </div>
                                    </div>
                                    <div class="flex items-center ">
                                        <div class="px-1 flex  items-center">
                                            <template  v-if="groups.users.length !== 0" >
                                                <button type="button" v-for="(user, key) in groups.users" :key="user.id" v-tooltip="user.full_name"
                                                        class="relative h-5 w-5 -mr-2  rounded-full p-0 transition-transform duration-200 ease-in-out hover:translate-y-[-4px] hover:z-20"
                                                        :class="key.isHovered ? 'translate-y-[-4px] z-20' : ''"
                                                        @mouseover="key.isHovered = true"
                                                        @mouseleave="key.isHovered = false"
                                                >
<!--                                                    :style="{ zIndex: groups.users.length - key + (user.isHovered ? 10 : 0) }"-->
                                                    <img v-if="user.image?.content " :src="user.image?.content " alt="" class="inline-flex -mt-1 object-cover min-h-5 min-w-5 max-h-5 max-w-5 items-center justify-center rounded-full bg-gray-500">
                                                    <UserCircleIcon v-else class="h-5 w-5 text-gray-500 rounded-full" aria-hidden="true" />
                                                </button>
                                            </template>
                                            <button class="ml-2" type="button" v-tooltip="'Pass'" @click="handleInputChange(groups, 'status', 'pass')"><CheckCircleIcon :class="['h-5 w-5 ml-2 mr-2', groups.status === 'pass' ? 'text-green-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                            <button type="button" v-tooltip="'Fail'" @click="handleInputChange(groups, 'status', 'fail')"><XCircleIcon :class="['h-5 w-5 mr-2', groups.status === 'fail' ? 'text-red-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                            <button type="button" v-tooltip="'Unknown'" @click="handleInputChange(groups, 'status', 'unknown')"><QuestionMarkCircleIcon :class="['h-5 w-5 mr-2', groups.status === 'unknown' ? 'text-blue-500' : 'text-gray-500']" aria-hidden="true" /></button>
                                            <button type="button" v-tooltip="'Remove'" @click="handleInputChange(groups, 'remove', '')"><MinusCircleIcon class="h-5 w-5 mr-2 text-gray-500" aria-hidden="true" /></button>
                                        </div>
                                        <div class="px-1">
                                            <input type="text" name="remarks" :value="groups.remarks" @input="handleInputChange(groups, 'remarks', $event.target.value)" class="md:min-w-36 md:max-w-36  block placeholder:font-normal w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Remarks" />
                                        </div>
<!--                                        <div class="px-1">-->
<!--                                            <input type="text" name="service" :value="groups.service" @input="handleInputChange(groups, 'service', $event.target.value)" class="  block placeholder:font-normal w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Service" />-->
<!--                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
            </div>
        </Collapse>
    </div>
</template>
<script setup>
import {
    BarsArrowDownIcon,
    BarsArrowUpIcon
} from "@heroicons/vue/20/solid/index.js";
import {Collapse} from "vue-collapsed";

import {computed, ref, watch} from "vue";
import store from "../../store/index.js";
import { CheckCircleIcon, QuestionMarkCircleIcon, XCircleIcon, MinusCircleIcon, UserCircleIcon  } from '@heroicons/vue/24/outline'

const isExpanded = ref(true)

const props = defineProps(['checklists'])
const emit = defineEmits(['updateChecklist'])
const user = computed(() => store.state.user.data)
function handleInputChange(data, key, value) {
    emit('updateChecklist', { data: data, key: key, value: value , user: {id: user.value.id, full_name: user.value.full_name, name: user.value.name, name_prefix: user.value.name_prefix, image: user.value.image} });
   
}

watch(() => props.checklists, (newVal, oldVal) => {
    itemStats.value = calculateItemStats(newVal);
}, { deep: true });

const itemStats = ref(calculateItemStats(props.checklists));

function countItems(groups){
    let total = 0;
    let passed = 0;
    groups.forEach(group => {
        if (group.is_type_of === "group") {
            // Recursively accumulate from subgroups
            const result = countItems(group.items);
            total += result.total;
            passed += result.passed;
        } else if (group.is_type_of === "item") {
            // Count the item itself
            total++;
            if (group.status !== null) {
                passed++;
            }
        }
    });

    return { total, passed };
}
function calculateItemStats(checklists) {
    let t = 0;
    let p = 0;
   checklists?.map(group => {
        if (group.is_type_of === "item") {
            t++;
            if (group.status !== null) {
                p++;
            }
        }else if (group.is_type_of === "group") {
            const result = countItems(group.items);
            t += result.total;
            p += result.passed;
        }
    });
    return { t, p };
}


</script>
