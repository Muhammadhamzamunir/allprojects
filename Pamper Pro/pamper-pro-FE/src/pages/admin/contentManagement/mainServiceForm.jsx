import React, { useState, useRef, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { toast } from 'sonner';
import Input from '../../../modules/atoms/input';
import Button from '../../../modules/atoms/button';
import Textarea from '../../../modules/atoms/textarea';
import BackArrow from '../../../components/svgIcons/backArrow';
import Loader from '../../../modules/atoms/loader';
import { 
  useCreateMainServiceMutation, 
  useUpdateMainServiceMutation,
  useGetMainServiceByIdQuery 
} from '../../../store/api/admin/mainServiceApi';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { addMainServiceSchema } from '../../../validations/admin/addMainServiceValidation';

export default function MainServiceForm({ mode = 'create' }) {
  const navigate = useNavigate();
  const { serviceId } = useParams();
  const isEditMode = mode === 'edit' || !!serviceId;
  const actualServiceId = serviceId;
  const featureIconInputRef = useRef(null);
  const [featureIcon, setFeatureIcon] = useState(null);
  const [featureIconPreview, setFeatureIconPreview] = useState(null);

  const {register, handleSubmit, setValue, watch, reset, formState: { errors }} = useForm({
    resolver: yupResolver(addMainServiceSchema),
    defaultValues: {
      id: '',
      name: '',
      description: '',
      featureIcon: '',
    },
  });
  const { data: serviceData, isLoading: isLoadingService } = useGetMainServiceByIdQuery(
    actualServiceId,
    { skip: !isEditMode || !actualServiceId }
  );

  const [createMainService, { isLoading: isCreating }] = useCreateMainServiceMutation();
  const [updateMainService, { isLoading: isUpdating }] = useUpdateMainServiceMutation();


  useEffect(() => {
    if (isEditMode && serviceData?.data) {
      const service = serviceData.data;
      const iconUrl = service.icon || '';
      reset({
        id: service._id || '',
        name: service.name || '',
        description: service.description || '',
        featureIcon: iconUrl, 
      });
      if (iconUrl) {
        setFeatureIconPreview(iconUrl);
      }
    }
  }, [serviceData, isEditMode, reset]);

  const handleFeatureIconChange = e => {
    const file = e.target.files?.[0];
    if (!file) return;
    setFeatureIcon(file);
    setFeatureIconPreview(URL.createObjectURL(file));
    setValue('featureIcon', file.name, { shouldValidate: true });
  };

  const onSubmit = async data => {
    try {
      const formData = new FormData();
      formData.append('id', data.id);
      formData.append('name', data.name);
      formData.append('description', data.description);

      if (featureIcon instanceof File) {
        formData.append('featureIcon', featureIcon);
      }else{
        formData.append('featureIcon', data.featureIcon);
      }

      if (isEditMode && actualServiceId) {
        await updateMainService({ id: actualServiceId, formData }).unwrap();
      } else {
        await createMainService(formData).unwrap();
      }
      navigate('/admin/content-management/main-service');
    } catch (error) {
      console.error(`Error ${isEditMode ? 'updating' : 'creating'} main service:`, error);
    }
  };

  const handleClose = () => {
    navigate('/admin/content-management/main-service');
  };

  if (isEditMode && isLoadingService) {
    return (
      <div className="flex items-center justify-center py-20">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }


  return (
    <div className="w-full max-w-full min-w-0">
      <form onSubmit={handleSubmit(onSubmit)}>
      <div className="flex flex-col md:flex-row items-start justify-between gap-3 mb-6">
        <div className="flex items-center">
          <button onClick={() => navigate(-1)} className="flex items-center gap-2 cursor-pointer">
            <BackArrow className="w-6 h-6 rotate-270" />
          </button>
          <h2 className="md:text-[28px] text-[26px] font-medium text-black font-outfit lg:px-6">
            {isEditMode ? 'Edit Main Service' : 'Add Main Service'}
          </h2>
        </div>
        
        <div className="flex items-end justify-end md:justify-start gap-2">
          <Button
            variant="light"
            className="rounded-lg!"
            size="sm"
            onClick={handleClose}
          >
            Cancel
          </Button>
          <Button
            variant="secondary"
            className="rounded-lg min-w-[150px]!"
            size="sm"
            disabled={isCreating || isUpdating}
            type="submit"
          >
            {(isCreating || isUpdating) ? <Loader size={18} color="#ffffff" /> : isEditMode ? 'Update Service' : 'Save Service'}
          </Button>
        </div>
      </div>

     
        <div className="flex flex-col lg:flex-row gap-6">
          {/* Left - Form Fields */}
          <div className="bg-[#E6EDED] rounded-[28px] p-6 flex-1 space-y-6">
            <Input
              label="Name"
              placeholder="Enter name"
              variant="filled"
              size="lg"
              {...register('name')}
              error={!!errors.name}
              errorMessage={errors.name?.message}
            />

            <div className="relative">
              <Textarea
                label="Description"
                placeholder="Enter Description"
                variant="filled"
                size="lg"
                {...register('description')}
                rows={5}
                error={!!errors.description}
                errorMessage={errors.description?.message}
              />
              <div className={`absolute bottom-3 right-3 text-sm text-[#6F6F6F]`}>
                Maximum 200 characters
              </div>
            </div>
          </div>

          {/* Right - Feature Icon */}
          <div className="bg-[#E6EDED] rounded-[28px] p-6 w-full lg:w-80 space-y-4">
            <div className="text-[22px] font-medium text-[#000000]">Feature Icon</div>
            <div
              className={`h-44 rounded-xl bg-[#D9D9D9] flex flex-col items-center justify-center text-[#6F6F6F] text-sm p-2 cursor-pointer overflow-hidden ${
                errors.featureIcon ? 'border-2 border-red-500' : ''
              }`}
              onClick={() => featureIconInputRef.current?.click()}
            >
              {featureIconPreview ? (
                <img
                  src={featureIconPreview}
                  alt="Feature Icon"
                  className="h-full w-full object-contain rounded-xl"
                />
              ) : (
                <span></span>
              )}
              <input
                ref={featureIconInputRef}
                type="file"
                accept="image/*"
                className="hidden"
                onChange={handleFeatureIconChange}
              />
            </div>
            {errors.featureIcon && (
              <p className="text-red-500 text-sm mt-1">{errors.featureIcon.message}</p>
            )}
            <Button
              type="button"
              variant="outline"
              size="xl"
              className="border-dashed w-full border-2! rounded-lg! text-[#004C4C]!"
              onClick={() => featureIconInputRef.current?.click()}
            >
              {isEditMode && featureIconPreview && !featureIcon ? 'Change Feature Icon' : 'Add Feature Icon'}
            </Button>
          </div>
        </div>
      </form>
    </div>
  );
}
