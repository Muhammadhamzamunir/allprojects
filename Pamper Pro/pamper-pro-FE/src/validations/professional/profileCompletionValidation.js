import * as Yup from 'yup';

export const profileCompletionSchema = Yup.object().shape({
  name: Yup.string().trim().required('Full name is required'),
  email: Yup.string().trim().email('Enter a valid email address').required('Email is required'),
  phone: Yup.string()
    .trim()
    .min(10, 'Phone number must be at least 10 digits')
    .required('Phone number is required'),
  gender: Yup.string().oneOf(['male', 'female', 'other']).required('Gender is required'),
  dobDay: Yup.string().trim().required('Day is required'),
  dobMonth: Yup.string().trim().required('Month is required'),
  dobYear: Yup.string().trim().required('Year is required'),
  country: Yup.string().trim().required('Country is required'),
  location: Yup.object()
    .shape({
      type: Yup.string().required(),
      coordinates: Yup.array().of(Yup.number()).length(2).required(),
      address: Yup.string().trim().required('Location address is required'),
    })
    .required('Location is required'),
  speciality: Yup.array().of(Yup.string()).required('Speciality is required'),
  about: Yup.string()
    .trim()
    .min(10, 'About must be at least 10 characters')
    .required('About is required'),
});
