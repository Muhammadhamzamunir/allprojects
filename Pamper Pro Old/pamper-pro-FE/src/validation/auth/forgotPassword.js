import * as yup from 'yup';

const emailOrPhoneSchema = yup
  .string()
  .required('Email or phone is required')
  .test('email-or-phone', 'Enter a valid email or phone number', value => {
    if (!value) return false;
    const v = String(value).trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;
    const digits = v.replace(/\D/g, '');
    return emailRegex.test(v) || digits.length >= 10;
  });

const forgotPasswordSchema = yup.object({
  identifier: emailOrPhoneSchema,
});

export default forgotPasswordSchema;
