<template>
    <div class="">
        <div class="">
            <div class="">
                <div class="">
                    <div  class="py-2 flex items-center justify-end gap-x-3">
                        <button type="button" v-has-permission="'create-tasks'" @click="openTaskDrawer({})" class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Task</button>
                    </div>
                </div>
                <TableComponent :data="tasks"
                                :columns="columns"
                                :is_side_checkbox="true"
                                :bulk_action_menus="['Mark as Completed']"
                                :perPage="perPage"
                                :is_task="true"
                                :isLoading="isLoading"
                                :meta="meta"
                                :filters="filters"
                                :statusGroups="[]"
                                :favouritesFilters="favouritesFilters"
                                @updateColumns="handleColumnsChange"
                                @updateDateAndSearchTextAndPerPage="handleUpdateDateAndSearchTextAndPerPage"
                                @updateFiltersORDateRangeOrPerPageOrSearchText="handleUpdateFiltersORDateRangeOrPerPageOrSearchText"
                                @updatePage="handleUpdatePage"
                                @navigate="handleNavigate"
                                @updateStatus="handleUpdateStatus"
                                @selectedItems="selectedItems"
                />
            </div>
        </div>
    </div>
    <TaskDrawer :open="taskDrawerOpen" @close="closeTaskDrawer" :action="action" :task="task" />
</template>


<script setup>
import {ref, computed, watch, onMounted, inject, reactive} from 'vue';
import { differenceInCalendarDays } from 'date-fns';
import store from '../../store/index.js';
import TaskDrawer from './TaskDrawer.vue';
import router from "../../router/router.js";
import {useRoute} from "vue-router";
import TableComponent from "../reuseable/TableComponent.vue";
import {PlusIcon} from "@heroicons/vue/24/outline/index.js";
import {useRequireFeature} from "../../composables/useRequireFeature";
useRequireFeature('tasks')
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const taskDrawerOpen = ref(false);
const action = ref(null);
const task = ref({});
const isLoading = ref(false);
const selectedTask = ref([]);
const route = useRoute();
const tabs = ref([
    { name: 'To Do', value: 'to_do', current: true },
    { name: 'Completed', value: 'completed', current: false },
]);
const searchText = ref('');
const dateRange = ref([])
watch(() => route.query.action, () => {
    if(route.query.action) openTaskDrawer(null)
})
const filteredTasksToDo = ref({
    overdue: [],
    today: [],
    upcoming: [],
});
const perPage = ref(10);
const meta = computed((() => store.state.task.meta))
const filteredTasksCompleted = ref([]);

const tasks = computed(() => store.state.task.data);

onMounted(async () => {
    if(route.query.action) openTaskDrawer(null)
    setBreadcrumbs([
        { name: 'Tasks', to: { name: 'Tasks' }, current: true },
    ]);
    await Promise.all([getEmployees(), getTasks()]);
});


function getEmployees(){
    // isLoading.value = true
    store.dispatch('employee/getEmployees').finally(() => {
        // isLoading.value = false
    })
}
function getTasks() {
    isLoading.value = true
    store.dispatch('task/getTasks', { url: 'tasks?count=10'}).then(() => {
    }).catch((error)=>{
        if(![401, 419].includes(error.response.status)){
            store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true })
        }
    }).finally(() => {
        isLoading.value = false
    });
}

watch(tasks, (newTasks) => {
    const now = new Date();
    const today = new Date(now.setHours(0, 0, 0, 0));

    filteredTasksToDo.value = {
        overdue: [],
        today: [],
        upcoming: [],
    };
    filteredTasksCompleted.value = [];

    newTasks.forEach(task => {
        const dueDate = new Date(task.due_date);
        if (task.completed) {
            filteredTasksCompleted.value.push(task);
            selectedTask.value.push(task);

        } else if (dueDate < today) {
            filteredTasksToDo.value.overdue.push(task);
        } else if (dueDate.toDateString() === today.toDateString()) {
            filteredTasksToDo.value.today.push(task);
        } else {
            filteredTasksToDo.value.upcoming.push(task);
        }
    });
});
function switchTab(tab) {
    tabs.value.forEach(t => {
        t.current = t.name === tab.name;
    });
}

function updateTime(futureDate) {
    if (!futureDate) {
        return '';
    }
    const now = new Date();
    const targetDate = new Date(futureDate);
    const diffDays = differenceInCalendarDays(targetDate, now);

    const dayWord = Math.abs(diffDays) === 1 ? 'Day' : 'Days';

    if (diffDays > 0) {
        return `${diffDays} ${dayWord} left`;
    } else if (diffDays < 0) {
        return `Overdue by ${Math.abs(diffDays)} ${dayWord}`;
    } else {
        return 'Today';
    }
}

function openTaskDrawer(item = {}) {
    taskDrawerOpen.value = true;
    action.value = 'mainTaskPage';
    task.value = item;
}

function closeTaskDrawer() {
    taskDrawerOpen.value = false;
    action.value = null;
    task.value = null;
}

function handleCheckboxChange(lastTask){
    store.dispatch('task/createTask', {
        ...lastTask,
        completed: !lastTask?.completed,
        assigned: lastTask?.assigned_to,
        created_by: lastTask?.assigned_by,
        work_order_id: lastTask?.work_order?.id
    }).then(() => {
        store.dispatch('notification/showSuccessNotification', 'Saved Successfully', {root :true});
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', 'Something went wrong',{root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();
const permissions = computed(()=> store.state.permissions.data)
watch(permissions, (newVal)=>{
    checkAndApplyPermissions()
})
onMounted(()=>{
    checkAndApplyPermissions()
})
function checkAndApplyPermissions(){
    const hasCreatePermission = checkPermission('create-tasks');
    const hasEditPermission = checkPermission('edit-tasks');
    const hasID = route.params.id;
    if (hasCreatePermission && hasEditPermission) {
        saveButtonRef.value = true;
    }
    else if (hasCreatePermission && !hasID  ) {
        saveButtonRef.value = true;
    }
    else if (hasEditPermission && hasID) {
        saveButtonRef.value = true;
    }
    else {
        saveButtonRef.value = false;
    }
}
const filters = reactive(
    [
        {
            id: 'status',
            name: 'Status',
            options: [
                {
                    value: 'completed',
                    label: 'Completed',
                    checked: false
                },
                {
                    value: 'overdue',
                    label: 'Over Due',
                    checked: false
                },
                {
                    value: 'today',
                    label: 'Today',
                    checked: false
                },
                {
                    value: 'upcoming',
                    label: 'Upcoming',
                    checked: false
                },

            ],
        },
    ]
);

const columns = computed(() => {
    const storedColumns = store.state.task.preferences?.columns || [];
   const defaultCols = defaultColumns.value;
  const defaultMap = new Map(defaultCols.map(col => [col.id, col]));
  const orderedFromStored = storedColumns
    .map(stored => {
      const defaultColumn = defaultMap.get(stored.id);
      if (!defaultColumn) return null; 

      return reactive({
        ...stored,
        key: defaultColumn.key,
        label: defaultColumn.label,
        value: defaultColumn?.value || null,
        sort_on: defaultColumn.sort_on,
        sorted: defaultColumn.sorted,
      });
    })
    .filter(Boolean);

  const storedIds = new Set(storedColumns.map(col => col.id));
  const newColumns = defaultCols
    .filter(defaultCol => !storedIds.has(defaultCol.id));

  return [...orderedFromStored, ...newColumns];
});
const favouritesFilters = computed(() => store.state.task.preferences?.favourite_filters || []);
const defaultColumns = ref([
    { id: 1, label: 'Title', key: 'title', value:'title' ,sort_on: 'title', visible: true, sorted: 'not' },
    { id: 2, label: 'Description', key: 'description', value:'description', sort_on: 'description', visible: true, sorted: 'not' },
    { id: 3, label: 'Assigned By', key: 'employee', value:'assigned_by', sort_on: 'assigned_by.full_name', visible: true, sorted: 'not' },
    { id: 4, label: 'Assigned To', key: 'employee',  value:'assigned_to', sort_on: 'assigned_to.full_name', visible: true, sorted: 'not' },
    { id: 5, label: 'Status', key: 'badge_status',  value:'status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 8, label: 'Due Date', key: 'due_date', sort_on: 'due_date', visible: true, sorted: 'not' },
    { id: 9, label: 'Reference', key: 'reference_no',  value:'work_order.uid', sort_on: 'work_order.uid', visible: true, sorted: 'not' },
    { id: 6, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 7, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'tasks',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.task.preferences){
            store.state.task.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.task.preferences.columns = res.data.data?.columns   
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
const handleUpdateStatus = (lead) => {
    return
};
const handleNavigate = (task) => {
    openTaskDrawer(task)
}
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
}
const handleUpdateFiltersORDateRangeOrPerPageOrSearchText = (obj) => {
    isLoading.value = true
    const selectedOptions = obj.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(obj.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(obj.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('task/getTasks', { url: `/tasks?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false

    });
}
function handleUpdatePage(link){
    isLoading.value = true
    const selectedOptions = link.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(link.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(link.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('task/getTasks', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
function selectedItems(items){
    store.dispatch('task/markAsComplete', items.map((item)=>item.id)).then(()=>{
        const selectedOptions = filters.map(section => ({
            id: section.id,
            selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
        }));
    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('task/getTasks', { url: `/tasks?&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
</script>

