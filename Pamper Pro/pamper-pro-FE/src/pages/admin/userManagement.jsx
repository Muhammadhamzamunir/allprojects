import MetricCardsGrid from '../../components/admin/userManagement/metricCardsGrid';
import { ProfessionalTable } from '../../components/admin/userManagement/professionalTable';
import { ClientsTable } from '../../components/admin/userManagement/clientsTable';
import { SuspendedProfessionalTable } from '../../components/admin/userManagement/suspendedProfessionalTable';
import { useLocation, useNavigate } from 'react-router-dom';
import { useEffect, useMemo, useState, useRef } from 'react';
import { useGetAdminUserManagmentStatsQuery } from '../../store/api/admin/professionalApi';
import Loader from '../../modules/atoms/loader';
const TAB_IDS = ['professionals', 'clients', 'reviews', 'suspended'];

const UserManagement = () => {
  const navigate = useNavigate();
  const location = useLocation();
  const initialTab = (() => {
    const hash = (location.hash || '').replace('#', '');
    return TAB_IDS.includes(hash) ? hash : 'professionals';
  })();

  const [activeTab, setActiveTab] = useState(initialTab);
  const tableRef = useRef(null);
  const { data: userManagementStats, isLoading } = useGetAdminUserManagmentStatsQuery();

  useEffect(() => {
    const hash = (location.hash || '').replace('#', '');
    if (!hash) {
      navigate('#professionals', { replace: true });
      setActiveTab('professionals');
      return;
    }
    if (TAB_IDS.includes(hash) && hash !== activeTab) {
      setActiveTab(hash);
    }
  }, [location.hash, navigate, activeTab]);

  const scrollToSection = () => {
    tableRef.current?.scrollIntoView({
      behavior: 'smooth',
      block: 'start',
    });
  };

  const handleTabChange = tab => {
    if (!TAB_IDS.includes(tab)) return;
    if (tab === 'reviews') {
      navigate('/admin/reviews', { replace: true });
      return;
    }
    scrollToSection();
    setActiveTab(tab);
    navigate(`#${tab}`, { replace: true });
  };

  const metricCards = useMemo(
    () => [
      {
        id: 1,
        title: 'Total Professionals',
        value: userManagementStats?.data?.totalVerifiedProfessionals || 0,
        subtitle: 'Total verified professionals',
        variant: 'accent',
        colSpan: 8,
        type: 'professionals',
      },
      {
        id: 2,
        title: 'Clients',
        value: userManagementStats?.data?.totalVerifiedClients || 0,
        subtitle: 'Registered clients',
        variant: 'light',
        colSpan: 4,
        type: 'clients',
      },
      {
        id: 3,
        title: 'Disputed Reviews',
        value: userManagementStats?.data?.totalDisputedReviews || '0',
        subtitle: 'Total Disputed Reviews',
        variant: 'light',
        colSpan: 4,
        type: 'reviews',
      },
      {
        id: 4,
        title: 'Suspended Accounts',
        value: userManagementStats?.data?.suspendedUser || 0,
        subtitle: 'Total Suspended Accounts',
        variant: 'light',
        colSpan: 8,
        type: 'suspended',
      },
    ],
    [userManagementStats]
  );
  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="space-y-8">
      <MetricCardsGrid cards={metricCards} onCardClick={handleTabChange} />
      <div ref={tableRef}>
        {activeTab === 'professionals' && <ProfessionalTable />}
        {activeTab === 'clients' && <ClientsTable />}
        {activeTab === 'reviews' && <ReviewsTable />}
        {activeTab === 'suspended' && <SuspendedProfessionalTable />}
      </div>
    </div>
  );
};

export default UserManagement;
