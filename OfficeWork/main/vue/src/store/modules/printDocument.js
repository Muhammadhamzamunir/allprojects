import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    documentTypes: [],
    tax: {},
    meta: [],
    preferences: {},
    events:[],
    variables:[],
    emailSetting: {}
};

const mutations = {
    setDocumentTypes: (state, data) => {
        state.documentTypes = data.data;
    },
    setNamedEvents: (state, data) => {
        state.events = data;
    }
    ,setEmailSetting: (state, data) => {
        state.emailSetting = data.data;
    },
    setVariables: (state, data) => {
        state.variables = data;
    },
    updateDocumentType: (state, data) => {
        state.documentTypes = state.documentTypes.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveDocumentType: (state, type) => {
        state.documentTypes = [...state.documentTypes, type.data];
    },
    deleteDocumentType: (state, id) => {
        state.documentTypes = state.documentTypes.filter(item => item.id !== id);
    }
};

const actions = {
    getDocumentTypes({commit},{url = null} = {}) {
        url = url || '/templates'
        return axiosClient.get(url)
            .then( res => {
                commit('setDocumentTypes', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getEvents({commit},{url = null} = {}) {
        url = url || '/named-events'
        return axiosClient.get(url)
            .then( res => {
                commit('setNamedEvents', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getEmailSetting({commit},{url = null} = {}) {
        url = url || '/email-settings'
        return axiosClient.get(url)
            .then( res => {
                commit('setEmailSetting', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getVariable({commit},{url = null} = {}) {
        url = url || '/template-variables'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setVariables', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createOrUpdateDocumentType({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/templates/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateDocumentType', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/templates', payload)
                .then( res => {
                    commit('saveDocumentType', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    createOrUpdateEmailSetting({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/email-settings/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('setEmailSetting', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/email-settings', payload)
                .then( res => {
                    commit('setEmailSetting', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    replaceVariables({commit}, payload){
            commit('app/SetIsLoading', true, { root: true })
          return axiosClient.post('/replace-template-variables', payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });

    },
    deleteDocumentType({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/templates/${id}`)
            .then( res => {
                commit('deleteDocumentType', id);
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    uploadImage({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        // response = axiosClient.post('/print-templates', payload)
        //     .then( res => {
        //         commit('saveDocumentType', res.data)
        //         commit('app/SetIsLoading', false, { root: true })
        //         return res;
        //     }).catch( error => {
        //         commit('app/SetIsLoading', false, { root: true })
        //         throw error;
        //     });
        return {data: {
            url: 'https://fixitize-bucket.s3.ap-southeast-2.amazonaws.com/local/tenant_6c95faa1-9002-4ea6-88db-9201a356336c/inventory/684bd7edc30cb_1749800937121.png'
            }};
    },
    getDocumentType({commit, dispatch}, id){
        return axiosClient.get('/templates/'+id)
            .then( res => {
                return res;
            }).catch( error => {
                dispatch('notification/showErrorNotification', { message: 'Error Processing Work Order' }, { root: true });
            });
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
