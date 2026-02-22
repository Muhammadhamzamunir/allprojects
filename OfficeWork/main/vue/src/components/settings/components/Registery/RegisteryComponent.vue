<template>
    <div class="pb-6 border-b border-gray-300">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Resource Catalog</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and organize your categories and custom categories.</p>
    </div>
    <div>
        <div class="sm:hidden">
            <label for="tabs" class="sr-only">Select a tab</label>
            <select @change="switchTab($event)" id="tabs" name="tabs" class="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                <option v-for="tab in tabs" :key="tab.name" :value="tab.name" :selected="tab.current">{{ tab.name }}</option>
            </select>
        </div>
        <div class="hidden sm:block">
            <div class="">
                <nav class="border-b border-gray-300 -mb-px flex space-x-8" aria-label="Tabs">
                    <a v-for="tab in tabs" :key="tab.name" @click.prevent="selectTab(tab)"
                       :class="[tab.current ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 px-1 cursor-pointer py-4 text-sm font-medium']"
                       :aria-current="tab.current ? 'page' : undefined">{{ tab.name }}</a>
                </nav>
            </div>
        </div>
        <div v-if="selectedTab.value==='asset'" class="mt-10">
          <div class="sm:grid grid-cols-12">
              <div class="col-span-3 border-r border-gray-200">
                  <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                      <h2 class="font-semibold text-sm text-gray-900">Group</h2>
                      <button @click="handleOpenDrawer('group')" v-has-permission="'create-catalog-items'"
                              class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Group</button>
                  </div>
                  <div class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                      <div v-if="groupLoading" class="py-6 flex justify-center items-center">
                          <Loader :isLoading="groupLoading" />
                      </div>
                      <div v-else v-for="registry in groups" :key="registry.id">
                          <div class="p-1">
                              <div @click="selectGroup(registry)"
                                   class="px-3 py-3 flex justify-between relative items-center group hover:rounded-xl hover:bg-gray-100 cursor-pointer"
                                   :class="{ 'bg-gray-100 rounded-xl': selectedGroup?.id === registry.id }">
                                  <h2 class="font-medium text-sm text-gray-800">{{ registry.name }}</h2>
                                  <span @click.stop="openUpdateRegistryDrawer(registry, 'group')"
                                        class="absolute right-7 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                  <ChevronRightIcon class="h-4 w-4 text-gray-800"/>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-span-3 border-r border-gray-200">
                  <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                      <h2 class="font-semibold text-sm text-gray-900">Brand</h2>
                      <button @click="handleOpenDrawer('brand')" v-has-permission="'create-catalog-items'"
                              class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Brand</button>
                  </div>
                  <div class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                      <div v-if="brandLoading" class="py-6 flex justify-center items-center">
                          <Loader :isLoading="brandLoading" />
                      </div>
                      <div v-else v-for="brand in brands" :key="brand.id">
                          <div class="p-1">
                              <div @click="selectBrand(brand)"
                                   class="px-3 py-3 hover:bg-gray-100 group relative hover:rounded-xl cursor-pointer flex justify-between items-center"
                                   :class="{ 'bg-gray-100 rounded-xl': selectedBrand?.id === brand.id }">
                                  <div class="flex items-center gap-2">
                                      <h2 class="font-medium text-sm text-gray-800">{{ brand.name }}</h2>
                                  </div>
                                  <span @click.stop="openUpdateRegistryDrawer(brand, 'brand')"
                                        class="absolute right-7 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                  <ChevronRightIcon class="h-4 w-4 text-gray-800"/>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-span-3 border-r border-gray-200">
                  <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                      <h2 class="font-semibold text-sm text-gray-900">Model</h2>
                      <button @click="handleOpenDrawer('model')" v-has-permission="'create-catalog-items'"
                              class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Model</button>
                  </div>
                  <div class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                      <div v-if="modelLoading" class="py-6 flex justify-center items-center">
                          <Loader :isLoading="modelLoading" />
                      </div>
                      <div v-else v-for="model in models" :key="model.id">
                          <div class="p-1">
                              <div @click="selectModel(model)"
                                   class="px-3 py-3 group relative hover:bg-gray-100 hover:rounded-xl cursor-pointer flex justify-between items-center"
                                   :class="{ 'bg-gray-100 rounded-xl': selectedModel?.id === model.id }">
                                  <h2 class="font-medium text-sm text-gray-800">{{ model.name }}</h2>
                                  <span @click.stop="openUpdateRegistryDrawer(model, 'model')"
                                        class="absolute right-7 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                  <ChevronRightIcon class="h-4 w-4 text-gray-800"/>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-span-3">
                  <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                      <h2 class="font-semibold text-sm text-gray-900">Variant</h2>
                      <button @click="handleOpenDrawer('variant')" v-has-permission="'create-catalog-items'"
                              class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Variant</button>
                  </div>
                  <div v-if="variantLoading" class="py-6 flex justify-center items-center">
                      <Loader :isLoading="variantLoading" />
                  </div>
                  <div v-else class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                      <div  v-for="variant in variants" :key="variant.id">
                          <div class="p-1">
                              <div class="px-3 py-3 group relative hover:bg-gray-100 hover:rounded-xl cursor-pointer flex justify-between items-center"
                                   :class="{ 'bg-gray-100 rounded-xl': selectedVariant?.id === variant.id }">
                                  <h2 class="font-medium text-sm text-gray-800">{{ variant.name }}</h2>
                                  <span @click.stop="openUpdateRegistryDrawer(variant, 'variant')"
                                        class="absolute right-4 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
        </div>
        <div v-if="selectedTab.value==='custom'" class="mt-10">
            <div class="sm:grid grid-cols-12">
                <div class="col-span-3 border-r border-gray-200">
                    <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                        <h2 class="font-semibold text-sm text-gray-900">Group</h2>
                        <button @click="handleOpenCustomCatalogDrawer(null, 'group')"
                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Group</button>
                    </div>
                    <div class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                        <div v-if="groupLoading" class="py-6 flex justify-center items-center">
                            <Loader :isLoading="groupLoading" />
                        </div>
                        <div v-else v-for="item in groups" :key="item.id">
                            <div class="p-1">
                                <div @click="selectCustomGroup(item)"
                                     class="px-3 py-3 flex justify-between items-center relative group hover:rounded-xl hover:bg-gray-100 cursor-pointer"
                                     :class="{ 'bg-gray-100 rounded-xl': selectedCustomGroup?.id === item.id }">
                                    <h2 class="font-medium text-sm text-gray-800">{{ item.name }}</h2>
                                    <span @click.stop="handleOpenCustomCatalogDrawer(item, 'group')"
                                          class="absolute right-7 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                    <ChevronRightIcon class="h-4 w-4 text-gray-800"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-3 border-r border-gray-200">
                    <div class="bg-gray-100 px-3 py-3 justify-between flex items-center">
                        <h2 class="font-semibold text-sm text-gray-900">Values</h2>
                        <button @click="handleOpenCustomCatalogDrawer(null, 'value')"
                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 px-2">+ Add Value</button>
                    </div>
                    <div class="min-h-[65vh] max-h-[65vh] overflow-y-scroll">
                        <div v-if="valueLoading" class="py-6 flex justify-center items-center">
                            <Loader :isLoading="valueLoading" />
                        </div>
                        <div v-else v-for="item in values" :key="item.id">
                            <div class="p-1">
                                <div class="px-3 py-3 hover:bg-gray-100 hover:rounded-xl cursor-pointer flex justify-between relative group items-center"
                                     :class="{ 'bg-gray-100 rounded-xl': selectedCustomValue?.id === item.id }">
                                    <h2 class="font-medium text-sm text-gray-800">{{ item.name }}</h2>
                                    <span @click.stop="handleOpenCustomCatalogDrawer(item, 'value')"
                                          class="absolute right-4 items-center rounded-lg bg-white px-2 hidden group-hover:block py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-500/10 ring-inset">Edit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <RegisteryDrawer :open="openDrawer" :registeryType="registeryType" :selectedRegistryForUpdate="selectedRegistryForUpdate" :selectedRegisteryParentIDs="selectedRegisteryParentIDs" @close="closeDrawer" @refreshRegistryCatalog="refreshRegistryCatalog" @deleteRegistry="handleDeleteRegistry"/>
    <CustomCatalogDrawer :open="openCustomCatalogDrawer" :selectedRegistryForUpdate="selectedCustomRegistryForUpdate" :registeryType="selectedGroupType" :selectedRegisteryParentIDs="selectedGroupParentIDs" @close="closeCustomCatalogDrawer" @refreshRegistryCatalog="refreshRegistryCatalog" @updatedItem="handleUpdatedItem" @deleteRegistry="handleDeleteRegistry"/>
</template>

<script setup>
import { ref, computed, inject, onMounted } from 'vue';
import { ChevronRightIcon } from '@heroicons/vue/20/solid';
import RegisteryDrawer from './RegisteryDrawer.vue';
import CustomCatalogDrawer from './CustomCatalogDrawer.vue';
import Loader from '../../../reuseable/Loader.vue';
import store from '../../../../store/index.js';

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

const groups = ref([]);
const brands = ref([]);
const models = ref([]);
const variants = ref([]);
const values = ref([]);

const groupLoading = ref(false);
const brandLoading = ref(false);
const modelLoading = ref(false);
const variantLoading = ref(false);
const valueLoading = ref(false);

const loadingByType = {
    group: groupLoading,
    brand: brandLoading,
    model: modelLoading,
    variant: variantLoading,
    value: valueLoading,
};

const selectedGroup = ref(null);
const selectedBrand = ref(null);
const selectedModel = ref(null);
const selectedVariant = ref(null);
const selectedCustomGroup = ref(null);
const selectedCustomValue = ref(null);
const registeryType = ref(null);
const selectedRegisteryParentIDs = ref({});
const selectedRegistryForUpdate = ref(null);
const openDrawer = ref(false);
const openCustomCatalogDrawer = ref(false);
const selectedGroupParentIDs = ref({});
const selectedCustomRegistryForUpdate = ref(null);
const selectedGroupType = ref(null);

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Resource Catalog', to: { name: 'ResourceCatalog' }, current: true },
    ]);
    getRegistery('asset', null, 'group');
});

const tabs = ref([
    { name: 'Asset', value: 'asset', current: true },
    { name: 'Custom', value: 'custom', current: false },
]);

const selectedTab = computed(() => tabs.value.find(tab => tab.current));

function switchTab(event) {
    const selectedTabName = event.target.value;
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTabName;
    });
    getRegistery(selectedTab.value, null, 'group');
}

function selectTab(tab) {
    tabs.value.forEach(t => {
        t.current = t.name === tab.name;
    });
    getRegistery(tab.value, null, 'group');
}

async function getRegistery(registry_type = 'asset', parentId = null, type = 'group') {
    const loadingRef = loadingByType[type];
    if (loadingRef) loadingRef.value = true;

   
    if (type === 'group') {
        brands.value = [];
        models.value = [];
        variants.value = [];
        selectedGroup.value = null;
        selectedBrand.value = null;
        selectedModel.value = null;
        selectedVariant.value = null;
    } else if (type === 'brand') {
        models.value = [];
        variants.value = [];
        selectedBrand.value = null;
        selectedModel.value = null;
        selectedVariant.value = null;
    } else if (type === 'model') {
        variants.value = [];
        selectedModel.value = null;
        selectedVariant.value = null;
    } else if (type === 'value') {
        values.value = [];
        selectedCustomValue.value = null;
    }

    try {
        const res = await store.dispatch('registery/getRegistery', `/registories?parent_id=${parentId ?? ''}&registry_type=${registry_type}&type=${type}`);
        if (type === 'group') groups.value = res.data.data;
        else if (type === 'brand') brands.value = res.data.data;
        else if (type === 'model') models.value = res.data.data;
        else if (type === 'variant') variants.value = res.data.data;
        else if (type === 'value') values.value = res.data.data;
    } catch (error) {
        console.error('Failed to fetch registries:', error);
    } finally {
        if (loadingRef) loadingRef.value = false;
    }
}

function selectGroup(registry) {
    selectedGroup.value = registry;
    getRegistery('asset', registry.id, 'brand');
}

function selectBrand(brand) {
    selectedBrand.value = brand;
    getRegistery('asset', brand.id, 'model');
}

function selectModel(model) {
    selectedModel.value = model;
    getRegistery('asset', model.id, 'variant');
}

function selectCustomGroup(item) {
    selectedCustomGroup.value = item;
    getRegistery('custom', item.id, 'value');
}

function handleOpenDrawer(type) {
    registeryType.value = type;
    selectedRegisteryParentIDs.value = {
        selectGroupParent: selectedGroup.value?.id,
        selectedModelParent: selectedBrand.value?.id,
        selectedVariantParent: selectedModel.value?.id,
    };
    openDrawer.value = true;
}

function openUpdateRegistryDrawer(registry, type) {
    selectedRegistryForUpdate.value = registry;
    registeryType.value = type;
    selectedRegisteryParentIDs.value = {
        selectGroupParent: selectedGroup.value?.id,
        selectedModelParent: selectedBrand.value?.id,
        selectedVariantParent: selectedModel.value?.id,
    };
    openDrawer.value = true;
}

function closeDrawer() {
    openDrawer.value = false;
    registeryType.value = null;
    selectedRegistryForUpdate.value = null;
    selectedRegisteryParentIDs.value = {};
}

function handleOpenCustomCatalogDrawer(registry, type) {
    selectedCustomRegistryForUpdate.value = registry;
    selectedGroupType.value = type;
    selectedGroupParentIDs.value = {
        selectGroupParent: selectedCustomGroup.value?.id,
    };
    openCustomCatalogDrawer.value = true;
}

function closeCustomCatalogDrawer() {
    openCustomCatalogDrawer.value = false;
    selectedGroupType.value = null;
    selectedGroupParentIDs.value = {};
    selectedCustomRegistryForUpdate.value = null;
}

function refreshRegistryCatalog(registry_type, parentId, type) {
    getRegistery(registry_type, parentId, type);
}

function handleUpdatedItem(item) {
    if (item.type === 'group') {
        const index = groups.value.findIndex(g => g.id === item.id);
        if (index !== -1) groups.value[index] = item;
    } else if (item.type === 'brand') {
        const index = brands.value.findIndex(b => b.id === item.id);
        if (index !== -1) brands.value[index] = item;
    } else if (item.type === 'model') {
        const index = models.value.findIndex(m => m.id === item.id);
        if (index !== -1) models.value[index] = item;
    } else if (item.type === 'variant') {
        const index = variants.value.findIndex(v => v.id === item.id);
        if (index !== -1) variants.value[index] = item;
    } else if (item.type === 'value') {
        const index = values.value.findIndex(v => v.id === item.id);
        if (index !== -1) values.value[index] = item;
    }
}

function handleDeleteRegistry(item) {
    refreshRegistryCatalog(item.registry_type, item.parent_id, item.type);
}
</script>