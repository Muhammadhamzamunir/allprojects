import React, { useState } from 'react';
import { useSelector } from 'react-redux';
import { useNavigate } from 'react-router-dom';
import { selectCurrentUser } from '../../store/slices/authSlice';
import FiltersSidebar from '../../components/client/dashboard/filtersSidebar';
import ServiceCategories from '../../components/client/dashboard/serviceCategories';
import VoucherPromotions from '../../components/client/dashboard/voucherPromotions';
import ProfessionalCardsCarousel from '../../components/client/dashboard/professionalCardsCarousel';
import {
  useGetRecommendedProfessionalsQuery,
  useGetRecentlyViewedProfessionalsQuery,
  useGetTopRatedProfessionalsQuery,
} from '../../store/api/client/professionalApi';
import Loader from '../../modules/atoms/loader';
import SearchIcon from '@mui/icons-material/Search';
import { Calender as CalendarIcon } from '../../components/svgIcons/calender';
import TimerClock from '../../components/svgIcons/timerClock';
import Arrow3 from '../../components/svgIcons/arrow3';

export default function ClientDashboard() {
  const user = useSelector(selectCurrentUser);
  const navigate = useNavigate();
  const [filters, setFilters] = useState({});
  const [searchQuery, setSearchQuery] = useState('');
  const handleFilterChange = newFilters => {
    setFilters(newFilters);
  };

  const { data: recommendedProfessionals, isLoading: isLoadingRecommended } =
    useGetRecommendedProfessionalsQuery({ ...filters, search: searchQuery });

  const { data: recentlyViewedProfessionals, isLoading: isLoadingRecentlyViewed } =
    useGetRecentlyViewedProfessionalsQuery({ ...filters, search: searchQuery });

  const { data: topRatedProfessionals, isLoading: isLoadingTopRated } =
    useGetTopRatedProfessionalsQuery({ ...filters, search: searchQuery });

  const userName = user?.name?.split(' ')[0] || user?.firstName || 'User';

  const handleProfessionalClick = professionalId => {
    navigate(`/client/professionals/${professionalId}`);
  };

  return (
    <div className="bg-[#FFFFFF] min-h-screen w-full">
      <div className="flex flex-col lg:flex-row gap-8 ">
        <div className={`lg:w-[269px] lg:shrink-0 hidden lg:block`}>
          <FiltersSidebar filters={filters} onFilterChange={handleFilterChange} />
        </div>

        <div className={`flex-1 min-w-0 lg:ml-0`}>
          <div className="mb-6 flex flex-col lg:flex-row items-start lg:items-center justify-between">
            <h1 className="text-[#2E2E2E] font-bold text-[36px] font-outfit mb-4">
              Hello, {userName}
            </h1>

            <div className="bg-[#1C1C1C]/17 backdrop-blur-[31.2px] w-full lg:w-auto lg:rounded-[100px] rounded-2xl p-[10px] flex flex-col sm:flex-row gap-[6px] items-stretch">
              <div className="flex-1">
                <div className="bg-white rounded-[45px] h-[41px] flex items-center gap-[10px] pl-[14px] pr-[4px] py-[10px]">
                  <SearchIcon className="text-[#A4A4A4] w-6 h-6" />
                  <input
                    type="text"
                    placeholder="Salon"
                    value={searchQuery}
                    onChange={e => setSearchQuery(e.target.value)}
                    className="flex-1 outline-none text-[15px] font-outfit font-normal text-[#A4A4A4] bg-transparent"
                  />
                </div>
              </div>
              <div className="bg-white rounded-[45px] h-[41px] flex items-center gap-[10px] px-[10px] py-[10px] min-w-[137px]">
                <CalendarIcon className="w-4 h-4 text-[#A4A4A4]" />
                <span className="text-[#A4A4A4] text-[15px] font-outfit font-normal cursor-pointer">
                  Any Date
                </span>
              </div>
              <div className="bg-white rounded-[45px] h-[41px] flex items-center justify-center gap-[10px] px-[10px] py-[10px] min-w-[100px]">
                <TimerClock className="w-4 h-4 text-[#A4A4A4]" />
                <span className="text-[#A4A4A4] text-[15px] font-outfit font-normal cursor-pointer">
                  Any Time
                </span>
              </div>
            </div>
          </div>

          {/* Voucher Promotions */}
          <VoucherPromotions />

          {/* Service Categories */}
          <div className="mb-8">
            <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-[22px]">
              Services for You
            </h2>
            <ServiceCategories
              onCategoryClick={categoryId =>
                navigate(`/client/professionals?category=${categoryId}`)
              }
            />
          </div>

          {/* Recently Viewed */}
          {recentlyViewedProfessionals?.data?.length > 0 && (
            <div className="mb-8">
              <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-[22px]">
                Recently Viewed
              </h2>
              {isLoadingRecentlyViewed ? (
                <div className="flex justify-center py-10">
                  <Loader size={48} color="#004C4C" />
                </div>
              ) : (
                <ProfessionalCardsCarousel
                  professionals={recentlyViewedProfessionals?.data || []}
                  onCardClick={handleProfessionalClick}
                  slidesPerViewMobile={1}
                  slidesPerViewTablet={2}
                  slidesPerViewDesktop={3}
                  slidesPerViewLarge={4}
                />
              )}
            </div>
          )}

          {/* Recommended */}
          <div className="mb-8">
            <div className="flex items-center justify-between mb-[23px]">
              <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit">Recommended</h2>
              {recommendedProfessionals?.data?.length > 0 && (
                <button
                  onClick={() => navigate('/client/professionals?filter=recommended')}
                  className="text-[#004C4C] text-[24px] cursor-pointer font-outfit font-normal flex items-center gap-3 hover:underline"
                >
                  <Arrow3 className="w-4 h-4" />
                  <span>View All</span>
                </button>
              )}
            </div>
            {isLoadingRecommended ? (
              <div className="flex justify-center py-10">
                <Loader size={48} color="#004C4C" />
              </div>
            ) : recommendedProfessionals?.data?.length > 0 ? (
              <ProfessionalCardsCarousel
                professionals={recommendedProfessionals?.data || []}
                onCardClick={handleProfessionalClick}
                slidesPerViewMobile={1}
                slidesPerViewTablet={2}
                slidesPerViewDesktop={3}
                slidesPerViewLarge={5}
              />
            ) : (
              <div className="text-center py-10 text-[#1C1C1C] font-outfit font-normal">
                No recommended professionals found
              </div>
            )}
          </div>

          {/* Top Rated Professionals */}
          <div className="mb-8">
            <div className="flex items-center justify-between mb-[23px]">
              <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit">
                Top Rated Professionals
              </h2>
              {topRatedProfessionals?.data?.length > 0 && (
                <button
                  onClick={() => navigate('/client/professionals?filter=top-rated')}
                  className="text-[#004C4C] text-[24px] cursor-pointer font-outfit font-normal flex items-center gap-3 hover:underline"
                >
                  <Arrow3 className="w-4 h-4" />
                  <span>View All</span>
                </button>
              )}
            </div>
            {isLoadingTopRated ? (
              <div className="flex justify-center py-10">
                <Loader size={48} color="#004C4C" />
              </div>
            ) : topRatedProfessionals?.data?.length > 0 ? (
              <ProfessionalCardsCarousel
                professionals={topRatedProfessionals?.data || []}
                onCardClick={handleProfessionalClick}
                slidesPerViewMobile={1}
                slidesPerViewTablet={2}
                slidesPerViewDesktop={3}
                slidesPerViewLarge={5}
              />
            ) : (
              <div className="text-center py-10 text-[#1C1C1C] font-outfit font-normal">
                No top rated professionals found
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
