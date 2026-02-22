import React, { useState, useEffect, useMemo, useCallback } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import BookingCard from '../../../components/client/booking/BookingCard';
import CancelBookingModal from '../../../components/client/booking/CancelBookingModal';
import BookingCalendar from '../../../components/shared/BookingCalendar';
import CartModal from '../../../components/client/cart/cartModal';
import { useGetClientBookingsQuery, useGetClientBookingStatsQuery, useCancelClientBookingMutation, useLazyGetClientBookingByIdQuery } from '../../../store/api/client/bookingApi';
import { populateCartFromBooking, resetBookingFlow } from '../../../store/slices/clientBookingSlice';
import Loader from '../../../modules/atoms/loader';
import { Calender as CalendarIcon } from '../../../components/svgIcons/calender';


const TABS = [
    { id: 'calendar', label: 'Calendar View', hash: 'calendar' },
    { id: 'history', label: 'Booking History', hash: 'history' },
    { id: 'cancel-request', label: 'Cancel Request', hash: 'cancel-request' },
];

export default function Booking() {
    const location = useLocation();
    const navigate = useNavigate();
    const dispatch = useDispatch();

    // Initialize activeTab synchronously from hash to prevent double API calls
    const getInitialTab = () => {
        const hash = location.hash.replace('#', '');
        if (hash && TABS.some(tab => tab.hash === hash)) {
            return hash;
        }
        return 'history';
    };

    const [activeTab, setActiveTab] = useState(getInitialTab);
    const [isCancelModalOpen, setIsCancelModalOpen] = useState(false);
    const [selectedBooking, setSelectedBooking] = useState(null);
    const [isCartModalOpen, setIsCartModalOpen] = useState(false);
    const [getBookingById] = useLazyGetClientBookingByIdQuery();

    // Get current week (Monday to Sunday)
    const getCurrentWeek = useCallback(() => {
        const today = new Date();
        const day = today.getDay(); // 0 = Sunday, 1 = Monday, etc.
        const diff = today.getDate() - day + (day === 0 ? -6 : 1); // Adjust to Monday
        const monday = new Date(today);
        monday.setDate(diff);
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);
        return { start: monday, end: sunday };
    }, []);

    const [currentWeek, setCurrentWeek] = useState(getCurrentWeek);

    useEffect(() => {
        const hash = location.hash.replace('#', '');
        if (hash && TABS.some(tab => tab.hash === hash)) {
            setActiveTab(hash);
        } else {
            setActiveTab('history');
            if (!hash) {
                navigate(`${location.pathname}#history`, { replace: true });
            }
        }
    }, [location.hash, location.pathname, navigate]);

    // Generate dates array for calendar (7 days - Monday to Sunday)
    const calendarDates = useMemo(() => {
        const dates = [];
        const start = new Date(currentWeek.start);

        for (let i = 0; i < 7; i++) {
            const date = new Date(start);
            date.setDate(start.getDate() + i);
            dates.push(date);
        }

        return dates;
    }, [currentWeek]);

    // Format current date display
    const currentDateDisplay = useMemo(() => {
        if (calendarDates.length === 0) return '';
        const firstDate = calendarDates[0];
        const lastDate = calendarDates[calendarDates.length - 1];

        return `${firstDate.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' })} - ${lastDate.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })}`;
    }, [calendarDates]);

    const { data: bookingsData, isLoading: isLoadingBookings, isFetching: isFetchingBookings } = useGetClientBookingsQuery({
        status: activeTab === 'cancel-request' ? ['cancelled', 'cancelled_by_client', 'cancelled_by_professional', 'cancelled_by_system', 'cancelled_by_admin'] : undefined,
        startDate: activeTab === 'calendar' ? currentWeek.start.toISOString().split('T')[0] : undefined,
        endDate: activeTab === 'calendar' ? currentWeek.end.toISOString().split('T')[0] : undefined,
    });

    const { data: statsData } = useGetClientBookingStatsQuery();
    const [cancelBooking, { isLoading: isCanceling }] = useCancelClientBookingMutation();

    const bookings = bookingsData?.data || [];
    const stats = statsData?.data || statsData || {};

    const handleTabClick = (tabHash) => {
        setActiveTab(tabHash);
        navigate(`${location.pathname}#${tabHash}`, { replace: true });
    };

    const handleCancel = (booking) => {
        setSelectedBooking(booking);
        setIsCancelModalOpen(true);
    };

    const handleCancelBooking = async (reason) => {
        if (!selectedBooking) return;

        try {
            await cancelBooking({
                bookingId: selectedBooking._id || selectedBooking.id,
                reason,
            }).unwrap();
            setIsCancelModalOpen(false);
            setSelectedBooking(null);
        } catch (error) {
            console.error('Failed to cancel booking:', error);
        }
    };

    const handleCalendarDateChange = ({ startDate, endDate }) => {
        setCurrentWeek({ start: startDate, end: endDate });
    };

    const handleTodayClick = () => {
        setCurrentWeek(getCurrentWeek());
    };

    const handleBookingClick = (booking) => {
        handleOpenCartModal(booking);
    };

    const handleOpenCartModal = async (booking) => {
        try {
            setSelectedBooking(booking);
            const result = await getBookingById(booking._id).unwrap();
            const bookingDetail = result?.data || result;
            
            if (bookingDetail) {

                dispatch(populateCartFromBooking({ booking: bookingDetail, step: bookingDetail.paymentStatus !== 'successful' ? 3 : 4 }));
                setIsCartModalOpen(true);
            }
        } catch (error) {
            console.error('Failed to fetch booking details:', error);
        }
    };

    const handleCloseCartModal = () => {
        setIsCartModalOpen(false);
        dispatch(resetBookingFlow());
    };

    return (
        <div className="w-full max-w-full overflow-hidden">
            <div className="flex flex-col gap-1.5 sm:gap-[6px] items-start py-0 w-full">
                <div className="border-b border-[#ebebeb] flex gap-2 sm:gap-3 md:gap-[14px] items-center px-0 py-1 sm:py-[4px] w-full overflow-x-auto scrollbar-hide">
                    {/* Calendar View Tab */}
                    <button
                        onClick={() => handleTabClick('calendar')}
                        className={`flex items-center justify-center px-3 sm:px-4 md:px-[16px] py-1.5 sm:py-2 md:py-[8px] rounded-[100px] cursor-pointer whitespace-nowrap shrink-0 ${
                            activeTab === 'calendar' ? 'bg-[#004d4d]' : 'bg-[#f0f1f3]'
                        }`}
                    >
                        <p
                            className={`font-outfit font-medium text-[10px] sm:text-xs md:text-[12px] leading-5 ${
                                activeTab === 'calendar' ? 'text-[#fafafa]' : 'text-[#565a73]'
                            }`}
                        >
                            Calendar View
                        </p>
                    </button>

                    {/* Booking History Tab */}
                    <button
                        onClick={() => handleTabClick('history')}
                        className={`flex items-center justify-center px-3 sm:px-4 md:px-[16px] py-1.5 sm:py-2 md:py-[8px] rounded-[100px] cursor-pointer whitespace-nowrap shrink-0 ${
                            activeTab === 'history' ? 'bg-[#004d4d]' : 'bg-[#f0f1f3]'
                        }`}
                    >
                        <p
                            className={`font-outfit font-medium text-[10px] sm:text-xs md:text-[12px] leading-5 ${
                                activeTab === 'history' ? 'text-[#fafafa]' : 'text-[#565a73]'
                            }`}
                        >
                            Booking History
                        </p>
                    </button>

                    {/* Cancel Request Tab */}
                    <button
                        onClick={() => handleTabClick('cancel-request')}
                        className={`flex gap-2 sm:gap-[10px] items-center justify-center px-3 sm:px-4 md:px-[16px] py-1.5 sm:py-2 md:py-[8px] rounded-[100px] cursor-pointer whitespace-nowrap shrink-0 ${
                            activeTab === 'cancel-request' ? 'bg-[#004d4d]' : 'bg-[#f0f1f3]'
                        }`}
                    >
                        <p
                            className={`font-outfit font-medium text-[10px] sm:text-xs md:text-[12px] leading-5 ${
                                activeTab === 'cancel-request' ? 'text-[#fafafa]' : 'text-[#565a73]'
                            }`}
                        >
                            Cancel Request
                        </p>
                        {stats.cancelledBookings > 0 && (
                            <div className="flex flex-col items-center justify-center p-1 sm:p-1.5 md:p-[6px] rounded-[8px] sm:rounded-[10px] bg-[#bc0000] w-4 h-4 sm:w-[17px] sm:h-[17px] md:w-[19px] md:h-[19px]">
                                <p className="font-inter font-medium text-white whitespace-pre-wrap text-[8px] sm:text-[9px] md:text-[10px]">
                                    {stats.cancelledBookings}
                                </p>
                            </div>
                        )}
                    </button>
                </div>
                {activeTab !== 'calendar' && (
                    <div className="border-b border-[#ebebeb] flex gap-2 sm:gap-4 md:gap-[205px] items-center px-0 py-2 sm:py-[10px] w-full">
                        <div className="flex gap-1.5 sm:gap-2 md:gap-[6px] items-center">
                            <div className="relative shrink-0 w-4 h-4 sm:w-5 sm:h-5 md:w-[22px] md:h-[22px]">
                                <CalendarIcon className="block max-w-none w-full h-full text-[#AD971F]" />
                            </div>
                            <div className="flex gap-1 sm:gap-2 md:gap-[4px] items-center leading-normal pt-0.5 sm:pt-1">
                                <p className="font-outfit font-semibold text-[#172736] text-sm sm:text-base md:text-[18px]">
                                    {stats.totalBookings}
                                </p>
                                <p className="font-outfit font-medium text-[#565a73] text-xs sm:text-sm md:text-[14px]">
                                    Total Bookings
                                </p>
                            </div>
                        </div>
                    </div>
                )}

            </div>

            {/* Calendar View */}
            {activeTab === 'calendar' ? (
                <div className="w-full max-w-full overflow-hidden mt-2 sm:mt-4">
                    {isLoadingBookings || isFetchingBookings ? (
                        <div className="flex justify-center py-6 sm:py-8 md:py-10">
                            <Loader size={40} color="#004C4C" />
                        </div>
                    ) : (
                        <div className="w-full max-w-full overflow-hidden">
                            <BookingCalendar
                                dates={calendarDates}
                                bookings={bookings}
                                onDateChange={handleCalendarDateChange}
                                onBookingClick={handleBookingClick}
                                totalBookings={stats.totalBookings || 0}
                                startTime="09:00"
                                endTime="17:00"
                                timeSlotInterval={60}
                                currentDateDisplay={currentDateDisplay}
                                onTodayClick={handleTodayClick}
                            />
                        </div>
                    )}
                </div>
            ) : (
                /* List View */
                <div className="mt-4 sm:mt-6 flex flex-col gap-3 sm:gap-4">
                    {isLoadingBookings || isFetchingBookings ? (
                        <div className="flex justify-center py-6 sm:py-8 md:py-10">
                            <Loader size={40} color="#004C4C" />
                        </div>
                    ) : bookings.length > 0 ? (
                        bookings.map((booking) => (
                            <BookingCard
                                key={booking._id || booking.id}
                                booking={booking}
                                onCancel={handleCancel}
                                onBookingClick={handleOpenCartModal}
                                onProceedPayment={handleOpenCartModal}
                            />
                        ))
                    ) : (
                        <div className="text-center py-6 sm:py-8 md:py-10 text-[#1C1C1C] font-outfit font-normal text-sm sm:text-base">
                            No bookings found
                        </div>
                    )}
                </div>
            )}

            <CancelBookingModal
                isModalOpen={isCancelModalOpen}
                setIsModalOpen={setIsCancelModalOpen}
                handleCancelBooking={handleCancelBooking}
                isLoading={isCanceling}
            />

            {isCartModalOpen && (
                <CartModal
                    isOpen={isCartModalOpen}
                    onClose={handleCloseCartModal}
                    initialService={null}
                    professionalId={selectedBooking?.professional?._id}
                />
            )}
        </div>
    );
}

