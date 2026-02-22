import axiosClient from "../../axios.js";
const state = {
    isLoading: false,
    customer: {},
    customers: [],
    meta: [],
    balances: [],
    preferences: {},
    businesses: [],
    business_meta: {}
};

const mutations = {
    SetIsLoading: (state, data) => {
      state.isLoading = data
    },
    setCustomers: (state, customers) => {
        state.customers = customers.data;
        state.meta = customers.meta;
        state.preferences = customers.preferences;
    },
    appendCustomers: (state, customers) => {
        state.customers.push(...customers.data.filter(c => !state.customers.find(sc => sc.id === c.id)))
        state.meta = customers.meta;
        state.preferences = customers.preferences;
    },
    setCustomer: (state, customer) => {
        state.customer = customer.data;
    },
    setBusinesses: (state, business) => {
        if (business.meta?.prev_cursor) {
           state.businesses = [...state.businesses, ...business.data];
        } else {
            state.businesses = business.data
        }
        state.business_meta = business.meta
    },
    saveCustomer: (state, customer) => {
        state.customers = [customer.data,...state.customers];
    },
    updateCustomer: (state, customer) => {
        state.customers = state.customers.map( (c) => {
            if(c.id === customer.data.id){
                return customer.data;
            }
            return c;
        })
        state.customer = customer.data;
    },
    setBalances: (state, data) => {
        state.balances = data;
    }
};

const actions = {
    getCustomers({commit},{url = null} = {}) {
        url = url || '/clients'
        return axiosClient.get(url)
            .then( res => {
                commit('setCustomers', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getBusinesses({commit},{url = null} = {}) {
        url = url || '/client-businesses'
        return axiosClient.get(url)
            .then( res => {
                commit('setBusinesses', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getCustomersWithCursor({commit},{url = null} = {}) {
        url = url || '/clients'
        return axiosClient.get(url)
            .then( res => {
                commit('appendCustomers', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getBalances({commit},{url = null} = {}) {
        url = url || '/balances'
        return axiosClient.get(url)
            .then( res => {
                commit('setBalances', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    setBalances: ({commit}, data) => {
        commit('setBalances', data)
    },
    createCustomer({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/clients/${payload.id}`, payload)
                .then( res => {
                    commit('updateCustomer', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/clients', payload)
                .then( res => {
                    commit('saveCustomer', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    createLead({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.post('/leads', payload)
            .then( res => {
                commit('saveCustomer', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getCustomer({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/clients/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setCustomer', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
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
