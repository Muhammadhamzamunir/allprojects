import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    againAPiCall:0,
    task: {},
    meta: [],
};

const mutations = {
    setSchedule: (state, data) => {
            state.data = data.data
    },
    setTax: (state, tax) => {
        state.task = tax.data;
    },
    saveSchedule: (state, discount) => {
        state.againAPiCall = state.againAPiCall + 1
    },
    updateTask: (state, tax) => {
        state.data = state.data.map( item => {
            if(item.id === tax.data.id){
                return tax.data
            }
            return item
        })
    }
};

const actions = {
    getUserSchedules({commit},{url = null} = {}) {
        url = url || '/employee-schedule'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setSchedule', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createUserSchedule({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/employee-schedule/${payload.id}`, payload)
                .then( res => {
                    commit('saveSchedule', res.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/employee-schedule', payload)
                .then( res => {
                    commit('saveSchedule', res.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    copySchedules({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/copy-schedules', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    deleteSchedule({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/employee-schedule/${id}`)
            .then( res => {
                commit('saveSchedule', res.data);
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    getTask({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/tasks/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setTask', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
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
