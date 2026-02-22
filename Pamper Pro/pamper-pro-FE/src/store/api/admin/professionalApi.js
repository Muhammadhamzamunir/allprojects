import { apiSlice } from '../apiSlice';

export const professionalApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/professionals',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['Professionals'],
    }),
    getProfessionalById: builder.query({
      query: id => ({
        url: `/admin/professionals/${id}`,
        method: 'GET',
      }),
      providesTags: ['ProfessionalById'],
    }),
    deleteProfessional: builder.mutation({
      query: ({ id, reason }) => ({
        url: `/admin/professionals/${id}`,
        method: 'DELETE',
        body: reason ? { reason } : {},
        credentials: 'include',
      }),
      invalidatesTags: ['SuspendedProfessionals'],
    }),
    getUserManagmentStats: builder.query({
      query: () => '/admin/user-management-stats',
      providesTags: ['UserManagementStats'],
    }),
    getProfessionalWithDisputedReviewsById: builder.query({
      query: id => ({
        url: `/admin/professionals/${id}/disputed-reviews`,
        method: 'GET',
      }),
      providesTags: ['ProfessionalWithDisputedReviewsById'],
    }),
    getSuspendedProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/professionals/suspended',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['SuspendedProfessionals'],
    }),
    getProfessionalSubscriptionAnalytics: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/professional-subscription-analytics',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      providesTags: ['ProfessionalSubscriptionAnalytics'],
    }),
  }),
});

export const {
  useGetProfessionalsQuery: useGetAdminProfessionalsQuery,
  useGetProfessionalByIdQuery: useGetAdminProfessionalByIdQuery,
  useDeleteProfessionalMutation: useDeleteAdminProfessionalMutation,
  useGetUserManagmentStatsQuery: useGetAdminUserManagmentStatsQuery,
  useGetProfessionalWithDisputedReviewsByIdQuery: useGetAdminProfessionalWithDisputedReviewsByIdQuery,
  useGetSuspendedProfessionalsQuery: useGetAdminSuspendedProfessionalsQuery,
  useGetProfessionalSubscriptionAnalyticsQuery: useGetAdminProfessionalSubscriptionAnalyticsQuery,
} = professionalApi;
