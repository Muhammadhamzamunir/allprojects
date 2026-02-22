import { apiSlice } from '../apiSlice';

export const announcementApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getAnnouncements: builder.query({
      query: (audienceRole) => ({
        url: '/admin/announcements',
        params: { audienceRole },
      }),
      providesTags: ['Announcements'],
    }),
    getAnnouncementsCount: builder.query({
      query: () => ({
        url: '/admin/announcements/count',
      }),
      providesTags: ['AnnouncementsCount'],
    }),
    createAnnouncement: builder.mutation({
      query: (announcement) => ({
        url: '/admin/announcements',
        method: 'POST',
        body: announcement,
      }),
      invalidatesTags: ['Announcements'],
    }),
    updateAnnouncement: builder.mutation({
      query: ({ announcementId, ...body }) => ({
        url: `/admin/announcements/${announcementId}`,
        method: 'PUT',
        body,
      }),
      invalidatesTags: ['Announcements'],
    }),
  }),
});
export const { useGetAnnouncementsQuery, useGetAnnouncementsCountQuery, useCreateAnnouncementMutation, useUpdateAnnouncementMutation } = announcementApi;