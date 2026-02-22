import { apiSlice } from '../apiSlice';

export const bookingApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      providesTags: ['Bookings'],
    }),

    getBookingStats: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings-stats',
        method: 'GET',
        params: {
          ...args,
        },
      }),
    }),
    getBookingSummary: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings-summary',
        method: 'GET',
        params: {
          ...args,
        },
      }),
    }),
    getBookingsStat: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings/stats',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      providesTags: ['BookingStats'],
    }),
    getUpcomingBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings/upcoming',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      serializeQueryArgs: ({ endpointName }) => {
        return endpointName;
      },
      merge: (currentCache, newItems, { arg }) => {
        // If page is 1, replace the cache instead of appending
        if (arg?.page === 1) {
          return {
            data: newItems?.data || [],
            pagination: newItems?.pagination || null,
          };
        }
        // For subsequent pages, append to existing cache
        if (!currentCache?.data) {
          currentCache = { data: [], pagination: null };
        }
        if (newItems?.data && Array.isArray(newItems.data)) {
          currentCache.data.push(...newItems.data);
        }
        if (newItems?.pagination) {
          currentCache.pagination = newItems.pagination;
        }
        return currentCache;
      },
      forceRefetch: ({ currentArg, previousArg }) => {
        return currentArg?.page !== previousArg?.page;
      },
      providesTags: ['Bookings'],
    }),
    getAcceptedBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings/accepted',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      serializeQueryArgs: ({ endpointName }) => {
        return endpointName;
      },
      merge: (currentCache, newItems, { arg }) => {
        // If page is 1, replace the cache instead of appending
        if (arg?.page === 1) {
          return {
            data: newItems?.data || [],
            pagination: newItems?.pagination || null,
          };
        }
        // For subsequent pages, append to existing cache
        if (!currentCache?.data) {
          currentCache = { data: [], pagination: null };
        }
        if (newItems?.data && Array.isArray(newItems.data)) {
          currentCache.data.push(...newItems.data);
        }
        if (newItems?.pagination) {
          currentCache.pagination = newItems.pagination;
        }
        return currentCache;
      },
      forceRefetch: ({ currentArg, previousArg }) => {
        return currentArg?.page !== previousArg?.page;
      },
      providesTags: ['Bookings'],
    }),
    getTodaysBookings: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/bookings/todays',
        method: 'GET',
        params: {
          ...args,
        },
      }),
      serializeQueryArgs: ({ endpointName }) => {
        return endpointName;
      },
      merge: (currentCache, newItems) => {
        if (!currentCache?.data) {
          currentCache = { data: [], pagination: null };
        }
        if (newItems?.data && Array.isArray(newItems.data)) {
          currentCache.data.push(...newItems.data);
        }
        if (newItems?.pagination) {
          currentCache.pagination = newItems.pagination;
        }
        return currentCache;
      },
      forceRefetch: ({ currentArg, previousArg }) => {
        return currentArg?.page !== previousArg?.page;
      },
    }),
    acceptBooking: builder.mutation({
      query: ({ bookingId, ...args } = {}) => ({
        url: `/professional/bookings/${bookingId}/accept`,
        method: 'PATCH',
        body: args,
      }),
      invalidatesTags: ['Bookings', 'BookingStats'],
    }),
    cancelBooking: builder.mutation({
      query: ({ bookingId, ...args } = {}) => ({
        url: `/professional/bookings/${bookingId}/cancel`,
        method: 'PATCH',
        body: args,
      }),
      invalidatesTags: ['Bookings', 'BookingStats'],
    }),
    completeBooking: builder.mutation({
      query: ({ bookingId, ...args } = {}) => ({
        url: `/professional/bookings/${bookingId}/complete`,
        method: 'PATCH',
        body: args,
      }),
      invalidatesTags: ['Bookings', 'BookingStats'],
    }),
  }),
});
export const {
  useGetBookingsQuery,
  useGetBookingStatsQuery,
  useGetBookingSummaryQuery,
  useGetBookingsStatQuery,
  useGetUpcomingBookingsQuery,
  useGetAcceptedBookingsQuery,
  useGetTodaysBookingsQuery,
  useAcceptBookingMutation,
  useCancelBookingMutation,
  useCompleteBookingMutation,
} = bookingApi;
