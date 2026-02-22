import axiosClient from "../../axios.js";
const state = {
    isLoading: false,
    filters: [],
    data: [],
    meta: [],
    inventoriesByCategory: [],
    categories: [],
    inventory_units: [],
    inventory: {},
    preferences: {}
};

const mutations = {
    setInventories: (state, data) => {
        // Adds a 'price' property to each inventory item for table sorting purposes
        state.data = data.data?.map((item) => ({
            ...item,
            inventory_item: Array.isArray(item?.inventory_item) ? item?.inventory_item?.map((i) => ({
                ...i,
                price: i?.branch_inventory?.pricing_groups
                    ? i?.branch_inventory?.pricing_groups.find((group) => group.default)?.price ?? 0
                    : 0
            })) || [] : item?.inventory_item
        })) || [];
        state.meta = data.meta || {};
        state.preferences = data.preferences || {};
    },
    setInventoryUnits: (state, data) => {
        state.inventory_units = data.data;
    },
    setInventory: (state, inventory) => {
        state.inventory = inventory.data;
    },
    addInventoryCategory: (state, category) => {
        state.categories = category.data
    },
    updateInventoryCategory: (state, category)=>{
        state.categories = category.data
    },
    saveInventory: (state, inventory) => {
        state.data = [...state.data, inventory.data];
    },
    setInventoriesFilters: (state, data) => {
        state.filters = data;
    },
    setCategories: (state, data) => {
        state.categories = data;
    }
    ,setInventoriesByCategory: (state, data) => {
        state.inventoriesByCategory = data;
    }
    ,SetIsLoading: (state, data) => {
        state.isLoading = data
    },
    appendInventories: (state, data) => {
        state.data.push(...data.data);
        state.meta = data.meta;
        state.preferences = data.preferences
    },
};

const actions = {
    getInventories({ commit, dispatch }) {
        commit('SetIsLoading', true);
        return axiosClient.get('/inventory')
            .then(res => {
                commit('SetIsLoading', false);
                commit('setInventories', res.data);
                return res;
            }) .catch(error => {
                dispatch('notification/showErrorNotification', { message: 'Error fetching inventories' }, { root: true });
                return error
            });
    },
    getInventoryCategories({ commit, dispatch }, id) {

        return axiosClient.get( id? `/inventory-categories/${id}` : '/inventory-categories')
            .then(res => {
                if(id){
                    commit('setInventoriesByCategory', res.data.data);
                }else{
                    commit('setCategories', res.data.data);
                    commit('category/setCategories', res.data, { root: true })
                }

                return res;
            }) .catch(error => {
                dispatch('notification/showErrorNotification', { message: 'Error fetching inventory categories' }, { root: true });
                return error
            });
    },
    createOrUpdateInventoryCategory({ commit }, payload) {
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            return axiosClient.put(`/inventory-categories/${payload.id}`, payload)
                .then(res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateInventoryCategory', res.data)
                    commit('category/setCategories', res.data, { root: true })
                    return res;
                }) .catch(error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            return axiosClient.post('/inventory-categories', payload)
                .then(res => {
                    commit('addInventoryCategory', res.data)
                    commit('category/setCategories', res.data, { root: true })
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }) .catch(error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
    },
    getInventoryFilters({ commit }) {
        return axiosClient.get('/filters/inventory')
            .then(res => {
                commit('setInventoriesFilters', res.data);
                return res;
            });
    },
    searchInventory({ commit }, data) {
        return axiosClient.post('/search/inventory', data)
            .then(res => {
                commit('setInventories', res.data);
                return res;
            });
    },
    searchInventoryWithCursor({ commit }, {url = null} = {}){
        url = url || '/search/inventory'
        return axiosClient.post(url)
            .then( res => {
                commit('appendInventories', res.data);
                return res;
            }).catch( error => {
                throw error;
            });
    },
    searchInventoryPage({commit}, {url = null} = {}){
        url = url || '/search/inventory'
        return axiosClient.post(url)
            .then( res => {
                commit('setInventories', res.data);
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getNeedToOrders({commit}, {url = null} = {}){
        url = url || '/need-to-orders/inventory'
        // commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setInventories', res.data);
                // commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                // commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getSpecialOrders({commit}, {url = null} = {}){
        url = url || '/special-orders/inventory'
        // commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setInventories', res.data);
                // commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                // commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getInventory({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/inventory/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setInventory', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    createInventory({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/inventory/${payload.id}`, payload)
                .then( res => {
                    commit('setInventory', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/inventory', payload)
                .then( res => {
                    commit('setInventory', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    importInventory({ commit }, data){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/import/inventory', data, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(res => {
                commit('setInventories', res.data);
                commit('app/SetIsLoading', false, { root: true })
                return res;
        }).catch( error => {
            commit('app/SetIsLoading', false, { root: true })
            throw error;
        });
    },
    downloadSampleSheet({ commit }) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/download-sample/inventory', { responseType: 'blob' })
            .then(res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getInventoryUnits({commit}){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/inventory-units`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setInventoryUnits', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    getSerialNumbers({commit}, {url = null} = {}){
        url = url || '/serial-numbers'
        return axiosClient.get(url)
            .then( res => {
                return res;
            }).catch( (error) => {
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
