import { Outlet, useLocation, useNavigate } from 'react-router-dom';
import BackArrow from '../components/svgIcons/backArrow';
/**
 * Reusable Secondary Sidebar Layout Component
 * @param {Object} props
 * @param {Array} props.menuItems - Array of menu items with { id, label, path, icon }
 * @param {string} props.sidebarWidth - Width of the sidebar (default: 'w-64')
 * @param {React.ReactNode} props.children - Optional children to render instead of Outlet
 */
export default function SecondarySidebarLayout({
  menuItems = [],
  sidebarWidth = 'lg:w-72 w-full',
  children,
  title,
  isBackButton = true,
}) {
  const location = useLocation();
  const navigate = useNavigate();

  return (
    <>
      <div className="flex items-center mb-3">
        {isBackButton && (
          <button onClick={() => navigate(-1)} className="flex items-center gap-2 cursor-pointer shrink-0">
            <BackArrow className="w-5 h-5 sm:w-6 sm:h-6 rotate-270" />
          </button>
        )}

        <h2
          className={`text-xl sm:text-2xl md:text-[26px] lg:text-[28px] font-medium text-black font-outfit ${isBackButton ? 'lg:px-6' : ''}`}
        >
          {title}
        </h2>
      </div>
      <div className="flex flex-col lg:flex-row ">
        <div
          className={`block ${sidebarWidth} rounded-xl sm:rounded-2xl bg-[#E6EDED] overflow-y-auto lg:sticky top-0 h-full mb-4 lg:mb-0`}
        >
          <nav className="p-3 sm:p-4 space-y-2">
            {menuItems.map(item => {
              const isActive =
                location.pathname === item.path || location.pathname.startsWith(item.path + '/');
              const Icon = item.icon;

              return (
                <button
                  key={item.id || item.path}
                  onClick={() => navigate(item.path)}
                  style={{
                    fontWeight: 900,
                  }}
                  className={`w-full px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm md:text-[14px] font-outfit rounded-lg sm:rounded-xl cursor-pointer flex items-center gap-2 sm:gap-3 transition-colors ${
                    isActive ? 'bg-white text-[#2E2E2E] ' : 'text-[#2E2E2E] hover:bg-white/50'
                  }`}
                >
                  {Icon && (
                    <span className="text-[#AD971F] flex items-center justify-center shrink-0">
                      {/* Render icon - handle both component, function, and custom SVG */}
                      {typeof Icon === 'function' ? (
                        Icon.prototype && Icon.prototype.isReactComponent ? (
                          <Icon className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                        ) : (
                          <Icon className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                        )
                      ) : (
                        Icon
                      )}
                    </span>
                  )}
                  <span className="text-xs sm:text-sm md:text-[14px] font-normal! font-outfit">{item.label}</span>
                </button>
              );
            })}
          </nav>
        </div>

        <main className="flex-1 overflow-visible lg:px-6 lg:pr-0 mt-6 lg:mt-0">
          {children || <Outlet />}
        </main>
      </div>
    </>
  );
}
