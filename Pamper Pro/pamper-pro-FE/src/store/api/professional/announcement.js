import { apiSlice } from '../apiSlice';

export const announcementApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getAnnouncement: builder.query({
      query: () => '/professional/announcements'
    }),
  }),
});
export const { useGetAnnouncementQuery } = announcementApi;