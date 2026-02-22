import React, { useEffect, useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Modal from '../../../../modules/atoms/modal';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import IconInput from '../../../../modules/molecules/iconInput';
import { addAdminSchema, editAdminSchema } from '../../../../validations/admin/addAdminValidation';
import Loader from '../../../../modules/atoms/loader';
import { useUpdateAdminMutation } from '../../../../store/api/admin/settingApi';
const AddAdminModal = ({ open, onClose, onAdd, isLoading, initialData }) => {
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [updateAdmin, { isLoading: isUpdatingAdmin }] = useUpdateAdminMutation();
  const isEditMode = Boolean(initialData);
  const schema = isEditMode ? editAdminSchema : addAdminSchema;

  const {
    register,
    handleSubmit,
    formState: { errors },
    reset,
  } = useForm({
    resolver: yupResolver(schema),
    defaultValues: {
      name: '',
      email: '',
      phone: '',
      password: '',
      confirmPassword: '',
    },
  });

  // Populate form when editing, reset when closing
  useEffect(() => {
    if (open && initialData) {
      reset({
        name: initialData.name || '',
        email: initialData.email || '',
        phone: initialData.phone || '',
        password: '',
        confirmPassword: '',
      });
    } else if (!open) {
      reset();
    }
  }, [open, initialData, reset]);

  const onSubmit = async data => {
    // Pass through existing identifiers if editing
    const payload = {
      ...(initialData || {}),
      ...data,
    };

    // If editing and password is empty, don't send password fields
    if (isEditMode && !payload.password) {
      delete payload.password;
      delete payload.confirmPassword;
      await updateAdmin({
        id: initialData._id,
        ...payload,
      }).unwrap();
      return;
    }

    onAdd(payload);
    reset();
    onClose?.();
  };

  return (
    <Modal
      open={open}
      onClose={onClose}
      title={isEditMode ? 'Edit Admin' : 'Add Admin'}
      description={
        isEditMode
          ? 'Update admin details and permissions.'
          : 'The new admin will be able to manage all the things.'
      }
      maxWidth="480px"
    >
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
        <Input
          label="Full Name"
          type="text"
          placeholder="ex. Mark Jared"
          variant="outline"
          size="lg"
          className="bg-white"
          error={Boolean(errors.name)}
          errorMessage={errors.name?.message}
          {...register('name')}
        />

        <Input
          label="Email"
          type="email"
          placeholder="ex. markjared@gmail.com"
          variant="outline"
          className="bg-white"
          size="lg"
          error={Boolean(errors.email)}
          errorMessage={errors.email?.message}
          {...register('email')}
        />

        <Input
          label="Phone"
          type="tel"
          placeholder="ex. +91 9876 543 210"
          variant="outline"
          className="bg-white"
          size="lg"
          error={Boolean(errors.phone)}
          errorMessage={errors.phone?.message}
          {...register('phone')}
        />

        {!isEditMode && (
          <>
            <IconInput
              label="Password"
              type={showPassword ? 'text' : 'password'}
              placeholder=""
              variant="outline"
              size="lg"
              className="bg-white"
              error={Boolean(errors.password)}
              errorMessage={errors.password?.message}
              {...register('password')}
              rightIcon={
                <button
                  type="button"
                  onClick={() => setShowPassword(prev => !prev)}
                  className="text-gray-500 hover:text-gray-700"
                  aria-label={showPassword ? 'Hide password' : 'Show password'}
                >
                  {showPassword ? (
                    <svg
                      className="w-5 h-5 cursor-pointer"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                  ) : (
                    <svg
                      className="w-5 h-5 cursor-pointer"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                      />
                    </svg>
                  )}
                </button>
              }
            />

            <IconInput
              label="Confirm Password"
              type={showConfirmPassword ? 'text' : 'password'}
              placeholder=""
              variant="outline"
              className="bg-white"
              size="lg"
              error={Boolean(errors.confirmPassword)}
              errorMessage={errors.confirmPassword?.message}
              {...register('confirmPassword')}
              rightIcon={
                <button
                  type="button"
                  onClick={() => setShowConfirmPassword(prev => !prev)}
                  className="text-gray-500 hover:text-gray-700"
                  aria-label={showConfirmPassword ? 'Hide password' : 'Show password'}
                >
                  {showConfirmPassword ? (
                    <svg
                      className="w-5 h-5 cursor-pointer"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                  ) : (
                    <svg
                      className="w-5 h-5 cursor-pointer"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                      />
                    </svg>
                  )}
                </button>
              }
            />
          </>
        )}

        <div className="">
          <Button
            disabled={isLoading || isUpdatingAdmin}
            variant="tertiary"
            size="md"
            type="submit"
            className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
          >
            {isLoading ? (
              <Loader size={20} color="#ffffff" />
            ) : isEditMode ? (
              'Save Changes'
            ) : (
              'Add Admin'
            )}
          </Button>
        </div>
      </form>
    </Modal>
  );
};

export default AddAdminModal;
