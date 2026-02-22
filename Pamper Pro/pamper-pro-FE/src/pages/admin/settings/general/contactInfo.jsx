import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import { useForm } from 'react-hook-form';
import Loader from '../../../../modules/atoms/loader';
import {
  useGetPlatformConfigurationQuery,
  useUpdateContactInfoMutation,
} from '../../../../store/api/admin/settingApi';
import { useEffect } from 'react';
export default function ContactInfo() {
  const { data: contactInfo } = useGetPlatformConfigurationQuery();
  const [updateContactInfo, { isLoading: isUpdatingContactInfo }] = useUpdateContactInfoMutation();
  const onSubmit = async data => {
    await updateContactInfo(data);
  };
  const {
    register,
    handleSubmit,
    formState: { errors },
    setValue,
  } = useForm();
  useEffect(() => {
    if (contactInfo?.data) {
      setValue('email', contactInfo.data.email);
      setValue('phone', contactInfo.data.phone);
    }
  }, [contactInfo]);
  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 max-w-4xl">
      <h1 className="text-2xl font-medium text-black mb-6">Contact Info</h1>
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
        <div>
          <label className="block text-sm font-medium text-[#0A2E2E] mb-2">Email Address</label>
          <Input
            type="email"
            placeholder="Enter email address"
            variant="filled"
            size="lg"
            {...register('email')}
          />
        </div>
        <div>
          <label className="block text-sm font-medium text-[#0A2E2E] mb-2">Phone Number</label>
          <Input
            type="tel"
            placeholder="Enter phone number"
            variant="filled"
            size="lg"
            {...register('phone')}
          />
        </div>
        <div className="flex justify-center pt-4">
          <Button
            disabled={isUpdatingContactInfo}
            type="submit"
            variant="tertiary"
            size="lg"
            className="w-full"
          >
            {isUpdatingContactInfo ? <Loader /> : 'Update'}
          </Button>
        </div>
      </form>
    </div>
  );
}
