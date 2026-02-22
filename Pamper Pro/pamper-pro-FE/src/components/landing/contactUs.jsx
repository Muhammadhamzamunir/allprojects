import React from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import * as yup from 'yup';
import Button from '../../modules/atoms/button';
import DiscoverServicesBg from '../svgIcons/discoverServicesBg';
import { TextSlot, BlockSlot, TextSplitAnimationSlot } from '../../modules/molecules/motionSlots';
const schema = yup.object({
  fullName: yup.string().required('Full name is required'),
  email: yup.string().email('Invalid email').required('Email is required'),
  phone: yup.string().required('Phone is required'),
  location: yup.string().required('Location is required'),
  source: yup.string().required('This field is required'),
  service: yup.string().required('Please select a service'),
  message: yup.string(),
});

export const ContactUs = () => {
  const {
    register,
    watch,
    handleSubmit,
    formState: { errors, isSubmitting },
    reset,
  } = useForm({
    resolver: yupResolver(schema),
  });

  const selectedService = watch('service');

  const onSubmit = async data => {
    console.log('Form Submitted:', data);
    alert('Form submitted successfully!');
    reset();
  };

  return (
    <div className="relative w-full min-h-[734px] bg-[#1c1c1c] px-4 sm:px-6 md:px-8 lg:px-12 py-12 flex items-center">
      <div className="relative flex flex-col lg:flex-row justify-between items-start xl:items-center flex-1 gap-12">
        <div className="flex flex-1  flex-col lg:gap-[300px] gap-12 relative z-10">
          <DiscoverServicesBg className="absolute lg:bottom-0 xl:-left-[220px] lg:-left-32 w-full h-full -z-10 pointer-events-none" />
          <TextSlot>
            <p className="font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
              <span className="text-white tracking-[-3.28px]">
                Ready for New View?
                <br />
              </span>
              <span className="text-[#a4a4a4] tracking-[-3.28px]">Stay in the Glow</span>
            </p>
          </TextSlot>
          <TextSplitAnimationSlot>
            <p className="text-[#b2b2b2] text-md leading-[34px] font-normal">
              Subscribe for exclusive offers, beauty tips, and new professional highlights.
            </p>
          </TextSplitAnimationSlot>
        </div>

        <div className="flex flex-col  w-full lg:w-[500px] xl:w-[656px] h-auto items-center justify-center gap-2.5 px-6 py-10 bg-[#242424] rounded-[30px] z-10">
          <form
            onSubmit={handleSubmit(onSubmit)}
            className="flex flex-col w-full items-start gap-2"
          >
            <div className="flex flex-col w-full">
              <input
                type="text"
                {...register('fullName')}
                placeholder="Full name*"
                className="h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] text-base outline-none focus:ring-2 focus:ring-white"
              />
              {errors.fullName && (
                <p className="text-red-400 text-sm mt-1">{errors.fullName.message}</p>
              )}
            </div>

            <div className="flex flex-col lg:flex-row gap-2 w-full">
              <div className="flex flex-col w-full">
                <input
                  type="email"
                  {...register('email')}
                  placeholder="Email*"
                  className="h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] text-base outline-none focus:ring-2 focus:ring-white"
                />
                {errors.email && (
                  <p className="text-red-400 text-sm mt-1">{errors.email.message}</p>
                )}
              </div>

              <div className="flex flex-col w-full">
                <input
                  type="text"
                  {...register('phone')}
                  placeholder="Phone*"
                  className="h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] text-base outline-none focus:ring-2 focus:ring-white"
                />
                {errors.phone && (
                  <p className="text-red-400 text-sm mt-1">{errors.phone.message}</p>
                )}
              </div>
            </div>

            <div className="flex flex-col lg:flex-row gap-2 w-full">
              <div className="flex flex-col w-full">
                <input
                  type="text"
                  {...register('location')}
                  placeholder="Location*"
                  className="h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] text-base outline-none focus:ring-2 focus:ring-white"
                />
                {errors.location && (
                  <p className="text-red-400 text-sm mt-1">{errors.location.message}</p>
                )}
              </div>

              <div className="flex flex-col w-full">
                <input
                  type="text"
                  {...register('source')}
                  placeholder="Where did you hear about us*"
                  className="h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] text-base outline-none focus:ring-2 focus:ring-white"
                />
                {errors.source && (
                  <p className="text-red-400 text-sm mt-1">{errors.source.message}</p>
                )}
              </div>
            </div>

            <div className="flex flex-col w-full">
              <select
                {...register('service')}
                className={`h-14 w-full px-4 bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-base outline-none focus:ring-2 focus:ring-white hover:cursor-pointer
              ${selectedService === '' ? 'text-[#b1b1b1]' : 'text-white'}`}
              >
                <option value="">Select service*</option>
                <option value="hair">Hair Treatment</option>
                <option value="skin">Skin Care</option>
                <option value="makeup">Makeup</option>
              </select>

              {errors.service && (
                <p className="text-red-400 text-sm mt-1">{errors.service.message}</p>
              )}
            </div>

            <div className="flex flex-col w-full">
              <textarea
                {...register('message')}
                placeholder="Message*"
                rows={4}
                className="w-full bg-[#2d2d2d] rounded-[10px] border border-solid border-[#424242] text-[#fff] placeholder-[#b1b1b1] px-4 py-3 outline-none resize-none focus:ring-2 focus:ring-white"
              />
            </div>

            <Button
              type="submit"
              disabled={isSubmitting}
              variant="primary"
              size="sm"
              className="inline-flex items-center cursor-pointer! justify-center gap-2.5 px-6! py-3.5! bg-white rounded-[14px] text-black! hover:text-white! mt-4 "
            >
              {isSubmitting ? 'Submitting...' : 'Get Started Now'}
            </Button>
          </form>
        </div>
      </div>
    </div>
  );
};
