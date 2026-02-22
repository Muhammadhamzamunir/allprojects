<template>
    <div class="max-w-8xl px-8">
        <div class="flow-root">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10 pb-12 scrollbar-hide">
                <div class="inline-block min-w-full py-3.5 align-middle sm:px-6 lg:px-2">
                    <div>
                        <h2 class="text-base font-semibold leading-7 text-gray-900">Categories</h2>
                        <p class="mt-1 text-sm leading-6 text-gray-500">Add a category for inventory and ensure proper organization of all inventory subcategories.</p>
                    </div>
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <button v-has-permission="'create-inventory-categories'" type="button" @click="open=true"  class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                            + Add new category
                        </button>
                    </div>
                    <div class="mt-6 grid grid-cols-12 gap-x-12">
                        <div class="col-span-full">
                            <div class="flex w-full flex-none gap-x-4 bg-white">
                                <dl class="w-full grid grid-cols-1">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border-collapse text-sm">
                                            <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-3 py-3.5 text-left font-semibold text-gray-900">Name</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <template v-for="category in categories" :key="category.id">
                                                <tr class="border-b border-gray-100">
                                                    <td class="px-3 py-3.5 text-left text-gray-900">
                                                        <CategoryTree :category="category" :has-siblings="false" />
                                                    </td>
                                                </tr>
                                            </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <InventoryCategoryDrawer :open="open" @close="open = false" :category="null" />
</template>

<script setup>
import { ref, computed, onMounted, inject } from "vue";
import store from "../../../../store/index.js";
import CategoryTree from './CategoryTree.vue';
// Import the recursive component
import InventoryCategoryDrawer from "./InventoryCategoryDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const categories = computed(() => store.state.inventory.categories);
const open = ref(false);
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Inventory' }, current: false },
            { name: 'Categories', to: { name: 'InventoryCategories' }, current: true },
        ]);
    }
    getInventoryCategories();
});

function getInventoryCategories() {
    store.dispatch('inventory/getInventoryCategories').catch((error) => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching inventory categories' }, { root: true });
    });
}


</script>
