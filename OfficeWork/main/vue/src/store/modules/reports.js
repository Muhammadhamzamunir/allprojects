import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
};


const mutations = {
    set: (state, data) =>{
        state.data = data;
    },
    add: (state, data) => {
        state.data = [data, ...state.data, ];
    }
}

const actions = {


    clockEntries({commit},{url = null} = {}) {
        url = url || '/reports/timesheet/entries'
        return axiosClient.get(url)
            .then( response => {
                commit("set", response.data.data);
                return response;
            }).catch( error => {
                throw error;
            });
    },

    lowStock({commit},{url = null} = {}) {
        url = url || '/reports/low-stock'
        return axiosClient.get(url)
            .then( response => {
                commit("set", response.data.data);
                return response;
            }).catch( error => {
                throw error;
            });
    },

    getReport({commit},{url} = {}) {
        return axiosClient.get(url)
            .then( response => {
                commit("set", response.data.data);
                return response;
            }).catch( error => {
                throw error;
            });
    },

    timeSheetReport({commit},{url = null} = {}) {
        url = url || '/reports/timesheet'
        return axiosClient.get(url)
            .then( response => {
                commit("set", response.data.data);
                return response;
            }).catch( error => {
                throw error;
            });
    },
    createOrUpdateClockEntry({commit},  data){
        let response;
        if (data?.id) {
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.put(`/clock-entries/${data.id}` ,data)
                .then( res => {

                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
            return response;
        }else{
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post('/clock-entries', data)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
            return response;
        }
    },
    deleteClockEntry({commit}, id){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        response = axiosClient.delete(`/clock-entries/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
        return response;
    }
};
const getters = {
    loading: (state) => state.loading,
    data: (state) => state.data,
};

export default {
    state,
    mutations,
    actions,
    getters
}
