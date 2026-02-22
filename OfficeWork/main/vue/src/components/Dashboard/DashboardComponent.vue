<template>
    <div class="">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <a
                    v-for="tab in tabs"
                    :key="tab.name"
                    href="#"
                    @click.prevent="selectedTab = tab.name"
                    :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                        'group inline-flex items-center border-b-2 px-1 pb-4 text-sm font-medium']"
                    :aria-current="selectedTab === tab.name ? 'page' : undefined">
<!--                    <component-->
<!--                        :is="tab.icon"-->
<!--                        :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"-->
<!--                        aria-hidden="true"-->
<!--                    />-->
                    <span>{{ tab.name }}</span>
                </a>
            </nav>
        </div>
    </div>

    <br>

    <component :is="tabComponents[selectedTab]" class="lg:pb-4" />
</template>

<script setup>
import { ref, onMounted, inject } from 'vue'
import { AdjustmentsHorizontalIcon } from '@heroicons/vue/24/outline'
// import OverviewComponent from './OverviewComponent.vue'
// import InventoryComponent from './InventoryComponent.vue'
// import EmployeesComponent from './EmployeesComponent.vue'
// import ReportsComponent from './ReportsComponent.vue'
import AdminDashboardComponent from './AdminDashboardComponent.vue'
const breadcrumbs = inject('breadcrumbs')
const setBreadcrumbs = inject('setBreadcrumbs')
onMounted(() => {
    setBreadcrumbs?.([
        { name: 'Dashboard', to: { name: 'Dashboard' }, current: true }
    ])
})

const tabs = ref([
    { name: 'Overview', icon: AdjustmentsHorizontalIcon },
    // { name: 'Inventory', icon: RectangleGroupIcon },
    // { name: 'Employees', icon: UsersIcon },
    // { name: 'Reports', icon: DocumentChartBarIcon },
    // { name: 'Admin', icon: DocumentChartBarIcon },
])

const selectedTab = ref('Overview')


const tabComponents = {
    Overview: AdminDashboardComponent,
    // Inventory: InventoryComponent,
    // Employees: EmployeesComponent,
    // Reports: ReportsComponent,
    // Admin: AdminDashboardComponent,
}
</script>
