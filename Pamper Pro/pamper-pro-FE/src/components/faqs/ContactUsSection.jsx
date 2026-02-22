import React from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../modules/atoms/input';
import Button from '../../modules/atoms/button';
import contactSchema from '../../validations/contact';
import { toast } from 'sonner';
import Loader from '../../modules/atoms/loader';

const ContactUsSection = () => {
  const {
    register,
    handleSubmit,
    formState: { errors, isSubmitting },
    reset,
  } = useForm({
    resolver: yupResolver(contactSchema),
  });

  const onSubmit = async data => {
    try {
      console.log('Contact Form Submitted:', data);
      toast.success('Message sent successfully!');
      reset();
    } catch (error) {
      console.error('Error submitting form:', error);
      toast.error('Failed to send message. Please try again.');
    }
  };

  return (
    <div className="w-full bg-[#FAFAFA] py-8 sm:py-10 lg:py-12">
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        <div className="mx-auto">
          <div className="mb-12">
            <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em] mb-2">
              Contact Form
            </h2>
          </div>

          <div className="mb-16 bg-[#F3F3F3] rounded-[28px] p-8 w-full">
            <form onSubmit={handleSubmit(onSubmit)} className="space-y-6 w-full">
              <div className="flex flex-col md:flex-row gap-4">
                <Input
                  label="Your Name"
                  placeholder="Mark"
                  variant="outline"
                  size="lg"
                  error={!!errors.name}
                  errorMessage={errors.name?.message}
                  className="bg-white!"
                  {...register('name')}
                />

                <Input
                  label="Email Address"
                  type="email"
                  placeholder="Mark@gmail.com"
                  variant="outline"
                  size="lg"
                  error={!!errors.email}
                  errorMessage={errors.email?.message}
                  className="bg-white!"
                  {...register('email')}
                />

                <Input
                  label="Phone Number"
                  placeholder="Enter phone"
                  variant="outline"
                  size="lg"
                  error={!!errors.phone}
                  errorMessage={errors.phone?.message}
                  className="bg-white!"
                  {...register('phone')}
                />
              </div>

              <div className="w-full">
                <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
                  Your Message
                </label>
                <textarea
                  placeholder="Message"
                  rows={6}
                  className={`w-full px-5 py-4 text-base rounded-lg font-outfit font-normal transition-all duration-200 ease-in-out focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed bg-white! border placeholder:text-[#808080] text-gray-900 focus:border-[#004D4D] focus:ring-[#004D4D]/20 ${
                    errors.message
                      ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
                      : 'border-gray-300'
                  }`}
                  {...register('message')}
                />
                {errors.message && (
                  <p className="mt-1.5 text-sm text-red-500">{errors.message.message}</p>
                )}
              </div>

              <Button
                type="submit"
                disabled={isSubmitting}
                className=" text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333] text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
              >
                {isSubmitting && <Loader size={18} color="#ffffff" />}
                <span>{isSubmitting ? 'Sending...' : 'Leave Us a Message'}</span>
              </Button>
            </form>
          </div>

          <div className="mb-8 flex  flex-wrap items-center justify-between">
            <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em] mb-12">
              We are always <br /> happy to assist you
            </h2>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl">
              <div>
                <h3 className="text-[#000000] font-normal text-2xl mb-2 ">Email Address</h3>
                <div className="w-12 h-0.5 bg-[#000000] mb-4"></div>
                <p className="text-[#000000] font-normal text-lg mb-2">help@info.com</p>
                <p className="text-[#000000] font-normal text-base mt-6">Working hours: </p>
                <p className="text-[#000000] font-normal text-base">
                  Monday - Friday 6 am to 8 pm EST
                </p>
              </div>

              <div>
                <h3 className="text-[#000000] font-normal text-2xl mb-2">Number</h3>
                <div className="w-12 h-0.5 bg-[#000000] mb-4"></div>
                <p className="text-[#000000] font-normal text-lg mb-2">(808) 998-34256</p>
                <p className="text-[#000000] font-normal text-base mt-6">Assistance hours: </p>
                <p className="text-[#000000] font-normal text-base">
                  Monday - Friday 6 am to 8 pm EST
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default ContactUsSection;
