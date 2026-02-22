import React, { useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import Button from '../../modules/atoms/button';
import { TextSlot, BlockSlot } from '../../modules/molecules/motionSlots';

const Maintenance = () => {
  const navigate = useNavigate();
  const isValidAccess = useRef(false);
  useEffect(() => {
    const apiRedirect = sessionStorage.getItem('apiRedirect');
    if (apiRedirect !== 'maintenance') {
      navigate('/not-found', { replace: true });
    }
  }, [navigate]);

  const handleGoHome = () => {
    sessionStorage.removeItem('apiRedirect');
    navigate('/');
  };

  return (
    <div className="min-h-screen w-full bg-gradient-to-br from-[#004D4D] via-[#003333] to-[#001a1a] flex items-center justify-center px-4 sm:px-6 md:px-8 relative overflow-hidden">
      <div className="relative z-10 max-w-4xl w-full text-center">
        <TextSlot>
          <h1 className="text-white mb-8 font-normal text-[clamp(8rem,20vw,12rem)] leading-[0.9] tracking-[-0.05em] ">
            🔧
          </h1>
        </TextSlot>

        <TextSlot>
          <h2 className="text-white font-normal text-[clamp(1.5rem,5vw,3rem)] leading-[1.2] mb-6">
            We're Under Maintenance
          </h2>
        </TextSlot>

        <TextSlot>
          <p className="text-white/80 font-normal text-[clamp(1rem,3vw,1.25rem)] leading-[1.6] mb-10 max-w-2xl mx-auto">
            We're working hard to improve your experience. We'll be back shortly with something
            beautiful!
          </p>
        </TextSlot>

        <BlockSlot>
          <Button
            variant="primary"
            size="md"
            onClick={handleGoHome}
            className="w-full sm:w-auto min-w-[200px] text-sm!"
          >
            Go Home
          </Button>
        </BlockSlot>
      </div>
    </div>
  );
};

export default Maintenance;
