    <template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-50" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95" enter-to="opacity-100 translate-y-0 md:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 md:scale-100" leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95">
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
                            <div class="relative min-h-96 rounded-lg     flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
                                <button type="button" class="absolute right-4 top-4 text-gray-400 hover:text-gray-500 sm:right-6 sm:top-8 md:right-6 md:top-6 lg:right-8 lg:top-8" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>

                                <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                                    <div class="h-full overflow-hidden flex items-center justify-center rounded-lg  sm:col-span-4 lg:col-span-5">
                                        <img :src="copyInventory?.inventory_item[0]?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-full max-h-96 min-h-96 w-full flex-none  ring-1 p-0 shadow ring-gray-50  object-contain"
                                             :class="[copyInventory?.inventory_item[0]?.image?.content?'p-0 object-cover rounded-lg':' h-full  rounded-2xl']"
                                        />
                                    </div>
                                    <div class="sm:col-span-8 lg:col-span-7">
                                        <h2 class="text-2xl font-bold text-gray-900 sm:pr-12">{{ inventory?.name }}</h2>
                                        <section aria-labelledby="information-heading" class="mt-2">
                                            <h3 id="information-heading" class="sr-only">Product information</h3>

                                            <p class="text-2xl text-gray-900 ">{{ $formatAmount(getCurrentBranchInventory(copyInventory.inventory_item[0])?.pricing_groups?.find((i)=>i.default)?.price || 0) }}  <span  :class="['ml-2 h-2 w-2 flex-shrink-0 rounded-full', getStatusClass]" aria-hidden="true"></span>  <span class="text-xs ">{{getCurrentBranchInventory(copyInventory.inventory_item[0])?.in_stock_quantity ?? 0}} {{ copyInventory?.inventory_unit?.name }}</span></p>

                                            <!-- Reviews -->
                                            <div class="mt-3">
                                                <h4 class="sr-only">Reviews</h4>
                                                <div class="flex items-center">
                                                    <div class="flex items-center"> SKU: {{ copyInventory?.inventory_item[0].sku  }}</div>
                                                    <span v-if="copyInventory?.serialized" class="ml-3 text-sm font-medium text-indigo-600 hover:text-indigo-500">Serialized</span>
                                                </div>
                                            </div>
                                        </section>
                                        <section aria-labelledby="options-heading" class="mt-6">
                                            <h3 id="options-heading" class="sr-only">Product options</h3>
                                            <div v-if="open">
                                                <div v-for="(attribute, index) in copyInventory?.matrix_attributes" class="mt-4" aria-label="Choose a size">
                                                    <div class="flex items-center justify-between">
                                                        <div class="text-sm font-medium text-gray-900">{{  (attribute.name)  }}</div>
                                                    </div>

                                                    <RadioGroup v-model="selectedAttributes[attribute.name]" class="mt-2 grid grid-cols-4 gap-4">
                                                        <RadioGroupOption as="template" v-for="attrValue in attribute.value" :key="attrValue" :value="attrValue" v-slot="{ active, checked }">
                                                            <div  :class="['cursor-pointer bg-white text-gray-900 shadow-sm', active ? 'ring-2 ring-indigo-500' : '', 'group relative flex items-center justify-center rounded-md border px-4 py-3 text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1']">
                                                                <span>{{ attrValue }}</span>
                                                                <span :class="[active ? 'border' : 'border-2', checked ? 'border-indigo-500' : 'border-transparent', 'pointer-events-none absolute -inset-px rounded-md']" aria-hidden="true" />
                                                            </div>
                                                        </RadioGroupOption>
                                                    </RadioGroup>
                                                </div>
                                                <div v-if="errorMessage" class="mt-4 text-red-600 text-sm">
                                                    {{ errorMessage }}
                                                </div>
                                                <button type="button" @click="applyInventoryItem" class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Apply Item</button>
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
import {computed, ref, watch} from 'vue'
import { Dialog, DialogPanel, RadioGroup, RadioGroupOption, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const current_branch = computed( () => store.state.app.current_branch)

const props = defineProps(['open', 'inventory'])
const emit = defineEmits(['close', 'applyInventoryItem'])
const errorMessage = ref('');

const selectedAttributes = ref({});
const filteredItems = ref([]);
const copyInventory = ref({});
watch([()=> props.open ,() => props.inventory], ([newOpen, newInventory]) => {
    if (newOpen && newInventory && newInventory.inventory_item && newInventory.inventory_item.length > 0) {
        copyInventory.value = JSON.parse(JSON.stringify(newInventory));
        copyInventory.value.inventory_item = [copyInventory.value.inventory_item[0]];
        newInventory.matrix_attributes.forEach(attribute => {
            if (attribute.value.length > 0) {
                selectedAttributes.value[attribute.name] = attribute.value[0];
            }
        });
    }
}, { immediate: true, deep: true });

watch(selectedAttributes, (newVal) => {
    if (Object.keys(newVal).length > 0 && props.open) {
        copyInventory.value = JSON.parse(JSON.stringify(props.inventory));

        filteredItems.value = props.inventory.inventory_item.filter(item => {
            const attributesMap = item.attributes.reduce((acc, attr) => {
                acc[attr.name.toLowerCase()] = attr.value;
                return acc;
            }, {});

            return Object.entries(newVal).every(([key, value]) => {
                return attributesMap[key.toLowerCase()] === value;
            });
        });

        if (filteredItems.value.length > 0){
            copyInventory.value.inventory_item = filteredItems.value;
        }
    }
}, { immediate: true, deep: true });
const applyInventoryItem = () => {
    const missingAttributes = props.inventory.matrix_attributes.some(attribute => {
        return !selectedAttributes.value[attribute.name];
    });
    if (missingAttributes) {
        errorMessage.value = "Please select an option for all attributes.";
    } else {
        errorMessage.value = '';
        emit('applyInventoryItem', copyInventory.value);
    }
}

const getStatusClass = computed(() => {
    const status = getCurrentBranchInventory(copyInventory.value.inventory_item[0])?.status;
    return [
        'inline-block h-2 w-2 flex-shrink-0 rounded-full',
        status === 'in stock' ? 'bg-green-600' : (status === 'out of stock' ? 'bg-red-600' : 'bg-yellow-600')
    ].join(' ');
});

const close = () => {
    emit('close');
    selectedAttributes.value = {};
    filteredItems.value = [];
    // copyInventory.value = {};
}

function getCurrentBranchInventory(item){
    if(item && current_branch.value){
        return item.branch_inventory;
    }
    return null;
}
function radioClicked(key ,value){
    selectedAttributes.value = {...selectedAttributes.value, key: value };
    console.log(value,selectedAttributes)
}

</script>
