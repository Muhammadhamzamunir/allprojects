import React, { useEffect, useState } from 'react';
import MetricCard from '../../modules/molecules/metricCard';
import ExpandableDiv from '../../modules/molecules/expandableDiv';
import UpcomingBookingItem from '../../components/professional/bookingItems/UpcomingBookingItem';
import AcceptedBookingItem from '../../components/professional/bookingItems/AcceptedBookingItem';
import TodayBookingItem from '../../components/professional/bookingItems/TodayBookingItem';
import { useSearchParams } from 'react-router-dom';
import {
  useGetBookingsStatQuery,
  useGetUpcomingBookingsQuery,
  useGetAcceptedBookingsQuery,
  useGetTodaysBookingsQuery,
} from '../../store/api/professional/bookingApi';
import Loader from '../../modules/atoms/loader';

export default function BookingManagement() {
  const [searchParams] = useSearchParams();
  const activeTab = searchParams.get('tab') || null;
  const [expandedSection, setExpandedSection] = useState(null);
  const [isDesktop, setIsDesktop] = useState(false);
  const gapValue = '1.5rem';
  const [upcomingQuery, setUpcomingQuery] = useState({
    page: 1,
    limit: 10,
  });
  const [acceptedQuery, setAcceptedQuery] = useState({
    page: 1,
    limit: 10,
  });
  const [todayQuery, setTodayQuery] = useState({
    page: 1,
    limit: 10,
  });

  const { data: statsData, isLoading: isLoadingStats } = useGetBookingsStatQuery({});
  const {
    data: upcomingData,
    isLoading: isLoadingUpcoming,
    isFetching: isFetchingUpcoming,
  } = useGetUpcomingBookingsQuery(upcomingQuery);
  const {
    data: acceptedData,
    isLoading: isLoadingAccepted,
    isFetching: isFetchingAccepted,
  } = useGetAcceptedBookingsQuery(acceptedQuery);
  const {
    data: todayData,
    isLoading: isLoadingToday,
    isFetching: isFetchingToday,
  } = useGetTodaysBookingsQuery(todayQuery);

  useEffect(() => {
    const checkDesktop = () => {
      setIsDesktop(window.matchMedia('(min-width: 1024px)').matches);
    };
    checkDesktop();
    const mq = window.matchMedia('(min-width: 1024px)');
    mq.addEventListener('change', checkDesktop);
    return () => mq.removeEventListener('change', checkDesktop);
  }, []);

  useEffect(() => {
    if (activeTab) {
      setExpandedSection(activeTab);
    }
  }, [activeTab]);

  const widths = {
    metric: `calc((100% - (2 * ${gapValue})) / 3)`,
    upcoming: `calc((2 * ((100% - (2 * ${gapValue})) / 3)) + ${gapValue})`,
    half: `calc((100% - ${gapValue}) / 2)`,
  };

  const collapsedHeight = '486px';
  const expandedHeight = '998px';
  const containerHeight = expandedHeight;

  const getDesktopStyle = section => {
    if (!isDesktop) return {};

    const isTarget = expandedSection === section;
    const isHidden = expandedSection && !isTarget;

    const base = {
      position: 'absolute',
      transition: 'all 500ms ease-in-out',
      opacity: isHidden ? 0 : 1,
      pointerEvents: isHidden ? 'none' : 'auto',
    };

    if (section === 'metric') {
      return {
        ...base,
        top: '0',
        left: '0',
        width: widths.metric,
        height: collapsedHeight,
      };
    }

    let position = {};
    let collapsedWidth = widths.half;
    switch (section) {
      case 'upcoming':
        position = { top: '0', right: '0' };
        collapsedWidth = widths.upcoming;
        break;
      case 'accepted':
        position = { bottom: '0', left: '0' };
        break;
      case 'today':
        position = { bottom: '0', right: '0' };
        break;
      default:
        position = {};
    }

    return {
      ...base,
      ...position,
      width: isTarget ? '100%' : collapsedWidth,
      height: isTarget ? expandedHeight : collapsedHeight,
      zIndex: isTarget ? 10 : 0,
    };
  };

  if (isLoadingStats) {
    return (
      <div className="w-full flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  const getMobileStyle = section => {
    if (isDesktop) return {};
    
    // Metric card should always be visible on mobile
    if (section === 'metric') {
      return {
        transition: 'all 500ms ease-in-out',
        width: '100%',
      };
    }
    
    const isTarget = expandedSection === section;
    const isHidden = expandedSection && !isTarget;
    
    return {
      display: isHidden ? 'none' : 'block',
      transition: 'all 500ms ease-in-out',
      minHeight: isTarget ? 'calc(100vh - 120px)' : 'auto',
      width: '100%',
    };
  };

  return (
    <div
      className={`relative w-full ${isDesktop ? ' h-full' : 'flex flex-col gap-3 sm:gap-4 min-h-screen'}`}
      style={isDesktop ? { height: containerHeight } : {}}
    >
      <div style={{ ...getDesktopStyle('metric'), ...getMobileStyle('metric') }}>
        <MetricCard
          title="Total Bookings"
          value={statsData?.data?.totalBookingsCountMonthly?.toString() || 0}
          subtitle="From this month"
          variant="accent"
          className="w-full min-h-auto! h-full!"
        />
      </div>

      <div 
        style={{ ...getDesktopStyle('upcoming'), ...getMobileStyle('upcoming') }} 
        className={isDesktop ? 'overflow-hidden' : ''}
      >
        <ExpandableDiv
          isLoading={isLoadingUpcoming}
          isFetching={isFetchingUpcoming}
          title="Upcoming Bookings"
          variant="secondary"
          maxHeight="370px"
          isExpanded={expandedSection === 'upcoming'}
          onToggle={() => setExpandedSection(expandedSection === 'upcoming' ? null : 'upcoming')}
          onLoadMore={() => {
            const hasNext = upcomingData?.pagination?.hasNext;
            const isFetching = isFetchingUpcoming;
            if (hasNext && !isFetching) {
              setUpcomingQuery(prev => ({
                page: prev.page + 1,
                limit: prev.limit,
              }));
            }
          }}
        >
          <div className="flex flex-col gap-2 sm:gap-[10px] pr-1 sm:pr-2">
            {upcomingData?.data?.length > 0 ? (
              upcomingData.data.map(booking => (
                <UpcomingBookingItem key={booking._id} booking={booking} subServices={booking.subServices} />
              ))
            ) : !isLoadingUpcoming ? (
              <div className="text-center text-[#1C1C1C] font-medium text-sm sm:text-base bg-white rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-8 sm:py-12 md:py-16">
                No upcoming bookings
              </div>
            ) : null}
          </div>
        </ExpandableDiv>
      </div>

      <div style={{ ...getDesktopStyle('accepted'), ...getMobileStyle('accepted') }}>
        <ExpandableDiv
          isLoading={isLoadingAccepted}
          isFetching={isFetchingAccepted}
          title="Accepted Bookings"
          variant="secondary"
          maxHeight="400px"
          isExpanded={expandedSection === 'accepted'}
          onToggle={() => setExpandedSection(expandedSection === 'accepted' ? null : 'accepted')}
          onLoadMore={() => {
            const hasNext = acceptedData?.pagination?.hasNext;
            const isFetching = isFetchingAccepted;
            if (hasNext && !isFetching) {
              setAcceptedQuery(prev => ({
                page: prev.page + 1,
                limit: prev.limit,
              }));
            }
          }}
        >
          <div className="flex flex-col gap-2 sm:gap-3 md:gap-[12px] pr-1 sm:pr-2">
            {acceptedData?.data?.length > 0 ? (
              acceptedData.data.map(booking => (
                <AcceptedBookingItem key={booking._id} booking={booking} subServices={booking.subServices} />
              ))
            ) : !isLoadingAccepted ? (
              <div className="text-center text-[#1C1C1C] font-medium text-sm sm:text-base bg-white rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-8 sm:py-12 md:py-16">
                No accepted bookings
              </div>
            ) : null}
          </div>
        </ExpandableDiv>
      </div>

      <div style={{ ...getDesktopStyle('today'), ...getMobileStyle('today') }}>
        <ExpandableDiv
          isLoading={isLoadingToday}
          isFetching={isFetchingToday}
          title="Today's Bookings"
          variant="primary"
          maxHeight="400px"
          isExpanded={expandedSection === 'today'}
          onToggle={() => setExpandedSection(expandedSection === 'today' ? null : 'today')}
          onLoadMore={() => {
            const hasNext = todayData?.pagination?.hasNext;
            const isFetching = isFetchingToday;
            if (hasNext && !isFetching) {
              setTodayQuery(prev => ({
                page: prev.page + 1,
                limit: prev.limit,
              }));
            }
          }}
        >
          <div className="flex flex-col gap-2 sm:gap-3 md:gap-[12px] pr-1 sm:pr-2">
            {todayData?.data?.length > 0 ? (
              todayData.data.map(booking => (
                <TodayBookingItem key={booking._id} booking={booking} subServices={booking.subServices} />
              ))
            ) : !isLoadingToday ? (
              <div className="text-center text-white font-medium text-sm sm:text-base bg-white/10 rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-8 sm:py-12 md:py-16">
                No bookings today
              </div>
            ) : null}
          </div>
        </ExpandableDiv>
      </div>
    </div>
  );
}
