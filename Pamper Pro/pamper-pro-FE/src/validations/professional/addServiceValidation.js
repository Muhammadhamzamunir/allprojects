import * as Yup from 'yup';

export const addServiceSchema = Yup.object().shape({
  title: Yup.string().trim().required('Title is required'),
  category: Yup.string().trim().required('Category is required'),
  price: Yup.number()
    .typeError('Price must be a number')
    .positive('Price must be positive')
    .required('Price is required'),
  duration: Yup.number()
    .typeError('Duration must be a number')
    .positive('Duration must be positive')
    .integer('Duration must be an integer')
    .required('Duration is required'),
  description: Yup.string().trim().required('Description is required'),
});
