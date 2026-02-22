import * as yup from 'yup';

const emailSchema = yup
  .string()
  .required('Email is required')
  .test('email', 'Enter a valid email', value => {
    if (!value) return false;
    const email = String(value).trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;
    return emailRegex.test(email);
  });

const forgotPasswordSchema = yup.object({
  email: emailSchema,
});

export default forgotPasswordSchema;
