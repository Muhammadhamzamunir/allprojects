import axiosClient from "../../axios.js";

const state = {
    isLoading: false,
    data: [],
    clients: [],
    user: {},
    payrolls: [],
    token: sessionStorage.getItem("TOKEN"),
};

const mutations = {
    setUsers: (state, data) => {
        state.data = data;
    },
    setPayrolls: (state, data) => {
        state.payrolls = data;
    },
    setClients: (state, data) => {
        state.clients = data.data;
    },
    updateLoggedInUser: (state, data) => {
        const index = state.data.findIndex((user) => user.id === data.id);
        if (index !== -1) {
            state.data.splice(index, 1, data);
        }
    },
    setUser: (state, data) => {
        state.user = data.data;
    },
    updateUser: (state, data) => {
        const index = state.data.findIndex(item => item.id === data.id);
        state.data[index] = data;
        state.user = data;
    },
    addUser: (state, data) => {
        state.data = [...state.data,data];
    },
    deleteUser: (state, data) => state.data = state.data.filter(item => item.id !== data),
};

const actions = {
    getUsers({commit}, { url = null} = {}) {
        let response;
        if(!url){
            const relationships = ['roles','commissions_rules', 'base_salary' , 'business_branch_users'];
            const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
            url=`/users?with=${encodedRelationships}`
        }
        url = url || '/users'
        response = axiosClient.get(url)
            .then(({data}) => {
                commit('setUsers', data.data);
                return data;
            }).catch( error => {
                throw error;
            })
        return response
    },

    getPayrolls({commit},{url = null} = {}) {
        url = url || '/payrolls'
        return axiosClient.get(url)
            .then( res => {
                commit('setPayrolls', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getUser({commit}, id){
        const relationships = ['commissions_rules', 'base_salary' ,'roles', 'business_branch_users'];
        const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
        return axiosClient.get(`/users/${id}?with=${encodedRelationships}`)
            .then( res => {
                commit('setUser', res.data)
                return res;
            }).catch( (error) => {

                throw error;
            })
    },
    getClients({commit}) {
        let response;
        response = axiosClient.get('/clients')
            .then(({data}) => {
                commit('setClients', data);
                return data;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
        return response
    },
    getClient({commit}, id) {
        let response;
        response = axiosClient.get(`/clients/${id}`)
            .then(({data}) => {
                return data?.data;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
        return response 
    },
    updateLoggedInUserInUsers({commit}, user) {
        commit('updateLoggedInUser', user);
    },
    updateOrCreate({commit}, payload) {
        let response;
          commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
           response=  axiosClient.put(`/users/${payload.id}`, payload)
                .then(({data}) => {
                    commit('updateUser', data.data);
                    commit('app/SetIsLoading', false, { root: true });
                    return data;
                }) .catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }else{
        response= axiosClient.post('/users', payload)
            .then(({data}) => {
                commit('addUser', data.data);
                commit('app/SetIsLoading', false, { root: true });
                return data;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
        }
    return response;
    },

    deleteUser({commit}, id) {
        let response;
        commit('app/SetIsLoading', true, { root: true })
       response = axiosClient.delete(`/users/${id}`)
            .then(({data}) => {
                commit('deleteUser', id);
                commit('app/SetIsLoading', false, { root: true });
                return data;
            }).catch( error => {
               commit('app/SetIsLoading', false, { root: true });
                throw error;
            })
        return response
    },

    applyCommissions({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        response = axiosClient.post(`/employee-commission-rules/${payload.id}`, payload.data)
            .then(({data}) => {
                commit('app/SetIsLoading', false, { root: true });
                return data;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true });
                throw error;
            })
        return response
    }


};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
}
