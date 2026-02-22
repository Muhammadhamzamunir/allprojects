<template>
  <div class="mt-3 sm:mt-0 w-full relative" ref="dropdownWrapper">
    <div class="flex rounded-md shadow-sm">
      <div class="relative flex-grow focus-within:z-10">
        <div class="relative">
          <div class="flex items-center">
            <div class="relative flex-1">
              <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
            </div>
            <input v-model="localQuery" @focus="showDropdown = true"
              class="w-full rounded-l-md border-0 py-2 pl-10 text-sm text-gray-900 ring-1 ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-indigo-600"
              placeholder="Search Client by Name, Email, Phone ..." autocomplete="off" />
            <button type="button" @click="toggleDropdown"
              class="absolute inset-y-0 right-0 flex items-center  px-2 focus:outline-none">
              <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
            </button>
            </div>
            <button type="button" @click="addNewClient"
              class="inline-flex whitespace-nowrap items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-50">
              <PlusIcon class="h-5 w-5 text-gray-400" />
              Add New
            </button>
          </div>
          <div v-if="showDropdown" ref="dropdownRef" @scroll="handlePaginatedScroll"
            class="absolute z-10 mt-1 max-h-72 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
            <div
              class="px-4 py-2.5 text-xs flex items-center justify-start gap-2 border-b border-gray-300 sticky -mt-1 -top-1 bg-white z-10">
              <span @click.stop="updateFilter('all')" :class="filterClass('all')">All</span>
              <span v-if="filters.includes('supplier')" @click.stop="updateFilter('supplier')"
                :class="filterClass('supplier')">Supplier</span>
              <span v-if="filters.includes('customer')" @click.stop="updateFilter('customer')"
                :class="filterClass('customer')">Customers</span>
              <span v-if="filters.includes('employee')" @click.stop="updateFilter('employee')"
                :class="filterClass('employee')">Employee</span>
            </div>

            <div v-if="!isLoading && clients.length > 0" v-for="client in clients" :key="client.id">
              <div
                class="group flex select-none items-center rounded-md p-2 cursor-pointer hover:bg-gray-100 hover:text-gray-900"
                @click="selectClient(client)">
                <span
                  class="inline-flex min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">
                  <span class="text-sm font-medium leading-none text-white">{{ client.clientable.name_prefix }}</span>
                </span>
                <div class="ml-3 flex-auto divide-x divide-gray-200 flex gap-x-2">
                  <span class="truncate flex items-center">
                    {{ client.clientable.full_name }}
                    <span v-if="client.business?.name"
                      class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                      {{ client.business?.name }}
                    </span>
                    <TruckIcon v-if="client?.type == 'supplier'" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'">
                    </TruckIcon>
                  </span>
                  <span v-if="client.clientable.email" class="pl-2 text-gray-500">{{ client.clientable.email }}</span>
                  <span v-if="client.clientable.phone" class="pl-2 text-gray-500">{{ client.clientable.phone }}</span>
                </div>
                <ChevronRightIcon class="group-hover:block hidden ml-3 h-5 w-5 flex-none text-gray-400"
                  aria-hidden="true" />
              </div>
            </div>

            <div v-if="clients.length === 0 && !isLoading"
              class="py-6 w-full flex justify-center items-center flex-col">
              <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
              <p class="mt-4 font-semibold text-gray-900">No results found</p>
              <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
            <div v-if="isLoading || isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col"
              :class="[isAPIInProgress ? '' : 'min-h-48']">
              <Loader :isLoading="true" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-show="customerDrawerOpen" >
    <NewCustomerDrawer :open="customerDrawerOpen" @close="closeCustomerDrawer" @clientCreated="clientCreated" />
  </div>

</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import debounce from 'lodash/debounce'
import store from "../../store/index.js"
import { ChevronUpDownIcon, MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/20/solid'
import { ChevronRightIcon, NoSymbolIcon, TruckIcon, } from '@heroicons/vue/24/outline'
import Loader from '../reuseable/Loader.vue'
import NewCustomerDrawer from '../customers/NewCustomerDrawer.vue'

const localQuery = ref('')
const showDropdown = ref(false)
const isLoading = ref(false)
const isAPIInProgress = ref(false)
const dropdownRef = ref(null)
const dropdownWrapper = ref(null)
const currentFilter = ref('all');
const customerDrawerOpen = ref(false)
const props = defineProps({
  modelValue: {
    type: Object,
    default: null
  },
  filters: {
    type: Array,
    default: []
  }
})
const emit = defineEmits(['update:modelValue', 'onSelect',])
const clients = computed(() => store.state.customer.customers || [])
const meta = computed(() => store.state.customer.meta || {})

const debouncedGetClients = debounce(getClients, 300)

watch([localQuery, currentFilter], ([newQ, newF], [oldQ, oldF]) => {
  if (newQ.trim() !== oldQ.trim() || newF !== oldF) debouncedGetClients()
})
watch(showDropdown, (v) => { if (v) debouncedGetClients() })

function toggleDropdown() { showDropdown.value = !showDropdown.value }
function selectClient(client) {
  emit('update:modelValue', client);
  emit('onSelect', client)
  showDropdown.value = false;
}

function clientCreated(client) {
 selectClient(client)
}
function getClients() {
  isLoading.value = true
  const typeArray = currentFilter.value !== 'all'
    ? [currentFilter.value]
    : props.filters
  const typeParam = encodeURIComponent(JSON.stringify(typeArray))

  const url = `/clients?paginate_type=cursor&query=${encodeURIComponent(localQuery.value)}&type=${typeParam}`

  store.dispatch('customer/getCustomers', { url })
    .catch(err => {
      console.error(err)
      store.dispatch('notification/showErrorNotification', { message: 'Failed to fetch customers' }, { root: true })
    })
    .finally(() => { isLoading.value = false })
}

function addNewClient() {
  customerDrawerOpen.value = true
}
function closeCustomerDrawer() {
  customerDrawerOpen.value = false
}
function isEventInside(event) {
  const target = event.target
  if (dropdownWrapper.value && dropdownWrapper.value.contains(target)) return true
  if (dropdownRef.value && dropdownRef.value.contains(target)) return true
  const path = event.composedPath ? event.composedPath() : (event.path || [])
  if (Array.isArray(path) && path.length) {
    return path.some(el => el === dropdownWrapper.value || el === dropdownRef.value)
  }
  return false
}

function handlePointerDown(e) {
  if (!showDropdown.value) return
  if (isEventInside(e)) return
  showDropdown.value = false
  localQuery.value = ''
}

onMounted(() => {
  document.addEventListener('pointerdown', handlePointerDown, true)
})
onBeforeUnmount(() => {
  document.removeEventListener('pointerdown', handlePointerDown, true)
})

function handlePaginatedScroll() {
  const el = dropdownRef.value
  const pagination = meta.value

  if (el && pagination?.next_cursor && !isAPIInProgress.value) {
    const scrollBottom = el.scrollTop + el.clientHeight
    const scrollHeight = el.scrollHeight
    const buffer = 20

    if (scrollHeight - scrollBottom <= buffer) {
      isAPIInProgress.value = true
      const typeArray = currentFilter.value !== 'all'
        ? [currentFilter.value]
        : props.filters

      const typeParam = encodeURIComponent(JSON.stringify(typeArray))
      const url = `/clients?paginate_type=cursor&cursor=${pagination.next_cursor}&query=${encodeURIComponent(localQuery.value)}&type=${typeParam}`
      store.dispatch('customer/getCustomersWithCursor', { url })
        .catch((error) => {
          console.error('Error fetching more customers:', error)
          store.dispatch(
            'notification/showErrorNotification',
            { message: 'Failed to load more customers' },
            { root: true }
          )
        })
        .finally(() => {
          isAPIInProgress.value = false
          scrollUpSlightly(dropdownRef.value)
        })
    }
  }
}

function scrollUpSlightly(el, offset = 55) { if (el && el.scrollTop > offset) el.scrollTop -= offset }
function updateFilter(filter) {
  currentFilter.value = filter
  debouncedGetClients()
}
const filterClass = (filter) => {
  return [
    currentFilter.value === filter ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-900',
    'inline-flex cursor-pointer items-center mx-1 rounded-md px-4 py-1 text-xs font-medium ring-1 ring-inset ring-gray-500/10'
  ].join(' ');
};
</script>
