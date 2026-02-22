import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    closingTotals: null,
    history: null,
    history_links: null,
    history_meta: null,
    preferences: {}
};

const mutations = {
    setRegisters: (state, data) => {
        state.data = data;
    },
    addRegister: (state, data) => {
        state.data = [...state.data, data];
        const index = store.state.locations.data.findIndex(item => item.id === data.business_branch.id);
        store.state.locations.data = [...state.data, data];
    },
    updateRegister: (state, data) => {
        const index = state.data.findIndex(item => item.id === data.id);
        state.data[index] = data;
        if(store.state.app.register?.id === data.id) {
            store.state.app.register = data;
        }
        // state.user = data;
    },
    setSwitched: (state, data) => {
        store.state.app.register = data.register;
        store.state.branch = data.current_branch?.id;
        store.state.app.current_branch = data.current_branch;

        localStorage.setItem("BRANCH", data.current_branch?.id ?? null);
        localStorage.setItem("REGISTER", data.register?.id ?? null);
    },
    setHistory: (state, data) => {
        state.history = data.data;
        state.history_meta = data.meta;
        state.history_links = data?.meta?.links ?? {};
        state.preferences = data.preferences
    },
    setClosingTotals: (state, data) => {
        state.closingTotals = data.data;
    },
    updateRegisterStatus: (state) => {
      if(store.state.app.register?.status === 'closed'){
          store.state.app.register.status = 'open';
      }else{
          store.state.app.register.status = 'closed';
      }
    },
    saveQuote: (state, quote) => {
        const quotes = store.state.workorder.data.quotes;
        store.state.workorder.data.quotes = [...quotes, quote.data];
    },
    updateQuote: (state, quote) => {
        const quotes = store.state.workorder.data.quotes;
        store.state.workorder.data.quotes = quotes.map( (q) => {
            if(q.id === quote.data.id){
                return quote.data;
            }
            return q;
        })
    }
};

const actions = {
    get({commit}) {
        return axiosClient.get('/registers')
            .then(({data}) => {
                commit('setRegisters', data.data);
                return data;
            }).catch( error => {
                throw error;
            })
    },
    getHistory ({commit, dispatch}, data){
        const url = data.url
        const id = data.id
        return axiosClient.get(url ? url : '/history/registers/'+id)
            .then( res => {
                commit('setHistory', res.data)
                return res;
            }).catch( error => {
                dispatch('notification/showErrorNotification', { message: 'Error processing Register History' }, { root: true });
            });
    },
    updateOrCreate({commit}, payload) {
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response=  axiosClient.put(`/registers/${payload.id}`, payload)
                .then(({data}) => {
                    commit('updateRegister', data.data);
                    commit('app/SetIsLoading', false, { root: true });
                    return data;
                }) .catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }else{
            response= axiosClient.post('/registers', payload)
                .then(({data}) => {
                    commit('addRegister', data.data);
                    commit('app/SetIsLoading', false, { root: true });
                    return data;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }
        return response;
    },
    switch({commit, dispatch}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.post(`/switch/registers/${payload.id}`, payload)
            .then( res => {
                commit('setSwitched', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },

    getClosingTotals({commit, dispatch}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/registers/'+id)
            .then( res => {
                commit('setClosingTotals', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                console.log(error)
                dispatch('notification/showErrorNotification', { message: 'Error processing Register actions' }, { root: true });
                commit('app/SetIsLoading', false, { root: true });
                return error;
            });
    },
    openPayinPayout({commit, dispatch}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.post(`/actions/registers/${payload.id}`, payload)
            .then( res => {
                if(payload.action === 'open' || payload.action === 'closed'){
                    commit('updateRegisterStatus')
                }
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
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
