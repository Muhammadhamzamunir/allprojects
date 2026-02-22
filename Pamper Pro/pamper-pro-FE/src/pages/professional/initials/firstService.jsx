import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useForm, Controller } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../modules/atoms/input';
import Select from '../../../modules/atoms/select';
import Textarea from '../../../modules/atoms/textarea';
import Button from '../../../modules/atoms/button';
import Modal from '../../../modules/atoms/modal';
import { addServiceSchema } from '../../../validations/professional/addServiceValidation';
import {
  useGetCategoriesQuery,
  useCreateCategoryMutation,
} from '../../../store/api/professional/categoryApi';
import {
  useCreateServiceMutation,
  useUpdateServiceMutation,
} from '../../../store/api/professional/servicesApi';
import Loader from '../../../modules/atoms/loader';
import { toast } from 'sonner';
import { useSelector } from 'react-redux';
import { selectFirstService } from '../../../store/slices/professionalProfileSlice';
import { useLazyGetProfessionalDetailsQuery } from '../../../store/api/professional/professionalApi';
import { setProfessionalProfile } from '../../../store/slices/professionalProfileSlice';
import { useDispatch } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { getCurrencyByCountryCode } from '../../../utils/countryUtils';
import { currencyOptions } from '../../../utils/currencyUtils';

export default function FirstService() {
  const navigate = useNavigate();
  const dispatch = useDispatch();
  const user = useSelector(selectCurrentUser);
  const firstService = useSelector(selectFirstService);
  const { data: categoriesResponse } = useGetCategoriesQuery();
  const [createCategory, { isLoading: isCreatingCategory }] = useCreateCategoryMutation();
  const [isCategoryModalOpen, setIsCategoryModalOpen] = useState(false);
  const [newCategoryName, setNewCategoryName] = useState('');
  const [newCategoryError, setNewCategoryError] = useState('');
  const [createService, { isLoading: isCreatingService }] = useCreateServiceMutation();
  const [updateService, { isLoading: isUpdatingService }] = useUpdateServiceMutation();
  const [getProfessionalDetails] = useLazyGetProfessionalDetailsQuery();

  const getCountryCode = () => user?.profile?.country || 'US';
  const getDefaultCurrency = () => getCurrencyByCountryCode(getCountryCode());
  const defaultCurrency = getDefaultCurrency();

  const {
    register,
    handleSubmit,
    setValue,
    watch,
    control,
    formState: { errors, isSubmitting },
  } = useForm({
    resolver: yupResolver(addServiceSchema),
    defaultValues: {
      id: '',
      title: '',
      category: '',
      price: '',
      duration: '',
      description: '',
      currency: defaultCurrency,
      subServices: [],
    },
  });


  useEffect(() => {
    if (firstService) {
      setValue('id', firstService._id || '', { shouldValidate: false });
      setValue('category', firstService.category ? String(firstService.category) : '', { shouldValidate: false });
      setValue('title', firstService.title ? String(firstService.title) : '', { shouldValidate: false });
      setValue('price', firstService.price ?? '', { shouldValidate: false });
      setValue('duration', firstService.duration ?? '', { shouldValidate: false });
      setValue('description', firstService.description ? String(firstService.description) : '', { shouldValidate: false });
      setValue('currency', firstService.currency || defaultCurrency, { shouldValidate: false });
      setValue('subServices', Array.isArray(firstService.subServices) ? firstService.subServices : [], { shouldValidate: false });
    } else {
      setValue('currency', defaultCurrency, { shouldValidate: false });
    }
  }, [firstService, setValue, defaultCurrency]);

  const handleCreateCategory = async () => {
    if (!newCategoryName.trim()) {
      setNewCategoryError('Name is required');
      return;
    }
    setNewCategoryError('');
    try {
      const result = await createCategory({ name: newCategoryName.trim() }).unwrap();
      setIsCategoryModalOpen(false);
      setNewCategoryName('');
      if (result?.data?._id) {
        setValue('category', result.data._id, { shouldValidate: true });
      }
    } catch (error) {
      console.error('Failed to create category', error);
    }
  };

  const onSubmit = async data => {
    try {
      let result;
      if (data.id) {
        result = await updateService({ _id: data.id, ...data }).unwrap();
      } else {
        result = await createService(data).unwrap();
      }
      toast.success(result?.message || 'Service created');
      const professionalDetails = await getProfessionalDetails().unwrap();
      dispatch(setProfessionalProfile(professionalDetails?.data || {}));
      navigate('/professional');
    } catch (error) {
      console.error('Failed to save service', error);
    }
  };

  return (
    <div className=" bg-white flex items-center justify-center">
      <div className="w-full max-w-[651px]">
        <div className="bg-[#E6EDED] rounded-[28px] p-6 relative">
          {/* Header */}
          <div className="mb-8">
            <h1 className="text-[32px] font-medium text-[#202224] font-outfit tracking-[-1px] mb-4">
              {watch('id') ? 'Edit' : 'Add'} your First Service
            </h1>
            <p className="text-[16px] font-normal text-black font-outfit leading-[27.923px] tracking-[-0.32px]">
              {watch('id') ? 'Edit' : 'Add'} your First Service
            </p>
          </div>

          {/* Form Fields */}
          <form onSubmit={handleSubmit(onSubmit)} className="flex flex-col gap-10">
            <div className="flex flex-col gap-5">
              {/* Category */}
              <div className="flex items-center justify-between gap-4">
                <div className="flex-1 relative">
                  <button
                    type="button"
                    onClick={() => setIsCategoryModalOpen(true)}
                    className="text-sm font-normal underline absolute top-0 right-0 text-[#004D4D] hover:underline whitespace-nowrap cursor-pointer"
                  >
                    + Category
                  </button>
                  <Select
                    label="Category"
                    placeholder="Select category"
                    options={(categoriesResponse?.data || []).map(cat => ({
                      label: cat.name,
                      value: cat._id,
                    }))}
                    value={watch('category')}
                    onChange={value => setValue('category', value, { shouldValidate: true })}
                    error={!!errors.category}
                    errorMessage={errors.category?.message}
                    variant="filled"
                    size="lg"
                  />
                </div>
              </div>

              {/* Title */}
              <div>
                <Input
                  label="Title"
                  placeholder="Enter Title"
                  error={!!errors.title}
                  errorMessage={errors.title?.message}
                  variant="filled"
                  size="lg"
                  {...register('title')}
                />
              </div>

              {/* Price and Time Duration */}
              <div className="flex flex-col sm:flex-row gap-5">

                <div className="flex-1">
                  <Controller
                    control={control}
                    name="currency"
                    render={({ field }) => (
                      <Select
                        label="Currency"
                        variant="filled"
                        size="lg"
                        options={currencyOptions}
                        value={field.value}
                        onChange={field.onChange}
                        error={!!errors.currency}
                        errorMessage={errors.currency?.message}
                        disabled={true}
                      />
                    )}
                  />
                </div>
                <div className="flex-1">
                  <Input
                    label="Price"
                    type="number"
                    placeholder="Type Price"
                    error={!!errors.price}
                    errorMessage={errors.price?.message}
                    variant="filled"
                    size="lg"
                    {...register('price')}
                  />
                </div>

              </div>
              <div>
                <div className="flex-1">
                  <Input
                    label="Duration (minutes)"
                    type="number"
                    placeholder="20"
                    error={!!errors.duration}
                    errorMessage={errors.duration?.message}
                    variant="filled"
                    size="lg"
                    {...register('duration')}
                  />
                </div>
              </div>
              {/* Description */}
              <div>
                <Textarea
                  label="Description"
                  placeholder="Type Description"
                  error={!!errors.description}
                  errorMessage={errors.description?.message}
                  variant="filled"
                  size="lg"
                  rows={4}
                  {...register('description')}
                />
              </div>
            </div>

            <div className="flex items-center justify-between gap-4">
              <Button
                variant="outline"
                size="xxl"
                type="button"
                className="w-full mt-8! "
                onClick={() => navigate('/professional')}
              >
                Cancel
              </Button>
              <Button
                type="submit"
                variant="tertiary"
                disabled={isCreatingService || isUpdatingService}
                onClick={handleSubmit(onSubmit)}
                className="w-full "
              >
                {isCreatingService || isUpdatingService ? (
                  <Loader size={18} color="#ffffff" />
                ) : (
                  <span>{watch('id') ? 'Update' : 'Save'} Service</span>
                )}
              </Button>
            </div>
          </form>

          <Modal
            title="Add Category"
            open={isCategoryModalOpen}
            onClose={() => setIsCategoryModalOpen(false)}
          >
            <div className="">
              <Input
                label="Category Name"
                placeholder="Enter category name"
                value={newCategoryName}
                onChange={e => setNewCategoryName(e.target.value)}
                variant="outline"
                size="lg"
                error={!!newCategoryError}
                errorMessage={newCategoryError}
              />
              <div className="flex items-center justify-between gap-3 mt-4">
                <Button
                  variant="outline"
                  size="xxl"
                  type="button"
                  className="w-full mt-8 "
                  onClick={() => setIsCategoryModalOpen(false)}
                >
                  Cancel
                </Button>
                <Button
                  variant="tertiary"
                  size="xxl"
                  type="button"
                  onClick={handleCreateCategory}
                  disabled={isCreatingCategory}
                  className="w-full! "
                >
                  {isCreatingCategory ? <Loader size={18} color="#ffffff" /> : <span>Save</span>}
                </Button>
              </div>
            </div>
          </Modal>
        </div>
      </div>
    </div>
  );
}
