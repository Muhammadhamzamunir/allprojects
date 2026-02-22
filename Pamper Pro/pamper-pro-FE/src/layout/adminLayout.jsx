import { Outlet } from 'react-router-dom';
import ProtectedNavbar from '../components/layout/protectedNavbar';
import Sidebar from '../components/layout/sidebar';
import { adminNavItems } from '../data/navigation/adminNav';

export default function AdminLayout() {
  return (
    <>
      <div className="lg:hidden min-h-screen text-[#0A2E2E] flex flex-col lg:flex-row max-w-full overflow-x-hidden">
        <div className="flex items-center justify-between pt-6">
          <Sidebar menuItems={adminNavItems} />
          <ProtectedNavbar />
        </div>
        <div className="flex-1 flex flex-col px-4 py-4 min-w-0">
          <main className="flex-1">
            <Outlet />
          </main>
        </div>
      </div>
      <div className="hidden lg:flex min-h-screen text-[#0A2E2E] flex-col lg:flex-row max-w-full overflow-x-hidden">
        <Sidebar menuItems={adminNavItems} />
        <div className="flex-1 flex flex-col px-6 py-6 min-w-0">
          <ProtectedNavbar />
          <main className="flex-1 min-w-0">
            <section className="flex-1 py-6 px-4 min-w-0">
              <Outlet />
            </section>
          </main>
        </div>
      </div>
    </>
  );
}
