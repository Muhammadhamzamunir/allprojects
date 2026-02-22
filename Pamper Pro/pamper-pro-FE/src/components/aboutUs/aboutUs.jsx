import aboutImage1 from '/aboutUs/about_image1.jpg';
import aboutImage2 from '/aboutUs/about_image2.jpg';
import aboutImage3 from '/landingPage/nails.jpg';
import { TextSlot, BlockSlot, TextSplitAnimationSlot } from '../../modules/molecules/motionSlots';
export default function AboutUsSection() {
  return (
    <div className="relative bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-16 ">
      <div className="relative mx-auto  bg-[#1c1c1c] rounded-[28px] overflow-hidden">
        <div className="px-6 sm:px-8 lg:px-16 py-8 sm:py-12 lg:py-16">
          <div className="flex flex-col lg:flex-row lg:items-start lg:gap-16 xl:gap-20">
            <div className="mb-6 lg:mb-0 xl: min-w-[350px] lg:shrink-0">
              <TextSlot>
                <h1 className="text-2xl sm:text-3xl lg:text-4xl mt-1 font-semibold text-neutral-50 tracking-[-2.88px] leading-[43.5px] whitespace-nowrap">
                  About Us
                </h1>
              </TextSlot>
            </div>

            <div className="flex-1">
              <TextSplitAnimationSlot>
                <p className="text-lg sm:text-xl lg:text-2xl xl:text-4xl font-normal text-neutral-50 leading-relaxed">
                  <span className="font-medium">PamperPro was created with one mission:</span>
                  <span className="font-light text-[#c1c1c1]">
                    {' '}
                    to make booking beauty and wellness services simple, secure, and stress-free. We
                    bring together trusted professionals and clients in one place, helping people
                    look and feel their best while empowering professionals to grow their businesses
                    online.
                  </span>
                </p>
              </TextSplitAnimationSlot>
            </div>
          </div>
        </div>

        <div className="px-6 sm:px-8 lg:px-16 pb-8 sm:pb-12 lg:pb-0">
          <BlockSlot className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-end gap-4 sm:gap-6 lg:gap-8">
            <div className="relative">
              <img
                className="w-full h-48 sm:h-56 lg:h-64 xl:h-96 object-cover rounded-lg rounded-b-none"
                alt="Beauty Services"
                src={aboutImage1}
              />
            </div>

            <div className="relative md:col-aboutImage3n-1 lg:col-aboutImage3n-1">
              <img
                className="w-full h-48 sm:h-56 lg:h-64 xl:h-52 object-cover rounded-t-lg rounded-b-none"
                alt="Beauty Services"
                src={aboutImage2}
              />
            </div>

            <div className="relative md:col-aboutImage3n-2 lg:col-aboutImage3n-1">
              <img
                className="w-full h-48 sm:h-56 lg:h-64 xl:h-96 object-cover rounded-t-lg rounded-b-none"
                alt="Beauty Services"
                src={aboutImage3}
              />
            </div>
          </BlockSlot>
        </div>
      </div>
    </div>
  );
}
