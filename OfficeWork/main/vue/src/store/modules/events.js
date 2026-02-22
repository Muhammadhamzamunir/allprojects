import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    againAPiCall:0,

};

const mutations = {
    setEvents: (state, data) => {
            state.data = data.data
    },
    saveEvent: (state, data) => {
        state.againAPiCall = state.againAPiCall + 1
    },
};

const actions = {
    getEvents({commit},{url = null} = {}) {
        url = url || '/events'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setEvents', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createOrUpdateEvent({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/events/${payload.id}`, payload)
                .then( res => {
                    commit('saveEvent', res.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/events', payload)
                .then( res => {
                    commit('saveEvent', res.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },

    deleteEvent({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/events/${id}`)
            .then( res => {
                commit('saveEvent', res.data);
                commit('app/SetIsLoading', false, { root: true })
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
