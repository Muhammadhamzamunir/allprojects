import React, { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import Loader from '../../../../modules/atoms/loader';
import { reschedulePolicySchema } from '../../../../validations/admin/bookingAndServiceValidation';
import Tooltip from '../../../../modules/atoms/tooltip';
import { QuestionMark } from '../../../../components/svgIcons/questionMark';
import {
  useGetPlatformConfigurationQuery,
  useGetReschedulePolicyQuery,
  useUpdateReschedulePolicyMutation,
} from '../../../../store/api/admin/settingApi';

const ReschedulePolicy = () => {
  const [isSaving, setIsSaving] = useState(false);
  const { data: defaultTimeZone } = useGetPlatformConfigurationQuery();
  const [updateReschedulePolicy] = useUpdateReschedulePolicyMutation();

  const {
    register,
    handleSubmit,
    formState: { errors },
    setValue,
  } = useForm({
    resolver: yupResolver(reschedulePolicySchema),
    defaultValues: {
      rescheduleTimeBeforeBooking: defaultTimeZone?.data?.rescheduleTimeBeforeBooking || '',
      currentTimeZoneId: '',
    },
  });

  useEffect(() => {
    if (defaultTimeZone?.data?._id) {
      setValue('currentTimeZoneId', defaultTimeZone.data._id);
      setValue('rescheduleTimeBeforeBooking', defaultTimeZone.data.rescheduleTimeBeforeBooking);
    }
  }, [defaultTimeZone?.data?._id, setValue, defaultTimeZone?.data?.rescheduleTimeBeforeBooking]);

  const onSubmit = async values => {
    setIsSaving(true);
    try {
      await updateReschedulePolicy(values).unwrap();
    } catch (error) {
      console.error('Error updating reschedule policy', error);
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl relative overflow-visible">
      <div>
        <h3 className="text-[22px] font-medium text-black font-outfit mb-2">Reschedule Policy</h3>
        <p className="text-sm text-[#595959] font-light font-outfit">
          Reschedule time defines how many hours before the appointment clients can reschedule.
        </p>
        <div className="absolute top-6 right-6">
          <Tooltip
            content="Reschedule time defines how many hours before the appointment clients can reschedule."
            position="left"
          >
            <div className="cursor-pointer bg-[#004D4D]/10 w-8 h-8 flex items-center justify-center rounded-full p-1 hover:bg-[#004D4D]/20 transition-colors">
              <QuestionMark className="w-6 h-6 text-[#004D4D]" />
            </div>
          </Tooltip>
        </div>
      </div>

      <form onSubmit={handleSubmit(onSubmit)} className="mt-6 space-y-4">
        <input type="hidden" {...register('currentTimeZoneId')} />
        <div className="space-y-2">
          <Input
            variant="filled"
            type="number"
            size="lg"
            label="Reschedule Time (hours)"
            placeholder="0"
            step="any"
            error={!!errors.rescheduleTimeBeforeBooking}
            errorMessage={errors.rescheduleTimeBeforeBooking?.message}
            {...register('rescheduleTimeBeforeBooking', { valueAsNumber: true })}
          />
        </div>

        <div className="pt-2">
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

export default ReschedulePolicy;
