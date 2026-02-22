import * as yup from 'yup';

const loginSchema = yup.object({
  email: yup.string().email('Invalid email format').required('Email is required'),
  password: yup
    .string()
    .min(8, 'Password must be at least 8 characters')
    .required('Password is required'),
  role: yup.string().oneOf(['client', 'professional']).required('Account type is required'),
});

export default loginSchema;
