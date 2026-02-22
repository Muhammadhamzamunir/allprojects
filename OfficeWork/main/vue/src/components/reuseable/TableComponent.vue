<template>
     <!-- <div class=" flex items-center gap-3 " :class="[favouritesFilters.length > 0 ? 'mb-3' : '']">
        <div v-if="favouritesFilters.length > 0" v-for="(section, sectionIdx) in favouritesFilters" :key="section.name">
                <div @click="activateFavouriteFilter(section)" class="flex gap-x-1.5 items-center py-2 px-3 rounded-md cursor-pointer  shadow-sm " :class="[activeFavouriteFilter?.name === section.name ? 'ring-1 ring-indigo-600 text-indigo-600': 'ring-1 text-gray-600 ring-gray-200 hover:bg-gray-50']">
                    <component :is="getIconComponent(section.icon)" class="h-5 w-5 " aria-hidden="true" />
                    <h3 class=" text-sm  ">{{ section.name }}</h3>
                </div>
        </div>
    </div> -->
    <div :key="key" class=" min-w-full max-w-full z-0 relative  shadow  ring-1 ring-black ring-opacity-5 sm:rounded-lg" style="min-height: 500px">
        <div class="border-gray-200 bg-white py-4 rounded-lg">
            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">
                <div class="flex gap-x-2 ">
                    <div class="relative flex-1" >
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                        </div>
                        <input id="search" name="search" v-model="searchText" class="block w-full rounded-md border-0 bg-white py-1.5 pl-10 pr-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search" type="search" />
                    </div>
                    <div v-show="is_date_range_visible">
                        <DateRangePicker v-model="dateRange" :defaultSelectedPreset="default_date_preset" :className="'flex-1'" />
                    </div>
                    <div v-if="is_month_picker_visible" class="flex-1">
                        <VueDatePicker v-model="dateRange" month-picker :clearable="false"/>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <div class=" flex items-center ">
                        <div class="-mr-2 flex items-center  gap-3 ">
                           <Popover class="relative inline-block text-left">
                                <PopoverButton class="inline-flex pl-3 outline-none w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">
                                    <StarIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" v-if="!activeFavouriteFilter?.name"/>
                                    <StarSolidIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" v-else/>
                                    <ChevronDownIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" />
                                </PopoverButton>
                                <PopoverPanel class="absolute right-0 z-10 mt-2 w-72 origin-top-right rounded-md bg-white p-4 shadow-lg ring-1 ring-black ring-opacity-5">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 mb-3">Favourite Filters</p>
                                        <div class="flex flex-col gap-y-2">
                                            <draggable
                                                :list="localFavouritesFilters"
                                                tag="div"
                                                group="favouritesFilters"
                                                item-key="key"
                                                :animation="200"
                                                @start="drag = true"
                                                @end="handleDragEnd"
                                            >
                                                <transition-group>
                                                    <div v-if="localFavouritesFilters.length > 0" v-for="(section, sectionIdx) in localFavouritesFilters" :key="section.name" class="group relative mb-3">
                                                        <div class="absolute -left-4 top-0 z-20 flex flex-col items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                            <button class="cursor-pointer group-hover:mr-1 py-0.5">
                                                                <svg width="16" height="15" viewBox="0 0 24 24" fill="#6b7282" xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="8" cy="5" r="2" />
                                                                    <circle cx="16" cy="5" r="2" />
                                                                    <circle cx="8" cy="12" r="2" />
                                                                    <circle cx="16" cy="12" r="2" />
                                                                    <circle cx="8" cy="19" r="2" />
                                                                    <circle cx="16" cy="19" r="2" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <div class="flex items-center justify-between rounded-md bg-white px-2 py-2 shadow-sm cursor-pointer" @click.stop="activateFavouriteFilter(section)" :class="[activeFavouriteFilter?.name === section.name ? 'ring-1 ring-indigo-600 text-indigo-600' : 'ring-1 text-gray-600 ring-gray-200 hover:ring-1 hover:ring-indigo-600 hover:text-indigo-600']">
                                                            <div class="flex gap-3 items-center">
                                                                <component :is="getIconComponent(section.icon)" class="min-h-5 min-w-5 max-h-5 max-w-5" aria-hidden="true" />
                                                                <h3 class="text-sm truncate max-w-44">{{ section.name }}</h3>
                                                            </div>
                                                            <Menu as="div" class="relative ml-2 -mt-1 inline-block flex-shrink-0 text-left">
                                                                <MenuButton @click.stop="checkMenuPosition" class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                                    <span class="sr-only">Open options</span>
                                                                    <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                                                                </MenuButton>
                                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                                    <MenuItems :class="[menuPosition.up ? 'bottom-full mb-2 origin-bottom-right' : 'mt-2 origin-top-right', 'absolute right-0 z-50 w-48 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none']">
                                                                        <div class="py-1">
                                                                            <MenuItem v-slot="{ active }">
                                                                                <a @click.stop="removeFavouriteFilter(section, sectionIdx)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Remove</a>
                                                                            </MenuItem>
                                                                        </div>
                                                                    </MenuItems>
                                                                </transition>
                                                            </Menu>
                                                        </div>
                                                    </div>
                                                </transition-group>
                                            </draggable>
                                            <div v-if="localFavouritesFilters.length === 0">
                                                <p class="text-gray-400 text-sm text-center">No Record Found</p>
                                            </div>
                                        </div>
                                    </div>
                                </PopoverPanel>
                            </Popover>
                            <Popover class="relative inline-block text-left">
                                <PopoverButton class="inline-flex pl-3 outline-none w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">
                                    <FunnelIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" v-if="totalActiveFilters === 0"/>
                                    <FunnelSolidIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" v-else/>
                                    <span  class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700" v-if="totalActiveFilters > 0">{{totalActiveFilters}}</span>
                                    <ChevronDownIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" />
                                </PopoverButton>
                                <PopoverPanel class="absolute right-0 z-10 mt-2 w-64 origin-top-right rounded-md bg-white p-4 shadow-lg ring-1 ring-black ring-opacity-5">
                                    <div class="flex justify-between mb-3">
                                        <p class="text-sm font-semibold text-gray-900">Filters</p>
                                        <div class="flex flex-1 item-center justify-end items-center gap-3 ">
                                            <button  @click="resetFilters" type="button" class="text-sm  font-semibold text-gray-600 hover:text-gray-500">Reset</button>
                                        </div>
                                    </div>
                                    <div class=" flex flex-col gap-y-5 mb-1" >
                                        <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class="relative  text-left">
                                            <PopoverButton class="group outline-none inline-flex  text-sm font-medium text-gray-700 hover:text-gray-900">
                                                <span class="whitespace-nowrap">{{ section.name }}</span>
                                                <span  class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length === section.options.length ? 'All' : section.options.filter(option => option.checked).length }}</span>
                                                <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                            </PopoverButton>

                                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                <PopoverPanel class="absolute right-0 z-10 mt-6 origin-top-right  rounded-md bg-white p-4 px-2 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                    <form class="space-y-4 max-h-96 overflow-y-scroll px-2 py-1">
                                                        <div v-for="(option, optionIdx) in section.options" :key="option.value" class="flex  items-center">
                                                            <input :id="`filter-${section.id}-${optionIdx}`"
                                                                   :name="`${section.id}[]`"
                                                                   v-model="option.checked" type="checkbox"
                                                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"/>
                                                            <label :for="`filter-${section.id}-${optionIdx}`" class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900">{{ (option.label) }}</label>
                                                        </div>
                                                    </form>
                                                </PopoverPanel>
                                            </transition>
                                        </Popover>
                                    </div>
                                    <div class="flex flex-1 item-center justify-end items-center gap-2  mt-2">
                                        <Popover class="relative inline-block text-left">
                                            <PopoverButton :disabled="totalActiveFilters <= 0" :class="[totalActiveFilters <= 0 ? 'cursor-not-allowed opacity-50' : '']" ref="saveAsButton" class="group inline-flex justify-center outline-none text-sm ">
                                                <p class="text-sm font-semibold text-indigo-600 hover:text-indigo-500"> Save As</p>
                                            </PopoverButton>
                                            <PopoverPanel class="absolute  right-0 z-10 mt-3 w-64 origin-top-right rounded-md bg-white p-5 shadow-lg ring-1 ring-black ring-opacity-5">
                                                <div class="pb-2 mb-3">
                                                    <ValidatedInput type="text" name="name" label="Name"
                                                                    placeholder=""
                                                                    v-model="model.name" :client-validation-errors="v$.name.$errors"
                                                                    :validation-errors="validation_errors?.name" />
                                                </div>
                                                <div class="mt-3">
                                                    <label class="block text-sm font-medium leading-6 text-gray-900">Select Icon</label>
                                                    <div class="flex mt-2.5 gap-3 flex-wrap">
                                                            <span v-for="(icon, index) in icons" :key="index" class="relative">
                                                                <component @click="model.icon = icon.name" :is="icon.component" class="h-6 w-6 cursor-pointer text-gray-600 hover:text-gray-700" :class="{'text-indigo-600 hover:text-indigo-600': model.icon === icon.name}" aria-hidden="true"/>
                                                            </span>

                                                    </div>
                                                    <template v-if="v$.icon.$errors.length > 0">
                                                        <p v-for="error in v$.icon.$errors"  class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </template>
                                                </div>

                                               <!-- <div class="mt-4">-->
<!--                                                    <div class="sm:col-span-full flex gap-2 ">-->
<!--                                                        <div class="flex h-6 items-center">-->
<!--                                                            <input name="active" v-model="model.is_default" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />-->
<!--                                                        </div>-->
<!--                                                        <div class="text-sm leading-6">-->
<!--                                                            <label for="active" class="font-medium text-gray-900">Mark as Default</label>-->
<!--                                                            <p class=" text-xs text-gray-500">Automatically apply this filter when open this page</p>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div> -->
                                                <div class="flex justify-end items-center gap-3 mt-3">
                                                    <PopoverButton
                                                        as="button"
                                                        type="button"
                                                        class="text-sm font-semibold text-gray-600 hover:text-gray-500"
                                                    >
                                                        Cancel
                                                    </PopoverButton>
                                                    <button type="button" @click="saveFavouriteFilters" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Save</button>
                                                </div>
                                            </PopoverPanel>
                                        </Popover>
                                        <div class="h-4 border border-gray-200 "></div>
                                        <button  @click="handleApplyFilters(); activeFavouriteFilter = {};" type="button" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Apply</button>
                                    </div>
                                    <div>
                                    </div>
                                </PopoverPanel>
                            </Popover>
                            <Popover class="relative inline-block text-left">
                                <PopoverButton class="inline-flex pl-3 outline-none w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">
                                    <ViewColumnsIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <ChevronDownIcon class="-mr-1 outline-none h-5 w-5 text-gray-400" aria-hidden="true" />
                                </PopoverButton>
                                <PopoverPanel class="absolute  right-0 z-10 mt-2 w-64 origin-top-right overflow-visible rounded-md bg-white p-5 px-2 shadow-lg ring-1 ring-black ring-opacity-5">
                                    <div class="flex justify-between  pb-2 mb-3 px-1">
                                        <p class="text-sm font-semibold text-gray-900">Columns</p>
                                    </div>

                                    <div class="max-h-96 overflow-y-scroll overflow-x-visible px-3 py-1 ">
                                        <draggable
                                            v-model="tableColumns"
                                            tag="div"
                                            group="columns"
                                            item-key="key"
                                            :animation="200"
                                            @start="drag = true"
                                            @end="drag = false"
                                        >
                                            <transition-group>
                                        <div v-for="(column, index) in tableColumns" :key="index" class="flex items-center justify-between mb-4 group relative ">
                                            <div class="absolute -left-3.5 top-0 z-20 flex flex-col items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="cursor-pointer group-hover:mr-1 py-0.5">
                                                    <svg width="16" height="15" viewBox="0 0 24 24" fill="#6b7282" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="8" cy="5" r="2" />
                                                        <circle cx="16" cy="5" r="2" />
                                                        <circle cx="8" cy="12" r="2" />
                                                        <circle cx="16" cy="12" r="2" />
                                                        <circle cx="8" cy="19" r="2" />
                                                        <circle cx="16" cy="19" r="2" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <p class="text-sm font-medium whitespace-nowrap group-hover:cursor-pointer text-gray-700">{{ column.label }}</p>
                                            <button @click="toggleVisibility(column.key)" class="text-gray-400 hover:text-gray-600">
                                                <EyeIcon v-if="getTempVisibility(column.key)" class="h-5 w-5" />
                                                <EyeSlashIcon v-else class="h-5 w-5" />
                                            </button>
                                        </div>
                                         </transition-group>
                                        </draggable>
                                    </div>
                                    <div class="flex justify-end items-center gap-3 mt-3 px-2">
                                        <PopoverButton
                                            as="button"
                                            type="button"
                                            class="text-sm font-semibold text-gray-600 hover:text-gray-500"
                                        >
                                            Cancel
                                        </PopoverButton>
                                        <button @click="saveColumns()" type="button" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Save</button>
                                    </div>
                                </PopoverPanel>
                            </Popover>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="relative">
        <div class="border-y border-gray-200  w-full" v-if="activeFilters.length > 0 || typeof activeFilters === 'object' ? Object.keys(activeFilters).length > 0 : false ">
            <div class="flex items-center justify-between px-4 py-3 sm:px-6 lg:px-6">
                <div class="mx-auto flex-1 sm:flex sm:items-center">
                    <h3 class="text-sm font-medium text-gray-500">
                        Filters
                        <span class="sr-only">, active</span>
                    </h3>
                    <div aria-hidden="true" class="hidden h-5 w-px bg-gray-300 sm:ml-4 sm:block" />
                    <div class="mt-2 sm:ml-4 sm:mt-0">
                        <div class="-m-1 flex flex-wrap items-center">
                            <div v-for="(groupFilters, groupName) in activeFilters" :key="groupName" class="m-1 bg-gray-100 flex flex-wrap items-center rounded-full border border-gray-200  py-1.5 pl-3 pr-2 text-sm font-medium text-gray-900">
                                <span class="mr-2">{{ groupName }} is</span>
                                <span v-for="(value, index) in groupFilters" :key="index" class="">
                                         "{{ (value) }}" <span v-if="index !== groupFilters.length - 1" class="mx-1"> or </span>
                                         </span>
                                <button type="button" @click="removeGroupFilter(groupName)" class="ml-1  inline-flex size-4 shrink-0 rounded-full p-1 text-gray-400 hover:bg-gray-200 hover:text-gray-500">
                                    <span class="sr-only">Remove filter for {{ value }}</span>
                                    <svg class="size-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <button @click="clearAllFilters" type="button" class="text-sm cursor-pointer text-gray-500 hover:text-gray-600">Clear All</button>
            </div>
        </div>
    </div>
        <div class=" relative overflow-x-auto" :class="data?.length > 0 && !isLoading ?  'min-h-[450px] ':''">
            <Listbox v-if="bulk_action_menus.length > 0 && selectedItems.length > 0 && sortedData.length > 0 && !isLoading" as="div" v-model="actionMenuSelected" class="absolute left-10 z-20 top-2 flex items-start space-x-3  sm:left-10">
                <div class="relative">
                    <div :class="`inline-flex rounded-md  divide-x divide-white shadow-sm group`">
                        <button @click="onSelectAll(bulk_action_menus[0])" :class="[bulk_action_menus.length > 1 ? 'rounded-l-md ' : 'rounded-md']" class="inline-flex items-center gap-x-1.5  px-2 py-1 cursor-pointer text-white shadow-sm bg-indigo-600 group-hover:bg-indigo-500" >
                            <p class="text-sm font-semibold">{{ bulk_action_menus[0] }}</p>
                        </button>
                        <ListboxButton v-if="bulk_action_menus.length > 1" class="inline-flex items-center rounded-l-none rounded-r-md p-1 bg-indigo-600 cursor-pointer group-hover:bg-indigo-500 focus:outline-none " >
                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                        </ListboxButton>
                    </div>
                    <transition v-if="bulk_action_menus.length > 1" leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                        <ListboxOptions
                            class="absolute z-10 mt-1 max-h-60 min-w-32 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                            <ListboxOption as="template" v-for="menu in bulk_action_menus.slice(1)" :value="menu" v-slot="{ active, selected }" @click="(selectedItems.length > 1 && menu === 'Pay') ? null : onSelectAll(menu)" >
                                <li   :class="[active && !(selectedItems.length > 1 && menu === 'Pay') ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative  select-none py-1 pl-3 pr-9', (selectedItems.length > 1 && menu === 'Pay') ? 'cursor-not-allowed opacity-50 bg-white text-gray-900 ' : '']">
                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{(menu)}}</span>
                                </li>
                            </ListboxOption>
                        </ListboxOptions>
                    </transition>
                </div>
            </Listbox>
            <table class="w-full table-auto divide-y divide-gray-300">
                <thead class="bg-gray-50">
                <tr>
                    <th v-if="is_side_checkbox" scope="col" class="relative px-7 sm:w-12 sm:px-6">
                    <input type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :checked="indeterminate || selectedItems.length === sortedData?.length" :indeterminate="indeterminate" @change="selectedItems = $event.target.checked ? is_need_to_order ? sortedData?.filter(p => p.vendor?.id).map((p) =>  p.id) : is_task ? sortedData?.filter(p => !p.completed).map((p) =>  p.id) : sortedData?.map((p) => p.id) : []" />
                    </th>
                    <th v-if="is_side_checkbox && !is_need_to_order" scope="col" class="relative px-7  sm:px-6">
                    </th>

                    <template v-for="column in columns">
                        <th  v-if="column && column.visible"  :key="column.key" class="py-3.5 pl-4 pr-3 whitespace-nowrap text-left text-sm font-semibold text-gray-900 sm:pl-6 ">
                            {{ column.label }}
                            <ChevronUpDownIcon @click="sortData(column.key)" v-if="column.sorted === 'not'" class="inline-block h-4 w-4 ml-1 cursor-pointer text-gray-400"/>
                            <ChevronUpIcon @click="sortData(column.key)" v-if="column.sorted === 'asc'" class="inline-block h-4 w-4 ml-1 cursor-pointer text-gray-400"/>
                            <ChevronDownIcon @click="sortData(column.key)" v-if="column.sorted === 'desc'" class="inline-block h-4 w-4 ml-1 cursor-pointer text-gray-400"/>
                        </th>
                    </template>
                    <th v-if="is_advance_search" class="py-3.5"></th>
                </tr>
                </thead>
                <tbody v-if="sortedData.length > 0 && !isLoading" class=" bg-white">
                <template v-for="(row, rowIndex) in sortedData" :key="rowIndex">
                <tr   class="cursor-pointer  border-b border-gray-200 " :class="[selectedItems.includes(row.id) && 'bg-gray-50']">
                    <td v-if="is_side_checkbox" class="relative px-7 sm:w-12 sm:px-6">
                        <div v-if="selectedItems?.includes(row.id)" class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>
                        <input :disabled="(is_need_to_order && !row.vendor)" v-if="!(is_task && row.completed)"  :class="[((is_need_to_order && !row.vendor)) && 'cursor-not-allowed opacity-50']"  type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="row.id" v-model="selectedItems" />
                        <input :disabled="(is_task && row.completed)" v-else  :class="[((is_task && row.completed)) && 'cursor-not-allowed opacity-50']"  type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="row.completed" :checked="true"  />
                    </td>
                    <td v-if="is_side_checkbox  && !is_need_to_order" class="relative px-7  sm:px-6">
                        <ChevronRightIcon @click="expandInventoryRow(row, rowIndex)"  v-if="!expandedRows.has(rowIndex) && $equal(row.inventory_type, 'matrix')" class="absolute left-4 top-1/2 -mt-2 h-5 w-5 text-gray-500  "  />
                        <ChevronDownIcon @click="expandInventoryRow(row, rowIndex)"  v-if="expandedRows.has(rowIndex) && $equal(row.inventory_type, 'matrix')" class="absolute left-4 top-1/2 -mt-2 h-5 w-5 text-gray-500  "  />
                    </td>
                    <template v-for="column in columns">
                        <td @click="!(column.key === 'status') ? handleRowClick(row) : null" v-if=" column.visible" :key="column.key" class="py-3 whitespace-nowrap  pl-4 pr-3 text-sm text-gray-500 sm:pl-6">
                            <div v-if="(column.key === 'created_at'  || column.key === 'ordered_date' || column.key === 'receive_date' ) && column.visible">
                              {{ $timeFormat(getNestedValue(row, column.key) ?? getNestedValue(row, column?.value)) }}
                            </div>
                            <div v-else-if="column.key === 'expected_date'  && column.visible">
                              {{ $timeFormat(getNestedValue(row, column?.value)) }}
                            </div>
                            <div v-else-if="column.key === 'due_date' && column.visible">
                                <span>{{ $dueDateAndTme(getNestedValue(row, column.key)) }}</span>
                            </div>
                            <div v-else-if="column.key === 'updated_at' && column.visible">
                                {{ formatDistanceToNow(parseISO(getNestedValue(row, column.key)), { addSuffix: true }) }}
                            </div>
                            <div v-else-if="column.key === 'billing' && column.visible">
                                <div class="text-gray-900">Total: {{ $formatAmount(row.summary?.total || 0.00) }}</div>
                                <div :class="[
                                        row?.summary?.balance == 0 ? 'font-normal text-gray-500' :
                                        'font-semibold text-red-500'
                                    ]">
                                    <span class="font-normal text-gray-500">Balance:</span> {{ $formatAmount(row?.summary?.balance || 0) }}
                                </div>
                            </div>
                            <div v-else-if="column.key === 'invoices' && column.visible">
                                <div v-if="getNestedValue(row, column.value).length > 0" class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: getNestedValue(row, column.value).at(-1).status?.status_group?.color }">
                                    <p class="text-xs font-semibold whitespace-nowrap">{{  (getNestedValue(row, column.value).at(-1)?.status?.name) }} </p>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'invoice_status' && column.visible">
                                <div v-if="getNestedValue(row, column.value)" class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: getNestedValue(row, column.value)?.status_group?.color }">
                                    <p class="text-xs font-semibold whitespace-nowrap">{{  (getNestedValue(row, column.value)?.name) }} </p>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'employee_only_image' && column.visible">
                                <div class="px-3" v-if="getNestedValue(row, column.value)">
                                    <img v-tooltip="getNestedValue(row, column.value)?.full_name" v-if="getNestedValue(row, column.value)?.image " :src="getNestedValue(row, column.value)?.image?.content " alt="" class="inline-flex object-cover h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                    <span v-tooltip="getNestedValue(row, column.value)?.full_name" v-else class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                                <span class="text-sm font-medium leading-none text-white">{{ getNestedValue(row, column.value)?.name_prefix || 'WC' }}</span>
                                     </span>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'uid' && column.visible">
                                <div class="flex items-center ">
                                    <p class="text-sm font-semibold text-gray-900">{{ getNestedValue(row, column.key)}}</p>
                                    <ExclamationTriangleIcon v-if="row[column.key]?.includes('WO') && row.quote?.need_attention" v-tooltip="'One or more inventory items in this work order requires attention.'"  class="h-5 w-5 text-red-600 "  />
                                    <ChevronDoubleUpIcon v-if="row[column.key]?.includes('WO') && row?.priority.toLowerCase() === 'high'" v-tooltip="'High'"  :class="[' h-6 w-6 flex-shrink-0', row?.priority.toLowerCase() === 'high' ? 'text-red-600' : 'text-grey-400' ]" aria-hidden="true" />
                                </div>
                            </div>
                            <div v-else-if="column.key === 'lead_comment' && column.visible">
                                <p class="whitespace-nowrap  text-sm text-gray-500 overflow-hidden text-ellipsis" style="max-width: 200px;" >{{ getNestedValue(row, column.key)}}</p>
                            </div>
                            <div v-else-if="column.key === 'badge_status' && column.visible">
                                <div :class="[statusClass(getNestedValue(row, column?.value)), 'rounded-md inline-block px-2 py-1 text-xs font-medium ring-1 ring-inset' ]">{{ ((getNestedValue(row, column?.value)) || '').replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()) }}</div>
                            </div>
                            <div v-else-if="column.key === 'purchase_order_badge_status' && column.visible">
                                <div :class="[statusClass(getNestedValue(row, column?.value)), 'rounded-md inline-block px-2 py-1 text-xs font-medium ring-1 ring-inset' ]">
                                    <span class="font-semibold cursor-pointer" v-if="row.purchase_order">#{{ row.purchase_order.uid }} - </span>
                                    {{ ((getNestedValue(row, column?.value)) || '').replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()) }}
                                </div>
                            </div>
                            <div v-else-if="column.key ==='reference_no' && column.visible">
                                <span  class="text-indigo-600 font-semibold cursor-pointer hover:text-indigo-500">{{ row?.referenceable?.uid || row?.refundable?.uid  || row?.payment?.sale?.uid || row?.work_order?.uid ||  row?.sale?.uid || getNestedValue(row, column.key) ||  getNestedValue(row, column?.value) ||   row?.payment?.work_order?.uid }}</span>
                            </div>
                            <div v-else-if="column.key === 'items' && column.visible">
                                  <span class="text-gray-500 text-sm" v-for="(item, index) in row[column.key]" :key="index">
                                    {{ item.reason }}<span v-if="index < column.key.length - 1">, </span>
                                  </span>
                            </div>
                            <div v-else-if="column.key === 'image' && column.visible">
                                <div v-if="row.type === 'service' || getNestedValue(row, column?.value)?.type === 'service'" class="h-12 w-12 flex items-center">
                                    <WrenchIcon class="-ml-0.5 mr-1.5 h-8 w-8 text-gray-400" aria-hidden="true" />
                                </div>
                                <img v-else :src="row?.image?.content ?? getNestedValue(row, column?.value)?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-12 w-12 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                     :class="[(item?.image || getNestedValue(row, column?.value)?.image)? 'p-0 object-contain':'']"
                                />
                            </div>
                            <div v-else-if="column.key === 'inventory_name' && column.visible" class="">
                                <span v-if="row?.serialized  || getNestedValue(row, column?.value)?.serialized" class="inline-flex items-center rounded-md bg-gray-50 px-2 mr-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">SN</span>
                                <span class="font-medium text-gray-900">{{ (row?.name || getNestedValue(row, column?.value)?.name) }}</span>
                                <span v-if="(row.inventory_item && Array.isArray(row?.inventory_item) && row.inventory_item?.length > 0)" :class="['truncate text-xs text-gray-400']">
                                   <p v-if="$equal(row.inventory_type, 'matrix')" class="text-sm mt-1 ">
                                       <template v-for="(attr, key) in row.matrix_attributes">
                                                    <span :class="[key !== (row.matrix_attributes.length -1) ?  'border-r border-gray-200  ' : '', key  > 0 ?'ml-4' : '']"  class="mt-1 pr-4 text-gray-500"> {{ (attr.name) }}</span>
                                                </template>
<!--                                       <span v-for="(att, key) in  row.matrix_attributes"> {{att.name}} <span class="ml-4 border-l border-gray-200 pl-4 text-gray-500" v-if="key !== (row.matrix_attributes.length -1) ">| </span></span>-->
                                   </p>
                                    <p v-else>
                                        {{ !(row?.inventory_item[0]?.sku || getNestedValue(row, column?.value)?.sku) ? '' : 'SKU: ' + (row?.inventory_item[0]?.sku || getNestedValue(row, column?.value)?.sku) }}
                                    </p>
                                </span>
                            </div>
                            <div v-else-if="column.key === 'status' && column.visible" class="flex-none self-end">
                                    <dt class="sr-only">Status</dt>
                                    <Listbox as="div" :key="row[column.key]" :model-value="row[column.key]" >
                                        <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                        <div class="relative">
                                            <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-gray-500 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: row[column.key]?.status_group?.color }">
                                                    <p class="text-xs font-semibold whitespace-nowrap">{{  (row[column.key]?.name) }} </p>

                                                </div>
                                                <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md bg-gray-500 p-1 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: row[column.key]?.status_group?.color }">
                                                    <span class="sr-only">Change published status</span>
                                                    <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                </ListboxButton>
                                            </div>
                                            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                <ListboxOptions
                                                    :class="[ rowIndex >= 3 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                    'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                ]"
                                                    style="max-height: 250px; overflow-y: auto;">
                                                    <li v-for="(group, key) in row?.type === 'Workorder' ?  statusGroups.filter(item => item.groupable_type === 'work_order') : row?.type === 'Estimate' ? statusGroups.filter(item => item.groupable_type === 'estimate') : statusGroups " :key="key">
                                                        <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                            {{ (group.name) }}
                                                        </h2>
                                                        <ul class="text-sm text-gray-800">
                                                            <ListboxOption as="template" v-for="(status, key) in  group.statuses.filter(status => status.name !== 'scheduled')" :key="key" :value="status" v-slot="{ active, selected }">
                                                                <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                    @click="handleStatusChange(status, row)">
                                                                    <div class="flex flex-col">
                                                                        <div class="flex justify-between">
                                                                            <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                                                            <span v-if="row[column.key]?.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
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
                            <div v-else-if="(column.key === 'employee') && column.visible">
                                <div v-if="getNestedValue(row, column?.value)" class="flex items-center">
                                            <span v-if="getNestedValue(row, column?.value)?.image" class="inline-flex h-8 w-8 items-center justify-center rounded-full ">
                                                <img :src="getNestedValue(row, column?.value)?.image.content" class="text-sm font-medium min-h-8 min-w-8 max-h-8 max-w-8 rounded-full leading-none text-white"/>
                                             </span>
                                        <span v-else-if="getNestedValue(row, column?.value)?.name_prefix !== ''" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                                    <span class="text-sm font-medium leading-none text-white">{{ getNestedValue(row, column?.value)?.name_prefix }}</span>
                                                 </span>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900">{{getNestedValue(row, column?.value).uid?.includes('V') && getNestedValue(row, column?.value)?.business_name ? getNestedValue(row, column?.value)?.business_name : getNestedValue(row, column?.value)?.full_name }}<span v-if="getNestedValue(row, column?.value)?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{getNestedValue(row, column?.value)?.business_name }}</span></div>
                                        <div class="text-gray-500">{{ getNestedValue(row, column?.value)?.business_email || getNestedValue(row, column?.value)?.email }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div v-else-if="column.key === 'current_customer' && column.visible">
                                <div  class="flex items-center">
                                            <span v-if="row?.F !== ''" class="inline-flex min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">
                                                <span class="text-sm font-medium leading-none text-white">{{ row?.name_prefix }}</span>
                                             </span>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900">{{ row?.full_name || row?.business_name }}<span v-if="row?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{row?.business_name }}</span></div>
                                        <div class="text-gray-500">{{ row?.business_email ||  row?.email }}</div>
                                    </div>
                                </div>
                            </div> -->
                            <div v-else-if="(column.key === 'customer' || column.key === 'expensable' || column.key === 'work_order_customer') && column.visible">
                                <div v-if="getNestedValue(row, column?.value)" class="flex items-center">
                                    <span v-if="getNestedValue(row, column?.value)?.clientable?.image" class="inline-flex h-8 w-8 items-center justify-center rounded-full ">
                                        <img :src="getNestedValue(row, column?.value)?.clientable.image?.content" class="text-sm font-medium min-h-8 min-w-8 max-h-8 max-w-8 rounded-full leading-none text-white"/>
                                     </span>
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                        <span class="text-sm font-medium leading-none text-white">{{ getNestedValue(row, column?.value)?.clientable?.name_prefix }}</span>
                                    </span>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900 flex items-center">{{getNestedValue(row, column?.value).clientable?.full_name }}
                                            <span v-if="getNestedValue(row, column?.value)?.business" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{getNestedValue(row, column?.value)?.business?.name }}</span>
                                            <TruckIcon v-if="getNestedValue(row, column?.value)?.type == 'supplier'" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                        </div>
                                        <div class="text-gray-500">{{ getNestedValue(row, column?.value)?.clientable?.email }}</div>
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="(column.key === 'customer_without_clientable') && column.visible">
                                <div v-if="getNestedValue(row, column?.value)" class="flex items-center">
                                    <span v-if="getNestedValue(row, column?.value)?.image" class="inline-flex h-8 w-8 items-center justify-center rounded-full ">
                                        <img :src="getNestedValue(row, column?.value)?.image?.content" class="text-sm font-medium min-h-8 min-w-8 max-h-8 max-w-8 rounded-full leading-none text-white"/>
                                     </span>
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                        <span class="text-sm font-medium leading-none text-white">{{ getNestedValue(row, column?.value)?.name_prefix }}</span>
                                    </span>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900 flex items-center">{{getNestedValue(row, column?.value)?.full_name }}
                                            <span v-if="getNestedValue(row, column?.value)?.business" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{getNestedValue(row, column?.value)?.business?.name }}</span>
                                            <TruckIcon v-if="getNestedValue(row, column?.value)?.client?.type == 'supplier'" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                        </div>
                                        <div class="text-gray-500">{{ getNestedValue(row, column?.value)?.email }}</div>
                                    </div>
                                </div>
                            </div>

                            <div v-else-if="column.key === 'lead.client' || column.key === 'reference.lead.client' && column.visible">
                                <div  class="flex items-center">
                                    <span v-if="getNestedValue(row, column?.value)?.clientable?.name_prefix" class="inline-flex min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">
                                        <span class="text-sm font-medium leading-none text-white">{{ getNestedValue(row, column.key)?.clientable?.name_prefix }}</span>
                                       </span>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900 flex items-center">{{getNestedValue(row, column?.value)?.clientable?.full_name || '' }}
                                            <span v-if="getNestedValue(row, column?.value)?.business" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{getNestedValue(row, column?.value)?.business?.name }}</span>
                                            <TruckIcon v-if="getNestedValue(row, column?.value)?.type == 'supplier'" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                        </div>
                                        <div class="text-gray-500">{{ getNestedValue(row, column?.value)?.clientable?.email || '' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'clientable.email' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{ getNestedValue(row, column?.value) }}</span>
                            </div>
                            <div v-else-if="column.key === 'qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{ getNestedValue(row, column?.value) }}</span>
                            </div>
                            <div v-else-if="column.key === 'sale_payment_method' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{ (getNestedValue(row, column?.value)) || ''  }}</span>
                            </div>
                            <div v-else-if="column.key === 'length' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{ getNestedValue(row, column?.value).length }}</span>
                            </div>
                            <div v-else-if="column.key === 'ordered_qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{ calculateOrderedQty(row) }}</span>
                            </div>
                            <div v-else-if="column.key === 'received_qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2"> {{ calculateReceivedQty(row) }} / {{ calculateOrderedQty(row) }}</span>
                            </div>
                            <div v-else-if="column.key === 'item_or_service' && column.visible">
                                <template v-if="row[column.key]">
                                    <div class="text-gray-900 flex items-center">
                                        <div v-if="row[column.key]?.registry_breadcrumbs && row[column.key]?.registry_breadcrumbs?.length > 0" class="font-medium text-gray-800 inline-flex gap-1" v-for="(item,key) in row[column.key]?.registry_breadcrumbs">
                                            <span  class="mr-1 whitespace-nowrap"> {{ (item.name) }}  </span>
                                        </div>
                                        <div v-else class="font-medium text-gray-800">
                                            {{row[column.key]?.service?.name}}
                                        </div>
                                    </div>
                                    <div class="overflow-hidden text-sm text-ellipsis text-gray-500" v-if="row[column.key]?.serial_number" style="max-width: 220px;" >{{ row[column.key]?.serial_number }}</div>
<!--                                    <div class="text-gray-500 overflow-hidden text-ellipsis whitespace-nowrap" style="max-width: 220px;"> {{row?.dynamic_attributes?.assets['Note(s)']}}</div>-->
                                </template>
                            </div>
                            <div v-else-if="column.key === 'sale_badge_status' && column.visible">
                                <div
                                    :class="['rounded-md inline-block px-2 text-white py-1 text-xs font-medium ']"
                                    :style="{ backgroundColor: getNestedValue(row, column.value)?.status_group?.color }"
                                >
                                    {{ (getNestedValue(row, column.value)?.name) }}
                                </div>
                            </div>
                            <div v-else-if="column.key === 'register_action' && column.visible" >
                                <div class="whitespace-nowrap text-sm text-gray-500 flex items-center gap-1 " >
                                    <span>
                                        <ArrowUpCircleIcon  :class="[row.action ==='open' || row.action ==='charge' || row.action ==='payin'  || row.action ==='deposit' || row.action ==='pre_payment'  ? 'rotate-180' : ' ']" class="h-6 w-5 flex-none text-gray-400 sm:block" aria-hidden="true" /></span> <span >{{ (row.action === 'pre_payment' ? 'Pre Payment' : row.action) }}</span> </div>
                            </div>
                            <div v-else-if="column.key === 'inventory_badge_status'   && row.type !== 'service' && column.visible">
                                <div v-if="!$equal(row.inventory_type, 'matrix')" :class="[statusClass(getCurrentBranchInventory(row?.inventory_item[0])?.status), 'rounded-md inline-block px-2 py-1 text-xs font-medium ring-1 ring-inset' ]">{{ (getCurrentBranchInventory(row?.inventory_item[0])?.status) }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_in_stock' && row.type !== 'service' && column.visible">
                                <div v-if="!$equal(row.inventory_type, 'matrix')" class="whitespace-nowrap text-sm text-gray-500 flex items-center" >
                                    <div v-if="!$equal(row.inventory_type, 'matrix')" :class="[statusClass(getCurrentBranchInventory(row?.inventory_item[0])?.status), 'rounded-full ring-0 mr-1 h-2 w-2 inline-block  text-xs font-medium ' ]"></div>
                                    {{ getCurrentBranchInventory(row.inventory_item[0])?.in_stock_quantity ?? 0 }} {{row.inventory_unit?.name}}</div>
                            </div>

                            <div v-else-if="column.key === 'inventory_in_order' && row.type !== 'service' && column.visible">
                                <div v-if="!$equal(row.inventory_type, 'matrix')"  class="whitespace-nowrap text-sm text-gray-500" >{{ getCurrentBranchInventory(row.inventory_item[0])?.in_order_quantity ?? 0 }} {{row.inventory_unit?.name}}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_in_stock_need_to_order' && row.type !== 'service' && column.visible" class="flex items-center">
                                <div v-if="!$equal(row.inventory_type, 'matrix')" :class="[statusClass(getCurrentBranchInventory(row?.inventory_item[0])?.status), 'rounded-full ring-0 mr-1 h-2 w-2 inline-block  text-xs font-medium ' ]"></div>
                                <div v-if="!$equal(row.inventory_type, 'matrix')"  class="whitespace-nowrap text-sm text-gray-500" > {{ calculateTotalToOrder(row.inventory_item[0])?.in_stock_quantity ?? 0 }} {{row.inventory_unit?.name}}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_price' && column.visible">
                                <div v-if="!$equal(row.inventory_type, 'matrix')" class="whitespace-nowrap text-sm text-gray-500" > {{ $formatAmount(getCurrentBranchInventory(row.inventory_item[0])?.pricing_groups?.find((i)=> i.default)?.price ?? 0) }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_needed' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" >  {{ calculateTotalToOrder(row.inventory_item[0])?.needed ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_to_order' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" > {{ calculateTotalToOrder(row.inventory_item[0])?.toOrder ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_special_order' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" > {{ calculateTotalToOrder(row.inventory_item[0])?.specialOrderQty ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'need_to_order_vendor' && column.visible">
                                <div class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                    <select :value="row.vendor ? row.vendor.id : null" @change="updateVendorId($event, row)" name="vendor" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option :value="null">None</option>
                                        <option v-for="(vendor, key) in vendors" :key="key" :value="vendor.id">{{ (vendor.business_name) }}</option>
                                    </select>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'directories' && column.visible">
                                <div class="font-medium text-gray-900 inline-flex gap-1" v-for="(item,key) in row?.directories">
                                    <span class="mr-1"> {{ (item.name) }}  </span>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'asset_location' && column.visible">
                                    <div>
                                        <div v-if="row.fault_items" v-for="(reference, key, index) in row.fault_items" :key="key" class="mb-1">
                                            <span class="text-sm text-indigo-600 cursor-pointer font-semibold hover:text-indigo-500">{{ reference?.work_order?.uid }} </span> >
                                            <span class="rounded-md px-2 py-1 mx-1 text-xs ring-1 ring-inset ring-gray-400/20 text-white"
                                                  :style="{ backgroundColor: reference?.status?.status_group?.color }">
                                                    {{ (reference?.status?.name) }}
                                            </span>
                                            <span v-if="reference?.location_catalog">> </span>
                                            <span>{{ (reference.location_catalog?.name) ?? '' }}</span> <span v-if="index < row.fault_items.length - 1"> ></span>
                                        </div>
                                    </div>
                            </div>
                            <span v-else-if="column.key === 'description' && column.visible">
                                 <span v-if="typeof getNestedValue(row, column.key) === 'string'"   class="clamp-text">
                                        {{ getNestedValue(row, column.value).replace(/_/g, ' ') }}
                                </span>
                            </span>
                            <div v-else-if="column.key === 'red_text' && column.visible" class="text-sm font-semibold text-red-500">
                                <span v-if="typeof getNestedValue(row, column.key) === 'string'">
                                    {{ getNestedValue(row, column.key) }}
                                </span>
                               <span v-if="typeof getNestedValue(row, column.value) === 'number'">
                                  {{$formatAmount(getNestedValue(row, column.value))}}
                                </span>
                                <span v-else-if="typeof getNestedValue(row, column.value) === 'string'">
                                  {{getNestedValue(row, column.value)}}
                                </span>
                            </div>
                            <span v-else>
                                <p v-if="typeof getNestedValue(row, column.key) === 'string' && (column.capitalize === undefined || column.capitalize)"   class="truncate max-w-64">
                                        {{ (getNestedValue(row, column.key)).replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()) }}
                                </p>
                                <span v-else-if="typeof getNestedValue(row, column.key) === 'number'">
                                  {{$formatAmount(getNestedValue(row, column.key))}}
                                </span>
                                <span v-else>
                                    {{getNestedValue(row, column.key)}}
                                </span>
                            </span>

                        </td>
                    </template>
                    <td v-if="is_advance_search">
                        <button @click="onSelect(row)" type="button" class="inline-flex items-center rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-white">
                            Select
                        </button>
                    </td>

                </tr>
<!--                    this will use for matrix inventory (expended row)-->
                <tr v-if="expandedRows.has(rowIndex)" v-for="(item, itemIndex) in row.inventory_item" :key="`${rowIndex}-${itemIndex}`" class="border-b cursor-pointer border-gray-200 bg-gray-50">
                    <td v-if="is_side_checkbox" class="relative px-7 sm:w-12 sm:px-6"></td>
                    <td v-if="is_side_checkbox" class="relative px-7 sm:px-6"></td>
                    <template v-for="column in columns">
                        <td @click="!(column.key === 'status') ? handleRowClick(row) : null" v-if=" column.visible" :key="column.key" class="py-3 whitespace-nowrap pl-4 pr-3 text-sm text-gray-500 sm:pl-6">
                            <div v-if="(column.key === 'created_at' || column.key === 'expected_date' || column.key === 'ordered_date' || column.key === 'receive_date' ) && column.visible">
                                {{ $timeFormat( getNestedValue(row, column?.value) ?? getNestedValue(row, column.key) ) }}</div>
                            <div v-else-if="column.key === 'updated_at' && column.visible">
                                {{ formatDistanceToNow(parseISO(getNestedValue(row, column.key)), { addSuffix: true }) }}
                            </div>
                            <div v-else-if="column.key === 'badge_status' && column.visible">
                                <div :class="[statusClass(getNestedValue(row, column?.value)), 'rounded-md inline-block px-2 py-1 text-xs font-medium ring-1 ring-inset' ]">{{ ((getNestedValue(row, column?.value)) || '').replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()) }}</div>
                            </div>
                            <div v-else-if="column.key === 'image' && column.visible">
                                <div v-if="row.type === 'service' || getNestedValue(row, column?.value)?.type === 'service'" class="h-12 w-12 flex items-center">
                                    <WrenchIcon class="-ml-0.5 mr-1.5 h-8 w-8 text-gray-400" aria-hidden="true" />
                                </div>
                                <img v-else :src="row.inventory_item[itemIndex]?.image?.content ?? getNestedValue(row, column?.value)?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-12 w-12 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                     :class="[(row.inventory_item[itemIndex]?.image || getNestedValue(row, column?.value)?.image)? 'p-0 object-contain':'']"
                                />
                            </div>
                            <div v-else-if="column.key === 'inventory_name' && column.visible" class="">
                                <span v-if="row?.serialized  || getNestedValue(row, column?.value)?.serialized" class="inline-flex items-center rounded-md bg-gray-50 px-2 mr-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">SN</span>
                                <span class="font-medium text-gray-900">{{ (row?.name || getNestedValue(row, column?.value)?.name) }}</span>
                                <p v-if="(row.inventory_item && Array.isArray(row?.inventory_item) && row.inventory_item?.length > 0)" :class="['truncate text-xs text-gray-400']">
                                    {{ !(row?.inventory_item[itemIndex]?.sku || getNestedValue(row, column?.value)?.sku) ? '' : 'SKU: ' + (row?.inventory_item[itemIndex]?.sku || getNestedValue(row, column?.value)?.sku) }}
                                </p>
                                <div class="flex text-sm">
                                <template v-for="(attr,key) in item.attributes">
                                    <p v-if="key === 0" class="mt-1 text-gray-500">{{ (attr.value) }}</p>
                                    <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500"> {{ (attr.value) }}</p>
                                </template>
                                </div>
                            </div>
                            <div v-else-if="column.key === 'qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{getNestedValue(row, column?.value)}}</span>
                            </div>
                            <div v-else-if="column.key === 'ordered_qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2">{{calculateOrderedQty(row)}}</span>
                            </div>
                            <div v-else-if="column.key === 'received_qty' && column.visible">
                                <span class="text-gray-500  text-sm pl-2"> {{ calculateOrderedQty(row) }} / {{ calculateReceivedQty(row) }}</span>
                            </div>
                            <div v-else-if="column.key === 'inventory_badge_status'   && row.type !== 'service' && column.visible">
                                <div :class="[statusClass(getCurrentBranchInventory(row?.inventory_item[itemIndex])?.status), 'rounded-md inline-block px-2 py-1 text-xs font-medium ring-1 ring-inset' ]">{{ (getCurrentBranchInventory(row?.inventory_item[itemIndex])?.status) }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_in_stock' && row.type !== 'service' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500 flex items-center" >
                                    <div :class="[statusClass(getCurrentBranchInventory(row?.inventory_item[itemIndex])?.status), 'rounded-full inline-block mr-1 ring-0 w-2 h-2 text-xs font-medium ' ]"></div>
                                    {{ getCurrentBranchInventory(row.inventory_item[itemIndex])?.in_stock_quantity ?? 0 }} {{row.inventory_unit?.name}}</div>
                            </div>

                            <div v-else-if="column.key === 'inventory_in_order' && row.type !== 'service' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" >{{ getCurrentBranchInventory(row.inventory_item[itemIndex])?.in_order_quantity ?? 0 }} {{row.inventory_unit?.name}}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_in_stock_need_to_order' && row.type !== 'service' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" >{{ calculateTotalToOrder(row.inventory_item[itemIndex])?.in_stock_quantity ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_price' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" > {{ $formatAmount(getCurrentBranchInventory(row.inventory_item[itemIndex])?.pricing_groups?.find((item)=> item.default)?.price ?? 0) }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_needed' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" >  {{ calculateTotalToOrder(row.inventory_item[itemIndex])?.needed ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_to_order' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" > {{ calculateTotalToOrder(row.inventory_item[itemIndex])?.toOrder ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'inventory_special_order' && column.visible">
                                <div  class="whitespace-nowrap text-sm text-gray-500" > {{ calculateTotalToOrder(row.inventory_item[itemIndex])?.specialOrderQty ?? 0 }}</div>
                            </div>
                            <div v-else-if="column.key === 'need_to_order_vendor' && column.visible">
                                <div class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                    <select :value="row.vendor ? row.vendor.id : null" @change="updateVendorId($event, row)" name="vendor" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option :value="null">None</option>
                                        <option v-for="(vendor, key) in vendors" :key="key" :value="vendor.id">{{ (vendor.business_name) }}</option>
                                    </select>
                                </div>
                            </div>
                            <div v-else>
                                <span v-if="typeof getNestedValue(row, column.key) === 'string'">
                                        {{ (getNestedValue(row, column.key)) }}
                                </span>
                                <span v-else-if="typeof getNestedValue(row, column.key) === 'number'">
                                  {{$formatAmount(getNestedValue(row, column.key))}}
                                </span>
                                <span v-else>
                                    {{getNestedValue(row, column.key)}}
                                </span>
                            </div>

                        </td>
                    </template>
                    <td v-if="is_advance_search">
                        <button @click="onSelectMatrixChild(row,itemIndex)" type="button" class="inline-flex  items-center rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-white">
                            Select
                        </button>
                    </td>
                </tr>
                </template>
                </tbody>
            </table>
        </div>
      <div class="text-center w-full border-t  border-gray-300">
        <div v-if="data.length > 0 && !isLoading">
            <div>
                <div class="flex items-center rounded-b-md justify-between bg-white px-4 py-3 sm:px-6 w-full">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <a href="#" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>
                        <a href="#" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Showing
                                {{ ' ' }}
                                <span class="font-medium">{{ meta?.from }}</span>
                                {{ ' ' }}
                                to
                                {{ ' ' }}
                                <span class="font-medium">{{ meta?.to }}</span>
                                {{ ' ' }}
                                of
                                {{ ' ' }}
                                <span class="font-medium">{{ meta?.total }}</span>
                                {{ ' ' }}
                                results
                            </p>
                        </div>
                        <div class="flex items-center gap-x-4">
                            <div class="flex items-center">
                                <label class="whitespace-nowrap pr-2 text-sm font-medium text-gray-700">Per Page</label>
                                <select name="perPage" v-model="perPage" @change="handleUpdateFiltersORDateRangeOrPerPageOrSearchText" class="block  rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6" style="padding-right: 2.0rem">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                <template v-for="(link, index) of meta?.links">
                                    <a v-if="link.label.toLowerCase().includes('previous')" :disabled="!link.url" :class="[!link.url ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                        <span class="sr-only">Previous</span>
                                        <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                                    </a>
                                    <a v-else-if="link.label.toLowerCase().includes('next')" :disabled="!link.url" :class="[!link.url ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                        <span class="sr-only">Next</span>
                                        <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                                    </a>
                                    <a v-else
                                       :disabled="!link.url"
                                       v-html="link.label"
                                       href="#"
                                       @click="getPage(link)"
                                       :class="[ link.active ? 'relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                                                        : 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0']">
                                    </a>
                                </template>

                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-if="data.length === 0 && !isLoading" class="text-center py-14">
        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
        <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
        <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>
    </div>
    <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
        <Loader :isLoading="isLoading" />
    </div>
    </div>
    <inventory-quickview :open="showQuickview" :inventory="selectedQuickviewInventory" @applyInventoryItem="applyInventoryItem" @close="closeQuickView"></inventory-quickview>
</template>


<script setup>
import {ref, computed, watch, reactive,onMounted, shallowRef} from 'vue';
import { ChevronDownIcon,ChevronLeftIcon, ChevronRightIcon,ViewColumnsIcon,ChevronUpDownIcon, ChevronUpIcon, FunnelIcon as FunnelSolidIcon, StarIcon as StarSolidIcon } from '@heroicons/vue/20/solid';
import { MagnifyingGlassIcon, FunnelIcon, AdjustmentsHorizontalIcon,HeartIcon, StarIcon} from '@heroicons/vue/24/outline';
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
import { VueDraggableNext as Draggable } from "vue-draggable-next";
import {
    Listbox, ListboxButton, ListboxLabel, ListboxOption,
    ListboxOptions,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    Popover,
    PopoverButton,
    PopoverPanel
} from '@headlessui/vue';
import {EyeIcon, EyeSlashIcon,} from "@heroicons/vue/24/outline";
import Loader from "./Loader.vue";
import DateRangePicker from "./DateRangePicker.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import ValidatedInput from "./form/inputs/ValidatedInput.vue";
import { ArrowUpCircleIcon,
    CheckIcon,
    ChevronDoubleUpIcon,
    EllipsisVerticalIcon, ExclamationTriangleIcon
} from "@heroicons/vue/20/solid/index.js";
import {
    BookmarkIcon,
    DocumentIcon,
    ChartBarIcon,
    ListBulletIcon,
    ClockIcon,
    TagIcon,
    UserIcon,
    ArchiveBoxIcon,
    PencilIcon,
    CheckCircleIcon,
    TruckIcon,
    WrenchIcon, NoSymbolIcon
} from "@heroicons/vue/24/outline/index.js";
import { formatDistanceToNow, parseISO} from "date-fns";
import {useVuelidate} from "@vuelidate/core";
import { helpers, required} from "@vuelidate/validators";
import store from "../../store/index.js";
import InventoryQuickview from "./InventoryQuickview.vue";
import { State } from 'country-state-city';
const emit = defineEmits(['updateFiltersORDateRangeOrPerPageOrSearchText','updateColumns', 'updatePage','navigate', 'updateStatus','updateDateAndSearchTextAndPerPage', 'selectedItems']);
const props = defineProps({
    key: {
        type: String,
        default: 'table'
    },
    data: Array,
    columns: Array,
    perPage: Number,
    isLoading: Boolean,
    meta: Object,
    filters: Array,
    favouritesFilters:Array,
    statusGroups: Array,
    vendors: {
        type:Array,
        default: []
    },
    bulk_action_menus: {
        type:Array,
        default: []
    },
    is_advance_search:{
        type: Boolean,
        default: false
    },
    is_need_to_order:{
        type: Boolean,
        default: false
    },
    is_task:{
        type: Boolean,
        default: false
    },
    is_side_checkbox:{
        type: Boolean,
        default: false
    },
    default_date_preset:{
        // type: String,
        default: 'custom'
    },
    is_date_range_visible:{
        type: Boolean,
        default: true
    },
    is_month_picker_visible:{
        type: Boolean,
        default: false
    }
});
const icons = [
    { name: 'adjustments-horizontal', component: AdjustmentsHorizontalIcon },
    { name: 'star', component: StarIcon },
    { name: 'heart', component: HeartIcon },
    { name: 'bookmark', component: BookmarkIcon },
    { name: 'document', component: DocumentIcon },
    { name: 'chart-bar', component: ChartBarIcon },
    { name: 'list-bullet', component: ListBulletIcon },
    { name: 'clock', component: ClockIcon },
    { name: 'tag', component: TagIcon },
    { name: 'user', component: UserIcon },
    { name: 'archive-box', component: ArchiveBoxIcon },
    { name: 'pencil', component: PencilIcon },
    { name: 'check-circle', component: CheckCircleIcon },
    { name: 'truck', component: TruckIcon }
];
const expandedRows = ref(new Set());
const saveAsButton = ref();
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(props.perPage);
const validation_errors = ref({});
const temporaryColumns = ref({});
const showQuickview = ref(false)
const selectedQuickviewInventory = ref(null);
const localFavouritesFilters = ref(props.favouritesFilters);
let typingTimer;
const typingDelay = 500;
const activeFavouriteFilter = ref({});
const totalActiveFilters = computed(() => {
    return props.filters.reduce((count, filter) => {
        return count + filter.options.filter(option => option.checked).length;
    }, 0);
});
const selected = ref([])
const selectedItems = ref([])
const indeterminate = computed(() => selected.value.length > 0 && selected.value.length < sortedData.value.length)
const current_branch = computed( () => store.state.app.current_branch)

// --------------------------------------------------------------------Columns------------------------------------------------------------------------------------


watch(() => props.columns, (newColumns) => {
        tableColumns.value = JSON.parse(JSON.stringify(newColumns)).map((column) => ({
            ...column,
            sorted: column.sorted || "not",
        }));
    },
    { deep: true }
);
const tableColumns = ref(
    JSON.parse(JSON.stringify(props.columns))?.map((column) => ({
        ...column,
        sorted: column.sorted || "not",
    }))
);

const getTempVisibility = (columnKey) => {
    const column = tableColumns.value.find(col => col.key === columnKey);
    if (temporaryColumns.value[columnKey] !== undefined) {
        return temporaryColumns.value[columnKey];
    } else {
        return column?.visible;
    }
};

const toggleVisibility = (columnKey) => {
    if (temporaryColumns.value[columnKey] === undefined) {
        const column = tableColumns.value.find(col => col.key === columnKey);
        temporaryColumns.value[columnKey] = column.visible;
    }
    temporaryColumns.value[columnKey] = !temporaryColumns.value[columnKey];
};

const saveColumns = () => {
    store.state.app.loading = true
    tableColumns.value.forEach(column => {
        if (temporaryColumns.value[column.key] !== undefined) {
            column.visible = temporaryColumns.value[column.key];
        }
    });
    emit('updateColumns', tableColumns.value);
    setTimeout(()=>{
        store.state.app.loading = false
    },1000)

};

// ------------------------------------------------------------------------End Columns--------------------------------------------------------------------------------------------

watch(() => props.favouritesFilters, (newFilters) => {
        localFavouritesFilters.value = newFilters;
    },{ deep: true }
);
function handleDragEnd(){
    emit('updateColumns', tableColumns.value);
}

watch(()=>store.state.app.business_branches,  (newVal)=>{
    // if we have branches filter and on page load this code will get the branches and on base of current branch it will get data --- to avoid multiple api calls
    if(newVal && props.filters.some((item)=>  item.id === 'branches') && props.filters.find((item)=>item.id === 'branches').options.some((i)=>i.checked)){
        handleApplyFilters()
    }
})
onMounted(()=>{
    // if we have branches filter then on mount this will get the data on the base of branch --- to avoid multiple api calls
    if(props.filters.some((item)=>  item.id === 'branches') && store.state.app.business_branches.length > 0 && (!props.default_date_preset || props.default_date_preset ===  'custom') ){
        handleApplyFilters()
    }else if(props.default_date_preset){
        handleActiveFilters()
    }
});
watch([searchText], () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
   handleUpdateFiltersORDateRangeOrPerPageOrSearchText()
    }, typingDelay);

}, { deep: true });
watch([dateRange], () => {
   handleUpdateFiltersORDateRangeOrPerPageOrSearchText()
}, { deep: true });
watch([searchText,dateRange,perPage],()=>{
   emit('updateDateAndSearchTextAndPerPage', {searchText: searchText.value, dateRange:dateRange.value, perPage: perPage.value})
})
watch(()=>props.default_date_preset, (newVal)=>{
    if(props.is_month_picker_visible){
        dateRange.value = props.default_date_preset
    }
});

function initialValues(){
    return {
        name:'',
        icon: null,
        filters: []
    }
}
const model = reactive(initialValues());
const rules = computed (() => ({
        name: {
            required: helpers.withMessage('Name is required', required),
            // minLength: helpers.withMessage('Name must be at least 2 characters', minLength(2)),
            // maxLength: helpers.withMessage('Name must be less than 12 characters', maxLength(12)),
        },
        icon: {required: helpers.withMessage('Icon is required', required)},
    })
);
const v$ = useVuelidate(rules, model);
const drag = ref(false);
function calculateOrderedQty(order){
    return order?.purchase_order_item?.reduce((acc, item)=>{
        return acc + item.order_qty;
    },0)
}
function calculateReceivedQty(order){
    return order?.purchase_order_item?.reduce((acc, item)=>{
        return acc + item.received_qty;
    },0)
}
function getNestedValue(obj, key) {
    if (!key || key === '' || !obj) return obj ?? '';
    const keysList = key.split('|');
    for (let i = 0; i < keysList.length; i++) {
        const keyPart = keysList[i].trim();
        const keys = keyPart.replace(/\[(\w+)\]/g, '.$1').split('.');
        const value = keys.reduce((o, k) => (o && o[k] !== undefined ? o[k] : null), obj);
        if (value !== null) {
            return value;
        }
    }
    return '';
}

const sortedData = computed(() => {
    const sorted = props.data || [];
    const activeSortColumn = tableColumns.value.find(
        (col) => col.sorted !== "not"
    );
    if (activeSortColumn) {
        sorted.sort((a, b) => {
            // const valA = getNestedValue(a, activeSortColumn.sort_on);
            // const valB = getNestedValue(b, activeSortColumn.sort_on);
            const valA = a?.inventory_item ? getNestedValue(a, activeSortColumn.sort_on) !== '' ? getNestedValue(a, activeSortColumn.sort_on) :  getCurrentBranchInventory(a?.inventory_item[0])?.[activeSortColumn.sort_on] : getNestedValue(a, activeSortColumn.sort_on);
            const valB =  b?.inventory_item ? getNestedValue(b, activeSortColumn.sort_on) !== '' ? getNestedValue(b, activeSortColumn.sort_on) : getCurrentBranchInventory(b?.inventory_item[0])?.[activeSortColumn.sort_on] : getNestedValue(b, activeSortColumn.sort_on);

            const valANormalized = valA !== undefined && valA !== null ? valA : '';
            const valBNormalized = valB !== undefined && valB !== null ? valB : '';

            if (activeSortColumn.sorted === "asc") {
                return valANormalized > valBNormalized ? 1 : valANormalized < valBNormalized ? -1 : 0;
            } else if (activeSortColumn.sorted === "desc") {
                return valANormalized < valBNormalized ? 1 : valANormalized > valBNormalized ? -1 : 0;
            }
            return 0;
        });
    }else {
        sorted.sort((a, b) => {
            const valA = getNestedValue(a, 'created_at');
            const valB = getNestedValue(b, 'created_at');
            const valANormalized = valA !== undefined && valA !== null ? valA : '';
            const valBNormalized = valB !== undefined && valB !== null ? valB : '';
            return valANormalized < valBNormalized ? 1 : valANormalized > valBNormalized ? -1 : 0;
        });
    }

    return sorted;
});

const sortData = (columnKey) => {

    props.columns.forEach((col) => {
        if (col.key === columnKey) {
            if (col.sorted === "not") {
                col.sorted = "asc";
            } else if (col.sorted === "asc") {
                col.sorted = "desc";
            } else {
                col.sorted = "not";
            }
        } else {
            col.sorted = "not";
        }

    });
};

const handleRowClick = (row) => {
    emit('navigate', row);
}
watch(()=> props.data, (newVal) => {
    if (newVal.length > 0 && props.is_task && selectedItems.value.length > 0) {
        const completedIds = newVal
            .filter(item => item.completed)
            .map(item => String(item.id));

        selectedItems.value = selectedItems.value.filter(
            id => !completedIds.includes(id)
        );
    }
    selectedItems.value = [];
})

const activeFilters = ref([])
const handleApplyFilters = () => {
    handleActiveFilters()
   handleUpdateFiltersORDateRangeOrPerPageOrSearchText()
}
function handleActiveFilters(){
    const groups = {};
    activeFilters.value = props.filters.forEach(filter => {
        const activeValues = filter.options
            .filter(option => option.checked)
            .map(option => option.label);
        if (activeValues.length > 0) {
            groups[filter.name] = activeValues;
        }
    });
    activeFilters.value = groups;
}

const removeGroupFilter = (groupName) => {
    const filterGroup = props.filters.find(filter => filter.name === groupName);
    if (filterGroup) {
        filterGroup.options.forEach(option => {
            option.checked = false;
        });
    }
    activeFavouriteFilter.value = {};
    handleApplyFilters()
};


function resetFilters(){
let branchCheckedStates = null;
    const branchFilter = props.filters.find(filter => filter.id === 'branches');
    if (branchFilter) {
        const hasCheckedOptions = branchFilter.options.some(option => option.checked);
        if (hasCheckedOptions) {
            branchCheckedStates = branchFilter.options.map(option => ({
                value: option.value,
                checked: option.checked
            }));
        } else {

            branchCheckedStates = branchFilter.options.map(option => ({
                value: option.value,
                checked: option.value === current_branch.value?.id
            }));
        }
    }
    props.filters.forEach(filter => {
        filter.options.forEach(option => {
            option.checked = false;
        });
    });


    if (branchFilter && branchCheckedStates) {
        branchFilter.options.forEach(option => {
            const savedState = branchCheckedStates.find(state => state.value === option.value);
            if (savedState) {
                option.checked = savedState.checked;
            }
        });
    }

    activeFavouriteFilter.value = {};
    handleApplyFilters()
}

function clearAllFilters() {
    props.filters.forEach(filter => filter.options.forEach((option) => (option.checked = false)));
    activeFavouriteFilter.value = {};
    activeFilters.value = [];
    searchText.value = '';
    dateRange.value = [];
    perPage.value = props.perPage;
    handleApplyFilters();
}
function getIconComponent(iconName) {
    const icon = icons.find(icon => icon.name === iconName);
    return icon ? icon.component : null;
}
const saveFavouriteFilters = async () => {
    const result = await v$.value.$validate();
    if(result){
        const filters = props.filters;
        props.favouritesFilters.push({...model, filters: filters });
        activeFavouriteFilter.value = {}
        handleApplyFilters();
        activeFavouriteFilter.value = {...model, filters: filters };
        emit('updateColumns', tableColumns.value);
        v$.value.$reset();
        Object.assign(model,initialValues());
        saveAsButton.value.$el.click()
    }
}
const removeFavouriteFilter = (filter, index) => {
    props.favouritesFilters.splice(index, 1);
    emit('updateColumns', tableColumns.value);
}


const activateFavouriteFilter = (section) => {
  if (activeFavouriteFilter.value?.name === section.name) {
    activeFavouriteFilter.value = {};
    resetFilters();
  } else {
    activeFavouriteFilter.value = section;
    props.filters.splice(0, props.filters.length, ...section.filters);
  }

  handleApplyFilters();
};


const menuPosition = ref({ up: false })

function checkMenuPosition(event) {
  const buttonEl = event.currentTarget
  const rect = buttonEl.getBoundingClientRect()
  const spaceBelow = window.innerHeight - rect.bottom
  const dropdownHeight = 200
  menuPosition.value.up = spaceBelow < dropdownHeight
}
let debounceTimeout;
function handleUpdateFiltersORDateRangeOrPerPageOrSearchText() {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        const obj = {
            searchText: searchText.value,
            dateRange: dateRange.value,
            filters: props.filters,
            perPage: perPage.value
        };
        emit('updateFiltersORDateRangeOrPerPageOrSearchText', obj);
    }, 100);
}
function getPage(link){
    if (!link.url || link.active){
        return;
    }
    emit('updatePage', {
        ...link,
        searchText: searchText.value,
        dateRange: dateRange.value,
        filters: props.filters,
        perPage: perPage.value
    })
}
const closeQuickView = () => {
    showQuickview.value = false;
}
const applyInventoryItem = (item) => {
    selected.value.push(item);
    onSelectAll();

}
const handleStatusChange = (newStatus, row) => {
    if (row.status !== newStatus) {
      emit('updateStatus', {
          status: newStatus,
          data: {...row}
      })
    }
}
function onSelect(item){
    if (item.inventory_type === 'matrix') {
        selectedQuickviewInventory.value = item;
        showQuickview.value = true;

    }else{
        selected.value.push(item);
        onSelectAll();
    }

}
function onSelectMatrixChild(item , index){
    if (item.inventory_type === 'matrix') {
        const newItem = {...item, inventory_item: [item.inventory_item[index]]}
        selected.value.push(newItem);
        onSelectAll();
    }

}
watch(selectedItems, (newVal) => {
    selected.value = selected.value.filter(item => newVal.includes(item.id));
})
function onSelectAll(actionMenuSelected){
    if(props.is_need_to_order){
        if(props.bulk_action_menus.length === 1){
            emit('selectedItems', selected.value);
        }else{
            emit('selectedItems', {action: actionMenuSelected, data:  selected.value});
        }
        selectedItems.value = []
        selected.value = []
        return
    }else{
        props.data.forEach(item => {
            if (selectedItems.value.includes(item.id) && !selected.value.some(i => i.id === item.id)) {
                selected.value.push(item);
            }
        });
        if(props.bulk_action_menus.length === 1){
            emit('selectedItems', selected.value);
        }else{
            emit('selectedItems', {action: actionMenuSelected, data:  selected.value});
        }

        return;
    }

}
const statusClass = (status) => {
    if ( status === 'ordered' || status === 'received') {
        return "bg-green-50 text-green-700 ring-green-600/20";
    } else if (status === 'in stock' ) {
        return "bg-green-600";
    } else if (status === 'closed' || status === 'cancelled' || status ===  'un paid' ) {
        return "bg-red-50 text-red-700 ring-red-600/20";
    }else if (status === 'out of stock'  ) {
        return "bg-red-600";
    } else if (status === 'low stock') {
        return "bg-yellow-600";
    } else if (status === 'paid') {
        return "text-green-700 bg-green-50 ring-green-600/20";
    } else if (status === 'unpaid') {
        return "text-gray-700 bg-gray-50 ring-gray-600/20";
    } else if (status === 'completed') {
        return 'text-green-700 bg-green-50 ring-green-600/20';
    } else if (status === 'closed') {
        return 'text-green-700 bg-green-50 ring-green-600/20';
    }else if (status === 'overdue') {
        return 'text-red-700 bg-red-50 ring-red-600/20';
    } else if (status === 'pending' || status === 'upcoming') {
        return 'text-yellow-700 bg-yellow-50 ring-yellow-600/20';
    } else if (status === 'draft') {
        return 'text-gray-700 bg-gray-50 ring-gray-600/20';
    } else if (status === 'invoiced') {
        return 'text-blue-700 bg-blue-50 ring-blue-600/20';
    } else if (status === 'paid') {
        return 'text-yellow-700 bg-yellow-50 ring-yellow-600/20';
    } else if (status === 'Closed' ) {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20";
    } else if ( status === 'Draft') {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20"
    } else if (status === 'Ordered') {
        return "text-white bg-[#3B82F6] ring-[#3B82F6]/20";
    }else if (status === 'Partially Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Pending') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    } else if (status === 'Cancelled') {
        return "text-white bg-[#EF4444] ring-[#EF4444]/20";
    } else if (status === 'In RMA') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    }else if (status === 'not_paid') {
        return 'text-white bg-[#EF4444] ring-[#EF4444]/20'
    }else if (status === 'paid') {
        return 'text-white bg-[#10B981] ring-[#10B981]/20'
    }
    else {
        return "bg-gray-50 text-gray-700 ring-gray-600/20";
    }
};
let employees = computed(() => store.state.users.data)
const payment = (workorder) => {
    let payments = workorder.payments || []
    const balances = workorder?.balances || [];
    const totalBalance = balances.reduce((acc, balance) => acc + balance.amount, 0);
    const totalQuote = parseFloat(workorder?.quote?.total || 0);
    if (payments.length === 0) {
        return {
            'paid': 0.0,
            'balance': totalQuote
        }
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

    const balance =  (totalQuote - total_payment - deposit).toFixed(2) ;

    return {
        deposit,
        paid: total_payment + deposit,
        balance,
        refund,
        totalBalance
    };
}

function getCurrentBranchInventory(item){
    return item?.branch_inventory;
}
function updateVendorId(event, item) {
    const selectedId = event.target.value;
    if(selectedId === 'None' && item?.id){
        selectedItems.value = selectedItems.value.filter((id)=> id !== item?.id)
    }
    if (selectedId === 'None') item.vendor = null;
    else   item.vendor = {id: selectedId};
}

function calculateTotalToOrder(item) {
    if (!item || !current_branch.value) return { in_stock_quantity: 0, needed: 0, specialOrderQty: 0, toOrder: 0 };

    // Find the inventory for the current branch, defaulting to an object with default values if not found.
    const branchInventory = item.branch_inventory || {};
    const { in_stock_quantity = 0, level = 0 } = branchInventory;

    // Calculate the quantity needed.
    const needed = in_stock_quantity < level ? level - in_stock_quantity : 0;


    // Calculate the special order quantity.
    const specialOrderQty = item.special_orders ? item.special_orders.reduce((total, order) => total + order.qty, 0) : 0;

    const toOrder =  needed + specialOrderQty;

    // Return an object with each quantity.
    return {
        in_stock_quantity,
        needed,
        specialOrderQty,
        toOrder,
    };
}

const expandInventoryRow = (inventoryItem, rowIndex) => {
    if (expandedRows.value.has(rowIndex)) {
        expandedRows.value.delete(rowIndex); // Collapse row
    } else {
        expandedRows.value.add(rowIndex); // Expand row
    }
    expandedRows.value = new Set(expandedRows.value);
}

</script>
