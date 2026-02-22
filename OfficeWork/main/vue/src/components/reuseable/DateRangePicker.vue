
<template>
    <VueDatePicker
        time-picker-inline
        :model-value="modelValue"
        @update:model-value="handleUpdate"
        :class="className"
        :format="$dateRangeFormat()"
        range
        ref="dp"
        @range-start="onRangeStart"
        @internal-model-change="handleInternal"
        @focus="handleFocus"
    >
        <template #right-sidebar="{ modelValue, month, year, time, updateMonthYear, selectDate,presetDateRange }">
            <div class="w-32 py-3 pr-1">
                <div class="flex w-full flex-col gap-y-4">
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected ==='today'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1 " @click="selectPreset('today')">Today</button>
                    </div>
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected === 'yesterday'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1 " @click="selectPreset('yesterday')">Yesterday</button>
                    </div>
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected === 'last7'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1 " @click="selectPreset('last7')">Last 7 Days</button>
                    </div>
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected === 'last30'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1 " @click="selectPreset('last30')"> Last 30 Days</button>
                    </div>
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected === 'month'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1" @click="selectPreset('month')">Last Month</button>
                    </div>
                    <div class="flex w-full items-center justify-content-between">
                        <CheckIcon v-if="isSelected === 'custom'" class="w-5 h-5 text-indigo-600" />
                        <button class="whitespace-nowrap text-right text-gray-600 flex-1" @click="dp.updateInternalModelValue([setStartOfDay(new Date()), setNoonOfDay(new Date())]);selectPreset('custom');">Custom</button>
                    </div>
                </div>
            </div>
        </template>
        <template #action-buttons>
            <button class="dp__action_button dp__action_cancel" @click="dp.closeMenu()">Cancel</button>
            <button class="dp__action_button dp__action_select" @click="handleSelectDatePicker">Select</button>
        </template>
    </VueDatePicker>
</template>
<script setup>
import VueDatePicker from "@vuepic/vue-datepicker";
import {CheckIcon} from "@heroicons/vue/20/solid/index.js";
import {onMounted, ref, watch} from "vue";
const props = defineProps({
    modelValue: {
        type: Array,
        default: () => []
    },
    className: {
        type: String,
        default: ''
    },
    defaultSelectedPreset: {
        type: String,
        default: ''
    }
});
const dp = ref();
const isSelected = ref(null);
const selectedPreset = ref(null);
const emit = defineEmits(['update:dateRange']);
const onRangeStart = (value) => {
    isSelected.value = 'custom'
}
watch(() => props.modelValue, (newVal) => {
    if(!newVal){
        isSelected.value = null
        selectedPreset.value = null
    }
})
watch(selectedPreset, (newVal, oldVal) => {
    isSelected.value = newVal
    presetDateRange(newVal)
});
watch(() => props.defaultSelectedPreset, (newVal, oldVal) => {
        selectedPreset.value = newVal;
    }
);
onMounted(()=>{
    if(props.defaultSelectedPreset){
        selectedPreset.value = props.defaultSelectedPreset
        presetDateRange(props.defaultSelectedPreset)
        handleSelectDatePicker();
    }
})
const handleInternal = (date) => {
    if(isSelected.value === 'custom'){
        if (!Array.isArray(date) || date.length === 0) return;
        if (date.length === 1) {
            date[0].setHours(0, 0, 0, 0);
        } else if (date.length === 2) {
            date[1].setHours(23, 59, 59, 999);
        }
    }
}
const handleFocus = ()=>{
    if (Object.keys(props.modelValue || {}).length === 0) {
        isSelected.value = 'custom';
        selectedPreset.value = 'custom'
    }
}
const setStartOfDay = (date) => {
    date.setHours(0, 0, 0, 0);
    return date;
};
const setNoonOfDay = (date) => {
    date.setHours(23, 59, 59, 59);
    return date;
};
const presetDateRange = (rangeType) => {
    const today = new Date();
    let startDate = null;
    let endDate = null;

    switch (rangeType) {
        case 'today':
            startDate = setStartOfDay(new Date(today));
            endDate = new Date(today);
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'yesterday':
            startDate = setStartOfDay(new Date(today.setDate(today.getDate() - 1)));
            endDate = setNoonOfDay(new Date(today));
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'last7':
            startDate = setStartOfDay(new Date(today.setDate(today.getDate() - 7)));
            endDate = setNoonOfDay(new Date());
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'last30':
            startDate = setStartOfDay(new Date(today.setDate(today.getDate() - 30)));
            endDate = setNoonOfDay(new Date());
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'week':
            startDate = setStartOfDay(new Date(today.setDate(today.getDate() - today.getDay())));
            endDate = setNoonOfDay(new Date(today.setDate(today.getDate() + 6)));
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'month':
            startDate = setStartOfDay(new Date(today.getFullYear(), today.getMonth() - 1, 1));
            endDate = setNoonOfDay(new Date(today.getFullYear(), today.getMonth(), 0));
            dp.value.updateInternalModelValue([startDate, endDate])
            break;
        case 'custom':
            break;
        default:
            isSelected.value = 'custom'
            break;
    }


};
function handleSelectDatePicker(){
    dp.value.selectDate();
    dp.value.closeMenu();
}

const selectPreset = (preset) => {
    selectedPreset.value = preset;
};
const handleUpdate = (value) => {
    emit('update:modelValue', value);
};
</script>

