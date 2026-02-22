import React, { useMemo, useRef, useEffect, useState } from 'react';
import { useForm, Controller } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { useSelector } from 'react-redux';
import Input from '../../../modules/atoms/input';
import Select from '../../../modules/atoms/select';
import Button from '../../../modules/atoms/button';
import { currencyOptions, getCurrencyCode } from '../../../utils/currencyUtils';
import { getCurrencyByCountryCode } from '../../../utils/countryUtils';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { subServiceFormSchema } from '../../../validations/professional/subServiceFormValidation';

export default function AddSubServiceForm({ initialData, onSave, onCancel }) {
  const fileInputRef = useRef(null);
  const [featurePreview, setFeaturePreview] = useState(null);
  const user = useSelector(selectCurrentUser);

  // Helper to get default currency from user's country
  const getDefaultCurrency = () => {
    const countryCode = user?.profile?.country || 'NG';
    return getCurrencyByCountryCode(countryCode);
  };

  const {
    control,
    register,
    handleSubmit,
    setValue,
    watch,
    reset,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(subServiceFormSchema),
    defaultValues: {
      title: '',
      currency: getDefaultCurrency(),
      price: '',
      durationTo: '',
      featureImage: null,
    },
  });

  const durationTo = watch('durationTo');

  // Auto-detect currency from user's country on initial load
  useEffect(() => {
    if (!initialData) {
      const defaultCurrency = getDefaultCurrency();
      setValue('currency', defaultCurrency, { shouldValidate: false });
    }
  }, [user?.profile?.country, setValue]);

  // Reset form when initialData changes
  useEffect(() => {
    if (initialData) {
      // Handle duration: could be number or string like "30" or "30 min"
      let durationValue = '';
      if (typeof initialData.duration === 'number') {
        durationValue = initialData.duration.toString();
      } else if (initialData.duration) {
        // Extract number from string (e.g., "30 min" -> "30")
        durationValue = String(initialData.duration).replace(/[^0-9]/g, '');
      }

      // Convert currency to code if it's a symbol
      const currencyCode = initialData.currency ? getCurrencyCode(initialData.currency) : getDefaultCurrency();

      reset({
        title: initialData.title || '',
        currency: currencyCode,
        price: initialData.price?.toString() || '',
        durationTo: durationValue,
        featureImage: initialData.featureImage || null,
      });

      // Set preview if featureImage is a URL string
      if (initialData.featureImage && typeof initialData.featureImage === 'string') {
        setFeaturePreview(initialData.featureImage);
      } else if (initialData.featureImage instanceof File) {
        setFeaturePreview(URL.createObjectURL(initialData.featureImage));
      } else {
        setFeaturePreview(null);
      }
    } else {
      const defaultCurrency = getDefaultCurrency();
      reset({
        title: '',
        currency: defaultCurrency,
        price: '',
        durationTo: '',
        featureImage: null,
      });
      setFeaturePreview(null);
    }
  }, [initialData, reset]);

  const handleImageChange = e => {
    const file = e.target.files?.[0];
    if (!file) return;
    setValue('featureImage', file, { shouldValidate: true });
    setFeaturePreview(URL.createObjectURL(file));
  };

  const onSubmit = data => {
    // Convert currency to code if it's a symbol
    const currencyCode = data.currency ? getCurrencyCode(data.currency) : getDefaultCurrency();
    onSave?.({
      title: data.title.trim(),
      currency: currencyCode,
      price: Number(data.price),
      duration: Number(durationTo) || 0,
      featureImage: data.featureImage,
    });
  };

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 space-y-6 w-full">
      <div className="flex items-center gap-6">
        <div
          className="w-[76px] h-[76px] rounded-[10px] bg-[#D9D9D9] flex items-center justify-center cursor-pointer"
          onClick={() => fileInputRef.current?.click()}
        >
          {featurePreview ? (
            <img
              src={featurePreview}
              alt="Subservice"
              className="w-full h-full object-cover rounded-[10px]"
            />
          ) : (
            <div className="w-10 h-10 bg-[#004D4D] text-white rounded-full flex items-center justify-center text-2xl">
              +
            </div>
          )}
          <input
            ref={fileInputRef}
            type="file"
            accept="image/*"
            className="hidden"
            onChange={handleImageChange}
          />
        </div>
        <div className="text-[#001B1B] text-[15px] font-medium">Add Feature Image</div>
      </div>

      <div className="space-y-6">
        <div className="space-y-3">
          <Input
            label="Subservice Title"
            placeholder="Hair Compounding"
            variant="filled"
            size="lg"
            error={!!errors.title}
            errorMessage={errors.title?.message}
            {...register('title')}
          />
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <Controller
            control={control}
            name="currency"
            render={({ field }) => (
              <Select
                label="Currency"
                variant="filled"
                size="lg"
                options={currencyOptions}
                disabled={true}
                value={field.value}
                onChange={field.onChange}
                error={!!errors.currency}
                errorMessage={errors.currency?.message}
              />
            )}
          />
          <Input
            label="Price"
            placeholder="400"
            variant="filled"
            size="lg"
            type="number"
            error={!!errors.price}
            errorMessage={errors.price?.message}
            {...register('price')}
          />
          <Input
            label="Time Duration (minutes)"
            placeholder="20"
            variant="filled"
            size="lg"
            type="number"
            error={!!errors.durationTo}
            errorMessage={errors.durationTo?.message}
            {...register('durationTo')}
          />
        </div>

        <div className="flex gap-3">
          <Button
            variant="secondary"
            size="sm"
            type="button"
            className="px-8 py-3! rounded-lg!"
            onClick={handleSubmit(onSubmit)}
          >
            Save
          </Button>
          <Button
            variant="light"
            size="sm"
            type="button"
            className="px-8 py-3! rounded-lg!"
            onClick={onCancel}
          >
            Cancel
          </Button>
        </div>
      </div>
    </div>
  );
}
