import { apiSlice } from '../apiSlice';

export const reviewsApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getReviews: builder.query({
      query: query => ({
        url: '/admin/reviews',
        method: 'GET',
        params: query,
      }),
      providesTags: ['Reviews'],
    }),
    getReviewStats: builder.query({
      query: query => ({
        url: '/admin/reviews-stats',
        method: 'GET',
        params: query,
      }),
      providesTags: ['ReviewStats'],
    }),
    getDisputedReviewsByProfessional: builder.query({
      query: query => ({
        url: '/admin/professionals/disputed-reviews',
        method: 'GET',
        params: query,
      }),
      providesTags: ['DisputedReviewsByProfessional'],
    }),
    resolveDispute: builder.mutation({
      query: ({ reviewId, resolution }) => ({
        url: `/admin/reviews/${reviewId}/dispute/resolve`,
        method: 'PUT',
        body: { resolution },
      }),
      invalidatesTags: ['ProfessionalWithDisputedReviewsById'],
    }),
  }),
});

export const {
  useResolveDisputeMutation,
  useGetDisputedReviewsByProfessionalQuery,
  useGetReviewStatsQuery,
  useGetReviewsQuery,
} = reviewsApi;
