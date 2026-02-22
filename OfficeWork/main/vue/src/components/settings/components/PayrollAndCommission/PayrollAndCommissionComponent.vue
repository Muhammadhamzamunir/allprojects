<template>
  <div class="mx-auto max-w-8xl">
    <h1 class="sr-only">General Settings</h1>
    <div class="flex flex-col gap-y-6">
      <nav class="border-b border-gray-200 bg-white/60 backdrop-blur-sm">
        <ul role="list" class="flex gap-x-4 overflow-x-auto ">
          <li v-for="item in secondaryNavigation" :key="item.name" class="flex">
            <a
              @click.prevent="navigateTo(item)"
              :class="[
                item.current
                  ? 'border-indigo-600 text-indigo-600'
                  : 'border-transparent text-gray-600 hover:text-indigo-600 hover:border-indigo-300',
                'cursor-pointer whitespace-nowrap border-b-2 pb-3 text-sm font-semibold leading-6 transition-colors'
              ]"
            >
              {{ item.name }}
            </a>
          </li>
        </ul>
      </nav>
      <main>
        <component :is="currentComponent" />
      </main>
    </div>
  </div>
</template>
<script setup>
import { ref, inject, watch, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import {
    Cog8ToothIcon,BriefcaseIcon
} from '@heroicons/vue/24/outline'
import PayrollComponent from './PayrollComponent.vue'
import CommissionComponent from './CommissionComponent.vue'

const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute()

const DEFAULT_HASH = '#payroll'

const tabComponents = {
    '#payroll': PayrollComponent,
    '#commission-rules': CommissionComponent
}

const secondaryNavigation = ref([
    { name: 'Payroll', routeName: 'PayrollRules', icon: BriefcaseIcon, hash: '#payroll', current: false },
    { name: 'Commission Rules', routeName: 'CommissionsRules', icon: Cog8ToothIcon, hash: '#commission-rules', current: false },
    // { name: 'Exceptional Commissions ', routeName: '', icon: UsersIcon },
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

const currentHash = computed(() => route.hash || DEFAULT_HASH)

const selectedTab = computed(() => secondaryNavigation.value.find(tab => tab.current))

const setActiveTabByHash = (hash) => {
    const targetHash = hash || DEFAULT_HASH
    let matched = false

    secondaryNavigation.value.forEach(tab => {
        const isMatch = tab.hash === targetHash
        tab.current = isMatch
        if (isMatch) {
            matched = true
        }
    })

    if (!matched) {
        const fallback = secondaryNavigation.value[0]
        if (fallback) {
            fallback.current = true
            switchTabData(fallback)
        }
    }
}

const currentComponent = computed(() => tabComponents[currentHash.value] || tabComponents[DEFAULT_HASH])

watch(
    () => route.hash,
    (hash) => {
        setActiveTabByHash(hash || DEFAULT_HASH)
    },
    { immediate: true }
)

onMounted(() => {
    if (!route.hash) {
        router.replace({ name: 'PayrollAndCommissionsSetting', hash: DEFAULT_HASH })
    }
})

function switchTabData(tab) {
    router.push({ path: '/settings/payroll-and-commission-rules', hash: tab.hash })
}

function selectTab(tab) {
    secondaryNavigation.value.forEach(item => {
        item.current = item.name === tab.name
    })
    switchTabData(tab)
}

const navigateTo = (item) => {
    selectTab(item)
}

</script>
