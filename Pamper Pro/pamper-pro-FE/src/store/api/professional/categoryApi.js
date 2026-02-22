import { apiSlice } from '../apiSlice';

export const categoryApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    createCategory: builder.mutation({
      query: body => ({
        url: '/professional/categories',
        method: 'POST',
        body,
      }),
      invalidatesTags: ['Categories'],
    }),
    getCategories: builder.query({
      query: () => ({
        url: '/professional/categories',
        method: 'GET',
      }),
      providesTags: ['Categories'],
    }),
    updateCategory: builder.mutation({
      query: ({ id, body }) => ({
        url: `/professional/categories/${id}`,
        method: 'PUT',
        body,
      }),
      invalidatesTags: ['Categories'],
    }),
    deleteCategory: builder.mutation({
      query: ({ id }) => ({
        url: `/professional/categories/${id}`,
        method: 'DELETE',
      }),
      invalidatesTags: ['Categories'],
    }),
  }),
});

export const {
  useCreateCategoryMutation,
  useGetCategoriesQuery,
  useUpdateCategoryMutation,
  useDeleteCategoryMutation,
} = categoryApi;
