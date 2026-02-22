import { Outlet, useLocation, useNavigate } from 'react-router-dom';
import BackArrow from '../components/svgIcons/backArrow';
import {User as UserIcon} from '../components/svgIcons/user';
import {Booking as BookingIcon} from '../components/svgIcons/booking';
import {HeartSimple as HeartIcon} from '../components/svgIcons/heart';
import {Subscription as SubscriptionIcon} from '../components/svgIcons/subscription';
import {Setting as SettingIcon} from '../components/svgIcons/setting';
/**
 * Reusable Client Secondary Sidebar Layout Component
 * @param {Object} props
 * @param {Array} props.menuItems - Array of menu items with { id, label, path, icon }
 * @param {string} props.sidebarWidth - Width of the sidebar (default: 'lg:w-[269px] w-full')
 * @param {React.ReactNode} props.children - Optional children to render instead of Outlet
 * @param {string} props.backgroundColor - Background color of the sidebar (default: '#FFFFFF')
 * @param {string} props.borderColor - Border color of the sidebar (default: '#E4E4E4')
 * @param {number} props.borderWidth - Border width in pixels (default: 2)
 */

const CLIENT_SECONDARY_LAYOUT_MENU_ITEMS = [
  {
    label: 'Profile',
    path: '/client/profile',
    icon: UserIcon,
  },
  {
    label: 'Bookings',
    path: '/client/bookings',
    icon: BookingIcon,
  },
  {
    label: 'Favorites',
    path: '/client/favorites',
    icon: HeartIcon,
  },
  // {
  //   label: 'Subscriptions',
  //   path: '/client/subscriptions',
  //   icon: SubscriptionIcon,
  // },
  {
    label: 'Settings',
    path: '/client/settings',
    icon: SettingIcon,
  },
];
export default function ClientSecondaryLayout({
  menuItems = CLIENT_SECONDARY_LAYOUT_MENU_ITEMS,
  sidebarWidth = 'lg:w-[269px] w-full',
  children,
  title,
  isBackButton = true,
  backgroundColor = '#FFFFFF',
  borderColor = '#E4E4E4',
  borderWidth = 2,
}) {
  const location = useLocation();
  const navigate = useNavigate();

  return (
    <>
      <div className="flex flex-col lg:flex-row">
        <div
          className={`block ${sidebarWidth} rounded-[18px] overflow-y-auto lg:sticky top-12 hidden! md:flex!`}
          style={{
            backgroundColor,
            border: `${borderWidth}px solid ${borderColor}`,
            minHeight: '70vh',
            maxHeight: '70vh',
            display: 'flex',
            flexDirection: 'column',
          }}
        >
          <nav className="flex flex-col justify-between flex-1" style={{ padding: '34px 14px', gap: '10px' }}>
            <div className="flex flex-col" style={{ gap: '11px' }}>
              {menuItems.map(item => {
                const isActive =
                  location.pathname === item.path || 
                  (item.path && location.pathname.startsWith(item.path + '/'));
                const Icon = item.icon;

                return (
                  <button
                    key={item.id || item.path}
                    onClick={() => item.path && navigate(item.path)}
                    className={`w-full cursor-pointer flex items-center transition-colors rounded-[8px] ${
                      isActive ? 'bg-[#F3F3F3]' : 'hover:bg-[#F3F3F3]/50'
                    }`}
                    style={{
                      padding: '12px 12px',
                      gap: '12px',
                    }}
                  >
                    {Icon && (
                      <span className="text-[#AD971F] flex items-center justify-center" style={{ width: '15px', height: '15px' }}>
                        {typeof Icon === 'function' ? (
                          <Icon className="w-[16px] h-[16px]" />
                        ) : (
                          Icon
                        )}
                      </span>
                    )}
                    <span 
                      className="font-outfit font-normal text-[#2E2E2E]"
                      style={{
                        fontSize: '14px',
                        lineHeight: '1.26em',
                        letterSpacing: '-0.02em',
                      }}
                    >
                      {item.label}
                    </span>
                  </button>
                );
              })}
            </div>
            
            {/* Help & Support Link */}
            <div className="mt-auto">
              <button
                onClick={() => navigate('/client/help-support')}
                className="w-full text-left cursor-pointer hover:opacity-80 transition-opacity"
              >
                <span 
                  className="font-outfit font-normal text-[#1C1C1C]"
                  style={{
                    fontSize: '10px',
                    lineHeight: '1.26em',
                  }}
                >
                  Help & Support
                </span>
              </button>
            </div>
          </nav>
        </div>

        <main className="flex-1 overflow-hidden lg:pl-16 mt-6 lg:mt-0 min-w-0">
          <div className="w-full max-w-full overflow-hidden">
            {children || <Outlet />}
          </div>
        </main>
      </div>
    </>
  );
}
