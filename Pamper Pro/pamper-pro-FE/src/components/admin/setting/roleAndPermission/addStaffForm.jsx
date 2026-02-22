import React, { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../../modules/atoms/input';
import Button from '../../../../modules/atoms/button';
import IconInput from '../../../../modules/molecules/iconInput';
import Loader from '../../../../modules/atoms/loader';
import { addStaffSchema, editStaffSchema } from '../../../../validations/admin/addStaffValidation';
import { useUpdateStaffMutation } from '../../../../store/api/admin/settingApi';
// Permissions with parent-child relationships for indentation
const PERMISSIONS = [
  { id: 'home', label: 'Home' },
  { id: 'booking', label: 'Booking' },
  { id: 'editBooking', label: 'Edit Booking', parent: 'booking' },
  { id: 'users', label: 'Users' },
  { id: 'editUser', label: 'Edit User', parent: 'users' },
  { id: 'contentManagement', label: 'Content Management' },
  { id: 'editContent', label: 'Edit Content', parent: 'contentManagement' },
  { id: 'reviews', label: 'Reviews' },
  { id: 'subscriptionPlan', label: 'Subscription Plan' },
  { id: 'analytics', label: 'Analytics' },
  { id: 'settings', label: 'Setting' },
  { id: 'editSettings', label: 'Edit Settings', parent: 'settings' },
];

const DEFAULT_PERMISSIONS = {
  home: false,
  booking: false,
  editBooking: false,
  users: false,
  editUser: false,
  contentManagement: false,
  editContent: false,
  reviews: false,
  subscriptionPlan: false,
  analytics: false,
  settings: false,
  editSettings: false,
};

const AddStaffForm = ({ onCancel, onSave, isLoading, initialData }) => {
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [hasAllAccess, sethasAllAccess] = useState(false);
  const [updateStaff, { isLoading: isUpdatingStaff }] = useUpdateStaffMutation();
  const [permissions, setPermissions] = useState(DEFAULT_PERMISSIONS);

  const isEditMode = Boolean(initialData);
  const schema = isEditMode ? editStaffSchema : addStaffSchema;

  const {
    register,
    handleSubmit,
    setValue,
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

  // Populate form and permissions when editing a staff member
  useEffect(() => {
    if (initialData) {
      reset({
        name: initialData.name || '',
        email: initialData.email || '',
        phone: initialData.phone || '',
        password: '',
        confirmPassword: '',
      });

      if (initialData.hasAllAccess) {
        sethasAllAccess(true);
        const allTrue = {};
        PERMISSIONS.forEach(p => {
          allTrue[p.id] = true;
        });
        setPermissions(allTrue);
      } else if (Array.isArray(initialData.permissions)) {
        const nextPermissions = { ...DEFAULT_PERMISSIONS };

        initialData.permissions.forEach(entry => {
          const moduleId = entry.name;
          nextPermissions[moduleId] = true;

          const editChild = PERMISSIONS.find(p => p.parent === moduleId);
          if (editChild) {
            nextPermissions[editChild.id] = !!entry.isEdit;
          }
        });

        setPermissions(nextPermissions);
        sethasAllAccess(false);
      }
    } else {
      // Reset to defaults when not editing
      reset({
        name: '',
        email: '',
        phone: '',
        password: '',
        confirmPassword: '',
      });
      setPermissions(DEFAULT_PERMISSIONS);
      sethasAllAccess(false);
    }
  }, [initialData, reset]);

  const handlePermissionToggle = permissionId => {
    if (hasAllAccess) return;

    setPermissions(prev => {
      const next = { ...prev };
      const current = !!prev[permissionId];
      const toggled = !current;
      const permission = PERMISSIONS.find(p => p.id === permissionId);

      next[permissionId] = toggled;

      if (permission?.parent) {
        // If a child "Edit" permission is turned on, ensure its parent is also enabled
        if (toggled) {
          next[permission.parent] = true;
        }
      } else {
        // This is a parent permission
        if (!toggled) {
          // Turning off a parent should also turn off all its children
          PERMISSIONS.filter(p => p.parent === permissionId).forEach(child => {
            next[child.id] = false;
          });
        }
      }

      return next;
    });
  };

  const handleFullAccessToggle = () => {
    sethasAllAccess(prev => {
      const next = !prev;
      if (next) {
        // Enable all permissions when full access is on
        const allTrue = {};
        PERMISSIONS.forEach(p => {
          allTrue[p.id] = true;
        });
        setPermissions(allTrue);
      } else {
        // Restore defaults when turning off full access
        setPermissions(DEFAULT_PERMISSIONS);
      }
      return next;
    });
  };

  const onSubmit = async data => {
    let permissionPayload = [];
    if (!hasAllAccess) {
      const modules = PERMISSIONS.filter(p => !p.parent);

      permissionPayload = modules.reduce((acc, module) => {
        const hasView = permissions[module.id];
        const editChild = PERMISSIONS.find(p => p.parent === module.id);
        const hasEdit = editChild ? !!permissions[editChild.id] : false;

        // Include module only if view or edit is enabled
        if (hasView || hasEdit) {
          acc.push({
            name: module.id,
            isEdit: hasEdit,
          });
        }

        return acc;
      }, []);
    }
    if (isEditMode) {
      await updateStaff({
        id: initialData._id,
        ...data,
        permissions: permissionPayload,
        hasAllAccess,
      }).unwrap();
      return;
    }
    onSave({
      ...data,
      permissions: permissionPayload,
      hasAllAccess,
    });
    reset();
    sethasAllAccess(false);
    setPermissions(DEFAULT_PERMISSIONS);
  };

  const leftColumnPermissions = PERMISSIONS.slice(0, 9);
  const rightColumnPermissions = PERMISSIONS.slice(10, PERMISSIONS.length);

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-end">
        <div className="flex items-center justify-end gap-4">
          <Button
            variant="secondary"
            size="sm"
            className="bg-[#E6EDED] hover:bg-[#E2E2E2] text-[#565656]! hover:text-[#565656]! rounded-lg"
            onClick={onCancel}
          >
            {false ? <Loader size={20} color="#004C4C" /> : 'Cancel'}
          </Button>
          <Button
            disabled={isLoading || isUpdatingStaff}
            variant="secondary"
            size="sm"
            className="rounded-lg"
            onClick={handleSubmit(onSubmit)}
          >
            {isLoading || isUpdatingStaff ? <Loader size={20} color="#004C4C" /> : 'Save'}
          </Button>
        </div>
      </div>

      {/* User Role & Permissions Section */}
      <div className="">
        <div>
          <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl overflow-visible">
            <div>
              <h3 className="text-[22px] font-medium text-black font-outfit mb-2">
                {isEditMode ? 'Edit Staff' : 'Add Staff'}
              </h3>
              <p className="text-sm text-[#595959] font-light font-outfit">
                One staff can access according to sending them an invitation.
              </p>
            </div>

            <div className="grid grid-cols-1 mt-6 gap-4 ">
              <Input
                label="Full Name"
                type="text"
                placeholder="ex. Mark"
                variant="filled"
                size="lg"
                error={!!errors.name}
                errorMessage={errors.name?.message}
                {...register('name')}
              />

              <Input
                label="Email"
                type="email"
                placeholder="ex. markjared@gmail.com"
                variant="filled"
                size="lg"
                error={!!errors.email}
                errorMessage={errors.email?.message}
                {...register('email')}
              />

              <Input
                label="Phone Number"
                type="tel"
                placeholder="ex. +1234567890"
                variant="filled"
                size="lg"
                error={!!errors.phone}
                errorMessage={errors.phone?.message}
                {...register('phone')}
              />

              {!isEditMode && (
                <>
                  <IconInput
                    label="Password"
                    type={showPassword ? 'text' : 'password'}
                    placeholder=""
                    variant="filled"
                    size="lg"
                    className="bg-white"
                    error={!!errors.password}
                    errorMessage={errors.password?.message}
                    rightIcon={
                      <button
                        type="button"
                        onClick={() => setShowPassword(!showPassword)}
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
                    {...register('password')}
                  />

                  <IconInput
                    label="Confirm Password"
                    type={showConfirmPassword ? 'text' : 'password'}
                    placeholder=""
                    variant="filled"
                    className="bg-white"
                    size="lg"
                    error={!!errors.confirmPassword}
                    errorMessage={errors.confirmPassword?.message}
                    rightIcon={
                      <button
                        type="button"
                        onClick={() => setShowConfirmPassword(!showConfirmPassword)}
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
                    {...register('confirmPassword')}
                  />
                </>
              )}
            </div>
          </div>

          {/* Permissions Section */}
          <div className="bg-[#E6EDED] mt-6 rounded-2xl p-6 max-w-xl overflow-visible">
            <div className="flex items-center justify-between">
              <div>
                <h3 className="text-[22px] font-medium text-black font-outfit mb-2">Permissions</h3>
                <p className="text-sm text-[#595959] font-light font-outfit">
                  Customer will have option to view the Modules in Dashboard.
                </p>
              </div>
            </div>
            <div>
              <label className="flex items-center mt-6 gap-2 text-sm text-[#0A2E2E] font-outfit ml-auto cursor-pointer">
                <input
                  type="checkbox"
                  className="sr-only"
                  checked={hasAllAccess}
                  onChange={handleFullAccessToggle}
                />
                <span
                  className={`inline-flex h-5 w-5 items-center justify-center rounded-md border ${
                    hasAllAccess ? 'border-[#0A2E2E] bg-[#0A2E2E]' : 'border-[#A3B8B8] bg-white'
                  }`}
                >
                  {hasAllAccess && (
                    <svg
                      viewBox="0 0 12 10"
                      className="h-3 w-3 text-white"
                      fill="none"
                      aria-hidden="true"
                    >
                      <path
                        d="M1 5.2 3.667 8 11 1"
                        stroke="currentColor"
                        strokeWidth="1.5"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                    </svg>
                  )}
                </span>
                <span className="text-sm text-[#3C3D3E] font-normal font-outfit">
                  Has full access
                </span>
              </label>
            </div>
            <h1 className="text-[14px] font-normal text-black font-outfit mt-6">Permissions</h1>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
              {/* Left Column */}
              <div className="space-y-4">
                {leftColumnPermissions.map(permission => (
                  <label
                    key={permission.id}
                    htmlFor={permission.id}
                    className={`flex items-center gap-3 cursor-pointer select-none ${
                      hasAllAccess ? 'opacity-60' : ''
                    } ${permission.parent ? 'ml-8' : ''}`}
                  >
                    <input
                      id={permission.id}
                      type="checkbox"
                      className="sr-only"
                      checked={permissions[permission.id]}
                      onChange={() => handlePermissionToggle(permission.id)}
                      disabled={hasAllAccess}
                    />
                    <span
                      className={`inline-flex h-5 w-5 items-center justify-center rounded-md border ${
                        permissions[permission.id]
                          ? 'border-[#0A2E2E] bg-[#0A2E2E]'
                          : 'border-[#A3B8B8] bg-white'
                      }`}
                    >
                      {permissions[permission.id] && (
                        <svg
                          viewBox="0 0 12 10"
                          className="h-3 w-3 text-white"
                          fill="none"
                          aria-hidden="true"
                        >
                          <path
                            d="M1 5.2 3.667 8 11 1"
                            stroke="currentColor"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                          />
                        </svg>
                      )}
                    </span>
                    <span className="text-sm text-[#3C3D3E] font-normal font-outfit">
                      {permission.label}
                    </span>
                  </label>
                ))}
              </div>

              {/* Right Column */}
              <div className="space-y-4">
                {rightColumnPermissions.map(permission => (
                  <label
                    key={permission.id}
                    htmlFor={permission.id}
                    className={`flex items-center gap-3 cursor-pointer select-none ${
                      hasAllAccess ? 'opacity-60' : ''
                    } ${permission.parent ? 'ml-8' : ''}`}
                  >
                    <input
                      id={permission.id}
                      type="checkbox"
                      className="sr-only"
                      checked={permissions[permission.id]}
                      onChange={() => handlePermissionToggle(permission.id)}
                      disabled={hasAllAccess}
                    />
                    <span
                      className={`inline-flex h-5 w-5 items-center justify-center rounded-md border ${
                        permissions[permission.id]
                          ? 'border-[#0A2E2E] bg-[#0A2E2E]'
                          : 'border-[#A3B8B8] bg-white'
                      }`}
                    >
                      {permissions[permission.id] && (
                        <svg
                          viewBox="0 0 12 10"
                          className="h-3 w-3 text-white"
                          fill="none"
                          aria-hidden="true"
                        >
                          <path
                            d="M1 5.2 3.667 8 11 1"
                            stroke="currentColor"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                          />
                        </svg>
                      )}
                    </span>
                    <span className="text-sm text-[#3C3D3E] font-normal font-outfit">
                      {permission.label}
                    </span>
                  </label>
                ))}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default AddStaffForm;
