<template>
    <div class="mx-auto max-w-8xl lg:flex gap-x-2">
        <h1 class="sr-only">Inventory Settings</h1>
        <aside class="flex overflow-x-auto border-b z-30 border-gray-900/5 lg:block lg:w-64 pr-8 lg:flex-none lg:fixed lg:border-0">
            <nav class="flex-none px-4 sm:px-6 lg:px-0">
                <ul role="list" class="flex gap-x-3 gap-y-1 whitespace-nowrap lg:flex-col">
                    <li v-for="item in secondaryNavigation" :key="item.name">
                        <a
                            @click.prevent="navigateTo(item)"
                            :class="[item.current ? 'bg-gray-50 w-[80%] text-indigo-600' : 'text-gray-700 w-[80%] hover:bg-gray-50 hover:text-indigo-600', 'group cursor-pointer flex gap-x-3 rounded-md py-2 pl-2 pr-3 text-sm font-semibold leading-6']"
                        >
                            <component :is="item.icon" :class="[item.current ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-600', 'h-6 w-6 shrink-0']" aria-hidden="true" />
                             {{ (item.name) }}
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
import {UserGroupIcon
} from '@heroicons/vue/24/outline'
import {
    ArrowsRightLeftIcon,
    ArrowUpOnSquareIcon,
    ClipboardDocumentListIcon,
    PlusIcon, ShieldCheckIcon, ShoppingCartIcon
} from "@heroicons/vue/24/outline/index.js";
import {BookmarkSquareIcon, BriefcaseIcon, TagIcon} from "@heroicons/vue/20/solid/index.js";


const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute()

const secondaryNavigation = ref([
    { name: 'Add inventory', routeName: 'AddInventory', icon: PlusIcon },
    { name: 'Import inventory', routeName: 'ImportInventory', icon: ArrowUpOnSquareIcon },
    { name: 'Categories', routeName: '/inventory-settings/location', icon: TagIcon },
    { name: 'Transfer inventory', routeName: '/inventory-settings/users', icon: ArrowsRightLeftIcon },
    { name: 'Need to order', routeName: '/inventory-settings/discounts', icon: ClipboardDocumentListIcon },
    { name: 'Purchase orders', routeName: '', icon: ShoppingCartIcon },
    { name: 'Special orders', routeName: '/inventory-settings/checklists', icon: BookmarkSquareIcon },
    { name: 'Brands', routeName: '/inventory-settings/statuses', icon: ShieldCheckIcon },
    { name: 'Vendors', routeName: '/inventory-settings/statuses', icon: UserGroupIcon },
    { name: 'Services', routeName: '/inventory-settings/statuses', icon: BriefcaseIcon },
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
