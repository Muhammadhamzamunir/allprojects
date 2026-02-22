import { apiSlice } from '../apiSlice';

export const clientBookingApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getClientBookings: builder.query({
      query: ({ status, ...args } = {}) => {
        const params = { ...args };
        if (status) {
          params.status = status;
        }
        return {
          url: '/client/bookings',
          method: 'GET',
          params,
        };
      },
      providesTags: ['ClientBookings'],
    }),
    cancelClientBooking: builder.mutation({
      query: ({ bookingId, ...args } = {}) => ({
        url: `/client/bookings/${bookingId}/cancel`,
        method: 'PATCH',
        body: args,
      }),
      invalidatesTags: ['ClientBookings', 'ClientBookingStats'],
    }),
    getClientBookingStats: builder.query({
      query: () => ({
        url: '/client/bookings/stats',
        method: 'GET',
      }),
      providesTags: ['ClientBookingStats'],
    }),
    createClientBooking: builder.mutation({
      query: (body) => ({
        url: '/client/bookings',
        method: 'POST',
        body,
      }),
    }),
    updateClientBooking: builder.mutation({
      query: ({ bookingId, ...args } = {}) => ({
        url: `/client/bookings/${bookingId}`,
        method: 'PATCH',
        body: args,
      }),
      invalidatesTags: ['ClientBookings', 'ClientBookingStats'],
    }),
    getClientBookingById: builder.query({
      query: (bookingId) => ({
        url: `/client/bookings/${bookingId}`,
        method: 'GET',
      }),
      providesTags: (result, error, bookingId) => [{ type: 'ClientBooking', id: bookingId }],
    }),
    markBookingComplete: builder.mutation({
      query: ({ bookingId }) => ({
        url: `/client/bookings/${bookingId}/mark-complete`,
        method: 'PATCH',
      }),
      invalidatesTags: ['ClientBookings', 'ClientBookingStats'],
    }),
    submitReview: builder.mutation({
      query: ({ bookingId, ...body }) => ({
        url: `/client/reviews`,
        method: 'POST',
        body: {
          bookingId,
          ...body,
        },
      }),
      invalidatesTags: ['ClientBookings', 'ClientBookingStats'],
    }),
  }),
});

export const {
  useGetClientBookingsQuery,
  useCancelClientBookingMutation,
  useGetClientBookingStatsQuery,
  useCreateClientBookingMutation,
  useGetClientBookingByIdQuery,
  useLazyGetClientBookingByIdQuery,
  useUpdateClientBookingMutation,
  useMarkBookingCompleteMutation,
  useSubmitReviewMutation,
} = clientBookingApi;

