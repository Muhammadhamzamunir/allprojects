<template>
    <Disclosure as="div" :key="category.id" class="py-3 min-w-full" v-slot="{ open }">
        <h3 class=" -my-3 flex w-full items-center justify-between bg-white  py-2 text-gray-400 hover:text-gray-500">
      <span class="text-sm text-gray-500 flex items-center">
        <input
            :value="category.id"
            type="checkbox"
            :checked="selectedIds?.includes(category.id)"
            @change="handleCheckboxChange($event)"
            class="col-start-1 row-start-1 mb-1 mr-2  appearance-none focus:checked:bg-indigo-600 focus:checked:border-indigo-600 hover:checked:bg-indigo-600 rounded border border-gray-300 bg-white focus:outline-indigo-600   checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto"
        />

        <span class="max-w-36 truncate ">{{ category.name }}</span>
        <span v-if="category.children.length > 0" class="ml-1"> ({{ category.children.length }})</span>
      </span>
            <DisclosureButton v-if="category.children.length > 0">
        <span class="ml-6 flex items-center">
          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
          <MinusIcon v-else class="size-5" aria-hidden="true" />
        </span>
            </DisclosureButton>
        </h3>
        <DisclosurePanel class="pt-3 w-full pl-3">
            <div v-for="child in category.children" :key="child.id" class="flex gap-3">
                <CategoryChild
                    :category="child"
                    :selectedIds="selectedIds"
                    @updateSelected="updateSelectedItems"
                />
            </div>
        </DisclosurePanel>
    </Disclosure>
</template>

<script setup>
import { Disclosure, DisclosureButton, DisclosurePanel } from "@headlessui/vue";
import { PlusIcon, MinusIcon } from "@heroicons/vue/20/solid";
import CategoryChild from "./CategoryChild.vue";

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
    selectedIds: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["updateSelected"]);


const collectAllChildIds = (category) => {
    let ids = [category.id];
    if (category.children && category.children.length > 0) {
        category.children.forEach((child) => {
            ids = ids.concat(collectAllChildIds(child));
        });
    }
    return ids;
};

const handleCheckboxChange = (event) => {
    const isChecked = event.target.checked;
    const ids = collectAllChildIds(props.category);
    if (isChecked) {
        emit("updateSelected", [...new Set([...props.selectedIds, ...ids])]);
    } else {
        emit("updateSelected", props.selectedIds.filter((id) => !ids.includes(id)));
    }
};

const updateSelectedItems = (ids) => {
    emit("updateSelected", ids);
};
</script>
