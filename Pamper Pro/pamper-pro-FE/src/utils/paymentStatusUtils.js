/**
 * Payment Status Utilities
 * Provides functions to get badge configuration and display information for payment statuses
 */

/**
 * Payment status enum values
 */
export const PAYMENT_STATUS = {
  PENDING: 'pending',
  PROCESSING: 'processing',
  SUCCEEDED: 'succeeded',
  AMOUNT_CAPTURABLE_UPDATED: 'amount_capturable_updated',
  PAYMENT_FAILED: 'payment_failed',
};

/**
 * Get badge configuration for a payment status
 * @param {string} status - The payment status
 * @returns {object} Badge configuration with label, variant, className, and color
 */
export const getPaymentStatusBadge = status => {
  if (!status) {
    return {
      label: 'Unknown',
      variant: 'secondary',
      className: 'bg-gray-500 text-white',
      bgColor: '#6B7280',
      textColor: '#FFFFFF',
    };
  }

  const statusLower = status.toLowerCase();

  const statusConfig = {
    [PAYMENT_STATUS.PENDING]: {
      label: 'Pending',
      variant: 'secondary',
      className: 'bg-[#FFA500] text-white',
      bgColor: '#FFA500',
      textColor: '#FFFFFF',
    },
    [PAYMENT_STATUS.PROCESSING]: {
      label: 'Processing',
      variant: 'secondary',
      className: 'bg-[#3B82F6] text-white',
      bgColor: '#3B82F6',
      textColor: '#FFFFFF',
    },
    [PAYMENT_STATUS.SUCCEEDED]: {
      label: 'Succeeded',
      variant: 'primary',
      className: 'bg-[#2CA860] text-white',
      bgColor: '#2CA860',
      textColor: '#FFFFFF',
    },
    [PAYMENT_STATUS.AMOUNT_CAPTURABLE_UPDATED]: {
      label: 'Amount Updated',
      variant: 'secondary',
      className: 'bg-[#8B5CF6] text-white',
      bgColor: '#8B5CF6',
      textColor: '#FFFFFF',
    },
    [PAYMENT_STATUS.PAYMENT_FAILED]: {
      label: 'Payment Failed',
      variant: 'secondary',
      className: 'bg-[#DA4444] text-white',
      bgColor: '#DA4444',
      textColor: '#FFFFFF',
    },
  };

  return (
    statusConfig[statusLower] || {
      label: status.charAt(0).toUpperCase() + status.slice(1).replace(/_/g, ' '),
      variant: 'secondary',
      className: 'bg-gray-500 text-white',
      bgColor: '#6B7280',
      textColor: '#FFFFFF',
    }
  );
};

/**
 * Get a formatted payment status label
 * @param {string} status - The payment status
 * @returns {string} Formatted status label
 */
export const getPaymentStatusLabel = status => {
  return getPaymentStatusBadge(status).label;
};

/**
 * Check if a payment status is successful
 * @param {string} status - The payment status
 * @returns {boolean} True if status is succeeded
 */
export const isPaymentSucceeded = status => {
  if (!status) return false;
  return status.toLowerCase() === PAYMENT_STATUS.SUCCEEDED;
};

/**
 * Check if a payment status is pending or processing
 * @param {string} status - The payment status
 * @returns {boolean} True if status is pending or processing
 */
export const isPaymentInProgress = status => {
  if (!status) return false;
  const statusLower = status.toLowerCase();
  return (
    statusLower === PAYMENT_STATUS.PENDING ||
    statusLower === PAYMENT_STATUS.PROCESSING
  );
};

/**
 * Check if a payment status is failed
 * @param {string} status - The payment status
 * @returns {boolean} True if status is payment_failed
 */
export const isPaymentFailed = status => {
  if (!status) return false;
  return status.toLowerCase() === PAYMENT_STATUS.PAYMENT_FAILED;
};

