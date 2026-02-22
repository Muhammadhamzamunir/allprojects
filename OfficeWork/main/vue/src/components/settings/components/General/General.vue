<template>
    <div>
        <form @submit.prevent="handleSubmit">
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">General Information</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Use a permanent address where you can receive mail.</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-3">
                        <label for="time_format" class="block text-sm font-medium leading-6 text-gray-900">
                              Time Format
                          </label>
                        <div class="mt-2">
                            <select id="time_format" name="time_format" v-model="generalSetting.time_format" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                  <option value="h:i A">12-Hour (hh:mm A)</option>
                                  <option value="H:i">24-Hour (HH:MM)</option>
                              </select>
                        </div>
                    </div>
                    <div class="sm:col-span-3">
                        <label for="date_format" class="block text-sm font-medium leading-6 text-gray-900">
                              Date Format
                          </label>
                        <div class="mt-2">
                            <select id="date_format" name="date_format" v-model="generalSetting.date_format" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                  <option value="Y-MM-dd">ISO (YYYY-MM-DD)</option>
                                  <option value="MM/dd/yyyy">US (MM/DD/YYYY)</option>
                                  <option value="dd/MM/yyyy">European (DD/MM/YYYY)</option>
                              </select>
                        </div>
                    </div>
<!--                    <div class="sm:col-span-3">-->
<!--                        <label for="time_zone" class="block text-sm font-medium leading-6 text-gray-900">-->
<!--                              Time Zone-->
<!--                          </label>-->
<!--                        <div class="mt-2">-->
<!--                            <select id="time_zone" name="time_zone" v-model="generalSetting.time_zone" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">-->
<!--                                  <option v-for="zone in time_zone_list" :key="zone" :value="zone">{{zone}}</option>-->
<!--                              </select>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="sm:col-span-3">-->
<!--                        <label for="language" class="block text-sm font-medium leading-6 text-gray-900">-->
<!--                              Language-->
<!--                          </label>-->
<!--                        <div class="mt-2 w-full">-->
<!--                            <select id="language" name="language" v-model="generalSetting.language" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">-->
<!--                                  <option value="english">English (Default)</option>-->
<!--                              </select>-->
<!--                        </div>-->
<!--                    </div>-->
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Pricing</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Manage your default pricing and tax options.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                    <div class="sm:col-span-3">
                        <label for="currency" class="block text-sm font-medium leading-6 text-gray-900">
                            Default Currency
                          </label>
                        <div class="mt-2">
                            <select id="currency" name="currency" v-model="generalSetting.currency" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                  <option value="USD-$"> US Dollar (USD) - $</option>
                                  <option value="CAD-$">Canadian Dollar (CAD) - $</option>
                                  <option value="AUD-$">Australian Dollar (AUD) - $</option>
                                  <option value="EUR-€"> Euro (EUR) - €</option>
                                  <option value="GBP-£">British Pound (GBP) - £</option>
                                  <option value="AED-د.إ-">  Arabic Emirates Dirham (AED) - د.إ</option>
                                  <option value="JPY-¥">Japanese Yen (JPY) - ¥</option>
                              </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="price_format" class="block text-sm font-medium leading-6 text-gray-900">
                            Price Format
                          </label>
                        <div class="mt-2">
                            <select id="price_format" name="price_format" v-model="generalSetting.price_format" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                  <option value="2">Decimal (Two Places) - e.g., 123.45</option>
<!--                                  <option value="1"> Decimal (One Place) - e.g., 123.4</option>-->
<!--                                  <option value="0"> Integer (No Decimal) - e.g., 123</option>-->
                              </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="time_zone" class="block text-sm font-medium leading-6 text-gray-900">
                              Price Rounding
                          </label>
                        <div class="mt-2">
                            <select id="price_rounding" name="price_rounding" v-model="generalSetting.price_rounding" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600  sm:text-sm sm:leading-6">
                                  <option value="normal"> Normal - e.g., 23.374 will be 23.37</option>
                                  <option value="floor"> Floor - e.g., 23.374 will be 23.37</option>
                                  <option value="ceil"> Ceil - e.g., 23.374 will be  23.38</option>
                              </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="tax_in_price" class="block text-sm font-medium leading-6 text-gray-900">
                            Tax In Prices
                          </label>
                        <div class="mt-2 w-full">
                            <select id="tax_in_price" name="tax_in_price" v-model="generalSetting.tax_in_price" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                  <option value="inclusive">Inclusive</option>
                                  <option value="exclusive">Exclusive</option>
                              </select>
                        </div>
                    </div>

                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <div class="flex">
                        <h2 class="text-base font-semibold leading-7 text-gray-900 whitespace-nowrap">Inventory Costing</h2>
                        <span class="ml-2 pointer-events-none inline-flex whitespace-nowrap items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-xs font-medium text-blue-700">Coming Soon</span>
                    </div>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Select your inventory cost calculation method.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                    <div class="sm:col-span-6">
                        <label for="currency" class="block text-sm font-medium leading-6 text-gray-900">
                            Cost Method
                          </label>
                        <div class="mt-2">
                            <select  id="costing_method" name="costing_method" v-model="generalSetting.costing_method" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                  <option v-for="type in costingTypes" :key="type.value" :value="type.value">  {{ (type.value )}}</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <div class="flex">
                        <h2 class="text-base font-semibold leading-7 text-gray-900 whitespace-nowrap">Payroll</h2>
                        <span class="ml-2 pointer-events-none inline-flex whitespace-nowrap items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-xs font-medium text-blue-700">Coming Soon</span>
                    </div>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Set your payroll processing schedule.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                    <div class="sm:col-span-3">
                        <label for="day_Frequency" class="block text-sm font-medium leading-6 text-gray-900">Processing Day</label>
                        <select  id="Frequency" name="Frequency" class="block mt-2 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                            <option v-for="type in dayFrequencies" :key="type.value" :value="type.value">  {{ (type.name )}}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Date</label>
                        <div class="mt-2">
                            <VueDatePicker :enable-time-picker="false"  time-picker-inline  :format="$dateRangeFormat()" placeholder=""  :teleport="true" ></VueDatePicker>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Receipt Note</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Message to be printed on Receipt</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-6">
                        <label for="receipt_note" class="block text-sm font-medium leading-6 text-gray-900">
                            Note(s)
                          </label>
                        <div class="mt-2">
                                 <textarea rows="2" name="receipt_note" id="receipt_note" v-model="generalSetting.receipt_note" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Deposit</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Charge a deposit from your customers while booking a repair job.</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-6">
                        <div class="sm:col-span-3">
                            <label for="day_Frequency" class="block text-sm font-medium leading-6 text-gray-900">Deposit Value</label>
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 flex items-center">
                                    <select name="type" v-model="generalSetting.deposit_type" autocomplete="country" class="h-full w-16 rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
                                        <option value="%">%</option>
                                        <option value="$">$</option>
                                    </select>
                                </div>
                                <input type="number" step="any" name="amount" id="amount" v-model="generalSetting.deposit_amount" class="block pl-16 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                       placeholder="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3 mt-6">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Serial Numbers Templates</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">
                        Use {C:X} for counter (X = digit length) and date formats: {YYMMDD}, {DDMMYY}, or {MMDDYY}. 
                        Counter resets daily starting from 0. Keep under 16 characters for barcode printing. 
                        Allowed: A-Z, 0-9, dashes, underscores, slashes, commas, dots.
                    </p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-6">
                        <ValidatedInput type="text" name="product_serial_number_template" label="Inventory Serial Number Template"
                                                    placeholder="P-{C:4}-{YYMMDD}" v-model="generalSetting.product_serial_number_template" :isRequired="false" 
                                                    :validation-errors="productTemplateError ? [productTemplateError] : validation_errors?.product_serial_number_template" />
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-sm text-gray-500">Preview:</span>
                            <span v-if="loadingProductPreview" class="text-sm text-gray-400 italic">Generating...</span>
                            <span v-else-if="productTemplateError" class="text-sm text-red-600">
                                Invalid template
                            </span>
                            <span v-else-if="productSerialPreview" class="text-sm text-gray-600">
                                {{ productSerialPreview }}
                            </span>
                            <span v-else class="text-sm text-gray-400 italic">P-0001-251030</span>
                        </div>
                    </div>
                    <div class="sm:col-span-6">
                        <ValidatedInput type="text" name="asset_serial_number_template" label="Asset Serial Number Template"
                                                    placeholder="A-{C:4}-{YYMMDD}" v-model="generalSetting.asset_serial_number_template" :isRequired="false" 
                                                    :validation-errors="assetTemplateError ? [assetTemplateError] : validation_errors?.asset_serial_number_template" />
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-sm text-gray-500">Preview:</span>
                            <span v-if="loadingAssetPreview" class="text-sm text-gray-400 italic">Generating...</span>
                            <span v-else-if="assetTemplateError" class="text-sm text-red-600">
                                Invalid template
                            </span>
                            <span v-else-if="assetSerialPreview" class="text-sm text-gray-600">
                                {{ assetSerialPreview }}
                            </span>
                            <span v-else class="text-sm text-gray-400 italic">A-0001-251030</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3 items-center">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Repair Only Mode</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Enables a payment-free workflow, hiding register and sales features for repair-focused operations.</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-6">
                        <div class="sm:col-span-3">
                            <SwitchGroup  as="div" class=" flex gap-2 items-center cursor-pointer border-r border-gray-200">
                                <Switch  v-model="generalSetting.repair_only_mode"  :class="[generalSetting.repair_only_mode ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                    <span class="sr-only">Use setting</span>
                                    <span :class="[generalSetting.repair_only_mode ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                                      <span :class="[generalSetting.repair_only_mode ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                        <svg class="h-3 cursor-pointer w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                          <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                      </span>
                                      <span :class="[generalSetting.repair_only_mode ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                        <svg class="h-3 cursor-pointer w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                          <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                        </svg>
                                      </span>
                                     </span>
                                </Switch>
                                <SwitchLabel  as="span" class="text-sm" >
                                    <span class="block text-sm  text-gray-500">{{ generalSetting.repair_only_mode ? 'On' : 'Off' }}</span>
                                </SwitchLabel>
                            </SwitchGroup>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Hours of Operation</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Adjust your business hours to control when your business is open.</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-6">
                        <div class="space-y-3">
                            <div v-for="(day, index) in generalSetting.hours_of_operation" :key="index" class="grid grid-cols-[100px_auto_1fr] items-center gap-4">
                                <span class="text-sm font-medium text-gray-700">{{ day.day }}</span>
                                <SwitchGroup as="div" class="flex items-center gap-2">
                                    <Switch 
                                        v-model="day.isOpen" 
                                        :class="[day.isOpen ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                        <span class="sr-only">Toggle {{ day.day }}</span>
                                        <span :class="[day.isOpen ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                                            <span :class="[day.isOpen ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                <svg class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                                    <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                            <span :class="[day.isOpen ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                <svg class="h-3 w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                                    <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                                </svg>
                                            </span>
                                        </span>
                                    </Switch>
                                    <SwitchLabel as="span" class="text-sm w-14">
                                        <span class="text-gray-500">{{ day.isOpen ? 'Open' : 'Closed' }}</span>
                                    </SwitchLabel>
                                </SwitchGroup>
                                <div class="flex items-center gap-2 min-h-[40px]">
                                    <template v-if="day.isOpen">
                                        <input 
                                            type="text" 
                                            v-model="day.startTime"
                                            placeholder="9:00 AM"
                                            class="block w-24 border-0 border-b border-gray-300 py-1.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-indigo-600 focus:ring-0" />
                                        <span class="text-gray-400">-</span>
                                        <input 
                                            type="text" 
                                            v-model="day.endTime"
                                            placeholder="5:00 PM"
                                            class="block w-24 border-0 border-b border-gray-300 py-1.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-indigo-600 focus:ring-0" />
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Work Order Settings</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Configure default settings for work order features.</p>
                </div>
                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <!-- Unified Work Order Completion Settings -->
                    <div class="sm:col-span-6">
                        <div class="mb-4">
                            <h3 class="text-sm font-semibold leading-6 text-gray-900">Unified Work Order Completion</h3>
                            <p class="mt-1 text-xs text-gray-500">Configure a single status that triggers multiple completion actions at once.</p>
                        </div>
                        
                        <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">
                            Completion Status
                        </label>
                        <div class="mb-4">
                            <Listbox v-model="generalSetting.work_order_completion_status_id">
                                <div class="relative">
                                    <ListboxButton class="relative w-full cursor-pointer rounded-md bg-white py-2 pl-3 pr-10 text-left shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <span v-if="selectedCompletionStatus" class="flex items-center">
                                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white ring-1 ring-inset ring-white/20" :style="{ backgroundColor: selectedCompletionStatus.status_group?.color }">
                                                {{ selectedCompletionStatus.name }}
                                            </span>
                                        </span>
                                        <span v-else class="block truncate text-gray-400">Select a completion status</span>
                                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                        </span>
                                    </ListboxButton>
                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                        <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                            <template v-for="group in statusGroups" :key="group.id">
                                                <li class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 border-b border-gray-200">
                                                    {{ group.name }}
                                                </li>
                                                <ListboxOption v-for="status in group.statuses" :key="status.id" :value="status.id" v-slot="{ active, selected }">
                                                    <li :class="[active ? 'bg-gray-100' : '', 'relative cursor-pointer select-none py-2 pl-3 pr-9']">
                                                        <div class="flex items-center justify-between">
                                                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white ring-1 ring-inset ring-white/20" :style="{ backgroundColor: group.color }">
                                                                {{ status.name }}
                                                            </span>
                                                            <span v-if="selected" class="text-indigo-600">
                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                            </span>
                                                        </div>
                                                    </li>
                                                </ListboxOption>
                                            </template>
                                        </ListboxOptions>
                                    </transition>
                                </div>
                            </Listbox>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium leading-6 text-gray-900 mb-3">
                                Actions to Perform
                            </label>
                            <div class="space-y-3">
                                <div class="relative flex items-start">
                                    <div class="flex h-6 items-center">
                                        <input 
                                            v-model="completionActions.set_warranty_expiry" 
                                            type="checkbox" 
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                    </div>
                                    <div class="ml-3 text-sm leading-6">
                                        <label class="font-medium text-gray-900">Set warranty expiry date</label>
                                        <p class="text-gray-500 text-xs">Automatically calculate and set warranty expiry dates for items</p>
                                    </div>
                                </div>

                                <div class="relative flex items-start">
                                    <div class="flex h-6 items-center">
                                        <input 
                                            v-model="completionActions.mark_items_sold" 
                                            type="checkbox" 
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                    </div>
                                    <div class="ml-3 text-sm leading-6">
                                        <label class="font-medium text-gray-900">Mark items as sold (set sell_at)</label>
                                        <p class="text-gray-500 text-xs">Set sell_at timestamp for all serial numbers in quote items</p>
                                    </div>
                                </div>

                                <div class="relative flex items-start">
                                    <div class="flex h-6 items-center">
                                        <input 
                                            v-model="completionActions.deduct_inventory" 
                                            type="checkbox" 
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                    </div>
                                    <div class="ml-3 text-sm leading-6">
                                        <label class="font-medium text-gray-900">Deduct inventory quantity</label>
                                        <p class="text-gray-500 text-xs">Deduct in_order_qty from branch inventory stock</p>
                                    </div>
                                </div>

                                <div class="relative flex items-start">
                                    <div class="flex h-6 items-center">
                                        <input 
                                            v-model="completionActions.clear_location" 
                                            type="checkbox" 
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                    </div>
                                    <div class="ml-3 text-sm leading-6">
                                        <label class="font-medium text-gray-900">Clear asset location</label>
                                        <p class="text-gray-500 text-xs">Remove physical location tracking from shop/business inventory</p>
                                    </div>
                                </div>

                                <div class="relative flex items-start">
                                    <div class="flex h-6 items-center">
                                        <input 
                                            v-model="completionActions.pay_exceptional_commissions" 
                                            type="checkbox" 
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                    </div>
                                    <div class="ml-3 text-sm leading-6">
                                        <label class="font-medium text-gray-900">Pay product/service commissions</label>
                                        <p class="text-gray-500 text-xs">Apply exceptional commission rules from exceptional_commissions</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 grid-cols-1  flex items-center justify-end gap-x-6">
                <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                      Save
                  </button>
            </div>
        </form>
    </div>
</template>


<script setup>
import {ref, reactive, onMounted, watch, computed, inject} from 'vue';
import store from "../../../../store/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import {Switch, SwitchGroup, SwitchLabel, Listbox, ListboxButton, ListboxOptions, ListboxOption, ListboxLabel} from "@headlessui/vue";
import {CheckIcon, ChevronUpDownIcon} from "@heroicons/vue/24/outline";
let time_zone_list = computed( () =>store.state.app.timezones);
const statusGroups = computed(() => store.state.statusGroup.data || []);
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue';

// Serial number preview states
const productSerialPreview = ref('');
const assetSerialPreview = ref('');
const loadingProductPreview = ref(false);
const loadingAssetPreview = ref(false);
const productTemplateError = ref('');
const assetTemplateError = ref('');

function initialState() {
    return {
        time_format: '',
        time_zone: '',
        date_format: '',
        language: '',
        currency:'',
        price_format:'',
        price_rounding:'',
        tax_in_price:'',
        costing_method:'',
        receipt_note:'',
        repair_only_mode: false,
        deposit_type: "%",
        deposit_amount:0,
        product_serial_number_template: '',
        asset_serial_number_template: '',
        work_order_completion_status_id: null,
        work_order_completion_actions: {
            set_warranty_expiry: false,
            mark_items_sold: false,
            deduct_inventory: false,
            clear_location: false,
            pay_exceptional_commissions: false
        },
        hours_of_operation: [
            { day: 'Sunday', isOpen: false, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Monday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Tuesday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Wednesday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Thursday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Friday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' },
            { day: 'Saturday', isOpen: true, startTime: '9:00 AM', endTime: '5:00 PM' }
        ]
    }
}
const generalSetting = ref(initialState());
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'General', to: { name: 'GeneralSetting' }, current: true },
    ]);
    
    // Fetch status groups for the dropdowns
    fetchStatusGroups();
    
    const storeData = store.state.app.business_setting ?? {};
    // Merge store data with initial state, ensuring hours_of_operation has default values
    generalSetting.value = {
        ...initialState(),
        ...storeData,
        hours_of_operation: storeData.hours_of_operation || initialState().hours_of_operation
    };
})

watch(() =>  store.state.app.business_setting, (newVal, oldVal) => {
    if (newVal) {
        // Merge with initial state to ensure hours_of_operation exists
        generalSetting.value = {
            ...initialState(),
            ...newVal,
            hours_of_operation: newVal.hours_of_operation || initialState().hours_of_operation
        };
    }
})

const validation_errors = reactive({});

const costingTypes  =  [
   {value: 'fifo', default:false},
   {value: 'average', default:true}
]

const dayFrequencies = ref([
    {id: 1, name: 'First day of the month' , value: 'first_day_of_the_month'},
    {id: 2, name: 'Last day of the month', value: 'last_day_of_the_month'},
    {id: 3, name: 'Specific day of the month', value: 'specific_day_of_the_month'},
    {id: 4, name: 'Weekly', value: 'weekly'},
    {id: 4, name: 'Bi-weekly', value: 'biweekly'},
])

// Computed property to get selected completion status
const selectedCompletionStatus = computed(() => {
    if (!generalSetting.value.work_order_completion_status_id) return null;
    for (const group of statusGroups.value) {
        const status = group.statuses?.find(s => s.id === generalSetting.value.work_order_completion_status_id);
        if (status) return { ...status, status_group: group };
    }
    return null;
});

// Reactive object for completion actions with computed getter/setter
const completionActions = computed({
    get() {
        // Return the actions from generalSetting, or default values if null/undefined
        if (generalSetting.value.work_order_completion_actions && typeof generalSetting.value.work_order_completion_actions === 'object') {
            return generalSetting.value.work_order_completion_actions;
        }
        return {
            set_warranty_expiry: false,
            mark_items_sold: false,
            deduct_inventory: false,
            clear_location: false,
            pay_exceptional_commissions: false
        };
    },
    set(newValue) {
        // Update the generalSetting directly
        generalSetting.value.work_order_completion_actions = { ...newValue };
    }
});

// Initialize work_order_completion_actions if it's null on mount
onMounted(() => {
    if (!generalSetting.value.work_order_completion_actions) {
        generalSetting.value.work_order_completion_actions = {
            set_warranty_expiry: false,
            mark_items_sold: false,
            deduct_inventory: false,
            clear_location: false,
            pay_exceptional_commissions: false
        };
    }
});

function fetchStatusGroups() {
    store.dispatch('statusGroup/get', { url: `/status-groups?is_visible=true&groupable_type=work_order` })
        .catch(error => {
            console.error('Error fetching status groups:', error);
            store.dispatch('notification/showErrorNotification', { message: 'Error loading statuses' }, { root: true });
        });
}

function handleSubmit() {
    // Ensure work_order_completion_actions is never null
    const submitData = {
        ...generalSetting.value,
        work_order_completion_actions: generalSetting.value.work_order_completion_actions || {
            set_warranty_expiry: false,
            mark_items_sold: false,
            deduct_inventory: false,
            clear_location: false,
            pay_exceptional_commissions: false
        }
    };
    
    store.dispatch('settings/updateGeneralSettings', submitData).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        store.state.app.business_setting = data.data
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}

function handleCancel() {
    console.log('Form reset or navigation canceled');
}

// Separate debounce timers for each type
let productDebounceTimeout = null;
let assetDebounceTimeout = null;

// Validate template format - only allow A-Z, 0-9, dashes, underscores, slashes, commas, dots, spaces, and placeholders
function validateTemplate(template) {
    if (!template || template.trim() === '') {
        return { valid: true, error: '' };
    }
    
    // Check length
    if (template.length > 16) {
        return { valid: false, error: 'Template must be under 16 characters for barcode printing' };
    }
    
    // Check for common mistake: {C2} instead of {C:2}
    if (/\{C\d+\}/.test(template)) {
        return { valid: false, error: 'Counter format must be {C:X} with colon. Example: {C:2} not {C2}' };
    }
    
    // Remove valid placeholders temporarily for validation
    let testTemplate = template
        .replace(/\{C:\d+\}/g, '') // Remove {C:X} placeholders
        .replace(/\{YYMMDD\}/g, '') // Remove {YYMMDD}
        .replace(/\{DDMMYY\}/g, '') // Remove {DDMMYY}
        .replace(/\{MMDDYY\}/g, ''); // Remove {MMDDYY}
    
    // Check if remaining characters are valid (A-Z, a-z, 0-9, -, _, /, ,, ., space)
    const validPattern = /^[A-Za-z0-9\-_\/,.\s]*$/;
    if (!validPattern.test(testTemplate)) {
        return { valid: false, error: 'Invalid characters. Allowed: A-Z, 0-9, dashes, underscores, slashes, commas, dots' };
    }
    
    return { valid: true, error: '' };
}

// Fetch serial number preview for product
async function fetchProductSerialPreview() {
    const template = generalSetting.value.product_serial_number_template;
    
    // Don't fetch if template is empty
    if (!template || template.trim() === '') {
        productSerialPreview.value = '';
        productTemplateError.value = '';
        return;
    }

    // Validate template first
    const validation = validateTemplate(template);
    if (!validation.valid) {
        productSerialPreview.value = '';
        productTemplateError.value = validation.error;
        loadingProductPreview.value = false;
        return;
    }
    
    // Clear error if valid
    productTemplateError.value = '';

    try {
        loadingProductPreview.value = true;

        const response = await store.dispatch('inventory/getSerialNumbers', { 
            url: `serial-numbers?type=product&quantity=1&template=${encodeURIComponent(template)}` 
        });

        if (response.data && Array.isArray(response.data.data) && response.data.data.length > 0) {
            productSerialPreview.value = response.data.data[0].serial_number;
        }
    } catch (error) {
        console.error('Error fetching product serial preview:', error);
        productSerialPreview.value = '';
        productTemplateError.value = 'Invalid template format';
    } finally {
        loadingProductPreview.value = false;
    }
}

// Fetch serial number preview for asset
async function fetchAssetSerialPreview() {
    const template = generalSetting.value.asset_serial_number_template;
    
    // Don't fetch if template is empty
    if (!template || template.trim() === '') {
        assetSerialPreview.value = '';
        assetTemplateError.value = '';
        return;
    }

    // Validate template first
    const validation = validateTemplate(template);
    if (!validation.valid) {
        assetSerialPreview.value = '';
        assetTemplateError.value = validation.error;
        loadingAssetPreview.value = false;
        return;
    }
    
    // Clear error if valid
    assetTemplateError.value = '';

    try {
        loadingAssetPreview.value = true;

        const response = await store.dispatch('inventory/getSerialNumbers', { 
            url: `serial-numbers?type=asset&quantity=1&template=${encodeURIComponent(template)}` 
        });

        if (response.data && Array.isArray(response.data.data) && response.data.data.length > 0) {
            assetSerialPreview.value = response.data.data[0].serial_number;
        }
    } catch (error) {
        console.error('Error fetching asset serial preview:', error);
        assetSerialPreview.value = '';
        assetTemplateError.value = 'Invalid template format';
    } finally {
        loadingAssetPreview.value = false;
    }
}

// Debounced preview functions with separate timers
function debouncedProductPreview() {
    clearTimeout(productDebounceTimeout);
    productDebounceTimeout = setTimeout(() => fetchProductSerialPreview(), 500);
}

function debouncedAssetPreview() {
    clearTimeout(assetDebounceTimeout);
    assetDebounceTimeout = setTimeout(() => fetchAssetSerialPreview(), 500);
}

// Watch for template changes
watch(() => generalSetting.value.product_serial_number_template, (newVal) => {
    if (newVal) {
        loadingProductPreview.value = true;
        debouncedProductPreview();
    } else {
        productSerialPreview.value = '';
    }
}, { immediate: true });

watch(() => generalSetting.value.asset_serial_number_template, (newVal) => {
    if (newVal) {
        loadingAssetPreview.value = true;
        debouncedAssetPreview();
    } else {
        assetSerialPreview.value = '';
    }
}, { immediate: true });
</script>
