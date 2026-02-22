import { useMemo, useState, useEffect } from 'react';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import LogoutIcon from '@mui/icons-material/Logout';
import NotificationsNoneIcon from '@mui/icons-material/NotificationsNone';
import SearchIcon from '@mui/icons-material/Search';
import Divider from '@mui/material/Divider';
import ListItemIcon from '@mui/material/ListItemIcon';
import Menu from '@mui/material/Menu';
import MenuItem from '@mui/material/MenuItem';
import Typography from '@mui/material/Typography';
import { useLogoutMutation } from '../../store/api/authApi';
import { logout as clearAuth, selectCurrentUser } from '../../store/slices/authSlice';
import { useDispatch } from 'react-redux';
import { useNavigate, useLocation } from 'react-router-dom';
import apiSlice from '../../store/api/apiSlice';
import {
  selectProfileComplete,
  clearProfessionalProfile,
} from '../../store/slices/professionalProfileSlice';
import { useSelector } from 'react-redux';
import Income from '../svgIcons/income';
import { User } from '../svgIcons/user';
export default function ProtectedNavbar({ theme = 'light', isScrolled = false }) {
  const [anchorEl, setAnchorEl] = useState(null);
  const menuOpen = Boolean(anchorEl);
  const [notifAnchorEl, setNotifAnchorEl] = useState(null);
  const notifMenuOpen = Boolean(notifAnchorEl);
  const [logout, { isLoading }] = useLogoutMutation();
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const currentUser = useSelector(selectCurrentUser);
  const needsKYC =
    currentUser && currentUser.role.toLowerCase() === 'professional' && !currentUser.kycVerified;

  // Get profile completion status from Redux (set by guard) - no API call here
  const profileComplete = useSelector(selectProfileComplete);
  const needsProfileCompletion =
    currentUser &&
    currentUser.role.toLowerCase() === 'professional' &&
    !needsKYC &&
    !profileComplete;
  const extra_logo =
    currentUser?.role?.toLowerCase() === 'professional' && !useSelector(selectProfileComplete);
  const notifications = useMemo(
    () => [
      { id: 1, title: 'New booking confirmed', detail: 'Facial with Sarah • Today 4:00 PM' },
      { id: 2, title: 'Payout processed', detail: '£120 transferred to bank' },
    ],
    []
  );
  const handleMenuOpen = event => {
    setAnchorEl(event.currentTarget);
  };

  const handleMenuClose = () => {
    setAnchorEl(null);
  };

  const NAV_LINKS = [
    {
      label: 'Personal Info',
      href: '/professional/settings/personal-info',
      icon: User,
      for: 'professional',
    },
    {
      label: 'Portfolio Upload',
      href: '/professional/settings/portfolio-upload',
      icon: Income,
      for: 'professional',
    },
  ];
  const hasNotifications = notifications.length > 0;
  const displayName = currentUser?.name || '';
  const displayEmail = currentUser?.email || '';
  const avatarUrl = currentUser?.profile?.profilePicture || null;
  const initials = displayName
    .split(' ')
    .map(part => part?.[0])
    .filter(Boolean)
    .slice(0, 2)
    .join('')
    .toUpperCase();
  const handleSignOut = async () => {
    try {
      await logout().unwrap();
      dispatch(clearAuth());
      dispatch(clearProfessionalProfile());
      dispatch(apiSlice.util.resetApiState());
      navigate('/login');
    } catch (error) {
      console.error('Logout API error:', error);
    } finally {
      dispatch(clearAuth());
      dispatch(clearProfessionalProfile());
      navigate('/login');
    }
  };
  const location = useLocation();
  const currentPathname = useMemo(() => location.pathname, [location.pathname]);

  useEffect(() => {
    requestAnimationFrame(() => {
      window.scrollTo({
        top: 0,
        left: 0,
        behavior: 'instant',
      });

      setTimeout(() => {
        window.dispatchEvent(new Event('resize'));
      }, 10);
    });
  }, [currentPathname]);

  return (
    <header className="w-full">
      <nav className="w-full transition-all duration-200 px-3 lg:px-0">
        <div
          className={`mx-auto flex max-w-full w-full items-center  gap-4 lg:gap-16 ${extra_logo ? 'justify-between' : 'justify-end '}`}
        >
          {extra_logo && (
            <div className="flex items-center bg-[#F9F9F9] rounded-full p-2 lg:p-4 gap-2 z-50 transition-all duration-300">
              <img
                src="/landingPage/logolight.png"
                alt="PamperPro Logo"
                className="h-7 w-auto object-contain  transition-all duration-300"
              />
              <img
                src="/landingPage/logo1.svg"
                alt="PamperPro Logo"
                className="h-7 hidden lg:block w-auto object-contain  transition-all filter invert duration-300"
              />
            </div>
          )}
          <div className="hidden lg:block w-full max-w-[520px]">
            {needsKYC || needsProfileCompletion ? (
              ''
            ) : (
              <label className="flex items-center gap-3 w-full bg-white border border-[#D2D2D2] rounded-full px-5 py-4 focus-within:border-[#004D4D] focus-within:ring-2 focus-within:ring-[#004D4D]/10 transition-all">
                <SearchIcon className="text-[#A4A4A4]" />
                <input
                  type="text"
                  placeholder="Search"
                  className="w-full bg-transparent text-[#0A2E2E] placeholder:text-[#A4A4A4] text-base font-outfit focus:outline-none"
                  aria-label="Search"
                />
              </label>
            )}
          </div>
          <div className="flex items-stretch gap-2 lg:gap-4 sm:flex-row sm:items-center sm:justify-end">
            {needsKYC || needsProfileCompletion ? (
              ''
            ) : (
              <div className="flex items-center justify-between gap-2 lg:gap-4 sm:w-auto">
                <button
                  type="button"
                  className="w-12 h-12 rounded-full  border border-[#D2D2D2] flex items-center justify-center text-[#0A2E2E] shadow-sm hover:shadow-md transition-shadow lg:hidden"
                  aria-label="Search"
                >
                  <SearchIcon />
                </button>
                <div className="relative">
                  <button
                    type="button"
                    onClick={event => setNotifAnchorEl(event.currentTarget)}
                    className="w-12 h-12 rounded-full bg-[#004D4D] flex items-center justify-center text-white shadow-md hover:shadow-lg transition-shadow cursor-pointer!"
                    aria-label="Notifications"
                  >
                    <svg
                      width="16"
                      height="17"
                      viewBox="0 0 16 17"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M6.17314 15.2077C6.3083 15.4417 6.5027 15.6361 6.73679 15.7713C6.97089 15.9064 7.23643 15.9776 7.50673 15.9776C7.77704 15.9776 8.04258 15.9064 8.27668 15.7713C8.51077 15.6361 8.70517 15.4417 8.84033 15.2077M0.778686 10.8388C0.6781 10.9491 0.61172 11.0862 0.58762 11.2334C0.563521 11.3807 0.582742 11.5318 0.642944 11.6684C0.703146 11.8049 0.801735 11.9211 0.926718 12.0026C1.0517 12.0842 1.19769 12.1277 1.34693 12.1278H13.6665C13.8158 12.1278 13.9618 12.0845 14.0868 12.0031C14.2119 11.9217 14.3106 11.8057 14.371 11.6693C14.4313 11.5328 14.4508 11.3817 14.4268 11.2344C14.4029 11.0871 14.3367 10.95 14.2363 10.8396C13.2123 9.78396 12.1266 8.6621 12.1266 5.19798C12.1266 3.97272 11.6399 2.79764 10.7735 1.93125C9.90707 1.06486 8.732 0.578125 7.50673 0.578125C6.28147 0.578125 5.10639 1.06486 4.24 1.93125C3.37361 2.79764 2.88688 3.97272 2.88688 5.19798C2.88688 8.6621 1.80044 9.78396 0.778686 10.8388Z"
                        stroke="#FAFAFA"
                        strokeWidth="1.15496"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                    </svg>

                    {hasNotifications && (
                      <span className="absolute top-3 right-3.5 block w-2.5 h-2.5 rounded-full bg-[#E84855]" />
                    )}
                  </button>

                  <Menu
                    anchorEl={notifAnchorEl}
                    open={notifMenuOpen}
                    onClose={() => setNotifAnchorEl(null)}
                    anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
                    transformOrigin={{ vertical: 'top', horizontal: 'right' }}
                    PaperProps={{
                      sx: { borderRadius: '16px', paddingY: 1, minWidth: 320, marginTop: '10px' },
                    }}
                  >
                    {notifications.map(item => (
                      <MenuItem
                        key={item.id}
                        className="flex flex-col items-start! gap-1 py-3 text-sm"
                        onClick={() => setNotifAnchorEl(null)}
                      >
                        <span className="font-semibold text-[#0A2E2E] ">{item.title}</span>
                        <span className="text-xs text-[#7A7A7A]">{item.detail}</span>
                      </MenuItem>
                    ))}
                    {notifications.length === 0 && (
                      <MenuItem disabled className="text-sm text-gray-500">
                        No new notifications
                      </MenuItem>
                    )}
                  </Menu>
                </div>
              </div>
            )}

            <div className="flex justify-end">
              <button
                onClick={handleMenuOpen}
                className="flex w-full items-center gap-3 lg:border lg:border-[#D2D2D2] rounded-[999px] lg:px-2 lg:pr-4 py-1.5 sm:w-auto cursor-pointer!"
                type="button"
              >
                {avatarUrl ? (
                  <img
                    src={avatarUrl}
                    alt={displayName}
                    className="w-11 h-11 rounded-full object-cover border border-[#D9D9D9]"
                  />
                ) : (
                  <span className="w-11 h-11 rounded-full bg-[#D9D9D9] border border-[#D9D9D9] flex items-center justify-center text-sm font-semibold text-[#0A2E2E]">
                    {initials}
                  </span>
                )}
                <span className="hidden lg:flex flex-col items-start leading-tight">
                  <div className="flex items-center gap-2">
                    <span className="text-xs font-outfit font-medium text-[#0A2E2E]">
                      {displayName}
                    </span>
                    <ExpandMoreIcon sx={{ fontSize: 18, color: '#0A2E2E' }} />
                  </div>
                  <span className="text-xs font-normal text-[#B3BEBE]">{displayEmail}</span>
                </span>
                {/* <span className="lg:hidden">
                  <ExpandMoreIcon sx={{ fontSize: 20, color: '#0A2E2E' }} />
                </span> */}
              </button>

              <Menu
                anchorEl={anchorEl}
                open={menuOpen}
                onClose={handleMenuClose}
                anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
                transformOrigin={{ vertical: 'top', horizontal: 'right' }}
                PaperProps={{
                  sx: {
                    borderRadius: '16px',
                    padding: '8px',
                    paddingY: `10px`,
                    minWidth: 240,
                    maxWidth: 280,
                    marginTop: '10px',
                    boxShadow: '0px 4px 16px rgba(0, 0, 0, 0.1), 0px 2px 8px rgba(0, 0, 0, 0.06)',
                    border: '1px solid rgba(0, 0, 0, 0.05)',
                  },
                }}
              >
                {needsKYC || needsProfileCompletion
                  ? ''
                  : NAV_LINKS.filter(link => link.for === currentUser.role.toLowerCase()).map(
                      link => (
                        <MenuItem
                          key={link.href}
                          onClick={() => {
                            handleMenuClose();
                            navigate(link.href);
                          }}
                          className="flex items-center gap-1 mb-2! px-4 py-2! rounded-lg transition-all duration-200 hover:bg-[#F5F5F5] hover:text-[#004D4D] hover:rounded-lg mx-1 my-1"
                          sx={{
                            '&:hover': {
                              backgroundColor: '#F5F5F5',
                              borderRadius: '8px',
                            },
                          }}
                        >
                          <ListItemIcon sx={{ minWidth: '28px' }}>
                            <link.icon className="w-5 h-5 text-[#AD971F] transition-colors duration-200" />
                          </ListItemIcon>
                          <span className="text-sm font-outfit font-normal text-[#2E2E2E] transition-colors duration-200">
                            {link.label}
                          </span>
                        </MenuItem>
                      )
                    )}

                {!needsKYC &&
                  !needsProfileCompletion &&
                  NAV_LINKS.filter(link => link.for === currentUser.role.toLowerCase()).length >
                    0 && <Divider className="my-2 mx-2" />}

                <MenuItem
                  onClick={handleSignOut}
                  className="flex items-center gap-2 px-4 py-3 rounded-lg transition-all duration-200 hover:bg-red-50 hover:text-red-600 hover:rounded-lg mx-1 my-1"
                  sx={{
                    '&:hover': {
                      backgroundColor: '#FEF2F2',
                      borderRadius: '8px',
                      '& .MuiListItemIcon-root': {
                        color: '#DC2626',
                      },
                      '& span': {
                        color: '#DC2626',
                      },
                    },
                  }}
                >
                  <ListItemIcon sx={{ minWidth: '28px' }}>
                    <LogoutIcon
                      fontSize="small"
                      className="text-[#EF4444] transition-colors duration-200"
                    />
                  </ListItemIcon>
                  <span className="text-sm font-outfit font-normal text-[#2E2E2E] transition-colors duration-200">
                    Sign out
                  </span>
                </MenuItem>
              </Menu>
            </div>
          </div>
        </div>
      </nav>
    </header>
  );
}
