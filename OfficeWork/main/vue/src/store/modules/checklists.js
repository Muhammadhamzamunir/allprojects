import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    checklist :{},
    meta: [],
};

const mutations = {
    set: (state, checklists) => {
        state.data = checklists.data;
    },

    save: (state, checklist) => {
        state.data = [...state.data, checklist.data ];
    },

    update: (state, checklist) => {
        state.data = state.data.map((group) =>
            group.id === checklist.data.id ? checklist.data : group
        );
    }};

const actions ={
    get({commit}) {
        return axiosClient.get('/checklists')
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    updateOrCreate({commit},payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/checklists/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/checklists', payload)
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
    }
}
const getters = {};
export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
