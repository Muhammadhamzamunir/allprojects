import { apiSlice } from '../apiSlice';

export const servicesApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getServices: builder.query({
      query: () => ({
        url: '/professional/services',
        method: 'GET',
      }),
      providesTags: ['Services'],
    }),
    getService: builder.query({
      query: id => ({
        url: `/professional/services/${id}`,
        method: 'GET',
      }),
      providesTags: ['ServiceDetail'],
    }),
    createService: builder.mutation({
      query: body => ({
        url: '/professional/services',
        method: 'POST',
        body,
      }),
      invalidatesTags: ['Services', 'ServiceStats'],
    }),
    updateService: builder.mutation({
      query: ({ id, data }) => ({
        url: `/professional/services/${id}`,
        method: 'PATCH',
        body: data,
      }),
      invalidatesTags: ['Services', 'ServiceDetail'],
    }),
    deleteService: builder.mutation({
      query: id => ({
        url: `/professional/services/${id}`,
        method: 'DELETE',
      }),
      invalidatesTags: ['Services', 'ServiceStats'],
    }),
    updateStatus: builder.mutation({
      query: ({ id, status }) => ({
        url: `/professional/services/${id}/status`,
        method: 'PATCH',
        body: { status },
      }),
      invalidatesTags: ['ServiceDetail', 'ServiceStats'],
    }),
    serviceStats: builder.query({
      query: () => ({
        url: '/professional/services-stats',
        method: 'GET',
      }),
      providesTags: ['ServiceStats'],
    }),
  }),
});

export const {
  useGetServicesQuery,
  useCreateServiceMutation,
  useGetServiceQuery,
  useUpdateServiceMutation,
  useDeleteServiceMutation,
  useUpdateStatusMutation,
  useServiceStatsQuery,
} = servicesApi;
