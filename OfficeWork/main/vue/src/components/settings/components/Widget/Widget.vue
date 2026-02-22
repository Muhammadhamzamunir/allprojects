<template>
    <div>
        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Booking</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Copy the code to let customers place bookings and estimate costs on your site.</p>
            </div>

            <div class="relative grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="sm:col-span-6 min-h-32 text-gray-500 bg-gray-100 rounded-md text-sm font-mono ">
                    <pre class=" p-5 whitespace-normal h-full overflow-auto break-words">
                        <div class="mt-3 pr-3">
                            <code >{{ bookingScript }}</code>
                        </div>
                    </pre>
                    <p
                        class="absolute top-3 right-2 px-3 py-1 rounded-md text-sm font-semibold cursor-pointer"
                        :class="[
                                copied ? 'text-red-600 ' : 'text-indigo-600 ',
                                'transition-all duration-300 ease-in-out'
                            ]"
                        @click="copyCode"
                    >
                        {{ copied ? 'Copied!' : 'Copy' }}
                    </p>

                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {useRequireFeature} from "../../../../composables/useRequireFeature";
useRequireFeature('widgets')
import { ref, computed, onMounted,inject } from 'vue';
import store from "../../../../store/index.js";
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Widgets', to: { name: 'WidgetsSetting' }, current: true },
    ]);
});

const bookingScript = computed(() => store.state.widget.booking_script);
const copied = ref(false);
const copyCode = async () => {
    try {
        await navigator.clipboard.writeText(bookingScript.value);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 1500);
    } catch (err) {
        console.error('Copy failed', err);
    }
};
</script>


