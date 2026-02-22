import axiosClient from "../../axios.js";
import store from "../index.js";
import {computed, watch} from "vue";

const state = {
    loading: false,
    data: {
        id:null,
        fault_item_id: null,
        items : [],
        subtotal : 0.00,
        total : 0.00,
        tax : 0.00,
        discount : 0.00,
        profit : 0.00,
    },
    payments: [],
};

const mutations = {
    setQuote: (state, data) => {
        state.data = data.data;
    }
};

const actions = {
    getQuote({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.get(`/quotes/${payload.id}`)
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    storeItem({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.post('/quote-items', payload)
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    storeChildItem({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.post('/sub-items', payload)
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    storeMiscellaneousItem({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.post('/miscellaneous-items', payload)
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    updateItem({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.put(`/quote-items/${payload.id}`, payload)
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    deleteItem({commit}, payload){
        commit('app/showToastNotification', true, { root: true })
        return  axiosClient.delete(`/quote-items/${payload.id}`, {data: payload, })
            .then( res => {
                commit('setQuote', res.data);
                commit('app/showToastNotification', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/showToastNotification', false, { root: true })
                throw error;
            });
    },
    clearQuoteData({commit}){
        let data = {
            id:null,
            fault_item_id: null,
            items : [],
            subtotal : 0.00,
            total : 0.00,
            tax : 0.00,
            discount : 0.00,
            profit : 0.00,
        }
        commit('setQuote', {data: data});
    }
};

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
function getInventory(inventory){
    let inventory_item = inventory.category === 'miscellaneous' ? null : inventory.inventory_item[0];
    let branch_inventory = inventory.category === 'miscellaneous' ? null : inventory_item.branch_inventory;
    console.log(branch_inventory)
    let pricing_group_id = branch_inventory?.pricing_groups?.find((i)=> i.default)?.pricing_group_id;
    console.log(pricing_group_id)
    let item = {
        'id' : getNextId(state.data.items),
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
        'fault_item_id': inventory?.fault_item_id,
    }
    delete item.delete_attributes
    delete item.deleted
    applyDiscountAndTax(item)
    return item;
}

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

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
