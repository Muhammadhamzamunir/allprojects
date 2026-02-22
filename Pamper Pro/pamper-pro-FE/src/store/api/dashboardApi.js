import { createApi } from '@reduxjs/toolkit/query/react';
import baseQuery from './baseQuery';
import { apiSlice } from './apiSlice';
export const dashboardApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getAdminDashboardData: builder.query({
      query: () => '/admin/dashboard-stats',
      providesTags: ['AdminDashboard'],
    }),
    getProfessionalDashboardData: builder.query({
      query: () => '/professional/dashboard-stats',
      providesTags: ['ProfessionalDashboard'],
    }),
    getClientDashboardData: builder.query({
      query: () => '/client/dashboard-stats',
      providesTags: ['ClientDashboard'],
    }),
  }),
});

export const {
  useGetAdminDashboardDataQuery,
  useGetProfessionalDashboardDataQuery,
  useGetClientDashboardDataQuery,
} = dashboardApi;
