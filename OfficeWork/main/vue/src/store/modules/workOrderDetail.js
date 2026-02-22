import { up } from "@formkit/icons";
import axiosClient from "../../axios.js";
import { reset } from "@formkit/vue";
import { set } from "lodash";
import { computed, watch } from "vue";
import status from "./status.js";
function initialStates() {
    return {
        id: null,
        uid: null,
        type: 'Workorder',
        priority: 'normal',
        due_date: null,
        order_type_id: null,
        status: null,
        lead: null,
        fault_items: [
            {
                id: Math.floor(Math.random() * 1000000),
                serial_number: null,
                registry_breadcrumbs: [],
                add_to_asset: false,
                schedule_date: null,
                employee_id: null,
                duration: null,
                quote: {},
                dynamic_attributes: {
                    order_details: {},
                    assets: {},
                    
                },
                note: '',
                status: null,
                status_id: null,
                timer: {
                    "timer": 0,
                    "timer_history": [],
                    "timer_status": "stop"
                }
            }
        ],
    }
}

const state = {
    isLoading: false,
    data: initialStates(),
    order_types: [],
    active_item_id: null,
    isHydrating: false,
    isFaultItemHydrating: false,
    summary: {},
};

const mutations = {
    updateWorkOrder: (state, data) => {
        Object.assign(state.data, data)
    },
    resetWorkOrderDetail: (state) => {
        state.data = initialStates();
    },
    setOrderTypes: (state, data) => {
        state.order_types = data.data
    },
    setActiveItemId: (state, id) => {
        state.active_item_id = id;
    },
    setIsHydrating(state, value) {
        state.isHydrating = value;
    },
    setFaultItemHydrating(state, value) {
        state.isFaultItemHydrating = value;
    },
    setDraft(state, payload = {}) {
        state.draft = payload
    },
    updateDraft(state, payload = {}) {
        state.data = { ...state.data, ...payload }
    },
    resetDraft(state) {
        state.draft = {}
    },
    setSummary(state, data) {
        state.summary = data;
        if (state.data.lead) {
            state.data.lead.client.clientable.balance = data.client_balance;
        }
    },
    clearSummary(state) {
        state.summary = {};
    },
    updateFaultItem(state, payload) {
        state.isHydrating = true;
        state.data.fault_items = state.data.fault_items.map(item => {
            if (item.id === payload.fault_item_id) {
                return { ...item, quote: payload };
            }
            return item;
        });
        setTimeout(() => {
            state.isHydrating = false;
        }, 500);
    }


};

const actions = {
    updateWorkOrder({ commit, dispatch }, data) {
        if (data.id) {
            return axiosClient.patch('/workorders/' + data.id, data)
                .then(res => {
                    commit('updateWorkOrder', res.data.data)
                    return res;
                }).catch(error => {
                    throw error;
                });
        } else {
            throw new Error("Work Order ID is required for update.");
        }
    },
    createWorkorder({ commit, dispatch }, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/workorders', data)
            .then(res => {
                // commit('updateWorkOrder', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch(error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    resetWorkOrderDetail({ commit }) {
        commit('resetWorkOrderDetail')
    },
    updateWorkOrderValues({ commit, dispatch }, data) {
        commit('updateWorkOrder', data)
    },
    setIsHydrating({ commit }, value) {
        commit('setIsHydrating', value);
    },
    setFaultItemHydrating({ commit }, value) {
        commit('setFaultItemHydrating', value);
    },
    getWorkOrder({ commit, dispatch }, id) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/workorders/' + id)
            .then(res => {
                commit('updateWorkOrder', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                // if (res.data.data.fault_items.length > 0) {
                //     commit('setActiveItemId', res.data.data.fault_items[0].id)
                // }
                return res;
            }).catch(error => {
                dispatch('notification/showErrorNotification', { message: 'Error Processing Work Order' }, { root: true });
                commit('app/SetIsLoading', false, { root: true })
            });
    },
    setActiveItemId({ commit }, id) {
        commit('setActiveItemId', id);
    },
    getSummary({ commit }, { url }) {
        return axiosClient.get(url)
            .then(res => {
                commit('setSummary', res.data.data)
                return res;
            }).catch(error => {
                throw error;
            });
    },
    processPayment({ commit }, data) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/payment', data)
            .then(res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch(error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    clearSummary({ commit }) {
        commit('setSummary', {})
    },
    setLead({ commit }, lead) {
        commit('updateWorkOrder', { lead })
    },
    updateFaultItem({ commit }, payload) {
        commit('updateFaultItem', payload);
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
