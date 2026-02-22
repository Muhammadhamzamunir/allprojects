import { Outlet } from 'react-router-dom';
import ProtectedNavbar from '../components/layout/client/protectedNavbar';
import Footer from '../components/layout/footer';
export default function ClientLayout() {
  return (
    <>
      <div className="lg:hidden  min-h-screen text-[#0A2E2E] flex flex-col lg:flex-row max-w-full overflow-x-hidden">
        <div className="flex items-center justify-between gap-4 pt-6">
          <ProtectedNavbar />
        </div>
        <div className="flex-1 flex flex-col px-4 py-4 min-w-0">
          <main className="flex-1">
            <Outlet />
          </main>
        </div>
      </div>
      <div className="hidden lg:flex text-[#0A2E2E] flex-col lg:flex-row max-w-full overflow-x-hidden">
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
