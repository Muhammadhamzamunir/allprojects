import React, { useMemo, useState } from 'react';
import { useSelector } from 'react-redux';
import MetricCard from '../../modules/molecules/metricCard';
import { getColSpanClass } from '../../utils/gridUtils';
import ReviewCard from '../../modules/atoms/reviewCard';
import Modal from '../../modules/atoms/modal';
import Button from '../../modules/atoms/button';
import GoldStar from '../../components/svgIcons/goldStar';
import Table from '../../modules/molecules/table';
import Textarea from '../../modules/atoms/textarea';
import { selectTableQuery } from '../../store/slices/tableSlice';

const reviews = [
  {
    id: 'r1',
    createdBy: { name: 'Michał Konczewicz' },
    client: {
      profile: {
        profilePicture:
          'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=96&q=80',
      },
    },
    rating: 3.6,
    title: 'Awesome work!',
    review:
      'Great experience! The stylist was punctual, skilled, and very friendly. Highly recommend. The stylist was punctual, skilled, and very friendly. Highly recommend. The stylist was punctual, skilled, and very friendly. Highly recommend.The stylist was punctual, skilled, and very friendly. Highly recommend.The stylist was punctual, skilled, and very friendly. Highly recommend.The stylist was punctual, skilled, and very friendly. Highly recommend.',
    tags: ['Hair', 'Massage'],
    createdAt: '2025-01-01',
  },
  {
    id: 'r2',
    createdBy: { name: 'Anna Kowalska' },
    client: {
      profile: {
        profilePicture:
          'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=96&q=80',
      },
    },
    rating: 4,
    title: 'Good but room to improve',
    review: 'Service was solid. Could improve on waiting time, but overall satisfied.',
    tags: ['Hair'],
    createdAt: '2025-01-01',
  },
  {
    id: 'r3',
    createdBy: { name: 'John Smith' },
    client: {
      profile: {
        profilePicture:
          'https://images.unsplash.com/photo-1502767089025-6572583495b0?auto=format&fit=crop&w=96&q=80',
      },
    },
    rating: 3,
    title: 'Average experience',
    review: 'The haircut was okay. Would appreciate more attention to detail next time.',
    tags: ['Massage'],
    createdAt: '2025-01-01',
  },
  {
    id: 'r4',
    createdBy: { name: 'Emily Chen' },
    client: {
      profile: {
        profilePicture:
          'https://images.unsplash.com/photo-1544723795-3fb6469f5b39?auto=format&fit=crop&w=96&q=80',
      },
    },
    rating: 5,
    title: 'Loved it!',
    review: 'Fantastic service and great ambiance. Will definitely book again.',
    tags: ['Hair', 'Head Massage'],
  },
];

const metricStats = {
  averageRating: 2.5,
  totalReviews: 200,
  disputed: 5,
};

const DISPUTE_OPTIONS = [
  'This review contains false information.',
  'This review is offensive or inappropriate.',
  'This review is spam / irrelevant.',
  'The client never booked a service with me.',
  'Other',
];

const RATING_FILTERS = [
  {
    id: 'rating',
    label: 'Rating',
    options: [
      { value: '5', label: '★★★★★' },
      { value: '4', label: '★★★★☆' },
      { value: '3', label: '★★★☆☆' },
      { value: '2', label: '★★☆☆☆' },
      { value: '1', label: '★☆☆☆☆' },
    ],
  },
];

export default function ProfessionalReviews() {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [selectedReason, setSelectedReason] = useState('');
  const [otherReason, setOtherReason] = useState('');
  const [error, setError] = useState('');
  const [selectedReview, setSelectedReview] = useState(null);
  const tableQuery = useSelector(selectTableQuery);

  const handleOpenDispute = review => {
    setSelectedReview(review);
    setSelectedReason('');
    setOtherReason('');
    setError('');
    setIsModalOpen(true);
  };

  const handleSubmitDispute = () => {
    const reason = selectedReason === 'Other' ? otherReason.trim() : selectedReason;
    if (!reason) {
      setError('Please select or provide a reason.');
      return;
    }
    // Wire to API here
    setIsModalOpen(false);
  };
  function generateSubtitle(value) {
    const rating = Math.round(value * 2) / 2; // Round to nearest 0.5
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;
    const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

    return (
      <span className="inline-flex items-center gap-0.5">
        {Array.from({ length: fullStars }).map((_, i) => (
          <GoldStar key={`full-${i}`} className="h-4 w-4 text-[#AD971F]" />
        ))}
        {hasHalfStar && (
          <span className="relative inline-block">
            <GoldStar className=" opacity-30 text-[#AD971F] h-4 w-4" />
            <span
              className="absolute left-0 top-0 overflow-hidden inline-block"
              style={{ width: '50%' }}
            >
              <GoldStar className="h-4 w-4 text-[#AD971F]" />
            </span>
          </span>
        )}
        {Array.from({ length: emptyStars }).map((_, i) => (
          <GoldStar key={`empty-${i}`} className=" opacity-30 h-4 w-4 text-[#AD971F]" />
        ))}
      </span>
    );
  }

  return (
    <div className="space-y-4 sm:space-y-6 w-full">
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4 lg:gap-6">
        <MetricCard
          title="Average Rating"
          subtitle={generateSubtitle(metricStats.averageRating)}
          value={metricStats.averageRating}
          variant="primary"
          className="sm:col-span-2 lg:col-span-6"
          iconClassName="hidden"
          isTooltip
          tooltipText="Your average rating across all client reviews."
        />
        <MetricCard
          title="Total Reviews"
          value={metricStats.totalReviews}
          variant="light"
          className="sm:col-span-1 lg:col-span-3"
          iconClassName="hidden"
          isTooltip
          tooltipText="Total number of reviews received."
        />
        <MetricCard
          title="Disputed"
          value={metricStats.disputed}
          variant="light"
          className="sm:col-span-1 lg:col-span-3"
          iconClassName="hidden"
          isTooltip
          tooltipText="Reviews currently under dispute."
        />
      </div>

      <div className="">
        <Table
          title="Reviews"
          filtersConfig={RATING_FILTERS}
          columns={[
            {
              id: 'reviews',
              label: '',
              key: 'reviews',
              className: 'w-full items-start! ',
              render: row => (
                <ReviewCard
                  className="bg-transparent w-full p-2!"
                  review={row}
                  variant="withMenu"
                  onDispute={() => handleOpenDispute(row)}
                />
              ),
            },
          ]}
          contentParentClassName="grid lg:grid-cols-2! grid-cols-1! gap-6!"
          data={useMemo(() => {
            // apply rating filter
            const activeRatings = Object.entries(tableQuery.filters?.rating || {})
              .filter(([, isOn]) => isOn)
              .map(([val]) => Number(val))
              .filter(v => !Number.isNaN(v));
            const minRating = activeRatings.length ? Math.min(...activeRatings) : null;
            const filteredByRating = reviews.filter(r =>
              minRating === null ? true : Number(r.rating || 0) >= minRating
            );
            // apply search from table query
            const search = (tableQuery.search || '').trim().toLowerCase();
            if (!search) return filteredByRating;
            return filteredByRating.filter(r => {
              const haystack =
                `${r.title || ''} ${r.review || ''} ${r.createdBy?.name || ''}`.toLowerCase();
              return haystack.includes(search);
            });
          }, [tableQuery.filters, tableQuery.search])}
          columnTemplate="1fr"
          isLoading={false}
          headerClassName="hidden"
          pagination={[]}
        />
      </div>

      <Modal
        open={isModalOpen}
        onClose={() => setIsModalOpen(false)}
        title="Dispute This Review"
        descriptionClassName="text-base! text-[#2E2E2E]! font-outfit mt-3 font-normal! leading-[1.56em] tracking-[-0.02em]"
        description="This review will be submitted for review by Pamperpro moderation team. Please provide a clear reason why you believe this review is unfair, inaccurate, or violates our guidelines. Our team will investigate and get back to you within 3–5 business days"
        maxWidth="576px"
      >
        <div className="space-y-4 sm:space-y-6 md:space-y-8 mt-4 sm:mt-6 md:mt-7">
          <div className="space-y-2 sm:space-y-[10px]">
            {DISPUTE_OPTIONS.map(option => (
              <label
                key={option}
                className="flex items-center gap-2 sm:gap-[6px] text-sm sm:text-base text-[#2E2E2E] font-outfit mt-2 sm:mt-3 font-normal leading-[1.56em] tracking-[-0.02em] cursor-pointer"
              >
                <input
                  type="radio"
                  name="dispute-reason"
                  value={option}
                  checked={selectedReason === option}
                  onChange={e => {
                    setSelectedReason(e.target.value);
                    setError('');
                  }}
                  className="w-4 h-4 sm:w-[20px] sm:h-[20px] cursor-pointer rounded-[6px] border border-black/20 bg-[#E6EDED] accent-[#004D4D] focus:outline-none focus:ring-0 shrink-0"
                />
                <span className="break-words">{option}</span>
              </label>
            ))}
          </div>

          {selectedReason === 'Other' && (
            <div className="space-y-2">
              <label className="block text-sm sm:text-base text-[#001B1B] font-outfit font-normal leading-[1.25em]">
                Provide additional details to help our team review your disput.
              </label>
              <Textarea
                placeholder="Type here"
                value={otherReason}
                onChange={e => {
                  setOtherReason(e.target.value);
                  setError('');
                }}
                rows={3}
                variant="outline"
                className="rounded-[6px]! border-black/20! bg-[#E6EDED]! px-3 sm:px-4! py-3 sm:py-[14px]! text-sm sm:text-base! text-[#808080]! font-outfit! font-normal! leading-[1.25em]!"
              />
            </div>
          )}

          {error && <p className="text-xs sm:text-sm text-red-500">{error}</p>}

          <div className="flex justify-end">
            <Button
              variant="tertiary"
              size="sm"
              onClick={handleSubmitDispute}
              className="w-full sm:w-auto rounded-[14px] py-3 sm:py-4 md:py-5 px-4 sm:px-5 md:px-6 bg-[#004D4D] text-white font-outfit font-medium text-sm sm:text-base leading-[1.26em] hover:bg-[#003D3D]"
            >
              Submit Dispute
            </Button>
          </div>
        </div>
      </Modal>
    </div>
  );
}
