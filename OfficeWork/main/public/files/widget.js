

(function () {
    // Include Tailwind CSS
    const tailwindLink = document.createElement('link');
    tailwindLink.rel = 'stylesheet';
    tailwindLink.href = 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css';
    document.head.appendChild(tailwindLink);
    const style = document.createElement('style');
    style.innerHTML = `
      .dynamic-text-truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2 !important;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
      }
    ::-webkit-scrollbar {
      width: 4px;
    }
    ::-webkit-scrollbar-thumb {
      background-color: darkgray;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-track {
      background-color: #f1f1f1;
      border-radius: 10px;
    }
`;
    document.head.appendChild(style);
    const currentScript = document.currentScript;
    const key = currentScript.getAttribute('data-key');

    if (!key) {
        console.error('Application key is missing. Please provide a valid key.');
        return;
    }

    // Create the widget container
    const widgetContainer = document.createElement('div');
    widgetContainer.className = 'booking-widget-container max-w-6xl overflow-y-auto rounded-lg ring-1 ring-gray-200 mx-auto bg-white p-12 py-12 mt-2 flex flex-col';
    widgetContainer.style = 'height: 700px;';

    widgetContainer.innerHTML = `
    <nav aria-label="Progress">
        <ol role="list" id="step-indicator" class="flex justify-center items-start rounded md:space-y-0"></ol>
    </nav>
    <div id="content-container" class="flex-1 overflow-auto relative  rounded-md"></div>
`;


    const outerContainer = document.createElement('div');
    outerContainer.className = 'max-w-full mx-auto ';
    outerContainer.appendChild(widgetContainer);
    document.body.appendChild(outerContainer);
    // let url = 'https://app.fixitize.com/';
    // let url = 'https://app.fixitize.space/';
    let url = 'http://localhost:8000/';
    let registries = [];
    let selectedType = null;
    let selectedCategory = null;
    let selectedBrand = null;
    let selectedModel = null;
    let selectedVariant = null;
    let currentStep = 0;
    let selectedIssues= [];
    let selectedServices = [];
    let selectedDate = new Date();
    let selectedTimeSlot = null;
    let issues = [];
    let services = [];
    let branches = []
    let is_form_submitted = false;
    let otherCategory = null;
    let  otherBrand = null;
    let otherModel = null;
    let otherVariant = null;
    let selectedBranchId = null;
    let validationErrors = {};
    let orderTypes =  [];
    let selectedOrderType = null;
    let businessSettings = null;
    let hoursOfOperation = [];
    
    async function fetchBusinessSettings() {
        try {
            const response = await fetch(`${url}business-settings?key=${key}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            businessSettings = data;
            
            if (data && data.hours_of_operation && Array.isArray(data.hours_of_operation)) {
                hoursOfOperation = data.hours_of_operation;
            } else {
                hoursOfOperation = getDefaultWorkingHours();
            }
        } catch (error) {
            console.error('Error fetching business settings:', error);
            hoursOfOperation = getDefaultWorkingHours();
        }
    }
    
    function getDefaultWorkingHours() {
        return [
            { "day": "Sunday", "isOpen": false, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Monday", "isOpen": true, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Tuesday", "isOpen": true, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Wednesday", "isOpen": true, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Thursday", "isOpen": true, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Friday", "isOpen": true, "endTime": "5:00 PM", "startTime": "9:00 AM" },
            { "day": "Saturday", "isOpen": false, "endTime": "5:00 PM", "startTime": "9:00 AM" }
        ];
    }
    
    function resetAll() {
        setTimeout(()=>{
            const changeBtn = document.getElementById('resetAll');
            if (changeBtn) {
                changeBtn.addEventListener('click', function (event) {
                    event.preventDefault();
                    selectedBrand = null;
                    selectedModel = null;
                    selectedVariant = null;
                    selectedIssues = [];
                    selectedServices = [];
                    selectedType = null
                    currentStep = 0;
                    selectedOrderType = null
                    selectedCategory= null
                    selectedDate = new Date();
                    selectedTimeSlot= null
                    selectedBranchId = null
                    is_form_submitted = false;
                    validationErrors = {};
                    resetOtherInputValues()
                    selectedIssues = [];
                    selectedServices = [];
                    showStep(currentStep);
                    renderStepContent(currentStep)
                });
            }
        }, 1000)
        return ''
    }
    async function fetchBrands() {
        try {
            const response = await fetch(`${url}directories?key=${key}`);
            registries = await response.json();
            await fetchBusinessSettings();
            renderContent();
        } catch (error) {
            console.error('Error fetching brands:', error);
        }
    }
    async function fetchIssuesAndRender() {
        try {
            const response = await fetch(`${url}issues?key=${key}`);
             issues = await response.json();
            return generateIssuesList(issues, 'issue');
        } catch (error) {
            console.error("Error fetching issues:", error);
            return "<p>Error loading issues. Please try again later.</p>";
        }
    }
    async function fetchServicesAndRender() {
        try {
            const response = await fetch(`${url}services?key=${key}`);
            services = await response.json();
            return generateServicesList(services, 'service');
        } catch (error) {
            console.error("Error fetching services:", error);
        }
    }
    async function fetchOrderTypesAndRender() {
        try {
            // const response = await fetch(`${url}order-types?key=${key}`);
            // const RespondedorderTypes = await response.json();
            const RespondedorderTypes = [
                "Standard",
                "Drop-Off",
                "Walk-In",
                "Pickup",
                "Curb Side",
                "On-Site"
            ]
             if(RespondedorderTypes.length > 0){
                 selectedOrderType = RespondedorderTypes[0];
             }
            return generateAppointmentCalendar(RespondedorderTypes, 'orderTypes');
        } catch (error) {
            console.error("Error fetching issues:", error);
            return "<p>Error loading issues. Please try again later.</p>";
        }
    }
    async function fetchBranchesAndRender() {
        try {
            const response = await fetch(`${url}branches?key=${key}`);
            branches = await response.json();
            if (branches.length > 0) {
                selectedBranchId = branches[0].id;
            }
            return generateDetailsForm(branches, selectedBranchId);
        } catch (error) {
            console.error("Error fetching issues:", error);
            return "<p>Error loading Branches. Please try again later.</p>";
        }
    }
    function  addEventListenerOnLocationSelect(){
        setTimeout(()=>{
            const inputElement = document.getElementById("branchSelect");
            if(inputElement){
                inputElement.addEventListener("change", function(event) {
                    selectedBranchId = event.target.value;
                    let form = document.getElementById(`detailsFormContainer`);
                    if(form) form.innerHTML = generateDetailsForm(branches, event.target.value);
                });
            }
        },1000)
        return ''
    }
    function getDeviceImage(registries, selectedCategory, selectedBrand, selectedModel, selectedVariant) {
        const categoryNode = registries[selectedCategory];
        const brandNode = categoryNode?.children?.[selectedBrand];
        const modelNode = brandNode?.children?.[selectedModel];
        const variantNode = modelNode?.children?.[selectedVariant];
        const safeContent = (node) => {
            try {
                return node?.image ? JSON.parse(node.image)?.content : undefined;
            } catch (e) {
                return undefined;
            }
        };
        const imageSrc = safeContent(variantNode?.image)?.content
            || safeContent(modelNode?.image)?.content
            || safeContent(brandNode?.image)?.content
            || safeContent(categoryNode?.image)?.content
            || `${url}assets/img/placeHolder.jpg`;

        return imageSrc;
    }
    function changeDevice() {
        setTimeout(()=>{
            const changeBtn = document.getElementById('changeDevice');
            if (changeBtn) {
                changeBtn.addEventListener('click', function (event) {
                    event.preventDefault();
                    selectedBrand = null;
                    selectedModel = null;
                    selectedVariant = null;
                    currentStep = 1;
                    showStep(currentStep);
                    renderStepContent(currentStep)
                });
            }
        }, 1000)
        return ''
    }

    function changeAppointment() {
        setTimeout(()=>{
            const changeBtn = document.getElementById('changeAppointment');
            if (changeBtn) {
                changeBtn.addEventListener('click', function (event) {
                    event.preventDefault();
                    currentStep = 7;
                    showStep(currentStep);
                    renderStepContent(currentStep)
                });
            }
        }, 1000)
        return ''
    }
    function renderContent() {
        showStep(currentStep);
        renderStepContent(currentStep)
        addEventListeners(currentStep === 0 ? 'type' : (currentStep === 1 ? 'category' : (currentStep === 2 ? 'brand' : currentStep === 3 ? 'model' : currentStep === 4 ? 'variant': currentStep === 5 ? 'issue' : currentStep === 6 ? 'service' : '')));
    }
    function generateTypeList(type, selectedItem) {
        const ringClass1 = selectedItem === 'estimate' ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200';
        const ringClass2 = selectedItem === 'booking' ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200';
        const ringClass3 = selectedItem === 'tracker' ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200';
        return `

         <ul class="${type}-list items-center justify-center flex flex-wrap gap-6 h-full flex-1 " >
            <li class="cursor-pointer px-4 w-64 py-12 rounded-lg bg-white text-center  ring-on-hover ${ringClass1}" data-${type}="0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-12 w-12 mx-auto text-gray-700">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>

                <span class="text-sm mt-2 font-medium text-center">Request Quote/Estimate</span>
            </li>

            <li class="cursor-pointer px-4 w-64  py-12 rounded-lg bg-white text-center  ring-on-hover ${ringClass2}" data-${type}="1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-12 w-12 mx-auto text-gray-700">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                </svg>

                <span class="text-sm mt-2 font-medium text-center">Book an Appointment</span>
            </li>
            <li class="cursor-pointer px-4 w-64  py-12 rounded-lg bg-white text-center  ring-on-hover ${ringClass3}" data-${type}="2">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-12 w-12 mx-auto text-gray-700">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.5-7.5 10.5-7.5 10.5S4.5 18 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>


                <span class="text-sm mt-2 font-medium text-center">Track Order</span>
            </li>
        </ul>
    `;
    }

    function generateTracker() {
        return `
       <div id="trackerSearch" class="w-2/3 mx-auto mt-10 flex flex-col">
            <label for="trackingIdInput" class="block text-sm font-medium text-gray-900 mb-2">Tracking ID <span class="text-red-600">*</span></label>

            <div class="flex">
                <input type="text" id="trackingIdInput" name="trackingId" placeholder="Enter Tracking ID"
                    class="flex-grow bg-white px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" />
            </div>

             <div id="trackingResult" class="mt-4 text-center text-sm text-gray-700"></div>
        </div>
    `;
    }

    function generateSelectionList(list, type, selectedItem, fullList = []) {
        return `
   <div class="overflow-y-auto py-4"  style="max-height: 600px;">
        <ul class="${type}-list flex items-center justify-center flex-wrap gap-5 px-1">
            ${list.map((item, index) => {
            // i have stored the index of the selected item thats wrong but change in future
            const indexInFullList = fullList.findIndex(fullItem => fullItem.id === item.id) || index;
            const finalIndex = indexInFullList === -1 ? index : indexInFullList;
            const isSelected = selectedItem && selectedItem.id === item.id;
            const ringClass = isSelected ? 'ring-2 ring-indigo-600' : '';
            return `
                    <li class="cursor-pointer px-4 py-2 h-32 w-40 sm:w-48 flex flex-col items-center justify-center rounded-lg bg-white text-center ring-1 ring-gray-200  ring-on-hover ${ringClass}" data-${type}="${finalIndex}" data-id="${item.id}">
                        <img class="mx-auto h-16 w-16 border-none rounded object-contain overflow-clip" src="${JSON.parse(item.image)?.content || `${url}assets/img/placeHolder.jpg`}" alt="${item.name}" />
                        <span class="text-sm mt-2 font-medium text-center text-truncate  dynamic-text-truncate">${item.name}</span>
                    </li>
                `;
        }).join('')}

            ${(() => {
            const isSelected = selectedItem && selectedItem === '-1';
            const ringClass = isSelected ? 'ring-2 ring-indigo-600' : '';
            return `
                    <li class="cursor-pointer flex h-32 w-40 sm:w-48  flex-col items-center justify-center  px-12 py-10 rounded-lg bg-white text-center ring-1 ring-gray-200 ring-on-hover ${ringClass}" data-${type}="-1">
                    <span class="text-sm   font-medium text-center py-1">Other</span>
                </li>
                `;
        })()}
        </ul>
        </div>
    `;
    }


    function generateIssuesList(list, type) {
        return `
       <div class="overflow-y-auto  py-4" style="max-height: 600px;">
        <ul class="${type}-list items-center justify-center flex flex-wrap gap-5 px-1">
            ${list.map((item, index) => {
            const isSelected = selectedIssues.some(issue => parseInt(issue, 10) === parseInt(item.id, 10));
            const ringClass = isSelected ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200';
            return `
                    <li class="cursor-pointer px-4 py-4 h-32 w-40 sm:w-48 flex flex-col items-center justify-center rounded-lg bg-white text-center  ${ringClass}" data-${type}="${index}"  data-id="${item.id}">
                        <span class="text-sm font-medium text-center text-truncate  dynamic-text-truncate">${item.name}</span>
                    </li>
                `;
        }).join('')}
        </ul>
      </div>

           <div class="my-3 flex items-center justify-center flex-col mt-4 w-full " id="issues_textarea ">
               <div class="md:w-1/2 w-72 mx-auto">
                <label  class="block text-sm font-medium text-gray-900 mt-4">Explain Your
                    Issue</label>
                <textarea rows="2" name="issueNote" id="issueNote"
                          class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
                </div>
            </div>
    `;
    }
    function generateServicesList(services, type) {
        return `
        <div class="overflow-y-auto py-4" style="max-height: 600px;">
            <ul class="${type}-list flex flex-col gap-y-3 px-1">
                ${services.map((service, index) => {
                    const isSelected = selectedServices.some(s => s === service.id);
                    const ringClass = isSelected ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200';
                    return `<li class="cursor-pointer p-4 flex flex-col items-start justify-center rounded-lg bg-white text-left ${ringClass}" data-${type}="${index}" data-id="${service.id}">
                        <span class="text-sm font-medium text-center text-truncate mb-1 dynamic-text-truncate">${service.name}</span>
                        <p class="text-sm text-gray-500">$${service?.inventory_item[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0}</p>
                    </li>`;
                }).join('')}
            </ul>
        </div>
        `;
    }

    async function generateAppointmentCalendar(orderTypes, type) {
        const category = registries[selectedCategory]?.name || otherCategory || '';
        const brand = registries[selectedCategory]?.children[selectedBrand]?.name || otherBrand || '';
        const model = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.name || otherModel || '';
        const variant = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.children[selectedVariant]?.name || otherVariant || '';

        const deviceName = [category, brand, model, variant].filter(Boolean).join(' ');
        const imageUrl = getDeviceImage(registries, selectedCategory, selectedBrand, selectedModel, selectedVariant);
        return `
                  <div id="calendar-container" class="w-full h-full overflow-y-auto">
          <div class="flex flex-col md:flex-row md:space-x-6">
            <!-- Left Section: Booking Flow -->
            <div class="md:w-2/3 w-full">
              <h1 class="text-base font-semibold pb-3">Booking Options</h1>
              <div class="flex flex-col md:flex-row gap-4 mb-4 ml-1">
                <div class="flex-1">
                  <label class="text-sm font-semibold text-gray-900">Type</label>
                  <select id="orderTypeDropdown"
                    class="w-full mt-2 rounded-md bg-white py-2.5 pl-3 pr-8 outline-none text-base text-gray-700 border border-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                    ${orderTypes.map(orderType => `<option value="${orderType}">${orderType}</option>`).join('')}
                  </select>
                </div>
                <div class="flex-1"> </div>
              </div>
                <label class="text-sm font-semibold text-gray-900  px-1">Time and Date</label>
              <!-- Calendar Section -->
              <div class="bg-white py-2 p-4">

                <div class="flex items-center justify-between mb-4">
                  <button id="prevMonthBtn" class="p-2 text-gray-600 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                  </button>
                  <div id="currentMonth" class="text-base font-semibold text-gray-900"></div>
                  <button id="nextMonthBtn" class="p-2 text-gray-600 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                  </button>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-xs text-gray-600 mb-3">
                  <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                </div>
                <div id="calendarGrid" class="grid grid-cols-7 gap-1 text-sm"></div>
              </div>

              <!-- Time Slots -->
              <div id="timeSlotsSection" class="">
                <p class="text-sm font-semibold text-center text-gray-900 mb-2 px-1"><span id="selectedDate"></span></p>
                <div id="timeSlots" class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-1 px-1"></div>
              </div>
               <div class="w-full px-1 pb-1 mt-4">
                  <label class="text-sm font-semibold  text-gray-900">Notes (If Any)</label>
                  <textarea  row="2" id="appointmentNote"
                    class="block w-full mt-2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" style="height:42px !important"></textarea>
                </div>
            </div>

            <!-- Right Section: Summary -->
            <div class="md:w-1/3 w-full bg-white pt-0 p-4 mt-6 md:mt-0">
              <h1 class="text-base font-semibold mb-3">Summary</h1>
              <div class="flex flex-col   w-full">
               <!-- Product Information -->
            <div class="flex gap-3 items-center border-b p-3">
                <img src="${imageUrl}" alt="Product Image" class="h-24 border-none w-24 rounded-md object-contain overflow-clip ">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900">${deviceName}</p>
                    <p class="text-sm text-gray-700">${selectedIssues.map(issueId => issues.find((i)=> i.id === parseInt(issueId, 10))?.name).join(', ') || 'Not Selected'}</p>
                    <a id="changeDevice" class="text-indigo-600 text-sm cursor-pointer font-medium hover:underline">Change</a>
                </div>
            </div>
          <div class="flex gap-3 flex-col border-b p-3">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900 mb-2">Services</p>
                    ${selectedServices.length > 0 ? 
                        selectedServices.map(serviceId => {
                            const service = services.find((s)=> s.id === serviceId);
                            const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                            return `<div class="flex justify-between text-sm text-gray-700 my-2">
                                <span>${service?.name || 'Unknown'}</span>
                                <span>$${parseFloat(price).toFixed(2)}</span>
                            </div>`;
                        }).join('') + 
                        `<div class="flex justify-between text-sm font-semibold text-gray-900 mt-2 pt-2 border-t">
                            <span>Total</span>
                            <span>$${selectedServices.reduce((total, serviceId) => {
                                const service = services.find((s)=> s.id === serviceId);
                                const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                                return total + parseFloat(price);
                            }, 0).toFixed(2)}</span>
                        </div>`
                    : '<p class="text-sm text-gray-700">Not Selected</p>'}
                </div>
            </div>
            <!-- Date/Time -->


            <!-- Reschedule Note -->
            <div class="text-sm text-gray-700 py-3">
                <p class="font-semibold text-smtext-gray-900 mb-1">Need to reschedule?</p>
                <p class="text-sm text-gray-700">We get it! No need to cancel—just walk in anytime if you still need help.</p>
            </div>
            </div>
            </div>
          </div>
        </div>
 ${changeDevice()}

            `;

    }
    const countries = [
        { code: "+1", name: "USA" },
        { code: "+1", name: "Canada" },
        { code: "+7", name: "Russia" },
        { code: "+20", name: "Egypt" },
        { code: "+27", name: "South Africa" },
        { code: "+30", name: "Greece" },
        { code: "+31", name: "Netherlands" },
        { code: "+32", name: "Belgium" },
        { code: "+33", name: "France" },
        { code: "+34", name: "Spain" },
        { code: "+36", name: "Hungary" },
        { code: "+39", name: "Italy" },
        { code: "+40", name: "Romania" },
        { code: "+41", name: "Switzerland" },
        { code: "+43", name: "Austria" },
        { code: "+44", name: "United Kingdom" },
        { code: "+45", name: "Denmark" },
        { code: "+46", name: "Sweden" },
        { code: "+47", name: "Norway" },
        { code: "+48", name: "Poland" },
        { code: "+49", name: "Germany" },
        { code: "+51", name: "Peru" },
        { code: "+52", name: "Mexico" },
        { code: "+53", name: "Cuba" },
        { code: "+54", name: "Argentina" },
        { code: "+55", name: "Brazil" },
        { code: "+56", name: "Chile" },
        { code: "+57", name: "Colombia" },
        { code: "+58", name: "Venezuela" },
        { code: "+60", name: "Malaysia" },
        { code: "+61", name: "Australia" },
        { code: "+62", name: "Indonesia" },
        { code: "+63", name: "Philippines" },
        { code: "+64", name: "New Zealand" },
        { code: "+65", name: "Singapore" },
        { code: "+66", name: "Thailand" },
        { code: "+81", name: "Japan" },
        { code: "+82", name: "South Korea" },
        { code: "+84", name: "Vietnam" },
        { code: "+86", name: "China" },
        { code: "+90", name: "Turkey" },
        { code: "+91", name: "India" },
        { code: "+92", name: "Pakistan" },
        { code: "+93", name: "Afghanistan" },
        { code: "+94", name: "Sri Lanka" },
        { code: "+95", name: "Myanmar" },
        { code: "+98", name: "Iran" },
        { code: "+212", name: "Morocco" },
        { code: "+213", name: "Algeria" },
        { code: "+216", name: "Tunisia" },
        { code: "+218", name: "Libya" },
        { code: "+220", name: "Gambia" },
        { code: "+221", name: "Senegal" },
        { code: "+222", name: "Mauritania" },
        { code: "+223", name: "Mali" },
        { code: "+224", name: "Guinea" },
        { code: "+225", name: "Ivory Coast" },
        { code: "+226", name: "Burkina Faso" },
        { code: "+227", name: "Niger" },
        { code: "+228", name: "Togo" },
        { code: "+229", name: "Benin" },
        { code: "+230", name: "Mauritius" },
        { code: "+231", name: "Liberia" },
        { code: "+232", name: "Sierra Leone" },
        { code: "+233", name: "Ghana" },
        { code: "+234", name: "Nigeria" },
        { code: "+235", name: "Chad" },
        { code: "+236", name: "Central African Republic" },
        { code: "+237", name: "Cameroon" },
        { code: "+238", name: "Cape Verde" },
        { code: "+239", name: "São Tomé and Príncipe" },
        { code: "+240", name: "Equatorial Guinea" },
        { code: "+241", name: "Gabon" },
        { code: "+242", name: "Republic of the Congo" },
        { code: "+243", name: "Democratic Republic of the Congo" },
        { code: "+244", name: "Angola" },
        { code: "+245", name: "Guinea-Bissau" },
        { code: "+246", name: "British Indian Ocean Territory" },
        { code: "+247", name: "Ascension Island" },
        { code: "+248", name: "Seychelles" },
        { code: "+249", name: "Sudan" },
        { code: "+250", name: "Rwanda" },
        { code: "+251", name: "Ethiopia" },
        { code: "+252", name: "Somalia" },
        { code: "+253", name: "Djibouti" },
        { code: "+254", name: "Kenya" },
        { code: "+255", name: "Tanzania" },
        { code: "+256", name: "Uganda" },
        { code: "+257", name: "Burundi" },
        { code: "+258", name: "Mozambique" },
        { code: "+260", name: "Zambia" },
        { code: "+261", name: "Madagascar" },
        { code: "+262", name: "Réunion" },
        { code: "+263", name: "Zimbabwe" },
        { code: "+264", name: "Namibia" },
        { code: "+265", name: "Malawi" },
        { code: "+266", name: "Lesotho" },
        { code: "+267", name: "Botswana" },
        { code: "+268", name: "Eswatini" },
        { code: "+269", name: "Comoros" },
        { code: "+290", name: "Saint Helena" },
        { code: "+291", name: "Eritrea" },
        { code: "+297", name: "Aruba" },
        { code: "+298", name: "Faroe Islands" },
        { code: "+299", name: "Greenland" }
    ];




    function initializeOrderTypeSelection() {
        const dropdown = document.getElementById('orderTypeDropdown');

        if (selectedOrderType) {
            dropdown.value = selectedOrderType;
        }

        dropdown.addEventListener('change', function () {
            selectedOrderType = this.value;
        });
    }
    function generateDetailsForm(branches, branchId) {
        const category = registries[selectedCategory]?.name || otherCategory || '';
        const brand = registries[selectedCategory]?.children[selectedBrand]?.name || otherBrand || '';
        const model = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.name || otherModel || '';
        const variant = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.children[selectedVariant]?.name || otherVariant || '';
        const location = branches.find((branch)=> branch.id === branchId)
        const deviceName = [category, brand, model, variant].filter(Boolean).join(' ');
        const imageUrl = getDeviceImage(registries, selectedCategory, selectedBrand, selectedModel, selectedVariant);
        const countryOptions = countries.map(country =>
            `<option value="${country.code}">${country.code} (${country.name})</option>`
        ).join('');
        return `

    <div class="flex gap-6 flex-col overflow-y-auto" id="detailsFormContainer">
       <div id="detailsForm" class="flex gap-6 flex-col lg:flex-row items-center lg:items-start justify-center ">
        <form>

           <div class="flex flex-col md:w-2/3 w-full px-1" >
           <h1 class="text-base font-semibold mb-3">Personal Details</h1>

<!--              <div class="relative mt-5">-->
<!--                    <div class="relative flex justify-center">-->
<!--                        <span class="bg-white px-2 text-sm text-gray-500 z-40" style="background-color: white !important"> Persoanl Information</span>-->
<!--                    </div>-->
<!--                     <div class=" absolute inset-0 flex items-center" aria-hidden="true">-->
<!--                        <div class="w-full border-t border-gray-300" />-->
<!--                    </div>-->
<!--              </div>-->
<!--            </div>-->
            <p class="text-red-600 text-sm" data-field="other"></p>
            <div class="flex space-x-4">
                <div class="w-full">
                    <label class="block text-sm  font-medium mb-2 text-gray-900">First Name <span  class="text-red-600 text-[15px]">*</span></label>
                    <input type="text" name="first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                    <p class="text-red-600 text-sm" data-field="customer.first_name"></p>
                </div>
                <div class="w-full">
                    <label class="block text-sm  font-medium mb-2 text-gray-900">Last Name</label>
                    <input type="text" name="last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" >
                     <p class="text-red-600 text-sm" data-field="customer.last_name"></p>
                </div>
            </div>
            <label class="block mt-4 text-sm font-medium mb-2 text-gray-900">Email <span class="text-red-600 text-[15px]">*</span></label>
            <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
            <p class="text-red-600 text-sm" data-field="customer.email"></p>
            <label class="block mt-4 text-sm font-medium mb-2 text-gray-900">Phone</label>
            <div class="flex space-x-2">
                <select name="countryCode" class="px-3 w-32 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    ${countryOptions}
                </select>
                <input type="tel" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Your phone number" >
            </div>
             <p class="text-red-600 text-sm" data-field="customer.phone"></p>
            <label class="block mt-4 text-sm font-medium mb-2 text-gray-900">Address</label>
            <input type="text" name="address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" >
            <p class="text-red-600 text-sm" data-field="customer.address"></p>

                        <div class="relative my-4">
                   <div class="relative flex justify-center">
                        <span class="bg-white px-2 text-sm text-gray-500 z-40" style="background-color: white !important">Location
                            </span>
                    </div>
                     <div class=" absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-gray-300" />
                    </div>
                </div>
            </div>
              <label class="block text-sm font-medium text-gray-900">Location <span  class="text-red-600 text-[15px]">*</span></label>
              <div class="mt-2">
                <select data-field="branch" name="branch" id="branchSelect" class="w-full bg-white px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                ${branches.map((branch, index) => `
                    <option value="${branch.id}" ${branch.id === branchId  ? 'selected' : ''}>${branch.branch_name}</option>
                `).join('')}
                </select>
              </div>
            </div>
        </form>
          <div class="md:w-1/3 w-full bg-white pt-0  p-4 mt-6 md:mt-0">
              <h1 class="text-base font-semibold mb-3">Summary</h1>
              <div class="flex flex-col   w-full">
               <!-- Product Information -->
            <div class="flex gap-3 items-center border-b p-3">
                <img src="${imageUrl}" alt="Product Image" class="h-24 border-none w-24 rounded-md object-contain overflow-clip ">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900">${deviceName}</p>
                    <p class="text-sm text-gray-700">${selectedIssues.map(issueId => issues.find((i)=> i.id === parseInt(issueId, 10))?.name).join(', ') || 'Not Selected'}</p>
                    <a id="changeDevice" class="text-indigo-600 text-sm cursor-pointer font-medium hover:underline">Change</a>
                </div>
            </div>
            <div class="flex gap-3 flex-col border-b p-3">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900 mb-2">Services</p>
                    ${selectedServices.length > 0 ? 
                        selectedServices.map(serviceId => {
                            const service = services.find((s)=> s.id === serviceId);
                            const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                            return `<div class="flex justify-between text-sm text-gray-700 my-2">
                                <span>${service?.name || 'Unknown'}</span>
                                <span>$${parseFloat(price).toFixed(2)}</span>
                            </div>`;
                        }).join('') + 
                        `<div class="flex justify-between text-sm font-semibold text-gray-900 mt-2 pt-2 border-t">
                            <span>Total</span>
                            <span>$${selectedServices.reduce((total, serviceId) => {
                                const service = services.find((s)=> s.id === serviceId);
                                const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                                return total + parseFloat(price);
                            }, 0).toFixed(2)}</span>
                        </div>`
                    : '<p class="text-sm text-gray-700">Not Selected</p>'}
                </div>
            </div>

            <!-- Date/Time -->
            <div class="${selectedType === 'booking' ? 'flex' : 'hidden'} gap-3 border-b p-3 items-start">
                <div class="mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <!-- Outer Calendar Box -->
                          <rect x="3" y="4" width="18" height="17" rx="2" ry="2" stroke="currentColor" stroke-width="1.5" fill="none"/>

                          <!-- Header Divider -->
                          <line x1="3" y1="9" x2="21" y2="9" stroke="currentColor" stroke-width="1.5"/>

                          <!-- Top Binding Rings -->
                          <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                          <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>

                          <!-- Calendar Dots (representing days) -->
                          <circle cx="7.5" cy="12" r="1" fill="currentColor"/>
                          <circle cx="12" cy="12" r="1" fill="currentColor"/>
                          <circle cx="16.5" cy="12" r="1" fill="currentColor"/>
                          <circle cx="7.5" cy="16" r="1" fill="currentColor"/>
                          <circle cx="12" cy="16" r="1" fill="currentColor"/>
                          <circle cx="16.5" cy="16" r="1" fill="currentColor"/>
                        </svg>

                </div>
                <div class="flex-1 text-sm">
                    <p class="text-sm font-semibold text-gray-900" id="selectedDateTime">${new Date(selectedDate).toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' })}</p>
                    <p class="text-sm text-gray-700">${selectedTimeSlot || ''}</p>
                    <p class="text-sm text-gray-700">${selectedOrderType || ''}</p>
                    <p class="text-sm text-gray-700">Due Now ($0.00)</p>
                    <a id="changeAppointment" class="text-indigo-600 cursor-pointer text-sm font-medium hover:underline">Change</a>
                </div>
            </div>

            <!-- Location -->
            <div class="flex gap-3 border-b p-3 items-start">
                <div class="mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7   text-gray-700" fill="none" viewBox="0 0 28 28" stroke="currentColor">
                      <!-- Outer Pin Shape -->
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
                      <!-- Inner Circle (pin center) -->
                      <circle cx="12" cy="11" r="2.5" stroke="currentColor" stroke-width="1.5" fill="none"/>
                    </svg>

                </div>
               <div class="flex-1 text-sm">
                    <p class="text-sm font-semibold text-gray-900">Location</p>
                    <div class="text-sm text-gray-700">
                           <p class="text-sm text-gray-700">
                                ${
                                        selectedBranchId
                                            ? [location.address, location.city, location.state, location.postcode]
                                                .filter(Boolean)
                                                .join(', ')
                                            : 'Not Selected'
                                }
                            </p>


                        <p class="text-sm text-gray-700">
                           ${selectedBranchId && location.branch_email ? location.branch_email : ''}
                        </p>
                         <p class="underline text-sm text-gray-700">
                               ${selectedBranchId && location.branch_phone ? location.branch_phone : ''}
                         </p>
                    </div>
                </div>

            </div>

            <!-- Reschedule Note -->
            <div class="text-sm text-gray-700 py-3">
                <p class="text-sm font-semibold text-gray-900 mb-1">Need to reschedule?</p>
                <p class="text-sm text-gray-700">We get it! No need to cancel—just walk in anytime if you still need help.</p>
            </div>
            </div>
            </div>
      </div>
    </div>
     ${addEventListenerOnLocationSelect()}
      ${changeDevice()}
       ${changeAppointment()}
    `;
    }
    function renderErrorMessage(message) {
        return `
        <div class="rounded-md bg-red-50 p-4">
            <div class="flex items-center">
                <div class="shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10zm3.53-13.47a.75.75 0 00-1.06-1.06L12 10.94 9.53 8.47a.75.75 0 00-1.06 1.06L10.94 12l-2.47 2.47a.75.75 0 101.06 1.06L12 13.06l2.47 2.47a.75.75 0 101.06-1.06L13.06 12l2.47-2.47z" clip-rule="evenodd"/>
                    </svg>
                </div>

                <div class="ml-3">
                    <div class="text-sm text-red-700">
                        <p>${message}</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    }

    function submitTracker(){
                const trackingId = document.getElementById('trackingIdInput')?.value?.trim();
                const resultDiv = document.getElementById('trackingResult');

                resultDiv.textContent = '';

                if (!trackingId) {
                    resultDiv.innerHTML = renderErrorMessage('Please enter a valid Tracking ID.');

                    return;
                }

                fetch(`${url}${key}/widget-tracker/${trackingId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.tracker_url) {
                            window.open(data.tracker_url, '_blank');
                            resultDiv.textContent = '';
                        } else {
                            resultDiv.innerHTML = renderErrorMessage(`No data found.`);
                        }
                    })
                    .catch(error => {
                        console.error('API Error:', error);
                        resultDiv.innerHTML =  renderErrorMessage(`Error fetching data. Please try again later.`)
                    });
        return ''
    }

    function addEventListeners(type) {
        const listItems = document.querySelectorAll(`.${type}-list li`);
        listItems.forEach(item => {
            item.addEventListener('click', function () {

                const index = this.getAttribute(`data-${type}`);
                const itemId = this.getAttribute(`data-id`);
                switch (type) {
                    case 'type':
                        selectedType = (parseInt(index) === 0) ? 'estimate' : (parseInt(index) === 1) ?  'booking' : 'tracker';
                        selectedOrderType = (parseInt(index) === 0) ? null : (parseInt(index) === 1) ? 'Carry-In / Walk-In' : null;
                        renderStepContent(currentStep);
                        break;
                    case 'category':
                        (index === selectedCategory) ? (selectedCategory = index) :  (selectedCategory = index )
                        renderStepContent(currentStep);
                        if(index !== '-1') resetOtherInputValues()
                    break;
                    case 'brand':
                        (index === selectedBrand) ? (selectedBrand = index) : (selectedBrand = index)
                        renderStepContent(currentStep);
                        if(index !== '-1') resetOtherInputValues()
                        break;
                    case 'model':
                        (index === selectedModel) ? (selectedModel = index) : (selectedModel = index)
                        renderStepContent(currentStep);
                        if(index !== '-1') resetOtherInputValues()
                        break;
                    case 'variant':
                        (index === selectedVariant) ? (selectedVariant = index) : (selectedVariant = index)
                        renderStepContent(currentStep);
                        if(index !== '-1') resetOtherInputValues()
                        break;
                    case 'issue':
                        if (selectedIssues.includes(itemId)) {
                            selectedIssues = selectedIssues.filter(issue => issue !== itemId);
                            this.classList.remove('ring-2', 'ring-indigo-600');
                        } else {
                            selectedIssues.push(itemId);
                            this.classList.add('ring-2', 'ring-indigo-600');
                        }
                        break;
                    case 'service':
                        if (selectedServices.includes(itemId)) {
                            selectedServices = selectedServices.filter(service => service !== itemId);
                            this.classList.remove('ring-2', 'ring-indigo-600');
                        } else {
                            selectedServices.push(itemId);
                            this.classList.add('ring-2', 'ring-indigo-600');
                        }
                        break;
                }
            });
        });
        const skipButton = document.getElementById('skip-btn');
       if(skipButton) {
           skipButton.addEventListener('click', function () {
               currentStep = currentStep + 1
               showStep(currentStep);
               renderStepContent(currentStep);
               updateNavigationButtons(currentStep);
           })
       }
        const hoverItems = document.querySelectorAll('.ring-on-hover');
        hoverItems.forEach(item => {
            item.addEventListener('mouseover', function () {
                item.style.boxShadow = "0 0 0 2px #6366f1";
            });

            item.addEventListener('mouseout', function () {
                item.style.boxShadow = "";
            });
        });

        const stepper = document.querySelectorAll('.stepper');
        stepper.forEach(item => {
            item.addEventListener('click', function () {
                const step = this.getAttribute('data-step');
                const stepNumber = parseInt(step);

                if (step && !is_form_submitted &&
                    !((stepNumber === 3 && (selectedBrand === null || selectedBrand === -1)) ||
                        (stepNumber === 4 && (selectedModel === null || selectedModel === -1)) ||
                        (stepNumber === 5 && (selectedVariant === null || selectedVariant === -1)) ||
                        (stepNumber === 6 && selectedType === 'estimate') ||
                        (stepNumber === 7 && selectedType === 'estimate'))) {

                    currentStep = stepNumber;
                    showStep(stepNumber);
                    renderStepContent(stepNumber);
                    updateNavigationButtons(stepNumber);
                }
            });
        });

    }



    async function renderStepContent(step) {
        const contentContainer = document.getElementById("content-container");
        let formContent = '';
        const stepMap = {
            1: { depth: 4, condition: () => parseInt(selectedCategory) === -1 },
            2: { depth: 3, condition: () => parseInt(selectedBrand) === -1 },
            3: { depth: 2, condition: () => parseInt(selectedModel) === -1 },
            4: { depth: 1, condition: () => parseInt(selectedVariant) === -1 },
        };
        switch (step) {
            case 0:
                formContent = generateTypeList('type', selectedType);
                break;
            case 1:
                  formContent =selectedType === 'tracker' ? generateTracker() :  generateSelectionList(registries, 'category', registries[selectedCategory] || selectedCategory);
                  break;
            case 2:
                const selectedTypeRegistry = registries[selectedCategory];
                formContent = generateSelectionList(selectedTypeRegistry.children, 'brand', registries[selectedCategory]?.children[selectedBrand] || selectedBrand);
                break;
            case 3:
                const selectedBrandRegistry = registries[selectedCategory].children[selectedBrand];
                formContent =  generateSelectionList(selectedBrandRegistry.children, 'model', registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel] || selectedModel);
                break;
            case 4:
                const selectedModelRegistry = registries[selectedCategory].children[selectedBrand].children[selectedModel];
                formContent = generateSelectionList(selectedModelRegistry.children, 'variant', registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.children[selectedVariant] || selectedVariant);
                break;
            case 5:
                formContent = await fetchIssuesAndRender();
                break;
            case 6:
                formContent = await fetchServicesAndRender();
                break;
            case 7:
                formContent = await  fetchOrderTypesAndRender()
                setTimeout(async ()=>{
                    if (hoursOfOperation.length === 0) {
                        await fetchBusinessSettings();
                    }
                    initializeCalendar();
                    initializeOrderTypeSelection();
                },200);
                break;
            case 8:
                formContent = await fetchBranchesAndRender();
                break;
            default:
                break;
        }


        let content = document.querySelector(`.form-step[data-step="${step}"]`);
        if(content){
            contentContainer.innerHTML = '';
        }
        content = document.createElement("form");
        content.classList.add("form-step", "h-full", 'flex', 'flex-col');
        content.dataset.step = step;
        contentContainer.appendChild(content);
        content.innerHTML += `
        <div class="flex gap-y-5  justify-between my-4 button-div">
        <div>
             <input type="search" name="search" id="search" class="block ${[1,2,3,4].includes(currentStep) && selectedType !== 'tracker' ? '' : 'hidden' } mx-1 text-sm placeholder:text-sm outline-none sm:w-64 w-full rounded-md bg-white px-3  text-gray-900 ring-1 -ring-offset-1 ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:-ring-offset-2 focus:ring-indigo-600 sm:text-sm/6" placeholder="Search" style="padding:8px" />
        </div>

           <div class="flex items-center justify-end gap-x-4">
                <div class="flex">
                 <button type="button" class="prev-btn   text-sm text-indigo-600  ${step === 0 ? 'disabled opacity-50 cursor-not-allowed' : ''}" >Previous</button>
                </div>
                <div class="flex">
                ${
                    step === 4 ? `<button type="button" id="skip-btn" class=" text-sm text-indigo-600 "> Skip</button>` : ''
                }
                </div>
              <div class="flex items-end  gap-x-4">
                  <button type="button"  class="next-btn px-4 py-2  bg-indigo-600 text-sm text-white rounded-md"> ${step === 8 ? 'Submit' : (step === 1 && selectedType === 'tracker') ? 'Track' : 'Next'}</button>
              </div>
           </div>
        </div>
    `;
        content.innerHTML += formContent;
        content.innerHTML += `
        ${
            (stepMap[step] && stepMap[step].condition())
                ? otherInputFields(stepMap[step].depth)
                :  ''
        }
        `
        searchEventListener()
        addEventListeners(step === 0 ? 'type' : (step === 1 ? 'category' : (step === 2 ? 'brand' : step === 3 ? 'model' : step === 4 ? 'variant': step === 5 ? 'issue' : step === 6 ? 'service' : '')));
    }
    function resetOtherInputValues() {
        otherVariant = null; otherModel = null; otherBrand = null; otherCategory = null
        return ``;
    }

    function searchEventListener(){
        document.addEventListener('input', function (e) {
            if (e.target.id === 'search') {
                const query = e.target.value.trim().toLowerCase();
                handleSearch(query);
            }
        });
    }

    function handleSearch(query) {
        // Determine which list to search based on currentStep
        let list = [];

        if (currentStep === 1) {
            list = registries ? Object.values(registries) : [];
        } else if (currentStep === 2) {
            list = registries?.[selectedCategory]?.children ? Object.values(registries[selectedCategory].children) : [];
        } else if (currentStep === 3) {
            list = registries?.[selectedCategory]?.children?.[selectedBrand]?.children
                ? Object.values(registries[selectedCategory].children[selectedBrand].children)
                : [];
        } else if (currentStep === 4) {
            list = registries?.[selectedCategory]?.children?.[selectedBrand]?.children?.[selectedModel]?.children
                ? Object.values(registries[selectedCategory].children[selectedBrand].children[selectedModel].children)
                : [];
        } else {
            return; // no search on other steps
        }

        const filteredList = list.filter(item => item?.name?.toLowerCase().includes(query));
        const fullList = currentStep === 1 ? registries : currentStep === 2 ? registries[selectedCategory]?.children : currentStep === 3 ? registries[selectedCategory]?.children?.[selectedBrand]?.children : currentStep === 4 ? registries[selectedCategory]?.children?.[selectedBrand]?.children?.[selectedModel]?.children: [];
        const selectedItem =
            currentStep === 1 ? registries[selectedCategory] || selectedCategory :
                currentStep === 2 ? registries[selectedCategory]?.children?.[selectedBrand] || selectedBrand :
                    currentStep === 3 ? registries[selectedCategory]?.children?.[selectedBrand]?.children?.[selectedModel] || selectedModel :
                        currentStep === 4 ? registries[selectedCategory]?.children?.[selectedBrand]?.children?.[selectedModel]?.children?.[selectedVariant] || selectedVariant :
                            null;

        const selectionHtml = generateSelectionList(filteredList,
            currentStep === 1 ? 'category' :
                currentStep === 2 ? 'brand' :
                    currentStep === 3 ? 'model' :
                        currentStep === 4 ? 'variant' : '',
            selectedItem,
            fullList
        );

        // Replace old selection list with new filtered one
        const ulContainer = document.querySelector(`.${currentStep === 1 ? 'category' : currentStep === 2 ? 'brand' : currentStep === 3 ? 'model' : 'variant'}-list`);
        if (ulContainer) {
            ulContainer.innerHTML = selectionHtml;
            addEventListeners(currentStep === 1 ? 'category' : currentStep === 2 ? 'brand' : currentStep === 3 ? 'model' : 'variant');
        }
    }

    function validateSelection(step) {
        if (step === 0 && selectedType === null) {
            alert("Type is  required.");
            return false;
        }
        if (step === 1 && selectedCategory === null && selectedType !== 'tracker') {
            alert("Category is required.");
            return false;
        }
        if (step === 2 && selectedBrand === null) {
            alert("Brand is required.");
            return false;
        }
        if (step === 3 && selectedModel === null) {
            alert("Model is required.");
            return false;
        }
        if (step === 6 && selectedType === 'booking' && selectedServices.length === 0) {
            alert("Service is required.");
            return false;
        }
        if (step === 7 && !selectedTimeSlot ) {
            alert("Time and Date is required.");
            return false;
        }

        return true;
    }

    document.getElementById("content-container").addEventListener("click", (event) => {
        const nextButton = event.target.closest('.next-btn');
        const prevButton = event.target.closest('.prev-btn');
        const otherContent = document.getElementById('other-content');

        if (nextButton && validateSelection(currentStep) && currentStep <= 8) {
            if (currentStep === 8) {
                Submit(event);
            }else if(currentStep === 1 &&  selectedType === 'tracker'){
               submitTracker()
            }
            else {
                handleNextStep();
            }
        } else if (prevButton && currentStep >= 1) {
            handlePreviousStep();
        }

        function handleNextStep() {
            const stepMap = {
                1: { depth: 4, condition: () => parseInt(selectedCategory) === -1 },
                2: { depth: 3, condition: () => parseInt(selectedBrand) === -1 },
                3: { depth: 2, condition: () => parseInt(selectedModel) === -1 },
                4: { depth: 1, condition: () => parseInt(selectedVariant) === -1 },
            };

            if (stepMap[currentStep] && stepMap[currentStep].condition()) {
                manageOtherContent(stepMap[currentStep].depth);
            } else if (currentStep === 5 && selectedType === 'estimate') {
                currentStep += 3;
                updateStep();
            } else if (currentStep === 6 && selectedType === 'estimate') {
                currentStep += 2;
                updateStep();
            } else {
                currentStep++;
                updateStep();
            }
        }

        function handlePreviousStep() {
            if (currentStep === 8 && selectedType === 'estimate') {
                currentStep -= 3;
            } else if (currentStep === 7 && selectedType === 'estimate') {
                currentStep -= 2;
            } else if ([6, 5, 4, 3, 2].includes(currentStep)) {
                currentStep -= getStepsToSkip();

            } else {
                currentStep--;
            }
            updateStep();
        }

        function manageOtherContent(depth) {
                const inputs = {
                    category: document.querySelector('input[name="otherCategory"]')?.value || null,
                    brand: document.querySelector('input[name="otherBrand"]')?.value || null,
                    model: document.querySelector('input[name="otherModel"]')?.value || null,
                    variant: document.querySelector('input[name="otherVariant"]')?.value || null,
                };
                const requiredInputs = Object.fromEntries(
                    Object.entries(inputs).filter(([key]) => key !== 'variant')
                );
                if (!validateInputs(depth, requiredInputs)) {
                    alert(`${Object.keys(requiredInputs).slice(4 - depth).join(', ')} are required.`);
                } else {
                    updateOtherContent(inputs);
                    currentStep += depth;
                    updateStep();
                }

        }

        function validateInputs(depth, inputs) {
            const requiredFields = Object.values(inputs).slice(4 - depth);
            return requiredFields.every(field => field);
        }

        function updateOtherContent(inputs) {
            otherCategory = inputs.category;
            otherBrand = inputs.brand;
            otherModel = inputs.model;
            otherVariant = inputs.variant;
        }

        function updateStep() {
            showStep(currentStep);
            renderStepContent(currentStep);
            updateNavigationButtons(currentStep);
        }

        function getStepsToSkip() {
            if (currentStep !== 1  && parseInt(selectedCategory) === -1) return 4;
            if (currentStep !== 2  && parseInt(selectedBrand) === -1) return 3;
            if (currentStep !== 3  && parseInt(selectedModel) === -1) return 2;
            if (currentStep !== 4  && parseInt(selectedVariant) === -1) return 1;
            return 1;
        }
    });
            function otherInputFields(depth) {
                const fieldTemplates = {
                    category: `<div class="sm:basis-1/4">
                                  <label class="block text-sm font-medium text-gray-900">Category <span  class="text-red-600 text-[15px]">*</span></label>
                                  <input type="text" name="otherCategory" value="${otherCategory || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                               </div>`,
                    brand: `<div class=" sm:basis-1/4">
                                <label class="block text-sm font-medium text-gray-900">Brand <span  class="text-red-600 text-[15px]">*</span></label>
                                <input type="text" name="otherBrand" value="${otherBrand || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                                </div>`,
                    model: `<div class=" sm:basis-1/4">
                                <label class="block text-sm font-medium text-gray-900">Model <span  class="text-red-600 text-[15px]">*</span></label>
                                <input type="text" name="otherModel" value="${otherModel || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                            </div>`,
                    variant: `<div class="sm:basis-1/4">
                                  <label class="block text-sm font-medium text-gray-900">Variant</label>
                                  <input type="text" name="otherVariant" value="${otherVariant || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                              </div>`
                };

                const fields = [];
                if (depth >= 4) fields.push(fieldTemplates.category);
                if (depth >= 3) fields.push(fieldTemplates.brand);
                if (depth >= 2) fields.push(fieldTemplates.model);
                if (depth >= 1) fields.push(fieldTemplates.variant);

                return `<div class="flex justify-center gap-4 items-center justify-content-center mt-4">
                            ${fields.join('')}
                        </div>`;
            }
        function Submit(event){
            event.preventDefault();
            let form = document.querySelector(`.form-step[data-step="${currentStep}"]`);
            if (form) {
                const formData = new FormData(form);
                const formValues = {};
                formData.forEach((value, key) => {
                    formValues[key] = value;
                });
                const missingFields = [];
                const requiredFields = ['first_name', 'email', 'branch'];
                requiredFields.forEach(field => {
                    if (!formValues[field] || formValues[field].trim() === '') {
                        missingFields.push(field);
                    }
                });
                if (missingFields.length > 0) {
                    alert(`Please fill in the following fields: ${missingFields.join(', ').replace('_', '')}`);
                    // alert('First Name and Email are required.');
                    return;
                }
                if (formValues.phone) {
                    formValues.phone = `${formValues.countryCode}${formValues.phone}`;
                } else {
                    formValues.phone = null;
                }
               // Determine registry_id by checking from variant -> model -> brand -> category
               const variantNode = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.children[selectedVariant];
               const modelNode = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel];
               const brandNode = registries[selectedCategory]?.children[selectedBrand];
               const categoryNode = registries[selectedCategory];
               
               let registry_id = null;
               if (variantNode?.id) {
                   registry_id = variantNode.id;
               } else if (modelNode?.id) {
                   registry_id = modelNode.id;
               } else if (brandNode?.id) {
                   registry_id = brandNode.id;
               } else if (categoryNode?.id) {
                   registry_id = categoryNode.id;
               }

               const obj ={
                   type : selectedType === 'estimate' ? 'Estimate' : 'Workorder',
                   
                   other_breadcrumbs: [
                        !categoryNode?.id && {
                            id: null,
                            name: otherCategory,
                            type: 'group'
                        },
                        !brandNode?.id && {
                            id: null,
                            name: otherBrand,
                            type: 'brand'
                        },
                        !modelNode?.id && {
                            id: null,
                            name: otherModel,
                            type: 'model'
                        },
                        !variantNode?.id && {
                            id: null,
                            name: otherVariant,
                            type: 'variant'
                        }
                    ].filter(Boolean),
                   registry_id : registry_id,
                   note : document.getElementById('issueNote')?.value || null,  
                   branch  : formValues.branch,
                   issues : selectedIssues.map((issue)=> parseInt(issue, 10)),
                   quote:{
                    discount : 0,
                    id : null,
                    items : selectedServices.map((service)=> {
                        return {
                           ...services.find((s)=> s.id === service),
                           quantity : 1,
                           price : services.find((s)=> s.id === service)?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0,
                           subtotal : services.find((s)=> s.id === service)?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0,
                          
                        }
                    }),
                    subtotal : selectedServices.reduce((total, service)=> {
                        return total + services.find((s)=> s.id === service)?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                    }, 0),
                    tax : 0,
                    total : selectedServices.reduce((total, service)=> {
                        return total + services.find((s)=> s.id === service)?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                    }, 0),
                   },
                   time : selectedTimeSlot,
                   date : selectedDate,
                   schedule_date : selectedTimeSlot ?  combineDateTime(selectedDate, selectedTimeSlot) : null ,
                   booking_type : selectedOrderType,
                   note : document.getElementById('appointmentNote')?.value || null,
                   customer: {
                       ...((({ note, countryCode, ...rest }) => rest)(formValues))
                   },
               }

                fetch(`${url}bookings?key=${key}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(obj)
                })
                .then(async response => {
                    if (!response.ok) {
                        throw await response.json();
                    }
                    return response.json();
                })
                .then(data => {
                    const detailForm = document.getElementById('detailsForm');
                    const stepLabel = document.getElementById('stepLabel');
                    const restButton = document.getElementById('resetAll');
                    stepLabel.innerText = 'Confirmation';
                    restButton.style.display = 'none';
                    let buttonDiv = form.querySelector('.button-div');
                    is_form_submitted = true;
                    const category = registries[selectedCategory]?.name || otherCategory || '';
                    const brand = registries[selectedCategory]?.children[selectedBrand]?.name || otherBrand || '';
                    const model = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.name || otherModel || '';
                    const variant = registries[selectedCategory]?.children[selectedBrand]?.children[selectedModel]?.children[selectedVariant]?.name || otherVariant || '';
                    const location = branches.find((branch)=> branch.id === selectedBranchId)
                    const deviceName = [category, brand, model, variant].filter(Boolean).join(' ');
                    const imageUrl = getDeviceImage(registries, selectedCategory, selectedBrand, selectedModel, selectedVariant);
                    buttonDiv.style.display = 'none';
                    buttonDiv.classList.add('hidden');
                    detailForm.innerHTML = `
                            <div class="flex gap-6 mt-16 sm:flex-row flex-col">
                                <div class="md:w-2/3 w-full">
                                        <div class=" mx-auto p-8 md:px-24 md:py-24 bg-white ">
                                            <div class="text-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-indigo-600 mx-auto">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                                <h2 class="pt-4 text-2xl font-semibold text-gray-800 ${selectedType!=='estimate' ? 'block' : 'hidden'}">Booking Confirmed!</h2>
                                                <p class="mt-2 text-sm text-gray-600"><span class="text-sm font-semibold text-indigo-600"> ${obj?.customer.first_name}</span>, thank you for choosing our service.</p>
                                                <p class="mt-2 text-sm text-gray-600"> We will contact you shortly with further details.</p>
                                            </div>
                                            <div class="mt-6 text-center">
                                                <button id="otherBooking" class="bg-indigo-600 text-sm hover:bg-indigo-500 text-white  py-2 px-4 rounded-lg transition duration-300">
                                                    Start Again
                                                </button>
                                            </div>
                                      </div>
                                </div>
                              <div class="md:w-1/3 w-full bg-white pt-0  p-4 mt-6 md:mt-0">
                                          <h1 class="text-base font-semibold mb-3">Summary</h1>
                                          <div class="flex flex-col   w-full">
                                           <!-- Product Information -->
                                        <div class="flex gap-3 items-center border-b p-3">
                                            <img src="${imageUrl}" alt="Product Image" class="h-24 border-none w-24 rounded-md object-contain overflow-clip ">
                                            <div class="flex-1">
                                                <p class="text-sm font-semibold text-gray-900">${deviceName}</p>
                                                <p class="text-sm text-gray-700">${selectedIssues.map(issueId => issues.find((i)=> i.id === parseInt(issueId, 10))?.name).join(', ') || 'Not Selected'}</p>
                                            </div>
                                        </div>
<div class="flex gap-3 flex-col border-b p-3">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900 mb-2">Services</p>
                    ${selectedServices.length > 0 ? 
                        selectedServices.map(serviceId => {
                            const service = services.find((s)=> s.id === serviceId);
                            const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                            return `<div class="flex justify-between text-sm text-gray-700 my-2">
                                <span>${service?.name || 'Unknown'}</span>
                                <span>$${parseFloat(price).toFixed(2)}</span>
                            </div>`;
                        }).join('') + 
                        `<div class="flex justify-between text-sm font-semibold text-gray-900 mt-2 pt-2 border-t">
                            <span>Total</span>
                            <span>$${selectedServices.reduce((total, serviceId) => {
                                const service = services.find((s)=> s.id === serviceId);
                                const price = service?.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.amount || 0;
                                return total + parseFloat(price);
                            }, 0).toFixed(2)}</span>
                        </div>`
                    : '<p class="text-sm text-gray-700">Not Selected</p>'}
                </div>
            </div>
                                        <!-- Date/Time -->
                                        <div class="${selectedType === 'booking' ? 'flex' : 'hidden'} gap-3 border-b p-3 items-start">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                      <!-- Outer Calendar Box -->
                                                      <rect x="3" y="4" width="18" height="17" rx="2" ry="2" stroke="currentColor" stroke-width="1.5" fill="none"/>

                                                      <!-- Header Divider -->
                                                      <line x1="3" y1="9" x2="21" y2="9" stroke="currentColor" stroke-width="1.5"/>

                                                      <!-- Top Binding Rings -->
                                                      <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                      <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>

                                                      <!-- Calendar Dots (representing days) -->
                                                      <circle cx="7.5" cy="12" r="1" fill="currentColor"/>
                                                      <circle cx="12" cy="12" r="1" fill="currentColor"/>
                                                      <circle cx="16.5" cy="12" r="1" fill="currentColor"/>
                                                      <circle cx="7.5" cy="16" r="1" fill="currentColor"/>
                                                      <circle cx="12" cy="16" r="1" fill="currentColor"/>
                                                      <circle cx="16.5" cy="16" r="1" fill="currentColor"/>
                                                    </svg>

                                            </div>
                                            <div class="flex-1 text-sm">
                                                <p class="text-sm font-semibold text-gray-900" id="selectedDateTime">${new Date(selectedDate).toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' })}</p>
                                                <p class="text-sm text-gray-700">${selectedTimeSlot || ''}</p>
                                                <p class="text-sm text-gray-700">${selectedOrderType || ''}</p>
                                                <p class="text-sm text-gray-700">Due Now ($0.00)</p>
                                            </div>
                                        </div>

                                        <!-- Location -->
                                        <div class="flex gap-3 border-b p-3 items-start">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7   text-gray-700" fill="none" viewBox="0 0 28 28" stroke="currentColor">
                                                  <!-- Outer Pin Shape -->
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
                                                  <!-- Inner Circle (pin center) -->
                                                  <circle cx="12" cy="11" r="2.5" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                                </svg>

                                            </div>
                                           <div class="flex-1 text-sm">
                                                <p class="text-sm font-semibold text-gray-900">Location</p>
                                                <div class="text-sm text-gray-700">
                                                       <p class="text-sm text-gray-700">
                                                            ${
                                                    selectedBranchId
                                                        ? [location.address, location.city, location.state, location.postcode]
                                                            .filter(Boolean)
                                                            .join(', ')
                                                        : 'Not Selected'
                                                }
                                                        </p>


                                                    <p class="text-sm text-gray-700">
                                                       ${selectedBranchId && location.branch_email ? location.branch_email : ''}
                                                    </p>
                                                     <p class="underline text-sm text-gray-700">
                                                           ${selectedBranchId && location.branch_phone ? location.branch_phone : ''}
                                                     </p>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Reschedule Note -->
                                        <div class="text-sm text-gray-700 py-3">
                                            <p class="text-sm font-semibold text-gray-900 mb-1">Need to reschedule?</p>
                                            <p class="text-sm text-gray-700">We get it! No need to cancel—just walk in anytime if you still need help.</p>
                                        </div>
                                        </div>
                                        </div>
                            </div>




                    `;

                    form.reset();
                    is_form_submitted = true;
                    selectedDate = new Date()
                    selectedTimeSlot = null;
                    selectedType = null;
                    selectedCategory = null;
                    selectedBrand = null;
                    selectedModel = null;
                    selectedVariant = null;
                    selectedIssues = [];
                    selectedServices = [];
                    otherCategory = null;
                    otherBrand = null;
                    otherModel = null;
                    otherVariant = null;
                    currentStep = 1;
                    const otherBooking = document.getElementById('otherBooking');
                    otherBooking.addEventListener('click', function (event) {
                        event.preventDefault()
                        is_form_submitted = false;
                        currentStep = 0;
                        showStep(currentStep);
                        renderStepContent(currentStep);
                    });
                })
                .catch( error => {
                    console.log(error);
                    validationErrors = error.errors;
                    const errorElements = document.querySelectorAll('p[data-field^="customer."]');
                    const otherErrorElements = document.querySelector('p[data-field="other"]');
                    errorElements.innerHTML = "";
                    errorElements.forEach((el) => {
                        el.innerHTML = "";
                    });

                    if(error.status !== 'Validation Error'){
                        otherErrorElements.innerHTML = renderErrorMessage('Something went wrong. Please try again');
                    }else{
                        Object.entries(validationErrors).map(([key, value])=>{
                            const errorElement = document.querySelector(`p[data-field="${key}"]`);
                            if (errorElement) {
                                errorElement.innerHTML = value[0].replace('customer.', '');
                            }
                        })
                    }

                })
            }

        }

    function combineDateTime(dateString, timeString="00:00 AM") {
        const date = new Date(dateString);
        function parseTime(timeString) {
            const [time, period] = timeString.split(' ');
            const [hours, minutes] = time.split(':').map(num => parseInt(num, 10));
            let hour24 = hours;
            if (period === "PM" && hour24 < 12) {
                hour24 += 12;
            } else if (period === "AM" && hour24 === 12) {
                hour24 = 0;
            }
            return { hour: hour24, minute: minutes };
        }

        const { hour, minute } = parseTime(timeString);
        date.setHours(hour, minute, 0, 0);

        return date.toISOString();
    }


    function updateNavigationButtons(step) {
        const prevButton = document.querySelector('.prev-btn');
        const nextButton = document.querySelector('.next-btn');

        if (step === 0) {
            prevButton.disabled = true;
        } else {
            prevButton.disabled = false;
        }

        if (step === 8) {
            nextButton.innerHTML = "Submit";
        } else {
            nextButton.textContent = "Next";
        }
    }


    function showStep(step) {
        document.querySelectorAll(".form-step").forEach(form => {
            form.classList.add("hidden");
            if (parseInt(form.dataset.step) === step) {
                form.classList.remove("hidden");
            }
        });
        var steps = [
            // { id: '00', name: 'Request', href: '#', status: 'current' },
            { id: '01', name: 'Category', href: '#', status: 'upcoming', label: 'Choose category' },
            { id: '02', name: 'Brand', href: '#', status: 'upcoming', label: 'Choose brand' },
            { id: '03', name: 'Model', href: '#', status: 'upcoming' , label: 'Choose model' },
            { id: '04', name: 'Variant', href: '#', status: 'upcoming', label: 'Choose variant (if any)' },
            { id: '05', name: 'Issues', href: '#', status: 'upcoming', label: 'Choose issues' },
            { id: '06', name: 'Services', href: '#', status: 'upcoming', label: 'Choose services' },
            { id: '07', name: 'Appointment', href: '#', status: 'upcoming', label: 'Add details' },
            { id: '08', name: 'Details', href: '#', status: 'upcoming', label: 'Add details' },
        ];
        if (selectedType === 'tracker') {
            steps = [ { ...steps[0], name: 'Tracker', label: 'Track order' } ];
        } else if (selectedType === 'estimate') {
            steps = steps.filter(step => step.name !== 'Appointment' && step.name !== 'Services');
        }
        steps.forEach((s, index) => {
            if (step === 0) {
                s.status = "upcoming";
            } else if(( step === 8 && selectedType === 'estimate' && index === 5)){
                s.status = "current";
            }
            else if (index < step - 1) {
                s.status = "complete";
            } else if (index === step - 1) {
                s.status = "current";
            }  else {
                s.status = "upcoming";
            }
        });
        renderStepIndicators(steps);
        // if (step > 1 && selectedType !== 'tracker') {
        //     document.getElementById('step-indicator').classList.remove('hidden');
        //     renderStepIndicators(steps);
        // } else {
        //     document.getElementById('step-indicator').classList.add('hidden');
        // }

    }
    const formatDate = (date) => {
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${year}-${month}-${day}`;
    };
    
    // Helper function to find next working day
    function findNextWorkingDay(startDate) {
        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        let currentDate = new Date(startDate);
        let attempts = 0;
        const maxAttempts = 30; 
        
        while (attempts < maxAttempts) {
            const dayName = dayNames[currentDate.getDay()];
            const dayOperation = hoursOfOperation.find(op => op.day === dayName);
            
            if (dayOperation && dayOperation.isOpen) {
                return currentDate;
            }
            
            currentDate.setDate(currentDate.getDate() + 1);
            attempts++;
        }
        
        return startDate;
    }
    
    // Helper function to generate time slots with 30-minute intervals
    function generateTimeSlots(startTime, endTime) {
        const slots = [];
        
        const parseTime = (timeStr) => {
            const [time, period] = timeStr.split(' ');
            let [hours, minutes] = time.split(':').map(num => parseInt(num, 10));
            
            if (period === 'PM' && hours !== 12) {
                hours += 12;
            } else if (period === 'AM' && hours === 12) {
                hours = 0;
            }
            
            return hours * 60 + minutes;
        };
        
        // Format minutes back to time string
        const formatTime = (totalMinutes) => {
            let hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;
            const period = hours >= 12 ? 'PM' : 'AM';
            
            if (hours > 12) {
                hours -= 12;
            } else if (hours === 0) {
                hours = 12;
            }
            
            return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')} ${period}`;
        };
        
        const startMinutes = parseTime(startTime);
        const endMinutes = parseTime(endTime);
        
        // Generate slots every 30 minutes
        for (let time = startMinutes; time < endMinutes; time += 30) {
            slots.push(formatTime(time));
        }
        
        return slots;
    }
    
    function renderStepIndicators(steps) {
        const olElement = document.querySelector("ol");
        olElement.innerHTML = '';
        const currentStepLabel = steps.find(s => s.status === 'current')?.label ?? 'Choose an option';

        const previousStepperCount = document.querySelector('.stepper-count');
        if (previousStepperCount) {
            previousStepperCount.remove();
        }
        const stepperCount = document.createElement("div");
        stepperCount.classList.add("stepper-count", "flex", "items-center", "justify-between", "mb-2");
        stepperCount.innerHTML = `
        <p id="stepLabel" class="text-sm font-semibold">${currentStepLabel}</p>
        <div class="${currentStep === 0 ? 'hidden': ''} flex items-center gap-3">
            <button  id="resetAll" class="cursor-pointer text-sm text-indigo-600">Reset</button>
            <span class="text-sm text-gray-600">${currentStep === 8 && selectedType !== 'booking' ? 6 : currentStep} of ${steps.length}</span>
        </div>
      `;

        olElement.parentNode.insertBefore(stepperCount, olElement);
        steps.forEach((step, index) => {
            const li = document.createElement("li");
            li.classList.add(  "md:flex-1",'stepper');
            let content = '';

            if (step.status === "complete") {
                li.setAttribute("data-step", index + 1);
                content = `
                  <a  class="group flex flex-col  ${index === 0  ? 'rounded-l-md': index === steps.length - 1 ?  'rounded-r-md' : ''} bg-indigo-600 h-2 hover:bg-indigo-800 cursor-pointer "> </a>
                `;
            } else if (step.status === "current") {
                content = `
                <a class="flex flex-col  bg-indigo-600 h-2 ${index === 0  ? 'rounded-l-md': index === steps.length - 1 ?  'rounded-r-md' : ''}  md:pb-0 md:pl-0" aria-current="step"></a>
                `;
            } else {
                content = `
                 <a  class="group flex flex-col  bg-gray-200 h-2  ${index === 0  ? 'rounded-l-md': index === steps.length - 1 ?  'rounded-r-md' : ''}"> </a>
                `;
            }

            li.innerHTML = content;
            olElement.appendChild(li);
            resetAll()
        });


    }

    function initializeCalendar() {
        const currentDate = new Date();
        
       
        selectedDate = findNextWorkingDay(new Date());

        const getFirstDayOfMonth = (date) => {
            const firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
            return firstDay.getDay();
        };
        const getDaysInMonth = (date) => {
            return new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
        }


        // Render Time Slots
        const renderTimeSlots = (date) => {
            const timeSlotsSection = document.getElementById('timeSlotsSection');
            const timeSlots = document.getElementById('timeSlots');

            timeSlots.innerHTML = '';

            const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const dayName = dayNames[date.getDay()];
            const dayOperation = hoursOfOperation.find(op => op.day === dayName);
            
           
            
            if (!dayOperation || !dayOperation.isOpen) {
                timeSlots.innerHTML = '<p class="col-span-4 text-center text-sm text-gray-500">This day is not available for booking</p>';
                timeSlotsSection.classList.remove('hidden');
                return;
            }

            const slots = generateTimeSlots(dayOperation.startTime, dayOperation.endTime);

            slots.forEach(slot => {
                const slotElement = document.createElement('button');
                slotElement.textContent = slot;
                slotElement.classList.add('p-2', 'ring-1',  'rounded', 'hover:bg-indigo-500', 'hover:text-white', 'text-center', 'text-sm', 'ring-indigo-600');
                if(selectedTimeSlot === slot){
                    slotElement.classList.add('bg-indigo-600', 'text-white');
                }else{
                    slotElement.classList.add('border-indigo-600', 'text-indigo-600');
                }
                slotElement.onclick = (event) => {
                    event.preventDefault();
                    selectedTimeSlot = slot;
                    const selectedDateAndTime = document.getElementById('selectedDate');
                    if (selectedTimeSlot) {
                        selectedDateAndTime.textContent = selectedDate.toLocaleString('default', {weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' }) + ' at ' + selectedTimeSlot;
                    } else {
                        selectedDateAndTime.textContent = selectedDate.toLocaleString('default', {weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' });
                    }
                    renderTimeSlots(selectedDate)
                };
                timeSlots.appendChild(slotElement);
            });

            timeSlotsSection.classList.remove('hidden');
        };
        const renderCalendar = (date) => {
            const selectedDateAndTime = document.getElementById('selectedDate');
            const todayDate = new Date();
            if (selectedTimeSlot) {
                selectedDateAndTime.textContent = selectedDate.toLocaleString('default', {weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' }) + ' at ' + selectedTimeSlot;
            } else {
                selectedDateAndTime.textContent = selectedDate.toLocaleString('default', {weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' });
            }
            renderTimeSlots(selectedDate);

            const firstDay = getFirstDayOfMonth(date);
            const daysInMonth = getDaysInMonth(date);
            const currentMonth = date.toLocaleString('default', { month: 'long', year: 'numeric' });


            document.getElementById('currentMonth').textContent = currentMonth;
            const preButton = document.getElementById('prevMonthBtn');
            
            // Check if the previous month would be before the current month
            const today = new Date();
            const currentMonthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            const displayedMonthStart = new Date(date.getFullYear(), date.getMonth(), 1);
            const previousMonthStart = new Date(date.getFullYear(), date.getMonth() - 1, 1);
            
            // Disable if going to previous month would take us before the current month
            if(previousMonthStart < currentMonthStart){
                preButton.classList.add('cursor-not-allowed');
                preButton.classList.add('opacity-50');
                preButton.disabled = true;
            }else{
                preButton.classList.remove('cursor-not-allowed');
                preButton.classList.remove('opacity-50');
                preButton.classList.add('cursor-pointer');
                preButton.disabled = false;
            }
            const calendarGrid = document.getElementById('calendarGrid');
            calendarGrid.innerHTML = '';

            // Add empty cells before the first day of the month
            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                calendarGrid.appendChild(emptyCell);
            }

            // Add the days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayCell = document.createElement('button');
                const dayDate = new Date(date.getFullYear(), date.getMonth(), day);

                // Check if this day is a working day
                const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const dayName = dayNames[dayDate.getDay()];
                const dayOperation = hoursOfOperation.find(op => op.day === dayName);
                const isWorkingDay = dayOperation && dayOperation.isOpen;

                // Apply classes for each day
                const isSelected = formatDate(dayDate) === formatDate(selectedDate);
                const isToday = formatDate(dayDate) === formatDate(todayDate);
                const isPastDate = formatDate(dayDate) < formatDate(todayDate);
                const isDisabled = isPastDate || !isWorkingDay;

                dayCell.textContent = day;

                // Adding the styles
                dayCell.classList.add(
                    'py-1', 'text-center', 'rounded-full', 'focus:outline-none', 'w-10', 'h-10', 'mx-auto',
                    isToday && !isDisabled && 'bg-indigo-600',
                    isToday && !isDisabled && 'text-white',
                    isSelected && isWorkingDay && !isPastDate && 'bg-black',
                    isSelected && isWorkingDay && !isPastDate && 'text-white',
                    isDisabled && 'text-gray-400', // Disable past dates and non-working days (gray)
                    isDisabled && 'line-through', // Add line-through for disabled dates
                    isDisabled && 'hover:bg-white',
                    !isDisabled && !isSelected && 'hover:bg-gray-200'
                );

                // Disable past dates and non-working days (non-clickable)
                if (isDisabled) {
                    dayCell.disabled = true;
                    dayCell.style.cursor = 'not-allowed';
                } else {
                    dayCell.onclick = (event) => {
                        event.preventDefault();
                        selectedDate = dayDate;
                        selectedTimeSlot = null; 
                        selectedDateAndTime.textContent = formatDate(selectedDate);
                        renderTimeSlots(selectedDate);
                        renderCalendar(date); 
                    };
                }

                calendarGrid.appendChild(dayCell);
            }
        };

        document.getElementById('prevMonthBtn').onclick = (event) => {
            event.preventDefault();
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        };

        document.getElementById('nextMonthBtn').onclick = (event) => {
            event.preventDefault();
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        };


        renderCalendar(currentDate);
    }


    fetchBrands();

})();
