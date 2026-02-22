<template>
    <div class="w-full " >
        <FormKit  :key="formKey" type="form" ref="workOrderDetailForm"  :submit-attrs="{ inputClass: '$reset hidden',wrapperClass: '$reset hidden', outerClass: '$reset hidden' }" :messages-class="'$reset hidden'" >
            <div class="grid grid-cols-12 gap-4 mt-4 w-full justify-between" >
                <DynamicFormFieldsComponent  :isDrawer="false" :formFields="formFields?.order_details || []" :groupValues="orderDetails" @update:groupValues="item.dynamic_attributes.order_details = $event"></DynamicFormFieldsComponent>
            </div>
        </FormKit>
    </div>
</template>
<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import store from '../../../store';
import DynamicFormFieldsComponent from '../../reuseable/form/DynamicFormFieldsComponent.vue';
import events from '../../../store/modules/events';
const formFields = computed(() => store.state.formCustomization.formFields?.dynamic_attributes);
const props = defineProps({
    item: Object
})

const formKey = ref(0);

const orderDetails = computed(() => {
    if (!props.item.dynamic_attributes) {
        props.item.dynamic_attributes = {assets: {}, order_details: {}};
    }
    if (!props.item.dynamic_attributes.order_details) {
        props.item.dynamic_attributes.order_details = {};
    }
    return props.item.dynamic_attributes.order_details;
});

watch(() => props.item?.id, () => {
    formKey.value += 1;
});

watch(() => props.item?.dynamic_attributes, () => {
    formKey.value += 1;
});
</script>
