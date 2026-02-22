import axiosClient from "../../axios.js";
import store from "../index.js";
import {computed, watch} from "vue";
const state = {
    loading: false,
    showPaymentModal: false,
    showAfterPaymentModal: false,
    TYPE: 'purchase',
    data : {
        lead : null,
        quote: {
            items : [],
            subtotal : 0.00,
            total : 0.00,
            total_amount : 0.00,
            tax : 0.00,
            discount : 0.00,
            profit: 0.00,
        },
        payments: [],
        status: null
    },
    sales: [],
    meta: {},
    preferences: {},
    inventories: [],
    inventoryMeta: {}
};

const mutations = {
    applyCustomerInSale(state, data){
        state.data.lead = data;
    },
    setSales(state, data){
        state.sales = data.data;
        state.meta = data.meta;
        state.preferences =  data.preferences
    },
    removeCustomerInSale(state){
        state.data.lead = null  ;
    },
    setEstimatedProfit: (state, value) => {
        state.data.quote.profit = value;
    },
    updateSale: (state, data) => {
      state.data = state.data.map((sale) => {
          if (data.id === sale.id) {
              return { ...sale, ...data };
          }
          return sale;
      });
    },
     addSaleItem: (state, data) => {
        data.map(inventory => {
            let newItem = getInventory(inventory);
             let existingItem;
             
             
            if(inventory.is_child){
             state.data.quote.items.find(item => item.id === inventory.parent_id).children.push({...newItem, exchange: inventory.exchange, tax_class : newItem?.inventory?.tax_class});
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
                totalDiscount += item.discount_data?.discount_amount ?? 0.0;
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
            state.data.quote.total = parseFloat(total).toFixed(2) - parseFloat(paid).toFixed(2);
        }
        state.data.quote.total_amount = parseFloat(total).toFixed(2);
    },


    processPayment: (state, data) => {
        state.showPaymentModal = false
        state.showAfterPaymentModal = true
    },
    setData: (state, data) => {
        state.data = data
    },
    setSale: (state, data) => {
        state.data = data;
        // sale.data.lead = data.customer;
    },
    setInventories: (state, data ) =>{
        state.inventories = data.data;
        state.inventoryMeta = data.meta;
    },
    appendInventories: (state, data) => {
        state.inventories.push(...data.data);
        state.inventoryMeta = data.meta;
    }
};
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
            'discount_id': inventory.discount?.id ?? null,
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
function checkBranchQuantity(item){

    let branch_inventory = item.branch_inventory;
    let in_stock_quantity = branch_inventory.in_stock_quantity;
  // console.log(`Before => In Stock Qty: ${branch_inventory.in_stock_quantity}`,
  //   ` | with Reserved In Stock: ${in_stock_quantity}`,
  //   ` | Qty : ${item.quantity}`,
  //   ` | Reserved Qty : ${item.reserved_quantity}`,
  //   ` | Needed Qty : ${item.needed_quantity}`);


    //This should only work when quote item stored in database item.id exit if even item does not saved in database we attached id
    // because if we don't attach then in case of more then 1 serial item serial number behavior become inconsistent
    if(item.id && typeof item.id === 'string' && branch_inventory.in_stock_quantity >= 0){
        in_stock_quantity = parseInt(branch_inventory.in_stock_quantity) + parseInt(item.reserved_quantity)
    }

    if (in_stock_quantity <= 0) {
        if(item.needed_quantity === 0 && item.reserved_quantity === 0){
            item.needed_quantity = 0;
        }else{
            item.needed_quantity = (item.quantity - item.reserved_quantity)
        }
    }
    else if ( in_stock_quantity > 0 && item.quantity > in_stock_quantity) {
        item.needed_quantity = item.quantity - in_stock_quantity;
    }
    else {
        item.needed_quantity = 0;
        // item.reserved_quantity = item.quantity;
    }
}

function applyDiscountAndTax(item){ 
    if(!item.discount_data){
        item.discount_data = {
            'discounted_price' : 0.0,
            'discount_amount' : 0.0,
            'discount' : null,
            'discount_id': null,
        };
    }
    if(item.discount_data.discount_id){
     item.discount_data.discount = store.state.discount.data.find(discount => discount.id === item.discount_data.discount_id);
    }
    const discount = item.discount_data.discount;
    const baseSubtotal = item.quantity * item.price;
    let discount_amount = 0.0;

    if(discount && typeof discount === 'object'){
        const discountType = discount.type;
        const discountValue = Number(discount.amount) || 0;

        if(discountType === '$'){
            discount_amount = discountValue;
            item.subtotal = baseSubtotal - discount_amount;
        }else if(discountType === '%'){
            discount_amount = (discountValue / 100) * item.price;
            item.subtotal = (item.price - discount_amount) * item.quantity;
        }else{
            item.subtotal = baseSubtotal;
        }

        item.discount_data.discount_amount = discount_amount * Math.abs(item.quantity);
    }else{
        item.subtotal = baseSubtotal;
        item.discount_data.discount_amount = 0.0;
        item.discount_data.discount = null;
    }


    const inventory = item.inventory;
    const taxes = Array.isArray(store.state.tax.data) ? store.state.tax.data : [];

    if(!taxes.length){
        const stop = watch(
            () => store.state.tax.data,
            (newValue) => {
                if(Array.isArray(newValue) && newValue.length){
                    calculateTaxForItem(item, inventory, newValue);
                    store.commit('sale/updateSaleSummary');
                    stop();
                }
            },
            { immediate: false }
        );

        item.tax_data = {
            'taxable': item.tax_data?.taxable ?? false,
            'taxes': item.tax_data?.taxes && Array.isArray(item.tax_data.taxes) ? item.tax_data.taxes : [],
            'tax_amount': item.tax_data?.tax_amount ?? 0.0
        };
        return;
    }

    calculateTaxForItem(item, inventory, taxes);
}

function calculateTaxForItem(item, inventory, taxes){
    const taxableFromItem = item.tax_data?.taxable ?? null;
    const taxable = taxableFromItem !== null ? taxableFromItem : !!inventory?.taxable;

    if(!taxable){
        item.tax_data = {
            'taxable': false,
            'taxes': [],
            'tax_amount': 0.0
        };
        return;
    }

    applyTax(item, inventory, taxes);
}

function applyTax(item, inventory, taxes){
    const rawBase = item.subtotal ?? (item.price * item.quantity);
    let baseAmount = Number.parseFloat(rawBase);
    if(Number.isNaN(baseAmount)){
        baseAmount = 0;
    }
    baseAmount = Number(baseAmount.toFixed(2));
    const appliedTaxes = resolveTaxesForItem(item, inventory, taxes, baseAmount);
    const totalTaxAmount = appliedTaxes.reduce((sum, taxEntry) => sum + taxEntry.amount, 0);
    const wasTaxable = item.tax_data?.taxable ?? true;
    const hasAppliedTaxes = appliedTaxes.length > 0;

    item.tax_data = {
        'taxable': wasTaxable && hasAppliedTaxes,
        'taxes': appliedTaxes,
        'tax_amount': Number(totalTaxAmount.toFixed(2))
    };
}

function resolveTaxesForItem(item, inventory, taxes, baseAmount){
    const selectedTaxes = getSelectedTaxes(item, inventory, taxes);

    return selectedTaxes.map((selection) => {
        if(selection.tax_class_id){
            const { tax, taxClass } = findTaxClassById(taxes, selection.tax_class_id);
            if(!taxClass) {
                return null;
            }
            const amount = Number(((Number(taxClass.rate ?? 0) / 100) * baseAmount).toFixed(2));
            return {
                tax_id: null,
                tax_class_id: taxClass.id,
                name: `${taxClass.name} @ ${Number(taxClass.rate ?? 0)}% - $${amount.toFixed(2)}`,
                rate: Number(taxClass.rate ?? 0),
                amount
            };
        }

        if(selection.tax_id){
            const tax = taxes.find(t => t.id === selection.tax_id) || null;
            if(!tax){
                return null;
            }
            const computed = computeFlatOrPercentTax(tax, baseAmount);
            return {
                tax_id: tax.id,
                tax_class_id: null,
                name: `${tax.name} @ ${computed.labelRate} - $${computed.amount.toFixed(2)}`,
                rate: computed.rateValue,
                amount: Number(computed.amount.toFixed(2))
            };
        }

        return null;
    }).filter(Boolean);
}

function getSelectedTaxes(item, inventory, taxes){
    const existingTaxes = Array.isArray(item.tax_data?.taxes) ? item.tax_data.taxes.filter(t => t && typeof t === 'object' && (t.tax_id || t.tax_class_id)) : [];

    if(existingTaxes.length){
        return existingTaxes.map(tax => ({
            tax_id: tax.tax_id ?? null,
            tax_class_id: tax.tax_class_id ?? null
        }));
    }

    if(item.tax_class?.id){
        return [{
            tax_id: null,
            tax_class_id: item.tax_class.id
        }];
    }

    if(inventory?.tax_class?.id){
        return [{
            tax_id: null,
            tax_class_id: inventory.tax_class.id
        }];
    }

    const defaultTax = taxes.find(tax => tax.active);
    if(defaultTax){
        return [{
            tax_id: defaultTax.id,
            tax_class_id: null
        }];
    }

    return [];
}

function findTaxClassById(taxes, taxClassId){
    for(const tax of taxes){
        if(Array.isArray(tax.tax_class)){
            const matchedClass = tax.tax_class.find(cls => cls.id === taxClassId);
            if(matchedClass){
                return { tax, taxClass: matchedClass };
            }
        }
    }
    return { tax: null, taxClass: null };
}

function computeFlatOrPercentTax(tax, baseAmount){
    const rateValue = Number(tax.amount ?? 0);
    if((tax.type ?? '').trim() === '$'){
        const amount = Number(rateValue.toFixed(2));
        return {
            amount,
            rateValue: rateValue,
            labelRate: `$${rateValue}`
        };
    }

    const amount = Number(((rateValue / 100) * baseAmount).toFixed(2));
    return {
        amount,
        rateValue,
        labelRate: `${rateValue}%`
    };
}
const actions = {
    applyCustomerInSale({commit}, data){
        commit('applyCustomerInSale', data);
    },
    removeCustomerInSale({commit}){
        commit('removeCustomerInSale');
    },
    selectItem({commit}, inventory){
        commit('addSaleItem', inventory)
        commit('updateSaleSummary');
    },
    updateItem({commit}, data){
        commit('updateSaleItem', data)
        commit('updateSaleSummary');
    },
    updateParentItem({commit}, data){
        data.forEach(item => {
            commit('updateSaleItem', item)
        })
        commit('updateSaleSummary');
    },
    removeItem({commit}, data){
        commit('removeSaleItem', data)
        commit('updateSaleSummary');
    },
    updatePricingGroup({commit}, data){
        commit('updateSaleSummary');
    },
    setEstimatedProfit({commit}, value){
        commit('setEstimatedProfit', value)
    },
    updateDataAfterPayment({commit}, data){
        commit('setData', data)
    },
    processPayment({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/sale', data)
            .then( res => {
                // commit('processPayment', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateSale({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.put('/sale', data)
            .then( res => {
                commit('updateSale', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getSales({commit}, {url = null} = {}) {
        url = url || '/payment'
        return axiosClient.get(url)
            .then(res => {
                commit('setSales', res.data)
                return res;
            }).catch(error => {
                throw error;
            })
    },
    getSale({commit, dispatch}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/sale/'+id)
            .then( res => {
                commit('setSale', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                dispatch('notification/showErrorNotification', { message: 'Error Processing Work Order' }, { root: true });
                commit('app/SetIsLoading', false, { root: true })
            });
    },
    searchInventoryPage({commit}, {url = null} = {}){
        url = url || '/search/inventory'
        return axiosClient.post(url)
            .then( res => {
                commit('setInventories', res.data);
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getInventoryCategories({ commit, dispatch }, id) {
        return axiosClient.get( id? `/inventory-categories/${id}` : '/inventory-categories')
            .then(res => {
                if(id){
                    commit('setInventoriesByCategory', res.data.data);
                }else{
                    commit('setCategories', res.data.data);
                    commit('category/setCategories', res.data, { root: true })
                }

                return res;
            }) .catch(error => {
                dispatch('notification/showErrorNotification', { message: 'Error fetching inventory categories' }, { root: true });
                return error
            });
    },
    searchInventoryWithCursor({ commit }, {url = null} = {}){
        url = url || '/search/inventory'
        return axiosClient.post(url)
            .then( res => {
                commit('appendInventories', res.data);
                return res;
            }).catch( error => {
                throw error;
            });
    },
};

const getters = {
    calculateTax: (state) => (inventory) => {
        const taxes = store.state.tax.data;
        let tax_class = inventory.tax_class;
        let tax = tax_class.tax;
        let tax_amount = 0.0;
        if(tax_class){

        }else{
            taxes.forEach(tax => {
                tax_amount += (tax.amount/100) * inventory.discounted_price
            });
        }
        return {
            'tax_amount' : tax_amount
        };
    }
}

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};

