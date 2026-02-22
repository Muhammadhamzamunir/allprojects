<template>
    <div>
        <div class="flex items-center py-3.5" :class="{ 'border-b border-gray-100': hasSiblings }">
            <div class="flex-1 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" v-if="category?.parent" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                </svg>
                <span class="pt-2">{{ (category.name) }}</span>
            </div>
            <button  @click="inventoryCategoryDrawerOpen(category)" type="button" class="ml-4 px-3 font-semibold text-indigo-600 hover:text-indigo-500">View</button>
        </div>

        <div v-if="category?.children?.length" class="ml-6">
            <CategoryTree
                v-for="(child, index) in category.children"
                :key="child.id"
                :category="child"
                :has-siblings="index < category.children.length - 1"
            />
        </div>
    </div>
    <InventoryCategoryDrawer :category="selectedCategory" :open="openInventoryCategoryDrawer" @close="closeInventoryCategoryDrawer" />
</template>

<script setup>
import {ref} from 'vue';
import InventoryCategoryDrawer from "./InventoryCategoryDrawer.vue";
const props = defineProps({
    category: Object,
    hasSiblings: Boolean,
});
const openInventoryCategoryDrawer = ref(false);
const selectedCategory = ref(null);
const emit = defineEmits();

function inventoryCategoryDrawerOpen(category) {
    openInventoryCategoryDrawer.value = true
    selectedCategory.value = category
}
function closeInventoryCategoryDrawer() {
    openInventoryCategoryDrawer.value = false
    selectedCategory.value = null
}

</script>
