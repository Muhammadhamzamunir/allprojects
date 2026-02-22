<template>
    <main>
        <div class="flex gap-x-2 mb-4">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        <span v-if="workorder?.uid">
                            {{ workorder?.uid.includes('EST') ? ( route_name === 'Estimate' ? 'Estimate' : 'Work Order') : 'Work Order' }} - {{ workorder?.uid }}
                        </span>
                        <span v-else>
                             {{ ( route_name === 'Estimate' ? 'Estimate' : 'Work Order') }} - {{ ( route_name === 'Estimate' ? 'ESTXX' : 'WOXX') }}
                        </span>
            </h2>
            <div class="flex items-center text-sm text-gray-500">
                <Listbox as="div" v-model="priority" class="flex-shrink-0">
                    <div class="relative">
                        <ListboxButton class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <ChevronDoubleUpIcon :class="[(priority !== null && priority.toLowerCase() === 'high') ? 'text-red-600' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />
                            <span :class="[priority === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{ priority }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <ListboxOptions
                                class="absolute z-10 mt-1 max-h-60 min-w-32 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template" v-for="(priority, key) in priorities"
                                               :key="key" :value="priority" v-slot="{ active, selected }">
                                    <li
                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                    <span
                                                        :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                            (priority) }}</span>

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
            <div class="flex items-center text-sm text-gray-500" >
                <Listbox as="div" v-model="employee" class="flex-shrink-0" >
                    <ListboxLabel class="sr-only">Assign</ListboxLabel>
                    <div class="relative">
                        <ListboxButton class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <UserCircleIcon v-if="!employee" :class="[employee === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />
                            <span v-else-if="employee && !employee?.image" class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                        <span class="text-xxs font-medium leading-none text-white">{{ employee?.name_prefix ?? 'WC'}}</span>
                                     </span>
                            <img v-else :src="employee?.image?.content" :class="[employee === null ? 'text-gray-300' : 'text-gray-300', 'h-5 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />
                            <span :class="[employee === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{ employee ?  employee.full_name : 'Assign' }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <ListboxOptions
                                class="absolute z-10 mt-1 max-h-60 min-w-60  overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template" :value="null"
                                               v-slot="{ active, selected }">
                                    <li
                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                        <div class="flex items-center">
                                                        <span
                                                            :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                                ('none') }}</span>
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
                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9 flex' ]">
                                        <div class="">
                                            <div class="flex items-center gap-2">
                                                <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                <span v-if="!employee?.image?.content " class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                        <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                               </span>
                                                <div>
                                                                                   <div class="flex items-center gap-1">
                                                                                         <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                  {{(employee.full_name) }}
                                                                              </span>
                                                                                       <span
                                                                                           class="ml-auto w-8 min-w-max rounded-full bg-white px-1.5 py-0 text-center text-xs/5 font-medium whitespace-nowrap text-gray-600 ring-1 ring-gray-200 ring-inset"
                                                                                       >
                                                                                      {{ employee?.workorders_count }}
                                                                                    </span>

                                                                                   </div>
                                                    <p class=" text-xs text-gray-600 group-hover:text-white " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.roles[0]?.name)}}</p>

                                                </div>
                                            </div>
                                            <!--                                                           <div class=" inline-flex items-center rounded-md bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">{{ (employee?.roles[0]?.name) }}</div>-->
                                        </div>
                                        <span v-if="selected"
                                              :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-3']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                        </span>
                                    </li>
                                </ListboxOption>
                            </ListboxOptions>
                        </transition>
                    </div>
                </Listbox>
            </div>
            <div class=" flex items-center text-sm text-gray-500">
                <Listbox as="div" v-model="dueDate" class="flex-shrink-0">
                    <div class="relative">
                        <ListboxButton ref="due_date_button_ref" class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <ClockIconSolid :class="[dueDate === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />
                            <span :class="[dueDate === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{ dueDate ?  $dueDateAndTme(dueDate) : 'Due Date' }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <ListboxOptions class="absolute right-0 z-10 mt-1  overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template"   v-slot="{ active }" class="cursor-pointer">
                                    <li :class="[active ? 'bg-white' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">
                                        <VueDatePicker time-picker-inline  :is-24="false"  @update:model-value="due_date_button_ref.$el.click()" v-model="dueDate"  inline  placeholder="Due Date" >
                                            <template #action-extra="{ modelValue }">
                                                <button v-if="dueDate" type="button" class="dp__action_button mt-2 text-red-600" @click="dueDate = null">
                                                    Clear
                                                </button>
                                            </template>
                                        </VueDatePicker>
                                    </li>
                                </ListboxOption>
                            </ListboxOptions>
                        </transition>
                    </div>
                </Listbox>
            </div>
            <div class=" flex items-center text-sm text-gray-500" ref="body">
                <Listbox as="div" v-model="temporary_schedule_date" class="flex-shrink-0"   >
                    <div class="relative">
                        <ListboxButton ref="schedule_date_button_ref" class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <CalendarDaysIcon :class="[workorder?.schedule_date === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />
                            <span :class="[workorder?.schedule_date === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']"> {{ workorder?.schedule_date
                                ? $timeFormat(workorder?.schedule_date) +
                                ' | ' +
                                workorder.duration?.hours +
                                'h ' +
                                workorder.duration?.minutes +
                                'm'
                                : 'Schedule Date & Duration' }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <ListboxOptions  class="absolute right-0 z-10 mt-1  overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template"   v-slot="{ active }" class="cursor-pointer">
                                    <li :class="[active ? 'bg-white' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">
                                        <VueDatePicker  @internal-model-change="handleInternal"   :disable-time-range-validation="true" :auto-apply="false" @update:model-value="schedule_date_button_ref.$el.click()"  range  v-model="temporary_schedule_date" time-picker-inline  inline  placeholder="Schedule Date" >
                                            <template #action-extra="{ modelValue }">
                                                <button v-if="workorder?.schedule_date" type="button" class="dp__action_button mt-2 text-red-600" @click="temporary_schedule_date = null">
                                                    Clear
                                                </button>
                                            </template>
                                        </VueDatePicker>
                                    </li>
                                </ListboxOption>
                            </ListboxOptions>
                        </transition>
                    </div>
                </Listbox>
            </div>
            <div v-if="workorder.id && getWorkorderWarrantyStatus(workorder.quote.items).message !== 'No Warranty'"
                 class=" relative flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                <ShieldCheckIcon  class="h-5 w-5 mr-1.5" :class="getWorkorderWarrantyStatus(workorder.quote.items).color" />
                {{ getWorkorderWarrantyStatus(workorder.quote.items).message }}
            </div>
            <div v-if="workorder?.delivery && workorder?.delivery?.type === 'shipping'"
                 class=" flex items-center text-sm text-gray-500">
                <TruckIcon class="mr-1.5 h-5 w-5 flex-shrink-0 text-grey-400" aria-hidden="true" />
                {{ (workorder?.delivery?.type) }}
            </div>

        </div>

        <div class="flex items-start justify-between gap-x-8">
            <div class="min-w-0 flex-1">
                <div class="flex justify-between">

                    <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
                        <Listbox  as="div" v-model="orderType">
                        <ListboxLabel class=" text-sm flex font-medium leading-6 text-gray-900">
                            <WrenchScrewdriverIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                            Order Type
                        </ListboxLabel>
                        <div class="relative mt-2">
                            <ListboxButton
                                class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                <span class="block truncate">{{ (orderTypes?.find((item)=>item.id === orderType)?.name || 'None')  }}</span>
                                <span
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                    </span>
                            </ListboxButton>

                            <transition leave-active-class="transition ease-in duration-100"
                                        leave-from-class="opacity-100" leave-to-class="opacity-0">
                                <ListboxOptions
                                    class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                    <ListboxOption as="template" v-for="(type, key) in orderTypes"
                                                    :key="key" :value="type.id" v-slot="{ active, selected }">
                                        <li
                                            :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                <span
                                    :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                        (type.name) }}</span>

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
                        <TimerComponent  :workorder="workorder"/>
                        <Listbox as="div" v-model="status">
                            <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                            <div class="relative">
                                <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                    <div class="inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-2 text-white shadow-sm bg-gray-500" :style="{ backgroundColor: workorder?.status?.status_group?.color }">
                                        <CheckIcon class="-ml-0.5 h-5 w-5" aria-hidden="true" />
                                        <p class="text-sm font-semibold">{{ (workorder?.status?.name) }}</p>
                                    </div>
                                    <ListboxButton
                                        class="inline-flex items-center rounded-l-none rounded-r-md p-2 bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: workorder?.status?.status_group?.color }">
                                        <span class="sr-only">Change published status</span>
                                        <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                    </ListboxButton>
                                </div>
                                <transition leave-active-class="transition ease-in duration-100"
                                            leave-from-class="opacity-100" leave-to-class="opacity-0">
                                    <ListboxOptions
                                        class="absolute right-0 z-10 mt-2 w-72 origin-top-right divide-y divide-gray-200 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" style="max-height: 250px; overflow-y: auto;">
                                        <template v-if="route_name === 'Estimate'">
                                            <li v-for="(group, key) in estimateStatusGroups" :key="key">
                                                <h2 class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                    {{ (group.name) }}
                                                </h2>
                                                <ul class="text-sm text-gray-800">
                                                    <ListboxOption as="template" v-for="(s, key) in group.statuses.filter(status => status.name !== 'scheduled')" :key="key" :value="s" v-slot="{ active, selected }">
                                                        <li :class="[active ? 'bg-gray-200' : '', 'cursor-default select-none p-3 text-sm']"  @click="handleStatusChange(s, workorder)">
                                                            <div class="flex flex-col">
                                                                <div class="flex justify-between">

                                                                    <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20"  :style="{ backgroundColor: group.color }" >{{ (s.name) }}</span>
                                                                    <span v-if="s.name === workorder?.status?.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ListboxOption>
                                                </ul>
                                            </li>
                                        </template>
                                        <template v-else>
                                            <li v-for="(group, key) in workorderStatusGroups" :key="key" >
                                                <h2 class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                    {{ (group.name) }}
                                                </h2>
                                                <ul class="text-sm text-gray-800">
                                                    <ListboxOption as="template" v-for="(s, key) in group.statuses.filter((status) => status.name !== 'scheduled')" :key="key" :value="s" v-slot="{ active, selected }" @click="handleStatusClicked(s)">
                                                        <li :class="[active ? 'bg-gray-200' : '', 'cursor-default select-none p-3 text-sm']"  @click="handleStatusChange(s, workorder)">
                                                            <div class="flex flex-col">
                                                                <div class="flex justify-between">

                                                                    <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20"  :style="{ backgroundColor: group.color }" >{{ (s.name) }}</span>
                                                                    <span v-if="s.name === workorder?.status?.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ListboxOption>
                                                </ul>
                                            </li>
                                        </template>

                                    </ListboxOptions>
                                </transition>
                            </div>
                        </Listbox>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <button v-if="business_setting && !business_setting?.repair_only_mode" :disabled="!workorder.id"
                        :class="[ quote.total < 0 ? 'bg-red-600 focus:ring-red-500  hover:bg-red-700' : 'bg-indigo-600 focus:ring-indigo-500  hover:bg-indigo-700',  !workorder.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                        @click="billing"
                        class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <BanknotesIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white"
                                   aria-hidden="true" />
                    {{TYPE==='refund' &&  quote.total >= 0 ? 'Exchange' : TYPE==='refund' &&  quote.total < 0 ? 'Refund Amount' : 'Payment'}}
                </button>
                <Menu as="div" class="relative ml-3">
                    <MenuButton @click="getPrintingItems" :disabled="!workorder.id" :class="[!workorder.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                                class="inline-flex gap-x-1.5 items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                        <PrinterIcon class="h-5 w-5" aria-hidden="true" />
                        <ChevronDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                    </MenuButton>

                    <transition enter-active-class="transition ease-out duration-200"
                                enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                        <MenuItems
                            class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            <MenuItem v-slot="{ active }" as="div" :disabled="true">
                                 <MenuItem v-if="!printItemsLoader" v-for="type in documentTypes" v-slot="{ active }">
                                    <a @click="printDocument(type.id)"
                                       :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">{{(type.name)}}</a>
                                </MenuItem>
                                <MenuItem v-if="printItemsLoader" class="py-6 w-full flex justify-center items-center flex-col min-h-32">
                                   <Loader :isLoading="printItemsLoader"/>
                                </MenuItem>
                            </MenuItem>

                        </MenuItems>
                    </transition>
                </Menu>
                <Menu as="div" class="relative ml-3">
                    <MenuButton :disabled="!workorder.id" :class="[!workorder.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"  @click="openChatDrawer"
                                class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                        <ChatBubbleOvalLeftEllipsisIcon class="h-5 w-5 " aria-hidden="true" />
                    </MenuButton>
                </Menu>
<!--                <PrintWorkOrderSummary :print="printWorkOrderSummary" @close="printWorkOrderSummary=false"/>-->
                <Menu as="div" class="relative ml-3">
                    <MenuButton :disabled="!workorder.id" :class="[!workorder.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                                class="inline-flex gap-x-1.5 items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                       Actions
                        <ChevronDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                    </MenuButton>

                    <transition enter-active-class="transition ease-out duration-200"
                                enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                        <MenuItems
                            class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
<!--                            <MenuItem v-slot="{ active }">-->
<!--                                <a @click="openConfirmationModal('closed')"-->
<!--                                   :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Close</a>-->
<!--                            </MenuItem>-->
<!--                            <MenuItem v-slot="{ active }">-->
<!--                                <a @click=" openConfirmationModal('cancelled')" v-has-permission="'cancel-work-orders'"-->
<!--                                   :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Cancel</a>-->
<!--                            </MenuItem>-->
<!--                            <MenuItem v-slot="{ active }">-->
<!--                                <a @click="openConfirmationModal('archived')"-->
<!--                                   :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">{{ workorder?.status?.name === 'archived' ? 'Unarchived' : 'Archive'}}</a>-->
<!--                            </MenuItem>-->
                            <MenuItem v-slot="{ active }">
                                <a @click="handleChangeType()" :disabled="workorder.status?.name !== 'closed' || payments.length === 0"
                                   :class="[active ? 'bg-gray-100 ' : '', 'block px-4 py-2 text-sm text-gray-700', (workorder.status?.name !== 'closed' || payments.length === 0) ? 'cursor-not-allowed opacity-50' : 'cursor-pointer opacity-100']"> {{(TYPE === 'purchase' ? 'Refund' : 'Cancel Refund')}}</a>
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a @click="refurbishDrawerOpen()"
                                   :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Refurbish</a>
                            </MenuItem>
                        </MenuItems>
                    </transition>
                </Menu>
                <ConfirmationModal  :open="confirmationModalOpen" :modalFor="confirmationModalFor" @confirm="confirmModalResult" @close="closeConfirmationModal"/>
                <div class=" flex ml-2 lg:ml-3 lg:mt-0">
                <span class="hidden sm:block">
                    <router-link :to="{ name: 'WorkOrders' }" type="button"
                                 class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                        <XMarkIconOutline class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                        Close
                    </router-link>
                </span>
                    <span class="sm:ml-3">
                    <button :disabled="TYPE === 'refund'" @click="triggerValidationsAndCreateWorkOrder()" type="button"
                          :class="[TYPE === 'refund' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']"  class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        <FolderIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                        Save
                    </button>
                </span>
                </div>
            </div>
        </div>
        <div class="max-w-8xl py-4">
            <div
                class="mx-auto grid max-w-2xl grid-cols-1 grid-rows-1 items-start gap-x-8 gap-y-8 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                <!-- Invoice summary -->
                <div class="lg:col-start-3 lg:row-end-1">
                    <h2 class="sr-only">Summary</h2>
                    <div class="rounded-lg bg-gray-50 shadow-sm ring-1 ring-gray-900/5">
                        <div class="bg-gray-50 sm:rounded-lg sm:px-6 sm:py-4 md:flex md:items-center md:justify-between border-b border-gray-900/5">
                            <dl class="flex-auto space-y-4 divide-y divide-gray-200 text-sm text-gray-600 md:grid md:grid-cols-1 md:gap-x-6 md:space-y-0 md:divide-y-0 lg:flex-none lg:gap-x-2">
                                <h3 class="text-base font-semibold leading-6 text-gray-900">Summary</h3>
                            </dl>
                        </div>
                        <dl class="py-2">
                            <div class="px-6 py-2 flex justify-between">
                                <span class="text-sm font-semibold text-gray-900">Total</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(quote.total_amount || 0) }}</span>
                            </div>
                            <div class="px-6 py-2 flex justify-between">
                                <span class="text-sm font-normal text-gray-500">Paid</span>
                                <span class="text-sm font-normal text-gray-500">{{ $formatAmount(payment.paid) }}</span>
                            </div>
                            <div class="px-6 py-2 flex justify-between">
                                <span class="text-sm font-normal text-gray-500">Balance</span>
                                <span class="text-sm" :class="[
                                         payment.balance?.toFixed(2)  == 0 ? 'font-normal text-gray-500' : 'font-semibold text-red-500'
                                      ]">
                                    {{ payment.balance?.toFixed(2) < 0 ? '-' : '' }}{{ $formatAmount(Math.abs(payment.balance  || 0)) }}
                                </span>
                            </div>
                            <div v-if="payment.totalBalance > 0" class="px-6 py-2 flex justify-between">
                                <span class="text-sm font-normal text-gray-500">On Account</span>
                                <span class="text-sm font-normal text-gray-500">{{ $formatAmount(payment.totalBalance) }}</span>
                            </div>
                            <div class=" px-6">
                                <div v-if="payment.deposit > 0.0" class=" py-2 flex justify-between border-t border-gray-200 pt-4">
                                    <span class="text-sm font-normal text-gray-500">Deposit</span>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(payment.deposit) }}</span>
                                </div>

                                <div v-if="payment.deposit > 0.0" class=" py-2 flex justify-between">
                                    <span class="text-sm font-normal text-gray-500">Refund</span>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(payment.refund) }}</span>
                                </div>
                            </div>

                        </dl>

                    </div>
                </div>
                <!-- Tabs -->
                <div class="-mx-4  sm:mx-0 sm:rounded-lg sm:pb-14 lg:col-span-2 lg:row-span-2 lg:row-end-2 xl:pb-20">
                     <div>
                        <CustomerComponent :statusGroups="leadsStatusGroups" :defaultStatus="defaultLeadStatus"></CustomerComponent>
                     </div>
                    <div>
                        <!-- Mobile Tabs -->
                        <div class="grid grid-cols-1 sm:hidden">
                            <select
                                v-model="selectedTab"
                                aria-label="Select a tab"
                                class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                                <option v-for="tab in tabs" :key="tab.name" :value="tab.name">{{ tab.name }}</option>
                            </select>
                            <ChevronDownIcon class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end fill-gray-500" aria-hidden="true" />
                        </div>

  <div class="lg:border-t rounded-t-lg lg:border-b mt-6 lg:border-gray-200 dark:lg:border-white/15">
    <nav class="mx-auto max-w-full " aria-label="Progress">
      <ol role="list" class="overflow-hidden  lg:flex rounded-t-lg lg:border-r lg:border-l lg:border-gray-200 dark:lg:border-white/15">
        <li v-for="(step, stepIdx) in steps" :key="step.id" class="relative overflow-hidden lg:flex-1">
          <div :class="[stepIdx === 0 ? 'rounded-t-lg border-b-0' : '', stepIdx === steps.length - 1 ? 'rounded-b-md border-t-0' : '', 'overflow-hidden border border-gray-200 lg:border-0 dark:border-white/15']">
            <a v-if="step.status === 'complete'" :href="step.href" class="group">
              <span class="absolute top-0 left-0 h-full w-1 bg-transparent group-hover:bg-gray-200 lg:top-auto lg:bottom-0 lg:h-1 lg:w-full dark:group-hover:bg-white/20" aria-hidden="true" />
              <span :class="[stepIdx !== 0 ? 'lg:pl-9' : '', 'flex items-start px-6 py-4 text-sm font-medium']">
                <span class="shrink-0">
                  <span class="flex size-10 items-center justify-center rounded-full bg-indigo-600 dark:bg-indigo-500">
                    <CheckIcon class="size-6 text-white" aria-hidden="true" />
                  </span>
                </span>
                <span class="mt-0.5 ml-4 flex min-w-0 flex-col">
                  <span class="text-sm font-medium text-gray-900 dark:text-white">{{ step.name }}</span>
                  <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ step.description }}</span>
                </span>
              </span>
            </a>
            <a v-else-if="step.status === 'current'" :href="step.href" aria-current="step">
              <span class="absolute top-0 left-0 h-full w-1 bg-indigo-600 lg:top-auto lg:bottom-0 lg:h-1 lg:w-full dark:bg-indigo-500" aria-hidden="true" />
              <span :class="[stepIdx !== 0 ? 'lg:pl-9' : '', 'flex items-start px-6 py-4 text-sm font-medium']">
                <span class="shrink-0">
                  <span class="flex size-10 items-center justify-center rounded-full border-2 border-indigo-600 dark:border-indigo-500">
                    <span class="text-indigo-600 dark:text-indigo-400">{{ step.id }}</span>
                  </span>
                </span>
                <span class="mt-0.5 ml-4 flex min-w-0 flex-col">
                  <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ step.name }}</span>
                  <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ step.description }}</span>
                </span>
              </span>
            </a>
            <a v-else :href="step.href" class="group">
              <span class="absolute top-0 left-0 h-full w-1 bg-transparent group-hover:bg-gray-200 lg:top-auto lg:bottom-0 lg:h-1 lg:w-full dark:group-hover:bg-white/20" aria-hidden="true" />
              <span :class="[stepIdx !== 0 ? 'lg:pl-9' : '', 'flex items-start px-6 py-4 text-sm font-medium']">
                <span class="shrink-0">
                  <span class="flex size-10 items-center justify-center rounded-full border-2 border-gray-300 dark:border-white/15">
                    <span class="text-gray-500 dark:text-gray-400">{{ step.id }}</span>
                  </span>
                </span>
                <span class="mt-0.5 ml-4 flex min-w-0 flex-col">
                  <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ step.name }}</span>
                  <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ step.description }}</span>
                </span>
              </span>
            </a>
            <template v-if="stepIdx !== 0">
              <!-- Separator -->
              <div class="absolute inset-0 top-0 left-0 hidden w-3 lg:block" aria-hidden="true">
                <svg class="size-full text-gray-300 dark:text-white/15" viewBox="0 0 12 82" fill="none" preserveAspectRatio="none">
                  <path d="M0.5 0V31L10.5 41L0.5 51V82" stroke="currentcolor" vector-effect="non-scaling-stroke" />
                </svg>
              </div>
            </template>
          </div>
        </li>
      </ol>
    </nav>
  </div>



                        <!-- Desktop Tabs -->
                        <!-- <div class="hidden sm:block mt-6">
                            <div class="border-b border-gray-200">
                                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                    <a
                                        v-for="tab in tabs"
                                        :key="tab.name"
                                        href="#"
                                        @click.prevent="selectedTab = tab.name"
                                        :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                        'group inline-flex items-center border-b-2 px-1 py-4 text-sm font-medium']"
                                        :aria-current="selectedTab === tab.name ? 'page' : undefined">
                                        <component
                                            :is="tab.icon"
                                            :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                                            aria-hidden="true"
                                        />
                                        <span>{{ tab.name }}</span>
                                    </a>
                                </nav>
                            </div>
                        </div>
                        <br> -->
                        <!-- Tab Panels -->
                        <div>
                            <div v-show="selectedTab === 'Order Details'">

                                <!-- <CardComponent> -->
                                    <div class="flex flex-wrap w-full gap-x-4 bg-white px-6 py-6 rounded-b-lg border border-gray-200 border-t-none">
                 <div class="">
                                        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                            <a
                                                v-for="tab in tabs"
                                                :key="tab.name"
                                                href="#"
                                                @click.prevent="selectedTab = tab.name"
                                                :class="[selectedTab === tab.name ? 'bg-indigo-500 text-white' : 'border-transparent bg-gray-100 text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                                'group inline-flex items-center border-b-2 px-3 py-2 text-sm font-medium rounded-full']"
                                                :aria-current="selectedTab === tab.name ? 'page' : undefined">
                                                <component
                                                    :is="tab.icon"
                                                    :class="[selectedTab === tab.name ? 'text-white' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                                                    aria-hidden="true"
                                                />
                                                <span>{{ tab.name }}</span>
                                            </a>
                                        </nav>
                                    </div>
                                        <div class="flex w-full flex-none gap-x-4 bg-white ">
                                            <dl class="w-full grid grid-cols-1 text-sm leading-6 sm:grid-cols-1 divide-y divide-gray-100">
                                                <ItemComponent></ItemComponent>
                                            </dl>
                                        </div>
                                        <div class="w-full" >
                                            <FormKit type="form" ref="workOrderDetailForm" @submit="createWorkorder" :submit-attrs="{ inputClass: '$reset hidden',wrapperClass: '$reset hidden', outerClass: '$reset hidden' }" :messages-class="'$reset hidden'" >
                                                <div class="grid grid-cols-12 gap-4 w-full justify-between" :class="[formFields?.order_details?.length > 0 ? 'border-t border-gray-100 py-6' : '']">
                                                    <DynamicFormFieldsComponent  :isDrawer="false" :formFields="formFields?.order_details || []" :groupValues="work_order_dynamic_attributes" @update:groupValues="work_order_dynamic_attributes = $event"></DynamicFormFieldsComponent>
                                                </div>
                                            </FormKit>
                                        </div>
                                    </div>
                                <!-- </CardComponent> -->
                            </div>
                            <div v-if="selectedTab === 'Work Details'">
                                <!-- <CardComponent> -->
                                    <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-b-lg bg-white">
                                        <div class="flex gap-x-3 pb-2">
                                            <Listbox class="w-1/2" as="div" v-model="checklist">
                                                <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Checklist Type</ListboxLabel>
                                                <div class="relative mt-2">
                                                    <ListboxButton
                                                        class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm sm:leading-6">
                                            <span class="flex items-center">
                                              <span class="ml-3 block truncate">{{
                                                      (checklist?.type ?? 'none')
                                                  }}</span>
                                            </span>
                                                        <span
                                                            class="pointer-events-none absolute inset-y-0 right-0 ml-3 flex items-center pr-2">
                                              <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true"/>
                                            </span>
                                                    </ListboxButton>

                                                    <transition leave-active-class="transition ease-in duration-100"
                                                                leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                        <ListboxOptions
                                                            class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                            <ListboxOption as="template" :value="null"
                                                                           v-slot="{ active, selected }">
                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                    <div class="flex items-center">
                                                            <span
                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'ml-3 block truncate']">{{
                                                                    ('none')
                                                                }}</span>
                                                                    </div>
                                                                    <span v-if="selected"
                                                                          :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                        <CheckIcon class="h-5 w-5" aria-hidden="true"/>
                                                      </span>
                                                                </li>
                                                            </ListboxOption>
                                                            <ListboxOption as="template" v-for="(type, key) in checklist_types"
                                                                           :key="key" :value="type" v-slot="{ active, selected }">
                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                    <div class="flex items-center">
                                                            <span
                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'ml-3 block truncate']">{{
                                                                    (type.type)
                                                                }}</span>
                                                                    </div>

                                                                    <span v-if="selected"
                                                                          :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true"/>
                                                          </span>
                                                                </li>
                                                            </ListboxOption>
                                                        </ListboxOptions>
                                                    </transition>
                                                </div>
                                            </Listbox>
                                            <div>
                                                <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Task(s)</label>
                                                <div class="mt-2 flex rounded-md shadow-sm">
                                                    <div class="relative flex flex-grow items-stretch focus-within:z-10">
                                                        <input type="text" name="new-item" v-model="newTask"
                                                               class="block w-full rounded-none rounded-l-md border-0 py-1.5 pl-4 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                               placeholder="i.e New Task"/>
                                                    </div>
                                                    <button type="button" @click="addNewTask"
                                                            class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                                        <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true"/>
                                                        Add
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <template v-if="tasks?.length > 0">
                                            <div class="w-full px-3">
                                                <div :class="['ring-1 ring-inset ring-gray-200', isExpanded ? 'rounded-t rounded-br' : ' rounded' ]">
                                                    <div class="flex justify-between items-center text-sm leading-6" @click="isExpanded = !isExpanded">
                                                        <strong class="font-semibold ps-2">
                                                            Tasks
                                                            <span class="ml-4 text-gray-700">
                                                    <span class="text-green-400">{{ checkedCount }}</span> / {{ tasks.length }}
                                                </span>
                                                        </strong>
                                                        <span class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md  px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                                  <BarsArrowDownIcon v-if="!isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                  <BarsArrowUpIcon v-if="isExpanded" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                            </span>
                                                    </div>
                                                </div>

                                                <Collapse :when="isExpanded" class="rounded-bottom ring-1 ring-inset ring-gray-200 mr-[41px]">
                                                    <div class="px-4 py-2 ">
                                                        <div v-for="(task, index) in tasks" :key="task?.id" class="relative mb-2 flex items-center gap-x-1 px-2 py-2 hover:bg-gray-100 border-gray-400 rounded border-l-4">
                                                            <div class="flex h-6 items-center">
                                                                <input
                                                                    id="offers"
                                                                    aria-describedby="offers-description"
                                                                    :name="task?.name"
                                                                    type="checkbox"
                                                                    :checked="task?.checked"
                                                                    @change="updateTask(index)"
                                                                    class="h-5 w-5 cursor-pointer rounded border-gray-300 text-gray-600 focus:ring-gray-600"
                                                                />
                                                            </div>
                                                            <div class="ml-3 text-sm leading-6">
                                                                <span :id="task?.id" class="font-medium text-gray-900">{{ (task?.name) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </Collapse>

                                            </div>
                                        </template>

                                        <template v-if="checklist?.groups">
                                            <div v-for="list in checklist.groups">
                                                <Checklist class="w-full pt-2 px-3" :checklists="list.groups"><template #title>{{ (list.name) }}</template></Checklist>
                                            </div>
                                        </template>
                                    </div>
                                    <div class=" w-full flex-none gap-x-4 bg-white rounded-b-lg border-t border-gray-900/5 px-6 py-6">
                                        <div class="w-full ">
                                            <label for="note" class="block text-sm font-medium leading-6 text-gray-900">Note(s)</label>
                                            <textarea
                                                id="note"
                                                rows="4"
                                                v-model="note"
                                                ref="noteTextarea"
                                                class="mt-2  rounded-md bg-white w-full px-3 py-1.5 text-base text-gray-900 border border-gray-300 placeholder:text-gray-400 focus:ring-1 focus:ring-indigo-600 sm:text-sm"
                                                placeholder="Write your note..." style="overflow:hidden; resize:none"
                                                @input="autoResize"
                                            />
                                        </div>
                                    </div>
                                <!-- </CardComponent> -->
                            </div>
                            <div v-if="selectedTab === 'Payments & Invoices'">
                                <CardComponent>
                                    <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-b-lg bg-white">
                                        <div class="text-sm flex items-center justify-between leading-6 text-gray-900 border-b border-gray-900/5">
                                            <div scope="colgroup" colspan="2" class="relative isolate font-semibold">
                                                <span class="relative -top-2">Payments</span>
                                            </div>
                                            <div scope="colgroup" class="relative isolate font-semibold flex justify-end pb-2">
                                            </div>
                                        </div>
                                        <div class="sm:grid">
                                            <table class="w-full text-left">
                                                <thead>
                                                <tr class="bg-gray-100">
                                                    <th scope="col" class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">Created</th>
                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</th>
                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Action</th>
                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900"></th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="payment in payments" :key="payment.id" lass="text-sm">
                                                        <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                            <div class="">{{ $timeFormat(payment.created_at) }}</div>
                                                        </td>
                                                        <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                            <div class="">{{ $formatAmount(payment.payment_amount) }}</div>
                                                        </td>
                                                        <td class="relative whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                                            <div class="flex gap-x-2 items-center text-sm">
                                                                <ArrowUpCircleIcon class="h-6 w-5 flex-none text-gray-400 sm:block" :class="payment.billing_type === 'refund' ? '' : 'rotate-180'" aria-hidden="true" />
                                                                <div class="flex-auto">
                                                                    <div class="text-sm text-gray-500">{{ (payment.billing_type === 'on_account' ? 'On Account'  : payment.billing_type) }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="0" />
                                                            <div   />
                                                        </td>
                                                    </tr>


                                                </tbody>
                                                <tr v-if="payments.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                    <td colspan="3" class="min-h-40">
                                                        <div class="flex flex-col justify-center items-center py-6">
                                                            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                            <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                            <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                            <div  class="border-t border-gray-900/5 flex flex-col items-end justify-end"></div>
<!--                                            <div  class="border-t border-gray-900/5 flex flex-col items-end justify-end">-->
<!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
<!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>-->
<!--                                                <th scope="row" colspan="2" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>-->
<!--                                                <td colspan="1" class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $formatAmount(parseFloat(store.state.workorder?.data?.quote?.total_amount || 0)|| 0) }}</td>-->
<!--                                            </div>-->
<!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
<!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Paid</th>-->
<!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Paid</th>-->
<!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.paid) }}</td>-->
<!--                                            </div>-->
<!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
<!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Balance</th>-->
<!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Balance</th>-->
<!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm sm:pr-0"-->
<!--                                                    :class="[-->
<!--                                                            payment.balance > 0 ? 'font-semibold text-green-500' :-->
<!--                                                            payment.balance == 0 ? 'font-normal text-gray-500' :-->
<!--                                                            'font-semibold text-red-500'-->
<!--                                                        ]">-->
<!--                                                    {{ payment.balance < 0 ? '' : '' }}{{ $formatAmount(payment.balance  || 0) }}-->
<!--                                                </td>-->
<!--                                            </div>-->
<!--                                            <div class="flex  items-center justify-between w-1/3 px-6" v-if="payment.totalBalance > 0 ">.-->
<!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">On Account</th>-->
<!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">On Account</th>-->
<!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.totalBalance) }}</td>-->
<!--                                            </div>-->

<!--                                            </div>-->
                                        </div>
                                    </div>
                                    <div class="w-full flex-none gap-x-4 px-6 pb-6 rounded-b-lg bg-white">
                                        <div class="space-y-2 sm:items-center sm:gap-4 sm:space-y-0">
                                            <div class="flex items-center justify-between border-b-1 border-gray-100 pb-2">
                                                <h3 class="text-sm font-semibold leading-6 text-gray-900">Invoices</h3>
                                                <button @click="newInvoice()" :disabled="!store.state.workorder.data.id"
                                                        :class="[!store.state.workorder.data.id ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:ring focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-indigo-600">
                                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                                                    Invoice
                                                </button>
                                            </div>
                                            <div>
                                                <div class="flow-root">
                                                    <div class="">
                                                        <div class="inline-block min-w-full align-middle">
                                                            <table  class="min-w-full divide-y divide-gray-100">
                                                                <thead>
                                                                <tr class="bg-gray-100">
                                                                    <th scope="col" class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">ID</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net amount</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                                                    <th scope="col"></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody v-if="invoices.length > 0" class="divide-y divide-gray-200 bg-white">
                                                                <tr class="border-b border-gray-900/5" v-for="(invoice, key) in invoices" :key="key">
                                                                    <td class="whitespace-nowrap py-2 px-2 text-sm text-gray-500">{{ invoice.uid }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">
                                                                        <div class="inline-flex">
                                                                            <dt class="sr-only">Status</dt>
                                                                            <Listbox as="div" :key="invoice.id" :model-value="invoice.status" @update:model-value="val => invoice.status = val">
                                                                                <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                                                                <div class="relative">
                                                                                    <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                                                        <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: invoice?.status?.status_group?.color }">
                                                                                            <p class="text-xs font-semibold">{{  (invoice?.status?.name) }} </p>
                                                                                        </div>
                                                                                        <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: invoice.status.status_group.color }">
                                                                                            <span class="sr-only">Change published status</span>
                                                                                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                                                        </ListboxButton>
                                                                                    </div>
                                                                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                                        <ListboxOptions
                                                                                            :class="[ key >= 2 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                                                        'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                                                ]"
                                                                                            style="max-height: 250px; overflow-y: auto;">
                                                                                            <li v-for="(group, key1) in invoiceStatusGroups" :key="key1">
                                                                                                <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                                    {{ (group.name) }}
                                                                                                </h2>
                                                                                                <ul class="text-sm text-gray-800">
                                                                                                    <ListboxOption as="template" v-for="(status, key2) in group.statuses" :key="key2" :value="status" v-slot="{ active, selected }">
                                                                                                        <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                                                            @click="handleInvoiceStatusChange(status, invoice)">
                                                                                                            <div class="flex flex-col">
                                                                                                                <div class="flex justify-between">
                                                                                                                    <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                                                                                                    <span v-if="invoice.status.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                                    </span>
                                                                                                                </div>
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
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $formatAmount(invoice.invoice_amount) }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $timeFormat(invoice.created_at) }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500 flex items-center justify-end" >
                                                                        <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">
                                                                            <MenuButton class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                                                <span class="sr-only">Open options</span>
                                                                                <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </MenuButton>
                                                                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                                                <MenuItems class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                                    <div class="py-1">
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a :href="`https://app.fixitize.com/${businees_details.application_key}/invoice/${invoice.id}`" target="_blank" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                                                Preview
                                                                                            </a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="copyPreviewURL(`https://app.fixitize.com/${businees_details.application_key}/invoice/${invoice.id}`)"
                                                                                               :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                                                Copy Preview URL
                                                                                            </a>
                                                                                        </MenuItem>
                                                                                         <MenuItem v-slot="{ active }">
                                                                                            <a @click="collectPayment(invoice)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                                                Collect Payment
                                                                                            </a>
                                                                                        </MenuItem>
                                                                                        <!-- <MenuItem v-slot="{ active }">
                                                                                            <a @click="sendAsEmailOrSMS(invoiceStatusGroups[1].statuses[0], invoice, 'invoice', 'email')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Email</a>
                                                                                        </MenuItem> -->
                                                                                    </div>
                                                                                </MenuItems>

                                                                            </transition>
                                                                        </Menu>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                            <div v-if="invoices.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </CardComponent>
                            </div>
                            <div v-if="selectedTab === 'Quotes / Estimates'">
                                <CardComponent>
                                    <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-b-lg bg-white">
                                        <div class="space-y-2 sm:items-center sm:gap-4 sm:space-y-0">
                                            <div class="flex items-center justify-between border-b-1 border-gray-100 pb-2">
                                                <h3 class="text-sm font-semibold leading-6 text-gray-900">Quotes</h3>
                                                <button @click="newQuote()" :disabled="!store.state.workorder.data.id"
                                                        :class="[!store.state.workorder.data.id ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                                                    Quote
                                                </button>
                                            </div>
                                            <div>
                                                <div class="flow-root">
                                                    <div class="">
                                                        <div class="inline-block min-w-full align-middle">
                                                            <table  class="min-w-full divide-y divide-gray-100">
                                                                <thead>
                                                                <tr class="bg-gray-100">
                                                                    <th scope="col" class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">ID</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net amount</th>
                                                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                                                    <th scope="col"></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody v-if="estimates.length > 0" class="divide-y divide-gray-200 bg-white">
                                                                <tr class="border-b border-gray-900/5" v-for="(quote, key) in estimates" :key="key">
                                                                    <td class="whitespace-nowrap py-2 px-2 text-sm text-gray-500">{{ quote.uid }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">
                                                                        <div class="inline-flex">
                                                                            <dt class="sr-only">Status</dt>
                                                                            <Listbox as="div" :key="quote.id"  >
                                                                                <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                                                                <div class="relative">
                                                                                    <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                                                        <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: quote.status.status_group.color }">
                                                                                            <p class="text-xs font-semibold">{{  (quote.status.name) }} </p>
                                                                                        </div>
                                                                                        <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: quote.status.status_group.color }">
                                                                                            <span class="sr-only">Change published status</span>
                                                                                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                                                        </ListboxButton>
                                                                                    </div>
                                                                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                                        <ListboxOptions
                                                                                            :class="[ key >= 2 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                                                        'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                                                ]"
                                                                                            style="max-height: 250px; overflow-y: auto;">
                                                                                            <li v-for="(group, key1) in estimateStatusGroups" :key="key1">
                                                                                                <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                                    {{ (group.name) }}
                                                                                                </h2>
                                                                                                <ul class="text-sm text-gray-800">
                                                                                                    <ListboxOption as="template" v-for="(status, key2) in group.statuses" :key="key2" :value="status" v-slot="{ active, selected }">
                                                                                                        <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                                                            @click="status.name==='estimate - approved' ? openSignatureModal(status, quote) : handleQuoteStatusChange(status, quote)">
                                                                                                            <div class="flex flex-col">
                                                                                                                <div class="flex justify-between">
                                                                                                                    <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                                                                                                    <span v-if="quote.status.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                                        </span>
                                                                                                                </div>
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
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $formatAmount(quote.amount) }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $timeFormat(quote.created_at) }}</td>
                                                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500 flex items-center justify-end" >
                                                                        <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">
                                                                            <MenuButton class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                                                <span class="sr-only">Open options</span>
                                                                                <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </MenuButton>
                                                                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                                                <MenuItems class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                                    <div class="py-1">
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a :href="`https://app.fixitize.com/${businees_details.application_key}/quote/${quote.id}`" target="_blank" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                                                Preview
                                                                                            </a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="copyPreviewURL(`https://app.fixitize.com/${businees_details.application_key}/quote/${quote.id}`)"
                                                                                               :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                                                Copy Preview URL
                                                                                            </a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="sendAsEmailOrSMS(estimateStatusGroups[1].statuses[0], quote, 'quote', 'email')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Email</a>
                                                                                        </MenuItem>
                                                                                        <!--                                                                                        <MenuItem v-slot="{ active }">-->
                                                                                        <!--                                                                                            <a @click="handleQuoteStatusChange(estimateStatusGroups[1].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Text/SMS</a>-->
                                                                                        <!--                                                                                        </MenuItem>-->
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="openSignatureModal(estimateStatusGroups[2].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Mark as Approved</a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="handleQuoteStatusChange(estimateStatusGroups[3].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Mark as Rejected</a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }" v-if="quote.status.name === estimateStatusGroups[2].statuses[0].name">
                                                                                            <a @click="handleQuoteStatusChange(estimateStatusGroups[3].statuses[1], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Convert to Work Order</a>
                                                                                        </MenuItem>
                                                                                        <MenuItem v-slot="{ active }">
                                                                                            <a @click="handleQuoteDelete(quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Delete</a>
                                                                                        </MenuItem>
                                                                                    </div>
                                                                                </MenuItems>
                                                                            </transition>
                                                                        </Menu>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                            <div v-if="estimates.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </CardComponent>
                            </div>
                        </div>
                    </div>
                    <br>
                    <CardComponent>
                        <div class="flex-auto pl-6 pt-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Products & Services</h3>
                        </div>
                        <div class="flex items-center gap-2 px-6 pt-4">
                            <ExclamationTriangleIcon v-if="quote.need_attention" v-tooltip="'One or more inventory items in this work order requires attention.'"  class="h-6 w-6 text-red-600 mt-1 "  />
                            <div  class="group -m-2 flex items-center p-2">
                                <ShoppingBagIcon class="h-6 w-6 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                <span class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-800">{{ quote?.items?.length}}</span>
                                <span class="sr-only">items in cart, view bag</span>
                            </div>
                        </div>
                        <div class="mt-6 w-full flex-none gap-x-4 bg-white border-t border-gray-900/5 px-6 py-6 rounded-lg">
                            <inventory-component :add_miscellaneous="true" @selectItem="selectItem"></inventory-component>
                            <sale-item-component :saleItems="saleItems" :type="TYPE" :from="'workorder'"  @handleInputChange="handleInputChange"
                                @removeItem="removeItem"></sale-item-component>
                            <div class="float-right w-1/3">
                                <div class="px-6 py-2 flex justify-between">
                                    <span class=" text-sm font-normal text-gray-500">Subtotal</span>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.subtotal) }}</span>
                                </div>
                                <div class="px-6 py-2 flex justify-between">
                                    <div class="flex">
                                        <span class="text-sm font-normal text-gray-500">Discount</span>
                                    </div>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.discount) }}</span>
                                </div>
                                <div class="px-6 py-2 flex justify-between">
                                    <div class="flex">
                                        <span class="text-sm font-normal text-gray-500">Tax <span class="ml-1" v-if="tax_setting === 'inclusive'">(Included)</span></span>
                                    </div>
                                    <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.tax) }}</span>
                                </div>
                                <div class="px-6 py-2 flex justify-between border-t border-gray-200">
                                    <span class="text-sm font-semibold text-gray-900">Total</span>
                                    <span class="text-sm font-semibold text-gray-900"> <span class="text-xs text-gray-400 font-normal mr-2"> Estimated Profit ({{$formatAmount(estimatedProfit || 0)}}) </span> {{ $formatAmount(quote.total_amount || 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </CardComponent>
                    <br>
                </div>

                <div class="lg:col-start-3">
                    <TimelineComponent :timelineLoaderRunning="timelineLoaderRunning" :selectedTimelineSort="selectedTimelineSort" @updateSelectedTimeLineSort="updateSelectedTimeLineSort" :timelineFilters="timelineFilters" :timelineSortOptions="timelineSortOptions"></TimelineComponent>
                </div>
            </div>
        </div>
    </main>
    <IncomeDrawer :open="incomeDrawerOpen" :referenceType="'invoice'" :referenceData="selectedInvoice" @close="closeIncomeDrawer" @incomeCreated="incomeCreated"></IncomeDrawer>
    <RefurbishDrawer :open="openRefurbishDrawer" @close="refurbishDrawerClose" :data="refurbishItems"/>
    <ChatDrawer :open="chatDrawerOpen"  @close="closeChatDrawer"  />
    <DepositRefundDrawer :open="openDepositRefundDrawer" @close="closeDepositRefundDrawer"  :payment="payment" @save="depositRefundHandleSave"/>
    <payment-component :sale="quote"  :payment_method="paymentMethod" :payments="payments" :show="showPaymentModal" @close="closePaymentModal" :balances="balances"
        @processPayment="processPayment"></payment-component>
    <after-payment-component :from="'work_order'" :show="showAfterPaymentModal" @close="closeAfterPaymentModal"  @continueSale="continueSale"></after-payment-component>
    <PaymentsDrawerComponent :open="showPaymentDrawer" @close="closePaymentDrawer" :payments="payments"
        :workorder="workorder" @showBilling="showBilling" @createWorkorder="triggerValidationsAndCreateWorkOrder" @openDepositRefundDrawerFromPaymentDrawer="openDepositRefundDrawerFromPaymentDrawer"></PaymentsDrawerComponent>
    <SignatureModal :open="signatureModalOpen" @close="closeSignatureModal" @signatureCreated="signatureCreated"/>
    <QuotesAndEstimatesDrawer :open="showQuotesAndEstimatesDrawer" @close="closeQuotesAndEstimatesDrawer"
                              :quotes="workorder.quote" :payments="payments" :workorder="workorder" :estimateStatusGroups="estimateStatusGroups"
                              @showBilling="showBilling" @createWorkorder="triggerValidationsAndCreateWorkOrder" @convertWorkorder="convertWorkorder"></QuotesAndEstimatesDrawer>
</template>

<script setup>
import {computed, inject, onMounted, onUnmounted, reactive, ref, watch, nextTick} from 'vue'
import { Collapse } from 'vue-collapsed'
import {
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
} from '@headlessui/vue'
import {
    CalendarDaysIcon,
    EllipsisVerticalIcon,
    ChevronDoubleUpIcon,
    UserCircleIcon,
} from '@heroicons/vue/20/solid'
import {
    PrinterIcon,
    ChatBubbleOvalLeftEllipsisIcon,
    XMarkIcon as XMarkIconOutline,
    WrenchScrewdriverIcon,
    ShoppingBagIcon,
    ChevronUpDownIcon,
    FolderIcon,
    BanknotesIcon,
    TruckIcon,
    AdjustmentsHorizontalIcon
} from '@heroicons/vue/24/outline'
import {
    BarsArrowDownIcon,
    BarsArrowUpIcon,
    CheckIcon,
    ChevronDownIcon, ClockIcon as ClockIconSolid, ExclamationTriangleIcon, ArrowUpCircleIcon
} from "@heroicons/vue/20/solid/index.js";
import VueDatePicker from '@vuepic/vue-datepicker';
import CustomerComponent from "./../work-order/CustomerComponent.vue"
import ItemComponent from "./../work-order/ItemComponent.vue"
import SaleItemComponent from "../sale/SaleItemComponent.vue";
import InventoryComponent from "../reuseable/InventoryComponent.vue";
import CardComponent from "../../layouts/CardComponent.vue"
import Checklist from "../reuseable/Checklist.vue"
import TimelineComponent from './TimelineComponent.vue'
import store from "../../store/index.js";
import Loader from "../reuseable/Loader.vue";
import { useRoute, useRouter } from "vue-router";
import AfterPaymentComponent from "../payment/AfterPaymentComponent.vue";
import PaymentComponent from "../payment/PaymentComponent.vue";
import PaymentsDrawerComponent from "./PaymentsDrawerComponent.vue";
import TimerComponent from "./TimerComponent.vue";
import DepositRefundDrawer from './DepositRefundDrawer.vue'
import QuotesAndEstimatesDrawer from './QuotesAndEstimatesDrawer.vue'
import RefurbishDrawer from "../inventory/components/Refurbish/RefurbishDrawer.vue";
import IncomeDrawer from "../finance/incomes/IncomeDrawer.vue";
import {
    ClipboardDocumentListIcon, NoSymbolIcon,
    PlusIcon, ShieldCheckIcon
} from "@heroicons/vue/24/outline/index.js";
import ConfirmationModal from "../reuseable/ConfirmationModal.vue";
import JsBarcode from "jsbarcode"; // Import JsBarcode
import {differenceInDays, differenceInHours, differenceInMinutes} from "date-fns";
import { FormKit} from "@formkit/vue";
import DynamicFormFieldsComponent from "../reuseable/form/DynamicFormFieldsComponent.vue";
import {DocumentCurrencyDollarIcon} from "@heroicons/vue/24/solid/index.js";
import SignatureModal from "../quotes-and-estimates/SignatureModal.vue";
import ChatDrawer from "./ChatDrawer.vue";
import QRCode from 'qrcode';
const printWorkOrderSummary = ref(false)
const confirmationModalOpen = ref(false)
const confirmationModalFor = ref('')
let workorderStatusGroups = ref([]);
let defaultWorkorderStatus = ref(null);
let leadsStatusGroups = ref([]);
let defaultLeadStatus = ref(null);
let estimateStatusGroups = ref([]);
let defaultEstimateStatus = ref(null);
let invoiceStatusGroups = ref([]);
let defaultInvoiceStatus = ref(null);
const TYPE = computed({
    get() {
        return store.state.sale.TYPE;
    },
    set(value) {
        store.state.sale.TYPE = value;
    }
});

const workorder = computed(() => store.state.workorder.data);
const tasks = computed(() => store.state.workorder.data.tasks);
const tax_setting = computed(() => store.state.app.business_setting?.tax_in_price);
const business_setting = computed(() => store.state.app.business_setting ?? null);
const timelineLoaderRunning = ref(false);Information
const user = computed(() => store.state.user.data);
const saleItems = computed(() => store.state.workorder.data.quote.items);
const tabs = ref([
    { name: 'Order Details', href: '#', icon: AdjustmentsHorizontalIcon, current: false },
    { name: 'Work Details', href: '#', icon: WrenchScrewdriverIcon, current: false },
    { name: 'Payments & Invoices', href: '#', icon: DocumentCurrencyDollarIcon, current: false },
    { name: 'Quotes / Estimates', href: '#', icon: ClipboardDocumentListIcon, current: true },
]);
const paymentMethod = computed(()=>{
    if(TYPE.value === 'purchase'){
        return 'charge'
    }else if(TYPE.value === 'refund' && quote.value.total < 0){
        return 'refund'
    }else if(TYPE.value === 'refund' && quote.value.total >= 0){
        return 'exchange'
    }
})
// Track selected tab
const selectedTab = ref("Order Details");

const chatDrawerOpen = ref(false);
function openChatDrawer(){
    chatDrawerOpen.value = true;
}
function closeChatDrawer(){
    chatDrawerOpen.value = false;
}
const selectedStatus = ref(null);
const openConfirmationModal = (status) => {
       const result = checkWorkOrderSaveOrHaveSameStatus(status)
       if(result) {
           confirmationModalFor.value = status
           confirmationModalOpen.value = true
           selectedStatus.value = status
       }
}
function checkWorkOrderSaveOrHaveSameStatus(status){
    if(!workorder.value.id || workorder.value.status?.name === status){
        store.dispatch('notification/showErrorNotification', { message: `Work Order  is not saved or already ${status} ` }, { root: true });
        return false
    }
    else{
        return true
    }
}
const closeConfirmationModal = () => {
    confirmationModalOpen.value = false
}
const barcodeRef = ref(null); // Reference for the barcode SVG element
const barcodeValue = ref("1234567890"); // Default value for the barcode
const statuses = {
    Deposit: 'text-green-700 bg-green-50 ring-green-600/20',
    Charge: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Refund: 'text-red-700 bg-red-50 ring-red-600/10',
    Pre_payment: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    on_account: 'text-gray-600 bg-gray-50 ring-gray-500/10',
}
// Function to generate the barcode
const generateBarcode = () => {
    const barcodeElement = document.querySelector("#barcode"); // Select the element by ID

    JsBarcode(barcodeElement, barcodeValue.value, {
        format: "CODE128",
        width: 2,
        height: 30,
        displayValue: false,
    });
};

const printMenu = ['Estimates','Invoice','Payment Receipt','Shipping Document','Ticket','Work Order']
const selectedPrintMenu = ref([])
const route = useRoute();
const router = useRouter();
const workOrderId = route.params.id;
const route_name = ref(['EstimateDetails', 'Estimate'].includes(route.name) ? 'Estimate' : 'Workorder');
const schedule_date_button_ref = ref(null);
const due_date_button_ref = ref(null);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

watch(() => route.params.id, (newId, oldId) => {
    if (newId) {
        store.dispatch('workorder/getWorkOrder', newId).then((res) => {
            route_name.value = res.data.data.type
            let breadcrumps = [
                { name: 'Work Orders', to: { name: 'WorkOrders' }, current: false },
                { name: res.data.data.uid || 'WOXX', to: '', current: true },
            ];
            if(route_name.value === 'Estimate'){

                breadcrumps = [
                    { name: (res.data.data.uid.includes('EST') ? 'Estimates' : 'Work Orders'), to: { name: 'WorkOrders' }, current: false },
                    { name: res.data.data.uid || 'ESTXX', to: '', current: true },
                ];
            }
            if(res.data.data.schedule_date && res.data.data.duration){
                const scheduleDate = new Date(res.data.data.schedule_date);
                const duration = res.data.data.duration;

                let endDate = new Date(scheduleDate);
                endDate.setHours(endDate.getHours() + duration.hours);
                endDate.setMinutes(endDate.getMinutes() + duration.minutes);

                temporary_schedule_date.value = [scheduleDate, endDate];
            }

            setBreadcrumbs(breadcrumps);
            timelineLoaderRunning.value = true
            fetchTimeLineData()
        }).catch((error ) => {
            console.log(error)
        })
    } else {
        // store.dispatch('workorder/resetWorkOrder');
        setBreadcrumbs([
            { name: 'Work Orders', to: { name: 'WorkOrders' }, current: false },
            { name:  'WOXX', to: '', current: true },
        ]);
        store.state.workorder.data.status = defaultWorkorderStatus.value;
    }
}, { immediate: true });

function continueSale(){
    store.dispatch('workorder/updateDataAfterPayment', store.state.print.data)
    store.state.workorder.showAfterPaymentModal = false
}

onMounted( async() => {
    if (setBreadcrumbs) {
        let breadcrumps = [
            { name: 'Work Orders', to: { name: 'WorkOrders' }, current: false },
            { name:  'WOXX', to: '', current: true },
        ];

        if(route_name.value === 'Estimate'){
            breadcrumps = [
                { name: 'Estimates', to: { name: 'WorkOrders' }, current: false },
                { name:  'ESTXX', to: '', current: true },
            ];
        }

        setBreadcrumbs(breadcrumps);
    }
    // generateBarcode();
    await Promise.all([getOrderTypes(), getStatusGroups(), getChecklists(), getEmployees()]);
    if(!route.params.id){
        store.state.workorder.data.type = route_name.value;
        // TODO: what to do with it
        // store.state.workorder.data.order_type_id = route_name.value === 'Estimate' ? {id:null, name:'Estimate'} : orderTypes.value[0]?.id;
    }
});

const formFields = ref([]);
const formFieldsFromBackend = computed(() => store.state.formCustomization.formFields)
watch(formFieldsFromBackend, (newVal)=>{
    formFields.value = newVal?.dynamic_attributes
})
const work_order_dynamic_attributes = computed({
    get() {
        return store.state.workorder.data.dynamic_attributes.order_details;
    },
    set(value) {
        store.state.workorder.data.dynamic_attributes.order_details = value;
    }
});
const temporary_schedule_date = ref([]);
function handleInternal(date) {
    if (!Array.isArray(date) || date.length === 0) return;
    if (date && Array.isArray(date) && date[0] && !date[1] ) {
        const start = new Date(date[0]);
        const end = new Date(start.getTime() + 30 * 60000);
        date[0] = start;
        date[1] = end
    }
}
watch(temporary_schedule_date, (newVal) => {
    if (newVal) {
        const start = new Date(newVal[0]);
        const end = new Date(newVal[1]);

        const diffMs = end - start;
        const diffMins = Math.floor(diffMs / 60000);
        const hours = Math.floor(diffMins / 60);
        const minutes = diffMins % 60;

        store.state.workorder.data.schedule_date = newVal[0];
        store.state.workorder.data.duration.hours = hours;
        store.state.workorder.data.duration.minutes = minutes;
    }else{
        store.state.workorder.data.schedule_date = null;
        store.state.workorder.data.duration.hours = '';
        store.state.workorder.data.duration.minutes = '';
    }
});
const timelineFilters = reactive(
    [
        {
            id: 'filters',
            name: 'Filters',
            options: [
                {
                    value: 'log',
                    label: 'Logs',
                    checked: false
                },
                {
                    value: 'comment',
                    label: 'Comments',
                    checked: false
                },
                {
                    value: 'sms',
                    label: 'SMS',
                    checked: false
                },
                {
                    value: 'task',
                    label: 'Tasks',
                    checked: false
                },
                {
                    value: 'attachment',
                    label: 'Attachments',
                    checked: false
                }
            ]
        },
    ]
);
const timelineSortOptions = [
    { name: 'New', value: 'new' },
    { name: 'Old', value: 'old' },
];
const selectedTimelineSort = ref(timelineSortOptions[0]?.value || 'new')
watch(() => timelineFilters[0].options.map(option => option.checked),
    () => {
        nextCursor.value = null
        store.state.timeline.data =[]
        fetchTimeLineData()
    },
    { deep: true }
)
const steps = [
  { id: '01', name: 'Car Honda Civic Oriel 2026', description: '3214569874556.', href: '#', status: 'upcoming' },
  { id: '02', name: 'Car Honda Civic Oriel 2026', description: '3659485625641552.', href: '#', status: 'current' },
  { id: '03', name: 'Car Honda Civic Oriel 2026', description: '123456789', href: '#', status: 'upcoming' },
]
watch(selectedTimelineSort, () => {
    nextCursor.value = null
    store.state.timeline.data =[]
    fetchTimeLineData()
});
function updateSelectedTimeLineSort(value){
    selectedTimelineSort.value = value
}
const nextCursor = computed({
    get() {
        return store.state.timeline.meta.next_cursor;
    },
    set(value) {
        store.state.timeline.meta.next_cursor = value;
    }
});
function fetchTimeLineData(){
    // timelineLoaderRunning.value = true
    const selectedFilters = timelineFilters[0].options
        .filter(option => option.checked)
        .map(option => option.value)

    const filterString = encodeURIComponent(JSON.stringify(selectedFilters));
    const sortString = encodeURIComponent(selectedTimelineSort.value);
    const url = `/timeline?workorder_id=${store.state.workorder.data.id}&sort=${sortString}&filters=${filterString}` +
        (nextCursor.value ? `&cursor=${nextCursor.value}` : '');

    store.dispatch('timeline/get', {url: url }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error in Timeline' }, { root: true });
    }).finally(()=>{
        timelineLoaderRunning.value = false
    });
}
const convertWorkorder = (quote) => {
    if(store.state.workorder.data.type !== 'Workorder'){
        store.state.workorder.data.type = 'Workorder';
        store.state.workorder.data.status = workorderStatusGroups.value[0].statuses[0];
    }

    if (!store.state.workorder.data.quote) {
        store.state.workorder.data.quote = {};
    }

    const existingItems = store.state.workorder.data.quote.items || [];
    const newItems = quote.quote_data.items || [];


    const newItemsMap = new Map(newItems.map(item => [item.id, item]));

    const updatedItems = existingItems.map(item => {
        if (!newItemsMap.has(item.id)) {
            return { ...item, deleted: true, delete_attribute: {
            "note": null,
            "type": "re-stock",
            "reason": null,
            "quantity": item.quantity,
            "serials": item.serial_numbers
        } };
        }
        return { ...newItemsMap.get(item.id) };
    });

    const existingIds = new Set(existingItems.map(item => item.id));
    newItems.forEach(item => {
        if (!existingIds.has(item.id)) {
            updatedItems.push(item);
        }
    });

    store.state.workorder.data.quote = { ...quote.quote_data, items: updatedItems };

    setTimeout(() => {
        triggerValidationsAndCreateWorkOrder();
    }, 300);
};

function getEmployees(){
    store.dispatch('employee/getEmployees', { url: `/employees?with_workorders_count=true` });
}
function getStatusGroups (){
    store.dispatch('statusGroup/get', { url: `/status-groups?is_visible=true` }).then( res => {
        let data = res.data.data

        workorderStatusGroups.value = data.filter(item => item.groupable_type === 'work_order');
        defaultWorkorderStatus.value = workorder.value?.id ? workorder.value?.status :  workorderStatusGroups.value[0].statuses[0];

        leadsStatusGroups.value = data.filter(item => item.groupable_type === 'leads');
        defaultLeadStatus.value =  leadsStatusGroups.value[0].statuses[0];

        estimateStatusGroups.value = data.filter(item => item.groupable_type === 'estimate');
        defaultEstimateStatus.value =  estimateStatusGroups.value[0].statuses[0];

        invoiceStatusGroups.value = data.filter(item => item.groupable_type === 'invoice');
        defaultInvoiceStatus.value =  invoiceStatusGroups.value[0].statuses[0];

        if(!route.params.id){
            store.state.workorder.data.status = route_name.value === 'Estimate' ? defaultEstimateStatus.value : defaultWorkorderStatus.value;
        }
    }).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

const deliveryTypes = [
    { id: 'standard', name: 'Standard', description: 'Reliable and   cost-effective delivery option with a standard delivery time. ' ,price: 0},
    { id: 'express', name: 'Express', description: 'Faster than standard delivery, offering a balance between speed and cost.' ,price: 120},
]

function getChecklists(){
    store.dispatch('checklists/get').catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Checklists' }, { root: true });
    });
}

const status = computed({
    get() {
        return defaultWorkorderStatus.value || { name: 'Loading...', status_group: { color: '#cccccc' } };
    },
    set() { }
});

const checklist_types = computed(() => {
   return  store.state.checklists.data
})

let employees = computed(() => store.state.employee.data)
const selectedEmployee = ref(null)


watch(employees, (newVal) => {
    selectedEmployee.value = newVal;
}, { immediate: true});

const payment = computed(() => {
    const payments = store.state.workorder.data?.payments || [];
    const balances = store.state.workorder.data?.balances || [];
    const quote =  store.state.workorder?.data?.quote || [];
    const totalBalance = balances.reduce((acc, balance) => acc + balance.amount, 0);
    const totalQuote = parseFloat( store.state.workorder?.data?.quote?.total_amount ?  store.state.workorder?.data.quote?.total_amount : store.state.workorder?.data?.quote?.total || 0);
    if (payments.length === 0 && balances.length === 0) {
        return {
            deposit: 0.0,
            paid: 0.0,
            refund: 0.0,
            balance: totalQuote,
        };
    }

    const { deposit, total_payment , refund} = payments.reduce((acc, payment) => {
        if (payment.billing_type === 'deposit') {
            acc.deposit += payment.payment_amount;
        }
        else if(payment.billing_type === 'refund'){
            acc.total_payment += payment.payment_amount;
            acc.refund += payment.payment_amount;
        }
        else {
            acc.total_payment += payment.payment_amount;
        }
        return acc;
    }, { deposit: 0.0, total_payment: 0.0 , refund: 0.0 });
    let balance
    if(TYPE.value === 'refund'){
        balance  = 0;
    }else{
         balance = (totalQuote - total_payment - deposit) ;
    }


    return {
        deposit,
        paid: total_payment + deposit,
        balance,
        refund,
        totalBalance
    };
});
const quote = computed(() => store.state.workorder.data.quote);
const notes = computed(() => store.state.workorder.data.notes ?? [])
const payments = computed(() => store.state.workorder.data.payments ?? [])
const balances = computed(() => store.state.workorder.data.balances ?? [])
const orderTypes = computed(() => store.state.workorder.order_types)
const priorities = computed(() => store.state.workorder.priority)
const deliveryOptions = computed(() => store.state.workorder.deliveryOptions)
const courierTypes = computed(() => store.state.workorder.courierTypes)
const register = computed(() => store.state.app.register)
const estimates = computed(() => store.state.workorder.data.estimates ?? [])
const invoices = computed(() => store.state.workorder.data.invoices ?? [])
const cost_of_goods = computed(() => {
  const dont_consider_cost =  saleItems.value?.some(item => item.refurbish && !item.is_deleted) && saleItems.value?.some(item => !item.refurbish && !item.is_deleted);
    function sumItemCost(item) {
        if(item.is_deleted ) return 0
        let total = (item.cost || 0) * (item.quantity || 1);
        if (Array.isArray(item.children)) {
            for (const child of item.children) {
                total += sumItemCost(child);
            }
        }
        return total;
    }
    if(dont_consider_cost){
     saleItems.value.filter(item => !item.is_deleted && !item.refurbish).reduce((acc, item) => acc + sumItemCost(item), 0)
    }
    return saleItems.value?.reduce((acc, item) => acc + sumItemCost(item), 0) || 0;
});

const estimatedProfit = computed(() => {
    return quote.value.subtotal - cost_of_goods.value
})
watch(estimatedProfit, (newVal) => {
    const roundedVal = parseFloat(newVal).toFixed(2);
    store.dispatch('workorder/setEstimatedProfit', parseFloat(roundedVal));
});
const orderType = computed({
    get() {
        return store.state.workorder.data.order_type_id ? store.state.workorder.data.order_type_id : !store.state.workorder.data.id ? orderTypes.value[0]?.id : null ?? null;
    },
    set(value) {
        store.state.workorder.data.order_type_id = value;
    }
});
watch(()=> store.state.workorder.data.order_type_id, (newVal)=>{
    if(newVal){
        getCustomFields();
    }
})
const checklist = computed({
    get() {
        return store.state.workorder.data.checklist;
    },
    set(value) {
        store.state.workorder.data.checklist = value;
    }
});

const employee = computed({
    get() {
        return store.state.workorder.data.employee;
    },
    set(value) {
        store.state.workorder.data.employee = value;
    }
});

const dueDate = computed({
    get() {
        return store.state.workorder.data.due_date;
    },
    set(value) {
        store.state.workorder.data.due_date = value;
    }
});

const priority = computed({
    get() {
        return store.state.workorder.data.priority ?? priorities.value[0];
    },
    set(value) {
        store.state.workorder.data.priority = value;
    }
});

const delivery = computed({
    get() {
        return store.state.workorder.data.delivery?.type ?? deliveryOptions.value[0];
    },
    set(value) {
        store.state.workorder.data.delivery.type = value;
    }
});

const courierType = computed({
    get() {
        return store.state.workorder.data.delivery.courier_type ?? courierTypes.value[0];
    },
    set(value) {
        store.state.workorder.data.delivery.courier_type = value;
    }
});

const isSameAsSecondaryAddress = computed({
    get() {
        return store.state.workorder.data.delivery.is_same_as_secondary_address
    },
    set(value) {
        store.state.workorder.data.delivery.is_same_as_secondary_address = value;
    }
});

const secondaryAddress = computed({
    get() {
        return store.state.workorder.data.delivery.secondary_address
    },
    set(value) {
        store.state.workorder.data.delivery.secondary_address = value;
    }
});
const evaluation_note = computed({
    get() {
        return store.state.workorder.data.evaluation_note
    },
    set(value) {
        store.state.workorder.data.evaluation_note = value;
    }
});

const note = computed({
    get() {
        return store.state.workorder.data.note
    },
    set(value) {
        store.state.workorder.data.note = value;
    }
});
const workOrderDetailForm = ref(null);

async function triggerValidationsAndCreateWorkOrder(){
    const node = workOrderDetailForm.value.node;
    const result = await node.submit();
    if (!node.context.state.valid && selectedTab.value !==  'Order Details') {
      selectedTab.value = 'Order Details'
    }
}
const is_select_cancelled = ref(false);
function handleStatusClicked(status) {
    if(status && status.name === 'cancelled'){
        is_select_cancelled.value = true;
    }
}

function createWorkorder() {
    if(workorder.value.status?.name === 'closed'){
        store.dispatch('workorder/updateWarrantyExpiryBeforeCreation');
    }
    nextTick(()=>{
        store.dispatch('workorder/createWorkorder').then(res => {
            route_name.value = res.data.data.type

            store.dispatch('notification/showSuccessNotification', { message: `${route_name.value === 'Estimate' ? 'Estimate' : 'Work Order'} Saved` }, { root: true });

            let r = redirect(res.data.data)

            router.push({ name: r.route, params: { id: res.data.data.id } });
            setBreadcrumbs(r.breadcrumps);
            if(requestForPaymentModalOpen.value){
                store.state.workorder.showPaymentModal = true;
            }
            if(res.data.data?.item_or_service?.location?.id){
                store.dispatch('asset_locations/removeUsedLocation', res.data.data?.item_or_service?.location)
            }
            // nextCursor.value = null
            // store.state.timeline.data =[]
            if(workorder.value.status?.name?.toLowerCase() !== 'archived'){
                fetchTimeLineData()
            }
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
                const statusErrorPresent = Object.keys(errors).some(key => key.includes('status'));
                if (customerErrorPresent) {
                    store.dispatch('notification/showErrorNotification', { message: 'Client is Required' }, { root: true });
                }else if(statusErrorPresent){
                    store.dispatch('notification/showErrorNotification', { message: 'Status is Required' }, { root: true });
                }
            } else {
                console.log(error)
                store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
            }
        });
    })

}
function getCustomFields(){
    store.dispatch('formCustomization/getFormField', {url : `/customer-forms?custom_form_name=work_order&order_type_id=${orderType.value}`}).then(res => {

    }).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
function redirect(data){
    route_name.value = data.type
    let breadcrumps = [];
    let route = '';

    if(route_name.value === 'Estimate'){
        route = 'EstimateDetails';
        breadcrumps = [
            { name: 'Estimates', to: { name: 'WorkOrders' }, current: false },
            { name: data?.uid || 'ESTXX', to: '', current: true },
        ];
    }else{
        route = 'WorkOrderDetails';
        breadcrumps = [
            { name: 'Work Orders', to: { name: 'WorkOrders' }, current: false },
            { name: data?.uid || 'WOXX', to: '', current: true },
        ];
    }

    return {
        route: route,
        breadcrumps: breadcrumps,
    }
}
const requestForPaymentModalOpen = ref(false)
function billing() {

    if(isRegisterClosed()){
        return;
    }else{
        if(TYPE.value  !== 'refund'){
            triggerValidationsAndCreateWorkOrder()
            requestForPaymentModalOpen.value  = true
        }else{
            store.state.workorder.showPaymentModal = true;
        }


    }
    // store.dispatch('workorder/createWorkorder').then(res => {
    //     store.dispatch('notification/showSuccessNotification', { message: `${route_name.value === 'Estimate' ? 'Estimate' : 'Work Order'} Saved` }, { root: true });
    //
    //     let r = redirect(res.data.data)
    //     router.push({ name: r.route, params: { id: res.data.data.id } });
    //     setBreadcrumbs(r.breadcrumps);
    //
    //     store.state.workorder.showPaymentModal = true;
    // }).catch(error => {
    //     if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
    //         let errors = error.response.data.errors;
    //         const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
    //         if (customerErrorPresent) {
    //             store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
    //         }
    //     } else {
    //         console.log(error);
    //         store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    //     }
    // })
}
watch(() => route.query, (newVal) => {
    if (newVal.schedule_date) {
        const scheduleDate = new Date(newVal.schedule_date)
        const now = new Date()
        // If schedule_date is invalid OR has time == 00:00 or 19:00 (or any fallback)
        const isMidnight = scheduleDate.getHours() === 0 && scheduleDate.getMinutes() === 0;
        const isDefaultTime = scheduleDate.getHours() === 19; // your defined "default" time

        // If no time specified or it's an unwanted default, use current time
        if (isNaN(scheduleDate.getTime()) || isMidnight || isDefaultTime) {
            scheduleDate.setHours(now.getHours(), now.getMinutes(), now.getSeconds(), now.getMilliseconds());
        }

        const datePlus30 = new Date(scheduleDate.getTime() + 30 * 60000)
        temporary_schedule_date.value = [scheduleDate, datePlus30]
    }

    if (newVal.employee) {
            employee.value = employees.value?.find(
                (item) => item.id === newVal.employee
            )
        }
    }, { immediate: true })
watch(employees,(newVal)=>{
    if(newVal.length > 0 && route.query?.employee){
        employee.value = newVal?.find(
            (item) => item.id === route.query?.employee
        )
    }
})
function isRegisterClosed(){
     if(register.value?.status === 'closed'){
         store.dispatch('notification/showErrorNotification', { message: 'Register is Closed' }, { root: true });
        return true;
     }
     return false;
}

const handleInputChange = (payload) => {
    store.dispatch('workorder/updateItem', payload);
}
const removeItem = (payload) => {
    store.dispatch('workorder/removeItem', payload);
}
const selectItem = (payload) => {
    store.dispatch('workorder/selectItem', payload.map((item) => { return { ...item,  exchange: TYPE.value === 'refund' }}));
}
const showPaymentDrawer = ref(false)
const showQuotesAndEstimatesDrawer = ref(false)
const depositRefundData = ref(null)


const showPaymentModal = computed(() => store.state.workorder.showPaymentModal);
const showAfterPaymentModal = computed(() => store.state.workorder.showAfterPaymentModal);
const customer = computed(() => store.state.workorder.data.lead.customer);
function showBilling() {
    billing();
    if(customer.value){
        store.state.workorder.showPaymentModal = true;
        showPaymentDrawer.value = false
    }
}
const openDepositRefundDrawer = ref(false)
const showDepositRefundDrawer = () => {
    if(isRegisterClosed()){
        return;
    }
    openDepositRefundDrawer.value = true;
};
const closeDepositRefundDrawer = () => {
    openDepositRefundDrawer.value = false;
};
const depositRefundHandleSave = (data) => {
    openDepositRefundDrawer.value = false;
    depositRefundData.value = data
    store.state.workorder.showPaymentModal = true
}
const processPayment = (payload) => {
    store.state.workorder.data['inputValues'] = payload.inputValues;
    store.state.workorder.data['pay_later'] = payload.pay_later;
    store.state.workorder.data['till'] = payload.till;
    store.state.workorder.data['changeDue'] = payload.changeDue;
    store.state.workorder.data['payment'] = payload.payment;
    store.state.workorder.data['total_amount'] = payload.total_amount;
    store.state.workorder.data['balance'] = payload.balance;
    store.state.workorder.data['billing_type'] = payload.billing_type;
    store.state.workorder.data['deposit_amount'] = payload.deposit_amount;
    store.state.workorder.data['transaction_register_id'] = register.value.id;
    store.state.workorder.data['user'] = store.state.user.data.id;

    store.dispatch('workorder/processPayment',  {
        ...payload,
        transaction_register_id: register.value.id,
        user : store.state.user.data.id,
        work_order_id : store.state.workorder.data.id,
        till : payload.till?.value,
        quote : store.state.workorder.data.quote
    }).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Payment Successful!' }, { root: true });
        store.state.workorder.showPaymentModal = false
        requestForPaymentModalOpen.value = false
        store.state.workorder.showAfterPaymentModal = true
        depositRefundData.value = null
        showPaymentDrawer.value = false;
        TYPE.value = 'purchase'
        store.state.print.data = res.data
        fetchTimeLineData();
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            showPaymentDrawer.value = true
            const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
            if (customerErrorPresent) {
                store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
            }
        } else {
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing Payment' }, { root: true });
        }
    })
}

const closePaymentModal = () => {
    store.state.workorder.showPaymentModal = false
    depositRefundData.value = null
    requestForPaymentModalOpen.value = false
}

const incomeCreated = () =>{
    store.dispatch('workorder/getWorkOrder', route.params.id).then((res) => {
        fetchTimeLineData();
    }).catch((error ) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })

}
const closePaymentDrawer = () => {
    showPaymentDrawer.value = false
}
const closeQuotesAndEstimatesDrawer = () => {
    showQuotesAndEstimatesDrawer.value = false
}

const closeAfterPaymentModal = () => {
    store.state.workorder.showAfterPaymentModal = false
}

const mobileMenuOpen = ref(false)
const isExpanded = ref(true);
const handleStatusChange = (newStatus, workorder) => {
    if (workorder.status !== newStatus) {
        let status = newStatus.name;
        if(['closed', 'cancelled', 'archived'].includes(status.toLowerCase()))
        {
            confirmationModalFor.value = status.toLowerCase();
            confirmationModalOpen.value = true
            selectedStatus.value = status
        }else{
            workorder.status = newStatus;
            store.state.workorder.data = workorder
        }
    }
};
const sendAsEmailOrSMS = (newStatus, quote, entity, send_as) => {
    let payload = {
        'entity' : entity,
        'entity_id' : quote.id,
        'status_id' : newStatus?.id ?? null,
        'send_as' : send_as
    }
    store.dispatch('notification/sendAsEmailOrSMS', payload).then(() => {
        store.dispatch('notification/showSuccessNotification', { message: `${send_as === 'email' ? 'Email' : 'SMS'} sent successfully` }, { root: true });
        fetchTimeLineData()
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
const handleQuoteStatusChange = (newStatus, quote) => {
    const prevStatus = quote.status;
    if (prevStatus !== newStatus) {
        let payload = {
            'id' : quote.id,
            'signature' : quote.signature,
            'status_id' : newStatus?.id ?? null,
            'transaction_register_id' : store.state.register
        }
        store.dispatch('estimate/createQuote', payload).then( (res) => {
            store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${newStatus.name}` }, { root: true });
            if(newStatus.name === 'estimate - converted'){
                convertWorkorder(quote)
            }
            fetchTimeLineData()
        }).catch(error => {
            console.error(error);
            quote.status = prevStatus
           store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    } else {
        console.log("Status unchanged");
    }
}

const handleQuoteDelete = (quote) => {
    let payload = {
        'id' : quote.id
    }
    store.dispatch('estimate/deleteQuote', payload).then( (res) => {
        store.dispatch('notification/showSuccessNotification', { message: `Deleted Successfully` }, { root: true });
        fetchTimeLineData()
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
const handleInvoiceStatusChange = (newStatus, invoice) => {
    const previousStatus = invoice.status;
    if (previousStatus !== newStatus) {
        let payload = {
            'id' : invoice.id,
            'status_id' : newStatus?.id ?? null,
        }
        store.dispatch('invoice/createInvoice', payload).then( (res) => {
        store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${newStatus.name}` }, { root: true });
        fetchTimeLineData()
        }).catch(error => {
            console.error(error);
            invoice.status =  previousStatus;
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    } else {
        console.log("Status unchanged");
    }
}
const checkedCount = computed(() => {
    return tasks.value.filter(task => task.checked).length;
});

const newTask = ref(null);
const addNewTask  = () => {
    if(newTask.value){
        let tasks = store.state.workorder.data.tasks
        tasks.push({
            id: null,
            name: newTask.value,
            checked: false
        })
         store.state.workorder.data.tasks = tasks
         newTask.value = null
    }
}
const updateTask = (index) => {
    store.dispatch('workorder/updateTask', { index });
};

const printReceipt = () => {
    store.dispatch('print/printReceipt').catch(error => {
        console.error('Error printing receipt:', error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

const printItemsLoader = ref(false);
const documentTypes = computed(() => store.state.printDocument.documentTypes);
function getPrintingItems(){
    printItemsLoader.value = true
    const baseUrl = '/templates';
    const params = new URLSearchParams({type: 'print', 'metadata[entity_type]': 'Work Order'});
    const url = `${baseUrl}?${params.toString()}`;
    store.dispatch('printDocument/getDocumentTypes', {url}).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(()=>{
        printItemsLoader.value = false
    })
}

const businees_details = computed(()=> store.state.app.business)
const printDocument = (id) => {
    const data = documentTypes.value.find((i) => i.id === id);
    if (!data.html) {
        store.dispatch('notification/showErrorNotification', { message: 'Please create a template first' }, { root: true });
        return;
    }
    store.dispatch('printDocument/replaceVariables', {entity_id: workorder.value.id, entity : 'workorder', html : data.html}).then((res)=>{
        const filledHtml = res.data;
        const iframe = document.createElement('iframe');
        iframe.style.position = 'absolute';
        iframe.style.width = '0px';
        iframe.style.height = '0px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);

        const MM_TO_IN = 1 / 25.4;
        const DEFAULT_MARGIN_IN = 0.5;
        function toInches(value, unit = 'in') {
            return unit === 'mm' ? value * MM_TO_IN : value;
        }
        function chooseMargin(data) {
            if(data.metadata.printer_type ==='Label') return 0;
            const marginNeeded = DEFAULT_MARGIN_IN * 2;
            const wIn = toInches(data.metadata.width,  data.metadata.width_unit);
            const hIn = toInches(data.metadata.height, data.metadata.height_unit);
            return (wIn > marginNeeded && hIn > marginNeeded)
                ? `${DEFAULT_MARGIN_IN}in`
                : '0';
        }

        const margin = chooseMargin(data);
        // Convert units to CSS-compliant units (in, mm, px are supported directly)
        const width = `${data.metadata.width}${data.metadata.width_unit}`;
        const height = `${data.metadata.height}${data.metadata.height_unit}`;

        const pageStyle = `
        <style>
            @page {
                size: ${width} ${height};
                margin: ${margin};
            }
            body {
                margin: 0;
                width: ${width};
                height: ${height};
                box-sizing: border-box;
            }
        </style>
    `;

        const iframeDoc = iframe.contentWindow.document;
        iframeDoc.open();
        iframeDoc.write(`
        <html>
        <head>
            <title>Print Work Order</title>
            ${pageStyle}
        </head>
        <body>${filledHtml}</body>
        </html>
    `);
        iframeDoc.close();
        const tracker = window.location.origin +'/'+ businees_details.value.application_key +'/tracker/'+ workorder.value.id
        iframe.onload = () => {
            setTimeout(() => {
                const qrContainer = iframe.contentWindow.document.getElementById('qr-code');
                if (qrContainer && tracker) {
                    const canvas = iframe.contentWindow.document.createElement('canvas');
                    qrContainer.appendChild(canvas);
                    QRCode.toCanvas(canvas, tracker, { width: 150 }, (error) => {
                        if (error) console.error(error);
                    });
                }

                const svg = iframe.contentWindow.document.getElementById('barcode');
                if (svg) {
                    JsBarcode(svg, workorder.value.barcode_number, {
                        format: "CODE128",
                        width: 2,
                        height: 40,
                        displayValue: false
                    });
                }

                iframe.contentWindow.focus();
                iframe.contentWindow.print();

                setTimeout(() => {
                    document.body.removeChild(iframe);
                }, 500);
            }, 300);
        };
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
};

function confirmModalResult(){
    const cancelStatus = workorderStatusGroups.value.find((group)=> group.statuses.some((status)=> status.name.toLowerCase() === 'closed')).statuses?.find((status)=> status.name.toLowerCase() === selectedStatus.value.toLowerCase())
    if(cancelStatus?.name.toLowerCase() === 'archived'){
      store.dispatch('workorder/deleteWorkOrder', {id: workorder.value.id, status: cancelStatus}).then(()=>{
          store.dispatch('notification/showSuccessNotification', { message: `Work Order Archived` }, { root: true });
          router.push({ name: 'WorkOrders' });
      }).catch((error)=>{
          console.log(error)
          store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
      })
      return;
    }
    store.dispatch('workorder/applyStatus', cancelStatus).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}


function updateTime(futureDate) {
    const now = new Date();
    const targetDate = new Date(futureDate);

    const diffMinutes = differenceInMinutes(targetDate, now);
    if (Math.abs(diffMinutes) < 60) {
        if (Math.abs(diffMinutes) === 0) {
            return 'Now';
        }
        return `${Math.abs(diffMinutes)} min ago`;
    }

    const diffHours = differenceInHours(targetDate, now);
    if (Math.abs(diffHours) < 24) {
        return `${Math.abs(diffHours)}h ago`;
    }

    const diffDays = differenceInDays(targetDate, now);
    if (Math.abs(diffDays) === 0) {
        return 'Today';
    }
    return `${Math.abs(diffDays)}d ago`;
}

function openPaymentDrawer() {
    store.dispatch('workorder/createWorkorder').then(res => {
        // store.dispatch('notification/showSuccessNotification', { message: `${route_name.value === 'Estimate' ? 'Estimate' : 'Work Order'} Saved` }, { root: true });
        let r = redirect(res.data.data)
        router.push({ name: r.route, params: { id: res.data.data.id } });
        setBreadcrumbs(r.breadcrumps);
        showPaymentDrawer.value = true;
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
            if (customerErrorPresent) {
                store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
            }
        } else {
            console.log(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    })

}
function openQuotesAndEstimatesDrawer() {
    store.dispatch('workorder/createWorkorder').then(res => {
        // store.dispatch('notification/showSuccessNotification', { message: `${route_name.value === 'Estimate' ? 'Estimate' : 'Work Order'} Saved` }, { root: true });
        let r = redirect(res.data.data)
        router.push({ name: r.route, params: { id: res.data.data.id } });
        setBreadcrumbs(r.breadcrumps);
        showQuotesAndEstimatesDrawer.value = true;
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
            if (customerErrorPresent) {
                store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
            }
        } else {
            console.log(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    })

}
function getOrderTypes() {
    store.dispatch("workorder/getOrderTypes", )
        .then((res) => {
            if(res.data && !store.state.workorder.data.id){
                store.state.workorder.data.order_type_id = null
                store.state.workorder.data.order_type_id = store.state.workorder?.order_types[0]?.id || null;
            }
        })
        .catch((error) => {
            console.log(error)
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}
const newQuote = () => {
    if(store.state.workorder.data.id){
        let payload = {
            'work_order_id' : store.state.workorder.data.id,
            'quote' : {...workorder.value.quote, paid: payment.value.paid, balance: payment.value.balance},
            'status_id':  estimateStatusGroups.value[0].statuses[0]?.id ?? null,
            'amount': payment.value.balance,
        }
       store.dispatch('workorder/createWorkorder').then(()=>{
           store.dispatch('estimate/createQuote', payload).then( (res) => {
               store.dispatch('notification/showSuccessNotification', { message: `Quote Created Successfully` }, { root: true });
               fetchTimeLineData()
           }).catch(error => {
               console.error(error);
               store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
           });
       })
    }else{
        store.dispatch('notification/showErrorNotification', { message: 'Please save the work order before creating a quote.' }, { root: true });
    }
}
const newInvoice = () => {
    if(store.state.workorder.data.id){
        let payload = {
            'work_order_id' : store.state.workorder.data.id,
            'status_id':  defaultInvoiceStatus.value?.id ?? null,
            'invoice_amount': payment.value.balance,
        }
       store.dispatch('workorder/createWorkorder').then(()=>{
           store.dispatch('invoice/createInvoice', payload).then( (res) => {
               store.dispatch('notification/showSuccessNotification', { message: `Invoice Created Successfully` }, { root: true });
               fetchTimeLineData()
           }).catch(error => {
               console.error(error);
               store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
           });
       })
    }else{
        store.dispatch('notification/showErrorNotification', { message: 'Please save the work order before creating a quote.' }, { root: true });
    }
}
onUnmounted(() => {
    store.dispatch('workorder/resetWorkOrder');
    store.state.timeline.data = [];
    store.state.timeline.meta = {};
    store.state.print.data = null
    nextCursor.value = null
    TYPE.value = 'purchase'
});
const signatureModalOpen = ref(false);
const selectedQuote = ref({});
function signatureCreated(signature){
    selectedQuote.value.quote.signature = signature;
    handleQuoteStatusChange(selectedQuote.value.status, selectedQuote.value.quote)
}

const closeSignatureModal = () => {
    signatureModalOpen.value = false;
}
const openSignatureModal = (status, quote) => {
    signatureModalOpen.value = true;
    selectedQuote.value = {quote, status}
}
function handleChangeType(){
    if(TYPE.value === 'purchase'){
        TYPE.value = 'refund'
    }else{
        TYPE.value = 'purchase'
    }
}
function getWorkorderWarrantyStatus(quoteItems = []) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const validItems = quoteItems
        .filter(item => item.warranty_expiry || (item.children && item.children.some(child => child.warranty_expiry)))
        .flatMap(item => {
            if (item.children && item.children.length > 0) {
                return item.children.filter(child => child.warranty_expiry).map(child => {
                    const expiry = new Date(child.warranty_expiry);
                    expiry.setHours(0, 0, 0, 0);
                    return {...child, expiry};
                });
            }
            const expiry = new Date(item.warranty_expiry);
            expiry.setHours(0, 0, 0, 0);
            return {...item, expiry};
        })
        .sort((a, b) => a.expiry - b.expiry); // earliest first

    if (validItems.length === 0) {
        return {
            message: 'No Warranty',
            color: 'text-gray-400'
        };
    }

    const hasActive = validItems.some(item => item.expiry > today);

    if (hasActive) {
        const nextActive = validItems.find(item => item.expiry > today);
        return {
            message: `Warranty valid until ${nextActive.expiry.toISOString().split('T')[0]}`,
            color: 'text-green-600'
        };
    } else {
        const lastExpired = validItems[validItems.length - 1];
        return {
            message: `Warranty expired on ${lastExpired.expiry.toISOString().split('T')[0]}`,
            color: 'text-red-600'
        };
    }
}


const openRefurbishDrawer = ref(false);
const refurbishItems = ref([]);
function refurbishDrawerOpen(){
    store.dispatch('workorder/createWorkorder').then(res => {
        // store.dispatch('notification/showSuccessNotification', { message: `${route_name.value === 'Estimate' ? 'Estimate' : 'Work Order'} Saved` }, { root: true });
        let r = redirect(res.data.data)
        router.push({ name: r.route, params: { id: res.data.data.id } });
        setBreadcrumbs(r.breadcrumps);
        openRefurbishDrawer.value = true
        refurbishItems.value = saleItems.value
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
            if (customerErrorPresent) {
                store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
            }
        } else {
            console.log(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    })
}
function refurbishDrawerClose(){
    openRefurbishDrawer.value = false
    refurbishItems.value = []
}

function copyPreviewURL(url) {
    navigator.clipboard.writeText(url).then(() => {
        store.dispatch('notification/showSuccessNotification', {message: `Copied URL`}, {root: true});
    }).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', {message: 'Failed to copy URL'}, {root: true});
    });
}
const noteTextarea = ref(null)

function autoResize(e) {
  const el = e.target
  el.style.height = 'auto'
  el.style.height = el.scrollHeight + 'px'
}

watch(noteTextarea,() => {

if (noteTextarea.value) {
    noteTextarea.value.style.overflow = 'hidden'
    noteTextarea.value.style.resize = 'none'
    autoResize({ target: noteTextarea.value })
  }

})
const incomeDrawerOpen = ref(false);
const selectedInvoice = ref(null);
function collectPayment(invoice){
    selectedInvoice.value = [invoice]
    incomeDrawerOpen.value = true
 }
 function closeIncomeDrawer(){
    incomeDrawerOpen.value = false
    selectedInvoice.value = null
 }
</script>
