<template>
  <div class="py-4">
    <CardComponent>
      <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-lg bg-white">
        <div class="space-y-2 sm:items-center sm:gap-4 sm:space-y-0">
          <div class="flex items-center justify-between border-b-1 border-gray-100 pb-2">
            <h3 class="text-sm font-semibold leading-6 text-gray-900">Quotes</h3>
            <button
              @click="newQuote"
              :disabled="!workorder?.id"
              :class="[!workorder?.id ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']"
              type="button"
              class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
              <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
              Quote
            </button>
          </div>

          <div class="flow-root">
            <div class="inline-block min-w-full align-middle">
              <table class="min-w-full divide-y divide-gray-100">
                <thead>
                  <tr class="bg-gray-100">
                    <th class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900">ID</th>
                    <th class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net Amount</th>
                    <th class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                    <th></th>
                  </tr>
                </thead>

                <tbody v-if="quotes.length > 0 && !isLoading" class="divide-y divide-gray-200 bg-white">
                  <tr v-for="quote in quotes" :key="quote.id" class="border-b border-gray-900/5">
                    <td class="whitespace-nowrap py-2 px-2 text-sm text-gray-500">{{ quote.uid }}</td>
                    <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">
                      <div class="inline-flex">
                        <Listbox as="div" :key="quote.id">
                          <div class="relative">
                            <div class="inline-flex divide-x divide-white rounded-md shadow-sm">
                              <div
                                class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                                :style="{ backgroundColor: quote.status.status_group.color }"
                              >
                                <p class="text-xs font-semibold">{{ quote.status.name }}</p>
                              </div>
                              <ListboxButton
                                class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                                :style="{ backgroundColor: quote.status.status_group.color }"
                              >
                                <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                              </ListboxButton>
                            </div>

                            <transition
                              leave-active-class="transition ease-in duration-100"
                              leave-from-class="opacity-100"
                              leave-to-class="opacity-0"
                            >
                              <ListboxOptions
                                class="absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                                style="max-height: 250px; overflow-y: auto;"
                              >
                                <li v-for="(group, index) in estimateStatusGroups" :key="index">
                                  <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 border-b border-gray-200">
                                    {{ group.name }}
                                  </h2>
                                  <ul class="text-sm text-gray-800">
                                    <ListboxOption
                                      as="template"
                                      v-for="status in group.statuses"
                                      :key="status.id"
                                      :value="status"
                                      v-slot="{ active }"
                                    >
                                      <li
                                        :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-gray-700 select-none py-2 px-3 text-xs']"
                                        @click="status.name === statusKeys.APPROVED
                                          ? openSignatureModal(status, quote)
                                          : handleQuoteStatusChange(status, quote)"
                                      >
                                        <div class="flex justify-between">
                                          <span
                                            class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs text-white font-normal ring-1 ring-inset ring-gray-400/20"
                                            :style="{ backgroundColor: group.color }"
                                          >
                                            {{ status.name }}
                                          </span>
                                          <CheckIcon
                                            v-if="quote.status.name === status.name"
                                            class="h-5 w-5 text-indigo-600"
                                            aria-hidden="true"
                                          />
                                        </div>
                                      </li>
                                    </ListboxOption>
                                  </ul>
                                </li>
                              </ListboxOptions>
                            </transition>
                          </div>
                        </Listbox>
                      </div>
                    </td>

                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">
                      {{ $formatAmount(quote.amount) }}
                    </td>
                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">
                      {{ $timeFormat(quote.created_at) }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500 flex items-center justify-end">
                      <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">
                        <MenuButton
                          class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100"
                        >
                          <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                        </MenuButton>

                        <transition
                          enter-active-class="transition ease-out duration-100"
                          enter-from-class="transform opacity-0 scale-95"
                          enter-to-class="transform opacity-100 scale-100"
                          leave-active-class="transition ease-in duration-75"
                          leave-from-class="transform opacity-100 scale-100"
                          leave-to-class="transform opacity-0 scale-95"
                        >
                          <MenuItems
                            class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                          >
                            <div class="py-1">
                              <MenuItem v-slot="{ active }">
                                <a
                                  :href="`https://app.fixitize.com/${businessDetails.application_key}/quote/${quote.id}`"
                                  target="_blank"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Preview
                                </a>
                              </MenuItem>

                              <MenuItem v-slot="{ active }">
                                <a
                                  @click="copyPreviewURL(`https://app.fixitize.com/${businessDetails.application_key}/quote/${quote.id}`)"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Copy Preview URL
                                </a>
                              </MenuItem>

                              <MenuItem v-slot="{ active }">
                                <a
                                  @click="sendAsEmailOrSMS(findStatusByName(estimateStatusGroups, statusKeys.AWAITING_APPROVAL), quote, 'quote', 'email')"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Send as Email
                                </a>
                              </MenuItem>

                              <MenuItem v-slot="{ active }">
                                <a
                                  @click="openSignatureModal(findStatusByName(estimateStatusGroups, statusKeys.APPROVED), quote)"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Mark as Approved
                                </a>
                              </MenuItem>

                              <MenuItem v-slot="{ active }">
                                <a
                                  @click="handleQuoteStatusChange(findStatusByName(estimateStatusGroups, statusKeys.REJECTED), quote)"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer' ]"
                                >
                                  Mark as Rejected
                                </a>
                              </MenuItem>

                              <MenuItem v-if="workorder?.type === 'Estimate'"
                                v-slot="{ active }"
                              >
                                <a
                                  @click="handleQuoteConvert(quote)"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Convert to Work Order
                                </a>
                              </MenuItem>

                              <MenuItem v-slot="{ active }">
                                <a
                                  @click="handleQuoteDelete(quote)"
                                  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']"
                                >
                                  Delete
                                </a>
                              </MenuItem>
                            </div>
                          </MenuItems>
                        </transition>
                      </Menu>
                    </td>
                  </tr>
                </tbody>
              </table>

              <div v-if="quotes.length === 0 && !isLoading" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
              </div>

              <div v-if="isLoading" class="flex items-center justify-center py-16">
                <Loader :isLoading="isLoading" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </CardComponent>

    <SignatureModal :open="signatureModalOpen" @close="closeSignatureModal" @signatureCreated="signatureCreated" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from "vue";
import { useRouter } from "vue-router";
import store from "../../../../store/index.js";
import CardComponent from "../../../../layouts/CardComponent.vue";
import SignatureModal from "../../../quotes-and-estimates/SignatureModal.vue";
import Loader from "../../../reuseable/Loader.vue";
const router = useRouter();
import {
  PlusIcon,
  EllipsisVerticalIcon,
  ChevronDownIcon,
  CheckIcon,
  NoSymbolIcon,
} from "@heroicons/vue/24/outline";
import {
  Listbox,
  ListboxButton,
  ListboxOption,
  ListboxOptions,
  Menu,
  MenuButton,
  MenuItem,
  MenuItems,
} from "@headlessui/vue";
import {getTimeLine} from "../../../../composables/WorkOrder/useFetchTimeLine.js";

const businessDetails = computed(()=> store.state.app.business)
const workorder = computed(() => store.state.workOrderDetail?.data);
const quotes = computed(() => store.getters["estimate/quotes"]);
const isLoading = computed(() => store.getters["estimate/isLoading"]);
const statusKeys = computed(() => store.getters["estimate/statusKeys"]);
const findStatusByName = store.getters["estimate/findStatusByName"];
const setBreadcrumbs = inject('setBreadcrumbs');
const estimateStatusGroups = ref([]);
const signatureModalOpen = ref(false);
const selectedQuote = ref({});

const getQuoteStatusGroup = async () => {
  const type = encodeURIComponent(JSON.stringify(["estimate"]));
  const res = await store.dispatch("statusGroup/get", {
    url: `/status-groups?groupable_type=${type}&is_visible=true`,
  });
  estimateStatusGroups.value = res.data.data;
};

const getQuotes = async () => {
  if (!workorder.value?.id) return;
  await store.dispatch("estimate/get", {
    url: `/customer-quotes?work_order_id=${workorder.value.id}`,
  });
};

onMounted(async () => {
  try {
    await Promise.all([getQuoteStatusGroup(), getQuotes()]);
  } catch (error) {
    store.dispatch("notification/showErrorNotification", {
      message: "Something went wrong",
    }, { root: true } );
  }
});

const openSignatureModal = (status, quote) => {
  signatureModalOpen.value = true;
  selectedQuote.value = { status, quote };
};

const closeSignatureModal = () => {
  signatureModalOpen.value = false;
};

const signatureCreated = (signature) => {
  selectedQuote.value.quote.signature = signature;
  handleQuoteStatusChange(selectedQuote.value.status, selectedQuote.value.quote);
};

const newQuote = async () => {
  if (!workorder.value?.id) return;
  const payload = {
    work_order_id: workorder.value.id,
    fault_items: workorder.value.fault_items,
  };
  try {
    await store.dispatch("estimate/createQuote", payload);
    getTimeLine();
  } catch {
    store.dispatch("notification/showErrorNotification", {
      message: "Something went wrong",
    }, { root: true  });
  }
};

const handleQuoteStatusChange = async (newStatus, quote) => {
  const prevStatus = quote.status;
  if (prevStatus === newStatus) return;
  const payload = {
    id: quote.id,
    signature: quote.signature,
    status_id: newStatus?.id ?? null,
    transaction_register_id: store.state.register,
  };
  try {
    await store.dispatch("estimate/createQuote", payload);
    store.dispatch("notification/showSuccessNotification", {
      message: `Changed Status to ${newStatus.name}`,
    }, { root: true } );
    getTimeLine();
  } catch (error) {
    quote.status = prevStatus;
    store.dispatch("notification/showErrorNotification", {
      message: "Something went wrong",
    }, { root: true } );
  }
};
const handleQuoteDelete = (quote) => {
    let payload = {
        'id' : quote.id
    }
    store.dispatch('estimate/deleteQuote', payload).then( (res) => {
        getTimeLine();
        store.dispatch('notification/showSuccessNotification', { message: `Deleted Successfully` }, { root: true });
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
const handleQuoteConvert = (quote) => {
    let payload = {
        'id' : quote.id
    }
    store.dispatch('estimate/convertQuote', payload).then( (res) => {
      store.commit("app/SetIsLoading", true, { root: true });
        store.dispatch('workOrderDetail/getWorkOrder', res.data.data.id).then(()=>{
          store.commit("app/SetIsLoading", false, { root: true });
          router.push({ name: 'WorkOrderDetails', params: { id: res.data.data.id } });
          const breadcrumps = [
            { name: 'work Orders', to: { name: 'WorkOrders' }, current: false },
            { name: res?.data?.data?.uid || 'WOXX', to: '', current: true },
        ]
        setBreadcrumbs(breadcrumps);
        });
       
        getTimeLine();
        store.dispatch('notification/showSuccessNotification', { message: `Converted to Work Order` }, { root: true });
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
function copyPreviewURL(url) {
    navigator.clipboard.writeText(url).then(() => {
        store.dispatch('notification/showSuccessNotification', {message: `Copied URL`}, {root: true});
    }).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', {message: 'Failed to copy URL'}, {root: true});
    });
}
const sendAsEmailOrSMS = (newStatus, quote, entity, send_as) => {
    let payload = {
        'entity' : entity,
        'entity_id' : quote.id,
        'status_id' : newStatus?.id ?? null,
        'send_as' : send_as
    }
    store.dispatch('notification/sendAsEmailOrSMS', payload).then(() => {
          getTimeLine();
        store.dispatch('notification/showSuccessNotification', { message: `${send_as === 'email' ? 'Email' : 'SMS'} sent successfully` }, { root: true });
    }).catch(error => {
       console.error(error);
        const message = error?.response?.data?.message ?? error?.message ?? 'Something went wrong';
        store.dispatch('notification/showErrorNotification', { message }, { root: true });
    });
}
</script>
