import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    task: {},
    meta: [],
    preferences:{}
};

const mutations = {
    setTasks: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
        state.preferences = data.preferences;
    },
    setTax: (state, tax) => {
        state.task = tax.data;
    },
    saveTask: (state, discount) => {
        state.data = [discount.data, ...state.data];
    },
    updateTask: (state, tax) => {
        state.data = state.data.map( item => {
            if(item.id === tax.data.id){
                return tax.data
            }
            return item
        })
    },
    updateTaskStatus: (state, updatedTasks) => {
        const updatedMap = new Map(updatedTasks.map(task => [task.id, task]));
        state.data = state.data.map(task =>
            updatedMap.has(task.id) ? updatedMap.get(task.id) : task
        );
    }

};

const actions = {
    getTasks({commit},{url = null} = {}) {
        url = url || '/tasks'
        return axiosClient.get(url)
            .then( res => {
                commit('setTasks', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    markAsComplete({commit}, ids) {
        return axiosClient.post('/tasks/mark-as-complete', {ids})
            .then( res => {
                commit('updateTaskStatus', res.data.data);
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createTask({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/tasks/${payload.id}`, payload)
                .then( res => {
                    commit('updateTask', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/tasks', payload)
                .then( res => {
                    commit('saveTask', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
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

    deleteTask({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/tasks/${id}`)
            .then( res => {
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
