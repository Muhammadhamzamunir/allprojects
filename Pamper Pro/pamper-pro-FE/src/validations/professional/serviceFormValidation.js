import * as yup from 'yup';
import { currencyOptions } from '../../utils/currencyUtils';
export const serviceSchema = yup.object({
  title: yup.string().required('Title is required'),
  category: yup
    .array()
    .of(yup.string())
    .min(1, 'Select at least one category')
    .required('Category is required'),
  price: yup
    .number()
    .typeError('Price is required')
    .when('subServices', {
      is: subServices => !subServices || subServices.length === 0,
      then: schema => schema.positive('Price must be positive').required('Price is required'),
      otherwise: schema => schema.min(0, 'Price cannot be negative').default(0),
    }),
  currency: yup.string().when('subServices', {
    is: subServices => !subServices || subServices.length === 0,
    then: schema =>
      schema.required('Currency is required').oneOf(
        currencyOptions.map(option => option.value),
        'Invalid currency'
      ),
    otherwise: schema => schema.default('₦'),
  }),
  duration: yup.string().when('subServices', {
    is: subServices => !subServices || subServices.length === 0,
    then: schema => schema.required('Duration is required'),
    otherwise: schema => schema.default('0'),
  }),
  description: yup.string().required('Description is required'),
  subServices: yup.array().nullable(),
});
