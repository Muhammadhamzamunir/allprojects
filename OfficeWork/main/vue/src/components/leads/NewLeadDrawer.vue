<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl"
                                      @submit.prevent="saveLead">
                                    <div class="flex-1">

                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ model.uid ? 'Lead ' + model.uid : 'Add Lead' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add lead details for ongoing or completed work orders.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="my-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6 px-6">
<!--                                            <div class="col-span-3">-->
<!--                                                <legend class="block text-sm font-medium leading-6 text-gray-900">Type-->
<!--                                                    <span class="text-red-600 text-[15px]">*</span>-->
<!--                                                </legend>-->
<!--                                                <div class="col-span-full flex gap-5 mt-2 w-full flex-wrap">-->
<!--                                                    <div class="flex items-center gap-x-3 " v-for="source in sources"-->
<!--                                                         :key="source">-->
<!--                                                        <input id="source" name="source" type="radio" :value="source"-->
<!--                                                               :id="source" v-model="model.source"-->
<!--                                                               class="h-4 w-4 border-gray-300 text-indigo-500 focus:ring-indigo-600" />-->
<!--                                                        <label for="source"-->
<!--                                                               class="block text-sm font-medium leading-6 text-gray-600">{{-->
<!--                                                                (source) }}</label>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <label for="source"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Source</label>
                                                <div class="mt-2">
                                                    <select  v-model="model.source" name="source"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option :value="source" v-for="source in sources">{{ (source) }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-span-3">
                                                <legend class="text-sm font-medium leading-6 text-gray-900">Status
                                                </legend>
                                                <div class="mt-2">
                                                    <Listbox as="div" v-model="model.status">

                                                        <ListboxLabel class="sr-only">Change published status
                                                        </ListboxLabel>
                                                        <div class="relative">
                                                            <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                                <div
                                                                    :style="{ backgroundColor: model.status.status_group.color }"
                                                                    class="inline-flex items-center gap-x-1.5 rounded-l-md  bg-indigo-600 px-3 py-1 text-white shadow-sm">
                                                                    <p class="text-xs font-semibold">{{
                                                                            (model.status.name) }}</p>
                                                                </div>
                                                                <ListboxButton
                                                                    :style="{ backgroundColor: model.status.status_group.color }"
                                                                    class="inline-flex items-center rounded-l-none rounded-r-md  bg-indigo-600 h-9 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50">
                                                                    <span class="sr-only">Change published status</span>
                                                                    <ChevronDownIcon class="h-5 w-5 text-white"
                                                                                     aria-hidden="true" />
                                                                </ListboxButton>
                                                            </div>
                                                            <transition
                                                                leave-active-class="transition ease-in duration-100"
                                                                leave-from-class="opacity-100"
                                                                leave-to-class="opacity-0">
                                                                <ListboxOptions
                                                                    class="absolute right-0 z-10  mt-2 w-48 origin-top-right divide-y divide-gray-200  rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                    <ListboxOptions
                                                                        class="absolute right-0 z-10 mt-2 w-72 origin-top-right divide-y divide-gray-200 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" style="max-height: 250px; overflow-y: auto;">
                                                                        <li v-for="(group, key) in statusGroups" :key="key">
                                                                            <h2 class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                {{ (group.name) }}
                                                                            </h2>
                                                                            <ul class="text-sm text-gray-800">
                                                                                <ListboxOption as="template" v-for="(s, key) in group.statuses" :key="key" :value="s" v-slot="{ active, selected }">
                                                                                    <li :class="[active ? 'bg-gray-200' : '', 'cursor-default select-none p-3 text-sm']">
                                                                                        <div class="flex flex-col">
                                                                                            <div class="flex justify-between">
                                                                                                <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20"  :style="{ backgroundColor: group.color }" >{{ (s.name) }}</span>
                                                                                                <span v-if="s.name === model.status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                            </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                </ListboxOption>
                                                                            </ul>
                                                                        </li>

                                                                    </ListboxOptions>
                                                                </ListboxOptions>
                                                            </transition>
                                                        </div>
                                                    </Listbox>

                                                </div>
                                            </div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <label for="employee"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Employee</label>
                                                <div class="mt-2">
                                                    <Listbox class="pr-2 pb-2" as="div" v-model="model.employee">
                                                        <div class="relative mt-2">
                                                            <ListboxButton
                                                                class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (model.employee?.full_name || 'none')
                                                                    }}</span>
                                                                <span
                                                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                            </ListboxButton>

                                                            <transition
                                                                leave-active-class="transition ease-in duration-100"
                                                                leave-from-class="opacity-100"
                                                                leave-to-class="opacity-0">
                                                                <ListboxOptions
                                                                    class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <ListboxOption as="template"
                                                                                   v-for="(employee, key) in employees" :key="key"
                                                                                   :value="employee" v-slot="{ active, selected }">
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
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label for="location"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Store
                                                    Location</label>
                                                <div class="mt-2">
                                                    <select v-model="model.business_branch_id" name="business_branch_id"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                        <option v-for="branch in branches" :key="branch.id"
                                                                :value="branch.id">
                                                            {{ branch.branch_name }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-6 sm:col-start-1">
                                                <label for="lead_comment"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Notes</label>
                                                <div class="mt-2">
                                                    <textarea v-model="model.lead_comment" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                                <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences
                                                    about Work or Inquiry.</p>
                                            </div>

                                            <div class="relative col-span-6">
                                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                    <div class="w-full border-t border-gray-300" />
                                                </div>
                                                <div class="relative flex justify-center">
                                                    <span class="bg-white px-2 text-sm text-gray-500"> Personal
                                                        Information</span>
                                                </div>
                                            </div>

                                            <div v-if="!model.id" class="col-span-6 sm:flex sm:items-center sm:justify-between">
                                               <ClientSearchDropDown @onSelect="selectCustomer" :filters="['customer', 'supplier']"/>
                                            </div>
                                            <div>
                                                 <label for="customer_type" class="block text-sm font-medium leading-6 text-gray-900">Client Type</label>
                                          <div class="mt-2 sm:col-span-full sm:col-start-1 space-y-6 sm:flex sm:items-center sm:space-y-0 sm:space-x-10">
                                                <div v-for="type in types" :key="type.id" class="flex items-center">
                                                <input v-model="model.client.type" :id="type.id" name="notification-method" type="radio" class="relative size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="type.id">
                                                <label :for="type.id" class="ml-3 text-sm/6 font-medium text-gray-900 dark:text-white flex items-center gap-2">{{ type.title }}
                                                                      <component :is="type.icon":class="[ 'mr-2 -ml-0.5 size-5']"aria-hidden="true"/>
                                                </label>
                                            </div>
                                            </div></div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <ValidatedInput type="text" name="first_name" label="First Name"
                                                                :isRequired=true placeholder="" v-model="model.client.clientable.first_name"
                                                                :client-validation-errors="v$.client?.clientable?.first_name?.$errors"
                                                                :validation-errors="validation_errors?.client?.['clientable.first_name']" />

                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="last_name" label="Last Name"
                                                                placeholder="" v-model="model.client.clientable.last_name"
                                                                :validation-errors="validation_errors?.client?.['clientable.last_name']" />
                                            </div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <label for="country"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                                <div class="mt-2">
                                                    <select v-model="model.client.clientable.type" name="type"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option value="individual">Individual</option>
                                                        <option value="business">Business</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="business_name" label="Business Name"
                                                                placeholder="" v-model="model.client.clientable.business_name"
                                                                :validation-errors="validation_errors?.client?.business_name" />
                                            </div> -->
                                              <div class="sm:col-span-3">
                                             <Combobox as="div" v-model="model.client.business" @update:modelValue="handleBusinessSelect">
                                            <ComboboxLabel class="block text-sm/6 font-medium text-gray-900">Business Name</ComboboxLabel>
                                            <div class="relative mt-2">
                                                <ComboboxButton class="w-full">
                                                <ComboboxInput
                                                    :display-value="(business) => business?.name || ''"
                                                    :class="[v$.client?.business?.$errors?.length || validation_errors?.client?.business ? 'ring-red-600' : 'ring-gray-300']"
                                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    @input="onBusinessInputChange"
                                                    @focus="fetchDefaultBusinesses"
                                                    @blur="handleBusinessInputBlur"
                                                />
                                                <div class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                                    <ChevronDownIcon class="size-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                                </ComboboxButton>

                                                <!-- Dropdown List -->
                                                <transition
                                                leave-active-class="transition ease-in duration-100"
                                                leave-from-class="opacity-100"
                                                leave-to-class="opacity-0"
                                                >
                                                <ComboboxOptions
                                                    @scroll="onBusinessScroll"
                                                    v-if="businessLoader || filteredBusiness.filter(a => a.name).length > 0"
                                                    class="absolute z-10 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black/5 focus:outline-none sm:text-sm"
                                                >
                                                    <!-- Dropdown Options -->
                                                    <ComboboxOption
                                                    v-if="!businessLoader"
                                                    v-for="business in filteredBusiness.filter(a => a.name)"
                                                    :key="business.id"
                                                    :value="business"
                                                    as="template"
                                                    >
                                                    <li
                                                        class="relative cursor-default px-3 py-2 select-none hover:bg-indigo-600 hover:text-white hover:outline-none"
                                                    >
                                                        <span class="block truncate">{{ business.name }}</span>
                                                    </li>
                                                    </ComboboxOption>

                                                    <!-- Loader -->
                                                    <ComboboxOption as="template">
                                                    <li>
                                                        <div
                                                        v-if="businessLoader || nextBusinessLoader"
                                                        class="py-3 w-full flex justify-center items-center flex-col"
                                                        >
                                                        <Loader :isLoading="true" />
                                                        </div>
                                                    </li>
                                                    </ComboboxOption>
                                                </ComboboxOptions>
                                                </transition>
                                            </div>

                                            <!-- Validation Errors -->
                                            <template v-if="validation_errors?.client?.business">
                                                <p v-for="error in validation_errors.client?.business" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                            </template>
                                            <template v-if="v$.client?.business?.$errors?.length">
                                                <p
                                                v-for="error in v$.client?.business.$errors"
                                                :key="error.$uid"
                                                class="mt-2 text-sm text-red-600"
                                                >
                                                {{ error.$message }}
                                                </p>
                                            </template>
                                            </Combobox>
                                          </div>

                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <ValidatedInput type="email" name="email" label="Email Address"
                                                                placeholder="" v-model="model.client.clientable.email"
                                                                :client-validation-errors="v$.client?.clientable?.email?.$errors"
                                                                :validation-errors="validation_errors?.client?.['clientable.email']" />

                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="model.client.clientable.phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.client?.['clientable.phone']">
                                                    <p v-for="error in validation_errors?.client?.['clientable.phone']"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>

                                            </div>
                                            <div class="sm:col-span-3">

                                                <label class="block text-sm font-medium leading-6 text-gray-900">Secondary phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="model.client.clientable.secondary_phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="secondaryPhoneInputResults = $event" />
                                                <template v-if="validation_errors?.client?.['clientable.secondary_phone']">
                                                    <p v-for="error in validation_errors?.client?.['clientable.secondary_phone']" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>



                                            </div>
                                            <div class="sm:col-span-4">
                                                    <ValidatedInput type="address" name="address" label="Street
                                                    Address"
                                                                    placeholder="" v-model="model.client.clientable.address"
                                                                    :validation-errors="validation_errors?.client?.['clientable.address']" />

                                            </div>
                                            <div class="sm:col-span-2">
                                                <div>
                                                    <label for="city" class="block text-sm font-semibold leading-6 text-gray-900">City</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="city" v-model="model.client.clientable.city"
                                                               autocomplete="city"
                                                               class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="sm:col-span-2 sm:col-start-1">
                                                <div>
                                                    <label for="state" class="block text-sm font-semibold leading-6 text-gray-900">State /
                                                        Province</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="state" v-model="model.client.clientable.state"
                                                               autocomplete="state"
                                                               class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>

                                                </div>


                                            </div>

                                            <div class="sm:col-span-2">
                                                <label for="postal-code"
                                                       class="block text-sm font-medium leading-6 text-gray-900">ZIP /
                                                    Postal code</label>
                                                <div class="mt-2">
                                                    <input type="text" name="postal-code" v-model="model.client.clientable.post_code"
                                                           autocomplete="postal-code"
                                                           class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>

                                            </div>
                                            <div class="sm:col-span-2">
                                                <div>
                                                    <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country</label>
                                                    <select id="country" name="country" v-model="model.client.clientable.country"  class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{  country.name }} {{  country.flag }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-6 sm:col-start-1">
                                                <label for="lead_comment"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Note(s)</label>
                                                <div class="mt-2">
                                                    <textarea v-model="model.client.clientable.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit"  v-show="saveButtonRef"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {ref, computed, watch, onMounted, reactive,inject} from 'vue'
import store from "../../store/index.js";
import { useVuelidate } from '@vuelidate/core'
import { Country }  from 'country-state-city';
import {required, helpers, email} from '@vuelidate/validators'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import {
    Combobox,
    ComboboxButton,
    ComboboxInput,
    ComboboxLabel,
    ComboboxOption,
    ComboboxOptions,
} from '@headlessui/vue'
import { XMarkIcon,UserIcon, TruckIcon} from '@heroicons/vue/24/outline'
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from '@headlessui/vue'
import { CheckIcon, ChevronUpDownIcon, ChevronDownIcon } from '@heroicons/vue/20/solid'
import ValidatedInput from '../reuseable/form/inputs/ValidatedInput.vue'
import {ChevronRightIcon, NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import { MagnifyingGlassIcon} from "@heroicons/vue/20/solid/index.js";
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
import Loader from "../reuseable/Loader.vue";
import ClientSearchDropDown from '../reuseable/ClientSearchDropDown.vue';
import customer from '../../store/modules/customer.js';
import debounce from "lodash/debounce.js";
const phoneInputResults = ref()
const secondaryPhoneInputResults = ref()
const props = defineProps(['open', 'leadData', 'statusGroups'])
const emit = defineEmits(['close','leadCreated']);
const country = computed(()=>store.state.app.access);
const checkPermission = inject('checkPermission')
const dropdownRef = ref(null);
const showDropdown = ref(false);
const isAPIInProgress = ref(false);
const meta = computed(()=> store.state.customer.meta)
watch(()=>props.open,( newVal)=>{
    if((!props.leadData || Object.keys(props.leadData ?? {}).length === 0) && newVal){
        model.client.clientable.country = country.value?.countryCode
    }
},{deep: true})
watch(country,(newVal)=>{
    model.client.clientable.country = newVal?.countryCode

},{deep:true})
const closeDrawer = () => {
    Object.assign(model, initialStates())
    validation_errors.value = { phone: null,
        business_phone: null};
    v$.value.$reset();
    businessSearchQuery.value = ''
    emit('close');
}
onMounted(async () => {
    await Promise.all([ getEmployees()]);
});

function getEmployees(){
    store.dispatch('employee/getEmployees')
}
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
        const hasCreatePermission = checkPermission('create-leads');
        const hasEditPermission = checkPermission('edit-leads');
        const hasLeadData = props.leadData;
        if (newVal) {
            if (hasCreatePermission && hasEditPermission) {
                saveButtonRef.value = true;
            }
            else if (hasCreatePermission && (typeof hasLeadData ==='object' ? Object.keys(hasLeadData).length === 0 : !hasLeadData)  ) {
                saveButtonRef.value = true;
            }
            else if (hasEditPermission && (typeof hasLeadData ==='object' ? Object.keys(hasLeadData).length > 0 : hasLeadData)) {
                saveButtonRef.value = true;
            }
            else {
                saveButtonRef.value = false;
            }
        }

})

let sources = ['phone', 'email',  'social media','website', 'carry-in' ,'referral','other']
const statuses = ['New Lead', 'New Contact', 'Disqualified', 'Qualified', 'Converted', 'Call Back', 'Successful'];
const validation_errors = ref({
    phone: null,
    business_phone: null});
const branches = computed(() => store.state.app.business_branches);
let employees = computed(() => store.state.employee.data)
let currentUser =  computed (()=>store.state.user.data)
let currentBranch = computed (()=>store.state.app.current_branch)

function initialStates() {
    let defaultStatus = store.state.statusGroup.data.length > 0 ? store.state.statusGroup.data[0].statuses[0] : null;

    return {
        id: null,
        uid: null,
        source: "phone",
        status: defaultStatus || { name: 'Loading...', status_group: { color: '#cccccc' } },
        employee: null,
        business_branch_id: null,
        lead_comment: '',
        client: {
            type: 'customer',
            id: null,
            business: {
                id: null,
                name: null,
            },
            clientable: {
                id:null,
                type: 'individual',
                first_name: "",
                last_name: null,
                store_credits: false,
                business_name: null,
                email: null,
                phone: null,
                secondary_phone: null,
                address: '',
                city: '',
                state: '',
                country: country.value ? country.value?.countryCode: '',
                post_code: null,
                note: '',
            }
        }

    }
}

let model = reactive(initialStates());
const rules = computed (() => {
    return{
        client: {
            business: {
               name: {
                required: helpers.withMessage('Business name is required', (val) => {
                    if (model.client.clientable.type === 'business' && (!model.client?.business?.name  || model.client?.business?.name?.trim().length === 0) ) {
                        return required(val)
                    }
                    return true
                })
             }
            },
            clientable: {
                first_name: {
                    required: helpers.withMessage('First name is required', required)
                },
                email: {
                    email: helpers.withMessage('Email must be valid', email)
                },
            }
        }
    }
})
function handleBlur(){
    setTimeout(() => {
        showDropdown.value = false;
        query.value = '';
    }, 250);
}
const v$ = useVuelidate(rules, model)
watch(() => store.state.customer.customer, (newVal, oldVal) => {
    Object.assign(model, newVal)
})

watch(() => props.leadData, (newVal, oldVal) => {
    if (newVal?.id) {
        Object.assign(model, newVal)
        model.client.type = newVal.client.type
        model.status = newVal.status || { name: 'Loading...', status_group: { color: '#cccccc' } }

    } else {
        Object.assign(model, initialStates())
        model.business_branch_id= currentBranch.value?.id
        model.employee = currentUser.value

    }
})
const query = ref('')
const clients = computed(() => store.state.customer.customers);
function selectCustomer(client) {
    model.client = client;
    showDropdown.value = false
}
watch(
    [phoneInputResults, model],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newModel] = newValues;
        if (
            (validation_errors.value?.phone &&
            newPhoneInputResults.isValid )||
            newModel?.customer?.phone?.length === 0
        ) {
            validation_errors.value = {...validation_errors.value, phone: null };
        }
    }
);
watch(
    [secondaryPhoneInputResults, model],
    (newValues, oldValues) => {
        const [newSecondaryPhoneInputResults, newModel] = newValues;
        if (
            (validation_errors.value?.secondary_phone &&
            newSecondaryPhoneInputResults.isValid )||
            newModel?.customer?.secondary_phone?.length === 0
        ) {

            validation_errors.value = {...validation_errors.value, secondary_phone: null };
        }
    }
);
watch(()=> props.open, (newVal, oldVal) => {
    if (newVal && !props.leadData) {
        Object.assign(model, initialStates())
        model.business_branch_id= currentBranch.value?.id
        model.employee = currentUser.value
        let defaultStatus = store.state.statusGroup.data.length > 0 ? store.state.statusGroup.data[0].statuses[0] : null;
        model.status = defaultStatus || { name: 'Loading...', status_group: { color: '#cccccc' } }
    }
})
const types = [
  { id: 'customer', title: 'Customer', icon: UserIcon },
  { id: 'supplier', title: 'Supplier', icon: TruckIcon },
]

async function saveLead() {
    const result = await v$.value.$validate();
    const errors = {
      customer:{
          phone: [],
          secondary_phone: []
      }
    };

    const isPhoneValid = model.client.clientable?.phone?.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && model.client.clientable?.phone?.length > 0) {
        errors.customer.phone.push('Invalid Phone Number');
    }
    const isSecondaryPhoneValid = model.client.clientable?.secondary_phone.length > 0 ? secondaryPhoneInputResults.value.isValid: true;
    if(!isSecondaryPhoneValid && model.client.clientable?.secondary_phone.length > 0) {
        errors.customer.secondary_phone.push('Invalid Secondary Phone Number');
    }
    const samePhone = model.client.clientable.phone === model.client.clientable.secondary_phone && model.client.clientable.phone !== '' && model.client.clientable.secondary_phone !== '';
    if(samePhone) {
        errors.customer.secondary_phone.push('Secondary Phone Number should not be same as  Phone Number');
    }

    validation_errors.value = { ...validation_errors.value, ...errors };
    if(result && isPhoneValid && isSecondaryPhoneValid  && !samePhone) {
        store.dispatch('lead/createLead', model).then(({data}) => {
            store.dispatch('notification/showSuccessNotification', {message: 'Saved Successfully'}, {root: true});
            console.log(model.status !== props.leadData.status, model.status , props.leadData.status)
           if(!model.id || model.status !== props.leadData.status) emit('leadCreated');
            closeDrawer();
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {};

                // Helper function to create nested structure
                const setNestedProperty = (obj, keyPath, value) => {
                    const keys = keyPath.split('.');
                    let current = obj;

                    for (let i = 0; i < keys.length - 1; i++) {
                        const key = keys[i];
                        if (!current[key]) {
                            current[key] = {};
                        }
                        current = current[key];
                    }
                    current[keys[keys.length - 1]] = value;
                };

                // Iterate through errors and create a nested structure
                for (const [key, value] of Object.entries(errors)) {
                    setNestedProperty(validation_errors.value, key, value);
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', {message: 'Error Creating Lead'}, {root: true});
        });
    }

}

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};

const isLoading = ref(false)
watch(showDropdown, (newVal, oldVal) => {
    if(newVal){
        getCustomers()
    }
})
function getCustomers(){
    isLoading.value = true
    store.dispatch('customer/getCustomers', {url :`/clients?paginate_type=cursor&query=${query.value}`}).finally(()=> isLoading.value = false);
}
watch(query, (newVal, oldVal) => {
    const trimmed = newVal.trim();
    if (trimmed !== '') {
        getCustomers();
    } else if (oldVal.trim() !== '') {
        getCustomers();
    }

})

function handlePaginatedScroll(){
    const el = dropdownRef.value
    let pagination =  meta.value
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight

        const buffer = 20

        if (scrollHeight - scrollBottom <= buffer) {
            if(pagination.next_cursor && !isAPIInProgress.value){
                isAPIInProgress.value = true
                store.dispatch('customer/getCustomersWithCursor' ,{url :`/customers?paginate_type=cursor&cursor=${pagination.next_cursor}&query=${query.value}`}).finally(() => {
                    isAPIInProgress.value = false;
                    scrollUpSlightly(dropdownRef.value)
                });
            }

        }
    }
}
function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset;
    }
}
const businessSearchQuery = ref('')
const businessLoader = ref(false);
const nextBusinessLoader = ref(false);
const filteredBusiness = computed(() => store.state.customer.businesses)
const debouncedSearch = debounce( (query) => {
    businessLoader.value = true
    const url = `/client-businesses?query=${query}`
    store.dispatch('customer/getBusinesses', {url}).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(()=>{
        businessLoader.value = false
    })
}, 500)
function onBusinessScroll(e) {
    const element = e.target
    if (element.scrollTop + element.clientHeight >= element.scrollHeight - 10) {
        loadNextBusinesses()
    }
}
watch(businessSearchQuery, (newQuery) => {
    if(newQuery){
        debouncedSearch(newQuery)
    }
})
function handleBusinessInputBlur() {
  if (!businessSearchQuery.value) {
    model.client.business.name = null
  }
}
function handleBusinessSelect(selectedBusiness) {
  if (selectedBusiness?.id) {
    model.client.business = {
      id: selectedBusiness.id,
      name: selectedBusiness.name,
    }
  } else {
    model.client.business = {
      id: null,
      name: selectedBusiness?.name || '',
    }
  }
  businessSearchQuery.value = selectedBusiness?.name
}
function onBusinessInputChange(event) {
  const value = event.target.value
  businessSearchQuery.value = value
  model.client.business = {
    id: null,
    name: value,
  }
}
const fetchDefaultBusinesses = async () => {
    businessLoader.value = true
    const url = `/client-businesses?query=${businessSearchQuery.value || ''}`
    await store.dispatch('customer/getBusinesses', {url}).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(()=>{
        businessLoader.value = false
    })
}
async function loadNextBusinesses() {

    if (nextBusinessLoader.value || !store.state.customer.business_meta?.next_cursor) return

    nextBusinessLoader.value = true
    try {
        const url = `/client-businesses?query=${businessSearchQuery.value}&cursor=${store.state.customer.business_meta.next_cursor}`
        await store.dispatch('customer/getBusinesses', {url})
    } catch (error) {
        console.error('Failed to load more businesses:', error)
    } finally {
        nextBusinessLoader.value = false
    }
}
</script>
