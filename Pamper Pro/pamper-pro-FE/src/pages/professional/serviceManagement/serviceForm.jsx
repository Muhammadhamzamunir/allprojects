import React, { useMemo, useState, useRef, useEffect } from 'react';
import { useForm, Controller } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { useNavigate, useParams } from 'react-router-dom';
import Input from '../../../modules/atoms/input';
import Button from '../../../modules/atoms/button';
import BackArrow from '../../../components/svgIcons/backArrow';
import MultiSelect from '../../../modules/molecules/multiSelect';
import Select from '../../../modules/atoms/select';
import Textarea from '../../../modules/atoms/textarea';
import DraggableSubservices from '../../../components/professional/serviceManagement/dragableSubservices';
import AddSubServiceForm from '../../../components/professional/serviceManagement/subServiceForm';
import { useGetCategoriesQuery } from '../../../store/api/professional/categoryApi';
import {
  useCreateServiceMutation,
  useUpdateServiceMutation,
  useGetServiceQuery,
} from '../../../store/api/professional/servicesApi';
import { serviceSchema } from '../../../validations/professional/serviceFormValidation';
import { currencyOptions, getCurrencySymbol, getCurrencyCode } from '../../../utils/currencyUtils';
import { getCurrencyByCountryCode } from '../../../utils/countryUtils';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { useSelector } from 'react-redux';
import Loader from '../../../modules/atoms/loader';

export default function ServiceForm({ mode = 'create' }) {
  const navigate = useNavigate();
  const { serviceId } = useParams();
  const isEdit = mode === 'edit';
  const user = useSelector(selectCurrentUser);

  const [featureImage, setFeatureImage] = useState(null);
  const [featurePreview, setFeaturePreview] = useState(null);
  const [subserviceOptions, setSubserviceOptions] = useState([]);
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [editingSubserviceId, setEditingSubserviceId] = useState(null);
  const fileInputRef = useRef(null);

  const { data: categories } = useGetCategoriesQuery();
  const { data: serviceData, isLoading: isServiceLoading } = useGetServiceQuery(serviceId, {
    skip: !isEdit,
  });
  const [createService, { isLoading: isCreatingService }] = useCreateServiceMutation();
  const [updateService, { isLoading: isUpdatingService }] = useUpdateServiceMutation();

  const service = useMemo(() => serviceData?.data, [serviceData]);

  const {
    control,
    register,
    handleSubmit,
    setValue,
    getValues,
    watch,
    reset,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(serviceSchema),
  });

  // Helper to get country code and default currency
  const getCountryCode = () => user?.profile?.country || 'NG';
  const getDefaultCurrency = () => getCurrencyByCountryCode(getCountryCode());


  // Auto-detect currency from user's country on initial load (create mode only)
  useEffect(() => {
    if (!isEdit) {
      const detectedCurrency = getDefaultCurrency();
      setValue('currency', detectedCurrency, { shouldValidate: false });
    }
  }, [isEdit, user?.profile?.country, setValue]);

  // Reset form when service data loads
  useEffect(() => {
    if (isEdit && service) {
      const hasSubservices = service.subServices && service.subServices.length > 0;
      const defaultCurrency = getDefaultCurrency();
      
      // Convert existing currency to code if it's a symbol
      const serviceCurrency = service.currency ? getCurrencyCode(service.currency) : defaultCurrency;
      
      const formValues = {
        title: service.title || '',
        category:
          service.category?.map(cat => (typeof cat === 'object' ? cat._id || cat.id : cat)) || [],
        price: hasSubservices ? 0 : service.price || '',
        currency: serviceCurrency,
        duration: hasSubservices ? '0' : service.duration || '',
        description: service.description || '',
        subServices:
          service.subServices?.map((s, index) => ({
            _id: s._id || null,
            id: s._id,
            title: s.title,
            duration:
              typeof s.duration === 'number'
                ? s.duration
                : Number(String(s.duration).replace(/[^0-9]/g, '')) || 0,
            currency: s.currency ? getCurrencyCode(s.currency) : defaultCurrency,
            price: s.price,
            featureImage: s.featureImage || null,
            order: s.order !== undefined ? s.order : index,
          })) || [],
        featureImage: service.featureImage || null,
      };
      reset(formValues);
    }
  }, [isEdit, service, user?.profile?.country, reset]);

  useEffect(() => {
    if (service?.featureImage && !featureImage) {
      setFeaturePreview(service.featureImage);
    }
  }, [service?.featureImage, featureImage]);

  useEffect(() => {
    if (service?.subServices && service.subServices.length > 0) {
      const options = service.subServices.map(s => ({
        value: s.id || s._id,
        label: s.title,
        duration: s.duration,
        price: s.price,
        currency: s.currency,
        featureImage: s.featureImage,
        _id: s._id,
      }));
      setSubserviceOptions(options);
    }
  }, [service?.subServices]);

  const subServices = watch('subServices');
  // Sort subServices by order and get selected IDs
  const sortedSubServices = subServices
    ? [...subServices].sort((a, b) => (a.order || 0) - (b.order || 0))
    : [];
  const selectedSubservices = sortedSubServices.map((s, index) => s.id || `temp-${index}`) || [];
  const hasSubservices = selectedSubservices.length > 0;

  // When subservices are added, set price and duration to 0 and disable fields
  useEffect(() => {
    if (hasSubservices) {
      setValue('price', 0, { shouldValidate: false });
      setValue('duration', '0', { shouldValidate: false });
    }
  }, [hasSubservices, setValue]);

  const handleFeatureImage = e => {
    const file = e.target.files?.[0];
    if (!file) return;
    setFeatureImage(file);
    setFeaturePreview(URL.createObjectURL(file));
    setValue('featureImage', file, { shouldValidate: true });
  };

  const handleOpenAdd = () => {
    setEditingSubserviceId(null);
    setIsAddModalOpen(true);
  };

  const handleEditSubservice = id => {
    setEditingSubserviceId(id);
    setIsAddModalOpen(true);
  };

  const handleSaveSubservice = data => {
    const currentSubServices = getValues('subServices') || [];
    const existingSubservice = editingSubserviceId
      ? currentSubServices.find(s => s.id === editingSubserviceId || s._id === editingSubserviceId)
      : null;

    // Preserve original _id if subservice already exists, otherwise generate new id
    const id = editingSubserviceId || `custom-${Date.now()}`;
    // If editing and subservice has _id, preserve it; otherwise use id or null
    const preservedId =
      existingSubservice?._id ||
      (editingSubserviceId && !editingSubserviceId.startsWith('custom-')
        ? editingSubserviceId
        : null);

    const updatedOptions = editingSubserviceId
      ? subserviceOptions.map(opt =>
          opt.value === id || opt.value === editingSubserviceId
            ? {
                ...opt,
                label: data.title,
                duration: data.duration,
                price: data.price,
                currency: data.currency,
                featureImage: data.featureImage,
              }
            : opt
        )
      : [
          ...subserviceOptions,
          {
            label: data.title,
            value: id,
            duration: data.duration,
            price: data.price,
            currency: data.currency,
            featureImage: data.featureImage,
          },
        ];

    const maxOrder =
      currentSubServices.length > 0 ? Math.max(...currentSubServices.map(s => s.order || 0)) : -1;

    // Handle feature image: File (binary), URL (string), or null
    let featureImageValue = null;
    if (data.featureImage instanceof File) {
      featureImageValue = data.featureImage; // Keep as File object (binary)
    } else if (typeof data.featureImage === 'string' && data.featureImage.trim() !== '') {
      featureImageValue = data.featureImage; // Keep as URL string
    } else {
      featureImageValue = null;
    }

    // Convert currency to code if it's a symbol
    const currencyCode = data.currency ? getCurrencyCode(data.currency) : getDefaultCurrency();
    
    const subserviceToUpdate = {
      _id: preservedId,
      id: id,
      title: data.title,
      duration: typeof data.duration === 'number' ? data.duration : Number(data.duration) || 0,
      currency: currencyCode,
      price: data.price,
      featureImage: featureImageValue,
      order: editingSubserviceId ? (existingSubservice?.order ?? maxOrder) : maxOrder + 1,
    };

    const nextSubServices = editingSubserviceId
      ? currentSubServices.map(s =>
          s.id === id || s.id === editingSubserviceId || s._id === editingSubserviceId
            ? subserviceToUpdate
            : s
        )
      : [...currentSubServices, subserviceToUpdate];

    setSubserviceOptions(updatedOptions);
    setValue('subServices', nextSubServices, { shouldValidate: true });
    setIsAddModalOpen(false);
    setEditingSubserviceId(null);
  };

  const onSubmit = async data => {
    try {
      const formData = new FormData();
      const hasSubservices = (data.subServices || []).length > 0;

      formData.append('title', data.title);
      formData.append('price', hasSubservices ? 0 : data.price);
      // Convert currency to code if it's a symbol
      const currencyCode = data.currency ? getCurrencyCode(data.currency) : getDefaultCurrency();
      formData.append('currency', currencyCode);
      formData.append('duration', hasSubservices ? '0' : data.duration || '');
      formData.append('description', data.description);
      formData.append('category', JSON.stringify(data.category || []));
      formData.append('id', serviceId || null);

      // Process subservices: preserve _id if exists, handle featureImage (File, URL, or null)
      // Append each subservice with its featureImage as part of the subservice object structure
      (data.subServices || []).forEach((subService, index) => {
        // Handle feature image: File (binary), URL (string), or null
        let featureImageValue = null;
        if (subService.featureImage instanceof File) {
          featureImageValue = subService.featureImage; // Keep as File object (binary)
        } else if (
          typeof subService.featureImage === 'string' &&
          subService.featureImage.trim() !== ''
        ) {
          featureImageValue = subService.featureImage; // Keep as URL string
        } else {
          featureImageValue = null;
        }

        // Append each field of the subservice with indexed structure
        formData.append(`subServices[${index}][title]`, subService.title);
        formData.append(
          `subServices[${index}][duration]`,
          typeof subService.duration === 'number'
            ? subService.duration
            : Number(String(subService.duration).replace(/[^0-9]/g, '')) || 0
        );
        const subCurrencyCode = subService.currency ? getCurrencyCode(subService.currency) : getDefaultCurrency();
        formData.append(`subServices[${index}][currency]`, subCurrencyCode);
        formData.append(`subServices[${index}][price]`, subService.price);
        formData.append(
          `subServices[${index}][order]`,
          subService.order !== undefined ? subService.order : index
        );
        formData.append(`subServices[${index}][_id]`, subService._id || '');

        // Append featureImage as part of the subservice object
        if (featureImageValue instanceof File) {
          formData.append(`subServices[${index}][featureImage]`, featureImageValue); // File (binary)
        } else if (featureImageValue) {
          formData.append(`subServices[${index}][featureImage]`, featureImageValue); // URL string
        } else {
          formData.append(`subServices[${index}][featureImage]`, ''); // null/empty
        }
      });
      formData.append('featureImage', featureImage || null);
      await (
        isEdit ? updateService({ id: serviceId, data: formData }) : createService(formData)
      ).unwrap();

      navigate('/professional/service-management');
    } catch (error) {
      console.error('Error submitting service:', error);
    }
  };
  if (isEdit && isServiceLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={40} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="w-full max-w-full min-w-0">
      <div className="flex flex-col md:flex-row items-start justify-between gap-3 mb-3">
        <div className="flex items-center">
          <button onClick={() => navigate(-1)} className="flex items-center gap-2 cursor-pointer">
            <BackArrow className="w-6 h-6 rotate-270" />
          </button>
          <h2 className="md:text-[28px] text-[26px]  font-medium text-black font-outfit lg:px-6">
            {isEdit ? 'Edit Service' : 'Add Service'}
          </h2>
        </div>
        <div className="flex items-end justify-end md:justify-start gap-2">
          <Button
            variant="light"
            className="rounded-lg!"
            size="sm"
            onClick={() => navigate('/professional/service-management')}
          >
            Cancel
          </Button>
          <Button
            variant="secondary"
            className="rounded-lg min-w-[150px]!"
            size="sm"
            disabled={isCreatingService || isUpdatingService}
            aria-disabled={isCreatingService || isUpdatingService}
            onClick={handleSubmit(onSubmit)}
          >
            {isCreatingService || isUpdatingService ? (
              <Loader size={18} color="#ffffff" />
            ) : isEdit ? (
              'Update Service'
            ) : (
              'Add Service'
            )}
          </Button>
        </div>
      </div>

      <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div className="bg-[#E6EDED] rounded-2xl p-6 lg:col-span-2 space-y-6">
            <Input
              label="Title"
              placeholder="Enter title"
              variant="filled"
              size="lg"
              error={!!errors.title}
              errorMessage={errors.title?.message}
              {...register('title')}
            />
            <Controller
              control={control}
              name="category"
              render={({ field }) => (
                <MultiSelect
                  label="Categories"
                  variant="outline"
                  size="lg"
                  inputClassName={`bg-white! border-none! ${
                    errors.category
                      ? 'focus:ring-red-500! focus:ring-1! focus:ring-offset-1! focus:border-red-500!'
                      : 'focus:ring-1! focus:ring-offset-1! focus:ring-[#004C4C]! focus:border-none!'
                  }`}
                  placeholder="Select Category"
                  options={
                    categories?.data?.map(category => ({
                      label: category.name,
                      value: category._id,
                    })) || []
                  }
                  value={field.value}
                  onChange={val => field.onChange(val)}
                  error={!!errors.category}
                  errorMessage={errors.category?.message}
                />
              )}
            />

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
                    value={field.value}
                    onChange={field.onChange}
                    error={!!errors.currency}
                    errorMessage={errors.currency?.message}
                    disabled={true}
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
                disabled={hasSubservices}
                {...register('price')}
              />
              <Input
                label="Time Duration (minutes)"
                type="number"
                placeholder="20"
                variant="filled"
                size="lg"
                error={!!errors.duration}
                errorMessage={errors.duration?.message}
                disabled={hasSubservices}
                {...register('duration')}
              />
            </div>

            <Textarea
              label="Description"
              placeholder="Type Description"
              variant="filled"
              size="lg"
              error={!!errors.description}
              errorMessage={errors.description?.message}
              {...register('description')}
            />
          </div>

          <div>
            <div className="bg-[#E6EDED] rounded-2xl p-6 space-y-3">
              <div className="text-[22px] font-medium text-[#000000]">Feature Image</div>
              <div
                className=" h-44 rounded-xl bg-[#D9D9D9] flex flex-col items-center justify-center text-[#6F6F6F] text-sm p-2 gap-3 cursor-pointer"
                onClick={() => fileInputRef.current?.click()}
              >
                {featurePreview ? (
                  <img
                    src={featurePreview}
                    alt="Feature"
                    className="h-full rounded-xl w-full object-contain"
                  />
                ) : (
                  <span></span>
                )}
                <input
                  ref={fileInputRef}
                  type="file"
                  id="featureImageInput"
                  accept="image/*"
                  className="hidden"
                  onChange={handleFeatureImage}
                />
              </div>
              <Button
                variant="outline"
                size="xl"
                className="border-dashed w-full border-2! rounded-lg!"
                onClick={() => {
                  fileInputRef.current?.click();
                }}
              >
                Upload Feature Image
              </Button>
            </div>
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 ">
          <div className="col-span-2 w-full space-y-6">
            {selectedSubservices.length > 0 && (
              <>
                <h2 className="lg:text-[28px] text-[26px] font-medium text-[#000000] mt-6">
                  Sub Services
                </h2>
                <div className="bg-[#E6EDED] rounded-2xl p-6 mt-4">
                  <DraggableSubservices
                    isReadOnly={false}
                    selectedSubservices={selectedSubservices}
                    options={subserviceOptions}
                    onChange={updatedList => {
                      const updatedSubServices = updatedList
                        .map((id, index) => {
                          const opt = subserviceOptions.find(o => o.value === id);
                          if (!opt) {
                            const existing = subServices.find(s => s.id === id || s._id === id);
                            if (existing) {
                              return {
                                ...existing,
                                order: index,
                              };
                            }
                            return null;
                          }
                          const existing = subServices.find(s => s.id === id || s._id === id);
                          return {
                            _id: existing?._id || null, // Preserve _id if exists
                            id,
                            title: opt.label,
                            duration:
                              typeof opt.duration === 'number'
                                ? opt.duration
                                : Number(String(opt.duration || '').replace(/[^0-9]/g, '')) || 0,
                            currency: existing?.currency ? getCurrencyCode(existing.currency) : (opt.currency ? getCurrencyCode(opt.currency) : getDefaultCurrency()),
                            price: opt.price,
                            featureImage: existing?.featureImage || opt.featureImage || null, // Preserve feature image (File, URL, or null)
                            order: index,
                          };
                        })
                        .filter(Boolean);
                      setValue('subServices', updatedSubServices, { shouldValidate: true });
                    }}
                    onEdit={handleEditSubservice}
                  />
                </div>
              </>
            )}

            {isAddModalOpen && (
              <AddSubServiceForm
                initialData={
                  editingSubserviceId
                    ? (() => {
                        const opt = subserviceOptions.find(
                          opt => opt.value === editingSubserviceId
                        );
                        const existing = subServices.find(s => s.id === editingSubserviceId);
                        return existing || opt
                          ? {
                              title: existing?.title || opt?.label || '',
                              price: existing?.price || opt?.price || '',
                              duration:
                                typeof (existing?.duration || opt?.duration) === 'number'
                                  ? existing?.duration || opt?.duration
                                  : Number(
                                      String(existing?.duration || opt?.duration || '').replace(
                                        /[^0-9]/g,
                                        ''
                                      )
                                    ) || 0,
                              currency: existing?.currency ? getCurrencyCode(existing.currency) : (opt?.currency ? getCurrencyCode(opt.currency) : getDefaultCurrency()),
                              featureImage: existing?.featureImage || null,
                            }
                          : null;
                      })()
                    : null
                }
                onSave={handleSaveSubservice}
                onCancel={() => {
                  setIsAddModalOpen(false);
                  setEditingSubserviceId(null);
                }}
              />
            )}

            <Button variant="tertiary" size="xl" onClick={handleOpenAdd}>
              + Add Subservice
            </Button>
          </div>
          <div></div>
        </div>
      </form>
    </div>
  );
}
