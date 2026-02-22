import React, { useState, useEffect, useRef } from 'react';
import { OpenStreetMapProvider } from 'leaflet-geosearch';
import Input from './input';
import Location from '../../components/svgIcons/location';

const LocationInput = ({
  value,
  onChange,
  placeholder = 'Enter address',
  label = 'Address',
  error = false,
  errorMessage = '',
  disabled = false,
  className = '',
  ...props
}) => {
  const [inputValue, setInputValue] = useState(value?.address || '');
  const [suggestions, setSuggestions] = useState([]);
  const [showSuggestions, setShowSuggestions] = useState(false);
  const [isSearching, setIsSearching] = useState(false);

  const searchTimeoutRef = useRef(null);
  const suggestionsRef = useRef(null);
  const inputRef = useRef(null);

  // OSM Provider (NO GOOGLE KEY)
  const providerRef = useRef(
    new OpenStreetMapProvider({
      params: {
        addressdetails: 1,
        email: 'bizdev@redpanda.network', // 🔴 required by OSM in production
      },
    })
  );

  // Sync external value
  useEffect(() => {
    if (value?.address && value.address !== inputValue) {
      setInputValue(value.address);
    }
  }, [value]);

  // Close dropdown on outside click
  useEffect(() => {
    const handleClickOutside = e => {
      if (
        suggestionsRef.current &&
        !suggestionsRef.current.contains(e.target) &&
        inputRef.current &&
        !inputRef.current.contains(e.target)
      ) {
        setShowSuggestions(false);
      }
    };

    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const searchAddresses = async query => {
    if (!query || query.trim().length < 3) {
      setSuggestions([]);
      setShowSuggestions(false);
      return;
    }

    setIsSearching(true);

    try {
      const results = await providerRef.current.search({ query });

      const formatted = results.map(item => ({
        label: item.label,
        lat: item.y,
        lng: item.x,
      }));

      setSuggestions(formatted);
      setShowSuggestions(true);
    } catch (err) {
      console.error('Address search error:', err);
      setSuggestions([]);
    } finally {
      setIsSearching(false);
    }
  };

  const handleInputChange = e => {
    const value = e.target.value;
    setInputValue(value);

    if (searchTimeoutRef.current) {
      clearTimeout(searchTimeoutRef.current);
    }

    searchTimeoutRef.current = setTimeout(() => {
      searchAddresses(value);
    }, 300);
  };

  const handleSelectSuggestion = item => {
    const formattedValue = {
      type: 'Point',
      coordinates: [item.lng, item.lat], 
      address: item.label,
    };

    setInputValue(item.label);
    setSuggestions([]);
    setShowSuggestions(false);

    onChange?.({
      target: {
        value: formattedValue,
      },
    });
  };

  return (
    <div className="relative w-full" style={{ zIndex: 1 }}>
      <div ref={inputRef}>
        <Input
          variant="outline"
          size="lg"
          type="text"
          value={inputValue}
          onChange={handleInputChange}
          onFocus={() => suggestions.length && setShowSuggestions(true)}
          placeholder={placeholder}
          label={label}
          error={error}
          errorMessage={errorMessage}
          disabled={disabled}
          leftIcon={<Location className="w-5 h-5 text-gray-400" />}
          className={className}
          {...props}
        />
      </div>

      {showSuggestions && (
        <div
          ref={suggestionsRef}
          className="absolute w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-xl max-h-60 overflow-y-scroll"
          style={{
            position: 'absolute',
            top: '100%',
            left: 0,
            right: 0,
            zIndex: 9999,
          }}
        >
          {isSearching && (
            <div className="px-4 py-2 text-sm text-gray-500">
              Searching...
            </div>
          )}

          {!isSearching && suggestions.length === 0 && (
            <div className="px-4 py-2 text-sm text-gray-500">
              No results found
            </div>
          )}

          {suggestions.map((item, index) => (
            <button
              key={index}
              type="button"
              onClick={() => handleSelectSuggestion(item)}
              className="w-full px-4 py-3 text-left hover:bg-gray-100 border-b border-gray-100 last:border-b-0 transition-colors"
            >
              <div className="flex gap-2 items-center">
                <Location className="w-4 h-4 text-gray-400 shrink-0" />
                <span className="text-sm text-gray-900 font-outfit">
                  {item.label}
                </span>
              </div>
            </button>
          ))}
        </div>
      )}
    </div>
  );
};

export default LocationInput;
