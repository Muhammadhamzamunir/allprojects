<template>
    <div v-if="formFields.length > 0"  class="col-span-full grid  gap-4" :class="[isDrawer ? 'md:grid-cols-6' : 'md:grid-cols-12']" ref="formContainer">
        <div  v-for="(field, index) in formFields" :key="index" class="relative group" :class="[field.position ? `col-span-${field.position*3}` : 'col-span-3']">
            <FormKit type="group" v-model="values">
                <FormKit
                    :key="`${field.id}-${field.type}-${item? item.id : ''}`"
                    :type="getInputType(field)"
                    :fieldType="field.type"
                    :name="field.label"
                    :label="field.label"
                    :data="catalogs.find(item => item.id === field.catalog_id)?.children || []"
                    :options="field.options || []"
                    :accept="(field.fileTypes || '').split(',').map(ext => ext.trim().startsWith('.') ? ext.trim() : '.' + ext.trim()).join(',')"
                    :validation="[ field.required ? 'required' : null,field.type === 'tel' ? 'phoneGlobal' : null].filter(Boolean).join('|')"
                    :validation-messages="{phoneGlobal: 'Invalid phone number'}"
                    :decorator-icon="'none'"
                    :select-icon = "'none'"
                    label-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                    legend-class="$reset block text-sm font-medium text-gray-900 cursor-pointer"
                    inner-class="$reset"
                    outer-class="$reset"
                    asterisk-class="text-red-600 ml-1"
                    options-class="$reset flex pl-1 flex-wrap gap-4 items-center mt-2 "
                    option-class="$reset"
                    :messages-class="'$reset text-red-600'"
                    :wrapper-class="`${(field.type === 'radio' || field.type === 'checkbox')  ? '$reset flex items-center gap-2' : ''}`"
                    fieldset-class="$reset"
                    :input-class="applyInputClass(field.type)"
                />
            </FormKit>
        </div>
    </div>
</template>
<script setup>
import {createInput, FormKit} from "@formkit/vue";
import DatePickerComponent from "./inputs/DatePickerComponent.vue";
import PhoneInputComponent from "./inputs/PhoneInputComponent.vue";
import PriorityComponent from "./inputs/PriorityComponent.vue";
import {computed, onMounted, ref, watch} from "vue";
import store from "../../../store/index.js";
import SelectEmployeeComponent from "./inputs/SelectEmployeeComponent.vue";
import AssetLocationComponent from "./inputs/AssetLocationComponent.vue";
import ServiceDetailComponent from "./inputs/ServiceDetailComponent.vue";
import MultiSelectFormInputComponent from "./inputs/MultiSelectFormInputComponent.vue";
import ToggleComponent from "./inputs/ToggleComponent.vue";
import SingleSelectFormInputComponent from "./inputs/SingleSelectFormInputComponent.vue";
const props = defineProps(['formFields','groupValues', 'isDrawer', 'item'])
const emit =  defineEmits(['update:groupValues']);
const formContainer = ref();
const catalogs = computed(()=>store.state.registery.data)
const values = computed({
    get() {
        return props.groupValues
    },
    set(val){
        if (val) {
            emit("update:groupValues", val);
        }

    }
})
function applyInputClass(type){
    if(type === 'checkbox'){
        return "$reset h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
    }else if(type === 'radio'){
        return "$reset h-4 w-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600"
    }
    else if(type === 'file'){
        return "$reset w-full text-gray-900 ring-gray-300 mt-2 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
    }else{
        return "$reset w-full text-gray-900 ring-gray-300 mt-2 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
    }
}
function getInputType(field) {
    if (field?.is_single_select_catalog !== undefined) {
        return createInput(
            field.is_single_select_catalog ? SingleSelectFormInputComponent : MultiSelectFormInputComponent,
            { props: ['data', 'fieldType'] }
        );
    }
    if (field.type === 'date') return createInput(DatePickerComponent);
    if (field.type === 'tel') return createInput(PhoneInputComponent);
    if (field.type === 'employee') return createInput(SelectEmployeeComponent);
    if (field.type === 'priority') return createInput(PriorityComponent);   
    if (field.type === 'service_detail') return createInput(ServiceDetailComponent);
    if (field.type === 'toggle') return createInput(ToggleComponent);
    return field.type;
}

onMounted(() => {    
   catalogs.value.filter(item => item.registry_type === 'custom').length === 0 ?  getCatalog() : null
})
watch(()=>props.formFields, (newVal)=>{
    if(newVal.length){
        setTimeout(()=>{
            if (formContainer.value) {
                formContainer.value.addEventListener('input', (e) => {
                    if (e.target.tagName === 'TEXTAREA') {
                        autoResize(e.target)
                    }
                })

                formContainer.value.querySelectorAll('textarea').forEach((ta) => {
                    ta.style.height = 'auto'
                    ta.style.overflow = 'hidden'
                    autoResize(ta)
                })
            }
        }, 300)
    }
})
function getCatalog(){
    const filter = encodeURIComponent(JSON.stringify(['children']));
    store.dispatch('registery/getRegistery', `/registories?registry_type=custom&with=${filter}`).then((res)=>{}).catch((err)=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
    })
}
function autoResize(el) {
    el.style.height = 'auto'
    el.style.height = el.scrollHeight + 'px'
}
</script>
