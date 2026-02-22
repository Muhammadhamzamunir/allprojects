import { apiSlice } from '../apiSlice';

export const blogApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    createBlog: builder.mutation({
      query: (data) => ({
        url: '/admin/blogs',
        method: 'POST',
        body: data,
      }),
      invalidatesTags: ['Blogs', 'BlogsCount'],
    }),
    updateBlog: builder.mutation({
      query: (data) => ({
        url: `/admin/blogs/${data.id}`,
        method: 'PUT',
        body: data,
      }),
      invalidatesTags: (result, error, { id }) => [
        'Blogs',
        'BlogsCount',
        { type: 'BlogById', id },
      ],
    }),
    getBlogById: builder.query({
      query: (id) => ({
        url: `/admin/blogs/${id}`,
        method: 'GET',
      }),
      providesTags: (result, error, id) => [{ type: 'BlogById', id }],
    }),
    getBlogs: builder.query({
      query: () => ({
        url: '/admin/blogs',
        method: 'GET',
      }),
      providesTags: ['Blogs'],
    }),
    uploadImage: builder.mutation({
      query: (formData) => ({
        url: '/admin/upload-image',
        method: 'POST',
        body: formData,
      }),
    }),
    deleteBlog: builder.mutation({
      query: (id) => ({
        url: `/admin/blogs/${id}`,
        method: 'DELETE',
      }),
      invalidatesTags: ['Blogs', 'BlogsCount'],
    }),
    getBlogsCount: builder.query({
      query: () => ({
        url: '/admin/blogs/count',
        method: 'GET',
      }),
      providesTags: ['BlogsCount'],
    }),
  }),
});

export const { useCreateBlogMutation, useUpdateBlogMutation, useGetBlogByIdQuery, useGetBlogsQuery, useUploadImageMutation, useDeleteBlogMutation, useGetBlogsCountQuery } = blogApi;