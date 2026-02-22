import { useMemo, useState } from 'react';
import { useEffect } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useLocation, useNavigate } from 'react-router-dom';
import { logout } from '../../../store/slices/authSlice';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { Menu, MenuItem, ListItemIcon, Divider } from '@mui/material';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import LogoutIcon from '@mui/icons-material/Logout';
import logo from '/landingPage/logolight.png';
import logo1 from '/landingPage/logo1.svg';
import { User as UserIcon } from '../../svgIcons/user';
import { Booking as BookingIcon } from '../../svgIcons/booking';
import { HeartSimple as HeartIcon } from '../../svgIcons/heart';
import { Subscription as SubscriptionIcon } from '../../svgIcons/subscription';
import { Setting as SettingIcon } from '../../svgIcons/setting';
import Location from '../../client/dashboard/location';
import LocationIcon from '../../svgIcons/location';
import { Home as HomeIcon } from '../../svgIcons/home';
export default function ProtectedNavbar() {
  const [anchorEl, setAnchorEl] = useState(null);
  const [menuOpen, setMenuOpen] = useState(false);
  const location = useLocation();
  const currentPathname = useMemo(() => location.pathname, [location.pathname]);
  const handleMenuOpen = event => {
    setAnchorEl(event.currentTarget);
    setMenuOpen(true);
  };

  const handleMenuClose = () => {
    setAnchorEl(null);
    setMenuOpen(false);
  };

  const handleSignOut = () => {
    dispatch(logout());
    navigate('/');
  };


  const dispatch = useDispatch();
  const navigate = useNavigate();

  const user = useSelector(selectCurrentUser);
  const displayName = user?.name;
  const displayEmail = user?.email;
  const avatarUrl = user?.avatarUrl;
  const initials = displayName
    ?.split(' ')
    .map(name => name[0])
    .join('');
  const NAV_LINKS = [
    {
      label: 'Dashboard',
      href: '/client',
      icon: HomeIcon,
    },
     {
      label: 'Profile',
      href: '/client/profile',
      icon: UserIcon,
    },
    {
      label: 'Bookings',
      href: '/client/bookings',
      icon: BookingIcon,
    },
    {
      label: 'Favorites',
      href: '/client/favorites',
      icon: HeartIcon,
    },
    // {
    //   label: 'Subscriptions',
    //   href: '/client/subscriptions',
    //   icon: SubscriptionIcon,
    // },
    {
      label: 'Settings',
      href: '/client/settings',
      icon: SettingIcon,
    },
  ];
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
    <div className="flex items-center justify-between px-3 lg:px-0 w-full">
      <div className='flex justify-start'>
        <div
          onClick={() => navigate('/client')}
          className={`flex items-center gap-2 transition-all cursor-pointer duration-300 rounded-full p-4 bg-[#FAFAFA] py-2 lg:py-4 shadow-sm lg:shadow-none`}
        >
          <img
            src={logo}
            alt="PamperPro Logo Wordmark"
            className={`min-h-7 min-w-7 w-auto object-contain  transition-all duration-300`}
          />
          <img src={logo1} alt="PamperPro Symbol" className="h-7 hidden lg:block w-auto object-contain invert" />
        </div>
      </div>
      <div className='hidden lg:block'>
        <Location
          onLocationChange={locationData => {
          }}
          onViewMap={() => {
            navigate('/client/search?view=map');
          }}
        />
      </div>
      <div className="flex items-center gap-2 justify-end lg:justify-between w-full lg:w-auto ">
        <div className='block lg:hidden'>
          <Location
            onLocationChange={locationData => {
            }}
            onViewMap={() => {
              navigate('/client/search?view=map');
            }}
          />
        </div>
        <div className="flex justify-end">
          <button
            onClick={handleMenuOpen}
            className="flex w-full items-center gap-3 lg:border lg:border-[#D2D2D2] rounded-[999px] lg:px-2 lg:pr-4 py-1.5 sm:w-auto cursor-pointer!"
            type="button"
          >
            {user?.profile?.profilePicture ? (
              <img
                src={user?.profile?.profilePicture}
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
            {NAV_LINKS.length === 0
              ? ''
              : NAV_LINKS.map(link => (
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
              ))}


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
            {NAV_LINKS.length > 0 && (
              <Divider className="my-2 mx-2" />
            )}
            <MenuItem
              onClick={() => navigate('/client/help-support')}
              className="flex items-center px-4 py-3 rounded-lg transition-all duration-200 hover:bg-[#F5F5F5] hover:rounded-lg mx-1 my-1"
              sx={{
                '&:hover': {
                  backgroundColor: '#F5F5F5',
                  borderRadius: '8px',
                },
              }}
            >
              <span className="text-xs font-outfit font-normal text-[#1C1C1C] transition-colors duration-200">
                Help & Support
              </span>
            </MenuItem>
            <MenuItem
              onClick={() => navigate('/client/privacy-policy')}
              className="flex items-center px-4 py-3 rounded-lg transition-all duration-200 hover:bg-[#F5F5F5] hover:rounded-lg mx-1 my-1"
              sx={{
                '&:hover': {
                  backgroundColor: '#F5F5F5',
                  borderRadius: '8px',
                },
              }}
            >
              <span className="text-xs font-outfit font-normal text-[#1C1C1C] transition-colors duration-200">
                Privacy Policy
              </span>
            </MenuItem>
          </Menu>
        </div>
      </div>
    </div>
  );
}
