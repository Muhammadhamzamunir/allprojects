import Button from '../../../modules/atoms/button';
import GoldStar from '../../svgIcons/goldStar';
import { useState, useMemo, useEffect } from 'react';
export default function Services({ categories = [] }) {
  const [activeCategory, setActiveCategory] = useState(categories[0]?._id);
  const activeCategoryServices = useMemo(
    () => categories.find(category => category._id === activeCategory)?.services,
    [categories, activeCategory]
  );

  useEffect(() => {
    setActiveCategory(categories[0]?._id);
  }, [categories]);
  return (
    <div>
      <div className="flex flex-wrap gap-3">
        {categories?.length > 0
          ? categories.map(category => {
              const isActive = activeCategory === category?._id;
              return (
                <button
                  key={category?._id}
                  type="button"
                  onClick={() => setActiveCategory(category?._id)}
                  className={`rounded-full px-5 py-2 text-sm font-medium transition cursor-pointer ${
                    isActive ? 'bg-[#AD971F] text-white' : 'bg-[#F0F1F3] text-[#565A73] font-normal'
                  }`}
                >
                  {category?.name.charAt(0).toUpperCase() + category?.name.slice(1)}
                </button>
              );
            })
          : ''}
      </div>

      {categories?.length > 0 && (
        <div className="space-y-4 mt-5">
          {activeCategoryServices?.length > 0 ? (
            activeCategoryServices?.map(service => (
              <div
                key={service?._id}
                className="flex flex-wrap items-center justify-between gap-4 rounded-[14px] border border-[#E4E4E4] bg-white px-5 py-4"
              >
                <div className="flex items-center gap-4">
                  <div>
                    <img
                      src={service.featuredImage}
                      alt={service.title}
                      className="w-24 h-24 rounded-md object-cover"
                    />
                  </div>
                  <div>
                    <p className="text-[22px] font-medium text-[#2E2E2E]">
                      {service.title || service.name}
                    </p>
                    <p className="text-sm text-[#6B7280] flex items-center gap-1">
                      {service.rating} <GoldStar className=" text-[#EFBF00]! fill-[#EFBF00]! " />{' '}
                      <span className="text-xs text-[#888888]">
                        ({service.total_number_of_reviews})
                      </span>
                    </p>
                    <p className="text-sm font-medium text-[#888888] mt-2">{service.duration}</p>
                  </div>
                </div>

                <div className="text-right">
                  <p className="text-[22px] font-semibold text-[#004D4D]">₦ {service.price}</p>
                </div>
              </div>
            ))
          ) : (
            <div className="text-center font-semibold text-[#0A2E2E] rounded-[14px] border border-[#E4E4E4] bg-white px-5 py-4">
              No services found in this category
            </div>
          )}
        </div>
      )}
    </div>
  );
}
