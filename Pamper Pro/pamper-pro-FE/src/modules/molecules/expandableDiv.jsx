import Arrow from '../../components/svgIcons/arrow';
import Close from '../../components/svgIcons/close';
import Loader from '../atoms/loader';
import { useRef, useEffect, useState } from 'react';
export default function ExpandableDiv({
  isLoading = false,
  isFetching = false,
  children,
  variant = 'primary',
  title,
  isExpanded = false,
  onToggle,
  maxHeight = '200px',
  onLoadMore,
}) {
  const baseStyles =
    'rounded-[20px] sm:rounded-[28px] p-4 md:p-6 relative overflow-hidden font-outfit transition-all h-full duration-400 ease-in-out w-full';
  const variants = {
    default: {
      container: 'bg-white',
      title: 'text-[#1C1C1C]',
      navigationButton: 'bg-white text-[#0A2E2E]',
      icon: 'text-[#0A2E2E]',
      children: 'text-[#1C1C1C]',
    },
    primary: {
      container: 'bg-[#004D4D] text-white',
      title: 'text-white',
      navigationButton: 'bg-white text-[#0A2E2E]',
      icon: 'text-[#004D4D]',
      children: 'text-white',
    },
    secondary: {
      container: 'bg-[#E6EDED]',
      title: 'text-[#1C1C1C]',
      navigationButton: 'bg-[#004D4D] text-white',
      icon: 'text-white',
      children: 'text-white',
    },
  };
  const scrollRef = useRef(null);
  const [isMobile, setIsMobile] = useState(false);

  useEffect(() => {
    const checkMobile = () => {
      setIsMobile(window.innerWidth < 1024);
    };
    checkMobile();
    window.addEventListener('resize', checkMobile);
    return () => window.removeEventListener('resize', checkMobile);
  }, []);

  const handleToggle = () => {
    if (onToggle) {
      onToggle();
    }
  };
  useEffect(() => {
    const div = scrollRef.current;
    if (!div) return;

    const handleScroll = () => {
      const { scrollTop, scrollHeight, clientHeight } = div;
      if (scrollTop + clientHeight >= scrollHeight - 200) {
        if (isFetching) return;
        onLoadMore?.();
      }
    };

    div.addEventListener('scroll', handleScroll, { passive: true });
    return () => {
      div.removeEventListener('scroll', handleScroll);
    };
  }, [onLoadMore, isFetching]);
  return (
    <div 
      className={`${baseStyles} ${variants[variant].container} ${isExpanded && !isMobile ? 'lg:h-full!' : ''}`}
      style={isExpanded && isMobile ? { 
        minHeight: 'calc(100vh - 120px)',
        // height: 'calc(100vh - 120px)',
      } : {}}
    >
      <div className="flex items-center justify-between mb-3 sm:mb-4 md:mb-[20px]">
        <h2
          className={`text-lg sm:text-xl md:text-[21.506px] font-medium ${variants[variant].title} tracking-[-0.6452px] font-outfit`}
        >
          {title}
        </h2>
        <div
          onClick={handleToggle}
          className={`w-10 h-10 sm:w-12 sm:h-12 md:w-[50px] md:h-[50px] ${variants[variant].navigationButton} rounded-[10px] sm:rounded-[12px] md:rounded-[14px] flex items-center justify-center cursor-pointer shrink-0`}
        >
          {isExpanded ? (
            <Close
              className={`w-4 h-4 sm:w-5 sm:h-5 ${variants[variant].icon === 'text-white' ? 'text-white' : variants[variant].icon}`}
            />
          ) : (
            <Arrow className={`w-5 h-5 mb-1 mr-1 ${variants[variant].icon}`} />
          )}
        </div>
      </div>
      <div
        ref={scrollRef}
        className="custom-scrollbar overflow-y-auto transition-all duration-500 ease-in-out pb-4 sm:pb-6 md:pb-20"
        style={{
          maxHeight: isExpanded 
            ? isMobile
              ? 'calc(100vh - 200px)' 
              : 'none'
            : maxHeight,
          height: isExpanded && !isMobile 
            ? '100%' 
            : isExpanded && isMobile
              ? 'calc(100vh - 200px)'
              : undefined,
        }}
      >
        {isLoading ? (
          <div className="flex items-center justify-center py-8 sm:py-10" key={Math.random()}>
            <Loader size={isMobile ? 40 : 48} color={variant === 'primary' ? '#ffffff' : '#004C4C'} />
          </div>
        ) : (
          <>
            {children}
            {isFetching && (
              <div className="flex justify-center py-3 sm:py-4">
                <Loader size={isMobile ? 40 : 48} color={variant === 'primary' ? '#ffffff' : '#004C4C'} />
              </div>
            )}
          </>
        )}
      </div>
    </div>
  );
}
