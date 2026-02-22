import React, { useState } from 'react';
import { useSelector } from 'react-redux';
import { useNavigate } from 'react-router-dom';
import { selectCurrentUser } from '../../store/slices/authSlice';
import MetricCard from '../../modules/molecules/metricCard';
import BookingsBarChart from '../../components/admin/bookingsBarChart';
import EarningsDonutChart from '../../components/professional/earningsDonutChart';
import BookingsTable from '../../components/professional/bookingsTable';
import BookingDetailModal from '../../modules/molecules/bookingDetailModal';
import Button from '../../modules/atoms/button';
import IconButton from '../../modules/molecules/iconButton';
import { Calender as CalendarIcon } from '../../components/svgIcons/calender';
import useGetGreetings from '../../hooks/useGetGreetings';
import { getColSpanClass } from '../../utils/gridUtils';
// import { Calendar as CalendarIcon } from '../../components/svgIcons/calender';

// Sample data - replace with API calls
const revenueData = [
  { month: 'Jun', bookings: 12, revenue: 320 },
  { month: 'Jul', bookings: 11, revenue: 360 },
  { month: 'Aug', bookings: 18, revenue: 420 },
  { month: 'Sep', bookings: 16, revenue: 390 },
  { month: 'Oct', bookings: 20, revenue: 450 },
  { month: 'Nov', bookings: 17, revenue: 410 },
  { month: 'Dec', bookings: 15, revenue: 380 },
  { month: 'Jan', bookings: 19, revenue: 430 },
];

const bookingsData = [
  {
    id: '12315',
    clientName: 'Amileo',
    servicesTags: ['Beard', 'Cutting', 'Eyebro'],
    profie: {
      homeAddress: {
        address: '123 Main St, Anytown, USA',
        coordinates: [12.3456, 78.9012],
      },
    },
    totalEarning: '5,000',
    platformFee: '50',
    status: 'Completed',
    email: 'amileo@email.com',
    phone: '+1 (111) 222 3333',
    date: 'Sep 20',
    time: '10:00PM',
    location: 'Ibadan',
    clientAvatar: null,
    services: [
      { name: 'Hair Cutting', duration: '20-25 min', price: '450', platformFee: '20' },
      { name: 'Beard Trim', duration: '15-20 min', price: '300', platformFee: '15' },
    ],
  },
  {
    id: '12315',
    clientName: 'Chibua',
    services: ['Beard', 'Cutting', 'Eyebro'],
    totalEarning: '5,000',
    platformFee: '50',
    status: 'Completed',
  },
  {
    id: '12315',
    clientName: 'Abidemi',
    services: ['Beard', 'Cutting', 'Eyebro'],
    totalEarning: '5,000',
    platformFee: '50',
    status: 'Completed',
  },
  // Add more sample data as needed
];

export default function IncomeAnalytics() {
  const user = useSelector(selectCurrentUser);
  const { greetings } = useGetGreetings();
  const navigate = useNavigate();
  const [selectedBooking, setSelectedBooking] = useState(null);
  const [isModalOpen, setIsModalOpen] = useState(false);

  const handleRowClick = booking => {
    setSelectedBooking(booking);
    setIsModalOpen(true);
  };

  const handleModalClose = () => {
    setIsModalOpen(false);
    setSelectedBooking(null);
  };

  const handleActionClick = (action, booking) => {
    console.log('Action clicked:', action, booking);
    // TODO: Handle actions (viewLocation, markCompleted, etc.)
    if (action === 'markCompleted') {
      // Handle mark as completed
      handleModalClose();
    } else if (action === 'viewLocation') {
      // Handle view location
    }
  };

  return (
    <div className="space-y-6">
      <div className="flex lg:flex-row flex-col  justify-between gap-4">
        <div>
          <p className="text-lg sm:text-xl font-medium text-[#0A2E2E]">
            👋 Hello, {user?.name || 'Professional'}!
          </p>
          <h1 className="text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-[#0A2E2E]">
            {greetings}
          </h1>
        </div>
        <div className="flex items-end justify-end gap-3">
          <IconButton
            icon={<CalendarIcon className="h-4 w-4" />}
            variant="secondary"
            size="sm"
            className="rounded-full! lg:whitespace-nowrap! px-3!"
            textClassName="hidden md:block"
            text="Availability Calendar"
            onClick={() => {}}
          />
          <Button variant="secondary" className="rounded-full! px-3!" size="sm">
            Contact Admin
          </Button>
        </div>
      </div>
      {/* Metric Cards */}
      <div className="grid grid-cols-1 md:grid-cols-12 gap-4 lg:gap-6">
        <MetricCard
          title="Total Balance"
          value="₦ 45,000"
          subtitle="Total earnings from this month bookings"
          variant="accent"
          isTooltip={true}
          tooltipText="Your total earnings from booking from this month is including cancellation fee deduction and platform fee deduction."
          className={`${getColSpanClass(6)} w-full`}
        />
        <MetricCard
          title="Today Earnings"
          value="₦ 5,000"
          subtitle="Total Today Earnings"
          variant="light"
          isTooltip={true}
          iconClassName="hidden!"
          tooltipText="Your earnings from today's bookings."
          className={`${getColSpanClass(3)} w-full`}
        />
        <MetricCard
          title="Platform Deduction"
          value="₦ 450"
          subtitle="Total from this month"
          variant="light"
          isTooltip={true}
          tooltipText="Total platform fees deducted from this month's bookings."
          iconClassName="hidden!"
          className={`${getColSpanClass(3)} w-full`}
        />
      </div>

      {/* Charts Section */}
      <div className="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <EarningsDonutChart
          data={{
            totalEarnings: 55000,
            servicesEarnings: 44000,
            subscriptionDeduction: 5500,
            cancellationFee: 2750,
            platformFee: 2750,
            servicesPercentage: 80,
            subscriptionPercentage: 10,
            cancellationPercentage: 5,
            platformPercentage: 5,
          }}
        />
        <BookingsBarChart
          data={revenueData}
          highlightIndex={4}
          average={{ percentage: 57 }}
          title="Revenue Per Month"
        />
      </div>

      {/* Bookings Table */}
      <div className="">
        <BookingsTable bookings={bookingsData} onRowClick={handleRowClick} />
      </div>

      {/* Booking Detail Modal */}
      <BookingDetailModal
        open={isModalOpen}
        onClose={handleModalClose}
        bookingData={selectedBooking}
        onActionClick={handleActionClick}
      />
    </div>
  );
}
