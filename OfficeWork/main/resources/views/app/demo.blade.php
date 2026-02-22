<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixitize | Gadget Repair Shop Software </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@heroicons/vue@1.0.6"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.11.3/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.11.3/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.11.3/build/js/intlTelInput.min.js"></script>

</head>
<style>
    .ring-red-500 {
        border-color: #f87171;
    }
     .iti {
    width: 100% !important;
  }
  .iti__country-list {
    z-index: 9999; /* makes sure dropdown shows above modals or other elements */
  }
</style>
<body >
<div id="loader" class="hidden inset-0 fixed bg-white bg-opacity-60 z-50 h-full w-full flex items-center justify-center">
    <div class="flex items-center">
        <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
            </path>
        </svg>
    </div>
</div>
<div class="flex min-h-full ">
    <div class="flex flex-1  flex-col justify-center">
        <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">
            <div class="mx-auto lg:mx-0 ">
                <h4 class="text-3xl font-bold tracking-tight text-gray-900">Request Demo</h4>
                <p class="mt-2 text-lg leading-8 text-gray-600">Experience Fixitize – Gadget Repair Shop Software</p>
                <div class="rounded-md bg-green-50 p-4 hidden" id="success-msg">
                    <div class="flex">
                        <div class="shrink-0">
                            <x-heroicon-s-check-circle class="h-5 w-5 text-green-400" aria-hidden="true" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Thank you for your interest in Fixitize!</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p> Your demo request has been successfully submitted. One of our team members will contact you shortly.</p>
                            </div>
                        </div>
                        <div class="ml-auto pl-3">
                            <div class="-mx-1.5 -my-1.5">
                                <button type="button" class="inline-flex rounded-md bg-green-50 p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 focus:ring-offset-green-50">
                                    <span class="sr-only">Dismiss</span>
                                    <x-heroicon-s-x-mark class="h-5 w-5" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rounded-md bg-red-50 p-4 hidden" id="error-msg">
                    <div class="flex">
                        <div class="shrink-0">
                            <x-heroicon-s-x-circle class="h-5 w-5 text-red-400" aria-hidden="true" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Something went wrong!</h3>
                        </div>
                        <div class="ml-auto pl-3">
                            <div class="-mx-1.5 -my-1.5">
                                <button type="button" class="inline-flex rounded-md bg-red-50 p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-red-50">
                                    <span class="sr-only">Dismiss</span>
                                    <x-heroicon-s-x-mark class="h-5 w-5" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <form class="mt-4" action="{{ route('demo.store')}}" method="post" id="domainForm">
                    @csrf
                    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                        <div  class="col-span-2">
                            <label for="full_name" class="block text-sm font-medium leading-6 text-gray-900">Full Name <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="full_name" id="full_name" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"/>
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="email" name="email" id="email" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6" />
                            </div>
                        </div>
                       <div>
                            <label for="phone_number" class="block text-sm font-medium leading-6 text-gray-900">
                                Phone Number <span class="text-red-600 text-[15px]">*</span>
                            </label>
                            <div class="mt-2">
                                <input
                                type="tel"
                                name="phone_number"
                                id="phone_number"
                                placeholder=""
                                class="text-gray-900 ring-gray-300 !w-full outline-none placeholder:text-gray-400 focus:ring-indigo-600 block  rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
                                />
                            </div>
                        </div>
                        <div>
                            <label for="business_website" class="block text-sm font-medium leading-6 text-gray-900">Business Website</label>
                            <div class="mt-2">
                                <input type="text" name="business_website" id="business_website" placeholder="www.example.com" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div>
                            <label for="no_of_employees" class="block text-sm font-medium leading-6 text-gray-900">Number of Employees <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="number" name="no_of_employees" id="no_of_employees" placeholder="" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div class="col-span-2">
                            <fieldset>
                                <legend class="block text-sm font-medium leading-6 text-gray-900">What items do you repair?</legend>
                                <div class="flex mt-4 flex-wrap gap-x-4">
                                    <div class="flex h-6 items-center">
                                        <input id="phone" aria-describedby="comments-description" name="phones" type="checkbox" value="phone" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="phone" class="font-medium text-gray-900 ml-2 text-sm">Phone</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="computer" aria-describedby="comments-description" type="checkbox" value="computer" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="computer" class="font-medium text-gray-900 ml-3 text-sm">Computer</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="tablets" aria-describedby="comments-description" type="checkbox" value="tablets" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="tablets" class="font-medium text-gray-900 ml-3 text-sm">Tablets</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="cameras" aria-describedby="comments-description" type="checkbox" value="digital cameras" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="cameras" class="font-medium text-gray-900 ml-3 text-sm">Digital Cameras</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="jewelry" aria-describedby="comments-description" type="checkbox" value="gaming consoles" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="jewelry" class="font-medium text-gray-900 ml-3 text-sm">Gaming Consoles</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="watches" aria-describedby="comments-description" type="checkbox" value="smart watches" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="watches" class="font-medium text-gray-900 ml-3 text-sm">Smart Watches</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="consoles" aria-describedby="comments-description" type="checkbox" value="drones" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="consoles" class="font-medium text-gray-900 ml-3 text-sm">Drones</label>
                                    </div>
                                    <div class="flex h-6 items-center">
                                        <input id="other" aria-describedby="comments-description" type="checkbox" value="other" class="item h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                        <label for="other" class="font-medium text-gray-900 ml-3 text-sm">Other</label>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-span-2">
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">What system are you using currently?  <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="previous_system" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label for="message" class="block text-sm font-medium leading-6 text-gray-900">Requirements / Needs </label>
                            <div class="mt-2.5">
                                <textarea id="additional" name="additional" rows="2" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class=" flex pt-6">
                        <button type="submit" class=" flex-1 rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Request Demo</button>
                    </div>
                </form>
            </div>
            <p class="mt-10 text-center text-sm text-gray-500">
                Already Registered?
                {{ ' ' }}
                <a href="{{ route('login') }}" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Login</a>
            </p>
        </div>

    </div>

    <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
        <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
    </div>
<script>
$(document).ready(function () {
    let iti; 
    const phoneInput = document.querySelector("#phone_number");
    if (phoneInput) {
        iti = window.intlTelInput(phoneInput, {
            initialCountry: "auto",
            geoIpLookup: function (callback) {
                $.get("https://ipinfo.io", function () {}, "jsonp").always(function (resp) {
                    const countryCode = (resp && resp.country) ? resp.country : "us";
                    callback(countryCode);
                });
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.11.3/build/js/utils.js",
        });
    } else {
        console.error("phone_number input not found!");
    }

    $('#domainForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        // Get the phone number with country code
        let phoneNumber = '';
        if (iti) {
            // Try to get the full number with country code
            phoneNumber = iti.getNumber() || '';
            // If getNumber() returns empty, manually construct it
            if (!phoneNumber && phoneInput.value) {
                const selectedCountryData = iti.getSelectedCountryData();
                const dialCode = selectedCountryData.dialCode;
                const number = phoneInput.value.replace(/[\s\(\)\-]/g, '');
                phoneNumber = number.startsWith('+') ? number : `+${dialCode}${number}`;
            }
        } else {
            phoneNumber = phoneInput.value;
        }
        formData.set('phone_number', phoneNumber);

        $('#loader').removeClass('hidden');
        $('.field-error').remove();
        $('input').removeClass('ring-red-500');

        let items = [];
        $(".item:checked").each(function () {
            items.push($(this).val());
        });
        formData.append('items', JSON.stringify(items));

        $.ajax({
            url: '{{ route('demo.store') }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            processData: true,
            data: Object.fromEntries(formData),
            success: function (response) {
                $('#loader').addClass('hidden');
                $('#error-msg').addClass('hidden');
                $('#success-msg').removeClass('hidden');
                $('#domainForm')[0].reset();
                iti.setNumber(""); 
            },
            error: function (xhr) {
                $('#loader').addClass('hidden');
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        const errorMessages = errors[field];
                        $(`#${field}`).addClass('ring-red-500');
                        $(`#${field}`).after(
                            `<div class="text-red-600 text-sm mt-1 field-error">${errorMessages[0]}</div>`
                        );
                    }
                } else {
                    $('#error-msg').removeClass('hidden');
                }
            }
        });
    });

    // close alerts
    $(document).on('click', '#success-msg button', function () {
        $('#success-msg').addClass('hidden');
    });
    $(document).on('click', '#error-msg button', function () {
        $('#error-msg').addClass('hidden');
    });
});
</script>


</body>

</html>
