import { createSlice } from '@reduxjs/toolkit';

const defaultQuery = {
  page: 1,
  limit: 10,
  search: '',
  sort: 'default',
  filters: {},
};

const initialState = {
  query: { ...defaultQuery },
};

const tableSlice = createSlice({
  name: 'table',
  initialState,
  reducers: {
    setPage(state, action) {
      state.query.page = action.payload || 1;
    },
    setSearch(state, action) {
      state.query.search = action.payload ?? '';
      state.query.page = 1;
    },
    setSort(state, action) {
      state.query.sort = action.payload ?? 'default';
      state.query.page = 1;
    },
    setFilters(state, action) {
      state.query.filters = action.payload || {};
      state.query.page = 1;
    },
    clearFilters(state) {
      state.query.filters = {};
      state.query.page = 1;
    },
    removeFilter(state, action) {
      const { groupId, value } = action.payload || {};
      if (!groupId || typeof value === 'undefined') return;
      const current = state.query.filters[groupId] || {};
      if (!current[value]) return;
      const nextGroup = { ...current };
      delete nextGroup[value];
      if (Object.keys(nextGroup).length) {
        state.query.filters[groupId] = nextGroup;
      } else {
        delete state.query.filters[groupId];
      }
      state.query.page = 1;
    },
    resetTable() {
      return {
        query: { ...defaultQuery },
      };
    },
  },
});

export const { setPage, setSearch, setSort, setFilters, clearFilters, removeFilter, resetTable } =
  tableSlice.actions;

export const selectTableQuery = state => state.table.query;

export default tableSlice.reducer;
