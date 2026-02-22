/**
 * Opens Google Maps in a new tab with the given coordinates
 * @param {Object|Array|string} coordinates - Coordinates in various formats:
 *   - Object: { lat: number, lng: number } or { latitude: number, longitude: number }
 *   - Array: [latitude, longitude] or [longitude, latitude]
 *   - String: "latitude,longitude"
 * @param {Object} options - Additional options
 * @param {boolean} options.isLatLngOrder - If true, assumes array is [lat, lng], otherwise [lng, lat] (default: true)
 * @returns {void}
 */
import { toast } from 'sonner';
export const openGoogleMaps = (coordinates, options = {}) => {
  const { isLatLngOrder = true } = options;

  if (!coordinates) {
    toast.error('No coordinates provided to openGoogleMaps');
    return;
  }

  let lat, lng;

  try {
    // Handle different coordinate formats
    if (Array.isArray(coordinates)) {
      // Array format: [lat, lng] or [lng, lat]
      if (coordinates.length >= 2) {
        if (isLatLngOrder) {
          [lat, lng] = coordinates;
        } else {
          [lng, lat] = coordinates;
        }
      } else {
        console.warn('Invalid coordinates array format');
        return;
      }
    } else if (typeof coordinates === 'object') {
      // Object format: { lat, lng } or { latitude, longitude }
      lat = coordinates.lat || coordinates.latitude;
      lng = coordinates.lng || coordinates.longitude;
    } else if (typeof coordinates === 'string') {
      // String format: "lat,lng"
      const parts = coordinates.split(',');
      if (parts.length >= 2) {
        lat = parseFloat(parts[0].trim());
        lng = parseFloat(parts[1].trim());
      } else {
        console.warn('Invalid coordinates string format');
        return;
      }
    } else {
      console.warn('Invalid coordinates format');
      return;
    }

    // Validate coordinates
    if (isNaN(lat) || isNaN(lng)) {
      console.warn('Invalid latitude or longitude values');
      return;
    }

    // Open Google Maps in a new tab
    const googleMapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
    window.open(googleMapsUrl, '_blank', 'noopener,noreferrer');
  } catch (error) {
    console.error('Error opening Google Maps:', error);
  }
};

/**
 * Opens Google Maps from client home address coordinates
 * @param {Object} client - Client object with homeAddress.coordinates
 * @returns {void}
 */
export const openClientLocation = client => {
  if (!client) {
    toast.error('No client provided to openClientLocation');
    return;
  }
  const coordinates = client?.bookingLocation?.coordinates;

  if (!coordinates) {
    toast.error('Client does not have homeAddress');
    return;
  }

  openGoogleMaps(coordinates);
};
