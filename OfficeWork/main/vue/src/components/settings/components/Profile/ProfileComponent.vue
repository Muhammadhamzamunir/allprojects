<template>
    <div class="mx-auto max-w-8xl lg:flex gap-x-2">
      <h1 class="sr-only">General Settings</h1>
      <aside class="flex overflow-x-auto border-b z-30 border-gray-900/5 lg:block lg:w-64 pr-8 lg:flex-none lg:fixed lg:border-0">
        <nav class="flex-none px-4 sm:px-6 lg:px-0">
          <ul role="list" class="flex gap-x-3 gap-y-1 whitespace-nowrap lg:flex-col">
            <li v-for="item in secondaryNavigation" :key="item.name">
              <a
                @click.prevent="navigateTo(item)"
                :class="[item.current ? 'bg-gray-50 w-[80%] text-indigo-600' : 'text-gray-700 w-[80%] hover:bg-gray-50 hover:text-indigo-600', 'group cursor-pointer flex gap-x-3 rounded-md py-2 pl-3 pr-3 text-sm font-semibold leading-6']"
              >
<!--                <component :is="item.icon" :class="[item.current ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-600', 'h-6 w-6 shrink-0']" aria-hidden="true" />-->
                {{ item.name }}
              </a>
            </li>
          </ul>
        </nav>
      </aside>

      <main class="px-4 sm:px-6 lg:flex-auto lg:ml-64 lg:px-0">
        <router-view></router-view>
      </main>
    </div>
  </template>
<script setup>
import { ref, inject, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import {
    UsersIcon,
    Cog8ToothIcon,BriefcaseIcon
} from '@heroicons/vue/24/outline'

const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute()

const secondaryNavigation = ref([
    { name: 'General', routeName: 'Profile', icon: BriefcaseIcon },
    { name: 'Security', routeName: 'ProfileSecurity', icon: Cog8ToothIcon },
    { name: 'Payroll', routeName: 'ProfilePayrolls', icon: UsersIcon },
    // { name: 'Locations', routeName: 'LocationSetting', icon: MapIcon },
    // { name: 'Roles & Permissions', routeName: 'RolesAndPermissionsSetting', icon: ShieldCheckIcon },
    // { name: 'Users', routeName: 'UsersSetting', icon: UserGroupIcon },
    // { name: 'Discounts', routeName: 'DiscountsSetting', icon: ReceiptPercentIcon },
    // { name: 'Taxes', routeName: 'TaxSetting', icon: CurrencyBangladeshiIcon },
    // { name: 'Checklists', routeName: 'ChecklistsSetting', icon: ListBulletIcon },
    // { name: 'Statuses', routeName: 'StatusesSetting', icon: BoltIcon },
    // { name: 'Registery', routeName: 'RegisterySetting', icon: CircleStackIcon },
    // { name: 'Registers', routeName: 'RegistersSetting', icon: ServerIcon },
])


const updateActiveTab = () => {
    const currentPath = route.name
    secondaryNavigation.value.forEach(navItem => {
        navItem.current = navItem.routeName === currentPath
    })
}


watch(route, updateActiveTab, { immediate: true })
updateActiveTab()

const navigateTo = (item) => {
    router.push({name: item.routeName})
}

</script>
