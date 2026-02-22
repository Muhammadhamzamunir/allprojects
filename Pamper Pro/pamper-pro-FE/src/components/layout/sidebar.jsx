import { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import MenuIcon from '@mui/icons-material/Menu';
import CloseIcon from '@mui/icons-material/Close';
import ArrowRightIcon from '@mui/icons-material/ArrowRight';
import logo1 from '/landingPage/logolight.png';
import logo2 from '/landingPage/logo1.svg';
import Arrow from '../svgIcons/arrow';
import Can from '../auth/can';
/**
 * Reusable Sidebar Component
 * @param {Array} menuItems - Array of menu items with structure: { icon: ReactComponent, name: string, link: string }
 * @param {boolean} defaultCollapsed - Whether sidebar should be collapsed by default (default: false)
 */
const Sidebar = ({ menuItems = [], defaultCollapsed = false }) => {
  // Initialize isMobile based on window width immediately
  const [isCollapsed, setIsCollapsed] = useState(defaultCollapsed);
  const [isMobileOpen, setIsMobileOpen] = useState(false);
  const [isMobile, setIsMobile] = useState(() => {
    // Check if we're in browser environment
    // Hide sidebar on mobile and tablet (< 1024px)
    if (typeof window !== 'undefined') {
      return window.innerWidth < 1024;
    }
    return false;
  });
  const location = useLocation();

  // Handle mobile/tablet view - sidebar hidden on < 1024px
  useEffect(() => {
    const checkMobile = () => {
      const mobile = window.innerWidth < 1024;
      setIsMobile(mobile);
      if (mobile) {
        // On mobile/tablet, always show expanded when open (no collapse functionality)
        setIsCollapsed(false);
        // Don't reset isMobileOpen on resize if it's already open - preserve state
      } else {
        // On desktop, reset mobile open state
        if (isMobileOpen) {
          setIsMobileOpen(false);
        }
      }
    };

    // Check immediately
    checkMobile();
    window.addEventListener('resize', checkMobile);
    return () => window.removeEventListener('resize', checkMobile);
  }, [isMobileOpen]);

  const isActive = (link, allLinks) => {
    // Remove hash from pathname for comparison
    const pathname = location.pathname.split('#')[0];

    // Exact match
    if (pathname === link) return true;

    // Check if pathname is a sub-route of this link
    if (link !== '/' && pathname.startsWith(link + '/')) {
      // But only mark as active if no other menu item has a longer matching path
      const matchingLinks = allLinks.filter(
        l => pathname === l || (l !== '/' && pathname.startsWith(l + '/'))
      );
      // Find the longest matching link
      const longestMatch = matchingLinks.reduce(
        (longest, current) => (current.length > longest.length ? current : longest),
        ''
      );
      // Only mark as active if this is the longest match
      return link === longestMatch;
    }

    return false;
  };

  const toggleCollapse = () => {
    if (!isMobile) {
      setIsCollapsed(!isCollapsed);
    }
  };

  const handleMenuClick = () => {
    if (isMobile) {
      setIsMobileOpen(false);
    }
  };

  return (
    <>
      {/* Desktop spacer to keep content aligned with fixed sidebar */}
      {!isMobile && (
        <div
          aria-hidden="true"
          className={`hidden lg:block shrink-0 transition-[width] duration-300 ${
            isCollapsed ? 'w-28' : 'w-72'
          }`}
        />
      )}

      {/* Mobile/Tablet: Hamburger menu button with logo when sidebar is closed */}
      {isMobile && !isMobileOpen && (
        <div className="min-w-36 px-3">
          <button
            onClick={e => {
              e.preventDefault();
              e.stopPropagation();
              setIsMobileOpen(true);
            }}
            onTouchStart={e => {
              // Ensure touch events work on mobile
              e.stopPropagation();
            }}
            className="w-full flex items-center justify-between gap-3 bg-white border border-[#D2D2D2] px-4 py-3 rounded-full shadow-sm hover:shadow-md transition-all duration-200 touch-manipulation"
            aria-label="Open menu"
            type="button"
            style={{ WebkitTapHighlightColor: 'transparent' }}
          >
            <div className="flex items-center gap-3">
              <MenuIcon className="text-[#0A2E2E] w-6 h-6" />
              <img
                src={logo1}
                alt="PamperPro Logo"
                className="h-6 w-auto object-contain pointer-events-none select-none"
              />
            </div>
          </button>
        </div>
      )}

      {/* Mobile Overlay - Always render but control visibility */}
      <div
        className={`fixed inset-0 bg-black/50 transition-opacity duration-300 ${
          isMobile && isMobileOpen
            ? 'opacity-100 z-40 pointer-events-auto'
            : 'opacity-0 z-0 pointer-events-none'
        }`}
        onClick={() => {
          if (isMobile) {
            setIsMobileOpen(false);
          }
        }}
        onTouchStart={e => {
          if (isMobile && isMobileOpen) {
            e.stopPropagation();
          }
        }}
      />

      <aside
        style={{ zIndex: 100 }}
        className={`fixed ${!isMobile ? 'left-5 top-5 bottom-5' : 'left-0 top-0 h-full'} bg-[#F9F9F9]! transition-transform duration-300 lg:rounded-[20px] shadow-md lg:shadow-none ${
          isMobile
            ? isMobileOpen
              ? 'w-72 z-50 translate-x-0'
              : 'w-72 -translate-x-full z-0'
            : isCollapsed
              ? 'w-28 z-50'
              : 'w-72 z-50'
        }`}
      >
        <div className="flex flex-col min-h-screen max-h-full">
          <div
            className={`flex flex-col-reverse  ${isCollapsed && !isMobile ? 'justify-center' : 'justify-between md:gap-0 gap-4'} ${isCollapsed ? 'p-4  py-8' : 'p-8 pr-3'}`}
          >
            <div
              className={`flex items-center gap-2 transition-all duration-300 ${isCollapsed ? 'md:gap-0' : ''}`}
            >
              <img
                src={logo1}
                alt="PamperPro Logo Wordmark"
                className={`h-7 w-auto object-contain  transition-all duration-300 ${isCollapsed ? 'md:w-full' : ''}`}
              />
              {(!isCollapsed || isMobile) && (
                <img
                  src={logo2}
                  alt="PamperPro Symbol"
                  className="h-7 w-auto object-contain invert"
                />
              )}
            </div>
            <div className="flex items-end justify-end lg:justify-start gap-2">
              {isMobile && isMobileOpen && (
                <button
                  onClick={e => {
                    e.preventDefault();
                    e.stopPropagation();
                    setIsMobileOpen(false);
                  }}
                  className="p-1 rounded-full hover:bg-[#E4E4E4] active:bg-[#E4E4E4] transition-colors"
                  aria-label="Close sidebar"
                  type="button"
                  style={{ zIndex: 100 }}
                >
                  <CloseIcon className="text-gray-600" />
                </button>
              )}
            </div>
          </div>

          {/* Menu Items */}
          <nav className="flex-1 overflow-y-auto py-4">
            <ul className="space-y-5 px-3">
              {menuItems.map((item, index) => {
                const allLinks = menuItems.map(mi => mi.link);
                const active = isActive(item.link, allLinks);
                const IconComponent = item.icon;

                return (
                  <li key={index}>
                    <Can permission={item.permission} action="view">
                      <Link
                        to={item.link}
                        onClick={handleMenuClick}
                        className={`flex items-center ${isCollapsed && !isMobile ? 'justify-center' : 'gap-3'} px-4 py-3 rounded-lg transition-all duration-200 ${
                          active
                            ? 'bg-[#E4E4E4] text-[#AD971F]'
                            : 'text-[#888888] hover:bg-[#E4E4E4]/50'
                        }`}
                        title={isCollapsed && !isMobile ? item.name : ''}
                      >
                        <span
                          className="shrink-0 flex items-center justify-center"
                          style={{
                            '--icon-color': active ? '#AD971F' : '#888888',
                          }}
                        >
                          <div
                            className="[&_svg_path]:!fill-[var(--icon-color)]"
                            style={{
                              color: active ? '#AD971F' : '#888888',
                            }}
                          >
                            <IconComponent className="w-5 h-5" />
                          </div>
                        </span>
                        <span
                          className={`font-normal text-[16px] font-outfit whitespace-nowrap transition-all duration-200 ease-in-out ${
                            !isCollapsed || isMobile
                              ? 'opacity-100 translate-x-0 max-w-[200px]'
                              : 'opacity-0 -translate-x-2 max-w-0 overflow-hidden'
                          }`}
                        >
                          {item.name}
                        </span>
                      </Link>
                    </Can>
                  </li>
                );
              })}
            </ul>
          </nav>

          {!isMobile && (
            <div className="mt-auto mb-16 mx-3">
              <button
                onClick={toggleCollapse}
                className="w-full flex items-center justify-center p-2 py-12 rounded-xl bg-[#E4E4E4] transition-colors cursor-pointer"
                aria-label={isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'}
              >
                <Arrow
                  className={`w-5 h-5 text-gray-600! transition-transform duration-300 ${
                    isCollapsed ? '' : ''
                  }`}
                />
              </button>
            </div>
          )}
        </div>
      </aside>
    </>
  );
};

export default Sidebar;
