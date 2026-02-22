import React, { useState, useEffect } from 'react';
import Toggle from '../../../../modules/atoms/toggle';
import Button from '../../../../modules/atoms/button';
import {
  useUpdateMaintenanceModeMutation,
  useGetMaintenanceModeQuery,
} from '../../../../store/api/admin/settingApi';
import Loader from '../../../../modules/atoms/loader';
export default function MaintenanceModePage() {
  const [publicPlatform, setPublicPlatform] = useState(false);
  const [isClientMaintenanceMode, setisClientMaintenanceMode] = useState(false);
  const [isProfessionalMaintenanceMode, setisProfessionalMaintenanceMode] = useState(false);
  const [updateMaintenanceMode, { isLoading }] = useUpdateMaintenanceModeMutation();
  const { data: maintenanceModeData } = useGetMaintenanceModeQuery();
  useEffect(() => {
    if (maintenanceModeData) {
      setisClientMaintenanceMode(maintenanceModeData?.data?.isClientMaintenanceMode);
      setisProfessionalMaintenanceMode(maintenanceModeData?.data?.isProfessionalMaintenanceMode);
    }
  }, [maintenanceModeData]);
  const handleUpdate = () => {
    updateMaintenanceMode({
      isClientMaintenanceMode: isClientMaintenanceMode ? true : false,
      isProfessionalMaintenanceMode: isProfessionalMaintenanceMode ? true : false,
    });
  };

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl max-w-full">
      <h1 className="text-2xl font-medium text-black mb-6 font-outfit">Maintenance Mode</h1>

      <div className="rounded-2xl">
        {/* <div className="flex items-center justify-between py-4 ">
          <div>
            <h2 className="text-base font-normal text-[#1C1C1C] font-outfit">Public Platform</h2>
            <p className="text-sm font-light text-[#8B8B8B] leading-6  font-outfit">Active Maintenance mode on Public Platform</p>
          </div>
          <Toggle
            checked={publicPlatform}
            onChange={setPublicPlatform}
          />
        </div> */}

        <div className="flex items-center justify-between py-4 ">
          <div>
            <h2 className="text-base font-normal text-[#1C1C1C] font-outfit">Customer Platform</h2>
            <p className="text-sm font-light text-[#8B8B8B] leading-6  font-outfit">
              Active Maintenance mode on Customer Platform
            </p>
          </div>
          <Toggle checked={isClientMaintenanceMode} onChange={setisClientMaintenanceMode} />
        </div>

        <div className="flex items-center justify-between py-4">
          <div>
            <h2 className="text-base font-normal text-[#1C1C1C] font-outfit">
              Professional Platform
            </h2>
            <p className="text-sm font-light text-[#8B8B8B] leading-6  font-outfit">
              Active Maintenance mode on Professional Platform
            </p>
          </div>
          <Toggle
            checked={isProfessionalMaintenanceMode}
            onChange={setisProfessionalMaintenanceMode}
          />
        </div>

        <div className="flex justify-center pt-4">
          <Button
            variant="tertiary"
            size="lg"
            className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
            onClick={handleUpdate}
            disabled={isLoading}
          >
            {isLoading ? <Loader size={20} color="#fff" /> : 'Update'}
          </Button>
        </div>
      </div>
    </div>
  );
}
