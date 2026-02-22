import React, { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import Loader from '../../../../modules/atoms/loader';
import Tooltip from '../../../../modules/atoms/tooltip';
import { defaultBookingDurationSchema } from '../../../../validations/admin/bookingAndServiceValidation';
import { QuestionMark } from '../../../../components/svgIcons/questionMark';
import {
  useGetPlatformConfigurationQuery,
  useUpdateDefaultBookingDurationMutation,
} from '../../../../store/api/admin/settingApi';

const DefaultBookingDuration = () => {
  const [isSaving, setIsSaving] = useState(false);
  const { data: defaultBookingDuration } = useGetPlatformConfigurationQuery();
  const [updateDefaultBookingDuration, { isLoading: isUpdating }] =
    useUpdateDefaultBookingDurationMutation();
  const {
    register,
    handleSubmit,
    formState: { errors },
    reset,
    setValue,
  } = useForm({
    resolver: yupResolver(defaultBookingDurationSchema),
    defaultValues: {
      from: defaultBookingDuration?.data?.defaultBookingHours?.from || null,
      to: defaultBookingDuration?.data?.defaultBookingHours?.to || null,
      currentTimeZoneId: '',
    },
  });

  useEffect(() => {
    if (defaultBookingDuration?.data?._id) {
      setValue('currentTimeZoneId', defaultBookingDuration.data?._id);
      setValue('from', defaultBookingDuration.data?.defaultBookingHours?.from);
      setValue('to', defaultBookingDuration.data?.defaultBookingHours?.to);
    }
  }, [
    defaultBookingDuration?.data?._id,
    setValue,
    defaultBookingDuration?.data?.defaultBookingHours?.from,
    defaultBookingDuration?.data?.defaultBookingHours?.to,
  ]);

  const onSubmit = async values => {
    console.log(values);
    setIsSaving(true);
    try {
      await updateDefaultBookingDuration(values).unwrap();
    } catch (error) {
      console.error('Error updating default booking duration', error);
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 relative lg:max-w-xl overflow-visible">
      <div>
        <h3 className="text-[22px] font-medium text-black font-outfit mb-2">
          Default Booking Duration
        </h3>
        <div className="absolute top-6 right-6">
          <Tooltip
            content="Set the default booking time range that will be applied to new services. This helps standardize booking durations across your platform."
            position="left"
          >
            <div className="cursor-pointer bg-[#004D4D]/10 w-8 h-8 flex items-center justify-center rounded-full p-1 hover:bg-[#004D4D]/20 transition-colors">
              <QuestionMark className="w-6 h-6 text-[#004D4D]" />
            </div>
          </Tooltip>
        </div>
      </div>

      <form onSubmit={handleSubmit(onSubmit)} className="mt-6 space-y-4">
        <div className="space-y-2">
          <p className="block text-sm font-medium text-[#0a2e2e] mb-1.5">Default Booking Time</p>
          <div className="grid grid-cols-2 gap-4">
            <input type="hidden" {...register('currentTimeZoneId')} />
            <Input
              type="time"
              variant="filled"
              placeholder="08:00"
              size="lg"
              step="60"
              error={!!errors.from}
              errorMessage={errors.from?.message}
              {...register('from')}
            />
            <Input
              type="time"
              variant="filled"
              placeholder="09:00"
              size="lg"
              step="60"
              error={!!errors.to}
              errorMessage={errors.to?.message}
              {...register('to')}
            />
          </div>
        </div>

        <div>
          <Button
            type="submit"
            variant="tertiary"
            size="md"
            className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
            disabled={isSaving}
          >
            {isSaving ? <Loader size={20} color="#ffffff" /> : 'Update'}
          </Button>
        </div>
      </form>
    </div>
  );
};

export default DefaultBookingDuration;
