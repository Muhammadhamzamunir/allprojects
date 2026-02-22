<style scoped>
.timeline-container {
    max-height: 400px;
    /* Adjust this value based on your requirements */
    overflow-y: auto;
    /* Enables vertical scrolling */
    overflow-x: hidden;
    /* Hides horizontal scrollbar */
}
</style>
<template>
    <!-- Activity feed -->
    <h3 class="text-base font-semibold leading-6 text-center text-gray-900">Activity</h3>
    <div class="flex items-center justify-between">
        <PopoverGroup class="px-4 flex items-center outer-none">
            <Popover v-for="(section, sectionIdx) in timelineFilters" :key="section.name"
                class="relative inline-block  text-left outline-none ">
                <PopoverButton
                    class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900 pt-1 outline-none ">
                    <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0"
                        class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                    <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500"
                        aria-hidden="true" />
                    <span class="whitespace-nowrap">{{ section.name }}</span>
                    <span v-if="section.options.filter(option => option.checked).length > 0"
                        class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{
                            section.options.filter(option => option.checked).length }}</span>
                    <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500"
                        aria-hidden="true" />
                </PopoverButton>

                <transition enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <PopoverPanel
                        class="absolute left-0 z-40 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <form class="space-y-4">
                            <div v-for="(option, optionIdx) in section.options" :key="option.value"
                                class="flex items-center">
                                <input :id="`filter-${section.id}-${optionIdx}`" :name="`${section.id}[]`"
                                    v-model="option.checked" @change="handleFilterChange" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                <label :for="`filter-${section.id}-${optionIdx}`"
                                    class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900">{{
                                    option.label }}</label>
                            </div>
                        </form>
                    </PopoverPanel>
                </transition>
            </Popover>
        </PopoverGroup>

                <Menu  as="div" class="relative inline-block text-left">
                    <div>
                        <MenuButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">
                            Sort
                            <ChevronDownIcon class="-mr-1 ml-1 size-5 shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                        </MenuButton>
                    </div>

                    <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                        <MenuItems class="absolute right-0 z-10 mt-2 w-40 origin-top-left rounded-md bg-white ring-1 shadow-2xl ring-black/5 focus:outline-hidden">
                            <div class="py-1">
                                <MenuItem v-for="option in timelineSortOptions"  @click="changeSortValue(option.value) " :value="option.value" :key="option.name" v-slot="{ active }">
                                    <a :class="[(active || selectedTimelineSort === option.value) ? 'bg-gray-100 outline-hidden' : '', 'block px-4 py-2 text-sm font-medium text-gray-900 cursor-pointer']">{{ option.name }}</a>
                                </MenuItem>
                            </div>
                        </MenuItems>
                    </transition>
                </Menu>
    </div>
    <div v-if="timelineLoaderRunning" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
        <Loader :isLoading="timelineLoaderRunning" />
    </div>
    <div v-if="isPaginationLoaderRunning" class="py-3 w-full flex justify-center items-center flex-col min-h-16">
        <Loader :isLoading="isPaginationLoaderRunning" />
    </div>
    <ul role="list" class="mt-6 px-4 space-y-6 timeline-container" ref="chatContainer" @scroll="handleScroll">
        <li v-if="!timelineLoaderRunning"
            v-for="(activityItem, activityItemIdx) in activity.sort((a, b) => new Date(a.created_at) - new Date(b.created_at))"
            :key="activityItem.id" class="relative flex gap-x-4">
            <div
                :class="[activityItemIdx === activity.length - 1 ? 'h-6' : '-bottom-6', 'absolute z-0 left-0 top-0 flex w-6 justify-center']">
                <div class="w-px bg-gray-200" />
            </div>
            <template v-if="activityItem.type === 'comment'">
                <div
                    class="flex min-h-8 max-h-8 min-w-8 max-w-8 z-10 items-center justify-center rounded-full bg-gray-100 ring-8 ring-white">
                    <ChatBubbleLeftEllipsisIcon class="size-5 text-gray-500" aria-hidden="true" />
                </div>
                <div class="flex-auto rounded-md p-3 ring-1 ring-inset ring-gray-200">
                    <div class="flex justify-between gap-x-4">
                        <div class="py-0.5 text-xs leading-5 text-gray-500">
                            <span class="font-medium text-gray-900">{{ (activityItem.metadata.created_by.full_name)
                                }}</span> added <span v-if="activityItem.metadata.label"
                                class="font-medium text-xs text-gray-900">{{ activityItem.metadata.label }}</span>
                        </div>
                        <time :datetime="activityItem.created_at"
                            class="flex-none py-0.5 text-xs leading-5 text-gray-500">{{
                                $updateTime(activityItem.created_at) }}</time>
                    </div>
                    <p class="text-sm leading-6 text-gray-500">{{ activityItem.metadata.description }}</p>
                    <div class="flex items-center gap-x-2">

                        <span v-if="activityItem.metadata.assigned" class="flex items-center gap-x-1 mt-1">
                            <span v-if="!activityItem.metadata.assigned?.image"
                                class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                <span class="text-xxs font-medium leading-none text-white">{{
                                    activityItem.metadata.assigned?.name_prefix ?? 'WC'}}</span>
                            </span>
                            <img v-else :src="activityItem.metadata.assigned?.image?.content"
                                :class="[activityItem.metadata.assigned === null ? 'text-gray-300' : 'text-gray-300', 'h-5 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1']"
                                aria-hidden="true" />
                            <span class="font-medium text-xs text-gray-500">{{ activityItem.metadata.assigned?.full_name
                                }}</span>
                        </span>
                        <span v-if="activityItem.metadata?.due_date" class="flex gap-x-1 mt-1">
                            <ClockIcon class="h-4 w-4 text-gray-500 flex-shrink-0 sm:-ml-1" aria-hidden="true" />
                            <span class="font-medium text-xs text-gray-500">{{ new
                                Date(activityItem.metadata?.due_date)?.toLocaleDateString('en-US', {
                                    year: 'numeric',
                                month: 'long', day: 'numeric' }) }}</span>
                        </span>

                    </div>
                </div>
            </template>
            <template v-else-if="activityItem.type === 'sms'">
                <div
                    class="flex z-10 min-h-8 max-h-8 min-w-8 max-w-8 items-center justify-center rounded-full bg-gray-100 ring-8 ring-white ">
                    <ChatBubbleOvalLeftEllipsisIconFilled class="size-5 text-gray-500" aria-hidden="true" />
                </div>
                <div class="flex-auto rounded-md p-3 ring-1 ring-inset ring-gray-200">
                    <div class="flex justify-between gap-x-4">
                        <div class="py-0.5 text-xs leading-5 text-gray-500">
                            <span class="font-medium text-gray-900">{{ (activityItem.metadata?.created_by?.full_name)
                                }}</span> sent SMS.
                        </div>
                        <time :datetime="activityItem?.created_at"
                            class="flex-none py-0.5 text-xs leading-5 text-gray-500">{{
                                $updateTime(activityItem?.created_at) }}</time>
                    </div>
                    <p class="text-sm leading-6 text-gray-500">{{ activityItem.metadata?.description }}</p>
                </div>
            </template>
            <template v-else-if="activityItem.type === 'task'">
                <div
                    class="flex z-10 min-h-8 max-h-8 min-w-8 max-w-8 items-center justify-center rounded-full bg-gray-100 ring-8 ring-white ">
                    <ListBulletIcon class="size-5 text-gray-500" aria-hidden="true" />
                </div>
                <div class="flex-auto rounded-md p-3 ring-1 ring-inset ring-gray-200">
                    <div class="flex justify-between gap-x-4">
                        <div class="py-0.5 text-xs leading-5 text-gray-500">
                            <span class="font-medium text-gray-900">{{ (activityItem.metadata.created_by.full_name)
                                }}</span> added <span v-if="activityItem.metadata.label"
                                class="font-medium text-xs text-gray-900">{{ activityItem.metadata.label }}</span>
                        </div>
                        <time :datetime="activityItem.created_at"
                            class="flex-none py-0.5 text-xs leading-5 text-gray-500">{{
                                $updateTime(activityItem.created_at) }}</time>
                    </div>
                    <p class="text-sm cursor-pointer text-gray-500">{{ activityItem.metadata.title }}</p>
                    <p class="text-sm  text-gray-500">{{ activityItem.metadata.description }}</p>
                    <div class="flex items-center gap-x-2">
                        <span v-if="activityItem.metadata.assigned" class="flex items-center gap-x-1 mt-1">
                            <span v-if="!activityItem.metadata.assigned?.image"
                                class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                <span class="text-xxs font-medium leading-none text-white">{{
                                    activityItem.metadata.assigned?.name_prefix ?? 'WC'}}</span>
                            </span>
                            <img v-else :src="activityItem.metadata.assigned?.image?.content"
                                :class="[activityItem.metadata.assigned === null ? 'text-gray-300' : 'text-gray-300', 'h-5 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1']"
                                aria-hidden="true" />
                            <span class="font-medium text-xs text-gray-500">{{ activityItem.metadata.assigned?.full_name
                                }}</span>
                        </span>
                        <span v-if="activityItem.metadata?.due_date" class="flex gap-x-1 mt-1">
                            <ClockIcon class="h-4 w-4 text-gray-500 flex-shrink-0 sm:-ml-1" aria-hidden="true" />
                            <span class="font-medium text-xs text-gray-500">{{ new
                                Date(activityItem.metadata?.due_date)?.toLocaleDateString('en-US', {
                                    year: 'numeric',
                                month: 'long', day: 'numeric' }) }}</span>
                        </span>
                        <div class="flex-1 flex justify-end  items-center">
                            <span class="flex gap-x-1 mt-1">
                                <input type="checkbox" v-model="activityItem.metadata.completed"
                                    @change="handleUpdateTask(activityItem.metadata)" :value="activityItem.metadata"
                                    class="cursor-pointer sm:-ml-1 left-4 top-1/2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                <span class="font-medium text-xs text-gray-500">Completed</span>
                            </span>
                        </div>


                    </div>
                </div>
            </template>
            <template v-else-if="activityItem.type === 'attachment'">
                <div
                    class="flex z-10 min-h-8 max-h-8 min-w-8 max-w-8 items-center justify-center rounded-full bg-gray-100 ring-8 ring-white ">
                    <PaperClipIconFilled class="size-5 text-gray-500" aria-hidden="true" />
                </div>
                <div class="flex-auto rounded-md">
                    <div class="flex justify-between gap-x-4">
                        <div class="py-0.5 text-xs leading-5 text-gray-500">
                            <span class="font-medium text-gray-900">{{ activityItem.metadata.created_by.full_name
                                }}</span> attached
                        </div>
                        <time :datetime="activityItem.dateTime"
                            class="flex-none py-0.5 text-xs leading-5 text-gray-500">{{
                                $updateTime(activityItem.created_at) }}</time>
                    </div>
                    <div class="mt-2 d-flex">
                        <div v-for="(attachment, index) in activityItem.metadata.files" :key="index"
                            class="inline-flex flex-col items-center pr-2">
                            <div class="image-container relative"
                                @mouseenter="setHoverState(index + attachment.name + activityItemIdx, true)"
                                @mouseleave="setHoverState(index + attachment.name + activityItemIdx, false)">
                                <template v-if="isImage(attachment.type)">
                                    <img :src="attachment.content"
                                        class="w-16 h-16 relative object-cover rounded-lg ring-1 ring-gray-300">
                                </template>
                                <template v-else-if="isPDF(attachment.type)">
                                    <img src="./../../../assets/pdf-svgrepo-com.svg"
                                        class="w-16 h-16 relative object-cover rounded-lg">
                                </template>
                                <template v-else-if="isExcel(attachment.type)">
                                    <img src="./../../../assets/excel2-svgrepo-com.svg"
                                        class="w-16 h-16 relative object-cover rounded-lg">
                                </template>
                                <template v-else-if="isWord(attachment.type)">
                                    <img src="./../../../assets/microsoft-word-document-file-svgrepo-com.svg"
                                        class="w-16 h-16 relative object-cover rounded-lg">
                                </template>
                                <template v-else-if="isZip(attachment.type)">
                                    <img src="./../../../assets/zip-compressed-files-extension-svgrepo-com.svg"
                                        class="w-16 h-16 relative object-cover rounded-lg">
                                </template>
                                <template v-else>
                                    <div
                                        class="flex items-center justify-center w-16 h-16 bg-gray-200 rounded-lg ring-1 ring-gray-300">
                                        <DocumentTextIcon class="h-8 w-8 text-gray-500" />
                                    </div>
                                </template>
                                <div
                                    :class="['absolute inset-0 flex items-center justify-center bg-black bg-opacity-50', hoverStates[index + attachment.name + activityItemIdx] ? 'opacity-100' : 'opacity-0']">
                                    <template v-if="isImage(attachment.type)">
                                        <button class="icon-preview p-2 text-white"
                                            @click="previewImage(attachment.content)">
                                            <EyeIcon class="h-4 w-4 text-white flex-shrink-0 sm:-ml-1"
                                                aria-hidden="true" />
                                        </button>
                                    </template>
                                    <template v-else>
                                        <a :href="attachment.content" class="icon-download p-2 text-white">
                                            <ArrowDownTrayIcon class="h-4 w-4 text-white flex-shrink-0 sm:-ml-1"
                                                aria-hidden="true" />
                                        </a>
                                    </template>
                                    <button class="icon-delete p-2 text-white"
                                        @click="deleteFile(activityItemIdx, index, activityItem.id)">
                                        <TrashIcon class="h-4 w-4 text-white flex-shrink-0 sm:-ml-1"
                                            aria-hidden="true" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="relative flex h-6 w-6 flex-none items-center justify-center bg-white">
                    <div class="h-1.5 w-1.5 rounded-full bg-gray-100 ring-1 ring-gray-300" />
                </div>
                <p class="flex-auto py-0.5 text-xs leading-5 text-gray-500">
                    <span class="font-medium text-gray-900">{{ activityItem?.metadata?.created_by?.full_name }}</span>
                    {{ activityItem?.metadata?.description }}
                    <span v-if="activityItem?.metadata?.action !== 'quote_item' && activityItem.metadata?.label"
                        class="inline-flex mr-1 items-center gap-x-0.5 rounded-md px-2 py-1 text-xs ml-1 font-medium text-white  "
                        :style="{ backgroundColor: activityItem?.metadata?.color, color: activityItem?.metadata?.text_color }"
                        :class="[
                            activityItem?.metadata?.ring_color ? `ring-1 ring-inset ring-${activityItem?.metadata?.ring_color}` : 'ring-1 ring-inset ring-gray-500/10'
                        ]">
                        {{ (activityItem.metadata.label === 'on_account' ? 'On Account' : $titleCase(activityItem?.metadata?.label))
                        }}
                    </span>


                <p v-else><span v-if="activityItem?.metadata?.label">{{ (activityItem?.metadata?.label) }}</span></p>
                </p>
                <time :datetime="activityItem?.created_at" class="flex-none py-0.5 text-xs leading-5 text-gray-500">{{
                    $updateTime(activityItem.created_at) }}</time>
            </template>
        </li>
    </ul>
    <!-- New comment form -->
    <div class="mt-6 flex gap-x-3">
        <div class="relative flex h-7 w-7 flex-none items-center justify-center bg-white">
            <img v-if="user?.image?.content" :src="user?.image?.content" alt=""
                class="inline-flex h-7 w-7 items-center justify-center rounded-full object-cover bg-gray-500">
            <span v-if="!user?.image?.content"
                class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                <span class="text-xs font-medium leading-none text-white">{{ user?.name_prefix }}</span>
            </span>

        </div>
        <form action="#" class="relative w-full">
            <div
                class="overflow-hidden rounded-lg border border-gray-300 shadow-sm focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500">
                <label for="description" class="sr-only">Description</label>
                <textarea rows="2" name="comment" id="comment" v-model="comment"
                    class="block pt-2.5 w-full resize-none border-0 py-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6"
                    placeholder="Add an item..." />

                <!-- Spacer element to match the height of the toolbar -->
                <div aria-hidden="true">
                    <div class="py-2">
                        <div class="h-9" />
                    </div>
                    <div class="h-px" />
                    <div class="py-2">
                        <div class="py-px">
                            <div class="h-9" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute inset-x-px bottom-0" >
                <!-- Actions: These are just examples to demonstrate the concept, replace/wire these up however makes sense for your project. -->
                <div class="flex flex-row-reverse flex-nowrap justify-between space-x-2 px-2 py-2 sm:px-3">
                    <Listbox as="div" v-model="labelled" class="flex-shrink-0">
                        <ListboxLabel class="sr-only">Add a label</ListboxLabel>
                        <div class="relative">
                            <ListboxButton
                                class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                                <span :class="[labelled === null ? '' : '', 'hidden truncate sm:mr-2 sm:block']">{{
                                    labelled
                                    === null ? 'Comment' : labelled }}</span>
                                <ArrowDownIcon
                                    :class="[labelled === null ? 'text-gray-300' : 'text-gray-300', 'h-4 w-4 flex-shrink-0 sm:-ml-1']"
                                    aria-hidden="true" />
                            </ListboxButton>

                            <transition leave-active-class="transition ease-in duration-100"
                                leave-from-class="opacity-100" leave-to-class="opacity-0">
                                <ListboxOptions
                                    class="absolute right-0 z-10 mt-1 max-h-56 w-52 overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                    <ListboxOption as="template" v-for="label in labels" :key="label" :value="label"
                                        v-slot="{ active }">
                                        <li
                                            :class="[active ? 'bg-gray-100' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">
                                            <div class="flex items-center">
                                                <span class="block truncate font-medium">{{ label }}</span>
                                            </div>
                                        </li>
                                    </ListboxOption>
                                </ListboxOptions>
                            </transition>
                        </div>
                    </Listbox>
                    <div class="flex gap-3">
                        <Listbox as="div" v-model="assigned" class="flex-shrink-0">
                            <ListboxLabel class="sr-only">Tag</ListboxLabel>
                            <div class="relative">
                                <ListboxButton
                                    class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                                    <UserCircleIcon v-if="!assigned"
                                        :class="[assigned === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']"
                                        aria-hidden="true" />
                                    <span v-else-if="assigned && !assigned?.image"
                                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                        <span class="text-xxs font-medium leading-none text-white">{{
                                            assigned?.name_prefix
                                            ?? 'WC'}}</span>
                                    </span>
                                    <img v-else :src="assigned?.image?.content"
                                        :class="[assigned === null ? 'text-gray-300' : 'text-gray-300', 'h-5 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1']"
                                        aria-hidden="true" />
                                    <span :class="[assigned === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{
                                        assigned ? assigned.full_name : 'Tag' }}</span>
                                </ListboxButton>

                                <transition leave-active-class="transition ease-in duration-100"
                                    leave-from-class="opacity-100" leave-to-class="opacity-0">
                                    <ListboxOptions
                                        class="absolute z-10 mt-1 max-h-60 min-w-52  overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                        <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                                            <li
                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                <div class="flex items-center">
                                                    <span
                                                        :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                            ('None') }}</span>
                                                </div>
                                                <span v-if="selected"
                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                </span>
                                            </li>
                                        </ListboxOption>
                                        <ListboxOption as="template" v-for="(employee, key) in assignees" :key="key"
                                            :value="employee" v-slot="{ active, selected }">
                                            <li
                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9 flex']">
                                                <div class="">
                                                    <div class="flex items-center gap-2">
                                                        <img v-if="employee?.image?.content"
                                                            :src="employee?.image?.content" alt=""
                                                            class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                        <span v-if="!employee?.image?.content"
                                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                            <span
                                                                class="text-xs font-medium leading-none text-white p-1">{{ employee?.name_prefix
                                                                ?? 'WC' }}</span>
                                                        </span>
                                                        <div>
                                                            <span
                                                                :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                {{ (employee.full_name) }}
                                                            </span>
                                                            <p class=" text-xs text-gray-600 group-hover:text-white "
                                                                :class="[active ? 'text-white' : '']" aria-hidden="true">
                                                                {{
                                                                (employee?.role?.name)}}</p>

                                                        </div>
                                                    </div>
                                                    <!--                                                           <div class=" inline-flex items-center rounded-md bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">{{ (employee?.role?.name) }}</div>-->
                                                </div>
                                                <span v-if="selected"
                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                </span>
                                            </li>
                                        </ListboxOption>
                                    </ListboxOptions>

                                </transition>
                            </div>
                        </Listbox>
                        <!--                        <Listbox as="div" v-model="due_date" class="flex-shrink-0">-->
                        <!--                            <ListboxLabel class="sr-only">Assign</ListboxLabel>-->
                        <!--                            <div class="relative">-->
                        <!--                                <ListboxButton class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">-->
                        <!--                                    <ClockIcon :class="[due_date === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']" aria-hidden="true" />-->
                        <!--                                    <span :class="[due_date === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{ due_date ?  due_date : 'Due Date' }}</span>-->
                        <!--                                </ListboxButton>-->

                        <!--                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">-->
                        <!--                                    <ListboxOptions class="absolute right-0 z-10 mt-1  overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">-->
                        <!--                                        <ListboxOption as="template"   v-slot="{ active }" class="cursor-pointer">-->
                        <!--                                            <li :class="[active ? 'bg-gray-100' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">-->
                        <!--                                                <VueDatePicker time-picker-inline  v-model="due_date" :format="format" inline auto-apply placeholder="Due Date" ></VueDatePicker>-->
                        <!--                                            </li>-->
                        <!--                                        </ListboxOption>-->
                        <!--                                    </ListboxOptions>-->
                        <!--                                </transition>-->
                        <!--                            </div>-->
                        <!--                        </Listbox>-->
                    </div>

                </div>
                <div  :class="[!workorder.id ? 'opacity-50 cursor-not-allowed' : '']" class="flex  flex-row items-center justify-between  border-t border-gray-200 px-2 py-2 sm:px-3">
                    <div class="flex flex-row-reverse gap-x-1" :style="{pointerEvents : !workorder.id ? 'none' : 'auto'}">
                        <button type="button" @click="openFilePicker"
                            class="group -my-2 -ml-2 inline-flex outline-none items-center rounded-full px-3 py-2 text-left text-gray-400">
                            <PaperClipIcon v-tooltip="'Attach'"
                                class="-ml-1 mr-2 h-5 w-5 group-hover:text-gray-500 outline-none" aria-hidden="true" />
                        </button>
                        <input type="file" multiple @change="handleFiles" ref="fileInput" class="hidden">
                        <button @click="openWebCamModal = true" type="button"
                            class="group -my-2 -ml-2 inline-flex outline-none items-center rounded-full px-3 py-2 text-left text-gray-400">
                            <CameraIcon v-tooltip="'Capture'"
                                class="-ml-1 mr-2 h-5 w-5 group-hover:text-gray-500 outline-none" aria-hidden="true" />
                        </button>
                        <div @click="openTaskDrawer"
                            v-has-package-feature="{ feature: 'tasks', is_feature_check: true, group_permission: 'tasks', permission: 'create' }"
                            class="group cursor-pointer -my-2 -ml-2 inline-flex items-center outline-none rounded-full px-3 py-2 text-left text-gray-400">
                            <ListBulletIcon v-tooltip="'Task'"
                                class="-ml-1 mr-1 h-5 w-5 group-hover:text-gray-500 outline-none" aria-hidden="true" />
                        </div>
                    </div>
                    <div class="flex-shrink-0 flex-row flex gap-3">
                        <button :disabled="!workorder.id" type="button" @click="cancel"
                            class=" px-2.5 py-1.5 text-sm font-semibold text-gray-900 disabled:opacity-50 disabled:cursor-not-allowed hover:text-gray-700">Cancel</button>
                        <button :disabled="!workorder.id" type="button" @click="addComment()"
                            class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold disabled:opacity-50 disabled:cursor-not-allowed text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Add</button>
                    </div>
                </div>
            </div>
        </form>
        <WebCam :open="openWebCamModal" @close="openWebCamModal = false" :fault_item_id="fault_item_id" />
        <TaskDrawer :open="taskDrawerOpen" @close="closeTaskDrawer" :action="action" @task="createTask" />
    </div>
</template>
<script setup>
import TaskDrawer from "../../Tasks/TaskDrawer.vue";
import { ListBulletIcon, ChatBubbleLeftEllipsisIcon, ChatBubbleOvalLeftEllipsisIcon as ChatBubbleOvalLeftEllipsisIconFilled, PaperClipIcon as PaperClipIconFilled } from '@heroicons/vue/20/solid'
import { TrashIcon, EyeIcon, ArrowDownIcon, DocumentTextIcon, ArrowDownTrayIcon, FunnelIcon as FunnelIconOutline } from '@heroicons/vue/24/outline'

import {
    CameraIcon,
    PaperClipIcon,
    UserCircleIcon,
    ClockIcon,
    ChevronDownIcon,
    FunnelIcon as FunnelIconSolid,
    CheckIcon
} from "@heroicons/vue/20/solid/index.js";
import {
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions, Popover,
    PopoverButton, PopoverGroup,
    PopoverPanel,
} from "@headlessui/vue";
import { Menu, MenuButton, MenuItem, MenuItems } from "@headlessui/vue";

import { computed, watch, reactive, ref, nextTick } from "vue";
import store from "../../../store/index.js";
import WebCam from "./../WebCam.vue";
import Loader from "../../reuseable/Loader.vue";
import imageCompression from 'browser-image-compression';
const workorder = computed(() => store.state.workOrderDetail.data);
const props = defineProps(['timelineLoaderRunning', 'timelineFilters',]);
const emit = defineEmits(['updateSelectedTimeLineSort'])
const user = computed(() => store.state.user.data);
const activity = computed(() => store.state.timeline.data);
const fault_item_id = computed(() => store.state.workOrderDetail.active_item_id);
let assignees = computed(() => store.state.users.data)
const action = ref(null);
const labels = ['Comment', 'Diagnostics Note', 'Technician Note']
const openWebCamModal = ref(false)
const assigned = ref(null)
const labelled = ref(labels[0])
const comment = ref(null)
const files = ref([]);
const fileInput = ref(null);
const due_date = ref(null);
const taskDrawerOpen = ref(false);
const timelineSortOptions = [
    { name: 'New', value: 'asc' },
    { name: 'Old', value: 'desc' },
];
const selectedTimelineSort = ref(timelineSortOptions[0]?.value || 'asc')
const timelineFilters = reactive(
    [
        {
            id: 'filters',
            name: 'Filters',
            options: [
                {
                    value: 'log',
                    label: 'Logs',
                    checked: false
                },
                {
                    value: 'comment',
                    label: 'Comments',
                    checked: false
                },
                {
                    value: 'sms',
                    label: 'SMS',
                    checked: false
                },
                {
                    value: 'task',
                    label: 'Tasks',
                    checked: false
                },
                {
                    value: 'attachment',
                    label: 'Attachments',
                    checked: false
                }
            ]
        },
    ]
);
function handleFilterChange() {
    fetchTimeLineData({ reset: true });
}
function changeSortValue(value) {
    selectedTimelineSort.value = value
    fetchTimeLineData({ reset: true });
}
function openTaskDrawer() {
    taskDrawerOpen.value = true;
    action.value = 'workorder'
}
function closeTaskDrawer() {
    taskDrawerOpen.value = false;
    action.value = null
}

function previewImage(src) {
    // Open modal or new window to display the image
    window.open(src, '_blank');
}

function openFilePicker() {
    fileInput.value.value = "";
    fileInput.value.click(); // Trigger the hidden file input
}

const hoverStates = reactive({});

// Function to set hover state
const setHoverState = (index, state) => {
    hoverStates[index] = state;
};
async function handleFiles(event) {
    const MAX_FILES = 3
    if (event.target.files.length > MAX_FILES) {
        event.target.value = "";
        store.dispatch('notification/showErrorNotification', {
            message: `You can only select up to ${MAX_FILES} files at a time.`
        }, { root: true });

        return;
    }
    try {
        const attachments = await attachFiles(event);
        if (attachments.length > 0) {
            await store.dispatch('timeline/createActivity', {
                id: null,
                type: 'attachment',
                'fault_item_id': fault_item_id.value,
                metadata: {
                    created_by: user.value,
                    files: attachments
                },
                created_at: new Date()
            }).catch(() => {
                store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
            }).finally(() => {
                event.target.value = "";
                store.commit('app/SetIsLoading', false, { root: true })
            });
        }
    } catch (error) {
        store.commit('app/SetIsLoading', false, { root: true })
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        console.error("Failed to process files:", error);
    }
}


async function attachFiles(event) {
    const inputFiles = event.target.files;
    const attachments = [];
    const MAX_SIZE_MB = 2;
    const options = {
        maxSizeMB: 0.7,
        maxWidthOrHeight: 1280,
        useWebWorker: true,
    };

    for (let i = 0; i < inputFiles.length; i++) {
        const file = inputFiles[i];
        if (file.size > MAX_SIZE_MB * 1024 * 1024) {
            store.dispatch('notification/showErrorNotification', {
                message: `${file.name} exceeds the ${MAX_SIZE_MB}MB limit.`,
            }, { root: true });
            continue;
        }
        if (file.type.startsWith('image/')) {
            try {
                store.commit('app/SetIsLoading', true, { root: true })
                const compressedFile = await imageCompression(file, options);
                const base64 = await imageCompression.getDataUrlFromFile(compressedFile);

                attachments.push({
                    name: file.name,
                    type: file.type,
                    size: compressedFile.size,
                    content: base64,
                });
            } catch (error) {
                console.error("Compression failed for", file.name, error);
                throw error;
            }
        } else {
            const reader = new FileReader();
            await new Promise((resolve, reject) => {
                reader.onload = () => {
                    attachments.push({
                        name: file.name,
                        type: file.type,
                        size: file.size,
                        content: reader.result,
                    });
                    resolve();
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }
    }

    return attachments;
}
const chatContainer = ref(null)
watch(activity, (newVal) => {
    nextTick(() => {
        setTimeout(() => {
            if (chatContainer.value) {
                chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
            }
        }, 200)
    })
})
const nextCursor = computed({
    get() {
        return store.state.timeline.meta.next_cursor;
    },
    set(value) {
        store.state.timeline.meta.next_cursor = value;
    }
});
const handleScroll = () => {
    if (!chatContainer.value) return;

    const { scrollTop, scrollHeight, clientHeight } = chatContainer.value;

    if (scrollTop <= 20 && nextCursor.value) {
        if (nextCursor.value) {
            fetchTimeLineData();
        }
    }
};
const isAPIInProgress = ref(false)
const isPaginationLoaderRunning = ref(false)
function fetchTimeLineData({ reset = false } = {}) {
    if (isAPIInProgress.value) return
    if (reset) {
        store.dispatch('timeline/clearTimelineInstantly');
        nextCursor.value = null;
    }
    isAPIInProgress.value = true
    isPaginationLoaderRunning.value = true
    const selectedFilters = timelineFilters[0].options
        .filter(option => option.checked)
        .map(option => option.value)

    const filterString = encodeURIComponent(JSON.stringify(selectedFilters));
    const sortString = encodeURIComponent(selectedTimelineSort.value);
    const cursorParam = nextCursor.value ? `&cursor=${nextCursor.value}` : '';
    store.dispatch('timeline/faultItemTimeline', { url: `/timeline?fault_item_id=${store.state.workOrderDetail?.active_item_id || ''}&work_order_id=${store.state.workOrderDetail.data.id}&sort=${sortString}&filters=${filterString}${cursorParam}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error in Timeline' }, { root: true });
    }).finally(() => {
        isAPIInProgress.value = false
        isPaginationLoaderRunning.value = false
    })
}
function handleUpdateTask(metadata) {
    const data = {
        ...metadata,
        id: metadata.task_id
    }
    store.dispatch('task/createTask', data).then(() => {
        store.dispatch('notification/showSuccessNotification', 'Saved Successfully', { root: true });
    }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', 'Something went wrong', { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
function createTask(task) {
    store.dispatch('timeline/createActivity', { id: null, type: 'task', 'fault_item_id': fault_item_id.value, metadata: { ...task, label: 'Task' }, created_at: new Date() }).then(() => {
        nextTick(() => {
            chatContainer.value.scrollTo({
                top: chatContainer.value.scrollHeight,
                behavior: 'smooth'
            })
        })
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    })
}
const validation_errors = ref({});
function addComment() {
    if (!comment.value) return
    store.dispatch('timeline/createActivity', { id: null, type: 'comment', 'fault_item_id': fault_item_id.value, metadata: { created_by: user.value ?? null, description: comment.value, assigned: assigned.value ?? null, label: labelled.value ?? 'Comment', }, created_at: new Date() })
        .then(() => {
            nextTick(() => {
                chatContainer.value.scrollTo({
                    top: chatContainer.value.scrollHeight,
                    behavior: 'smooth'
                })
            })
            if (fault_item_id.value) {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            }
            comment.value = null;
            assigned.value = null;
            labelled.value = null;
            due_date.value = null
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });
}

const isImage = (type) => type?.startsWith('image/');
const isPDF = (type) => type === 'application/pdf';
const isExcel = (type) => ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'].includes(type);
const isWord = (type) => ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'].includes(type);
const isZip = (type) => ['application/zip', 'application/x-zip-compressed', 'application/x-7z-compressed'].includes(type);


function deleteFile(activityIndex, attachmentIndex, activityId) {
    const act = activity.value;
    if (act && act[activityIndex].type === 'attachment' && act[activityIndex].metadata.files.length > attachmentIndex) {
        let files = act[activityIndex].metadata.files;
        let inPayload = files[attachmentIndex];
        files.splice(attachmentIndex, 1)
        store.dispatch('timeline/removeFile', { id: activityId, files: files, inPayload: inPayload }).then(() => {
            if (files.length === 0) {
                act.splice(activityIndex, 1)
            }
            store.dispatch('notification/showSuccessNotification', { message: 'Removed Successfully' }, { root: true });
        }).catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        })


    }
}
const format = (date) => {
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
    due_date.value = `${month}/${day}/${year}`
    return `${day}/${month}/${year}`;
}
function cancel() {
    due_date.value = null
    comment.value = null;
    assigned.value = null;
    labelled.value = null;
}
</script>
