import { apiSlice } from '../apiSlice';

export const clientApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getClients: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/clients',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['Users'],
    }),
    getClientById: builder.query({
      query: ({ id, ...args } = {}) => ({
        url: `/admin/clients/${id}`,
        method: 'GET',
        credentials: 'include',
        params: {
          ...args,
        },
      }),
    }),
    getUserAnalytics: builder.query({
      query: () => ({
        url: '/admin/user-analytics',
        method: 'GET',
        credentials: 'include',
      }),
      providesTags: ['UserAnalytics'],
    }),
  }),
});

export const { useGetClientsQuery, useGetClientByIdQuery, useGetUserAnalyticsQuery } = clientApi;
