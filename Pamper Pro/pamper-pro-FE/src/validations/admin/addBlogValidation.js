import * as yup from 'yup';
export const addBlogSchema = yup.object().shape({
  title: yup.string().required('Title is required'),
  tags: yup.string().optional(),
  content: yup.string().required('Content is required'),
  featureImage: yup
    .mixed()
    .required('Feature image is required')
    .test('file-or-url', 'Feature image is required', (value) => {
      if (!value) return false;
      if (value instanceof File) return true;
      if (typeof value === 'string' && value.trim() !== '') return true;
      return false;
    }),
  status: yup.string().oneOf(['draft', 'published', 'archived'], 'Invalid status').optional(),
});