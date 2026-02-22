import React from 'react';
import { useNavigate } from 'react-router-dom';
// import Arrow from '../../components/svgIcons/arrow';
import Crown from '../../components/svgIcons/crown';
import TimerClock from '../../components/svgIcons/timerClock';
import { formatDate, formatTime } from '../../utils/dateUtils';
const getInitials = (name = '') =>
  name
    .split(' ')
    .map(part => part[0])
    .join('')
    .slice(0, 2)
    .toUpperCase();

export const NameCell = ({
  name = '',
  subtitle,
  email,
  avatar,
  isClient = false,
  onAvatarClick,
}) => {
  const fallbackSrc = `https://ui-avatars.com/api/?name=${encodeURIComponent(name || 'User')}&background=E5EDED&color=0A2E2E`;
  const displaySrc = avatar || fallbackSrc;

  return (
    <div className="flex items-center gap-3">
      <img
        src={displaySrc}
        alt={name}
        className={`h-12 w-12 rounded-full object-cover ring-2 ring-white ${onAvatarClick ? 'cursor-pointer hover:opacity-80 transition-opacity' : ''}`}
        loading="lazy"
        onClick={
          onAvatarClick
            ? e => {
                e.stopPropagation();
                onAvatarClick();
              }
            : undefined
        }
        onError={event => {
          event.currentTarget.onerror = null;
          event.currentTarget.src = fallbackSrc;
        }}
      />
      <div>
        <p className="text-[15px] font-medium font-outfit text-[#1C1C1C]">{name}</p>
        {isClient ? <p className="text-xs font-outfit text-[#1C1C1C]">{subtitle || email}</p> : ''}
      </div>
    </div>
  );
};

export const ProfessionalStackCell = ({ professionals = [], maxDisplay = 3 }) => {
  const navigate = useNavigate();

  if (!Array.isArray(professionals) || professionals.length === 0) {
    return <span className="text-sm text-[#6F6F6F]">-</span>;
  }

  return (
    <div className="flex items-center">
      <div className="flex -space-x-2">
        {professionals.slice(0, maxDisplay).map(professional => {
          const professionalId = professional?._id || professional?.id;
          const name = professional?.name || 'Professional';
          const avatarSrc = professional?.profile?.profilePicture;

          const handleProfessionalClick = () => {
            if (professionalId) {
              navigate(`/admin/user-management/professional/${professionalId}`);
            }
          };

          return (
            <button
              key={professionalId || name}
              type="button"
              onClick={handleProfessionalClick}
              className="h-12 w-12 overflow-hidden rounded-full hover:transform hover:scale-110 cursor-pointer transition-transform duration-300 ring-2 ring-white focus:outline-none focus:ring-[#0A2E2E]"
            >
              <img
                src={avatarSrc}
                alt={name}
                className="h-full w-full object-cover"
                onError={event => {
                  event.currentTarget.onerror = null;
                  event.currentTarget.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(
                    name
                  )}&background=E5EDED&color=0A2E2E`;
                }}
              />
            </button>
          );
        })}
        {professionals.length > maxDisplay && (
          <span className="flex text-xs font-semibold text-[#0A2E2E] items-end justify-end ml-3 cursor-pointer">
            +{professionals.length - maxDisplay}
          </span>
        )}
      </div>
    </div>
  );
};

export const CategoryCell = ({ categories = [], displayMode = 'table' }) => (
  <div className="flex flex-wrap gap-2">
    {categories.slice(0, displayMode === 'table' ? 5 : categories.length).map(category => (
      <span
        key={category}
        className="rounded-full bg-[#E5EDED] px-3 sm:px-4 md:px-5 py-1.5 sm:py-2 text-xs sm:text-sm font-normal text-[#565A73]"
      >
        {category}
      </span>
    ))}
    {displayMode === 'table' && categories.length > 5 && (
      <span className="flex text-xs font-semibold text-[#0A2E2E] items-end justify-end ml-0 cursor-pointer">
        +{categories.length - 5} more
      </span>
    )}
  </div>
);

export const SubServiceCell = ({ label, subServices = [] }) => {
  const [isOpen, setIsOpen] = React.useState(false);
  const [openUpward, setOpenUpward] = React.useState(false);
  const containerRef = React.useRef(null);
  const dropdownRef = React.useRef(null);
  const buttonRef = React.useRef(null);

  React.useEffect(() => {
    const handleClickOutside = event => {
      if (containerRef.current && !containerRef.current.contains(event.target)) {
        setIsOpen(false);
      }
    };

    if (isOpen) {
      document.addEventListener('mousedown', handleClickOutside);
      return () => document.removeEventListener('mousedown', handleClickOutside);
    }
  }, [isOpen]);

  React.useEffect(() => {
    if (isOpen && buttonRef.current && dropdownRef.current) {
      const buttonRect = buttonRef.current.getBoundingClientRect();
      const dropdownHeight = dropdownRef.current.offsetHeight || 256; // max-h-64 = 256px
      const spaceBelow = window.innerHeight - buttonRect.bottom;
      const spaceAbove = buttonRect.top;

      // If not enough space below but enough space above, open upward
      // Add some buffer (20px) to ensure it's fully visible
      if (spaceBelow < dropdownHeight + 20 && spaceAbove > spaceBelow) {
        setOpenUpward(true);
      } else {
        setOpenUpward(false);
      }
    }
  }, [isOpen, subServices.length]);

  const handleToggle = e => {
    e.stopPropagation();
    setIsOpen(!isOpen);
  };

  const displayText =
    subServices.length > 0 ? `Sub Service${subServices.length > 1 ? 's' : ''}` : label || '-';
  if (subServices.length === 0) {
    return '';
  }

  // Sort subservices by order property
  const sortedSubServices = React.useMemo(() => {
    return [...subServices].sort((a, b) => {
      const orderA = a.order !== undefined ? a.order : 0;
      const orderB = b.order !== undefined ? b.order : 0;
      return orderA - orderB;
    });
  }, [subServices]);

  return (
    <div className="relative" ref={containerRef}>
      <button
        ref={buttonRef}
        type="button"
        onClick={handleToggle}
        className="inline-flex items-center justify-between gap-2 rounded-full cursor-pointer bg-[#E6EDED] px-4 py-2 text-sm font-light text-[#4A4A4A] min-w-[240px] hover:bg-[#D5DDDD] transition-colors"
        role="button"
        aria-expanded={isOpen}
        aria-haspopup="true"
      >
        <span className="truncate">{displayText}</span>
        <svg
          width="12"
          height="12"
          viewBox="0 0 12 12"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          className={`shrink-0 text-[#4A4A4A] transition-transform ${isOpen ? 'rotate-180' : ''}`}
        >
          <path
            d="M3 4.5L6 7.5L9 4.5"
            stroke="currentColor"
            strokeWidth="1.25"
            strokeLinecap="round"
            strokeLinejoin="round"
          />
        </svg>
      </button>

      {isOpen && sortedSubServices.length > 0 && (
        <div
          ref={dropdownRef}
          className={`absolute z-50 left-0 bg-white border border-gray-200 rounded-lg shadow-lg min-w-[240px] max-h-64 overflow-auto ${
            openUpward ? 'bottom-full mb-2' : 'top-full mt-2'
          }`}
          onClick={e => e.stopPropagation()}
        >
          {sortedSubServices.map((subService, index) => (
            <div
              key={subService.id || index}
              className="px-4 py-3 border-b border-gray-100 last:border-b-0 hover:bg-gray-50"
            >
              <div className="flex items-center justify-between">
                <div className="flex-1 min-w-0">
                  <p className="text-sm font-medium text-[#1C1C1C] truncate">
                    {subService?.title || '-'}
                  </p>
                  {subService?.duration && (
                    <p className="text-xs text-[#808080] mt-0.5">{subService?.duration} minutes</p>
                  )}
                </div>
                {subService?.price && (
                  <p className="text-sm font-semibold text-[#004D4D] ml-2 shrink-0">
                    {formatPrice(subService.price, subService.currency)}
                  </p>
                )}
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};

export const LocationCell = ({ label }) => (
  <span className="inline text-sm font-outfit font-medium text-[#1C1C1C]">
    {label}
    {label && (
      <svg
        width="7"
        height="7"
        viewBox="0 0 7 7"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        className="inline-block ml-1 align-baseline shrink-0"
      >
        <path
          d="M6.85352 0.499999C6.85352 0.223857 6.62966 -4.30791e-07 6.35352 -5.57231e-07L1.85352 -1.56836e-07C1.57737 -3.25423e-07 1.35352 0.223857 1.35352 0.5C1.35352 0.776142 1.57737 1 1.85352 1L5.85352 1L5.85352 5C5.85352 5.27614 6.07737 5.5 6.35352 5.5C6.62966 5.5 6.85352 5.27614 6.85352 5L6.85352 0.499999ZM0.353516 6.5L0.707069 6.85355L6.70707 0.853553L6.35352 0.5L5.99996 0.146446L-3.77595e-05 6.14645L0.353516 6.5Z"
          fill="black"
        />
      </svg>
    )}
  </span>
);

export const DateCell = ({ date, className }) => {
  return (
    <span className={`text-[14px] font-outfit font-medium text-[#1C1C1C] ${className}`}>
      {formatDate(date)}
    </span>
  );
};

const SUBSCRIPTION_STYLES = {
  active: { bg: 'bg-[#F7F5E9]', text: 'text-[#AD971F]', icon: 'crown' },
  incomplete: { bg: 'bg-[#FCE5E5]', text: 'text-[#DF0000]' },
  expired: { bg: 'bg-bg-[#FCE5E5]', text: 'text-[#DF0000]' },
  cancelled: { bg: 'bg-[#FCE5E5]', text: 'text-[#DF0000]' },
  trialing: { bg: 'bg-[#F5F8F8]', text: 'text-[#8B8B8B]', icon: 'clock' },
  past_due: { bg: 'bg-[#FCE5E5]', text: 'text-[#DF0000]' },
};

export const SubscriptionBadge = ({ label = 'incomplete', className }) => {
  const style = SUBSCRIPTION_STYLES[label?.toLowerCase()] || SUBSCRIPTION_STYLES.active;
  return (
    <span
      className={`inline-flex items-center gap-1 rounded-full px-5 py-2 text-xs font-medium ${style.bg} ${style.text} ${className}`}
    >
      {style.icon === 'crown' && <Crown className="w-3.5 h-3.5" />}
      {style.icon === 'clock' && <TimerClock className="w-3.5 h-3.5" />}
      {label
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ')}
    </span>
  );
};

export const KycBadge = ({ label }) => (
  <span className="rounded-full bg-[rgba(0,76,76,0.1)] px-5 py-2 text-xs font-medium text-[#004C4C]">
    {label}
  </span>
);

const STATUS_TONES = {
  default: 'bg-[#E5EDED] text-[#0A2E2E]',
  vip: 'bg-[#F7F5E9] text-[#AD971F]',
  trial: 'bg-[#F5F8F8] text-[#8B8B8B]',
};

export const SimpleBadge = ({ label, tone = 'default' }) => (
  <span
    className={`rounded-full px-4 py-1 text-xs font-medium ${STATUS_TONES[tone] || STATUS_TONES.default}`}
  >
    {label}
  </span>
);

export const ScoreBadge = ({ score }) => (
  <span className="rounded-full bg-[#FFF7ED] px-4 py-1 text-xs font-medium text-[#C2410C]">
    {score}/5
  </span>
);

export const StatusBadge = ({ status }) => {
  status = status?.toLowerCase();
  const tone =
    status === 'resolved'
      ? 'bg-[#ECFDF5] text-[#047857]'
      : status === 'investigating'
        ? 'bg-[#EFF6FF] text-[#1D4ED8]'
        : status === 'pending' || status === 'inactive' || status === 'draft'
          ? 'bg-[#FFF7ED] text-[#CCA91A]'
          : status === 'completed' || status === 'active' || status === 'published'
            ? 'bg-green-500/10 text-[#2CA860]'
            : status === 'cancelled' || status === 'archived' || status === 'cancelled_by_client' || status === 'cancelled_by_professional' || status === 'cancelled_by_admin' || status === 'cancelled_by_system' || status === 'suspended'
              ? 'bg-[#FEF2F2] text-[#B91C1C]'
              : 'bg-[#EFF6FF] text-[#1D4ED8]';
  return (
    <span className={`rounded-full px-4 py-2  text-xs font-semibold ${tone}`}>
      {status?.charAt(0)?.toUpperCase() + status?.slice(1).replace(/_/g, " ")}
    </span>
  );
};

export const AssignedAvatar = ({ name }) => (
  <span className="flex h-8 w-8 items-center justify-center rounded-full bg-[#E0F2FE] text-xs font-semibold text-[#0A2E2E]">
    {getInitials(name)}
  </span>
);

import { Menu, MenuItem } from '@mui/material';
import ThreeDot from '../../components/svgIcons/threeDot';
export const ActionMenuButton = ({ onClick }) => (
  <button
    type="button"
    aria-label="Row actions"
    className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-full  text-[#5E5E5E]"
    onClick={onClick}
  >
    <span className="flex flex-col gap-1">
      <ThreeDot />
    </span>
  </button>
);

export const NumberCell = ({ number }) => (
  <span className="inline-flex items-center gap-1 rounded-full px-5 py-2 text-5xl font-medium text-[#4A4A4A]">
    {number}
  </span>
);

export const ActionMenu = ({
  actions = [],
  anchorOrigin = { vertical: 'bottom', horizontal: 'right' },
  transformOrigin = { vertical: 'top', horizontal: 'right' },
}) => {
  const [anchorEl, setAnchorEl] = React.useState(null);
  const open = Boolean(anchorEl);
  
  const handleOpen = event => {
    event.stopPropagation();
    setAnchorEl(event.currentTarget);
  };
  
  const handleClose = () => {
    setAnchorEl(null);
  };

  const handleAction = handler => event => {
    event.stopPropagation();
    handleClose();
    handler?.();
  };

  return (
    <>
      <ActionMenuButton onClick={handleOpen} />
      <Menu
        anchorEl={anchorEl}
        open={open}
        onClose={handleClose}
        anchorOrigin={anchorOrigin}
        transformOrigin={transformOrigin}
        PaperProps={{ 
          sx: { borderRadius: '16px', py: 1, minWidth: 180 },
          onClick: (e) => e.stopPropagation(),
        }}
      >
        {actions.map(action => (
          <MenuItem
            key={action.id || action.label}
            onClick={handleAction(action.onClick)}
            sx={{
              color: action.tone === 'danger' ? '#EB0004' : '#414141',
              fontWeight: 500,
              fontSize: '14px',
              fontFamily: 'Outfit',
            }}
          >
            {action.label}
          </MenuItem>
        ))}
      </Menu>
    </>
  );
};

import { formatPrice } from '../../utils/currencyUtils';

export const PriceCell = ({ price, currency = 'NGN', className }) => (
  <span
    className={`justify-end text-emerald-900 text-lg font-semibold font-['Outfit'] ${className}`}
  >
    {formatPrice(price, currency)}
  </span>
);

export const TimeCell = ({ time, endTime, className }) => (
  <span
    className={`justify-end text-zinc-500 text-sm font-normal font-['Outfit'] leading-5 ${className}`}
  >
    {formatTime(time)} {endTime ? `- ${formatTime(endTime)}` : ''}
  </span>
);
