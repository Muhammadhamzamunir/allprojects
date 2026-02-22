<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixitize | Gadget Repair Shop Software </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Updated Tailwind CDN link -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body >
<div class="min-h-screen">
    <div class="flex min-h-full">
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto text-sm w-full p-8 lg:px-24 lg:py-6 2xl:px-44 2xl:py-10">
                <div class="sm:mx-auto sm:w-full sm:max-w-md flex justify-center items-center flex-col">
                    <img class="mx-auto h-10 w-auto" src="{{ asset('assets/img/fixitize-logo-master.svg') }}" alt="Fizitize Logo" />
                    <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Sign in to your business</h2>
                </div>
                <div class="mt-10 sm:mx-auto lg:px-12 sm:w-full md:max-w-md lg:max-w-2xl">
                    <div class=" bg-white px-6 py-6 sm:rounded-lg sm:px-12">
                        <div class="mb-4 rounded-md bg-red-50 p-4 hidden" id="error-msg">
                            <div class="flex">
                                <div class="shrink-0">
                                    <x-heroicon-s-x-circle class="h-5 w-5 text-red-400" aria-hidden="true" />
                                </div>
                                <div class="ml-3">
                                    <h3 id="error-msg-text" class="text-sm font-medium text-red-800">Something went wrong!</h3>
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
                   <form id="domainForm">
                       @csrf
                       <div class="sm:col-span-2">
                           <label for="company-website" class="block text-sm/6 font-medium text-gray-900">Business URL <span class="text-red-600 text-[15px]">*</span></label>
                           <div class="mt-2.5">
                               <div
                                   class="flex rounded-md w-full shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset leading-6 flex rounded-md shadow-sm text-gray-900 focus-within:ring-indigo-600 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600">
                                   <input type="text" name="domain" value="{{ old('domain') }}" id="domain" class="block pl-2 flex-1 border-0 bg-transparent py-1.5  text-gray-900 placeholder:text-gray-400 focus:ring-0 outline-none sm:text-sm/6" placeholder="www.example" />
                                   <span class="flex select-none items-center pr-3 text-gray-500 sm:text-sm">.fixitize.com</span>
                               </div>
                           </div>
                           <div id="errorContainer">

                           </div>
                             @error('domain')
                             <span class="text-red-600 text-[15px]">{{ $message }}</span>
                            @enderror
                       </div>
                       <div class=" flex pt-6">
                           <button type="submit" class=" flex-1 rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Submit</button>
                       </div>
                   </form>
                    </div>

                    <p class="mt-10 text-center text-sm text-gray-500">
                        Not a member?
                        {{ ' ' }}
                        <a href="https://app.fixitize.com/request-demo" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                            Request Demo
                        </a>

                    </p>
                </div>
            </div>
        </div>
        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('#domainForm').on('submit', function (e) {
            e.preventDefault();
            $('#errorContainer').html('');
            const formData = $(this).serialize();

            $.ajax({
                url: '{{ route('check-domain')}}',
                method: 'POST',
                data: formData,
                success: function (response) {
                    $('#errorContainer').html('');
                    window.location = response.url;
                },
                error: function (xhr) {
                    $('#errorContainer').html('');
                    $('#error-msg').addClass('hidden');
                    $('#error-msg-text').text('Something went wrong!');
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;

                        let hasNonDomainErrors = false;
                        let firstGeneralError = '';
                        for (const field in errors) {
                            errors[field].forEach(function (message) {
                                if (field === 'domain') {
                                    $('#errorContainer').append(
                                        `<div class="mt-1 text-red-600 text-[15px]">${message}</div>`
                                    );
                                } else {
                                    if (!firstGeneralError) {
                                        firstGeneralError = message;
                                    }
                                    hasNonDomainErrors = true;
                                }
                            });
                        }

                        if (hasNonDomainErrors) {
                            $('#error-msg-text').text(firstGeneralError);
                            $('#error-msg').removeClass('hidden');
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        $('#error-msg-text').text(xhr.responseJSON.message);
                        $('#error-msg').removeClass('hidden');
                    } else {
                        $('#error-msg').removeClass('hidden');
                    }
                }

            });
        });
        $(document).on('click', '#error-msg button', function () {
            $('#error-msg').addClass('hidden');
        });
    });
</script>
</body>
</html>
