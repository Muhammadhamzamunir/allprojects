<template>
        <a @click="printLabel" :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Print Label</a>
</template>

<script setup>
import JsBarcode from "jsbarcode";
import {computed, ref} from "vue";
import store from "../../../store/index.js";
import {useRoute, useRouter} from "vue-router";
const workorder = computed(() => store.state.workorder.data);
const props = defineProps(['active']);
const route = useRoute();
const router = useRouter();
const route_name = ref(['EstimateDetails', 'Estimate'].includes(route.name) ? 'Estimate' : 'Workorder');
const printLabel = () => {
    const _UID = workorder.value.uid;
    const _CUSTOMER = workorder.value.lead.customer;
    const _ITEM_SERVICE = workorder.value.item_or_service ?? '';
    const _SERIAL = _ITEM_SERVICE?.asset?.serial_number ?? '';
    const _DEVICE = workorder.value.item_or_service?.directories?.slice(1)?.map((item)=> item.name).join(' ') ?? ''
    const _LOCATION = workorder.value?.dynamic_attributes?.assets?.['Location']?.name ?? ''

    // Create the printable content directly in the current window
    const labelContent = `
        <div style="width: 4in; height: 2in; padding: 10px; border: 1px solid #000; border-radius: 15px; font-family: Arial, sans-serif; font-size: 12px; box-sizing: border-box; margin: 0 auto; display: block; text-align: left;">

            <!-- Ticket Info -->
            <div style="display: flex; justify-content: space-between;  font-size: 12px; ">
                <div  style="flex: 1; ">${ route_name.value === 'Estimate' ? 'Estimate' : 'Work Order' }: ${ _UID }</div>
                <div  style="flex: 1; ">Device: ${ _DEVICE }</div>
            </div>

            <!-- Customer and Contact -->
            <div style="display: flex; justify-content: space-between; font-size: 12px;">
                <div style="flex: 1;">Customer: ${ _CUSTOMER.full_name ?? '' }</div>
                <div style="flex: 1;">Serial: ${ _SERIAL ?? ''}</div>
            </div>

            <!-- Passcode and BIN -->
            <div style="display: flex; justify-content: space-between; font-size: 12px;">
               <div style="flex: 1;">Contact:  ${ _CUSTOMER.phone ?? '' }</div>
                <div style="flex: 1;">Location: ${ _LOCATION }</div>
            </div>

            <!-- Barcode -->
            <div style="text-align: center; margin-top: 10px;">
                <span>${ workorder.value.barcode_number ?? ''}</span>
                <br>
                <svg id="label-barcode"></svg>
            </div>
        </div>
    `;


    const iframe = document.createElement('iframe');
    iframe.style.position = 'absolute';
    iframe.style.width = '0px';
    iframe.style.height = '0px';
    iframe.style.border = 'none';
    document.body.appendChild(iframe);

    const iframeDoc = iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write('<html><head><title>Print Labels</title><style>');
    iframeDoc.write('body { margin: 0; padding: 0; }');
    iframeDoc.write('@page { size: 4in 2in; margin: 0; }');
    iframeDoc.write('</style></head><body>');
    iframeDoc.write(labelContent);
    iframeDoc.write('</body></html>');
    iframeDoc.close();

    iframe.onload = () => {

        const barcodeElement = iframe.contentWindow.document.getElementById('label-barcode');

        if (barcodeElement) {
            JsBarcode(barcodeElement, workorder.value.barcode_number || "3aaec547 0ce5 4a1b", {
                format: "CODE128", // Barcode type
                width: 2, // Barcode width
                height: 40, // Barcode height
                displayValue: false, // Display the value beneath the barcode
            });

            iframe.contentWindow.focus();
            iframe.contentWindow.print();

            // Remove the iframe after printing
            document.body.removeChild(iframe);
        } else {
            console.error('Error: No SVG element to render the barcode.');
        }
    };
}
</script>

