import { Outlet } from 'react-router-dom';
import ProtectedNavbar from '../components/layout/protectedNavbar';
import Sidebar from '../components/layout/sidebar';
import { professionalNavItems } from '../data/navigation/professionalNav';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../store/slices/authSlice';
import { selectProfileComplete } from '../store/slices/professionalProfileSlice';

export default function ProfessionalLayout() {
  const user = useSelector(selectCurrentUser);
  const needsKYC = user && user.role.toLowerCase() === 'professional' && !user.kycVerified;

  // Get profile completion status from Redux (set by guard)
  const profileComplete = useSelector(selectProfileComplete);
  const needsProfileCompletion = !needsKYC && !profileComplete;

  return (
    <>
      <div className="lg:hidden min-h-screen text-[#0A2E2E] flex flex-col lg:flex-row max-w-full overflow-x-hidden">
        <div className="flex items-center justify-between gap-4 pt-6">
          {needsKYC || needsProfileCompletion ? '' : <Sidebar menuItems={professionalNavItems} />}
          <ProtectedNavbar />
        </div>
        <div className="flex-1 flex flex-col px-4 py-4 min-w-0">
          <main className="flex-1">
            <Outlet />
          </main>
        </div>
      </div>
      <div className="hidden lg:flex min-h-screen text-[#0A2E2E] flex-col lg:flex-row max-w-full overflow-x-hidden">
        {needsKYC || needsProfileCompletion ? '' : <Sidebar menuItems={professionalNavItems} />}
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
