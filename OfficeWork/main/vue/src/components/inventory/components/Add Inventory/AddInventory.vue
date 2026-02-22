<template>
    <form @submit.prevent="saveInventory">
        <div class="space-y-4 mt-2">
            <div class="border-b border-gray-900/10 pb-4">
                <fieldset>
                    <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-12">
                        <div class="sm:col-span-3  sm:col-start-1">
                            <label for="country" class="text-base font-semibold leading-7 text-gray-900">Type</label>
                            <div class="mt-2">
                                <select :disabled="route.params.id" :class="[route.params.id ? 'bg-gray-100' : '']"
                                    v-model="model.type" name="type"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                    <option value="product" selected>Product</option>
                                    <!--                                    <option value="bundle">Bundle</option>-->
                                    <!--                                    <option value="assembly">Assembly</option>-->
                                    <option value="service">Non-inventory (Service)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>

            <div v-if="model.type == 'product' || model.type == 'bundle' || model.type == 'assembly'">
                <div class="border-b border-gray-900/10 pb-8">
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Information</h2>
                    <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-12">
                        <div class="lg:col-span-6 col-span-full gap-y-4">
                            <div class="grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <ValidatedInput type="text" name="name" label="Name" v-model="model.name"
                                        :validation-errors="validation_errors?.name" />

                                </div>
                                <div class="sm:col-span-3">
                                    <div class="col-span-full flex items-center gap-x-8">
                                        <img :src="model.image?.content ?? placeholderInventoryLogo" alt="Image"
                                            class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                            :class="[model.image?.content ? 'p-0 object-cover' : '']" />
                                        <div class="">
                                            <button @click="handleChangeLogoClick" type="button"
                                                class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">{{
                                                    model.image ? 'Change Image' : 'Add Image' }}</button>
                                            <p v-if="model.image"
                                                class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">

                                                <span @click="removeInventoryImage"
                                                    class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">
                                                    Remove</span>
                                            </p>
                                            <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, GIF, PNG or
                                                WebP. Max 1MB.</p>
                                            <template v-if="inventoryImageError.length > 0">
                                                <p v-for="error in inventoryImageError" :key="error"
                                                    class="mt-2 text-sm text-red-600">{{ error }}</p>
                                            </template>
                                            <input type="file" ref="inventoryImage" class="hidden"
                                                @change="handleFileChange"
                                                accept="image/png, image/jpeg, image/gif, image/webp" />
                                        </div>

                                    </div>
                                </div>
                                <div class="sm:col-span-3 sm:col-start-1">
                                    <div class="flex justify-between">
                                        <label for="Warranty"
                                            class="block text-sm font-medium leading-6 text-gray-900">Warranty</label>
                                        <div v-has-permission="'enable-serial-tracking'" class="relative flex gap-x-3">
                                            <div class="flex h-6 items-center">
                                                <input v-model="model.serialized" name="serialized"
                                                    :checked="model.serialized" type="checkbox"
                                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                            </div>
                                            <div class="text-sm leading-6">
                                                <label for="Serialized"
                                                    class="font-medium text-gray-900">Serialized</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2 grid grid-cols-12 rounded-md shadow-sm">
                                        <select id="warranty" v-model="model.warranty.type" name="warranty_type"
                                            class="col-span-8 flex-1 block w-full rounded-none rounded-l-md border-0 py-1.5 pl-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option :value="null">None</option>
                                            <option value="years">Years</option>
                                            <option value="months">Months</option>
                                            <option value="days">Days</option>
                                        </select>
                                        <input type="number" name="warranty_value" v-model="model.warranty.value"
                                            autocomplete="given-name"
                                            class="col-span-4 w-full -ml-px block rounded-r-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                            placeholder="" />
                                    </div>
                                    <div v-if="warrantyError" class="col-span-full w-full">
                                        <p class="mt-2 text-sm  whitespace-nowrap text-red-600">{{
                                            warrantyError
                                        }}</p>
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <div class="w-full">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Condition</label>
                                        <div class="mt-2">
                                            <select v-model="model.condition" name="vendor"
                                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                <option v-for="(condition, key) in conditions" :key="key"
                                                    :value="condition.value">{{ condition?.name }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <h2 class="text-base font-semibold leading-7 text-gray-900">Discounts & Tax</h2>
                            <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                <div class="sm:col-span-3 sm:col-start-1">
                                    <div class="flex justify-between">
                                        <label for="first-name"
                                            class="block text-sm font-medium leading-6 text-gray-900">Tax Class</label>
                                        <div class="relative flex gap-x-3">
                                            <div class="flex h-6 items-center">
                                                <input v-model="model.taxable" :checked="model.taxable" name="taxable"
                                                    type="checkbox"
                                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                            </div>
                                            <div class="text-sm leading-6">
                                                <label for="comments" class="font-medium text-gray-900">Taxable</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <select v-model="model.tax_class.id" name="tax_class" :disabled="!model.taxable"
                                            :class="[!model.taxable ? 'bg-gray-200' : '', 'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6']">
                                            <option v-if="!model.taxable" :value="null">
                                                None
                                            </option>
                                            <template v-if="taxes.length > 0">
                                                <option :value="null">
                                                    {{ taxes[0].name }} - {{ taxes[0].amount }}%
                                                </option>
                                                <option v-for="(tax_class, key) in taxes[0].tax_class" :key="key"
                                                    :value="tax_class.id">{{ tax_class.name }} - {{ tax_class.rate }}%
                                                </option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="city"
                                        class="block text-sm font-medium leading-6 text-gray-900">Discount</label>
                                    <div class="mt-2">
                                        <select name="discount" v-model="model.discount.id" autocomplete="discount"
                                            :class="['block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6']">
                                            <option :value="null">None</option>
                                            <option v-for="discount in discounts" :key="discount.id"
                                                :value="discount.id">{{ discount.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <!-- <div class="sm:col-span-3">
                                    <div class="relative flex gap-x-3  pt-5">
                                        <div class="flex h-6 items-center">
                                            <input v-model="model.discounts_allowed" name="discounts_allowed" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        </div>
                                        <div class="text-sm leading-6">
                                            <label for="comments" class="font-medium text-gray-900">Discounts Allowed</label>
                                            <p class="text-gray-500">Get Credits for every work order.</p>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                            <br>
                            <h2 class="text-base font-semibold leading-7 text-gray-900">Organize</h2>
                            <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">

                                <div class="sm:col-span-3">
                                    <div class="flex justify-between items-center">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Category</label>
                                        <div>
                                            <button @click="openNewCategoryDrawer" type="button"
                                                class=" px-3 font-semibold text-indigo-600 hover:text-indigo-500 text-xs">+
                                                New Category</button>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <select v-model="model.inventory_category_id" name="category"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option :value="null">None</option>
                                            <option v-for="(item, key) in processedCategories" :key="key"
                                                :value="item.id">
                                                {{ item.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <div class="flex justify-between items-center">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Brand /
                                            Manufacturer</label>
                                        <div>
                                            <button @click="openBrandDrawer" type="button"
                                                class=" px-3 font-semibold text-indigo-600 hover:text-indigo-500 text-xs">+
                                                New Brand</button>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <select v-model="model.brand.id" name="brand"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option :value="null">None</option>
                                            <option v-for="(brand, key) in brands" :key="key" :value="brand.id">{{
                                                (brand.name) }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <div class="flex justify-between items-center">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Vendor</label>
                                        <div>
                                            <button @click="openVendorDrawer" type="button"
                                                class=" px-3 font-semibold text-indigo-600 hover:text-indigo-500 text-xs">+
                                                New Vendor</button>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <Listbox as="div" v-model="model.vendor.id">
                                            <div class="relative">
                                                <ListboxButton
                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <span class="block truncate">{{vendors.find(v => v.id === model.vendor.id)?.full_name || 'None'}}</span>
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
                                                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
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
                                                                            :class="[active ? 'bg-red-50' : 'bg-red-50', active ? 'text-red-700' : 'text-red-700', 'inline-flex items-center rounded-md px-2 py-1 text-xs font-medium']">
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
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Unit</label>
                                    <div class="mt-2">
                                        <select v-model="model.inventory_unit.id" name="vendor"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option :value="null">None</option>
                                            <option v-for="(inventory_unit, key) in inventory_units" :key="key"
                                                :value="inventory_unit.id">{{
                                                    inventory_unit?.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div v-if="route.params.id && model.inventory_type === 'single'"
                            class="lg:col-span-6 col-span-full gap-y-4 grid grid-cols-2">
                            <div class="col-span-1 col-start-2">
                                <table class="min-w-full">
                                    <tbody class="divide-y divide-gray-200">
                                        <tr class="bg-gray-100">
                                            <th scope="col" colspan="2"
                                                class="py-3.5 px-3 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                                Stock</th>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Average Cost
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ $formatAmount(model.inventory_item[0].avg_cost) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                In Stock
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.in_stock_quantity ?? 0 }}
                                            </td>
                                        </tr>
                                        <tr class="bg-gray-100">
                                            <th scope="col" colspan="2"
                                                class="py-3.5 px-3 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                                Orders</th>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                In Order
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.in_order_quantity ?? 0 }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Special Order
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.special_order_quantity ?? 0
                                                }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Purchase Order
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.purchase_order_quantity ?? 0
                                                }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Pending Return
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.pending_returns_quantity ??
                                                    0 }}
                                            </td>
                                        </tr>
                                        <tr class="bg-gray-100">
                                            <th scope="col" colspan="2"
                                                class="py-3.5 px-3 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                                Transfers
                                            </th>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Incoming
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.incoming_transfer_quantity
                                                    ?? 0 }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                :class="[key === 0 ? '' : '', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                Outgoing
                                            </td>
                                            <td
                                                :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                {{ model.inventory_item[0].branch_inventory.outgoing_transfer_quantity
                                                    ?? 0 }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-b border-gray-900/10 pt-4 pb-8">
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Inventory Details</h2>
                    <fieldset>
                        <div v-if="!route.params.id"
                            class="mt-2 space-y-6 sm:flex sm:items-center sm:space-x-10 sm:space-y-0">
                            <div v-for="inventoryType in inventoryTypes" :key="inventoryType.id"
                                class="flex items-center">
                                <input :id="inventoryType.id" name="notification-method" type="radio"
                                    :value="inventoryType.id" v-model="model.inventory_type"
                                    class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                <label :for="inventoryType.id"
                                    class="ml-3 block text-sm font-medium leading-6 text-gray-900">{{
                                        inventoryType.title }}</label>
                            </div>
                        </div>
                    </fieldset>
                    <div v-if="model.inventory_type === 'single'" class="mt-6">
                        <div class="mt-6 overflow-x-auto">
                            <div class="mx-auto ">
                                <div class="mx-auto max-w-full">
                                    <table class="w-full min-w-max text-left">
                                        <thead>
                                            <tr class="border-t border-gray-100 bg-gray-100 ">
                                                <th scope="col"
                                                    class="py-3.5 px-3  text-left text-sm font-semibold text-gray-900">
                                                    IDs
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                                    UPC
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                                    Retail Price
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                                    Unit Cost
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                                    In Stock
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                                    Image
                                                </th>
                                                <th scope="col"
                                                    class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">

                                                </th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in model.inventory_item" :key="index"
                                                class="border-t border-gray-100">
                                                <td>
                                                    <div class="flex text-sm px-3">
                                                        <div class="font-semibold text-gray-600 text-right">
                                                            <div>UPC:</div>
                                                            <div>Cust. SKU:</div>
                                                            <div>Manu. SKU:</div>
                                                            <div>EAN:</div>
                                                        </div>
                                                        <div class="ml-2">
                                                            <div :class="[!item.upc ? 'text-gray-400' : '']">{{ item.upc
                                                                ??
                                                                '(not set)' }}
                                                            </div>
                                                            <div :class="[!item.sku ? 'text-gray-400' : '']">{{ item.sku
                                                                ??
                                                                '(not set)' }}
                                                            </div>
                                                            <div
                                                                :class="[!item.manufacturer_sku ? 'text-gray-400' : '']">
                                                                {{
                                                                    item.manufacturer_sku ?? '(not set)' }}</div>
                                                            <div :class="[!item.ean ? 'text-gray-400' : '']">{{ item.ean
                                                                ??
                                                                '(not set)' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-3">
                                                    <svg :id="'barcode-' + index"></svg>
                                                </td>
                                                <td class="px-3">
                                                    {{$formatAmount(item.branch_inventory?.pricing_groups?.find((i) =>
                                                        i.default)?.price
                                                        ?? 0)}}
                                                </td>
                                                <td class="px-3">
                                                    {{ $formatAmount(item.cost) }}
                                                </td>
                                                <td class="px-4">
                                                    {{ item?.branch_inventory?.in_stock_quantity ?? 0 }}
                                                </td>
                                                <td class="px-3">
                                                    <img :src="model.image?.content ?? placeholderInventoryLogo"
                                                        alt="Image"
                                                        class="h-16 w-16 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                                        :class="[model.image?.content ? 'p-0 object-cover' : '']" />
                                                </td>
                                                <td class="py-5 px-3 text-right">
                                                    <div class="flex justify-end">
                                                        <span @click="openInventoryDetailDrawer(item)"
                                                            class="cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">
                                                            Update</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="mt-6">
                        <MatrixInventory :model="model" @openInventoryDetailDrawer="openInventoryDetailDrawer"
                            @updateModelData="updateModelData" />
                    </div>
                </div>
            </div>

            <div v-else class="border-b border-gray-900/10 pb-4">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Information</h2>
                <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-12">
                    <div class="sm:col-span-6 gap-y-4">
                        <div class="grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <ValidatedInput type="text" name="name" label="Name" v-model="model.name"
                                    :validation-errors="validation_errors?.name" />

                            </div>

                            <div class="sm:col-span-3" v-if="model.type === 'product'">
                                <div class="col-span-full flex items-center gap-x-8">
                                    <img :src="model.image?.content ?? placeholderInventoryLogo" alt="Image"
                                        class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                        :class="[model.image?.content ? 'p-0 object-cover' : '']" />
                                    <div class="">
                                        <button @click="handleChangeLogoClick" type="button"
                                            class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">{{
                                                model.image ? 'Change Image' : 'Add Image' }}</button>
                                        <p v-if="model.image"
                                            class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">
                                            {{ model.image.name }} {{ model.image.size }}
                                            <span @click="removeInventoryImage"
                                                class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">
                                                Remove</span>
                                        </p>
                                        <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, JPEG, GIF, PNG or
                                            WebP. Max 1MB.
                                        </p>
                                        <template v-if="inventoryImageError.length > 0">
                                            <p v-for="error in inventoryImageError" :key="error"
                                                class="mt-2 text-sm text-red-600">{{ error }}</p>
                                        </template>
                                        <input type="file" ref="inventoryImage" class="hidden"
                                            @change="handleFileChange"
                                            accept="image/png, image/jpeg, image/gif, image/webp" />
                                    </div>

                                </div>
                            </div>
                            <div class="sm:col-span-3 sm:col-start-1">
                                <div class="flex justify-between">
                                    <label for="Warranty"
                                        class="block text-sm font-medium leading-6 text-gray-900">Warranty</label>
                                </div>
                                <div class="mt-2 grid grid-cols-12 rounded-md shadow-sm">
                                    <select id="warranty" v-model="model.warranty.type" name="warranty_type"
                                        class="col-span-8 flex-1 block w-full rounded-none rounded-l-md border-0 py-1.5 pl-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option :value="null">None</option>
                                        <option value="years">Years</option>
                                        <option value="months">Months</option>
                                        <option value="days">Days</option>
                                    </select>
                                    <input type="number" min="0" name="warranty_value" v-model="model.warranty.value"
                                        autocomplete="given-name"
                                        class="col-span-4 w-full -ml-px block rounded-r-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        placeholder="" />
                                </div>
                                <div v-if="warrantyError" class="col-span-full w-full">
                                    <p class="mt-2 text-sm  whitespace-nowrap text-red-600">{{ warrantyError }}</p>
                                </div>
                            </div>

                            <div class="sm:col-span-3" v-if="model.type === 'product'">
                                <div class="w-full">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Condition</label>
                                    <div class="mt-2">
                                        <select v-model="model.condition" name="vendor"
                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option :value="null">None</option>
                                            <option v-for="(condition, key) in conditions" :key="key"
                                                :value="condition.value">{{
                                                    condition?.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                        <h2 class="text-base font-semibold leading-7 text-gray-900">Discounts & Tax</h2>
                        <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                            <div class="sm:col-span-3 sm:col-start-1">
                                <div class="flex justify-between">
                                    <label for="first-name"
                                        class="block text-sm font-medium leading-6 text-gray-900">Tax
                                        Class</label>
                                    <div class="relative flex gap-x-3">
                                        <div class="flex h-6 items-center">
                                            <input v-model="model.taxable" :checked="model.taxable" name="taxable"
                                                type="checkbox"
                                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        </div>
                                        <div class="text-sm leading-6">
                                            <label for="comments" class="font-medium text-gray-900">Taxable</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <select v-model="model.tax_class.id" name="tax_class" :disabled="!model.taxable"
                                        :class="[!model.taxable ? 'bg-gray-200' : '', 'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6']">
                                        <option v-if="!model.taxable" :value="null">
                                            None
                                        </option>
                                        <template v-if="taxes.length > 0">
                                            <option :value="null">
                                                {{ taxes[0].name }} - {{ taxes[0].amount }}%
                                            </option>
                                            <option v-for="(tax_class, key) in taxes[0].tax_class" :key="key"
                                                :value="tax_class.id">{{ tax_class.name }} - {{ tax_class.rate }}%
                                            </option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                            <div class="sm:col-span-3">
                                <label for="city"
                                    class="block text-sm font-medium leading-6 text-gray-900">Discount</label>
                                <div class="mt-2">
                                    <select name="discount" v-model="model.discount.id" autocomplete="discount"
                                        :class="['block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6']">
                                        <option :value="null">None</option>
                                        <option v-for="discount in discounts" :key="discount.id" :value="discount.id">{{
                                            discount.name }}</option>
                                    </select>
                                </div>
                            </div>

                            <!-- <div class="sm:col-span-3">
                                <div class="relative flex gap-x-3  pt-5">
                                    <div class="flex h-6 items-center">
                                        <input v-model="model.discounts_allowed" name="discounts_allowed" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                    </div>
                                    <div class="text-sm leading-6">
                                        <label for="comments" class="font-medium text-gray-900">Discounts Allowed</label>
                                        <p class="text-gray-500">Get Credits for every work order.</p>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <br>
                        <h2 class="text-base font-semibold leading-7  text-gray-900">Organize</h2>
                        <div class="mt-3 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <div class="flex justify-between items-center">
                                    <label for="country"
                                        class="block text-sm font-medium leading-6 text-gray-900">Category</label>
                                    <div>
                                        <button @click="openNewCategoryDrawer" type="button"
                                            class=" px-3 font-semibold text-indigo-600 hover:text-indigo-500 text-xs">+
                                            New
                                            Category</button>
                                    </div>
                                </div>
                                <div class="mt-2.5">
                                    <select v-model="model.inventory_category_id" name="category"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option :value="null">None</option>
                                        <option v-for="(item, key) in processedCategories" :key="key" :value="item.id">
                                            {{ item.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div class="sm:col-span-3">
                                <label for="country"
                                    class="block text-sm font-medium leading-6 text-gray-900">Unit</label>
                                <div class="mt-2">
                                    <select v-model="model.inventory_unit.id" name="vendor"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option :value="null">None</option>
                                        <option v-for="(inventory_unit, key) in inventory_units" :key="key"
                                            :value="inventory_unit.id">{{
                                                inventory_unit?.name }}</option>
                                    </select>
                                </div>
                            </div> -->
                            <div class="sm:col-span-3">
                                <label class="block text-sm font-medium leading-6 text-gray-900">Duration</label>
                                <div class="mt-2 grid grid-cols-2 gap-1">
                                    <input type="number" placeholder="Hours" v-model="model.duration.hours"
                                        class="block w-full rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 sm:text-sm" />
                                    <input type="number" placeholder="Minutes" v-model="model.duration.minutes"
                                        class="block w-full rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 sm:text-sm" />
                                </div>
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-sm font-medium leading-6 text-gray-900">Cost</label>
                                <input type="number" name="cost" @input="handleCostInput($event)"
                                    v-model="model.inventory_item[0].cost" step="0.01" min="0.0" value="0.0"
                                    autocomplete="given-name"
                                    class="block mt-2 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                <div v-if="validation_errors && validation_errors?.inventory_item?.length > 0 && validation_errors?.inventory_item[0]?.cost"
                                    class="mt-2 text-sm text-red-600">
                                    {{ validation_errors?.inventory_item[0]?.cost }}
                                </div>
                            </div>
                            <div class="sm:col-span-full">
                                <h2 class="text-base font-semibold leading-7 text-gray-900 mt-4">Pricing</h2>
                                <div class="my-2">
                                    <div class="-mx-4 mt-2 border-b   border-gray-200 sm:mx-0 ">
                                        <table class="min-w-full ">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th scope="col"
                                                        class="py-3.5 px-3 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                                        Pricing Group</th>
                                                    <th scope="col"
                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                        Retail Price</th>
                                                    <th scope="col"
                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                        %Markup</th>
                                                    <th scope="col"
                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                        %Margin</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200">
                                                <tr v-if="model.inventory_item[0]?.branch_inventory?.pricing_groups?.length > 0"
                                                    v-for="(group, key) in model.inventory_item[0]?.branch_inventory?.pricing_groups"
                                                    :key="key">
                                                    <td
                                                        :class="[key === 0 ? '' : '', 'relative py-4 px-3 text-sm sm:pl-3']">
                                                        <p>{{ pricingGroupNameMap[group.pricing_group_id] ||
                                                            '' }}</p>
                                                    </td>
                                                    <td
                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                        <!--                                                                    <input :disabled="selectedItem.cost <= 0 || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0) " :class="[selectedItem.cost <= 0 ||  (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0)   ? 'bg-gray-200' : '']" type="number" name="price"  @input="updateRetailPrice(key)"   v-model="getBranchInventory(key).price" step="0.01" min="0.0"  value="0.0" autocomplete="given-name" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />-->
                                                        <div class="text-gray-500 px-3"> {{ group.price || 0.0 }}</div>
                                                        <p v-if="price_null_at && key === price_null_at && getBranchInventory(key).price === ''"
                                                            class="text-red-600"> Price is required</p>
                                                    </td>
                                                    <td
                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                        <!--                                                                    <input :disabled="selectedItem.cost <= 0 || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0) " :class="[selectedItem.cost <= 0  || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0)  ? 'bg-gray-200' : '']"  type="number" name="markup"  @input="updateMarkup(key)"  v-model="getBranchInventory(key).markup" step="0.01" min="0.0" value="0.0" autocomplete="given-name" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />-->
                                                        <div class="text-gray-500 px-3"> {{ group.markup || 0.0 }}</div>
                                                        <p v-if="price_null_at && key === price_null_at && getBranchInventory(key).markup === ''"
                                                            class="text-red-600"> Markup is required</p>
                                                    </td>
                                                    <td
                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-8 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                        <div class="text-gray-500 px-3"> {{ group.margin || 0.0 }}</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="sm:col-span-6">

                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" @click="navigate({ name: 'Inventory' })"
                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50    ">Cancel</button>
            <button type="submit" v-show="saveButtonRef"
                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
        </div>
    </form>
    <BrandDrawer :open="brandDrawerOpen" @close="closeBrandDrawer" @brandCreated="brandCreated" :brandData="null" />
    <NewCustomerDrawer :from="'inventory'" :open="vendorDrawerOpen" @close="closeVendorDrawer"
        @clientCreated="clientCreated" :leadData="null" />
    <InventoryCategoryDrawer :open="newCategoryDrawerOpen" @close="closeNewCategoryDrawer" :type="model.type"
        :fromAddInventoryPage="fromAddInventoryPage" @addedCategory="addedCategory" :category="null" />
    <SelectInventoryCategoryDrawer :open="openSelectInventoryCategory" :category="selectedParentCategory"
        @selectedCategory="selectCategoryFromDrawer" @closeDrawer="closeSelectInventoryDrawer" />
    <InventoryDetailsDrawer :open="inventoryDetailDrawerOpen" :model="model" :validation_errors="validation_errors"
        :branches="branches" :branchInventory="branchInventory" :selectedItem="selectedInventoryItem"
        :getBranchInventory="getBranchInventory" @close="closeInventoryDetailDrawer"
        @setInventoryItem="setInventoryItem" />
</template>

<script setup>


import MatrixInventory from './MatrixInventory.vue';
import { computed, inject, nextTick, onMounted, reactive, ref, watch } from "vue";
import { useRoute, useRouter, } from "vue-router";
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import InventoryDetailsDrawer from "./InventoryDetailsDrawer.vue";
import SelectInventoryCategoryDrawer from "../SelectInventoryCategoryDrawer.vue";
import InventoryCategoryDrawer from "../Categories/InventoryCategoryDrawer.vue";
import NewCustomerDrawer from "../../../customers/NewCustomerDrawer.vue";
import JsBarcode from "jsbarcode";
import VendorDrawer from "../Vendors/VendorDrawer.vue";
import BrandDrawer from "../Brands/BrandDrawer.vue";
import discount from '../../../../store/modules/discount.js';
import { Listbox, ListboxButton, ListboxOptions, ListboxOption } from '@headlessui/vue';
import { ChevronUpDownIcon, CheckIcon, TruckIcon } from '@heroicons/vue/24/outline';
const discounts = computed(() => store.state.discount.data);
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
const router = useRouter()
const route = useRoute()
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const openSelectInventoryCategory = ref(false)
const selectedParentCategory = ref(null);
const inventoryDetailDrawerOpen = ref(false);
const selectedInventoryItem = ref(null);
const newCategoryDrawerOpen = ref(false);
const fromAddInventoryPage = ref(false);
const brandDrawerOpen = ref(false);
const vendorDrawerOpen = ref(false);
const warrantyError = ref(null);
const openInventoryDetailDrawer = (item) => {
    selectedInventoryItem.value = JSON.parse(JSON.stringify(item));
    inventoryDetailDrawerOpen.value = true;
};
const closeInventoryDetailDrawer = () => {
    inventoryDetailDrawerOpen.value = false;
};
const openNewCategoryDrawer = (item) => {
    newCategoryDrawerOpen.value = true;
    fromAddInventoryPage.value = true;
};
const closeNewCategoryDrawer = () => {
    newCategoryDrawerOpen.value = false;
    fromAddInventoryPage.value = false;
};
const openBrandDrawer = (item) => {
    brandDrawerOpen.value = true;
    fromAddInventoryPage.value = true;
};
const openVendorDrawer = (item) => {
    vendorDrawerOpen.value = true;
    fromAddInventoryPage.value = true;
};
const closeVendorDrawer = () => {
    vendorDrawerOpen.value = false;
    fromAddInventoryPage.value = false;
};
const closeBrandDrawer = () => {
    brandDrawerOpen.value = false;
    fromAddInventoryPage.value = false;
};
const flattenCategories = (categories) => {
    let flatCategories = [];

    const flatten = (cats) => {
        for (const cat of cats) {
            flatCategories.push(cat);
            if (cat.children && cat.children.length > 0) {
                flatten(cat.children);
            }
        }
    };

    flatten(categories);
    return flatCategories;
};
const addedCategory = (category) => {
    const flatCategories = flattenCategories(categories.value);
    const newCategory = flatCategories.find(c => c.name === category.name);
    model.inventory_category_id = newCategory?.id
}
const brandCreated = (brand) => {
    model.brand.id = brand.id
}
const clientCreated = (vendor) => {
    store.commit('vendor/saveVendor', { data: vendor?.clientable })
    model.vendor.id = vendor?.clientable?.id || null
}
const generateBarcode = () => {
    model.inventory_item.forEach((item, index) => {
        const barcodeElement = document.getElementById(`barcode-${index}`);
        if (barcodeElement && item.upc) {
            JsBarcode(barcodeElement, item.upc, {
                format: "CODE128",
                width: 2,
                height: 30,
                displayValue: true,
            });
        }
    });
};

onMounted(async () => {
    if (route.params.id) {
        await store.dispatch('inventory/getInventory', route.params.id);
    }
    setBreadcrumbsMethod();
    generateBarcode();
    store.dispatch('category/getCategories');
    store.dispatch('vendor/getVendors', { url: '/vendors?paginate_type=none' })
    store.dispatch('brand/getBrands')
    store.dispatch('tax/getTaxes')
    store.dispatch('inventory/getInventoryUnits')
    store.dispatch('discount/getDiscounts')
});

function setBreadcrumbsMethod() {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Inventory' }, current: false },
            { name: model.uid ?? 'Create', to: '', current: true },
        ]);
    }
}

const categories = computed(() => store.state.category.data)
const inventory_units = computed(() => store.state.inventory.inventory_units)
const vendors = computed(() => store.state.vendor.data)
const brands = computed(() => store.state.brand.data)
const branches = computed(() => store.state.app.business_branches)
const taxes = computed(() => store.state.tax.data)
const current_branch = computed(() => store.state.app.current_branch)
const conditions = [
    { value: 'new', name: 'New' },
    { value: 'used', name: 'Used' },
    { value: 'refurbished', name: 'Refurbished' },
]

const inventoryTypes = [
    { id: 'single', title: 'Single Item' },
    { id: 'matrix', title: 'Matrix Item' },
];

let model = reactive({
    id: null,
    name: null,
    serialized: false,
    warranty: {
        type: null,
        value: 0
    },
    image: null,
    taxable: false,
    tax_class: {
        id: null,
    },
    discounts_allowed: true,
    type: 'product',
    inventory_category_id: null,
    condition: null,
    brand: {
        id: null
    },
    vendor: {
        id: null
    },
    inventory_unit: {
        id: null
    },
    discount: {
        id: null
    },
    duration: {
        hours: null,
        minutes: null,
    },
    inventory_type: inventoryTypes[0].id,
    matrix_attributes: [],
    inventory_item: [
        {
            id: null,
            upc: null,
            ean: null,
            sku: null,
            image: null,
            manufacturer_sku: null,
            cost: 0.00,
            avg_cost: 0.00,
            attributes: [],
            branch_inventory: {
                business_branch_id: current_branch.value?.id,
                pricing_groups: [],
                point: 0,
                level: 0,
                in_stock_quantity: 0,
            }
        }
    ]
});

watch(inventory_units, (units) => {
    if (units.length > 0 && model.inventory_unit.id === null) {
        model.inventory_unit.id = units[0].id
    }
}, { immediate: true })

function processCategories(categories, prefix = '') {
    let result = [];
    categories.forEach(category => {
        const namePath = prefix + category.name;
        result.push({ name: namePath, value: category.name, id: category?.id, type: category.type });
        if (category.children && category.children.length > 0) {
            const children = processCategories(category.children, namePath + ' > ');
            result = result.concat(children);
        }
    });
    return result.filter((item) => item.type === model.type);
}

const processedCategories = computed(() => {
    const currentType = model.type;
    return processCategories(categories.value, '', currentType);
});


let branchInventory = reactive([]);

watch(branches, (newBranches) => {
    branchInventory.splice(0, branchInventory.length, ...newBranches.map(branch => ({
        business_branch_id: branch.id,
        pricing_groups: [],
        point: 0,
        level: 0,
        in_stock_quantity: 0,
    })));
}, { immediate: true });

const updateModelData = (data) => {
    Object.assign(model, data);
};

watch(() => store.state.inventory.inventory, (newVal, oldVal) => {
    model = reactive({
        ...JSON.parse(JSON.stringify(newVal))
    })
    // model.serialized = model.serialized === 1
    // model.taxable = model.taxable === 1
    // model.discounts_allowed = model.discounts_allowed === 1
    model.inventory_category_id = model?.category?.id
    if (!model.tax_class) {
        model.tax_class = { id: null }
    } if (!model.brand) {
        model.brand = { id: null }
    } if (!model.discount) {
        model.discount = { id: null }
    } if (!model.vendor) {
        model.vendor = { id: null }
    } if (!model.inventory_unit) {
        model.inventory_unit = { id: null }
    } if (!model.warranty) {
        model.warranty = {
            type: 'years',
            value: 1
        }
    } if (!model.duration || typeof model.duration !== 'object') {
        model.duration = {
            hours: null,
            minutes: null,
        }
    } else {
        model.duration.hours = model.duration.hours ?? null
        model.duration.minutes = model.duration.minutes ?? null
    }
    model.inventory_category_id = model?.category?.id || null
    if(model.type === 'service') {
        store.dispatch('pricingGroup/getPricingGroups', { url: '/pricing-groups' })
    }
    setBreadcrumbsMethod();
    generateBarcode();
});
const tempSerialsMap = {}; // Store temp serials by item ID or index

watch(() => model.serialized, (newVal) => {
    if (newVal) {
        model.inventory_item.forEach((item, index) => {
            const quantity = parseInt(item.branch_inventory?.in_stock_quantity) || 0;

            // Restore from tempSerialsMap if available
            if (tempSerialsMap[index]) {
                item.serial_numbers = [...tempSerialsMap[index]];
            }

            // If no serials exist, generate them
            if (!Array.isArray(item.serial_numbers) || item.serial_numbers.length === 0) {
                item.serial_numbers = [];
                for (let i = 0; i < quantity; i++) {
                    item.serial_numbers.push({ id: null, serial_number: generateRandomSerial() });
                }
            }

            // Ensure count matches quantity
            const diff = quantity - item.serial_numbers.length;
            if (diff > 0) {
                for (let i = 0; i < diff; i++) {
                    item.serial_numbers.push({ id: null, serial_number: generateRandomSerial() });
                }
            } else if (diff < 0) {
                let toRemove = -diff;
                for (let i = item.serial_numbers.length - 1; i >= 0 && toRemove > 0; i--) {
                    if (!item.serial_numbers[i].id) {
                        item.serial_numbers.splice(i, 1);
                        toRemove--;
                    }
                }
            }
        });
    } else {
        // Store existing serials temporarily and clear them
        model.inventory_item.forEach((item, index) => {
            tempSerialsMap[index] = [...item.serial_numbers];
            item.serial_numbers = [];
        });
    }
});
function generateRandomSerial() {
    return Math.random().toString(36).substring(2, 10).toUpperCase();
}

const pricingGroups = computed(() => store.state.pricingGroup.data);
const pricingGroupNameMap = computed(() => {
    const map = {};
    (pricingGroups.value || []).forEach((group) => {
        if (group?.id == null) {
            return;
        }
        map[group.id] = group.name;
        map[String(group.id)] = group.name;
    });
    return map;
});
watch(() => model.type, async (newVal) => {
    const groups = model.inventory_item[0].branch_inventory.pricing_groups;


    if (newVal === 'service') {
        model.serialized = false
        store.dispatch('pricingGroup/getPricingGroups', { url: '/pricing-groups' }).then((res) => {
            const item = model.inventory_item[0]?.branch_inventory;
            if (!item) return;

            const existingGroups = item.pricing_groups || [];
            const existingMap = Object.fromEntries(
                existingGroups.map(pg => [pg.pricing_group_id, pg])
            );
            const updatedGroups = res.data.data?.map(group => {
                const existing = existingMap[group.id];
                return existing
                    ? existing
                    : {
                        price: 0.00,
                        markup: 0.00,
                        margin: 0.00,
                        pricing_group_id: group.id,
                        default: group.default
                    };
            });

            model.inventory_item[0].branch_inventory.pricing_groups.splice(0, model.inventory_item[0].branch_inventory.pricing_groups.length, ...updatedGroups);
        }).catch((error) => {
            console.log(error);

            store.dispatch('notification/showErrorNotification', {
                message: 'Error fetching pricing groups'
            }, { root: true });
        });
    } else {
        model.inventory_item[0].branch_inventory.pricing_groups = [];
    }
});


watch(() => model.matrix_attributes, (newVal, oldVal) => {
    model.inventory_item.splice(0, model.inventory_item.length);
    const attributeValues = model.matrix_attributes.map(attr => attr.value.map(value => ({
        name: attr.name,
        value: value
    })));
    const combinations = cartesianProduct(attributeValues);

    let idIncrementer = 0;
    combinations.forEach(combination => {
        model.inventory_item.push({
            id: idIncrementer++,
            upc: null,
            ean: null,
            sku: null,
            manufacturer_sku: null,
            cost: 0.00,
            avg_cost: 0.00,
            attributes: combination,
            branch_inventory: {
                business_branch_id: current_branch.value?.id,
                pricing_groups: [],
                point: 0,
                level: 0,
                in_stock_quantity: 0,
            }
        })
    });
}, { deep: true });

function cartesianProduct(arrays) {
    arrays = arrays.map(array => (array.length === 0 ? [null] : array));
    if (arrays.length === 0) {
        return [];
    }
    return arrays.reduce((a, b) => {
        return a.flatMap(x => b.map(y => [...(Array.isArray(x) ? x : [x]), y]));
    }, [[]]);
}
watch(current_branch, (val) => {
    model.inventory_item.forEach(item => {
        item.branch_inventory.business_branch_id = val?.id;
    });
}, { immediate: true });

const validation_errors = ref({});
watch(() => model.warranty, (newVal) => {
    if (newVal.value >= 0 && newVal.type) {
        warrantyError.value = null
    } else if (newVal.value >= 0 && !newVal.type && warrantyError.value) {
        warrantyError.value = 'Select warranty type'
    } else {
        warrantyError.value = null
    }
}, { deep: true })
function saveInventory() {
    if (model.type === 'service') {
        model.inventory_item[0].cost = model.inventory_item[0]?.branch_inventory?.pricing_groups[0]?.price || 0
    }
    if (!model.warranty.type && model.warranty.value > 0) {
        warrantyError.value = 'Select warranty type'
        return
    }
    if (model.warranty.value < 0) {
        warrantyError.value = 'Warranty value must be zero or a positive number'
        return
    }

    nextTick(() => {
        store.dispatch('inventory/createInventory', model).then(({ data }) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            router.push({
                name: 'EditInventory',
                params: { id: data.data.id },
            })
            validation_errors.value = {};
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
                for (const [key, value] of Object.entries(errors)) {
                    if (key.includes('inventory_item')) {
                        const index = key.split('.')[1];
                        const cleanKey = key.replace(`inventory_item.${index}.`, '');
                        const formattedErrors = value.map((msg) => {
                            return msg.replace(key, cleanKey.toUpperCase());
                        });

                        validation_errors.value[cleanKey] = formattedErrors;

                        openInventoryDetailDrawer(model.inventory_item[index]);
                        break;
                    }
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });
    })
}
function setInventoryItem(item) {

    if (model.inventory_type === 'matrix') {
        const index = model.inventory_item.findIndex(i => i.id === item.id);
        if (index !== -1) {
            model.inventory_item[index] = item;
        } else {
            model.inventory_item.push(item);
        }
    } else {

        model.inventory_item = [item];
    }
}


function getBranchInventory(key) {
    return model.inventory_item[0].branch_inventory;
}

function getCurrentBranchInventory(item) {
    return item;
}

const inventoryImage = ref(null);
const inventoryImageError = ref([]);
function handleChangeLogoClick() {
    inventoryImage.value.click();
}
function handleFileChange(event) {
    const file = event.target.files[0];

    inventoryImageError.value = [];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        inventoryImageError.value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
    }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        inventoryImageError.value.push('File size must not exceed 1MB.');
    }

    if (inventoryImageError.value.length > 0) {
        return false;
    }

    const reader = new FileReader();
    reader.onload = () => {

        const sizeInKB = file.size / 1024;
        const sizeInMB = sizeInKB / 1024;

        const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

        model.image = {
            name: new Date().getTime(),
            type: file.type,
            size: formattedSize,
            content: reader.result
        }
    }

    reader.readAsDataURL(file);
}


function removeInventoryImage() {
    model.image = null;
}
function navigate(url) {
    router.push(url);
}
function selectCategoryFromDrawer(categoryId) {
    model.inventory_category_id = categoryId;
    openSelectInventoryCategory.value = false
    selectedParentCategory.value = null
}
function openSelectInventoryDrawer() {
    openSelectInventoryCategory.value = true
    selectedParentCategory.value = model.inventory_category_id
}
function closeSelectInventoryDrawer() {
    openSelectInventoryCategory.value = false
    selectedParentCategory.value = null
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
    const hasCreatePermission = checkPermission('create-inventory');
    const hasEditPermission = checkPermission('edit-inventory');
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

function handlePricingGroupChange(inventory) {
    const cost = parseFloat(model.cost);

    const group = pricingGroups.value.find(g => g.id === inventory.pricing_group_id);

    if (!group) {
        inventory.price = cost.toFixed(2);
        inventory.markup = 0.00;
        inventory.margin = 0.00;
        inventory.price = cost.toFixed(2);
    } else {
        let price = 0;
        if (group.type === '%') {
            price = cost * (1 + group.amount / 100);
            inventory.markup = group.amount;
        } else if (group.type === '$') {
            price = cost + group.amount;
            inventory.markup = ((price - cost) / cost) * 100;
        }

        inventory.price = price.toFixed(2);
        inventory.margin = price > 0 ? (((price - cost) / price) * 100).toFixed(2) : '0.00';
        inventory.price = price.toFixed(2);
    }
}

function handlePricingGroupChangeForService(inventory) {
    const cost = parseFloat(model.inventory_item[0].cost) || 0;

    const group = pricingGroups.value.find(g => g.id === inventory.pricing_group_id);

    if (!group) {
        inventory.price = cost.toFixed(2);
        inventory.markup = '0.00';
        inventory.margin = '0.00';
    } else {
        let price = 0;
        if (group.type === '%') {
            price = cost * (1 + group.amount / 100);
            inventory.markup = parseFloat(group.amount).toFixed(2);
        } else if (group.type === '$') {
            price = cost + group.amount;
            inventory.markup = cost > 0 ? (((price - cost) / cost) * 100).toFixed(2) : '0.00';
        }

        inventory.price = parseFloat(price).toFixed(2);
        inventory.margin = price > 0 ? (((price - cost) / price) * 100).toFixed(2) : '0.00';
    }
}

function handleCostInput(event) {
    const val = parseFloat(event.target.value);
    model.inventory_item[0].cost = isNaN(val) || val < 0 ? 0.00 : val;
    if (model.type === 'service' && model.inventory_item[0]?.branch_inventory?.pricing_groups) {
        model.inventory_item[0].branch_inventory.pricing_groups.forEach((group) => {
            handlePricingGroupChangeForService(group);
        });
    }
}

</script>
