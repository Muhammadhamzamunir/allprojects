import * as yup from 'yup';

const contactSchema = yup.object({
  name: yup.string().required('Your name is required'),
  email: yup.string().email('Invalid email format').required('Email address is required'),
  phone: yup.string().required('Phone number is required'),
  message: yup.string().required('Message is required'),
});

export default contactSchema;


