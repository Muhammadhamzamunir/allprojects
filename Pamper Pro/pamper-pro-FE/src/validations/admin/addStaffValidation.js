import * as Yup from 'yup';

export const addStaffSchema = Yup.object().shape({
  name: Yup.string()
    .trim()
    .min(2, 'First name must be at least 2 characters')
    .required('First name is required'),
  phone: Yup.string()
    .trim()
    .min(10, 'Phone number must be at least 10 characters')
    .required('Phone is required'),
  email: Yup.string().trim().email('Enter a valid email address').required('Email is required'),
  password: Yup.string()
    .min(8, 'Password must be at least 8 characters')
    .required('Password is required'),
  confirmPassword: Yup.string()
    .oneOf([Yup.ref('password'), null], 'Passwords must match')
    .required('Confirm password is required'),
});

// For editing staff: password optional; confirmPassword required only if password is provided
export const editStaffSchema = Yup.object().shape({
  name: Yup.string()
    .trim()
    .min(2, 'First name must be at least 2 characters')
    .required('First name is required'),
  phone: Yup.string()
    .trim()
    .min(10, 'Phone number must be at least 10 characters')
    .required('Phone is required'),
  email: Yup.string().trim().email('Enter a valid email address').required('Email is required'),
});
