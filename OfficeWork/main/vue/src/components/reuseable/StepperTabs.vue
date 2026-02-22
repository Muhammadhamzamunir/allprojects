<template>
    <div class="rounded-lg bg-gray-50 " :class="[needBorder ? 'border-t bg-white border-b border-gray-200' : items.length > 0 && 'border-b border-gray-200 ']">
        <nav class="mx-auto max-w-full" aria-label="Fault Items">
            <div class="overflow-x-auto">
                <ol role="list" class="flex rounded-lg  min-w-max space-x-0" :class="[needBorder ? 'border-r border-l border-gray-200' : '']">
                    <!-- EMPTY STATE -->
                    <li v-if="items?.length === 0" class="relative ">
                        <span class="absolute top-1 -right-12 whitespace-nowrap rounded-full bg-indigo-600/10 px-2.5 py-1.5 text-xs font-semibold text-indigo-600">Coming Soon</span>
                        <div class="overflow-hidden rounded-lg">
                            <button :disabled="true"  @click="$emit('addItem')" class="group w-full disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="absolute top-0 left-0 h-full w-1 bg-transparent group-hover:bg-gray-200
                         lg:top-auto lg:bottom-0 lg:h-1 lg:w-full dark:group-hover:bg-white/20" aria-hidden="true" />
                                <span class="flex items-center px-6 py-4 text-sm font-medium">
                                    <span class="shrink-0">
                                        <span
                                            class="flex size-10 items-center justify-center rounded-full border-dashed border-2 border-gray-300 dark:border-white/15">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </span>
                                    </span>
                                    <!-- <span class="mt-0.5 ml-4 flex min-w-0 flex-col">
                                        <span
                                            class="text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ addButtonLabel }}
                                        </span>
                                    </span> -->
                                </span>
                            </button>
                        </div>
                    </li>

                    <!-- WHEN THERE ARE ITEMS -->
                    <template v-else>
                        <li v-for="(item, index) in items" :key="item.id"
                            class="relative overflow-hidden min-w-[300px]" :class="[index === 0 ? 'rounded-bl-lg' : index === items.length - 1 ? 'rounded-br-lg' : '']">
                            <div class="overflow-hidden">
                                <!-- Active Tab -->
                                <span v-if="activeId === item.id" aria-current="step" class="size-max ">
                                    <span
                                        class="absolute left-0 bg-indigo-600 top-auto bottom-0 h-1 w-full dark:bg-indigo-500"
                                        aria-hidden="true" />
                                    <span :class="[
                                        index !== 0 ? 'lg:pl-9' : '',
                                        'flex items-start px-6 py-4 text-sm font-medium'
                                    ]">
                                        <span class="shrink-0">
                                            <span
                                                class="flex size-10 items-center justify-center rounded-full border-2 border-indigo-600 dark:border-indigo-500">
                                                <span class="text-indigo-600 dark:text-indigo-400">
                                                    {{ index + 1 }}
                                                </span>
                                            </span>
                                        </span>

                                        <span v-if="item.registry_breadcrumbs?.length > 0" class="mt-0.5 ml-4 flex min-w-0 flex-col whitespace-nowrap">
                                            <span >
                                                <div class="text-sm font-medium text-indigo-600 dark:text-indigo-400">
                                                    {{ item.registry_breadcrumbs?.map((crumb) => crumb.name).join(' ') }}
                                                </div>
                                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                    {{ item.serial_number }}
                                                </div>
                                            </span>
                                        </span>
                                          <span v-else class="mt-2.5 ml-4 flex min-w-0 flex-col">
                                            <span
                                                class="text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                Add Asset/Item
                                            </span>
                                        </span>
                                    </span>
                                </span>

                                <!-- Non Active Tab -->
                                <span v-else class="group size-max cursor-pointer"
                                    @click="$emit('update:activeId', item.id)">
                                    <span class="absolute top-0 left-0 h-full w-1 bg-transparent group-hover:bg-gray-200
                                         lg:top-auto lg:bottom-0 lg:h-1 lg:w-full dark:group-hover:bg-white/20" aria-hidden="true" />
                                    <span :class="[
                                        index !== 0 ? 'lg:pl-9' : '',
                                        'flex items-start px-6 py-4 text-sm font-medium'
                                    ]">
                                        <span class="shrink-0">
                                            <span
                                                class="flex size-10 items-center justify-center rounded-full border-2 border-gray-300 dark:border-white/15">
                                                <span class="text-gray-500 dark:text-gray-400">
                                                    {{ index + 1 }}
                                                </span>
                                            </span>
                                        </span>
                                        <span v-if="item.registry_breadcrumbs?.length > 0" class="mt-0.5 ml-4 flex min-w-0 flex-col whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                {{ item.registry_breadcrumbs?.map((crumb) => crumb.name).join(' ') }}
                                            </span>
                                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                {{ item.serial_number }}
                                            </span>
                                        </span>
                                        <span v-else class="ml-4 mt-2.5 flex min-w-0 flex-col">
                                            <span
                                                class="text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                Add Asset/Item
                                            </span>
                                        </span>
                                    </span>
                                </span>
                            </div>

                            <!-- Curvy Separator -->
                            <div v-if="index !== 0" class="absolute inset-0 top-0 left-0 w-3 block" aria-hidden="true">
                                <svg class="size-full text-gray-300 dark:text-white/15" viewBox="0 0 12 82" fill="none"
                                    preserveAspectRatio="none">
                                    <path d="M0.5 0V31L10.5 41L0.5 51V82" stroke="currentcolor"
                                        vector-effect="non-scaling-stroke" />
                                </svg>
                            </div>
                        </li>

                        <!-- ADD BUTTON AS LAST STEP -->
                        <li class="relative">
                            <span class="absolute top-1 -right-12 whitespace-nowrap rounded-full bg-indigo-600/10 px-2.5 py-1.5 text-xs font-semibold text-indigo-600">Coming Soon</span>
                            <div class="overflow-hidden rounded-lg">
                                <button :disabled="true" @click="$emit('addItem')" class="group w-full disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span
                                        class="absolute left-0 bg-transparent group-hover:bg-gray-200 top-auto bottom-0 h-1 w-full dark:group-hover:bg-white/20"
                                        aria-hidden="true" />
                                    <span class="flex items-center px-6 py-4 text-sm font-medium">
                                        <span class="shrink-0">
                                            <span
                                                class="flex border-dashed size-10 items-center justify-center rounded-full border-2 border-gray-300 dark:border-white/15">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 4v16m8-8H4" />
                                                </svg>
                                            </span>
                                        </span>
                                        <!-- <span class="mt-0.5 ml-4 flex min-w-0 flex-col">
                                            <span
                                                class="text-sm font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                {{ addButtonLabel }}
                                            </span>
                                        </span> -->
                                    </span>
                                </button>
                            </div>

                            <!-- Curvy Separator before Add button -->
                            <div class="absolute inset-0 top-0 left-0 w-3 block" aria-hidden="true">
                                <svg class="size-full text-gray-300 dark:text-white/15" viewBox="0 0 12 82" fill="none"
                                    preserveAspectRatio="none">
                                    <path d="M0.5 0 V82" stroke="currentColor" vector-effect="non-scaling-stroke" />
                                </svg>

                            </div>
                        </li>
                    </template>
                </ol>
            </div>
        </nav>
    </div>
</template>

<script setup>
defineProps({
    items: {
        type: Array,
        required: true
    },
    activeId: {
        type: [Number, String, null],
        default: null
    },
    addButtonLabel: {
        type: String,
        default: 'Add Item/Service'
    },
    needBorder: {
        type: Boolean,
        default: false
    }
})

defineEmits(['update:activeId', 'addItem'])
</script>
