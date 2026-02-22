<template>
    <div class="flex ">
        <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Purchase Order - {{ model?.uid || 'POXX' }}
        </h2>
        <div class=" mt-2 flex-1 flex items-center justify-end gap-x-3">
            <Menu as="div" class="relative ">
                <MenuButton :disabled="!model.id"
                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400">
                    <PrinterIcon class="h-5 w-5" aria-hidden="true" />
                </MenuButton>

                <transition enter-active-class="transition ease-out duration-200"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <MenuItem v-slot="{ active }" as="div" :disabled="true">
                        <MenuItem v-slot="{ active }">
                        <a @click="printWorkOrderSummary = true"
                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Print
                            PDF Summary</a>
                        </MenuItem>
                        <MenuItem v-slot="{ active }">
                        <a href="#"
                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Print
                            Payment Reciept</a>
                        </MenuItem>
                        <MenuItem v-slot="{ active }">
                        <a href="#"
                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer ']">Print
                            Asset Label</a>
                        </MenuItem>
                        </MenuItem>

                    </MenuItems>
                </transition>
            </Menu>
            <Menu as="div" class="relative ">
                <MenuButton :disabled="!model.id"
                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400">
                    <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                </MenuButton>

                <transition enter-active-class="transition ease-out duration-200"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <MenuItem v-slot="{ active }">
                        <a href="#"
                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700']">Transfer</a>
                        </MenuItem>
                        <MenuItem v-slot="{ active }">
                        <a @click=" openConfirmationModal()"
                            :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Cancel</a>
                        </MenuItem>
                    </MenuItems>
                </transition>
            </Menu>
            <button type="button" @click="navigate({ name: 'PurchaseOrders' })"
                class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <XMarkIconOutline class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                Close
            </button>
            <button @click="savePurchaseOrder" v-show="saveButtonRef" type="button"
                class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <FolderIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                Save
            </button>
        </div>
    </div>
    <div class="max-w-8xl py-4">
        <div
            class="mx-auto grid max-w-2xl grid-cols-1 grid-rows-1 items-start gap-x-8 gap-y-8 lg:mx-0 lg:max-w-none lg:grid-cols-3">
            <!-- Invoice summary -->
            <div class="lg:col-start-3 lg:row-end-1">
                <h2 class="sr-only">Summary</h2>
                <div class="rounded-lg bg-gray-50 shadow-sm ring-1 ring-gray-900/5">
                    <div
                        class="bg-gray-50 px-4 py-4 sm:rounded-lg sm:px-6 sm:py-5 md:flex md:items-center md:justify-between border-b border-gray-900/5">
                        <dl
                            class="flex-auto space-y-4 divide-y divide-gray-200 text-sm text-gray-600 md:grid md:grid-cols-1 md:gap-x-6 md:space-y-0 md:divide-y-0 lg:flex-none lg:gap-x-2">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Payment Summary</h3>
                        </dl>
                        <div class="flex gap-3">
                            <div class="flex-none self-end  ">
                                <span class=" hidden sm:block">
                                    <button type="button" :disabled="!model.id"
                                        :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                                        @click="openExpenseDrawer"
                                        class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm  font-medium text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                        + Expense
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <dl class="pt-2">
                        <div class="px-6 py-2 flex justify-between">
                            <span class="text-sm font-semibold text-gray-900">Total</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(model.total) }}</span>
                        </div>
                        <div class="px-6 py-2 flex justify-between">
                            <span class="text-sm font-normal text-gray-500">Paid</span>
                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(paid) }}</span>
                        </div>
                    </dl>
                    <div class="mt-4 border-t border-gray-900/5 py-6"></div>
                </div>
                <div class="rounded-lg bg-gray-50 mt-4 shadow-sm ring-1 ring-gray-900/5">
                    <div
                        class="bg-gray-50 px-4 py-4 sm:rounded-lg sm:px-6 sm:py-5 md:flex md:items-center md:justify-between border-b border-gray-900/5">
                        <dl
                            class="flex-auto space-y-4 divide-y divide-gray-200 text-sm text-gray-600 md:grid md:grid-cols-1 md:gap-x-6 md:space-y-0 md:divide-y-0 lg:flex-none lg:gap-x-2">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">GRN Summary</h3>
                        </dl>
                        <div class="flex gap-3">
                            <div class="mt-4 space-y-4 sm:flex sm:space-x-4 sm:space-y-0 md:mt-0">
                                <button :disabled="!model.id"
                                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                                    @click="openGRNDrawer"
                                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm  font-medium text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                    + GRN
                                </button>
                            </div>
                        </div>
                    </div>
                    <dl class="pt-2">
                        <div class="px-6 py-2 flex justify-between" v-for="(grn, key) in grns" :key="key">
                            <span class="text-sm font-normal text-gray-500">{{ grn.uid }}</span>
                            <span class="text-sm font-normal text-gray-500">
                                Posted <span class="font-semibold text-gray-900">({{ grn.status === 'posted' ? 'Yes' :
                                    'No'}})</span>
                            </span>
                        </div>
                    </dl>
                    <div class="mt-4 border-t border-gray-900/5 py-6"></div>
                </div>
            </div>

            <div class="-mx-4  sm:mx-0 sm:rounded-lg sm:pb-14 lg:col-span-2 lg:row-span-2 lg:row-end-2 xl:pb-8">
                <div class="hidden sm:block">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                            <a v-for="tab in tabs" :key="tab.name" href="#" @click.prevent="selectedTab = tab.name"
                                :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                    'group inline-flex items-center border-b-2 px-1 py-4 text-sm font-medium']"
                                :aria-current="selectedTab === tab.name ? 'page' : undefined">
                                <component :is="tab.icon"
                                    :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                                    aria-hidden="true" />
                                <span>{{ tab.name }}</span>
                            </a>
                        </nav>
                    </div>
                </div>
                <br>
                <div v-if="selectedTab === 'Order Details'">
                    <CardComponent>
                        <div class="flex-auto pl-6 pt-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Vendor Details</h3>
                        </div>
                        <div class="flex-none self-end px-6 pt-4">
                            <dt class="sr-only">Status</dt>
                            <Listbox v-model="model.status">
                                <div class="relative">
                                    <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                        <div class="inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-2 text-white shadow-sm"
                                            :style="{ backgroundColor: model.status ? model.status.color : '#D1D5DB' }">
                                            <CheckIcon class="-ml-0.5 h-5 w-5" aria-hidden="true" />
                                            <p class="text-sm font-semibold">{{ (model.status ? model.status.name :
                                                'Select Status') }}</p>
                                        </div>
                                        <ListboxButton
                                            class="inline-flex items-center rounded-l-none text-white rounded-r-md p-2 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                                            :style="{ backgroundColor: model.status ? model.status.color : '#D1D5DB' }">
                                            <span class="sr-only">Change status</span>
                                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                        </ListboxButton>
                                    </div>

                                    <transition leave-active-class="transition ease-in duration-100"
                                        leave-from-class="opacity-100" leave-to-class="opacity-0">
                                        <ListboxOptions
                                            class="absolute right-0 z-10 mt-2 w-72 origin-top-right divide-y divide-gray-200 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                                            style="max-height: 250px; overflow-y: auto;">
                                            <ul class="text-sm text-gray-800">
                                                <ListboxOption as="template" v-for="(status, index) in statusGroups"
                                                    :key="index" :value="status" v-slot="{ active, selected }">
                                                    <li :class="[active ? 'bg-gray-200' : '', 'cursor-default select-none p-3 text-sm ']"
                                                        @click="handleStatusChange(status)">
                                                        <div class="flex flex-col">
                                                            <div class="flex justify-between">
                                                                <span
                                                                    class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20"
                                                                    :style="{ backgroundColor: status.color }">
                                                                    {{ (status.name) }}
                                                                </span>
                                                                <span v-if="status.name === model.status?.name"
                                                                    :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ListboxOption>
                                            </ul>
                                        </ListboxOptions>
                                    </transition>
                                </div>
                            </Listbox>

                        </div>
                        <div
                            class="mt-6 flex flex-wrap w-full gap-x-4 bg-white border-t border-gray-900/5  px-6 py-6 rounded-lg ">
                            <div class="flex flex-wrap w-full gap-y-2 justify-between">
                                <div class="w-1/4 pr-2 pb-2">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Vendor <span
                                            class="text-red-600 text-[15px]">*</span></label>
                                    <div class="mt-2.5">
                                        <Listbox as="div" v-model="model.vendor_id">
                                            <div class="relative">
                                                <ListboxButton
                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <span class="block truncate">{{vendors.find(v => v.id ===
                                                        model.vendor_id)?.full_name || 'None'}}</span>
                                                    <span
                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                            aria-hidden="true" />
                                                    </span>
                                                </ListboxButton>

                                                <transition leave-active-class="transition ease-in duration-100"
                                                    leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                    <ListboxOptions
                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                        <!-- None Option -->
                                                        <ListboxOption as="template" :value="null"
                                                            v-slot="{ active, selected }">
                                                            <li
                                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                <span class="block truncate">None</span>
                                                                <span v-if="selected"
                                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                </span>
                                                            </li>
                                                        </ListboxOption>

                                                        <!-- Vendor Options -->
                                                        <ListboxOption as="template" v-for="vendor in vendors"
                                                            :key="vendor.id" :value="vendor.id"
                                                            v-slot="{ active, selected }">
                                                            <li
                                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                <div class="flex items-center gap-2">
                                                                    <span
                                                                        class="inline-flex min-h-7 min-w-7 max-h-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                                                        <span
                                                                            class="text-xs font-medium leading-none text-white">
                                                                            {{ vendor?.name_prefix }}
                                                                        </span>
                                                                    </span>
                                                                    <div class="flex-1 flex gap-2 items-center">
                                                                        <span
                                                                            :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate']">
                                                                            {{ vendor?.full_name }}
                                                                        </span>
                                                                        <span v-if="vendor?.client?.business?.name"
                                                                            :class="[active ? 'bg-red-50' : 'bg-red-50', active ? 'text-red-700' : 'text-red-700', 'inline-flex items-center whitespace-nowrap rounded-md px-2 py-1 text-xs font-medium']">
                                                                            {{ vendor?.client?.business?.name }}
                                                                        </span>
                                                                        <TruckIcon :class="['size-5']" v-tooltip:top="'Supplier'"></TruckIcon>  
                                                                    </div>
                                                                </div>
                                                                <span v-if="selected"
                                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                </span>
                                                            </li>
                                                        </ListboxOption>
                                                    </ListboxOptions>
                                                </transition>
                                            </div>
                                        </Listbox>
                                    </div>
                                    <p v-if="validation_errors.vendor_id" :key="error"
                                        class="mt-2 text-sm text-red-600">Vendor is required</p>
                                    <p v-if="v$.vendor_id.$errors" v-for="error in v$.vendor_id.$errors" :key="error"
                                        class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                </div>
                                <Listbox class="w-1/4 pr-2 pb-2" as="div" v-model="model.created_by">
                                    <ListboxLabel class="block text-sm flex font-medium leading-6 text-gray-900">
                                        Created By
                                    </ListboxLabel>
                                    <div class="relative mt-2.5">
                                        <ListboxButton
                                            class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <span class="block truncate">{{ (model.created_by?.full_name || 'None')
                                            }}

                                            </span>
                                            <span
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                            </span>
                                        </ListboxButton>

                                        <transition leave-active-class="transition ease-in duration-100"
                                            leave-from-class="opacity-100" leave-to-class="opacity-0">
                                            <ListboxOptions
                                                class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                <ListboxOption as="template" :value="null"
                                                    v-slot="{ active, selected }">
                                                    <li
                                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                        <div class="flex items-center">
                                                            <span
                                                                :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate']">{{
                                                                    ('None') }}</span>

                                                        </div>
                                                        <span v-if="selected"
                                                            :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                        </span>
                                                    </li>
                                                </ListboxOption>
                                                <ListboxOption as="template" v-for="(employee, key) in employees"
                                                    :key="key" :value="employee" v-slot="{ active, selected }">
                                                    <li
                                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9 flex']">
                                                        <div class="flex items-center gap-2">
                                                            <span
                                                                class="inline-flex min-h-7 min-w-7 max-h-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                                                <span
                                                                    class="text-xs font-medium leading-none text-white">
                                                                    {{ employee?.name_prefix }}
                                                                </span>
                                                            </span>
                                                            <div>
                                                                <span
                                                                    :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate']">{{
                                                                        (employee.full_name) }}
                                                                </span>
                                                                <p class=" text-xs text-gray-600 group-hover:text-white "
                                                                    :class="[active ? 'text-white' : '']"
                                                                    aria-hidden="true">{{ employee?.roles[0]?.name }}
                                                                </p>
                                                            </div>
                                                            <!--                                                        <div class=" inline-flex items-center rounded-md bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">{{ (employee?.roles[0]?.name) }}</div>-->
                                                        </div>
                                                        <span v-if="selected"
                                                            :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                        </span>
                                                    </li>
                                                </ListboxOption>
                                            </ListboxOptions>
                                        </transition>
                                    </div>
                                </Listbox>

                                <div class="w-1/4 pr-2 pb-2">
                                    <ValidatedInput type="text" name="reference" label="Reference No"
                                        :isRequired="false" placeholder="" v-model="model.reference_number"
                                        :validation-errors="validation_errors?.reference_number" />
                                </div>

                                <div class="w-1/4"></div>
                                <div class="w-1/4 pr-2 pb-2">
                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Order
                                        Date </label>
                                    <div class="mt-2">
                                        <VueDatePicker time-picker-inline :enable-time-picker="false"
                                            v-model="model.ordered_date" :teleport="true" class="flex-1"
                                            :format="$dateRangeFormat()" />
                                    </div>
                                </div>
                                <div class="w-1/4 pr-2 pb-2">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Expected Date</label>
                                    <div class="mt-2">
                                        <VueDatePicker time-picker-inline :enable-time-picker="false"
                                            v-model="model.due_date" :teleport="true" class="flex-1"
                                            :format="$dateRangeFormat()" />
                                    </div>
                                </div>
                                <div class="w-1/2"></div>
                                <div class="w-1/2 pr-2 pb-2 ">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Vendor Note</label>
                                    <div class="mt-2.5">
                                        <textarea v-model="model.vendor_note" name="reason" rows="3"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardComponent>
                    <br>
                    <CardComponent>
                        <div class="flex-auto pl-6 pt-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Shipping Details</h3>
                        </div>

                        <div
                            class="mt-6 flex flex-wrap w-full gap-x-4 bg-white border-t border-gray-900/5  px-6 py-6 rounded-lg ">
                            <div class="flex gap-y-2 flex-wrap w-full justify-between">
                                <div class="w-1/4 pr-2 pb-2">
                                    <ValidatedInput type="text" name="reference" label="Shipping Via"
                                        :isRequired="false" placeholder="" v-model="model.shipping_via"
                                        :validation-errors="validation_errors?.shipping_via" />

                                </div>
                                <div class="w-1/4 pr-2 pb-2">
                                    <ValidatedInput type="text" name="tracking_no" label="Tracking No"
                                        :isRequired="false" placeholder="" v-model="model.tracking_number"
                                        :validation-errors="validation_errors?.tracking_number" />
                                </div>
                                <div class="w-1/2"></div>
                                <div class="w-1/2 pr-2 pb-2 ">
                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Ship
                                        / Deliver To</label>
                                    <div class="mt-2.5">
                                        <textarea v-model="model.ship_to" name="reason" rows="3"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardComponent>
                    <br>
                </div>
                <div v-if="selectedTab === 'Payments'">
                    <CardComponent>
                        <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-lg bg-white">
                            <div
                                class="text-sm flex items-center justify-between leading-6 text-gray-900 border-b border-gray-900/5">
                                <div scope="colgroup" colspan="2" class="relative isolate font-semibold">
                                    <span class="relative -top-2">Payments</span>
                                </div>
                            </div>
                            <div class="sm:grid sm:gap-4">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th scope="col"
                                                class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">
                                                Created</th>
                                            <th scope="col"
                                                class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Amount</th>
                                            <th scope="col"
                                                class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                Action</th>
                                            <th scope="col"
                                                class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                            </th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="payment in payments" :key="payment.id" lass="text-sm">
                                            <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                <div class="">{{ $timeFormat(payment.created_at) }}</div>
                                            </td>
                                            <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                <div class="">{{ $formatAmount(payment.total) }}</div>
                                            </td>
                                            <td class="relative whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                <div class="flex gap-x-2 items-center text-sm">
                                                    <ArrowUpCircleIcon class="h-6 w-5 flex-none text-gray-400 sm:block"
                                                        aria-hidden="true" />
                                                    <div class="flex-auto">
                                                        <div class="text-sm text-gray-500">{{ (payment.payment_method
                                                            === 'balance_adjustment' ? 'Balance Adjustment' :
                                                            payment.payment_method) }}</div>
                                                    </div>
                                                </div>
                                                <div class="0" />
                                                <div />
                                            </td>
                                            <td class="py-2.5 text-right">
                                                <div class="flex justify-end">
                                                    <a href="#"
                                                        class="text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">View<span
                                                            class="hidden sm:inline"> transaction</span><span
                                                            class="sr-only">, invoice</span></a>
                                                </div>
                                                <div v-if="payment.invoice"
                                                    class="mt-1 text-xs leading-5 text-gray-500">
                                                    Invoice <span class="text-gray-900">#{{ payment.invoice?.uid
                                                        }}</span>
                                                </div>
                                            </td>
                                        </tr>


                                    </tbody>
                                    <tr v-if="payments.length === 0"
                                        class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                        <td colspan="3" class="min-h-40">
                                            <div class="flex flex-col justify-center items-center py-6">
                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400"
                                                    aria-hidden="true" />
                                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try
                                                    again.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                <div class="border-t border-gray-900/5 flex flex-col items-end justify-end">
                                    <div class="flex  items-center justify-between w-1/3 px-6">
                                        <div
                                            class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">
                                            Total</div>
                                        <div
                                            class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">
                                            Total</div>
                                        <div
                                            class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">
                                            {{ $formatAmount(model.total) }}</div>
                                    </div>
                                    <div class="flex  items-center justify-between w-1/3 px-6">
                                        <div
                                            class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">
                                            Paid</div>
                                        <div
                                            class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">
                                            Paid</div>
                                        <div class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{
                                            $formatAmount(paid) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardComponent>
                </div>
                <div v-if="selectedTab === 'GRN'">
                    <CardComponent>

                        <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-b-lg bg-white">
                            <div class="flex items-center justify-between border-b border-gray-900/5 pb-2">
                                <h3 class="text-sm font-semibold leading-6 text-gray-900">GRN</h3>
                                <!--                                <button :disabled="!model.id"-->
                                <!--                                        :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"-->
                                <!--                                        @click="openGRNDrawer"-->
                                <!--                                        class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm  font-medium text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">-->
                                <!--                                    + GRN-->
                                <!--                                </button>-->
                            </div>
                            <div class="w-full mt-2 overflow-x-auto min-h-full min-w-full  bg-white"
                                style="min-height: 250px">
                                <div class="inline-block min-w-full align-middle ">
                                    <table v-if="grns.length > 0"
                                        class="min-w-full divide-y border-b border-gray-900/5 divide-gray-900/5">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th scope="col"
                                                    class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">
                                                    ID</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Qty</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Net amount</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Posted</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Created </th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-900/5 bg-white">
                                            <tr class="border-b border-gray-900/5" v-for="(grn, key) in grns"
                                                :key="key">
                                                <td class="whitespace-nowrap py-2 px-2 text-sm text-gray-500 ">{{
                                                    grn.uid }}</td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{
                                                    grn.received_qty ?? 0 }}</td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{
                                                    $formatAmount(grn.total) }}</td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">
                                                    {{ grn.status === 'posted' ? 'Yes' : 'No' }}
                                                </td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{
                                                    $timeFormat(grn.created_at) }}</td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500 ">
                                                    <div class="w-full flex justify-end items-center">
                                                        <Menu as="div"
                                                            class="relative ml-2 inline-block flex-shrink-0 text-left">
                                                            <MenuButton
                                                                class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                                <span class="sr-only">Open options</span>
                                                                <EllipsisVerticalIcon class="h-5 w-5"
                                                                    aria-hidden="true" />
                                                            </MenuButton>
                                                            <transition
                                                                enter-active-class="transition ease-out duration-100"
                                                                enter-from-class="transform opacity-0 scale-95"
                                                                enter-to-class="transform opacity-100 scale-100"
                                                                leave-active-class="transition ease-in duration-75"
                                                                leave-from-class="transform opacity-100 scale-100"
                                                                leave-to-class="transform opacity-0 scale-95">
                                                                <MenuItems
                                                                    class="absolute right-0 mt-2 z-20 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                    <div class="py-1">
                                                                        <!--                                                                                            <MenuItem v-slot="{ active }">-->
                                                                        <!--                                                                                                <a-->
                                                                        <!--                                                                                                    :href="`/grn/${grn.id}`"-->
                                                                        <!--                                                                                                    target="_blank"-->
                                                                        <!--                                                                                                    :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']"-->
                                                                        <!--                                                                                                >-->
                                                                        <!--                                                                                                    Preview-->
                                                                        <!--                                                                                                </a>-->
                                                                        <!--                                                                                            </MenuItem>-->

                                                                        <MenuItem v-slot="{ active }">
                                                                        <a @click="grn.status === 'posted' ? null : createPosting(grn)"
                                                                            :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', ' block px-4 py-2 text-sm', grn.status === 'posted' ? ' cursor-not-allowed opacity-50' : 'cursor-pointer']">Post
                                                                            to Inventory</a>
                                                                        </MenuItem>

                                                                    </div>
                                                                </MenuItems>
                                                            </transition>
                                                        </Menu>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div v-if="grns.length === 0" class=" px-6 py-14 text-center text-sm sm:px-14">
                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardComponent>
                </div>
            </div>
        </div>
        <CardComponent>
            <div class="flex-auto pl-6 pt-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Products </h3>
            </div>
            <div class="mt-6 w-full flex-none gap-x-4 bg-white border-t border-gray-900/5 px-6 py-6 rounded-lg">
                <div class="w-1/2">
                    <InventoryComponent @selectItem="selectItem" :show_only_products="true" />
                </div>
                <div class="col-start-1 col-span-full -mt-3">
                    <div class="overflow-x-auto ">
                        <table class="min-w-full border-collapse text-sm" v-if="model.items.length > 0">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900"> Sr. No </th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Item</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Retail Price</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Available</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Order Qty</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Unit Cost</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Total</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Received</th>
                                    <th class="px-3 py-3.5 text-left font-semibold text-gray-900"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, key) in model.items" :key="key"
                                    class="border-b py-3.5 border-gray-900/10">
                                    <td class="px-4 py-3.5"> {{ key + 1 }} </td>
                                    <td class="flex-auto py-3.5 space-y-1 text-sm font-medium px-3">
                                        <div class="flex items-center">
                                            <div v-if="item.category !== 'service'" class="">
                                                <img :src="item.image?.content ?? placeholderInventoryLogo" alt="Image"
                                                    class="h-9 w-9  flex-none rounded ring-1 p-0  shadow ring-gray-50  object-contain"
                                                    :class="[item.image?.content ? 'p-0 object-cover' : '']" />
                                            </div>
                                            <div v-else>
                                                <WrenchIcon class="mr- h-6 w-6 text-gray-400 mr-2" aria-hidden="true" />
                                            </div>
                                            <div>
                                                <h3 class="text-gray-900 ml-2"> {{ item.name }} </h3>
                                                <template v-for="special_order in item.special_orders">
                                                    <span
                                                        class="rounded-md inline-block mt-1 ml-1  px-2 py-1 text-xs font-medium ring-1 ring-inset bg-gray-50 text-gray-700 ring-gray-600/20">
                                                        <span
                                                            class="text-indigo-600 font-semibold cursor-pointer hover:text-indigo-500">#{{
                                                            special_order.uid }} - Qty: {{ special_order?.qty }}</span>
                                                    </span>
                                                </template>
                                                <template v-if="item.inventory_type === 'matrix'">
                                                    <div class="flex text-sm ml-2">
                                                        <template
                                                            v-for="(attr, key) in item.inventory_item[0].attributes">
                                                            <p v-if="key === 0" class="mt-1 text-gray-500">{{
                                                                (attr.value) }}</p>
                                                            <p v-else
                                                                class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500">
                                                                {{ (attr.value) }}</p>
                                                        </template>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                        {{ $formatAmount(getCurrentBranchInventory(item.inventory_item[0])?.price ?? 0)
                                        }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                        {{ getCurrentBranchInventory(item.inventory_item[0])?.in_stock_quantity ?? 0 }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-sm text-gray-500">
                                        <input type="number" v-model.number="item.ordered_qty" min="0"
                                            @input="calculateTotal()"
                                            class="w-32 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-sm text-gray-500">
                                        <input type="number" v-model.number="item.unit_cost" min="0"
                                            @input="calculateTotal()"
                                            class="w-32 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                        {{ item.ordered_qty * item.unit_cost }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                        {{ item.received_qty }} / {{ item.ordered_qty }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                        <TrashIcon class="w-5 h-5 cursor-pointer" @click="removeItem(key)" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                            <Loader :isLoading="isLoading" />
                        </div>
                        <div class="flex justify-end mt-2 text-right"
                            :class="[!model.items.length > 0 ? 'border-t border-gray-200' : '']">
                            <div class="w-1/4 text-sm">
                                <div class="px-6 py-2 flex justify-between">
                                    <span class="font-normal text-gray-500">Subtotal</span>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(calculateSubtotal()
                                        || 0) }}</span>
                                </div>
                                <div class="px-6 py-2 flex justify-between">
                                    <span class="font-normal text-gray-500">Shipping</span>
                                    <input type="number" v-model.number="model.shipping" min="0"
                                        @input="calculateTotal()"
                                        class="w-24 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                </div>
                                <div class="px-6 py-2 flex justify-between">
                                    <span class="font-normal text-gray-500">Other</span>
                                    <input type="number" v-model.number="model.others" min="0" @input="calculateTotal()"
                                        class="w-24 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                </div>

                                <div class="px-6 py-2 flex justify-between border-t border-gray-200">
                                    <span class="text-sm font-semibold text-gray-900">Total</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(calculateTotal()
                                        || 0 )}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </CardComponent>

    </div>
    <GRNDrawer :open="GRNDrawerOpen" :purchase_order_items="model" :grns="grns" @updateItems="updateItems"
        @reOpenGRNDrawer="reOpenGRNDrawer" @close="GRNDrawerOpen = false"></GRNDrawer>
    <PostingDrawer :open="postingDrawerOpen" @close="postingDrawerOpen = false"></PostingDrawer>
    <ExpenseDrawer :referenceType="referenceType" :referenceData="[]" :type="'expense'" :purchaseOrder="purchaseOrder"
        :open="expenseDrawerOpen" @close="expenseDrawerOpen = false; referenceType = null;"></ExpenseDrawer>
</template>

<script setup>
import InventoryComponent from "../../../reuseable/InventoryComponent.vue";
import { inject, onMounted, ref, computed, reactive, watch, onUnmounted } from "vue";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import { useRoute, useRouter } from "vue-router";
import GRNDrawer from "./GRNDrawer.vue"
import PostingDrawer from "../Postings/PostingDrawer.vue"
import ExpenseDrawer from "../expenses/ExpenseDrawer.vue"
import store from "../../../../store/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
const referenceType = ref(null)
import CardComponent from "../../../../layouts/CardComponent.vue";
import { TruckIcon } from '@heroicons/vue/24/outline';
import {
    ChevronUpDownIcon,
    WrenchIcon,
    TrashIcon,
    PrinterIcon,
    FolderIcon,
    XMarkIcon as XMarkIconOutline,
    AdjustmentsHorizontalIcon,
    ClipboardDocumentListIcon,
    NoSymbolIcon
} from "@heroicons/vue/24/outline/index.js";
import {
    ArrowUpCircleIcon,
    CheckIcon,
    ChevronDownIcon, EllipsisVerticalIcon
} from "@heroicons/vue/20/solid/index.js";
import {
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    Menu,
    MenuButton,
    MenuItem, MenuItems
} from "@headlessui/vue";
import { useVuelidate } from "@vuelidate/core";
import { helpers, required } from "@vuelidate/validators";
import Loader from "../../../reuseable/Loader.vue";
import { DocumentCurrencyDollarIcon } from "@heroicons/vue/24/solid/index.js";
let employees = computed(() => store.state.employee.data)
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const user = computed(() => store.state.user.data)
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
const validation_errors = ref({});
const router = useRouter();
const route = useRoute();
const purchaseOrder = computed(() => store.state.purchaseOrder.purchase_order);
const payments = computed(() => store.state.purchaseOrder.purchase_order?.expenses || []);
const vendors = computed(() => store.state.vendor.data);
const current_branch = computed(() => store.state.app.current_branch);
const inventories = computed(() => store.state.inventory.data);
const purchase_order_id = computed(() => route.params.id);
const selectedTab = ref("Order Details");
const tabs = ref([
    { name: 'Order Details', href: '#', icon: AdjustmentsHorizontalIcon, current: true },
    { name: 'Payments', href: '#', icon: DocumentCurrencyDollarIcon, current: false },
    { name: 'GRN', href: '#', icon: ClipboardDocumentListIcon, current: false },
]);
const statusGroups = [
    {
        name: 'Draft',
        color: '#6B7280',
        value: 'draft'
    },
    {
        name: 'Ordered',
        color: '#3B82F6',
        value: 'ordered'
    },
    {
        name: 'Partially Received',
        color: '#10B981',
        value: 'received'
    },
    {
        name: 'Received',
        color: '#10B981',
        value: 'posted'
    },
    {
        name: 'Pending',
        color: '#F97316',
        value: 'pending'
    },
    {
        name: 'In RMA',
        color: '#F97316',
        value: 'pending'
    },
    {
        name: 'Cancelled',
        color: '#EF4444',
        value: 'cancelled'
    },
    {
        name: 'Closed',
        color: '#6B7280',
        value: 'closed'
    },
]
const model = reactive({
    id: null,
    uid: null,
    status: statusGroups[0],
    vendor_id: null,
    vendor_note: '',
    reference_number: null,
    ordered_date: new Date(),
    tracking_number: null,
    due_date: null,
    shipping_via: null,
    shipping: 0,
    others: 0,
    subtotal: 0,
    ship_to: null,
    total: 0,
    created_by: null,
    items: [],
});
const rules = computed(() => ({
    vendor_id: { required: helpers.withMessage('Vendor is required', required) },
})
);
const v$ = useVuelidate(rules, model);

const paid = computed(() => {
    const total = purchaseOrder.value?.expenses.reduce((acc, item) => {
        return acc + item.total;
    }, 0);

    return isNaN(total) ? 0 : total;
});

watch(purchaseOrder, (newVal, oldVal) => {
    Object.assign(model, { ...newVal, status: statusGroups.find((s) => s.name === newVal.status) });
})

const grns = computed(() => {
    if (purchaseOrder.value && purchaseOrder.value.grn_purchase_order_items.length > 0) {
        return purchaseOrder.value.grn_purchase_order_items
            .map(item => item.grn)
            .filter((value, index, self) =>
                self.findIndex((v) => v?.id === value?.id) === index
            );
    } else {
        return [];
    }
});

watch(inventories, (newVal, oldValue) => {
    if (purchaseOrder.value && purchaseOrder.value.purchase_order_item && model.items.length === 0) {
        purchaseOrder.value.purchase_order_item.forEach((item) => {
            const inventory = newVal?.find(
                (inventory) => inventory.id === item.inventory_item.inventory.id
            );
            if (inventory) {
                model.items.push({
                    ...inventory,
                    special_orders: item.special_orders,
                    purchase_order_item_id: item.id,
                    ordered_qty: item.order_qty,
                    received_qty: item.received_qty,
                    inventory_item_id: inventory.inventory_item[0].id,
                    received_quantity: 0,
                    unit_cost: item.unit_cost || inventory.inventory_item[0]?.cost || 0,
                });
            }
        });
    }
});

watch(vendors, (newVal, oldVal) => {
    model.vendor_id = purchaseOrder.value?.vendor_id
})
onUnmounted(() => {
    store.state.purchaseOrder.purchase_order = null
})
watch(user, (newVal, oldValue) => {
    model.created_by = employees.value.length > 0 ? model.created_by || employees.value.find((emp) => emp.id === newVal.id) : null
})
watch(employees, (newVal, oldVal) => {
    model.created_by = user.value ? model.created_by || newVal.find((emp) => emp.id === user.value.id) : null
})
const isLoading = ref(false)
onMounted(() => {
    if (route.params.id) {
        store.dispatch('purchaseOrder/getPurchaseOrder', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Inventory', to: { name: 'Inventory' }, current: false },
                { name: 'Purchase Orders', to: { name: 'PurchaseOrders' }, current: false },
                { name: res.data.data.uid ?? 'Create', to: '', current: true },
            ]);
        });
        store.dispatch('inventory/getInventoryFilters');
    }
    store.dispatch('vendor/getVendors', {url: '/vendors?paginate_type=none'});
    isLoading.value = true;
    store.dispatch('inventory/getInventories').finally(() => isLoading.value = false);
    setBreadcrumbsMethod()
});
function updateItems(items) {
    model.items = items;
}
function setBreadcrumbsMethod() {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Inventory' }, current: false },
            { name: 'Purchase Orders', to: { name: 'PurchaseOrders' }, current: false },
            { name: model.uid ?? 'Create', to: '', current: true },
        ]);
    }
    store.dispatch('employee/getEmployees');
}
// function selectItem(data) {
//     model.items.push({ ...data[0],
//         ordered_qty: calculateOrderedQTY(data[0].inventory_item[0]?.branch_inventory), received_qty: 0,  received_quantity: 0, unit_cost: data[0].inventory_item[0]?.cost || 0,  inventory_item_id: data[0].inventory_item[0].id});
// }
function selectItem(data) {
    data.forEach(item => {
        model.items.push({
            ...item,
            ordered_qty: calculateOrderedQTY(item.inventory_item[0]?.branch_inventory),
            received_qty: 0,
            received_quantity: 0,
            unit_cost: item.inventory_item[0]?.cost || 0,
            inventory_item_id: item.inventory_item[0]?.id
        });
    });
}


function navigate(url) {
    router.push(url);
}

function calculateSubtotal() {
    model.subtotal = model.items.reduce((acc, item) => acc + (item.ordered_qty * item.unit_cost), 0);
    return model.subtotal;
}

function calculateTotal() {
    model.total = calculateSubtotal() + model.shipping + model.others;
    return model.total || 0;
}
function reOpenGRNDrawer() {

    openGRNDrawer()
}
watch(() => model.vendor_id, (newVal) => {
    if (newVal) {
        validation_errors.value = {
            vendor_id: '',
        }
    }

})
async function savePurchaseOrder() {
    if (!model.vendor_id) {
        validation_errors.value = {
            vendor_id: 'Vendor is required',
        }
    }
    else {
        store.dispatch('purchaseOrder/createORUpdate', model).then((res) => {
            validation_errors.value = {};
            store.dispatch('notification/showSuccessNotification', {
                message: model.id
                    ? 'Purchase order updated successfully'
                    : 'Purchase order created successfully'
            }, { root: true });
            if (!model.id) {
                router.push({ name: 'EditPurchaseOrder', params: { id: res.data.data.id } })
                model.id = res.data.data.id
                model.uid = res.data.data.uid
                setBreadcrumbs([
                    { name: 'Inventory', to: { name: 'Inventory' }, current: false },
                    { name: 'Purchase Orders', to: { name: 'PurchaseOrders' }, current: false },
                    { name: res.data.data.uid ?? 'Create', to: '', current: true },
                ]);

                if (res.data.data.purchase_order_item.length) {
                    model.items = [];
                    res.data.data.purchase_order_item.forEach((item) => {
                        const inventory = inventories.value?.find(
                            (inv) => inv.id === item.inventory_item.inventory.id
                        );
                        if (inventory) {
                            model.items.push({
                                ...inventory,
                                purchase_order_item_id: item.id,
                                ordered_qty: item.order_qty,
                                received_qty: item.received_qty,
                                inventory_item_id: inventory.inventory_item[0].id,
                                received_quantity: 0,
                                unit_cost: item.unit_cost || inventory.inventory_item[0]?.cost || 0,
                            });
                        }
                    });
                }
                store.state.purchaseOrder.purchase_order = res.data.data
            }
        }).catch((error) => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    }
}
function getCurrentBranchInventory(item) {
    if (item && current_branch.value) {
        return item.branch_inventory;
    }
    return null;
}
function removeItem(key) {
    model.items = model.items.filter((_, k) => k !== key);
}
function calculateOrderedQTY(branchInventory) {
    const index = 0
    if (index !== -1)
        return branchInventory.level - branchInventory.in_stock_quantity < 0 ? 0 : branchInventory.level - branchInventory.in_stock_quantity
    else return 0
}
function handleStatusChange(status) {
    model.status = status;
}


const postingDrawerOpen = ref(false);
const expenseDrawerOpen = ref(false);
const GRNDrawerOpen = ref(false);
function openPostingDrawer() {
    postingDrawerOpen.value = true
}
function openExpenseDrawer() {
    savePurchaseOrder()
    referenceType.value = 'purchase_order'
    expenseDrawerOpen.value = true
}
function openGRNDrawer() {
    savePurchaseOrder()
    GRNDrawerOpen.value = true
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();
const permissions = computed(() => store.state.permissions.data)
watch(permissions, (newVal) => {
    checkAndApplyPermissions()
})
onMounted(() => {
    checkAndApplyPermissions()
})

function checkAndApplyPermissions() {
    const hasCreatePermission = checkPermission('create-purchase-orders');
    const hasEditPermission = checkPermission('edit-purchase-orders');
    const hasID = route.params.id;
    if (hasCreatePermission && hasEditPermission) {
        saveButtonRef.value = true;
    }
    else if (hasCreatePermission && !hasID) {
        saveButtonRef.value = true;
    }
    else if (hasEditPermission && hasID) {
        saveButtonRef.value = true;
    }
    else {
        saveButtonRef.value = false;
    }

}
function createPosting(item) {
    const data = {
        id: null,
        grn_id: item.id,
        reference_no: item.uid,
        date: new Date(),
        vendor_id: model.vendor_id,
        note: null,
        subtotal: item.subtotal,
        total: item.total,
        shipping: item.shipping,
        other: item.other,
        inventory_items: [],

    }
    const grn_items = model.grn_purchase_order_items.filter((i) => {
        if (i.grn.id === item.id) {
            return i
        }
    })
    data.inventory_items = model.items.map((item) => {
        return {
            ...item,
            received_quantity: grn_items.find((grn_item) => grn_item.purchase_order_item_id === item.purchase_order_item_id)?.received_quantity || 0,
        }
    });
    store.dispatch('posting/createORUpdate', data).then(async (res) => {
        store.dispatch('notification/showSuccessNotification', {
            message: 'Posting created successfully'
        }, { root: true });
        store.dispatch('purchaseOrder/getPurchaseOrder', route.params.id)
    }).catch((error) => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

</script>
