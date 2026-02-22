import { apiSlice } from '../apiSlice';

export const bookingApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getAdminBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/bookings',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['AdminBookings'],
    }),
    getAdminBookingStats: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/bookings-oversight-stats',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['AdminBookingStats'],
    }),
    getAdminBookingSummary: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/bookings-summary',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['AdminBookingsSummary'],
    }),
    getAdminBookingsByClientId: builder.query({
      query: ({ clientId, ...args } = {}) => ({
        url: `/admin/client-bookings/${clientId}`,
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
    }),
    getAdminProfessionalClientBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: `/admin/professional-client-bookings`,
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
    }),
    getAdminBookingLineChartData: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/booking-analytics',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['AdminBookingLineChartData'],
    }),
  }),
});

export const {
  useGetAdminBookingsQuery,
  useGetAdminBookingStatsQuery,
  useGetAdminBookingSummaryQuery,
  useGetAdminBookingsByClientIdQuery,
  useGetAdminProfessionalClientBookingsQuery,
  useGetAdminBookingLineChartDataQuery,
} = bookingApi;
