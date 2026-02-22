import React, { useState, useEffect, useRef } from 'react';
import { services } from '../../data/services';
import GoldenCircle from '../svgIcons/goldenCircle';
import GoldenDot from '../svgIcons/goldenDot';
import DiscoverServicesBg from '../svgIcons/discoverServicesBg';
import { TextSlot, TextSplitAnimationSlot, BlockSlot } from '../../modules/molecules/motionSlots';
import { splitTextAnimate } from '../../modules/molecules/motionAnimations';
import { motion } from 'framer-motion';

const SERVICE_ANGLES = [0, 60, 90, 270, 300];
const AUTO_SWITCH_INTERVAL = 3000; // 3 seconds

const DiscoverServices = () => {
  const [currentService, setCurrentService] = useState(0);
  const [isMobile, setIsMobile] = useState(false);
  const [dotRotation, setDotRotation] = useState(SERVICE_ANGLES[0] || 0);
  const intervalRef = useRef(null);
  const isTransitioningRef = useRef(false);

  useEffect(() => {
    const checkMobile = () => setIsMobile(window.innerWidth < 1170);
    checkMobile();
    window.addEventListener('resize', checkMobile);
    return () => window.removeEventListener('resize', checkMobile);
  }, []);

  // Auto-switch interval
  useEffect(() => {
    const startInterval = () => {
      // Clear any existing interval
      if (intervalRef.current) {
        clearInterval(intervalRef.current);
      }

      // Start new interval
      intervalRef.current = setInterval(() => {
        if (!isTransitioningRef.current) {
          setCurrentService(prev => (prev + 1) % services.length);
        }
      }, AUTO_SWITCH_INTERVAL);
    };

    startInterval();
    return () => {
      if (intervalRef.current) {
        clearInterval(intervalRef.current);
      }
    };
  }, [currentService]); // Restart interval when currentService changes

  // Smooth rotation calculation
  useEffect(() => {
    const baseAngle = SERVICE_ANGLES[currentService] ?? (currentService * 360) / services.length;

    setDotRotation(prev => {
      // Normalize previous rotation to 0-360 range
      const normalizedPrev = ((prev % 360) + 360) % 360;

      // Calculate shortest path (forward or backward)
      let diff = baseAngle - normalizedPrev;

      // Handle wrap-around: choose shortest path
      if (diff > 180) {
        diff -= 360;
      } else if (diff < -180) {
        diff += 360;
      }

      // Return new rotation (adding to prev maintains continuity)
      return prev + diff;
    });

    // Set transitioning flag during animation
    isTransitioningRef.current = true;
    const transitionTimer = setTimeout(() => {
      isTransitioningRef.current = false;
    }, 1000); // Match transition duration

    return () => clearTimeout(transitionTimer);
  }, [currentService]);

  const handleServiceClick = index => {
    if (index === currentService || isTransitioningRef.current) return;

    // Clear existing interval
    if (intervalRef.current) {
      clearInterval(intervalRef.current);
    }

    // Update service immediately
    setCurrentService(index);

    // Interval will restart automatically due to useEffect dependency
  };

  const currentServiceData = services[currentService];

  return (
    <div className="w-full min-h-[400px] md:min-h-[600px] lg:min-h-[766px] bg-[#FAFAFA] py-8 md:py-12 lg:py-[20px]">
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        <div className="flex flex-col gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-8 md:mb-10 lg:mb-[50px]">
          <TextSlot>
            <p className="text-[#004D4D] font-inter font-medium text-xs sm:text-sm md:text-[14px] leading-[1.429em] tracking-[0.06em] uppercase">
              KEY SERVICES
            </p>
          </TextSlot>
          <TextSlot>
            <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
              Discover Services
            </h2>
          </TextSlot>
        </div>

        {/* ======= DESKTOP SECTION ======= */}
        {!isMobile && (
          <BlockSlot className="relative w-full  min-h-[400px] md:min-h-[500px] lg:h-[568px] bg-[#1C1C1C] rounded-2xl md:rounded-[28px] overflow-hidden">
            {/* Background SVG */}
            <div className="absolute inset-0 z-0">
              <DiscoverServicesBg />
            </div>
            <div className="relative z-10 h-full p-4 sm:p-6 md:p-8 lg:p-0 max-w-[1600px] ">
              <div className="md:absolute md:top-[40px] md:left-[57px] mb-6 md:mb-0">
                <div
                  className="text-[#FAFAFA] font-normal text-[clamp(1.5rem,4vw,3rem)] leading-[1.208em] tracking-[-0.08em] max-w-[190px] transition-all duration-1000 ease-in-out"
                  key={`title-${currentService}`}
                >
                  {splitTextAnimate(currentServiceData.title)}
                </div>
                <div
                  className="text-[#C2C2C2] font-normal text-base sm:text-lg md:text-xl lg:text-2xl leading-[1.5em] max-w-[200px] md:max-w-[400px] lg:max-w-[400px] xl:max-w-[763px] mt-2 transition-all duration-1000 ease-in-out"
                  key={`desc-${currentService}`}
                >
                  {splitTextAnimate(currentServiceData.description, 0.2)}
                </div>
              </div>
              <div className="flex flex-row justify-between items-end absolute bottom-[57px] left-[57px] right-[57px]">
                <motion.div
                  initial={{ opacity: 0, y: 100 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.8, ease: 'easeOut' }}
                  key={`image-${currentService}`}
                  className="max-w-[200px] md:max-w-[300px] lg:max-w-[350px] xl:max-w-[510px] h-auto rounded-xl overflow-hidden"
                >
                  <img
                    src={currentServiceData.image}
                    alt={`${currentServiceData.title} Service`}
                    className="w-full h-full object-contain transition-all duration-1000 linear"
                  />
                </motion.div>
                <div className="relative w-[500px] h-[413px] flex items-center justify-center top-[160px]">
                  <div className="absolute inset-0">
                    <GoldenCircle width={413} height={413} />
                  </div>

                  <div
                    className="absolute transition-transform duration-1000 ease-in-out "
                    style={{
                      top: '55%',
                      left: '41.5%',
                      transform: `translate(-50%, -50%) rotate(${dotRotation}deg) translateY(-180px)`,
                      transformOrigin: 'center center',
                    }}
                  >
                    <GoldenDot />
                  </div>

                  {services.map((service, index) => {
                    const isActive = index === currentService;

                    const angle = SERVICE_ANGLES[index] ?? (index * 360) / services.length;
                    const radius = 265;
                    const x = Math.cos(((angle - 90) * Math.PI) / 180) * radius;
                    const y = Math.sin(((angle - 90) * Math.PI) / 180) * radius;

                    return (
                      <div
                        key={index}
                        className={`absolute transition-all duration-500 ease-in-out pr-[10px] cursor-pointer hover:scale-105 ${
                          isActive
                            ? 'text-[#FAFAFA] text-xl font-normal'
                            : 'text-[#777777] text-lg font-normal hover:text-[#AD971F]'
                        } leading-[1.5em] text-center whitespace-nowrap`}
                        style={{
                          left: `calc(41.5% + ${x}px)`,
                          top: `calc(55% + ${y}px)`,
                          transform: 'translate(-50%, -50%)',
                        }}
                        onClick={() => handleServiceClick(index)}
                      >
                        {service.title}
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          </BlockSlot>
        )}

        {/* ======= MOBILE SECTION ======= */}
        {isMobile && (
          <div className="relative w-full min-h-[280px] bg-[#1C1C1C] rounded-2xl overflow-hidden">
            <div className="relative z-10 h-full p-4 flex flex-col justify-start items-start">
              <div className="mb-6 lg:ml-10 flex flex-col gap-2 justify-center items-start">
                <p className="text-[#FAFAFA] font-normal text-xl leading-[1.208em] tracking-[-0.08em] max-w-[180px] transition-all duration-1000 ease-in-out">
                  {currentServiceData.title}
                </p>
                <p className="text-[#C2C2C2] font-normal text-xs leading-[1.5em] max-w-[250px] mt-2 transition-all duration-1000 ease-in-out">
                  {currentServiceData.description}
                </p>
              </div>
              <div className="flex flex-col md:flex-row items-center justify-center md:justify-between w-full lg:px-10 gap-[10px] md:gap-0">
                <div className="md:max-w-[320px] lg:max-w-[400px] sm:max-h-[200px] max-h-[150px] rounded-xl overflow-hidden">
                  <img
                    src={currentServiceData.image}
                    alt={`${currentServiceData.title} Service`}
                    className="w-full h-full object-contain transition-all duration-1000 ease-in-out"
                  />
                </div>
                <div className="relative w-[200px] h-[200px] flex items-center justify-center md:right-10 lg:right-0 top-[70px]">
                  <div className="absolute inset-0">
                    <GoldenCircle width={200} height={200} />
                  </div>

                  <div
                    className="absolute transition-transform duration-1000 ease-in-out"
                    style={{
                      top: '50%',
                      left: '50%',
                      transform: `translate(-50%, -50%) rotate(${dotRotation}deg) translateY(-70px)`,
                      transformOrigin: 'center center',
                    }}
                  >
                    <GoldenDot />
                  </div>

                  {services.map((service, index) => {
                    const isActive = index === currentService;

                    const angle = SERVICE_ANGLES[index] ?? (index * 360) / services.length;
                    const radius = 129;
                    const x = Math.cos(((angle - 90) * Math.PI) / 180) * radius;
                    const y = Math.sin(((angle - 90) * Math.PI) / 180) * radius;

                    return (
                      <div
                        key={index}
                        className={`absolute transition-all duration-500 ease-in-out pr-[6px] cursor-pointer hover:scale-105 ${
                          isActive
                            ? 'text-[#FAFAFA] text-sm font-outfit font-normal'
                            : 'text-[#777777] text-xs font-outfit font-normal hover:text-[#AD971F]'
                        } leading-[1.5em] text-center whitespace-nowrap`}
                        style={{
                          left: `calc(50% + ${x}px)`,
                          top: `calc(50% + ${y}px)`,
                          transform: 'translate(-50%, -50%)',
                        }}
                        onClick={() => handleServiceClick(index)}
                      >
                        {service.title}
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};

export default DiscoverServices;
