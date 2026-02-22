import axiosClient from "../../axios.js";
const state = {
    isLoading: false,
    lead: {},
    data: [],
    meta: [],
    stats: [],
    preferences: {}
};

const mutations = {
    setLeads: (state, leads) => {
        state.data = leads.data;
        state.meta = leads.meta;
        state.stats = leads.stats ?? [] ;
        state.preferences = leads.preferences ?? {};
    },
    setStats: (state, leads) => {
        state.stats = leads.stats ?? [] ;
    },
    saveLead: (state, lead) => {
        state.data = [lead.data,...state.data];
    },
    updateLead: (state, lead) => {
        state.data = state.data.map( (c) => {
            if(c.id === lead.data.id){
                return lead.data;
            }
            return c;
        })
    }
};

const actions = {
    getLeads({commit},{url = null} = {}) {
        url = url || '/leads'
        return axiosClient.get(url)
            .then( res => {
                commit('setLeads', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getStats({commit},{url = null} = {}) {
        url = url || '/leads/stats'
        return axiosClient.get(url)
            .then( res => {
                commit('setStats', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createLead({commit}, payload){
        let response;
        
        if(payload.id){
            response = axiosClient.put(`/leads/${payload.id}`, payload)
                .then( res => {
                    commit('updateLead', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post('/leads', payload)
                .then( res => {
                    commit('saveLead', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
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
