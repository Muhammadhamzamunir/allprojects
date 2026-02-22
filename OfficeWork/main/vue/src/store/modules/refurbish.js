import axiosClient from '../../axios.js';
import store from "../index.js";

const state = {
  loading: false,
  data: [],
  next_cursor: null,
};

const mutations = {
   setData(state, payload) {
       store.state.workorder.data.quote.items = store.state.workorder.data.quote.items.map((item) => {
           if (item.id === payload.data.quote_item.id) {
               const updateItem = (itm) => ({
                   ...itm,
                   refurbish: payload.data,
                   name: payload.data.name || itm.name,
               });
               return updateItem(item);
           }
           return { ...item };
       });
   }
};

const actions = {

  store({ commit }, payload) {
      commit('app/SetIsLoading', true, { root: true })
    return axiosClient.put('/refurbishes/'+payload.id, payload).then(({ data }) => {
        data.data.name = payload.name;
        commit('setData', data);
        commit('app/SetIsLoading', false, { root: true })
        return data;
      }).catch((error) => {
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
  getters,
};
