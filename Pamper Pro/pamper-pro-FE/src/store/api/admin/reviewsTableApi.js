import { apiSlice } from '../apiSlice';

export const reviewsTableApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getReviewsTable: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/admin/reviews',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['Reviews'],
    }),
  }),
});

export const { useGetReviewsTableQuery } = reviewsTableApi;
