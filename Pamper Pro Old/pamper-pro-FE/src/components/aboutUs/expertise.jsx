import expertise from '/aboutUs/expertise.jpg';
import DiscoverServicesBg from '../svgIcons/discoverServicesBg';
import { TextSlot, TextSplitAnimationSlot } from '../../modules/molecules/motionSlots';
export default function ExpertiseSection() {
  return (
    <div className="">
      <div className="bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-16">
        <TextSlot>
          <div className=" z-10 mb-8 sm:mb-10 lg:mb-12">
            <div className="inline-flex flex-col items-start gap-2 sm:gap-3 lg:gap-4">
              <div className="text-[#004D4D] font-inter font-medium text-xs sm:text-sm md:text-[14px] leading-[1.429em] tracking-[0.06em] uppercase ">
                EXPERIENCE
              </div>
              <div className="font-outfit font-normal text-[#1c1c1c] text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-[64px] tracking-[-2px] sm:tracking-[-3px] md:tracking-[-4px] lg:tracking-[-5.12px] leading-[1.2] sm:leading-[1.15] lg:leading-[77.3px]">
                Our Expertise
              </div>
            </div>
          </div>
        </TextSlot>

        <div className="relative bg-[#1c1c1c] rounded-[20px] p-4 sm:p-6 md:p-8 lg:p-12 z-10 sm:rounded-[24px] lg:rounded-[28px] overflow-hidden min-h-[400px] sm:min-h-[500px] lg:min-h-[568px]">
          <DiscoverServicesBg className="absolute lg:bottom-0 xl:-left-[420px] -left-10 w-full h-full z-0" />
          <div className="flex flex-col lg:flex-row items-center xl:gap-16 gap-8  h-full">
            <div className="relative w-full lg:w-auto lg:shrink-0">
              <img
                className="w-full h-[300px] z-10 rounded-lg sm:h-[400px] lg:h-[350px] lg:w-[400px] xl:w-[500px] xl:h-[494px] object-cover"
                alt="Team working"
                src={expertise}
              />
            </div>

            <div className="relative z-10 flex-1  lg:p-12 flex items-center">
              <TextSplitAnimationSlot>
                <p className="font-outfit font-light text-[#c1c1c1] text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl tracking-[0] leading-[1.4] sm:leading-[1.35] lg:leading-[54px] max-w-full lg:max-w-[763px]">
                  We specialize in providing a platform that balances client experience and
                  professional empowerment. With secure payments, verified profiles, and transparent
                  reviews, PamperPro ensures every booking is smooth, reliable, and rewarding.
                </p>
              </TextSplitAnimationSlot>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
