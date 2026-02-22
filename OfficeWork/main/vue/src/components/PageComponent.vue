<template>
    <div>
        <LoaderComponent></LoaderComponent>
        <ToastNotification></ToastNotification>
        <TransitionRoot as="template" :show="sidebarOpen">
            <Dialog class="relative z-50 lg:hidden" @close="sidebarOpen = false">
                <TransitionChild as="template" enter="transition-opacity ease-linear duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="transition-opacity ease-linear duration-300" leave-from="opacity-100" leave-to="opacity-0">
                    <div class="fixed inset-0 bg-gray-900/80" />
                </TransitionChild>

                <div class="fixed inset-0 flex">
                    <TransitionChild as="template" enter="transition ease-in-out duration-300 transform" enter-from="-translate-x-full" enter-to="translate-x-0" leave="transition ease-in-out duration-300 transform" leave-from="translate-x-0" leave-to="-translate-x-full">
                        <DialogPanel class="relative mr-16 flex w-full max-w-xs flex-1">
                            <TransitionChild as="template" enter="ease-in-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in-out duration-300" leave-from="opacity-100" leave-to="opacity-0">
                                <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                                    <button type="button" class="-m-2.5 p-2.5" @click="sidebarOpen = false">
                                        <span class="sr-only">Close sidebar</span>
                                        <XMarkIcon class="h-6 w-6 text-white" aria-hidden="true" />
                                    </button>
                                </div>
                            </TransitionChild>
                            <div class="flex grow flex-col gap-y-5  bg-gray-900 px-6 pb-2 ring-1 ring-white/10 overflow-auto">
                                <div class="flex h-16 shrink-0 items-center">
                                    <img class="h-8 w-auto" :src="fixitizeLogo" alt="Fixitize Logo" />
                                </div>
                                <nav class="flex flex-1 flex-col">
                                    <ul role="list" class="-mx-2 space-y-1">
                                        <li>
                                            <Popover class=" w-full">
                                                <PopoverButton ref="popoverButton2" @click="" class="inline-flex items-center group w-full gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                                    <SquaresPlusIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                                    Create New
                                                </PopoverButton>

                                                <transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-x-1" enter-to-class="opacity-100 translate-x-0" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100 translate-x-0" leave-to-class="opacity-0 translate-x-1">
                                                    <PopoverPanel class="absolute top-0 left-full z-10 mt-20 -ml-16   px-4">
                                                        <div class="w-96  overflow-auto  flex-auto  rounded-3xl bg-white text-sm leading-6 shadow-lg ring-1 ring-gray-900/5">
                                                            <div class="p-4">
                                                                <div v-for="item in flyoutMenu" :key="item.name" class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-gray-50" v-has-group-permission="item.group_permission" v-has-business-feature="{feature: item.business_feature, group_permission: item.group_permission}" v-has-feature="item.business_feature" v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission }">
                                                                    <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                                                                        <component :is="item.icon" class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                                                                    </div>
                                                                    <div>
                                                                        <router-link @click="closeFlyoutMenu2(item); sidebarOpen = false"
                                                                                     :to="getLinkProps(item)" class="font-semibold text-gray-900">
                                                                            {{ item.name }}
                                                                            <span class="absolute inset-0" />
                                                                        </router-link>
                                                                        <p class="mt-1 text-gray-600">{{ item.description }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                                                                <a v-for="item in callsToAction" :key="item.name" :href="item.href" class="flex items-center justify-center gap-x-2.5 p-3 font-semibold text-gray-900 hover:bg-gray-100">
                                                                    <component :is="item.icon" class="h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                                    {{ item.name }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </PopoverPanel>
                                                </transition>
                                            </Popover>
                                        </li>
                                        <li v-for="item in primarySideNavigation" :key="item.name"  v-has-business-feature="{feature: item.business_feature, group_permission: item.group_permission}" v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission}" v-has-group-permission="item.group_permission">
                                            <router-link :to="item.to" @click="sidebarOpen = false" :key="item.name" :class="[route.path.includes(item.to.path) ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                                                <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true" />
                                                {{ item.name }}
                                            </router-link>
                                        </li>
                                    </ul>
                                    <ul>
                                        <li>
                                            <div class="text-xs font-semibold leading-6 text-gray-400 mt-16">Others</div>
                                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                                <li v-for="item in secondarySideNavigation" :key="item.name" v-has-group-permission="item.group_permission">
                                                    <router-link :to="item.to" :key="item.name" @click="sidebarOpen = false" :class="[route.path.includes(item.to.path) ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                                                        <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true" />
                                                        {{ item.name }}
                                                    </router-link>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                    <ul class="flex flex-col  flex-1 items-end justify-end">
                                       <li class="mt-16 w-full">
                                           <router-link @click="sidebarOpen = false" :to="{ name : 'FeedbackService'}"  v-has-group-permission="'feedback'" :class="[route.path.includes('feedback') ? 'bg-gray-800 text-white': '']" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                               <QuestionMarkCircleIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                               Feedback
                                           </router-link>
                                       </li>
                                        <li class="w-full mt-3">
                                            <router-link  @click="sidebarOpen = false" :to="{ name : 'Settings'}" class="group mt-1 -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                                <Cog6ToothIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                                Settings
                                            </router-link>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </Dialog>
        </TransitionRoot>

        <!-- Static sidebar for desktop -->
        <div :class="['hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-50 lg:w-20  lg:bg-gray-900 lg:pb-4',
                      detailedSidebarOpen ? 'lg:hidden' : 'lg:block'
                    ]">
            <div class="flex h-16 shrink-0 items-center justify-center">
                <img class="h-8 w-auto" :src="fixitizeLogo" alt="Your Company" />
            </div>
            <nav class="mt-4">
                <ul role="list" class="flex flex-col items-center space-y-1">
                    <li>

                        <Popover class="relative" >
                            <PopoverButton  ref="popoverButton1" class="inline-flex items-center group  gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                <SquaresPlusIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                            </PopoverButton>

                            <transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-x-1" enter-to-class="opacity-100 translate-x-0" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100 translate-x-0" leave-to-class="opacity-0 translate-x-1">
                                <PopoverPanel class="absolute top-0 left-full z-10 mt-0 ml-2 w-screen max-w-max px-4">
                                    <div class="w-screen max-w-md flex-auto overflow-hidden rounded-3xl bg-white text-sm leading-6 shadow-lg ring-1 ring-gray-900/5">
                                        <div class="p-4">
                                            <div v-for="item in flyoutMenu" :key="item.name" class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-gray-50" v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission}" v-has-group-permission="item.group_permission">
                                                <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                                                    <component :is="item.icon" class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                                                </div>
                                                <div>
                                                    <router-link @click="closeFlyoutMenu1(item)"
                                                        :to="getLinkProps(item)" class="font-semibold text-gray-900">
                                                        {{ item.name }}
                                                        <span class="absolute inset-0" />
                                                    </router-link>
                                                    <p class="mt-1 text-gray-600">{{ item.description }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                                            <a v-for="item in callsToAction" :key="item.name" :href="item.href" class="flex items-center justify-center gap-x-2.5 p-3 font-semibold text-gray-900 hover:bg-gray-100">
                                                <component :is="item.icon" class="h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                {{ item.name }}
                                            </a>
                                        </div>
                                    </div>
                                </PopoverPanel>
                            </transition>
                        </Popover>
                    </li>
                    <li v-for="item in primarySideNavigation" :key="item.name" v-has-business-feature="{feature: item.business_feature, group_permission: item.group_permission}" v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission}" v-has-group-permission="item.group_permission" >
                        <router-link :to="item.to" :key="item.name" :class="[route.path.includes(item.to.path)   ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                            <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true"  v-tooltip="item.name"/>
                            <span class="sr-only">{{ item.name }}</span>
                        </router-link>
                    </li>
                    <li>
                        <ul role="list" class="-mx-2 mt-2 space-y-1">
                            <li v-for="item in secondarySideNavigation" :key="item.name" v-has-group-permission="item.group_permission">
                                <router-link :to="item.to" :key="item.name" :class="[route.path.includes(item.to.path) ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                                    <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true" v-tooltip="item.name" />
                                    <span class="sr-only">{{ item.name }}</span>
                                </router-link>
                            </li>
                        </ul>
                    </li>

                    <li class="mt-auto absolute bottom-3">
                        <router-link :to="{ name : 'FeedbackService'}" v-tooltip="'Feedback'" v-has-group-permission="'feedback'" :class="[route.path.includes('feedback') ? 'bg-gray-800 text-white': '']"  class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                            <QuestionMarkCircleIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                        </router-link>
                        <router-link :to="{ name : 'Settings'}" :class="[route.path.includes('settings') ? 'bg-gray-800 text-white': '']" class="group mt-1 -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                            <Cog6ToothIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                        </router-link>
                    </li>

                </ul>
            </nav>
        </div>
        <!-- Static sidebar for desktop -->
        <div :class="['hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-52 lg:flex-col',
                     !detailedSidebarOpen ? 'lg:hidden' : 'lg:block'
                    ]">
            <!-- Sidebar component, swap this element with another sidebar if you like -->
            <div class="flex grow flex-col gap-y-5  bg-gray-900 px-6 pb-4 overflow-auto">
                <div class="flex h-16 shrink-0 items-center">
                    <img class="h-8 w-auto" :src="fixitizeLogo" alt="Fixitize Logo" />
                </div>
                <nav class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        <li>
                            <ul role="list" class="-mx-2 space-y-1">
                                <li>
                                    <Popover class=" w-full">
                                        <PopoverButton ref="popoverButton2" @click="" class="inline-flex items-center group w-full gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                            <SquaresPlusIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                            Create New
                                        </PopoverButton>

                                        <transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-x-1" enter-to-class="opacity-100 translate-x-0" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100 translate-x-0" leave-to-class="opacity-0 translate-x-1">
                                            <PopoverPanel class="absolute top-0 left-full z-10 mt-20 -ml-6 w-screen max-w-max px-4">
                                                <div class="w-screen max-w-md flex-auto overflow-hidden rounded-3xl bg-white text-sm leading-6 shadow-lg ring-1 ring-gray-900/5">
                                                    <div class="p-4">
                                                        <div v-for="item in flyoutMenu" :key="item.name" class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-gray-50"  v-has-business-feature="{feature: item.business_feature, group_permission: item.group_permission}" v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission}" v-has-group-permission="item.group_permission">
                                                            <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                                                                <component :is="item.icon" class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                                                            </div>
                                                            <div>
                                                                <router-link @click="closeFlyoutMenu2(item)"
                                                                    :to="getLinkProps(item)" class="font-semibold text-gray-900">
                                                                    {{ item.name }}
                                                                    <span class="absolute inset-0" />
                                                                </router-link>
                                                                <p class="mt-1 text-gray-600">{{ item.description }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                                                        <a v-for="item in callsToAction" :key="item.name" :href="item.href" class="flex items-center justify-center gap-x-2.5 p-3 font-semibold text-gray-900 hover:bg-gray-100">
                                                            <component :is="item.icon" class="h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                            {{ item.name }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </PopoverPanel>
                                        </transition>
                                    </Popover>

                                </li>
                                <li v-for="item in primarySideNavigation" :key="item.name"  v-has-business-feature="{feature: item.business_feature, group_permission: item.group_permission}"  v-has-package-feature="{feature: item.feature_name.toLowerCase(), is_feature_check: item.is_feature_check, group_permission: item.group_permission}"  v-has-group-permission="item.group_permission">
                                    <router-link :to="item.to" :key="item.name" :class="[route.path.includes(item.to.path) ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                                        <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true" />
                                        {{ item.name }}
                                    </router-link>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <div class="text-xs font-semibold leading-6 text-gray-400">Others</div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li v-for="item in secondarySideNavigation" :key="item.name" v-has-group-permission="item.group_permission">
                                    <router-link :to="item.to" :key="item.name" :class="[route.path.includes(item.to.path) ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6']">
                                        <component :is="item.icon" class="h-6 w-6 shrink-0" aria-hidden="true" />
                                        {{ item.name }}
                                    </router-link>
                                </li>
                            </ul>
                        </li>

                        <li class="mt-auto w-full">
                            <router-link :to="{ name : 'FeedbackService'}" v-has-group-permission="'feedback'" :class="[route.path.includes('feedback') ? 'bg-gray-800 text-white': '']" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                <QuestionMarkCircleIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                Feedback
                            </router-link>
                            <router-link :to="{ name : 'Settings'}" :class="[route.path.includes('settings') ? 'bg-gray-800 text-white': '']" class="group mt-1 -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white">
                                <Cog6ToothIcon class="h-6 w-6 shrink-0" aria-hidden="true" />
                                Settings
                            </router-link>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div :class="[ detailedSidebarOpen ? 'lg:pl-52' : 'lg:pl-20' ]">
            <div class="sticky navbar top-0 z-20 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" @click="sidebarOpen = true">
                    <span class="sr-only">Open sidebar</span>
                    <Bars3Icon class="h-6 w-6" aria-hidden="true" />
                </button>
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 hidden lg:block" @click="detailedSidebarOpen = !detailedSidebarOpen">
                    <span class="sr-only">Open sidebar</span>
                    <Bars3CenterLeftIcon v-if="!detailedSidebarOpen" class="h-6 w-6" aria-hidden="true" />
                    <Bars3BottomRightIcon v-else class="h-6 w-6" aria-hidden="true" />
                </button>
                <BreadcrumbComponent :breadcrumbs="breadcrumbs"></BreadcrumbComponent>
                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="relative flex flex-1"></div>
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Separator -->
                        <Menu as="div" class="relative" >
                            <BellNotificationComponent></BellNotificationComponent>
                        </Menu>
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" v-has-business-feature="{feature: 'repair_only_mode'}" aria-hidden="true" />
                        <!-- Register dropdown -->
                        <Menu as="div" class="relative" v-has-business-feature="{feature: 'repair_only_mode'}">
                            <MenuButton class="cursor-pointer -m-2.5 p-2.5 flex items-center text-gray-400 font-medium hover:text-gray-500">
                                <MapPinIcon class="h-6 w-6 mr-1 font-medium" aria-hidden="true" />
                                <div class="flex flex-col items-start">
                                    <span class="text-sm">{{ current_branch?.branch_name }}</span>
                                    <span class="text-xs whitespace-nowrap flex items-center gap-1">{{ (register?.name) }}
                                        <svg :class="register?.status === 'open' ? 'fill-green-500' : 'fill-red-500'" class="h-2 w-2 mr-1.5" viewBox="0 0 6 6" aria-hidden="true">
                                          <circle cx="3" cy="3" r="3" />
                                        </svg>
                                    </span>
                                </div>
                            </MenuButton>
                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                <MenuItems class="absolute right-0 z-40 mt-2.5 w-56 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                                    <div class="px-4 pb-2 py-1 flex items-center justify-between border-b border-gray-100 ">
                                        <p class="text-sm font-medium text-gray-900 flex items-center gap-1 ">{{ (register?.name) }}
                                             <span v-if="register" :class="[register?.status === 'open' ? 'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20' : 'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10', 'ml-2']">
                                                <svg :class="register?.status === 'open' ? 'fill-green-500' : 'fill-red-500'" class="h-1.5 w-1.5 mr-1.5" viewBox="0 0 6 6" aria-hidden="true">
                                                  <circle cx="3" cy="3" r="3" />
                                                </svg>
                                                {{ (register?.status) }}
                                             </span>
                                        </p>
                                        <p @click="openSwitchRegisterModal" class="text-xs cursor-pointer font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                                            Switch
                                        </p>
                                    </div>
                                    <div class="">
                                        <MenuItem v-slot="{ active }" v-if="register &&  register?.status === 'open'" @click="navigateWithID('CloseRegister', register?.id)" v-has-permission="'close-register'">
                                            <a :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer']">
                                                <div  class="flex ">
                                                    <PowerIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    Close
                                                </div>
                                            </a>
                                        </MenuItem>
                                        <MenuItem @click="manageRegister('open')" v-if="register && register.status === 'closed'" v-slot="{ active }" v-has-permission="'open-register'">
                                            <a  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer']">
                                                <PowerIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                Open
                                            </a>
                                        </MenuItem>
                                        <MenuItem @click="manageRegister('payin')" v-slot="{ active }" v-has-permission="'payin-register'" >
                                            <a  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm', register?.status !== 'open' ? 'cursor-not-allowed opacity-50 hover:bg-gray-100' : 'cursor-pointer']" :disabled="register?.status !== 'open'">
                                                <ArrowDownCircleIcon  class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                Pay In
                                            </a>
                                        </MenuItem>
                                        <MenuItem @click="manageRegister('payout')" v-slot="{ active }" v-has-permission="'payout-register'">
                                            <a  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer' ,register?.status !== 'open' ? 'cursor-not-allowed opacity-50 hover:bg-gray-100' : 'cursor-pointer']" :disabled="register?.status !== 'open'">
                                                <ArrowUpCircleIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                Pay Out
                                            </a>
                                        </MenuItem>
                                        <MenuItem v-slot="{ active }" @click="navigateWithID('RegisterHistory', register?.id)" v-has-permission="'view-history'">
                                            <template v-if="register && register.id">
                                                <a  :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer']">
                                                    <div  class="flex ">
                                                        <ReceiptRefundIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                        History
                                                    </div>
                                                </a>
                                            </template>
                                        </MenuItem>
                                    </div>
                                </MenuItems>
                            </transition>
                        </Menu>
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true" />
                        <FullScreenButton :targetElement="fullScreenContainer" />
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true" />
<!--                        <Menu as="div" class="relative" v-if="current_user?.id">-->
<!--                            <MenuButton class="-m-1.5 flex items-center text-sm text-gray-400 hover:text-gray-500  justify-between p-1.5">-->
<!--                                <span class="sr-only">Switch User menu</span>-->
<!--                                <div class="flex items-center ">-->
<!--                                    <ArrowsRightLeftIcon class="h-5 w-5 mr-1" aria-hidden="true" />-->
<!--                                    <span class=" font-medium">Switch User</span>-->
<!--                                </div>-->
<!--&lt;!&ndash;                                <ChevronDownIcon class="h-5 w-5  text-gray-400" aria-hidden="true" />&ndash;&gt;-->
<!--                                <span class="hidden lg:flex lg:items-center">-->
<!--                            </span>-->
<!--                            </MenuButton>-->
<!--                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">-->
<!--                                <MenuItems class="absolute right-0 z-10 mt-2.5 w-80 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">-->

<!--                                    <div class="py-1">-->
<!--                                        <MenuItem v-slot="{ active }" v-for="user in users.filter((u)=> u.is_active)" :key="user.id">-->
<!--                                            <a  @click="user.id === current_user?.id ?  null : handleOpenUnlockProfile({action:'switchUser'},user) " :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm', user.id === current_user.id ? 'bg-gray-100 text-gray-900 cursor-not-allowed' : 'cursor-pointer']">-->
<!--                                                <img v-if="user?.image?.content " :src="user?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">-->
<!--                                                <span v-if="!user?.image?.content " class="inline-flex p-2 h-7 w-7 items-center justify-center rounded-full bg-gray-500">-->
<!--                                                <span class=" text-xs font-medium leading-none text-white">{{user?.name_prefix ?? 'WC' }}</span>-->
<!--                                             </span>-->
<!--                                                <span class="ml-2 mr-2 font-medium text-gray-900">{{ user.full_name }}-->
<!--                                                <p class=" text-xs font-normal   text-gray-600" aria-hidden="true">{{ (user.role?.name)}}</p>-->
<!--                                                </span>-->
<!--                                                <span v-if="!user.employee_shift" class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">OUT</span>-->
<!--                                                <span v-if="user.employee_shift"-->
<!--                                                      :class="[-->
<!--                                                              shiftStatus(user.employee_shift).toLowerCase().includes('in') ? 'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20': '',-->
<!--                                                              shiftStatus(user.employee_shift).toLowerCase().includes('out') ? 'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10': '',-->
<!--                                                               shiftStatus(user.employee_shift).toLowerCase().includes('break') ? 'inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-700/10': '',-->
<!--                                                            ]"-->
<!--                                                >-->
<!--                                                            {{ shiftStatus(user.employee_shift) }}-->
<!--                                                </span>-->
<!--                                            </a>-->
<!--                                        </MenuItem>-->

<!--                                    </div>-->
<!--                                </MenuItems>-->
<!--                            </transition>-->
<!--                        </Menu>-->
<!--&lt;!&ndash;                          Menu dropdown&ndash;&gt;-->
<!--                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true" />-->
                        <Popover class="relative mt-2">
                            <PopoverButton ref="popoverButton3" class="inline-flex items-center focus:outline-none  text-sm font-semibold  text-gray-900 ">
                                <svg  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class=" size-7 text-gray-400 hover:text-gray-500" >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>

                            </PopoverButton>

                            <transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-1">
                                <PopoverPanel class="absolute -right-8 z-10 mt-5 flex w-screen max-w-max  px-4">
                                    <div class="w-screen max-w-md flex-auto overflow-hidden rounded-3xl bg-white text-sm leading-6 shadow-lg ring-1 ring-gray-900/5 lg:max-w-2xl">
                                        <div class="grid grid-cols-1 gap-x-6 gap-y-1 p-4 lg:grid-cols-2">
                                            <div v-for="item in MenuOptions"  :key="item.name" @click="item.action === 'break' || item.action === 'clock' || item.action === 'switchUser' ? handleOpenUnlockProfile(item,null) :'' " class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-gray-50 cursor-pointer">
                                                <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                                                    <component :is="item.icon" class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                                                </div>
                                                <div>
                                                    <a  class="font-semibold text-gray-900  group-hover:text-indigo-600">
                                                        {{ item.name }}
                                                        <span class="absolute inset-0" />
                                                    </a>
                                                    <p class="mt-1 text-gray-600">{{ item.description }}</p>
                                                </div>
                                            </div>
                                        </div>
<!--                                        <div @click="navigate('Pricing'); closeFlyoutMenu3() "  class="bg-gray-50 group hover:bg-gray-50 px-8 py-6 cursor-pointer">-->
<!--                                            <div class="flex items-center gap-x-3">-->
<!--                                                <h3 class="text-sm font-semibold leading-6 text-gray-900 group-hover:text-indigo-600">Pricing</h3>-->
<!--                                            </div>-->
<!--                                            <p class="mt-2 text-sm leading-6 text-gray-600">Explore flexible pricing plans tailored to fit your team's needs.</p>-->
<!--                                        </div>-->
                                    </div>
                                </PopoverPanel>
                            </transition>
                        </Popover>
                        <!-- Separator -->
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true" />
                        <!-- Profile dropdown -->
                        <Menu as="div" class="relative">
                            <MenuButton class="-m-1.5 flex items-center p-1.5">
                                <span class="sr-only">Open user menu</span>
                                <img data-no-preview v-if="current_user?.image?.content " :src="current_user?.image?.content " alt="" class="inline-flex object-cover h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                <span v-if="!current_user?.image?.content " class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                    <span class="text-sm font-medium leading-none text-white">{{current_user?.name_prefix ?? 'WC' }}</span>
                                 </span>
                                <span class="hidden lg:flex lg:items-center">
                            </span>
                            </MenuButton>
                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                <MenuItems class="absolute right-0 z-10 mt-2.5 w-60 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                                    <div class="px-4 py-2">
                                        <p class="text-sm text-gray-900">Signed in as</p>
                                        <p class="truncate text-sm font-medium text-gray-900">{{ current_user?.email }}</p>
                                        <span class=" text-sm font-medium  text-gray-900" aria-hidden="true">{{ current_user?.full_name}}</span>
                                        <p class=" text-xs  text-gray-600" aria-hidden="true">{{ (current_user.role?.name)}}</p>
                                    </div>
                                    <div class="px-4 ">
                                        <span v-if="!current_user?.employee_shift" class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">OUT</span>
                                        <span v-if="current_user?.employee_shift"
                                              :class="[
                                                              shiftStatus(current_user?.employee_shift).toLowerCase().includes('in') ? 'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20': '',
                                                              shiftStatus(current_user?.employee_shift).toLowerCase().includes('out') ? 'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10': '',
                                                               shiftStatus(current_user?.employee_shift).toLowerCase().includes('break') ? 'inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-700/10': '',
                                                            ]"
                                        >
                                                            {{ shiftStatus(current_user?.employee_shift) }}
                                         </span>
                                    </div>
                                    <div class="mt-2 border-t border-gray-100">
                                        <MenuItem v-slot="{ active }" @click="navigate('Profile')">
                                            <a href="#" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer']">
                                                <div  class="flex ">   <UserCircleIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    Profile</div>
                                            </a>
                                        </MenuItem>
                                        <MenuItem v-slot="{ active }">
                                            <a  @click="handleLockProfile" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer']">
                                                <LockClosedIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                Lock</a>
                                        </MenuItem>
                                        <MenuItem v-slot="{ active }">
                                            <a @click="logout" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-500', 'group flex items-center px-4 py-2 text-sm cursor-pointer border-t border-gray-100']">
                                                <ArrowRightStartOnRectangleIcon class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                Sign out</a>
                                        </MenuItem>
                                    </div>
                                </MenuItems>
                            </transition>
                        </Menu>
                    </div>
                </div>
            </div>

            <main>
                <div  class="px-4 py-10 sm:px-6 lg:px-8 lg:py-6">
                    <!-- Main area -->
                    <router-view></router-view>
                    <ImageModal />
                </div>
            </main>
        </div>
        <SwitchRegisterModal :open="switchRegisterModalOpen" @close="closeSwitchRegisterModal"  />
        <DenominationDrawerComponent :action="registerAction" :show="openRegisterComponent" @close="openRegisterComponent = false"/>
        <UnlockProfileModal  :selectedUserForSwitch="selectedUser" :open="openUnlockProfileModal" :action="selectedAction"  @close="closeUnlockProfileModal"/>
        <LockProfileModal  :show="openLockProfileModal"  @close="openLockProfileModal = false"/>
        <aside :class="[ detailedSidebarOpen ? 'left-52' : 'left-20', secondaryNavOpen ? 'hidden' : 'hidden', 'fixed bottom-0 top-16 w-56 overflow-y-auto border-r border-gray-200 px-4 py-6 sm:px-6 lg:px-8']">
            <!-- Secondary column (hidden on smaller screens) -->
        </aside>
    </div>
    <notification-component></notification-component>
</template>

<script setup>

import DenominationDrawerComponent from "./registers/DenominationDrawerComponent.vue";
import LockProfileModal from "./lock-profile/LockProfileModal.vue";
import ImageModal from './reuseable/ImageModal.vue'
import {ArrowsRightLeftIcon} from '@heroicons/vue/20/solid'
import {computed, onMounted, provide, reactive, ref, watch} from 'vue'
import store from "../store/index.js";
import {
    Dialog,
    DialogPanel,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    TransitionChild,
    TransitionRoot, PopoverButton, PopoverPanel, Popover
} from '@headlessui/vue'
import {
    ArrowRightStartOnRectangleIcon,
    LockClosedIcon,
    ClockIcon,
    Bars3Icon,
    Bars3CenterLeftIcon,
    Bars3BottomRightIcon,PlayCircleIcon,PhoneIcon,
    XMarkIcon,
    Cog6ToothIcon,
    UserCircleIcon,
    SquaresPlusIcon,
    WrenchScrewdriverIcon,
    UserPlusIcon,
    PowerIcon,
    ReceiptRefundIcon,ArrowUpCircleIcon,ArrowDownCircleIcon,
    MapPinIcon,QuestionMarkCircleIcon
} from '@heroicons/vue/24/outline'
import UnlockProfileModal from "./lock-profile/UnlockProfileModal.vue";
import NotificationComponent from "./notifications/NotificationComponent.vue";
import BellNotificationComponent from "./notifications/BellNotificationComponent.vue";
import LoaderComponent from "../layouts/LoaderComponent.vue";
import SwitchRegisterModal from "./registers/SwitchRegisterModal.vue";
import {useRouter, useRoute} from "vue-router";
import BreadcrumbComponent from "../layouts/BreadcrumbComponent.vue";
import {
    CalendarDaysIcon,
    ArrowTrendingUpIcon,ListBulletIcon,
    UserGroupIcon,

} from "@heroicons/vue/24/outline/index.js";
import FullScreenButton from "./reuseable/FullScreenButton.vue";
import ToastNotification from "./reuseable/ToastNotification.vue";
const openLockProfileModal = ref(false)
const flyoutMenu = [
    { name: 'Work Order', is_feature_check: false,  feature_name:'workorders', group_permission: 'work-orders', description: 'Create and manage repair or service requests.', href: 'WorkOrder', query:'', icon: WrenchScrewdriverIcon },
    { name: 'Lead', is_feature_check: false,  feature_name:'leads', group_permission: 'leads', description: "Add potential customers for future work orders.", href: 'Leads', query:'create', icon: UserPlusIcon },
    { name: 'Clients', is_feature_check: false,  feature_name:'customers', group_permission: 'customers', description: 'Add and manage customer profiles.', href: 'Customers', query:'create', icon: UserGroupIcon },
    { name: 'Booking', is_feature_check: false,  feature_name:'booking', description: 'Set up booking for customers.', href: 'Booking', query:'create', icon: CalendarDaysIcon },
    { name: 'Task', is_feature_check: true,  feature_name:'tasks', group_permission: 'tasks', description: 'Assign tasks and track progress.', href: 'Tasks', query:'create', icon: ListBulletIcon },
    { name: 'Sale', is_feature_check: false,  feature_name:'sales', group_permission: 'sales', business_feature: 'repair_only_mode', description: 'Record and manage new sales.', href: 'CreateSale', query:'', icon: ArrowTrendingUpIcon },
]
const callsToAction = [
    { name: 'Watch Demo', href: '#', icon: PlayCircleIcon },
    { name: 'Contact Support', href: '#', icon: PhoneIcon },
]
const fullScreenContainer = ref();
const MenuOptions = [

    { name: 'Clock In/Out', description: 'Track employee working hours efficiently.', action: 'clock', icon: ClockIcon },
    // {
    //     name: 'Start/End Break',
    //     description: 'Manage and track employee breaks effectively.',
    //     action: 'break',
    //     icon: SquaresPlusIcon,
    // },
    {
        name: 'Switch User',
        description: 'Seamlessly switch between users or roles.',
        action: 'switchUser',
        icon: ArrowsRightLeftIcon,
    }
]
onMounted(async () => {
    try {
        await Promise.all([
            store.dispatch('getApp'),
            store.dispatch('getPostApp')
        ]);
    } catch (error) {
        console.error('Failed to fetch app settings:', error);
    }
});

const openRegisterComponent = ref(false)
const fixitizeLogo = new URL('../assets/fixitize-logo-master.svg', import.meta.url).href;
const router = useRouter();
const route = useRoute();
const popoverButton1 = ref(null);
const popoverButton2 = ref(null);
const popoverButton3 = ref(null);
const registerAction = ref('');
const breadcrumbs = reactive([]);

const setBreadcrumbs = (newBreadcrumbs) => {
    breadcrumbs.length = 0;
    newBreadcrumbs.forEach(crumb => {
        breadcrumbs.push(crumb);
    });
};

provide('breadcrumbs', breadcrumbs);
provide('setBreadcrumbs', setBreadcrumbs);
provide('fullScreenContainer', fullScreenContainer);
const current_user = computed(() => store.state.user.data)
const users = computed(() => store.state.users.data)
const current_branch = computed(() => store.state.app.current_branch)
const branches = computed(() => store.state.app.business_branches)
const register = computed(() => store.state.app.register)
const primarySideNavigation = computed(() => store.state.navigation.primarySideNavigation)
const secondarySideNavigation = computed(() => store.state.navigation.secondarySideNavigation)
const userNavigation = computed(() => store.state.navigation.userNavigation)
const sidebarOpen = ref(false)
const detailedSidebarOpen = ref(false)
const secondaryNavOpen = ref(false)
const currentRouteName = computed(() => route.name);
watch(currentRouteName, (newRoute, oldRoute) => {
    if(!newRoute === 'Login' || !newRoute === 'Register' || !newRoute === 'ForgotPassword' || !newRoute === 'ResetPassword'){
        const reCaptchaDiv = document.querySelector('.grecaptcha-badge')
        if(reCaptchaDiv){
            reCaptchaDiv.style.display  = 'none'
        }else{
            setTimeout(()=>{
                const reCaptchaDiv = document.querySelector('.grecaptcha-badge')
                if(reCaptchaDiv){
                    reCaptchaDiv.style.display  = 'none'
                }
            },400)
        }
    }
});
watch(currentRouteName, (newRouteName) => {
    if (newRouteName === 'Setting' || newRouteName === 'Inventory') {
        secondaryNavOpen.value = true;
    } else {
        secondaryNavOpen.value = false;
    }
});

function manageRegister(action){
    registerAction.value = action;
    openRegisterComponent.value = true;
}
function getLinkProps(item) {
    const linkProps = { name: item.href };

    if (item.query) {
        linkProps.query = { action: item.query };
    }

    return linkProps;
}
function navigate(to){
    router.push({ name: to });
}
function navigateWithID(to, id){
    if(id){
        router.push({ name: to , params: { id: id } });
    }else{
        router.push({ name: to , params: { id: store.state.app.register?.id } });
    }
}
const switchRegisterModalOpen = ref(false)
function openSwitchRegisterModal(){
    switchRegisterModalOpen.value = true
}

function closeSwitchRegisterModal (){
    switchRegisterModalOpen.value = false
}

function selectBranch(branch){
    store.dispatch('locations/switchBranch', branch).then( ()=> {
        window.location.reload();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}

function logout(e) {
    e.preventDefault();
    store.dispatch('auth/logout').then( ()=> {
        const reCaptchaDiv = document.querySelector('.grecaptcha-badge')
        if(reCaptchaDiv){
            reCaptchaDiv.style.display  = 'block'
        }
        router.push( {name: 'Login'} )
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}

function closeFlyoutMenu1(item){
    if(item.href === 'WorkOrder') {
        store.dispatch('workorder/resetWorkOrder');
    }
    popoverButton1.value.$el.click()
}
function closeFlyoutMenu2(item){
    if(item.href === 'WorkOrder') {
        store.dispatch('workorder/resetWorkOrder');
    }
    popoverButton2.value.$el.click()
}
function closeFlyoutMenu3(){
    popoverButton3.value.$el.click()
}
function handleLockProfile(){
    store.dispatch('Profile/lockProfile', current_user.value).then( ()=> {
        openLockProfileModal.value = true
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });

}
const appLock = computed(()=>  store.state.app.appLock)
watch(appLock, (newVal) => {
    if(newVal === 1){
        openLockProfileModal.value = true
    }
})
onMounted(() => {
    if(appLock.value === 1){
        openLockProfileModal.value = true
    }

})
const openUnlockProfileModal = ref(false)
const selectedAction = ref(null);
const selectedUser = ref(null);
function handleOpenUnlockProfile(item, user){
    selectedAction.value = item.action
    openUnlockProfileModal.value = true
    selectedUser.value = user
}

function closeUnlockProfileModal(){
    openUnlockProfileModal.value = false
    selectedUser.value = null
    selectedAction.value = null
}
function shiftStatus(user) {
    const now = new Date();

    if (user.break_start && !user.break_end) {
        const breakStart = new Date(user.break_start);
        const duration = Math.floor((now - breakStart) / 1000 / 60);
        const hours = Math.floor(duration / 60);
        const minutes = duration % 60;
        return `ON BREAK`;
    }

    if (user.clock_in && !user.clock_out) {
        const clockIn = new Date(user.clock_in);
        let duration = Math.floor((now - clockIn) / 1000 / 60);

        if (user.break_start && user.break_end) {
            const breakStart = new Date(user.break_start);
            const breakEnd = new Date(user.break_end);
            const breakDuration = Math.floor((breakEnd - breakStart) / 1000 / 60);
            duration -= breakDuration;
        }

        const hours = Math.floor(duration / 60);
        const minutes = duration % 60;

        return `IN : ${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
    }

    if (user.clock_in && user.clock_out) {
        return `OUT`;
    }
    if (!user.clock_in && !user.clock_out) {
        return `OUT`;
    }

    return "OUT";
}

watch(() => store.state.users.data, (newVal) => {
    const loggedInUser = newVal.find(user => user.id === store.state.user.data?.id);
    if (loggedInUser) {
        store.state.user.data.employee_shift = loggedInUser.employee_shift;
    }
})

setTimeout(()=>{
    const reCaptchaDiv = document.querySelector('.grecaptcha-badge')
    if(reCaptchaDiv){
        reCaptchaDiv.style.display  = 'none'
    }
},600)


provide('checkPermission',(permissionName) => {
    const permissions = store.state.permissions.data;
    if (permissions && permissions.length > 0) {
        return permissions.some(p => p.name === permissionName);
    }
    return false;
})
</script>
