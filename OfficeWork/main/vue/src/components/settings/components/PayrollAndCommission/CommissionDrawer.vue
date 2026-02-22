<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">{{ type === 'basic' ? 'Basic Commission Rule' : 'Product/Service Commission Rule' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Create a rule-based commission with simple conditions </p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="close">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Rule Preview -->
                                        <div v-if="rulePreview" class="bg-indigo-50 border-l-4 border-indigo-500 px-6 py-4 mx-6 mt-6 rounded-r-lg">
                                            <p class="text-sm font-medium text-indigo-900">{{ rulePreview }}</p>
                                        </div>

                                        <div class="space-y-8 px-6 py-8 ">
                                            <!-- When this happens (Trigger) -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4  transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">1</span>
                                                    <h3 class="text-base font-semibold text-gray-900">When</h3>
                                                </div>
                                                
                                                <div class="space-y-4 pl-10">
                                                    <!-- Entity Selection (First) -->
                                                    <div>
                                                        <Listbox as="div" v-model="model.metadata.entity">
                                                            <ListboxLabel class="block text-sm font-medium text-gray-700 mb-2">Entity <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative">
                                                                <ListboxButton @click="handleClickEntityInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata.entity?.replace('_', ' ') || 'Select entity...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" v-for="(entity, key) in allEntities" :key="key" :value="entity" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ entity?.replace('_', ' ') }}</span>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.entity" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.entity.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Event Selection (Second) -->
                                                    <div v-if="model.metadata.entity && model.metadata.entity !== 'inventory' && model.metadata.entity !== 'inventory_category'">
                                                        <Listbox as="div" v-model="model.metadata.event">
                                                            <ListboxLabel class="block text-sm font-medium text-gray-700 mb-2">Event <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative">
                                                                <ListboxButton @click="handleClickEventInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata.event || 'Select an event...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption v-if="!eventsLoader" as="template" v-for="(type, key) in allowedEventsForSelectedEntity" :key="key" :value="type.description" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ type.description }}</span>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                        <ListboxOption v-if="eventsLoader" as="template" class="py-6">
                                                                            <Loader :isLoading="eventsLoader"/>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.event" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.event.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Status Selection (Third, appears after event) -->
                                                    <div v-if="statusInputVisible">
                                                        <Listbox as="div" v-model="model.metadata.status">
                                                            <ListboxLabel class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative">
                                                                <ListboxButton @click="handleClickStatusInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata?.status?.name || 'Select status...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <li v-for="(group, key) in workorderStatusGroups" :key="key">
                                                                            <h2 class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                {{ group.name }}
                                                                            </h2>
                                                                            <ul class="text-sm text-gray-800">
                                                                                <ListboxOption as="template" v-for="(s, key) in group.statuses" :key="key" :value="s" v-slot="{ active, selected }">
                                                                                    <li :value="s.id" :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'cursor-default select-none py-2 pl-3 pr-9']">
                                                                                        <div class="flex flex-col">
                                                                                            <div class="flex justify-between items-center">
                                                                                                <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ s.name }}</span>
                                                                                                <span v-if="s.name === model.metadata?.status?.name" :class="[active ? 'text-white' : 'text-indigo-600']">
                                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                </ListboxOption>
                                                                            </ul>
                                                                        </li>
                                                                        <ListboxOption v-if="statusLoader" as="template" class="py-6">
                                                                            <Loader :isLoading="statusLoader"/>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.status" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.status.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Inventory Item Selection -->
                                                    <div v-if="inventoryInputVisible" class="space-y-3">
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">Inventory <span class="text-red-500">*</span></label>
                                                            <InventoryComponent
                                                                :add_miscellaneous="false"
                                                                @selectItem="handleInventorySelect"
                                                            />
                                                        </div>
                                                        <div v-if="model.metadata.inventory" class="flex items-center gap-3 rounded-lg border border-gray-200 p-4">
                                                            <div class="flex h-12 w-12 items-center justify-center rounded-md">
                                                                <template v-if="model.metadata.inventory.type === 'service'">
                                                                    <WrenchIcon class="h-12 w-12 text-gray-400" />
                                                                </template>
                                                                <template v-else>
                                                                    <img
                                                                        :src="model.metadata.inventory.image?.content ?? placeholderInventoryLogo"
                                                                        alt="Selected inventory image"
                                                                        class="h-12 w-12 rounded-md"
                                                                        :class="[model.metadata.inventory.image?.content ? 'object-cover' : 'object-contain']"
                                                                    />
                                                                </template>
                                                            </div>
                                                            <div class="min-w-0 flex-1">
                                                                <p class="text-sm font-semibold text-gray-900 truncate">
                                                                    {{ model.metadata.inventory.name }}
                                                                </p>
                                                                <p v-if="model.metadata.inventory.sku" class="text-xs text-gray-600">
                                                                    SKU: {{ model.metadata.inventory.sku }}
                                                                </p>
                                                                <p class="text-xs text-gray-500 capitalize">
                                                                    {{ model.metadata.inventory.type }}
                                                                </p>
                                                            </div>
                                                            <button type="button" @click="clearInventorySelection" class="text-gray-900 h-5 w-5 cursor-pointer">
                                                                <TrashIcon class="h-5 w-5" />
                                                            </button>
                                                        </div>
                                                        <p v-for="error in validation_errors.inventory" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.inventory_id.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Inventory Category Selection -->
                                                    <div v-if="inventoryCategoryInputVisible">
                                                        <Listbox as="div" v-model="model.metadata.inventory_category">
                                                            <ListboxLabel class="block text-sm font-medium text-gray-700 mb-2">Inventory Category <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative">
                                                                <ListboxButton @click="loadInventoryCategories" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata.inventory_category?.name || 'Select category...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <div v-if="inventoryCategoriesLoading" class="py-4 px-3">
                                                                            <Loader :isLoading="inventoryCategoriesLoading" />
                                                                        </div>
                                                                        <template v-else>
                                                                            <ListboxOption as="template" v-for="category in processedInventoryCategories" :key="category.id" :value="category" v-slot="{ active, selected }">
                                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ category.name }}</span>
                                                                                    <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                    </span>
                                                                                </li>
                                                                            </ListboxOption>
                                                                        </template>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.inventory_category" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.inventory_category.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Only if... (Conditions) -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4  transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">2</span>
                                                    <h3 class="text-base font-semibold text-gray-900">Condition(s)</h3>
                                                </div>

                                                <div class="space-y-4 pl-10">
                                                    <!-- Existing employee condition -->
                                                    <div v-if="employeeInputVisible">
                                                        <Listbox as="div" v-model="model.metadata.assigned_user_id">
                                                            <ListboxLabel class="block text-sm font-medium text-gray-700 mb-2">Assigned To <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative">
                                                                <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{
                                                                        employees.find((emp)=>emp.id === model.metadata?.assigned_user_id)?.full_name || 'Select employee...'
                                                                    }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" v-for="(employee, key) in employees" :key="key" :value="employee.id" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <div class="flex items-center gap-2">
                                                                                    <img v-if="employee?.image?.content" :src="employee?.image?.content" alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                    <span v-if="!employee?.image?.content" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                        <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                    </span>
                                                                                    <div>
                                                                                        <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                            {{employee.full_name}}
                                                                                        </span>
                                                                                        <p class="text-xs text-gray-600 group-hover:text-white" :class="[active ? 'text-white': '']" aria-hidden="true">{{ employee?.role?.name}}</p>
                                                                                    </div>
                                                                                </div>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="(error, index) in v$.metadata.assigned_user_id.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Dynamic Conditions Builder -->
                                                    <div class="space-y-3">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <label class="block text-sm font-medium leading-6 text-gray-900">If</label>
                                                            <div class="flex gap-2">
                                                                <button type="button" @click="conditionType = 'amount'" :class="[conditionType === 'amount' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-900', 'rounded-md px-3 py-2 text-sm font-semibold shadow-sm ring-1 ring-inset hover:bg-indigo-500  hover:text-white', conditionType === 'amount' ? 'ring-indigo-600' : 'ring-gray-300 hover:bg-gray-50']">
                                                                    Total
                                                                </button>
                                                                <button type="button" @click="conditionType = 'profit'" :class="[conditionType === 'profit' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-900', 'rounded-md px-3 py-2 text-sm font-semibold shadow-sm ring-1 ring-inset hover:bg-indigo-500 hover:text-white', conditionType === 'profit' ? 'ring-indigo-600' : 'ring-gray-300 hover:bg-gray-50']">
                                                                    Profit
                                                                </button>
                                                            </div>
                                                            <label class="block text-sm font-medium leading-6 text-gray-900">is</label>
                                                        </div>

                                                        <!-- Condition Rows -->
                                                        <div class="space-y-2 border border-gray-200 rounded-lg p-4 bg-gray-50">
                                                            <div v-for="(condition, index) in conditions" :key="index" class="flex items-center gap-3 bg-white p-3 rounded-lg border border-gray-200">
                                                                <!-- Operator -->
                                                                <select v-model="condition.operator" class="w-20 rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value=">=">≥</option>
                                                                    <option value="<=">≤</option>
                                                                    <option value="=">=</option>
                                                                    <option value=">">></option>
                                                                    <option value="<"><</option>
                                                                </select>

                                                                <!-- Value -->
                                                                <input type="number" v-model="condition.value" class="w-32 block rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="0" />
                                                                
                                                                <span class="text-sm text-gray-600">{{ currency }}</span>

                                                                <!-- Remove button -->
                                                                <button v-if="conditions.length > 1" type="button" @click="removeCondition(index)" v-tooltip="'Remove'" class="ml-auto">
                                                                    <XMarkIcon class="h-5 w-5 ml-2 text-red-500 font-bold" aria-hidden="true" />
                                                                </button>
                                                            </div>

                                                            <!-- Add Condition Button -->
                                                            <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-2" @click="addCondition">+ Add term</button>
                                                        </div>
                                                    </div>

                                                    <div v-if="!employeeInputVisible && conditions.length === 0" class="text-center py-4">
                                                        <p class="text-sm text-gray-500 italic">No additional conditions required for this event</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Give commission as (Commission Type & Amount) -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4  transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">3</span>
                                                    <h3 class="text-base font-semibold text-gray-900">Pay commission as</h3>
                                                </div>

                                                <div class="space-y-4 pl-10">
                                                    <div>
                                                        <label for="amount" class="block text-sm font-medium leading-6 text-gray-900">Amount <span class="text-red-500">*</span></label>
                                                        <div class="relative mt-2 rounded-md shadow-sm">
                                                            <div class="absolute inset-y-0 left-0 flex items-center">
                                                                <select name="type" v-model="model.type" class="h-full w-16 rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
                                                                    <option value="$">$</option>
                                                                    <option value="%">%</option>
                                                                </select>
                                                            </div>
                                                            <input type="number" step="any" v-model="model.amount" class="block w-full rounded-md border-0 py-1.5 pl-16 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Enter amount" />
                                                        </div>
                                                        <p v-for="(error, index) in v$.amount.$errors" :key="index" class="mt-2 text-sm text-red-600">
                                                            {{ error.$message }}
                                                        </p>
                                                        <p v-for="error in validation_errors.amount" :key="error" class="mt-2 text-sm text-red-600">
                                                            {{ error }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Advanced Options (Expandable) -->
                                            <div class="bg-white rounded-lg space-y-4">
                                                <div>
                                                    <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Notes</label>
                                                    <div class="mt-2">
                                                        <textarea v-model="model.description" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Add notes about this commission rule..."></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 border-t border-gray-200 px-6 py-5 sm:px-8">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <button type="button" v-if="model.id" @click="deleteCommission" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                                    Delete
                                                </button>
                                            </div>
                                            <div class="flex justify-end space-x-3">
                                                <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="close">
                                                    Cancel
                                                </button>
                                                <button type="submit" @click="saveCommission" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                    Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, nextTick, reactive, ref, watch} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle, Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import {useVuelidate} from "@vuelidate/core";
import { helpers, required} from "@vuelidate/validators";
import Loader from "../../../reuseable/Loader.vue";
import {ChevronUpDownIcon, TrashIcon, WrenchIcon} from "@heroicons/vue/24/outline/index.js";
import {CheckIcon} from "@heroicons/vue/20/solid/index.js";
const props = defineProps(['open','selectedCommission', 'type']);
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import InventoryComponent from '../../../reuseable/InventoryComponent.vue';
const emit = defineEmits(['close'])
const events = computed(() => store.state.printDocument.events);
let employees = computed(()=> store.state.users.data)
const actions = computed(() => store.state.commission.actions)
const statusLoader = ref(false);
const statusInputVisible = ref(false);
const employeeInputVisible = ref(false);
const inventoryCategoriesLoading = ref(false);
const selectedInventoryItem = ref(null);
let workorderStatusGroups = ref([]);
const currency = computed(() => {
    const currencyValue = store.state.app.business_setting?.currency || '$';
    return currencyValue.split('-')[1] || '$';
});
const categories = computed(() => store.state.category.data);
const categoriesLoaded = ref(false);

function processCategories(categories, prefix = '') {
    if (!Array.isArray(categories)) {
        return [];
    }
    let result = [];
    categories.forEach((category) => {
        const namePath = prefix ? `${prefix} > ${category.name}` : category.name;
        result.push({
            id: category.id,
            name: namePath,
            type: category.type ?? null,
            original: category,
        });
        if (category.children && category.children.length > 0) {
            result = result.concat(processCategories(category.children, namePath));
        }
    });
    return result;
}

const processedInventoryCategories = computed(() => processCategories(categories.value));

function loadInventoryCategories() {
    if (inventoryCategoriesLoading.value) {
        return;
    }
    if (categoriesLoaded.value || (Array.isArray(categories.value) && categories.value.length > 0)) {
        categoriesLoaded.value = true;
        return;
    }
    inventoryCategoriesLoading.value = true;
    store.dispatch('category/getCategories')
        .then(() => {
            categoriesLoaded.value = true;
        })
        .catch(() => {
            categoriesLoaded.value = Array.isArray(categories.value) && categories.value.length > 0;
            store.dispatch('notification/showErrorNotification', { message: 'Error fetching categories' }, { root: true });
        })
        .finally(() => {
            inventoryCategoriesLoading.value = false;
        });
}

// Conditions Builder
const conditionType = ref('amount'); // 'amount' or 'profit'
const conditions = ref([
    { operator: '>=', value: 0 }
]);

// Add new condition
function addCondition() {
    conditions.value.push({ operator: '>=', value: 0 });
}

// Remove condition
function removeCondition(index) {
    if (conditions.value.length > 1) {
        conditions.value.splice(index, 1);
    }
}

function handleInventorySelect(payload) {
    const inventory = Array.isArray(payload) ? payload[0] : payload;
    if (!inventory) {
        return;
    }
    selectedInventoryItem.value = {
        id: inventory.id,
        name: inventory.name,
        sku: inventory.inventory_item?.[0]?.sku ?? null,
        type: inventory.type,
        image: inventory.image?.content ? { content: inventory.image.content } : null,
    };
    model.metadata.inventory = { ...selectedInventoryItem.value };
    model.metadata.inventory_id = selectedInventoryItem.value.id;
}

function clearInventorySelection() {
    selectedInventoryItem.value = null;
    model.metadata.inventory = null;
    model.metadata.inventory_id = null;
    validation_errors.value.inventory = [];
    if (v$.value?.metadata?.inventory_id) {
        v$.value.metadata.inventory_id.$reset();
    }
}

function initialStates() {
    return {
        id: null,
        amount: null,
        type: '$',
        cancel_when_deleted: false,
        description: null,
        commission_type: props.type ?? 'basic',
        metadata: {
            entity: null,
            event: null,
            status:null,
            assigned_user_id: null,
            condition_type: null,
            conditions: [],
            inventory: null,
            inventory_id: null,
            inventory_category: null
        }
    }
}

watch(() => props.type, (newVal) => {
    if (newVal) {
        model.commission_type = newVal;
    }
}, { immediate: true });
let model = reactive(initialStates());

const inventoryInputVisible = computed(() => model.metadata.entity === 'inventory');
const inventoryCategoryInputVisible = computed(() => model.metadata.entity === 'inventory_category');

// Rule Preview - generates a plain language sentence
const rulePreview = computed(() => {
    const parts = [];
    
    // Follow input order: Entity -> Event -> Status
    if (model.metadata.entity || model.metadata.event) {
        const entityText = model.metadata.entity
            ? model.metadata.entity.replace('_', ' ')
            : '';
        const eventText = model.metadata.event
            ? model.metadata.event.toLowerCase()
            : '';

        let whenPart = 'When';

        if (entityText) {
            whenPart += ` ${entityText}`;
        }

        if (eventText) {
            whenPart += ` ${eventText}`;
        }

        if (statusInputVisible.value && model.metadata.status?.name) {
            whenPart += ` "${model.metadata.status.name}"`;
        }
        if (inventoryInputVisible.value && model.metadata.inventory?.name) {
            whenPart += ` ${model.metadata.inventory.name}`;
        }
        if (inventoryCategoryInputVisible.value && model.metadata.inventory_category?.name) {
            whenPart += ` ${model.metadata.inventory_category.name}`;
        }

        parts.push(whenPart);
    }
    
    // Only if (additional conditions)
    const conditionParts = [];
    if (model.metadata.assigned_user_id) {
        const employee = employees.value.find(emp => emp.id === model.metadata.assigned_user_id);
        if (employee) {
            conditionParts.push(`assigned to ${employee.full_name}`);
        }
    }
    
    // Add dynamic conditions
    if (conditions.value.length > 0 && conditions.value[0].value !== null) {
        const condType = conditionType.value === 'amount' ? 'Total' : 'Profit';
        const condStrs = conditions.value
            .filter(c => {
                if (!c || c.value === null || c.value === undefined || c.value === '') {
                    return false;
                }
                const numericValue = Number(c.value);
                if (!Number.isNaN(numericValue) && numericValue === 0) {
                    return false;
                }
                return true;
            })
            .map(c => `${condType} ${c.operator} ${currency.value}${c.value}`);
        if (condStrs.length > 0) {
            conditionParts.push(...condStrs);
        }
    }
    
    if (conditionParts.length > 0) {
        parts.push(`and ${conditionParts.join(' and ')}`);
    }
    
    // Give commission
    if (model.amount) {
        if (model.type === '%') {
            parts.push(`give commission of ${model.amount}%`);
        } else {
            parts.push(`give commission of $${model.amount}`);
        }
    }
    
    return parts.length > 0 ? parts.join(', ') + '.' : null;
});

const rules = computed (() => ({
    amount: {required: helpers.withMessage('Amount is required', required)},
    metadata: {
        entity: { required: helpers.withMessage('Entity is required', required) },
        event: (!inventoryInputVisible.value && !inventoryCategoryInputVisible.value)
            ? { required: helpers.withMessage('Event is required', required) }
            : {},
        inventory_id: inventoryInputVisible.value
            ? { required: helpers.withMessage('Inventory selection is required', required) }
            : {},
        status: statusInputVisible.value
            ? { required: helpers.withMessage('Status is required', required) }
            : {},
        assigned_user_id: employeeInputVisible.value
            ? { required: helpers.withMessage('Assigned user is required', required) }
            : {},
        inventory_category: inventoryCategoryInputVisible.value
            ? { required: helpers.withMessage('Inventory category is required', required) }
            : {},
    }
    })
);
const v$ = useVuelidate(rules, model, { $stopPropagation: true });
const validation_errors = ref({})
const stopRestingValues = ref(false);
const close = () => {
    emit('close')
    Object.assign(model,initialStates())
    validation_errors.value = {}
    v$.value.$reset();
    // Reset conditions
    conditions.value = [{ operator: '>=', value: 0 }];
    conditionType.value = 'amount';
    selectedInventoryItem.value = null;
}
// Get all unique entities from events (backend already filtered by available_for=commission)
const allEntities = computed(() => {
    const entitiesSet = new Set();
    Object.values(events.value).forEach(event => {
        if (event.allowed_entities) {
            event.allowed_entities.forEach(entity => entitiesSet.add(entity));
        }
    });
    return Array.from(entitiesSet);
});

// Filter events based on selected entity (backend already filtered by available_for=commission)
const allowedEventsForSelectedEntity = computed(() => {
    if (!model.metadata.entity) return [];
    return Object.values(events.value).filter(event => 
        event.allowed_entities && 
        event.allowed_entities.includes(model.metadata.entity)
    );
});

watch(() => props.open, (newVal, oldVal) => {
   if(newVal){
       if(props.selectedCommission){
           // const {action, ...commissionWithoutAction } = props.selectedCommission;
           stopRestingValues.value = true;
           Object.assign(model, JSON.parse(JSON.stringify(props.selectedCommission)));
           
           // Load conditions if they exist
           if(model.metadata.conditions && model.metadata.conditions.length > 0) {
               conditions.value = JSON.parse(JSON.stringify(model.metadata.conditions));
           }
           if(model.metadata.condition_type) {
               conditionType.value = model.metadata.condition_type;
           }
           
           nextTick(()=>{
               if(model.metadata.status){
                   statusInputVisible.value = true;
               }else if(model.metadata.assigned_user_id){
                   employeeInputVisible.value = true;
               }
               if (model.metadata.inventory) {
                   selectedInventoryItem.value = { ...model.metadata.inventory };
                   model.metadata.inventory_id = model.metadata.inventory?.id ?? null;
               } else {
                   selectedInventoryItem.value = null;
                    model.metadata.inventory_id = null;
               }
               stopRestingValues.value = false;
           });

       }
    }
})

// Watch conditions and save to model
watch([conditions, conditionType], ([newConditions, newCondType]) => {
    model.metadata.conditions = JSON.parse(JSON.stringify(newConditions));
    model.metadata.condition_type = newCondType;
}, { deep: true });
// Watch entity changes - reset event and status when entity changes
watch(() => model.metadata.entity, (newVal) => {
    if (newVal && !stopRestingValues.value) {
        model.metadata.event = null;
        model.metadata.status = null;
        model.metadata.assigned_user_id = null;
        model.metadata.inventory = null;
        model.metadata.inventory_id = null;
        model.metadata.inventory_category = null;
        selectedInventoryItem.value = null;
        
        statusInputVisible.value = false;
        employeeInputVisible.value = false;
        
        validation_errors.value.event = [];
        validation_errors.value.status = [];
        validation_errors.value.inventory = [];
        validation_errors.value.inventory_category = [];
    }
    getStatues();
});

// Watch event changes - update visibility of status and employee inputs
watch(() => model.metadata.event, (newVal) => {
    const matchedEvent = Object.values(events.value).find(
        (event) => event.description === model.metadata.event
    );
    statusInputVisible.value = !!(matchedEvent && matchedEvent.inputs && matchedEvent.inputs.status);
    employeeInputVisible.value = !!(matchedEvent && matchedEvent.inputs && matchedEvent.inputs.assigned_user_id);
    
    if (!stopRestingValues.value) {
        model.metadata.status = null;
        model.metadata.assigned_user_id = null;
        
        validation_errors.value.status = [];
        validation_errors.value.entity = [];
        validation_errors.value.inventory_category = [];
    }
});
function handleClickEntityInput(){
    // Always fetch events when entity input is clicked to ensure fresh data
    getEvents()
}
function handleClickEventInput(){
    getEvents()
}

watch(() => store.state.statusGroup.data, (newVal, oldVal) => {
    workorderStatusGroups.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
})

watch(()=>model.metadata.status, (newVal)=>{
    if(newVal){
        validation_errors.value.status = []
    }
});
watch(()=>model.metadata.inventory, (newVal)=>{
    if(newVal){
        validation_errors.value.inventory = []
        model.metadata.inventory_id = newVal?.id ?? null;
    } else if (!stopRestingValues.value) {
        model.metadata.inventory_id = null;
        validation_errors.value.inventory = [];
    }
});
watch(()=>model.metadata.inventory_category, (newVal)=>{
    if(newVal){
        validation_errors.value.inventory_category = []
    }
});
watch(() => model.amount, () => {
    validation_errors.value.amount = [];
    if (v$.value?.amount?.$reset) {
        v$.value.amount.$reset();
    }
});
watch(inventoryInputVisible, (visible) => {
    if (!visible && !stopRestingValues.value) {
        clearInventorySelection();
        validation_errors.value.inventory = [];
    }
});
watch(inventoryCategoryInputVisible, (visible) => {
    if (visible) {
        loadInventoryCategories();
    } else if (!stopRestingValues.value) {
        model.metadata.inventory_category = null;
    }
});
const eventsLoader = ref(false);
function getEvents(){
    eventsLoader.value = true;
    store.dispatch('printDocument/getEvents', { 
        url: `/named-events?available_for=${props.type === 'basic' ? 'commission' : 'exceptional_commission'}`
    }).then(()=>{
    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    }).finally(() => {
        eventsLoader.value = false;
    });
}

function getStatues() {
    statusLoader.value = true
    const type = model.metadata.entity === 'lead' ? 'leads' : model.metadata.entity === 'quote' ? 'estimate' : model.metadata.entity;
    store.dispatch('statusGroup/get', {url: `/status-groups?groupable_type=${type}&is_visible=true`}).finally(() => {
        statusLoader.value = false
    })
}

async function saveCommission(){
    let result = false;
     result = await v$.value.$validate();
    result = !result ? (v$.value.$errors.length === 1 && v$.value.$errors[0].$property === 'name') : result;
    
    if(result){
        store.dispatch('commission/createORUpdate', model).then((res) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            validation_errors.value = {}
            close()
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
                if (errors['metadata.inventory'] || errors['metadata.inventory_id']) {
                    validation_errors.value.inventory = errors['metadata.inventory'] ?? errors['metadata.inventory_id'];
                }
                if (errors['metadata.inventory_category']) {
                    validation_errors.value.inventory_category = errors['metadata.inventory_category'];
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });
    }

}
function deleteCommission(){
    store.dispatch('commission/deleteCommission', model.id).then((res)=>{
        // emit('documentTypeCreated', res?.data?.data);
        close();
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true });
    })
}
</script>
