import { set } from "lodash";
import axiosClient from "../../axios.js";
import store from "../index.js";
import {computed} from "vue";

import { nextTick } from 'vue';
const state = {
    loading: false,
    data: [], // This will store fault items
    registeriesByParentId: [],
    statusesForConfirmation: ['closed', 'cancelled', 'archived'],
    fault_item: {},
    timeline: []

};
function normalizeArrays(obj) {
  if (Array.isArray(obj)) {
    return obj.map(normalizeArrays)
  }
  if (obj && typeof obj === 'object') {
    const keys = Object.keys(obj)
    const isArrayLike = keys.length > 0 && keys.every(k => !isNaN(k))
    if (isArrayLike) {
      return keys.map(k => normalizeArrays(obj[k]))
    }
    return Object.fromEntries(
      Object.entries(obj).map(([k, v]) => [k, normalizeArrays(v)])
    )
  }
  return obj
}

const mutations = {
    setFaultItems: (state, data) => {
        state.data = data.data;
    },
    setRegistryByParentId: (state, data) => {
        state.registeriesByParentId = data.data;
    },
    setFaultItem: (state, data) => {
        state.fault_item = data.data;
        store.state.quote.data = state.fault_item.quote || {
            id:null,
            fault_item_id: null,
            items : [],
            subtotal : 0.00,
            total : 0.00,
            tax : 0.00,
            discount : 0.00,
            profit : 0.00,
        }
    },
    save: (state, registry) => {
        if (!Array.isArray(store.state.workOrderDetail.data.fault_items)) {
            store.state.workOrderDetail.data.fault_items = [];
        }
        store.state.workOrderDetail.data.fault_items.push(registry.data);
        state.data = [...store.state.workOrderDetail.data.fault_items];
        state.fault_item = registry.data
        store.state.workOrderDetail.active_item_id = registry.data?.id;
    },
    updateInWorkorder: (state, { id, data }) => {
        const items = store.state.workOrderDetail.data.fault_items
        const index = items.findIndex(item => item.id === id)

        if (index !== -1) {
            const oldItem = items[index]
            const cleanData = normalizeArrays(data)
            const updatedItem = {
                ...oldItem,
                ...cleanData,
            }
            set(store.state.workOrderDetail.data.fault_items, index, updatedItem)

            // Also update in the main fault items array if it exists
            const mainIndex = state.data.findIndex(item => item.id === id)
            if (mainIndex !== -1) {
                set(state.data, mainIndex, updatedItem)
            }
        }
    },
    update: (state, registry) => {
        state.fault_item = registry.data;
        store.state.workOrderDetail.data.fault_items = store.state.workOrderDetail.data.fault_items.map( (c) => {
            if(c.id === registry.data.id){
                return registry.data;
            }
            return c;
        })
    },
    setTimeline: (state, data) => {
        state.timeline = data.data;
    },
    temporarysave: async (state, item) => {
            const exists = store.state.workOrderDetail.data.fault_items.find(fi => fi.id === item.data.id);
            if (exists) {
              store.commit('fault_item/updateInWorkorder', { id: item.data.id, data: item.data });
            } else {
                if(item.data?.is_old_asset ){
                    store.state.workOrderDetail.data.fault_items = store.state.workOrderDetail.data.fault_items.filter(fi => typeof fi.id === 'string');
                }
                store.commit('fault_item/save', item);
            }
        }
};


const actions = {
    getFaultItems({commit},{url = null} = {}) {
        url = url || '/fault-items'
        return axiosClient.get(url)
            .then( res => {
                commit('setFaultItems', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getFaultItem({commit}, id) {
        return axiosClient.get(`/fault-items/${id}`)
            .then( res => {
                commit('setFaultItem', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id && typeof payload.id === 'string'){
            response = axiosClient.put(`/fault-items/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/fault-items', payload)
                .then( res => {
                    commit('save', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    faultItemExtras({commit}, payload){
        let response;
        response = axiosClient.put(`/extras/fault-items/${payload.id}`, payload.data)
            .then( res => {
                commit('update', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
        return response;
    },
    faultItemTimers({commit}, payload){
        let response;
        response = axiosClient.put(`/timers/fault-item/${payload.id}`, payload.data)
            .then( res => {
                return res;
            }).catch( error => {
                throw error;
            });
        return response;
    },
    updateFaultItemTimers({commit, dispatch}, data) {
        commit('app/SetIsLoading', true, { root: true })
        if(data.id){
            return axiosClient.put('/timers/'+data.id, data)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            return axiosClient.post('/timers/fault-item/'+data.fault_item_id, data)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
    },
    updateInWorkorder({commit}, payload){
        commit('updateInWorkorder', payload);
    },
    temporarysave({commit}, payload){
        commit('temporarysave', payload);
    }
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
