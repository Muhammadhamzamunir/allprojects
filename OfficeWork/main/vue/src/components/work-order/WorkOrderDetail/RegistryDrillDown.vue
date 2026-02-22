<template>
  <div class="w-full">
    <!-- Breadcrumb Navigation -->
    <nav class="flex pb-4 w-full" aria-label="Breadcrumb">
      <ol class="flex items-center space-x-2 justify-between w-full">
        <div class="flex space-x-4 flex-wrap max-w-[75%]">
          <li v-for="(crumb, index) in breadcrumbs" :key="crumb.id || 'group'" class="flex items-center cursor-pointer"
            @click="navigateTo(index)">
            <ChevronRightIcon v-if="index > 0" class="h-4 w-4 text-gray-400" aria-hidden="true" />
            <span :class="[
              'text-xs font-medium hover:text-gray-700',
              crumb.current ? 'text-gray-900' : 'text-gray-500',
              index > 0 ? 'ml-2' : '',
            ]">
              {{ crumb.name }}
            </span>
          </li><span class="text-red-600 text-[15px] relative -left-2 -mt-1">*</span>
        </div>

        <!-- Search Bar -->
        <input type="search" placeholder="Search..." v-model="query" @input="debouncedFetch"
          @keyup.enter="fetchRegistries(currentParentId.value)"
          class="w-36 rounded-md border-0 py-1.5 pl-3 text-sm text-gray-900 ring-1 ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-indigo-600" />

      </ol>
    </nav>

    <!-- Loader -->
    <div v-if="loading" class="py-6 flex justify-center items-center">
      <Loader :isLoading="loading" />
    </div>

    <!-- Registry Grid -->
    <div v-else class="max-h-96 overflow-y-scroll py-3 px-2">
      <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
        <!-- Create New -->
        <li  @click="openRegistryDrawer"
          class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
          <div class="flex flex-1 flex-col p-2">
            <PlusIcon class="mx-auto h-12 w-12 text-gray-400" />
            <h3 class="mt-2 text-sm font-medium">Create New</h3>
          </div>
        </li>

        <!-- Registry Items -->
        <li v-for="item in registries" :key="item.id" @click="selectRegistry(item)" :class="[
          selectedRegistry === item.id ? 'ring-2 ring-indigo-500' : '',
          'col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500'
        ]">
          <div class="flex flex-1 flex-col p-2">
            <img class="mx-auto h-16 w-16 rounded object-contain" :src="item.image?.content ?? placeholderImage"
              alt="" />
            <h3 class="mt-2 text-sm font-medium">{{ item.name }}</h3>
          </div>
        </li>
      </ul>
    </div>

    <p v-if="errorMsg" class="mt-2 text-sm text-red-600">
      {{ errorMsg }}
    </p>
    <div>
      <RegisteryDrawer v-if="registryDrawerOpen" :open="registryDrawerOpen" :registeryType="registeryType"
        :selectedRegistryForUpdate="selectedRegistryForUpdate" :selectedRegisteryParentIDs="selectedRegisteryParentIDs"
        @refreshRegistryCatalog="refreshRegistryCatalog" @close="closeRegistryDrawer" />
    </div>

  </div>

</template>

<script setup>
import { ref, watch, onMounted, defineAsyncComponent } from 'vue';
import { ChevronRightIcon, PlusIcon } from '@heroicons/vue/24/outline';
const RegisteryDrawer = defineAsyncComponent(() => import('../../settings/components/Registery/RegisteryDrawer.vue'));
import axios from 'axios';
import Loader from '../../reuseable/Loader.vue';
import store from '../../../store';
const props = defineProps({
  model: Object,
  errorMsg: String,
});
import { debounce } from 'lodash';
const emit = defineEmits(['update:model', 'breadcrumbTrail']);
const placeholderImage = new URL('../../../assets/businessLogo.jpg', import.meta.url).href;
const registries = ref([]);
const breadcrumbs = ref([{ id: null, name: 'Group', current: true }]);
const selectedRegistry = ref(null);
const query = ref('');
const loading = ref(false);
const currentParentId = ref(null);
const registryDrawerOpen = ref(false);
const registeryType = ref('asset');
const selectedRegistryForUpdate = ref(null);
const selectedRegisteryParentIDs = ref([]);


onMounted(() => {
  selectItem()
});
const fetchRegistries = async (parentId = null) => {
  loading.value = true;
  try {
    const res = await store.dispatch('registery/getRegisteryByParentId', `/registories?parent_id=${parentId ?? ''}&search=${query.value}&registry_type=asset`);
    registries.value = (res.data.data || []).slice().sort((a, b) => {
      const nameA = a?.name?.toLowerCase?.() ?? '';
      const nameB = b?.name?.toLowerCase?.() ?? '';
      return nameA.localeCompare(nameB);
    });
    currentParentId.value = parentId;
  } catch (error) {
    console.error('Failed to fetch registries:', error);
  } finally {
    loading.value = false;
  }
};


const selectRegistry = async (item) => {
  updateBreadcrumbTrail(item);

  if (item.has_children) {
    await fetchRegistries(item.id);
  } else {
    selectedRegistry.value = item.id;
    emit('update:model', { ...props.model, registry_id: item.id });
  }
};
const updateBreadcrumbTrail = (item) => {
  const last = breadcrumbs.value[breadcrumbs.value.length - 1];

  if (last?.id === item.id) return;

  if (breadcrumbs.value.length > 1 && !last?.has_children) {
    breadcrumbs.value.pop();
  }

  breadcrumbs.value.push({
    id: item.id,
    name: item.name,
    current: true,
    has_children: item.has_children,
    parentId: item.parent_id,
    type: item.type,
  });

  breadcrumbs.value.forEach((crumb, idx) => {
    crumb.current = idx === breadcrumbs.value.length - 1;
  });

  emit('breadcrumbTrail', breadcrumbs.value);
};

const debouncedFetch = debounce(() => {
  fetchRegistries(currentParentId.value)
}, 500)


const navigateTo = async (index) => {
  breadcrumbs.value = breadcrumbs.value.slice(0, index + 1);
  breadcrumbs.value.forEach((crumb, idx) => crumb.current = idx === index);
  selectedRegistry.value = null;
  emit('breadcrumbTrail', breadcrumbs.value);
  await fetchRegistries(breadcrumbs.value[index].id);
};


const preloadPath = async (registryId) => {
  loading.value = true;
  try {
    const data = props.model;
    breadcrumbs.value = [{ id: null, name: 'Group', current: false }, ...data.registry_breadcrumbs];
    breadcrumbs.value.forEach((crumb, idx) => crumb.current = idx === breadcrumbs.value.length - 1);
    const lastCrumb = breadcrumbs.value[breadcrumbs.value.length - 1];
    selectedRegistry.value = registryId;
    emit('breadcrumbTrail', breadcrumbs.value);
    await fetchRegistries(lastCrumb.parent_id || lastCrumb.parentId);
  } catch (error) {
    console.error('Failed to preload registry path:', error);
  } finally {
    loading.value = false;
  }
};




watch(() => props.model?.id, (newVal) => {
  selectItem()
})

watch(() => props.model?.is_old_asset, (newVal) => {
  if(newVal) {
    selectItem()
  } 
})
function selectItem() {
  if (props.model?.registry_id) {
    preloadPath(props.model.registry_id);
  } else {
    fetchRegistries(null);
  }
}
function openRegistryDrawer() {
  registryDrawerOpen.value = true
  selectedRegisteryParentIDs.value = {
    selectGroupParent: breadcrumbs.value[1]?.id,
    selectedModelParent: breadcrumbs.value[2]?.id,
    selectedVariantParent: breadcrumbs.value[3]?.id,
  };
  selectedRegistry.value = null
  registeryType.value = breadcrumbs.value.length === 1 ? 'group' : breadcrumbs.value.length === 2 ? 'brand' : breadcrumbs.value.length === 3 ? 'model' : 'variant';

}

function closeRegistryDrawer() {
  registryDrawerOpen.value = false;
  getCatalog()
}

function refreshRegistryCatalog(registry_type, parentId, type) {
  const last = breadcrumbs.value[breadcrumbs.value.length - 1];
  last.has_children = last.type === 'variant' ? false : true;
  if(last.type === 'variant') {
   selectRegistry(last);
  }
  // last.children.push(type);
  fetchRegistries(parentId);
}
function getCatalog() {
  const filter = encodeURIComponent(JSON.stringify(['children']));
  store.dispatch('registery/getRegistery', `/registories?registry_type=custom&with=${filter}`).then((res) => { }).catch((err) => {
    store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
  })
}
</script>
