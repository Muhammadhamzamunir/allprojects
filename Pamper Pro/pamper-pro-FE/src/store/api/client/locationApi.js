import { apiSlice } from '../apiSlice';

export const clientLocationApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getIPAddress: builder.query({
      queryFn: async () => {
        try {
          const response = await fetch('https://api.ipify.org?format=json');
          const data = await response.json();
          return { data };
        } catch (error) {
          return { error: { status: 'FETCH_ERROR', error: error.message } };
        }
      },
    }),
    getLocationFromIP: builder.query({
      queryFn: async (ip) => {
        try {
          let response = await fetch(`http://ip-api.com/json/${ip}?fields=status,message,country,regionName,city,zip,lat,lon`);
          let data = await response.json();
          
          if (data.status === 'success') {
            return {
              data: {
                city: data.city,
                postal: data.zip,
                region: data.regionName,
                country_name: data.country,
                latitude: data.lat,
                longitude: data.lon,
              },
            };
          }
                    
          return { error: { status: 'FETCH_ERROR', error: 'Failed to get location' } };
        } catch (error) {
          return { error: { status: 'FETCH_ERROR', error: error.message } };
        }
      },
    }),
    reverseGeocode: builder.query({
      queryFn: async ({ lat, lng }) => {
        try {
          // Try backend endpoint first if available
          const envBaseUrl =
            (typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.VITE_API_BASE_URL) ||
            '';
          
          // Try backend endpoint for reverse geocoding
        //   if (envBaseUrl) {
        //     try {
        //       const backendResponse = await fetch(
        //         `${envBaseUrl}/client/reverse-geocode?lat=${lat}&lon=${lng}`,
        //         {
        //           method: 'GET',
        //           credentials: 'include',
        //           headers: {
        //             'Content-Type': 'application/json',
        //           },
        //         }
        //       );
              
        //       if (backendResponse.ok) {
        //         const backendData = await backendResponse.json();
        //         return { data: backendData.data || backendData };
        //       }
        //     } catch (backendError) {
        //       console.log('Backend reverse geocode not available, using fallback');
        //     }
        //   }
          
          // Fallback: Use Nominatim directly (may have CORS issues)
          const response = await fetch(
            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&email=bizdev@redpanda.network`,
            {
              headers: {
                'User-Agent': 'PamperPro/1.0',
              },
            }
          );
          
          if (!response.ok) {
            // If 403 or other error, return error to trigger fallback
            return { error: { status: response.status, error: 'Reverse geocoding failed' } };
          }
          
          const data = await response.json();
          return { data };
        } catch (error) {
          return { error: { status: 'FETCH_ERROR', error: error.message } };
        }
      },
    }),
  }),
});

export const {
  useGetIPAddressQuery,
  useLazyGetIPAddressQuery,
  useGetLocationFromIPQuery,
  useLazyGetLocationFromIPQuery,
  useReverseGeocodeQuery,
  useLazyReverseGeocodeQuery,
} = clientLocationApi;

