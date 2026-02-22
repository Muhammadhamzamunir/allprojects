import axiosClient from '../../axios.js';
import store from '../index.js';

const state = {
  loading: false,
  data: [],
  next_cursor: null,
};

const mutations = {
      setLoading: (state, value) => {
        state.loading = value;
      },
      setMessage: (state, data) => {
        state.data.push(data);
      },
      setActivity: (state, data) => {
        store.state.timeline.data.push(data);
      },
      set: (state, data) => {
        if (Array.isArray(data.logs) && data.logs.length > 0) {
          if (state.data && state.data.length > 0) {
            const existingIds = new Set(state.data.map((item) => item.sid));
            const newItems = data.logs.filter((item) => !existingIds.has(item.sid));
            state.data.unshift(...newItems);
          } else {
            state.data = data.logs;
          }
          state.data.sort((a, b) => new Date(a.date_sent) - new Date(b.date_sent));
        }
        state.next_cursor = data.nextPageToken;
      },
      reset: (state) => {
        state.loading = false;
        state.data = [];
        state.next_cursor = null;
      },
};

const actions = {
  get({ commit }, { url = null } = {}) {
    commit('setLoading', true);
    url = url || '/sms';
    return axiosClient.get(url).then(({ data }) => {
        commit('set', data.data);
        return data;
      }).catch((error) => {
        commit('set', { logs: [], nextPageToken: null });
        throw error;
      }).finally(() => {
        commit('setLoading', false);
      });
  },
  send({ commit }, payload) {
    commit('setLoading', true);
    return axiosClient.post('/sms', payload).then(({ data }) => {
        commit('setMessage', data.data);
        commit('setActivity', data.log);
        return data;
      }).catch((error) => {
        throw error;
      }).finally(() => {
        commit('setLoading', false);
      });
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
