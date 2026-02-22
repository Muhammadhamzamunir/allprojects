    <template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95" enter-to="opacity-100 translate-y-0 md:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 md:scale-100" leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95">
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
                            <div class="relative min-h-96 rounded-lg flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
                                <button type="button" class="absolute right-4 top-4 text-gray-400 hover:text-gray-500 sm:right-6 sm:top-8 md:right-6 md:top-6 lg:right-8 lg:top-8" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                                <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                                    <div class="h-full overflow-hidden flex items-center justify-center rounded-lg  sm:col-span-4 lg:col-span-5">
                                        <img :src="copyInventory?.inventory?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-full max-h-96 min-h-96 w-full flex-none  ring-1 p-0 shadow ring-gray-50  object-contain"
                                             :class="[copyInventory?.inventory?.image?.content?'p-0 object-cover rounded-lg':' h-full  rounded-2xl']"
                                        />
                                    </div>
                                    <div class="sm:col-span-8 lg:col-span-7">
                                        <h2 class="text-2xl font-bold text-gray-900 sm:pr-12">{{ inventory?.name }}</h2>
                                        <section aria-labelledby="information-heading" class="mt-2">
                                            <h3 id="information-heading" class="sr-only">Product information</h3>

                                            <p class="text-2xl text-gray-900 ">{{ $formatAmount(inventory?.subtotal ?? 0) }}  <span  :class="['ml-2 h-2 w-2 flex-shrink-0 rounded-full', getStatusClass]" aria-hidden="true"></span>  <span class="text-xs ">{{getCurrentBranchInventory(copyInventory.inventory_item)?.in_stock_quantity ?? 0}} {{ copyInventory?.inventory_unit?.name }}</span></p>

                                            <div class="mt-2">
                                                <h4 class="sr-only">Reviews</h4>
                                                <div class="flex items-center">
                                                    <div class="flex items-center text-sm"> SKU: {{ copyInventory?.inventory_item?.sku  }}</div>
                                                    <span v-if="copyInventory?.serialized" class="ml-3 text-sm font-medium text-indigo-600 hover:text-indigo-500">Serialized</span>
                                                </div>
                                                <div class="flex mt-2 items-center text-sm">
                                                    <div class="flex items-center"> Quantity: {{ quantity ? copyInventory.quantity - quantity : copyInventory.quantity  }}</div>
                                                </div>
                                                <div class="mt-2" v-if="copyInventory?.inventory?.serialized">
                                                    <span v-for="serial in serials" class="my-1 inline-flex items-center rounded-md bg-gray-100 px-2 mr-1 py-1 text-xs font-medium text-gray-600">{{ serial.serial_number }}</span>
                                                </div>
                                            </div>
                                        </section>
                                        <section aria-labelledby="options-heading" class="mt-6 min-h-80 flex flex-col">
                                            <div class=" space-y-6 sm:flex sm:items-center sm:space-y-0 sm:space-x-10">
                                                <div v-for="notificationMethod in notificationMethods" :key="notificationMethod.id" class="flex items-center">
                                                    <input v-model="model.type" :id="notificationMethod.id" :value="notificationMethod.id" name="notification-method" type="radio"  class="relative size-4 appearance-none rounded-full border border-gray-300 bg-white before:absolute before:inset-1 before:rounded-full before:bg-white not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:before:bg-gray-400 forced-colors:appearance-auto forced-colors:before:hidden" />
                                                    <label :for="notificationMethod.id" class="ml-3 block text-sm/6 font-medium text-gray-900">{{ notificationMethod.title }}</label>
                                                </div>
                                            </div>
                                            <p v-if="validationErrors.type"   class="mt-2 text-sm text-red-600">
                                                {{ validationErrors.type }}
                                            </p>
                                            <div class="sm:col-span-3 mt-2" v-if="model.type === 'rma'">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Reason</label>
                                                <select v-model="model.reason"  class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option  :value="reason" v-for="(reason, key) in reasons" :key="key">{{reason}}</option>
                                                </select>
                                                <p v-if="validationErrors.reason" class="mt-2 text-sm text-red-600">
                                                    {{ validationErrors.reason }}
                                                </p>
                                            </div>
                                            <div class="sm:col-span-6 mt-2 ">
                                                <label for="city" class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                <textarea rows="3"  name="note" id="note" v-model="model.note"  class="block mt-2.5 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Add your Note..." />
                                            </div>

                                            <div class="flex-1 flex items-end">
                                                <button type="button" @click="removeItem" class="mb-6 flex w-full items-center justify-center rounded-md border border-transparent bg-red-600 focus:ring-red-500  hover:bg-red-700 px-8 py-3 text-base font-medium text-white focus:outline-none focus:ring-2  focus:ring-offset-2">Remove Item</button>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, reactive, ref, watch} from 'vue'
import {
    Dialog,
    DialogPanel,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const current_branch = computed( () => store.state.app.current_branch);
const props = defineProps(['open', 'inventory', 'quantity']);
const emit = defineEmits(['close']);
const copyInventory = ref({});
const validationErrors = reactive({
    type: '',
    reason: ''
})
watch([()=> props.open ,() => props.inventory, ()=> props.quantity], ([newOpen, newInventory, newQuantity]) => {
    if (newOpen && newInventory) {
        copyInventory.value = JSON.parse(JSON.stringify(newInventory));
        model.quantity = newQuantity ? newInventory.quantity - newQuantity :  newInventory?.quantity
    }
}, { immediate: true, deep: true });
const serials = ref([]);
watch(copyInventory, (newVal) => {
    if (newVal && copyInventory.value?.inventory?.serialized) {
        const allSerialsOfThatItem = copyInventory.value.inventory_item.serial_numbers
            .filter(i => i.quote_item_id === copyInventory.value.id)

        const itemSerials = copyInventory.value.serial_numbers ?? []

        const missingSerials = allSerialsOfThatItem.filter(serial =>
            !itemSerials.some(s => s.id === serial.id)
        )
        serials.value  = missingSerials

    }else{
        serials.value = []
    }
}, { deep: true, immediate: true })

const notificationMethods = [
    { id: 're-stock', title: 'Re-Stock' },
    { id: 'rma', title: 'RMA' },
];
const reasons = [
    'Item was broken or damaged',
    'Wrong item delivered',
    'Item not as described',
    'Customer changed mind',
    'Item arrived late',
    'Duplicate order',
    'Item missing parts or accessories',
    'Product is defective or malfunctioning',
    'Accidental order',
    'Better price found elsewhere',
    'Incorrect quantity delivered',
    'Service not satisfactory',
    'Warranty claim',
    'Unauthorized purchase',
    'Customer refused delivery',
    'Billing error',
    'Other'
];
const model = reactive({
    note: null,
    type: 're-stock',
    reason: null,
    quantity: 0
});

const removeItem = () => {
    validationErrors.type   = ''
    validationErrors.reason = ''
    if (!model.type) {
        validationErrors.type = 'Please choose an option'
        return
    }
    if (model.type === 'rma' && !model.reason) {
        validationErrors.reason = 'Reason field is required'
        return
    }
    emit('removeItem', {...model, id: props.inventory.id,  serials: serials.value})
}

watch(() => model.type, (newVal) => {
    if(newVal === 're-stock'){
        model.reason = null;
    }
    validationErrors.type = ''
    if (model.type !== 'rma') validationErrors.reason = ''
})

watch(() => model.reason, () => {
    validationErrors.reason = ''
})
const getStatusClass = computed(() => {
    const status = getCurrentBranchInventory(copyInventory.value.inventory_item)?.status;
    return [
        'inline-block h-2 w-2 flex-shrink-0 rounded-full',
        status === 'in stock' ? 'bg-green-600' : (status === 'out of stock' ? 'bg-red-600' : 'bg-yellow-600')
    ].join(' ');
});

const close = () => {
    emit('close');
    serials.value = []
    Object.assign(model,{
        note: null,
        type: 're-stock',
        reason: null,
})
copyInventory.value = {};
}

function getCurrentBranchInventory(item){
    if(item && current_branch.value){
        return item.branch_inventory;
    }
    return null;
}
</script>
