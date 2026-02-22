import { Outlet, useLocation, useNavigate } from 'react-router-dom';

export default function SettingsLayout({ menuItems = [] }) {
  const location = useLocation();
  const navigate = useNavigate();

  const title = pathname.split('/').pop();
  return (
    <div className="flex h-[calc(100vh-120px)] overflow-hidden">
      <div className="hidden md:block w-64 bg-[#F3F3F3] border-r border-[#E0E0E0] overflow-y-auto flex-shrink-0">
        <nav className="p-4">
          {menuItems.map(item => {
            const isActive = location.pathname === item.path;
            const Icon = item.icon;

            return (
              <button
                key={item.id || item.path}
                onClick={() => navigate(item.path)}
                className={`w-full mb-2 px-4 py-3 rounded-lg flex items-center gap-3 transition-colors ${
                  isActive
                    ? 'bg-white text-[#0A2E2E] shadow-sm'
                    : 'text-[#6F6F6F] hover:bg-white/50'
                }`}
              >
                {Icon && (
                  <span className={isActive ? 'text-[#AD971F]' : 'text-[#6F6F6F]'}>
                    <Icon className="w-5 h-5" />
                  </span>
                )}
                <span className="text-sm font-medium">{item.label}</span>
              </button>
            );
          })}
        </nav>
      </div>

      <main className="flex-1 overflow-y-auto bg-[#F3F3F3]">
        <div className="p-6">
          <Outlet />
        </div>
      </main>
    </div>
  );
}
