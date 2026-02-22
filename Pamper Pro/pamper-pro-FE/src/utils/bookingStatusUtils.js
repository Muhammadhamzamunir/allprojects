/**
 * Booking Status Utilities
 * Provides functions to get badge configuration and display information for booking statuses
 */

/**
 * Booking status enum values
 */
export const BOOKING_STATUS = {
  PENDING: 'pending',
  CONFIRMED: 'confirmed',
  CANCELLED: 'cancelled',
  COMPLETED: 'completed',
  MISSED: 'missed',
  NO_SHOW: 'no_show',
  CANCELLED_BY_CLIENT: 'cancelled_by_client',
  CANCELLED_BY_PROFESSIONAL: 'cancelled_by_professional',
  CANCELLED_BY_SYSTEM: 'cancelled_by_system',
  CANCELLED_BY_ADMIN: 'cancelled_by_admin',
  COMPLETED_BY_PROFESSIONAL: 'completed_by_professional',
};

/**
 * Get badge configuration for a booking status
 * @param {string} status - The booking status
 * @returns {object} Badge configuration with label, variant, className, and color
 */
export const getBookingStatusBadge = status => {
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
    [BOOKING_STATUS.PENDING]: {
      label: 'Waiting for Professional Approval',
      variant: 'secondary',
      className: 'bg-[#FFA500] text-white',
      bgColor: '#FFA500',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CONFIRMED]: {
      label: 'Confirmed',
      variant: 'primary',
      className: 'bg-[#2CA860] text-white',
      bgColor: '#2CA860',
      textColor: '#FFFFFF',
    },
    // Legacy status mappings
    accepted: {
      label: 'Accepted',
      variant: 'primary',
      className: 'bg-[#2CA860] text-white',
      bgColor: '#2CA860',
      textColor: '#FFFFFF',
    },
    declined: {
      label: 'Declined',
      variant: 'secondary',
      className: 'bg-[#DA4444] text-white',
      bgColor: '#DA4444',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CANCELLED]: {
      label: 'Cancelled',
      variant: 'secondary',
      className: 'bg-[#DA4444] text-white',
      bgColor: '#DA4444',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.COMPLETED]: {
      label: 'Completed',
      variant: 'primary',
      className: 'bg-[#2CA860] text-white',
      bgColor: '#2CA860',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.MISSED]: {
      label: 'Missed',
      variant: 'secondary',
      className: 'bg-[#9CA3AF] text-white',
      bgColor: '#9CA3AF',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.NO_SHOW]: {
      label: 'No Show',
      variant: 'secondary',
      className: 'bg-[#EF4444] text-white',
      bgColor: '#EF4444',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CANCELLED_BY_CLIENT]: {
      label: 'Cancelled by Client',
      variant: 'secondary',
      className: 'bg-[#DA4444] text-white',
      bgColor: '#DA4444',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CANCELLED_BY_PROFESSIONAL]: {
      label: 'Cancelled by Professional',
      variant: 'secondary',
      className: 'bg-[#DC2626] text-white',
      bgColor: '#DC2626',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CANCELLED_BY_SYSTEM]: {
      label: 'Cancelled by System',
      variant: 'secondary',
      className: 'bg-[#B91C1C] text-white',
      bgColor: '#B91C1C',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.CANCELLED_BY_ADMIN]: {
      label: 'Cancelled by Admin',
      variant: 'secondary',
      className: 'bg-[#991B1B] text-white',
      bgColor: '#991B1B',
      textColor: '#FFFFFF',
    },
    [BOOKING_STATUS.COMPLETED_BY_PROFESSIONAL]: {
      label: 'Completed',
      variant: 'primary',
      className: 'bg-[#2CA860] text-white',
      bgColor: '#2CA860',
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
 * Get a formatted status label
 * @param {string} status - The booking status
 * @returns {string} Formatted status label
 */
export const getBookingStatusLabel = status => {
  return getBookingStatusBadge(status).label;
};

/**
 * Check if a status is a cancelled status
 * @param {string} status - The booking status
 * @returns {boolean} True if status is any cancelled variant
 */
export const isCancelledStatus = status => {
  if (!status) return false;
  const statusLower = status.toLowerCase();
  return (
    statusLower === BOOKING_STATUS.CANCELLED ||
    statusLower === BOOKING_STATUS.CANCELLED_BY_CLIENT ||
    statusLower === BOOKING_STATUS.CANCELLED_BY_PROFESSIONAL ||
    statusLower === BOOKING_STATUS.CANCELLED_BY_SYSTEM ||
    statusLower === BOOKING_STATUS.CANCELLED_BY_ADMIN
  );
};

/**
 * Check if a status is a completed status
 * @param {string} status - The booking status
 * @returns {boolean} True if status is any completed variant
 */
export const isCompletedStatus = status => {
  if (!status) return false;
  const statusLower = status.toLowerCase();
  return (
    statusLower === BOOKING_STATUS.COMPLETED ||
    statusLower === BOOKING_STATUS.COMPLETED_BY_PROFESSIONAL
  );
};

/**
 * Check if a status is an active/pending status
 * @param {string} status - The booking status
 * @returns {boolean} True if status is pending or confirmed
 */
export const isActiveStatus = status => {
  if (!status) return false;
  const statusLower = status.toLowerCase();
  return (
    statusLower === BOOKING_STATUS.PENDING ||
    statusLower === BOOKING_STATUS.CONFIRMED
  );
};

