<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixitize | Gadget Repair Shop Software </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@heroicons/vue@1.0.6"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<style>
    .ring-red-500 {
        border-color: #f87171;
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
                <h2 class="text-4xl font-bold tracking-tight text-gray-900">Welcome</h2>
                <p class="mt-2 text-lg leading-8 text-gray-600">Fixitize, Gadget Repair Shop Software.</p>
                <div class="rounded-md bg-green-50 p-4 hidden" id="success-msg">
                    <div class="flex">
                        <div class="shrink-0">
                            <x-heroicon-s-check-circle class="h-5 w-5 text-green-400" aria-hidden="true" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Your account is being set up!</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>Your account has been successfully created and is currently being configured. Please check your inbox and wait for the confirmation email before attempting to log in.</p>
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
                <form class="mt-4" id="domainForm">
                    @csrf
                    <input type="hidden" name="invitation_token" value="{{ request()->token }}">
                    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                        <div>
                            <label for="first_name" class="block text-sm font-medium leading-6 text-gray-900">First Name <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="first_name" id="first_name" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium leading-6 text-gray-900">Last Name</label>
                            <div class="mt-2">
                                <input type="text" name="last_name" id="last_name" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="email" name="email" id="email" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-gray-900">Password <span class="text-red-600 text-[15px]">*</span></label>
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <x-heroicon-s-key class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input type="password" name="password" id="password" class="text-gray-900 z-0 outline-none pl-10 pr-10 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6" />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 z-10">
                                    <x-heroicon-s-eye-slash class="size-5 text-gray-400 password-toggle cursor-pointer z-10" aria-hidden="true" id="password-eye-slash" />
                                    <x-heroicon-s-eye class="size-5 text-gray-400 password-toggle hidden cursor-pointer z-10" aria-hidden="true" id="password-eye" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium leading-6 text-gray-900">Confirm Password <span class="text-red-600 text-[15px]">*</span></label>
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <x-heroicon-s-key class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="text-gray-900 z-0 outline-none pl-10 pr-10 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6" />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 z-10">
                                    <x-heroicon-s-eye-slash class="size-5 text-gray-400 password-toggle cursor-pointer z-10" aria-hidden="true" id="confirm-password-eye-slash" />
                                    <x-heroicon-s-eye class="size-5 text-gray-400 password-toggle hidden cursor-pointer z-10" aria-hidden="true" id="confirm-password-eye" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-10 flex justify-end border-t border-gray-900/10 pt-8"></div>
                    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                        <div class="sm:col-span-2 ">
                            <label for="company-website" class="block text-sm/6 font-medium text-gray-900">Store URL <span class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2.5">
                                <div
                                    class="flex rounded-md w-full shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset leading-6 flex rounded-md shadow-sm text-gray-900 focus-within:ring-indigo-600 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600">
                                    <input type="text" name="domain" value="" id="domain" class="block pl-2 flex-1 border-0 bg-transparent py-1.5  text-gray-900 placeholder:text-gray-400 focus:ring-0 outline-none sm:text-sm/6" placeholder="www.example" />
                                    <span class="flex select-none items-center pr-3 text-gray-500 sm:text-sm">.fixitize.com</span>
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-1 ">
                            <label for="business_name" class="block text-sm font-medium leading-6 text-gray-900">Business Name <span  class="text-red-600 text-[15px]">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="business_name" id="business_name" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                        <div class="sm:col-span-1 ">
                            <label for="branch_name" class="block text-sm font-medium leading-6 text-gray-900">Branch Name </label>
                            <div class="mt-2">
                                <input type="text" name="branch_name" id="branch_name" class="text-gray-900 ring-gray-300 outline-none placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"   />
                            </div>
                        </div>
                    </div>
                    <div class=" flex pt-6">
                        <button type="submit" class=" flex-1 rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Register</button>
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
</div>
<script>
    function togglePasswordVisibility(inputId, eyeSlashId, eyeId) {
        const passwordInput = document.getElementById(inputId);
        const eyeSlashIcon = document.getElementById(eyeSlashId);
        const eyeIcon = document.getElementById(eyeId);

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeSlashIcon.classList.add("hidden");
            eyeIcon.classList.remove("hidden");
        } else {
            passwordInput.type = "password";
            eyeSlashIcon.classList.remove("hidden");
            eyeIcon.classList.add("hidden");
        }
    }

    document.getElementById('password-eye-slash').addEventListener('click', function () {
        togglePasswordVisibility('password', 'password-eye-slash', 'password-eye');
    });

    document.getElementById('password-eye').addEventListener('click', function () {
        togglePasswordVisibility('password', 'password-eye-slash', 'password-eye');
    });

    document.getElementById('confirm-password-eye-slash').addEventListener('click', function () {
        togglePasswordVisibility('password_confirmation', 'confirm-password-eye-slash', 'confirm-password-eye');
    });

    document.getElementById('confirm-password-eye').addEventListener('click', function () {
        togglePasswordVisibility('password_confirmation', 'confirm-password-eye-slash', 'confirm-password-eye');
    });


    $(document).ready(function () {
        $('#domainForm').on('submit', function (e) {
            e.preventDefault();
            $('#loader').removeClass('hidden');
            $('.text-red-600').remove();
            $('input').removeClass('ring-red-500');

            const formData = $(this).serialize();
            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: '{{ route('register.store')}}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: formData,
                success: function (response) {
                    $('#loader').addClass('hidden');
                    $('#error-msg').addClass('hidden');
                    $('#success-msg').removeClass('hidden');
                    $('#domainForm')[0].reset();
                },
                error: function (xhr) {
                    $('#loader').addClass('hidden');
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        for (const field in errors) {
                            const errorMessages = errors[field];
                            $(`#${field}`).addClass('ring-red-500'); // Highlight input field with error
                            $(`#${field}`).after(
                                `<div class="text-red-600 text-sm mt-1">${errorMessages[0]}</div>`
                            );
                        }
                    }else{
                        console.error(xhr.responseJSON);
                        $('#error-msg').removeClass('hidden');
                    }
                }
            });
        });
    });
</script>
</body>

</html>
