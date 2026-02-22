import React from 'react';
import { useNavigate } from 'react-router-dom';
import { useSelector } from 'react-redux';
import {
  selectProfileComplete,
  selectHasService,
  selectHasPortfolio,
  selectHasProfile,
} from '../../../store/slices/professionalProfileSlice';
import Loader from '../../../modules/atoms/loader';
import TaskCard from '../../../components/professional/TaskCard';
import Button from '../../../modules/atoms/button';

export default function ProfileCompletion() {
  const navigate = useNavigate();
  const profileComplete = useSelector(selectProfileComplete);
  const hasService = useSelector(selectHasService);
  const hasPortfolio = useSelector(selectHasPortfolio);
  const hasProfile = useSelector(selectHasProfile);
  return (
    <div className="bg-white flex items-center justify-center">
      <div className="w-full max-w-[1028px]">
        <div className="bg-[#E6EDED] rounded-[28px] p-6 relative">
          {/* Header */}
          <div className="mb-8">
            <h1 className="text-[24px] lg:text-[32px] font-medium text-[#202224] font-outfit tracking-[-1px] mb-4">
              Welcome! Let's get you started
            </h1>
            <p className="text-[14px] lg:text-[16px] font-normal text-black font-outfit leading-[27.923px] tracking-[-0.32px]">
              Complete these tasks to set up your account
            </p>
          </div>

          <div className="flex flex-col gap-5 mb-8">
            <TaskCard
              title="Complete your Professional Profile"
              description="These fields are optional and can be updated anytime via the dashboard, Improves visibility and customer discovery"
              isCompleted={hasProfile}
              buttonText={hasProfile ? 'Edit' : 'Get started'}
              onButtonClick={() => navigate('/professional/profile-completion/details')}
              buttonVariant={hasProfile ? 'outline' : 'primary'}
            />

            <TaskCard
              title="Add your first Service"
              description="Create your first Service that you offering"
              isCompleted={hasService}
              buttonText={hasService ? 'Edit' : 'Get started'}
              onButtonClick={() => navigate('/professional/profile-completion/add-service')}
              buttonVariant={hasService ? 'outline' : 'primary'}
              disabled={!hasProfile}
            />

            <TaskCard
              title="Upload Portfolio"
              description="Add high-quality images to showcase your Portfolio"
              isCompleted={hasPortfolio}
              buttonText={hasPortfolio ? 'Edit' : 'Get started'}
              onButtonClick={() => navigate('/professional/profile-completion/upload-portfolio')}
              buttonVariant={hasPortfolio ? 'outline' : 'primary'}
              disabled={!hasProfile || !hasService}
            />
          </div>

          <div className="flex justify-center">
            <Button
              variant="tertiary"
              onClick={() => navigate('/professional/profile-completion/subscription-plans')}
              disabled={!hasProfile || !hasService || !hasPortfolio}
            >
              Continue
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
