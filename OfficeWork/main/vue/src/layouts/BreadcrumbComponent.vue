<template>
    <div class="hidden md:flex md:items-center md:justify-between">
        <div class="sm:flex-auto">
            <nav class="flex" aria-label="Breadcrumb">
                <ol role="list" class="flex items-center space-x-4">
                    <li>
                        <div>
                            <router-link :to="{ name : 'Dashboard' }" class="text-gray-400 hover:text-gray-500">
                                <HomeIcon class="h-5 w-5 flex-shrink-0" aria-hidden="true" />
                                <span class="sr-only">Home</span>
                            </router-link>
                        </div>
                    </li>
                    <li v-for="page in breadcrumbs" :key="page.name">
                        <div class="flex items-center">
                            <ChevronRightIcon class="h-5 w-5 flex-shrink-0 text-gray-400" aria-hidden="true" />
                            <router-link :to="page.to" :class="['ml-4 text-sm font-medium hover:text-gray-700', page.current ? 'text-gray-900' : 'text-gray-500']" :aria-current="page.current ? 'page' : undefined">{{ page.name }}</router-link>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</template>
<script setup>
import {ChevronRightIcon, HomeIcon} from "@heroicons/vue/20/solid/index.js";
const props = defineProps(['breadcrumbs'])
</script>
