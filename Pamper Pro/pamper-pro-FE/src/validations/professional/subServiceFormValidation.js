import * as yup from 'yup';
import { currencyOptions } from '../../utils/currencyUtils';

export const subServiceFormSchema = yup.object({
  title: yup.string().trim().required('Sub service title is required'),
  currency: yup
    .string()
    .required('Currency is required')
    .oneOf(
      currencyOptions.map(option => option.value),
      'Invalid currency'
    ),
  price: yup
    .number()
    .typeError('Price is required')
    .positive('Price must be positive')
    .required('Price is required'),
  durationTo: yup
    .number()
    .typeError('Time duration is required')
    .positive('Duration must be positive')
    .required('Time duration is required'),
  featureImage: yup.mixed().nullable(),
});
