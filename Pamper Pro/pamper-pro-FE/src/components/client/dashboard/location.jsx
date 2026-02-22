import React, { useState, useEffect, useCallback } from 'react';
import { Menu } from '@mui/material';
import { useDispatch, useSelector } from 'react-redux';
import {
  useLazyGetIPAddressQuery,
  useLazyGetLocationFromIPQuery,
  useLazyReverseGeocodeQuery,
} from '../../../store/api/client/locationApi';
import { setCurrentLocation, selectCurrentLocation } from '../../../store/slices/locationSlice';
import LocationIcon from '../../svgIcons/location';
import LocationInput from '../../../modules/atoms/locationInput';
import Button from '../../../modules/atoms/button';

export default function Location({ onLocationChange, onViewMap }) {
  const dispatch = useDispatch();
  const currentLocation = useSelector(selectCurrentLocation);
  const [anchorEl, setAnchorEl] = useState(null);
  const isOpen = Boolean(anchorEl);

  const [getIPAddress, { isLoading: isLoadingIPAddress }] = useLazyGetIPAddressQuery();
  const [getLocationFromIP, { isLoading: isLoadingLocationFromIP }] = useLazyGetLocationFromIPQuery();
  const [reverseGeocode, { isLoading: isLoadingReverseGeocode }] = useLazyReverseGeocodeQuery();
  const [isLocating, setIsLocating] = useState(false);

  const handleGetLocationFromIP = useCallback(async () => {
    try {
      const { data: ipData } = await getIPAddress();
      const userIP = ipData?.ip;

      if (!userIP) {
        dispatch(setCurrentLocation(null));
        return;
      }

      const { data: locationData } = await getLocationFromIP(userIP);

      if (locationData) {
        const formattedAddress = [locationData.city, locationData.postal || locationData.zip, locationData.region || locationData.regionName, locationData.country_name || locationData.country].filter(Boolean).join(', ') || 'Location found';
        const lat = locationData.latitude || locationData.lat;
        const lng = locationData.longitude || locationData.lon;

        dispatch(setCurrentLocation({
          coordinates: [lat, lng],
          address: formattedAddress,
        }));
        return;
      }
    } catch (error) {
      console.error('Error getting location from IP:', error);
      dispatch(setCurrentLocation(null));
    }
  }, [dispatch, getIPAddress, getLocationFromIP]);

  const handleLocateMe = useCallback(async () => {
    setIsLocating(true);
    
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        async position => {
          const { latitude, longitude } = position.coords;
          try {
            const { data, error } = await reverseGeocode({ lat: latitude, lng: longitude });

            if (error) {
              handleGetLocationFromIP();
              setIsLocating(false);
              return;
            }

            if (data?.address) {
              const address = data.address;
              const formattedAddress = [address.road, address.suburb || address.neighbourhood, address.postcode, address.city || address.town || address.village, address.state, address.country].filter(Boolean).join(', ') || data.display_name || 'Location found';
              
              dispatch(setCurrentLocation({
                coordinates: [latitude, longitude],
                address: formattedAddress,
              }));
              setIsLocating(false);
              handleMenuClose();
            } else {
              handleGetLocationFromIP();
              setIsLocating(false);
            }

          } catch (error) {
            handleGetLocationFromIP();
            setIsLocating(false);
          }
        },
        () => {
          handleGetLocationFromIP();
          setIsLocating(false);
        },
        {
          enableHighAccuracy: true,
          timeout: 10000,
          maximumAge: 0,
        }
      );
    } else {
      handleGetLocationFromIP();
      setIsLocating(false);
    }
  }, [reverseGeocode, dispatch, handleGetLocationFromIP]);

  useEffect(() => {
    if (currentLocation) return;

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        async position => {
          const { latitude, longitude } = position.coords;
          try {
            const { data, error } = await reverseGeocode({ lat: latitude, lng: longitude });

            if (error) {
              handleGetLocationFromIP();
              return;
            }

            if (data?.address) {
              const address = data.address;
              const formattedAddress = [address.road, address.suburb || address.neighbourhood, address.postcode, address.city || address.town || address.village, address.state, address.country].filter(Boolean).join(', ') || data.display_name || 'Location found';
              
              dispatch(setCurrentLocation({
                coordinates: [latitude, longitude],
                address: formattedAddress,
              }));
            } 

          } catch (error) {
            handleGetLocationFromIP();
          }
        },
        () => handleGetLocationFromIP(),
        {
          enableHighAccuracy: true,
          timeout: 10000,
          maximumAge: 0,
        }
      );
    } else {
      handleGetLocationFromIP();
    }
  }, [reverseGeocode, currentLocation, dispatch, handleGetLocationFromIP]);


  const handleMenuOpen = event => {
    setAnchorEl(event.currentTarget);
  };

  const handleMenuClose = () => {
    setAnchorEl(null);
  };

  const handleLocationSelect = (event) => {
    const selectedLocation = event.target.value;
    if (selectedLocation && selectedLocation.coordinates && selectedLocation.address) {
      // LocationInput returns coordinates as [lng, lat], but Redux expects [lat, lng]
      const [lng, lat] = selectedLocation.coordinates;
      const locationData = {
        coordinates: [lat, lng],
        address: selectedLocation.address,
      };
      
      dispatch(setCurrentLocation(locationData));
      handleMenuClose();
      if (onLocationChange) {
        onLocationChange(locationData);
      }
    }
  };



  return (
    <>
      <button
        onClick={handleMenuOpen}
        className="backdrop-blur-[31.2px] cursor-pointer bg-[rgba(28,28,28,0.05)] flex items-center gap-[10px] px-[12px] py-[12px] rounded-[100px] hover:bg-[rgba(28,28,28,0.1)] transition-colors lg:border-0 border border-[#D2D2D2]"
        aria-label="Location menu"
      >
        <LocationIcon className="w-[20px] h-[20px]" />
        <p className="font-outfit font-normal text-[15px] text-[#1c1c1c] whitespace-nowrap lg:block hidden">
          {isLoadingIPAddress || isLoadingLocationFromIP || isLoadingReverseGeocode ? 'Getting location...' : (currentLocation?.address || 'Location not available')}
        </p>
      </button>

      <Menu
        anchorEl={anchorEl}
        open={isOpen}
        onClose={handleMenuClose}
        anchorOrigin={{ vertical: 'bottom', horizontal: 'center' }}
        transformOrigin={{ vertical: 'top', horizontal: 'center' }}
        PaperProps={{
          sx: {
            bgcolor: '#fafafa',
            borderRadius: '28px',
            boxShadow: '0px 0px 10.3px 0px rgba(0,0,0,0.1)',
            width: '586px',
            maxWidth: 'calc(100vw - 32px)',
            padding: '19px',
            mt: 1,
          },
        }}
      >
        <div style={{ marginBottom: '16px' }}>
          <LocationInput
            value={currentLocation ? { address: currentLocation.address } : null}
            onChange={handleLocationSelect}
            placeholder="Search for location..."
            className="text-[15px] font-outfit font-normal text-[#a4a4a4] bg-white!"
            label=""
          />
        </div>

        <div className="mt-2 flex flex-col gap-2">
          <Button
            variant="tertiary"
            className="mt-0 h-auto py-3 px-5 rounded-[10px] text-[15px]"
            onClick={handleLocateMe}
            disabled={isLocating || isLoadingIPAddress || isLoadingLocationFromIP || isLoadingReverseGeocode}
          >
            {isLocating || isLoadingIPAddress || isLoadingLocationFromIP || isLoadingReverseGeocode ? 'Locating...' : 'Locate Me'}
          </Button>
          {/* <Button
            variant="outline"
            className="mt-0 h-auto py-2.5! px-5 rounded-[10px] text-[15px]"
            onClick={onViewMap}
          >
            View Map
          </Button> */}
        </div>
      </Menu>
    </>
  );
}
