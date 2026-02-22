<template>

</template>

<script setup>
import {computed, onMounted, ref, watch} from 'vue'


import store from "../../store/index.js";
onMounted(() => {
    store.dispatch('customer/getCustomers');
});

const props = defineProps({
    open: Boolean
});

watch(() => props.open, (newVal, oldVal) => {
    console.log('open changed from', oldVal, 'to', newVal);
}, { immediate: true });

const customers = computed(() => {
    return store.state.customer.data;
});

const customer = computed(() => {
    return store.state.sale.data.customer
});


const isCustomerEmpty = computed(() => {
    return Object.keys(customer.value).length === 0 && customer.value.constructor === Object;
});


const recent = customers.value;

const open = ref(false)
const query = ref('')
const filteredCustomers = computed(() =>
    query.value === ''
        ? customers.value
        : customers.value.filter((person) => {
            return person.full_name.toLowerCase().includes(query.value.toLowerCase())
        })
)

function onSelect(person) {
    window.location = person.url
}

function showCustomers() {
    open.value = true  // This will open the dialog
}

// Optional: function to close the dialog if needed elsewhere
function closeDialog() {
    open.value = false
}

function applyCustomer(customer){
    store.dispatch('sale/applyCustomerInSale', customer);
    closeDialog();
}


const emits = defineEmits(['update:showAdvance'])

</script>
