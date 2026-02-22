import React, { useState, useEffect } from 'react';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import {
  useUpdateCommissionPlatformFeeMutation,
  useGetPlatformConfigurationQuery,
} from '../../../../store/api/admin/settingApi';
import Loader from '../../../../modules/atoms/loader';
export default function CommissionPlatformFee() {
  const [commissionPlatformFee, setCommissionPlatformFee] = useState(0);
  const { data: platformFee } = useGetPlatformConfigurationQuery();
  const [updateCommissionPlatformFee, { isLoading }] = useUpdateCommissionPlatformFeeMutation();
  const handleUpdate = async () => {
    await updateCommissionPlatformFee({ platformFee: commissionPlatformFee }).unwrap();
  };
  useEffect(() => {
    if (platformFee?.data?.platformFee) {
      setCommissionPlatformFee(platformFee.data.platformFee);
    }
  }, [platformFee?.data?.platformFee]);

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl max-w-full">
      <h1 className="text-2xl font-medium text-black mb-6 font-outfit">
        Commission / Platform Fee
      </h1>
      <div className="space-y-6">
        <div>
          <label className="block text-sm font-medium text-[#0A2E2E] mb-2 font-outfit">
            Commission Fee (%)
          </label>
          <Input
            type="number"
            placeholder="10"
            variant="filled"
            size="lg"
            value={commissionPlatformFee}
            onChange={e => setCommissionPlatformFee(e.target.value)}
          />
        </div>
        <div className="flex justify-center">
          <Button
            disabled={isLoading}
            variant="tertiary"
            size="lg"
            className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
            onClick={handleUpdate}
          >
            {isLoading ? <Loader size={20} color="#fff" /> : 'Update'}
          </Button>
        </div>
      </div>
    </div>
  );
}
