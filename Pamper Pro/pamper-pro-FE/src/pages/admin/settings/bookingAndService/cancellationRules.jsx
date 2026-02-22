import React, { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import Loader from '../../../../modules/atoms/loader';
import { cancellationRulesSchema } from '../../../../validations/admin/bookingAndServiceValidation';
import Tooltip from '../../../../modules/atoms/tooltip';
import { QuestionMark } from '../../../../components/svgIcons/questionMark';
import {
  useGetCancellationRulesQuery,
  useUpdateCancellationRulesMutation,
  useGetPlatformConfigurationQuery,
} from '../../../../store/api/admin/settingApi';

const CancellationRules = () => {
  const [isSaving, setIsSaving] = useState(false);
  const { data: defaultTimeZone } = useGetPlatformConfigurationQuery();
  const [updateCancellationRules, { isLoading: isUpdating }] = useUpdateCancellationRulesMutation();
  const {
    register,
    handleSubmit,
    formState: { errors },
    setValue,
  } = useForm({
    resolver: yupResolver(cancellationRulesSchema),
    defaultValues: {
      cancellationTimeBeforeBooking: defaultTimeZone?.data?.cancellationTimeBeforeBooking || null,
      cancellationFeePercentage: defaultTimeZone?.data?.cancellationFeePercentage || null,
      currentTimeZoneId: '',
    },
  });

  useEffect(() => {
    if (defaultTimeZone?.data?._id) {
      setValue('currentTimeZoneId', defaultTimeZone.data._id);
      setValue('cancellationTimeBeforeBooking', defaultTimeZone.data.cancellationTimeBeforeBooking);
      setValue('cancellationFeePercentage', defaultTimeZone.data.cancellationFeePercentage);
    }
  }, [
    defaultTimeZone?.data?._id,
    setValue,
    defaultTimeZone?.data?.cancellationTimeBeforeBooking,
    defaultTimeZone?.data?.cancellationFeePercentage,
  ]);

  const onSubmit = async values => {
    setIsSaving(true);
    try {
      await updateCancellationRules(values).unwrap();
    } catch (error) {
      console.error('Error updating cancellation rules', error);
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <div className="bg-[#E6EDED] rounded-2xl   relative p-6 lg:max-w-xl overflow-visible">
      <div>
        <h3 className="text-[22px] font-medium text-black font-outfit mb-2">Cancellation Rules</h3>
        <p className="text-sm text-[#595959] font-light font-outfit">
          Give staff access to cancel the booking within the defined time window.
        </p>
        <div className="absolute top-6 right-6">
          <Tooltip
            content="Give staff access to cancel the booking within the defined time window."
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
          <p className="text-sm font-medium text-[#0A2E2E] font-outfit">
            Cancellation Time (hours)
          </p>
          <Input
            type="number"
            variant="filled"
            size="lg"
            placeholder="0"
            step="any"
            error={!!errors.cancellationTimeBeforeBooking}
            errorMessage={errors.cancellationTimeBeforeBooking?.message}
            {...register('cancellationTimeBeforeBooking', { valueAsNumber: true })}
          />
          <p className="text-xs text-[#595959] font-light font-outfit mt-1">
            Allow clients to cancel appointment before hours
          </p>
        </div>
        <div className="space-y-2">
          <Input
            variant="filled"
            label="Cancelation fee deduct of Professional (%)"
            placeholder="0"
            size="lg"
            step="any"
            error={!!errors.cancellationFeePercentage}
            errorMessage={errors.cancellationFeePercentage?.message}
            {...register('cancellationFeePercentage', { valueAsNumber: true })}
            type="number"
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

export default CancellationRules;
