import * as Yup from 'yup';

const TIME_REGEX = /^([0-1]?\d|2[0-3]):[0-5]\d$/;

export const defaultBookingDurationSchema = Yup.object().shape({
  from: Yup.string()
    .trim()
    .required('From time is required')
    .matches(TIME_REGEX, 'Enter time in HH:MM (24h) format, e.g. 08:00 or 18:30'),
  to: Yup.string()
    .trim()
    .required('To time is required')
    .matches(TIME_REGEX, 'Enter time in HH:MM (24h) format, e.g. 09:00 or 20:00'),
});

export const cancellationRulesSchema = Yup.object().shape({
  cancellationTimeBeforeBooking: Yup.string().trim().required('Cancellation time is required'),
  cancellationFeePercentage: Yup.string()
    .trim()
    .required('Cancellation fee percentage is required'),
});

export const reschedulePolicySchema = Yup.object().shape({
  rescheduleTimeBeforeBooking: Yup.string().trim().required('Reschedule time is required'),
});
