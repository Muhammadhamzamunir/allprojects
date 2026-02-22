import { apiSlice } from '../apiSlice';

export const clientSearchApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    search: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/search',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Search'],
    }),
    filter: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/professionals/filter',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Search'],
    }),
  }),
});

export const {
  useSearchQuery,
  useFilterQuery,
  useLazySearchQuery,
  useLazyFilterQuery,
} = clientSearchApi;

