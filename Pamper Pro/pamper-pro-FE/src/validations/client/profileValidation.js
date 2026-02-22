import * as yup from 'yup';

const profileSchema = yup.object({
  name: yup
    .string()
    .trim()
    .min(2, 'Name must be at least 2 characters')
    .required('Name is required'),
  phone: yup
    .string()
    .trim()
    .min(10, 'Phone number must be at least 10 digits')
    .required('Phone number is required'),
  dobDay: yup.string().required('Day is required'),
  dobMonth: yup.string().required('Month is required'),
  dobYear: yup.string().required('Year is required'),
  gender: yup.string().oneOf(['male', 'female', 'other']).required('Gender is required'),
});

export default profileSchema;

