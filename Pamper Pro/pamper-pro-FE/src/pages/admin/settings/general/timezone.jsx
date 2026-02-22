import React, { useState, useMemo, useEffect } from 'react';
import { DateTime } from 'luxon';
import Select from '../../../../modules/atoms/select';
import Button from '../../../../modules/atoms/button';
import {
  useUpdateDefaultTimeZoneMutation,
  useGetPlatformConfigurationQuery,
} from '../../../../store/api/admin/settingApi';
import Loader from '../../../../modules/atoms/loader';

// Fallback timezones in case Intl.supportedValuesOf is not available
const FALLBACK_TIMEZONES = [];

export default function Timezone() {
  const [selectedTimezone, setSelectedTimezone] = useState('');
  const [updateTimezone, { isLoading }] = useUpdateDefaultTimeZoneMutation();
  const { data: defaultTimeZone } = useGetPlatformConfigurationQuery();

  const getTimezones = () => {
    try {
      if (typeof Intl !== 'undefined' && Intl.supportedValuesOf) {
        return Intl.supportedValuesOf('timeZone');
      }
      return FALLBACK_TIMEZONES;
    } catch (e) {
      console.warn('Intl.supportedValuesOf not supported, using fallback timezones', e);
      return FALLBACK_TIMEZONES;
    }
  };

  // Format timezones with Luxon
  const timezoneOptions = useMemo(() => {
    const timezones = getTimezones();
    return timezones
      .map(tz => {
        try {
          const dt = DateTime.now().setZone(tz);
          const offset = dt.toFormat('ZZZZ');
          const name = tz.replace(/_/g, ' ');
          return {
            label: `${name} (${offset})`,
            value: tz,
          };
        } catch (e) {
          // If timezone is invalid, return a simple label
          return {
            label: tz.replace(/_/g, ' '),
            value: tz,
          };
        }
      })
      .sort((a, b) => {
        // Sort by offset first, then by name
        try {
          const dtA = DateTime.now().setZone(a.value);
          const dtB = DateTime.now().setZone(b.value);
          const offsetA = dtA.offset;
          const offsetB = dtB.offset;
          if (offsetA !== offsetB) {
            return offsetA - offsetB;
          }
          return a.label.localeCompare(b.label);
        } catch (e) {
          return a.label.localeCompare(b.label);
        }
      });
  }, []);
  useEffect(() => {
    if (defaultTimeZone) {
      setSelectedTimezone(defaultTimeZone?.data?.timezone || '');
    }
  }, [defaultTimeZone]);

  const handleUpdate = () => {
    if (selectedTimezone) {
      updateTimezone({ timezone: selectedTimezone });
    }
  };

  return (
    <div className="h-[calc(100vh-190px)]">
      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-2xl ">
        <h1 className="text-2xl font-medium text-black mb-6">Timezone</h1>
        <div className="space-y-6">
          <div>
            <h2 className="text-lg font-medium text-[#0A2E2E] mb-2">Server Timezone</h2>
            <p className="text-[#6F6F6F] text-sm mb-6">
              Select your preferred timezone. The server will use this timezone for all operations.
            </p>
          </div>
          <div>
            <Select
              label="Select Timezone"
              options={timezoneOptions}
              value={selectedTimezone}
              onChange={setSelectedTimezone}
              placeholder="Select a timezone..."
              variant="outline"
              size="lg"
            />
          </div>
          <div className="flex justify-center">
            <Button
              variant="tertiary"
              size="lg"
              className="w-full"
              onClick={handleUpdate}
              disabled={isLoading}
            >
              {isLoading ? <Loader /> : 'Update'}
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
