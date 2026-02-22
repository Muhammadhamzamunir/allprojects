import DiscoverServicesBg from '../svgIcons/discoverServicesBg';
import { partners } from '../../data/partners';
import { CardListSlot, TextSlot } from '../../modules/molecules/motionSlots';

export default function PartnersSection() {
  return (
    <div className="bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-16">
      <TextSlot>
        <div className="mb-8 sm:mb-12 lg:mb-16">
          <div className="text-[#004D4D] font-inter font-medium text-xs sm:text-sm md:text-[14px] leading-[1.429em] tracking-[0.06em] uppercase mb-4">
            COLLABS
          </div>
          <div className="font-outfit font-normal text-[#1c1c1c] text-3xl sm:text-4xl md:text-5xl lg:text-[64px] tracking-[-2px] sm:tracking-[-3px] md:tracking-[-4px] lg:tracking-[-5.12px] leading-tight sm:leading-[60px] lg:leading-[77.3px]">
            Featured Partners
          </div>
        </div>
      </TextSlot>
      <CardListSlot>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8  bg-[#fafafa]">
          {partners.map(partner => (
            <div
              key={partner.id}
              className=" w-full h-[300px] sm:h-[400px] relative px-4 lg:h-[568px] bg-[#1c1c1c] rounded-[28px] overflow-hidden flex items-center justify-center"
            >
              <DiscoverServicesBg className="absolute top-0   w-[200%]  z-0 opacity-40" />

              <img className="object-contain" alt={partner.name} src={partner.image} />
            </div>
          ))}
        </div>
      </CardListSlot>
    </div>
  );
}
