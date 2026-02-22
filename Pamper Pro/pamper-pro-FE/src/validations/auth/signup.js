import * as yup from 'yup';

const signupSchema = yup.object({
  role: yup.string().oneOf(['client', 'professional']).required('Account type is required'),
  name: yup
    .string()
    .trim()
    .min(2, 'Name must be at least 2 characters')
    .required('Name is required'),
  email: yup.string().email('Invalid email').required('Email is required'),
  phone: yup
    .string()
    .trim()
    .min(10, 'Phone number must be at least 10 digits')
    .required('Phone number is required'),
  password: yup
    .string()
    .min(8, 'Password must be at least 8 characters')
    .required('Password is required'),
  confirmPassword: yup
    .string()
    .oneOf([yup.ref('password'), null], 'Passwords must match')
    .required('Confirm password is required'),
  speciality: yup
    .array()
    .of(yup.string())
    .when('role', {
      is: 'professional',
      then: schema =>
        schema.min(1, 'Select at least one speciality').required('speciality is required'),
      otherwise: schema => schema.optional().transform(() => []),
    }),
});

export default signupSchema;
