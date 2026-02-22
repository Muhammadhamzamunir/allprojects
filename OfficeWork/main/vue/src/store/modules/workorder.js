import axiosClient from "../../axios.js";
import store from "../index.js";
import {computed, watch} from "vue";
import tax from "./tax.js";

const state = {
    loading: false,
    showPaymentModal: false,
    againAPiCall:0,
    showAfterPaymentModal: false,
    scheduled_workorders: [],
    order_types: [],
    task_types: ['Repair','Parts Replacement','Diagnosis','Diagnosis & Repair','Install or Replace','Inspection','New Build','Remote Support','Onsite Support','Other'],
    issues: ['Repair','Parts Replacement','Diagnosis','Diagnosis & Repair','Install or Replace','Inspection','New Build','Remote Support','Onsite Support','Other'],
    priority: ['High', 'Normal', 'Low'],
    status: ['draft', 'in progress', 'completed'],
    deliveryOptions: ['none', 'pickup','click & collect', 'shipping'],
    courierTypes: ['none', 'FedEx', 'AuPost', 'UPS'],
    timerStates:{},
    TYPE: 'purchase',
    data: {
        id: null,
        uid: null,
        type: 'Workorder',
        status : null,
        barcode_number : null,
        dynamic_attributes: {
            order_details: {},
            customer: {},
            assets : {},
            assets_other_information: []
        },
        customer : null,
        lead : null,
        item_or_service: null,
        order_type_id: null,
        employee: null,
        due_date: null,
        schedule_date: null,
        duration: {
            hours: '' ,
            minutes: ''
        },
        location: null,
        note: '',
        evaluation_note: '',
        prevNote: '',
        priority: 'Normal',
        timer: '00:00:00',
        timer_status:'idle',
        leave_time:null,
        checklist: null,
        tasks: [],
        balances:[],
        quote: {
            id:null,
            items : [],
            subtotal : 0.00,
            total : 0.00,
            tax : 0.00,
            discount : 0.00,
            profit : 0.00,
        },
        delivery: {
            id: null,
            type: 'none',
            courier_type: null,
            is_same_as_secondary_address: true,
            secondary_address: null,
            delivery_type:'express',

        },
        work_order_timers: [],
        payments: [],
        invoices: [],
        estimates: [],
        notes: [],
        timeline: [],

    },
    workorders: [],
    preferences: {},
    links: {},
    meta: {},
    stats: [],
};

const mutations = {
    updateWorkOrderData(state, data) {
        state.data = { ...state.data, ...data };
    },
    addWorkOrder(state, data) {
        state.workorders = [data.data , ...state.workorders];
    },
    applyCustomer(state, data){
        state.data.lead = data;
    },
    removeCustomer(state){
        state.data.lead = null;
    },
    applyStatus(state, data){
        state.data.status = data;
    },
    applyFaultItem(state, data){
        state.data.item_or_service = data;
    },
    removeFaultItem(state){
        state.data.item_or_service = null;
    },
    setScheduledWorkorders(state,data){
        state.scheduled_workorders = data.data;
    },
    saveScheduleWorkorder: (state, discount) => {
        state.againAPiCall = state.againAPiCall + 1
    },
    updateTimers(state, data) {
        const index = state.data.work_order_timers.findIndex(item => item.id === data.data.id);
        if (index !== -1) {
            state.data.work_order_timers.splice(index, 1, data.data);
        } else {
            state.data.work_order_timers.unshift(data.data);
        }
    },
    updateTimerStatusAndTimer(state, data) {
        store.state.workorder.data.timer_status = data.status;
        store.state.workorder.data.timer = data.timer;
    },
    timerStatesUpdate(state, data) {
        const parseTime = (timeString) => {
            const separatorNumbers = timeString.split(':') || [];
            return [
                parseInt(separatorNumbers[0], 10) || 0,
                parseInt(separatorNumbers[1], 10) || 0,
                parseInt(separatorNumbers[2], 10) || 0,
            ];
        };

        const updateTimerStates = (hours, minutes, seconds) => {
            minutes += Math.floor(seconds / 60);
            seconds = seconds % 60;
            hours += Math.floor(minutes / 60);
            minutes = minutes % 60;

            return { hours, minutes, seconds };
        };

        let newHours, newMinutes, newSec;

        if (data.prevData.id) {
            const [prevHours, prevMinutes, prevSeconds] = parseTime(data.prevData.hours_worked);
            const [newEditedHours, newEditedMinutes, newEditedSeconds] = parseTime(data.newData.hours_worked);
            newHours = ((state.timerStates.hours - prevHours) + newEditedHours);
            newMinutes = ((state.timerStates.minutes - prevMinutes) + newEditedMinutes);
            newSec = ((state.timerStates.sec - prevSeconds) + newEditedSeconds);
        } else {
            const [prevHours, prevMinutes, prevSeconds] = parseTime(data.newData.hours_worked);
            newHours = prevHours + state.timerStates.hours;
            newMinutes = prevMinutes + state.timerStates.minutes;
            newSec = prevSeconds + state.timerStates.sec;
        }

        const { hours, minutes, seconds } = updateTimerStates(newHours, newMinutes, newSec);
        const newTime = `${hours}:${minutes}:${seconds}`;
        state.data = {
            ...state.data,
            timer: newTime,
            timer_status: state.timerStates.status,
        };

        state.timerStates.hours = hours;
        state.timerStates.minutes = minutes;
        state.timerStates.sec = seconds;
        state.timerStates.elapsedTime = (hours * 3600) + (minutes * 60) + seconds;
        state.timerStates.startTime = Date.now() - (((hours * 3600) + (minutes * 60) + seconds) * 1000);

    },

    getWorkorder(state, payload){
        state.data.id = payload.id
        state.data.uid = payload.uid
        state.data.type = payload.type
        state.data.status = payload.status
        state.data.barcode_number = payload.barcode_number
        state.data.order_type = payload.order_type
        state.data.lead = payload.lead
        state.data.item_or_service = payload.item_or_service
        state.data.employee = payload.employee
        state.data.due_date = payload.due_date
        state.data.priority = payload.priority
        state.data.duration = payload.duration ? payload.duration : {hours: '' , minutes: ''}
        state.data.location = payload.location
        state.data.order_type_id = payload.order_type_id
        state.data.note = payload.note
        state.data.evaluation_note = payload.evaluation_note
        state.data.created_at = payload.created_at
        state.data.prevNote = payload.note
        state.data.checklist = payload.checklist
        state.data.dynamic_attributes = payload.dynamic_attributes ?? {order_details: {}, customer: {}, assets : {}, assets_other_information: []}
        state.data.quote = payload.quote
        state.data.delivery = payload.delivery ?? state.data.delivery
        state.data.payments = payload.payments
        state.data.invoices = payload.invoices
        state.data.estimates = payload.estimates
        state.data.notes = payload.notes
        state.data.timer= payload.timer
        state.data.timer_status = payload.timer_status
        state.data.leave_time = payload.leave_time
        state.data.tasks = payload.tasks
        state.data.balances = payload.balances
        state.data.work_order_timers = payload.work_order_timers
        state.data.schedule_date = payload.schedule_date
    },
    getWorkorders(state, payload){
        state.workorders = payload.data;
        state.links = payload?.meta?.links ?? {};
        state.meta = payload?.meta ?? {};
        state.stats = payload?.stats ?? [];
        state.preferences = payload?.preferences ?? {};
    },
    saveWorkorder(state, payload){
        state.workorders = [...state.workorders, payload.data];
    },
    updateTask(state, { index }) {
        if (index >= 0 && index < state.data.tasks.length) {
            state.data.tasks[index].checked = !state.data.tasks[index].checked ;
        }
    },
    resetWorkorder(state){
        const data =  {
            id: null,
            uid: null,
            status : null,
            customer : null,
            item_or_service: null,
            dynamic_attributes: {order_details: {}, customer: {}, assets : {}, assets_other_information: []} ,
            order_type: 'Carry-In / Walk-In',
            employee: null,
            due_date: null,
            duration: {hours: '' , minutes: ''},
            location: null,
            note: '',
            evaluation_note: '',
            priority: 'Normal',
            timer: '00:00:00',
            leave_time:null,
            timer_status:'idle',
            checklist: null,
            tasks: [],
            quote: {
                id:null,
                items : [],
                subtotal : 0.00,
                total : 0.00,
                tax : 0.00,
                discount : 0.00,
                profit : 0.00,
            },
            delivery: {
                id: null,
                type: 'none',
                courier_type: null,
                is_same_as_secondary_address: true,
                secondary_address: null,
                delivery_type:'express',
            },
            work_order_timers: [],
            payments: [],
            invoices: [],
            estimates: [],
            notes: [],
            timeline: [],
        }
        state.data = data;
    },
    addSaleItem: (state, data) => {
        data.map(inventory => {
            let newItem = getInventory(inventory);
             let existingItem;


            if(inventory.is_child){
             state.data.quote.items.find(item => item.id === inventory.parent_id)?.children.push({...newItem, exchange: inventory.exchange, tax_class : newItem?.inventory?.tax_class});
             existingItem = newItem
            }
            else{
                    if (newItem?.inventory?.inventory_type === 'matrix') {
                        existingItem = state.data.quote.items.filter((i) => i?.category !== 'miscellaneous').find(item => item.name === newItem.name && item.inventory_item?.id === newItem.inventory_item?.id && (inventory.exchange ? item.exchange === inventory.exchange : true));
                    } else {
                        existingItem = state.data.quote.items.filter((i) => i?.category !== 'miscellaneous').find(item => item.name === newItem.name && (inventory.exchange ? item.exchange === inventory.exchange : true));
                    }

                    if (existingItem) {
                        existingItem.quantity =  parseInt(existingItem.quantity) + parseInt(newItem.quantity);
                    } else {
                        state.data.quote.items.push({...newItem, exchange: inventory.exchange, tax_class : newItem?.inventory?.tax_class});
                        existingItem = newItem;
                    }
            }
           delete existingItem.deleted
           delete existingItem.delete_attributes
            if((existingItem.category === 'product' || existingItem.category === 'inventory') && state.data.type === 'Workorder'){
                checkBranchQuantity(existingItem)
            }
            applyDiscountAndTax(existingItem)

        });
    },
    updateSaleItem(state, payload) {
        if (payload.parent_id) {
            // Find parent item
            const parentIdx = state.data.quote.items.findIndex(i => i.id === payload.parent_id);
            if (parentIdx === -1) return;
            const parentItem = state.data.quote.items[parentIdx];
            // Find child item
            const childIdx = parentItem.children.findIndex(child => child.id === payload.id);
            if (childIdx === -1) return;
            const childItem = Object.assign(parentItem.children[childIdx], payload);

            if (
                (childItem.category === 'product' || childItem.category === 'inventory') &&
                state.data.type === 'Workorder'
            ) {
                checkBranchQuantity(childItem);
            }
            applyDiscountAndTax(childItem);
        } else {
            const idx = state.data.quote.items.findIndex(i => i.id === payload.id);
            if (idx === -1) return;

            const item = Object.assign(state.data.quote.items[idx], payload);

            if (
                (item.category === 'product' || item.category === 'inventory') &&
                state.data.type === 'Workorder'
            ) {
                checkBranchQuantity(item);
            }
            applyDiscountAndTax(item);
        }
    },
    removeSaleItem: (state, data) => {

        // data: { index: id, data: { id: item.id, parent_id: item.parent_id } }
        if (data.data?.parent_id) {
            // Remove child from parent's children array
            const parentIdx = state.data.quote.items.findIndex(item => item.id === data.data.parent_id);
            if (parentIdx !== -1) {
                const parentItem = state.data.quote.items[parentIdx];
                const childIdx = parentItem.children.findIndex(child => child.id === data.data.id);
                if (childIdx !== -1) {
                    parentItem.children.splice(childIdx, 1);
                }
            }
        } else {
            // Remove main item from quote.items
            const itemIdx = state.data.quote.items.findIndex(item => item.id === data.data.id);
            if (itemIdx !== -1) {
                state.data.quote.items.splice(itemIdx, 1);
            }
        }
    },
    updateSaleSummary: (state) => {
        const saleItems = state.data.quote.items;
        let subtotal = 0.00;
        let totalDiscount = 0.00;
        let totalTax = 0.00;

        function accumulate(item) {
            if (!item.deleted) {
                subtotal += item.subtotal;
                totalDiscount += item.discount_data.discount_amount;
                totalTax += item.tax_data?.tax_amount ?? 0.0;
                if (Array.isArray(item.children) && item.children.length > 0) {
                    item.children.forEach(child => accumulate(child));
                }
            }
        }

        saleItems.forEach(item => accumulate(item));

        let total = subtotal;

        if(store.state.app.business_setting?.tax_in_price === 'exclusive'){
            total += totalTax;
        }

        const paid = state.data.payments.reduce((acc, curr) => {
            return acc + (Number(curr.payment_amount) || 0)
        }, 0)

        state.data.quote.subtotal = parseFloat(subtotal).toFixed(2);
        state.data.quote.discount = parseFloat(totalDiscount).toFixed(2);
        state.data.quote.tax = parseFloat(totalTax).toFixed(2);
        if(state.TYPE === 'refund'){
            state.data.quote.total = parseFloat(total).toFixed(2);
        }else{
            state.data.quote.total = parseFloat(total).toFixed(2)
        }
        state.data.quote.total_amount = parseFloat(total).toFixed(2);
    },

    setActivity: (state, data) => {
        state.data.timeline.push(data);
        if(data.type === 'comment' && data?.metadata?.label  !== 'Comment'){
            state.data.notes.push({...data, type: data.metadata?.label});
        }

    },
    updateWorkorders(state, payload) {
        const idx = state.workorders.findIndex(w => w.id === payload.id)
        if (idx !== -1) {
            state.workorders.splice(idx, 1, {
                ...state.workorders[idx],
                ...payload,
            })
        }
    },
    setEstimatedProfit: (state, value) => {
        state.data.quote.profit = value;
    },
    updateChecklist: (state, data) => {
        state.data.checklist.groups.map( group => {
            return replaceValueInChecklistItem(group.groups, data)
        })
    },
    updateOrderTypes: (state, data) => {
        state.order_types = state.order_types.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveOrderType: (state, type) => {
        state.order_types = [type.data, ...state.order_types];
    },
    setOrderTypes: (state, data)=> {
       state.order_types = data.data
    },
    deleteOrderType: (state, id) => {
        state.order_types = state.order_types.filter(item => item.id !== id)
    },
    deleteWorkOrder: (state, id) => {
        state.workorders = state.workorders.filter(item => item.id !== id)
    }
};


function replaceValueInChecklistItem(groups, data){
    return groups.filter(item => {
        if (item.is_type_of === "group") {
            item.items = replaceValueInChecklistItem(item.items, data);
            return true;
        }
        if (item.is_type_of === "item") {
            if (item.id === data.data.id) {

                if (data.key === 'remove'){
                    return false;
                }
                item[data.key] = data.value;
                if (!data.value) {
                    item.users = [];
                    return true;
                }

                const userExists = item.users.find(user => user.id === data.user.id);
                if (!userExists) {
                    item.users.push(data.user);
                }
            }
        }
        return true;
    });
}
const current_branch = computed( () => store.state.app.current_branch)

function getInventory(inventory){
    let inventory_item = inventory.category === 'miscellaneous' ? null : inventory.inventory_item[0];
    let branch_inventory = inventory.category === 'miscellaneous' ? null : inventory_item.branch_inventory;
    let pricing_group_id = inventory.category === 'miscellaneous' ? null : inventory.pricing_group_id ? inventory.pricing_group_id :  branch_inventory?.pricing_groups?.find((i)=> i.default)?.pricing_group_id;
    let item = {
        'id' : getNextId(state.data.quote.items),
        'name' : inventory.name,
        'category' : inventory.category === 'miscellaneous' ? 'miscellaneous' :  inventory.type,
        'type': inventory.type,
        'quantity' : inventory.quantity ??  1,
        'unchanged_quantity' : 0,
        'needed_quantity' : inventory.category === 'miscellaneous' ? 0 : branch_inventory.in_stock_quantity  > 0 || inventory.type === 'service' ? 0 : 1,
        'reserved_quantity' :  inventory.category === 'miscellaneous' ? 0 : branch_inventory.in_stock_quantity  <= 0 || inventory.type === 'service' ? 0 : 1,
        'pricing_group_id' : pricing_group_id,
        'condition' : inventory?.condition ?? null,
        'add_to_inventory' : inventory.category === 'miscellaneous' ? inventory.add_to_inventory : false,
        'cost_as_adjustment' : inventory.category === 'miscellaneous' ? inventory.cost_as_adjustment : false,
        'cost':  inventory.category === 'miscellaneous' ? inventory?.cost : inventory_item?.cost,
        'is_warranty_enabled': inventory.is_warranty_enabled,
        'warranty_expiry' : null,
        'warranty': inventory.warranty,
        'price' : inventory.category === 'miscellaneous' ? inventory.price : parseFloat(branch_inventory?.pricing_groups?.find((i)=> i.pricing_group_id === pricing_group_id)?.price || 0),
        discount_data: {
            'discounted_price' : 0.0,
            'discount_amount' : 0.0,
            'discount' : inventory.discount,
        },
        tax_data: {
            'taxable' : inventory.taxable,
            'taxes' : [],
            'tax_amount' : 0.0
        },
        'subtotal' : parseFloat(branch_inventory?.pricing_groups?.find((i)=> i.default)?.price || 0),
        'paid' : false,
        'note' : '',
        'refurbish': inventory.refurbish || null,
        'special_order' : false,
        'serialized' : inventory.serialized,
        'serial_numbers' : [],
        'inventory' : inventory,
        'inventory_item' : inventory_item,
        'branch_inventory' : branch_inventory,
        'children' : [],
        'parent_id' : inventory.parent_id || null,
    }
    delete item.delete_attributes
    delete item.deleted
    applyDiscountAndTax(item)
    return item;
}
const getNextId = (items) => {
  let maxId = 0;

  const walk = (arr) => {
    arr.forEach(item => {
      if (item.id > maxId) maxId = item.id;
      if (item.children && item.children.length > 0) {
        walk(item.children);
      }
    });
  };

  walk(items);

  return maxId + 1;
};

function getWarrantyExpiry(inventory){
    if(inventory?.warranty_expiry){
        return inventory?.warranty_expiry
    }
    if (!inventory.is_warranty_enabled || !inventory.warranty) {
        return null;
    }
    const { type, value } = inventory.warranty;
    const startDate = new Date(); // today
    let expiryDate = new Date(startDate);
    switch (type.toLowerCase()) {
        case 'years':
            expiryDate.setFullYear(expiryDate.getFullYear() + value);
            break;
        case 'months':
            expiryDate.setMonth(expiryDate.getMonth() + value);
            break;
        case 'days':
            expiryDate.setDate(expiryDate.getDate() + value);
            break;
        default:
            return null;
    }
    return expiryDate.toISOString().split('T')[0];
}
function checkBranchQuantity(item) {
    let branch_inventory = item.branch_inventory;
    let in_stock_quantity = branch_inventory.in_stock_quantity;

    //This should only work when quote item stored in database item.id exit if even item does not saved in database we attached id
    // because if we don't attach then in case of more then 1 serial item serial number behavior become inconsistent
    if(item.id && typeof item.id === 'string' && branch_inventory.in_stock_quantity >= 0){
        in_stock_quantity = parseInt(branch_inventory.in_stock_quantity) + parseInt(item.reserved_quantity)
    }

    // Case 1: If there is no stock and no quantities are needed
    if (in_stock_quantity <= 0) {
        if(item.needed_quantity === 0 && item.reserved_quantity === 0){
            item.needed_quantity = 0;
        }else{
            item.needed_quantity = (item.quantity - item.reserved_quantity)
        }
    }
    // Case 2: If requested quantity exceeds available stock
    else if ( in_stock_quantity > 0 && item.quantity > in_stock_quantity) {
        item.needed_quantity = item.quantity - in_stock_quantity;
    }
    // Case 3: If requested quantity can be fulfilled entirely from stock
    else {
        item.needed_quantity = 0;
        // item.reserved_quantity = item.quantity;
    }

    // branch_inventory.in_stock_quantity = in_stock_quantity - item.reserved_quantity;
    // item.branch_inventory = branch_inventory;
    // console.log(item.branch_inventory);

// console.log(`After => In Stock Qty: ${branch_inventory.in_stock_quantity}`,
//     ` | with Reserved In Stock: ${in_stock_quantity}`,
//     ` | Qty : ${item.quantity}`,
//     ` | Reserved Qty : ${ item.reserved_quantity}`,
//     ` | Needed Qty : ${item.needed_quantity}`);
}

function applyDiscountAndTax(item){
    if(item.discount_data.discount){
        let discount = item.discount_data.discount;
        let discount_amount = 0.0;
        if(discount.type === '$'){
            item.subtotal = item.subtotal - discount.amount;
        }
        if(discount.type === '%'){
            discount_amount = (discount.amount/100) * item.price;
            item.subtotal = (item.price - discount_amount) * item.quantity;
        }
        item.discount_data.discount_amount = discount_amount * Math.abs(item.quantity);
    }else{
        item.subtotal = item.quantity * item.price;
        item.discount_data.discount_amount = 0.0;
        item.discount_data.discount = null;
    }


    const taxes = computed( () => store.state.tax.data);
    let inventory = item.inventory
    if(!taxes.value || taxes.value.length === 0){
        watch(taxes, (newValue) => {
            if (newValue && newValue.length > 0) {
                calculateTaxForItem(item, inventory, newValue);
                store.commit('workorder/updateSaleSummary')
            }
        });
        return;
    }else{
        calculateTaxForItem(item, inventory, taxes.value);
    }


}
function calculateTaxForItem(item, inventory, taxes){
    if(inventory && inventory.taxable && item.tax_data?.taxable){
        applyTax(item, inventory, taxes);
    }else if(!item.tax_data?.taxable){
       item.tax_data =  {
            'taxable' : false,
            'taxes' : '',
            'tax_amount' : 0.0
        };
    }else
    {
       applyTax(item, inventory, taxes);
    }
}

function applyTax(item, inventory, taxes){
        let tax_class = item.tax_class !== undefined ? item.tax_class : (inventory?.tax_class ?? null);

        const isTaxActive =  tax_class ? taxes.find(tax =>tax.tax_class.some(tClass => tClass.id === tax_class.id)).active : taxes[0].active;

        if(isTaxActive){
            let tax_amount = 0.0;
            let applied_taxes = [];
            if(tax_class !== null){
                tax_amount += (tax_class.rate/100) * item.subtotal
                applied_taxes.push(`${tax_class.name} @ ${tax_class.rate} - ${parseFloat(tax_amount).toFixed(2)}`)
            }else{
                taxes.forEach(tax => {
                    tax_amount +=  tax_amount + ((tax.amount/100) * item.subtotal)
                    let amount = tax.type === '$' ?  tax.type + tax.amount : tax.amount + tax.type
                    applied_taxes.push(`${tax.name} @ ${amount} -  $${parseFloat(tax_amount).toFixed(2)}`)
                });
            }
            let tax_data
            tax_data =  {
                'taxable' : true,
                'taxes' : applied_taxes,
                'tax_amount' : tax_amount
            };
            item.tax_data = tax_data;
        }
}
const actions = {
    applyCustomer({commit}, data){
        commit('applyCustomer', data);
    },
    removeCustomer({commit}){
        commit('removeCustomer');
    },
    updateTimerStatusAndTimer({commit}, data){
        commit('updateTimerStatusAndTimer', data);
    },
    applyFaultItem({commit}, data){
        commit('applyFaultItem', data);
    },
    applyStatus({commit}, data){
        commit('applyStatus', data);
    },

    removeFaultItem({commit}, data){
        commit('removeFaultItem', data);
    },
    updateTask({ commit }, { index }) {
        commit('updateTask', { index });
    },
    // updateWorkOrderFromWebSocket({ commit }, updatedWorkorder) {
    //     commit('updateTimers', updatedWorkorder);
    // },
    againGetScheduleWorkorder({ commit }) {
        commit('saveScheduleWorkorder');
    },
    updateWarrantyExpiryBeforeCreation({ commit, state }) {
        function processItem(item) {
        item.warranty_expiry = item.category?.toLowerCase() === 'miscellaneous' ? null : getWarrantyExpiry(item);
        if (item.children && Array.isArray(item.children)) {
            item.children.forEach(child => processItem(child));
        }
    }
    state.data.quote.items.forEach(item => processItem(item));
    },
    getWorkOrders({commit, dispatch}, {url = null} = {}){

        url = url || '/workorders'
        return axiosClient.get(url)
            .then( res => {
                commit('getWorkorders', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getOrderTypes({commit, dispatch}, {url = null} = {}){
        url = url || '/order-types'
        return axiosClient.get(url)
            .then( res => {
                commit('setOrderTypes', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getScheduledWorkOrders({commit, dispatch}, {url = null} = {}){
        url = url || '/workorder-schedule'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setScheduledWorkorders', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    deleteWorkOrder({commit, dispatch}, data){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete('/workorders/'+data.id+`?status_id=${data?.status?.id}`)
            .then( res => {
                commit('deleteWorkOrder', data.id);
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateWorkOrderStatus({commit, dispatch}, {url = null, data = null} = {}){
        url = url || '/workorder-schedule'
        // commit('app/SetIsLoading', true, { root: true })
        return axiosClient.put(url, data)
            .then( res => {
                commit('setScheduledWorkorders', res.data)
                // commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                // commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createWorkorder({commit}){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/workorders', {...state.data, schedule_date: state.data.schedule_date})
            .then( res => {
                commit('resetWorkorder')
                commit('getWorkorder', res.data.data)
                // commit('saveWorkorder', res)
                commit('updateWorkorders', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateTimer({commit} , data){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/timer/workorders/'+data.id, data)
            .then( res => {
                commit('updateTimers', res.data)
                // commit('resetWorkorder')
                // commit('getWorkorder', res.data.data)
                // commit('saveWorkorder', res)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },

    getWorkOrder({commit, dispatch}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/workorders/'+id)
            .then( res => {
                commit('getWorkorder', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                dispatch('notification/showErrorNotification', { message: 'Error Processing Work Order' }, { root: true });
                commit('app/SetIsLoading', false, { root: true })
            });
    },
    resetWorkOrder({commit}){
        commit('resetWorkorder')
    },
    setEstimatedProfit({commit}, value){
        commit('setEstimatedProfit', value)
    },
    selectItem({commit}, inventory){
        commit('addSaleItem', inventory)
        commit('updateSaleSummary');
    },
    updateItem({commit}, data){
        commit('updateSaleItem', data)
        commit('updateSaleSummary');
    },
    removeItem({commit}, data){
        commit('removeSaleItem', data)
        commit('updateSaleSummary');
    },
    updateSaleSummary({commit}, data){
        commit('updateSaleSummary');
    },
    updateDataAfterPayment({commit}, data){
        commit('getWorkorder',data)
    },
    processPayment({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/payment', data)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateWorkOrderTimers({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        if(data.id){
            return axiosClient.put('/workorder-timers/'+data.id, data)
                .then( res => {
                    commit('updateTimers', res.data)
                    commit('timerStatesUpdate', {newData:res.data.data, prevData: data})
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            return axiosClient.post('/workorder-timers', data)
                .then( res => {
                    commit('updateTimers', res.data)
                    commit('timerStatesUpdate',{newData : res.data.data, prevData : data})
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
    },
    createOrUpdate({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        if(data.id){
            return axiosClient.put('/workorders/'+data.id, data)
                .then( res => {
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            return axiosClient.post('/workorders', data)
                .then( res => {
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
    },
    updateWorkOrderTypes({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        if(data.id){
            return axiosClient.put('/order-types/'+data.id, data)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateOrderTypes', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            return axiosClient.post('/order-types', data)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('saveOrderType', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
    },
     updateWorkOrder({commit, dispatch}, data) {
        if(data.id){
            return axiosClient.patch('/workorders/'+data.id, data)
                .then( res => {
                    return res;
                }).catch( error => {
                    throw error;
                });
        }else{
            throw new Error("Work Order ID is required for update.");
        }
    },
    createWorkorder({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/workorders', data)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
    },
    deleteWorkOrderTypes({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/order-types/${id}`)
            .then( res => {
                commit('deleteOrderType', id)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    setActivity({commit}, data) {
        commit('setActivity', data);
    },
    updateChecklist({commit}, data){
        commit('updateChecklist', data);
    },


};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
