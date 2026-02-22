import React from 'react';
import { Modal, Box } from '@mui/material';
import CloseIcon from '../../components/svgIcons/close';

/**
 * Modal Component - A reusable modal component
 * @param {boolean} open - Whether the modal is open
 * @param {function} onClose - Function to close the modal
 * @param {string} title - Modal title
 * @param {string} description - Modal description
 * @param {ReactNode} children - Modal content
 * @param {string} className - Additional classes for the modal box
 * @param {string} maxWidth - Max width of the modal (default: '480px')
 */
const ModalComponent = ({
  open,
  onClose,
  title,
  description,
  children,
  className = '',
  descriptionClassName = '',
  maxWidth = '480px',
  hideDefaultHeader = false,
  disableBackdropClick = false,
  disableEscapeKeyDown = false,
  mainContainerClassName = '',
}) => {
  const modalStyles = {
    position: 'absolute',
    top: '50%',
    left: '50%',
    transform: 'translate(-50%, -50%)',
    width: `min(${maxWidth}, 90vw)`,
    maxHeight: '90vh',
    // overflowY: 'auto',
    bgcolor: '#FFFFFF',
    borderRadius: hideDefaultHeader ? '28px' : '24px',
    boxShadow: hideDefaultHeader ? '0px 0px 33px 0px rgba(0, 0, 0, 0.07)' : 24,
    p: hideDefaultHeader ? 0 : 4,
    outline: 'none',
  };

  const handleClose = (event, reason) => {
    if (disableBackdropClick && reason === 'backdropClick') {
      return;
    }
    if (onClose) {
      onClose(event, reason);
    }
  };

  return (
    <Modal open={open} onClose={handleClose} disableEscapeKeyDown={disableEscapeKeyDown}>
      <Box sx={modalStyles} className={`${className}`} >
        {!hideDefaultHeader && (
          <div className="flex items-start justify-between mb-4">
            <div className="flex-1">
              {title && (
                <h2 className="text-xl font-bold text-[#1C1C1C] font-['Outfit'] ">{title}</h2>
              )}
              {description && (
                <p className={`text-sm text-[#2E2E2E] font-['Outfit'] ${descriptionClassName}`}>
                  {description}
                </p>
              )}
            </div>
            <button
              type="button"
              onClick={onClose}
              className="flex h-10 w-10  items-center cursor-pointer justify-center rounded-xl bg-[#004C4C] hover:bg-[#003333] transition-all duration-200 "
              aria-label="Close modal"
            >
              <CloseIcon className="text-white h-5 w-5 cursor-pointer" />
            </button>
          </div>
        )}
        <div className={`overflow-y-auto max-h-[76vh] px-1 ${mainContainerClassName}`}>{children}</div>
      </Box>
    </Modal>
  );
};

export default ModalComponent;
