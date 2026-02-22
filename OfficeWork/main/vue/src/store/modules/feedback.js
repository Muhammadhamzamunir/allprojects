import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    stats:{},
    meta: {}
};

const mutations = {
    setFeedback: (state, data) => {
        if(data?.links?.prev){
            state.data = [...state.data, ...data.data];
        }else{
            state.data = data.data;
        }
        state.stats = data.stats
        state.meta = data?.links || null;
    },
    saveFeedback: (state, feedback) => {
        if(!feedback.data.parent_id){
            state.data = [feedback.data, ...state.data ];
        }
    },
    updateFeedback: (state, feedback) => {
        state.data = state.data.map( (q) => {
            if(q.id === feedback.data.id){
                return feedback.data;
            }
            return q;
        })
    }
};

const actions = {
    getFeedbacks({commit, dispatch},{url = null} = {}){
       url = url || '/feedbacks'
        return axiosClient.get( url)
            .then( res => {
                commit('setFeedback', res.data)
                return res;
            }).catch( error => {
                dispatch('notification/showErrorNotification', { message: 'Error getting feedback' }, { root: true });
            });
    },
    createOrUpdateFeedback({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/feedbacks/${payload.id}`, payload)
                .then( res => {
                    commit('updateFeedback', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/feedbacks', payload)
                .then( res => {
                    commit('saveFeedback', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    voteFeedback({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post(`/feedbacks/${payload?.feedback_id}/vote`, payload.data)
                .then( res => {
                    commit('updateFeedback', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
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
