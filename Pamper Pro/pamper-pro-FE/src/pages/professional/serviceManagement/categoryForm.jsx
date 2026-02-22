import React from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import * as yup from 'yup';
import { useNavigate, useParams } from 'react-router-dom';
import Input from '../../../modules/atoms/input';
import Button from '../../../modules/atoms/button';
import BackArrow from '../../../components/svgIcons/backArrow';
import {
  useCreateCategoryMutation,
  useUpdateCategoryMutation,
} from '../../../store/api/professional/categoryApi';
import Loader from '../../../modules/atoms/loader';
const schema = yup.object({
  name: yup.string().required('Category name is required'),
});

export default function CategoryForm({ mode = 'create' }) {
  const navigate = useNavigate();
  const { categoryId } = useParams();
  const isEdit = mode === 'edit' || Boolean(categoryId);
  const [createCategory, { isLoading: isCreatingCategory }] = useCreateCategoryMutation();
  const [updateCategory, { isLoading: isUpdatingCategory }] = useUpdateCategoryMutation();
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(schema),
    defaultValues: {
      id: '',
      name: '',
    },
  });

  const onSubmit = data => {
    if (isEdit) {
      updateCategory(data).then(response => {
        navigate('/professional/service-management');
      });
    } else {
      createCategory(data).then(response => {
        navigate('/professional/service-management');
      });
    }
  };

  return (
    <div className="space-y-6 w-full ">
      <div className="flex items-center mb-3">
        <button onClick={() => navigate(-1)} className="flex items-center gap-2 cursor-pointer">
          <BackArrow className="w-6 h-6 rotate-270" />
        </button>
        <h2 className="md:text-[28px] text-[26px]  font-medium text-black font-outfit lg:px-6">
          {isEdit ? 'Edit Category' : 'Add Category'}
        </h2>
      </div>

      <form onSubmit={handleSubmit(onSubmit)} className="bg-[#E6EDED] rounded-2xl p-6 max-w-4xl">
        <Input
          label="Category Name"
          placeholder="Enter Category Name"
          variant="filled"
          size="lg"
          error={!!errors.name}
          errorMessage={errors.name?.message}
          {...register('name')}
        />
        <Button
          variant="tertiary"
          size="lg"
          onClick={handleSubmit(onSubmit)}
          disabled={isCreatingCategory || isUpdatingCategory}
        >
          {isCreatingCategory || isUpdatingCategory ? (
            <Loader size={24} color="#ffffff" />
          ) : isEdit ? (
            'Update Category'
          ) : (
            'Add Category'
          )}
        </Button>
      </form>
    </div>
  );
}
