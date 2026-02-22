import * as Yup from 'yup';

export const addMainServiceSchema = Yup.object().shape({
  name: Yup.string().required('Name is required'),
  description: Yup.string().required('Description is required').max(200, 'Description must be less than 200 characters'),
  featureIcon: Yup.string().required('Feature icon is required'),
});