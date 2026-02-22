import axios from 'axios';

/**
 * Geocode an address string to coordinates using Google Maps Geocoding API
 * You can also use other services like Mapbox, OpenStreetMap Nominatim, etc.
 */
export async function geocodeAddress(address: string): Promise<{ lat: number; lng: number } | null> {
  try {
    const apiKey = process.env.GOOGLE_MAPS_API_KEY;
    
    if (!apiKey) {
      console.warn('GOOGLE_MAPS_API_KEY not configured. Geocoding disabled.');
      return null;
    }

    const url = `https://maps.googleapis.com/maps/api/geocode/json`;
    const response = await axios.get(url, {
      params: {
        address: address,
        key: apiKey
      }
    });

    if (response.data.status === 'OK' && response.data.results.length > 0) {
      const location = response.data.results[0].geometry.location;
      return {
        lat: location.lat,
        lng: location.lng
      };
    }

    console.warn(`Geocoding failed for address: ${address}. Status: ${response.data.status}`);
    return null;
  } catch (error: any) {
    console.error('Geocoding error:', error.message);
    return null;
  }
}

/**
 * Alternative: Using OpenStreetMap Nominatim (Free, no API key required)
 * Rate limited to 1 request per second
 */
export async function geocodeAddressWithNominatim(address: string): Promise<{ lat: number; lng: number } | null> {
  try {
    const url = `https://nominatim.openstreetmap.org/search`;
    const response = await axios.get(url, {
      params: {
        q: address,
        format: 'json',
        limit: 1
      },
      headers: {
        'User-Agent': 'PamperPro-App' // Required by Nominatim
      }
    });

    if (response.data.length > 0) {
      const result = response.data[0];
      return {
        lat: parseFloat(result.lat),
        lng: parseFloat(result.lon)
      };
    }

    console.warn(`Nominatim geocoding failed for address: ${address}`);
    return null;
  } catch (error: any) {
    console.error('Nominatim geocoding error:', error.message);
    return null;
  }
}

/**
 * Convert address string to GeoJSON format for MongoDB
 */
export async function addressToGeoJSON(
  address: string,
  useNominatim = false
): Promise<{ type: 'Point'; coordinates: [number, number]; address: string } | null> {
  const coords = useNominatim 
    ? await geocodeAddressWithNominatim(address)
    : await geocodeAddress(address);

  if (!coords) {
    return null;
  }

  return {
    type: 'Point',
    coordinates: [coords.lng, coords.lat], // MongoDB uses [longitude, latitude]
    address: address
  };
}

/**
 * Calculate distance between two coordinates (in kilometers)
 * Uses Haversine formula
 */
export function calculateDistance(
  lat1: number,
  lon1: number,
  lat2: number,
  lon2: number
): number {
  const R = 6371; // Earth's radius in kilometers
  const dLat = toRadians(lat2 - lat1);
  const dLon = toRadians(lon2 - lon1);

  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(toRadians(lat1)) *
      Math.cos(toRadians(lat2)) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);

  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  const distance = R * c;

  return distance;
}

function toRadians(degrees: number): number {
  return degrees * (Math.PI / 180);
}

