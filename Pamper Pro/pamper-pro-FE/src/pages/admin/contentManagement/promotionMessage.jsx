import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Input from '../../../modules/atoms/input';
import Button from '../../../modules/atoms/button';
import { useUpdateAnnouncementMutation, useGetAnnouncementsQuery ,useCreateAnnouncementMutation} from '../../../store/api/admin/announcementApi';
import Loader from '../../../modules/atoms/loader';
export default function PromotionMessage() {
  const [updateAnnouncement, { isLoading: isUpdating }] = useUpdateAnnouncementMutation();
  const [createAnnouncement, { isLoading: isCreating }] = useCreateAnnouncementMutation();
  const { data: announcements } = useGetAnnouncementsQuery('professional');
  const navigate = useNavigate();
  const [message, setMessage] = useState('');

  useEffect(() => {
    if (announcements?.data) {
      const professionalAnnouncement = announcements.data.find(
        announcement => announcement.audienceRole === 'professional'
      );
      if (professionalAnnouncement?.announcementMessage) {
        setMessage(professionalAnnouncement.announcementMessage);
      }
    }
  }, [announcements]);

  const handleUpdate = () => {
    const professionalAnnouncement = announcements.data.find(
      announcement => announcement.audienceRole === 'professional'
    );
    if(professionalAnnouncement){
      updateAnnouncement({
        announcementId: professionalAnnouncement?._id,
        announcementMessage: message,
        audienceRole: 'professional',
      });
    } else {
      createAnnouncement({
        announcementMessage: message,
        audienceRole: 'professional',
      });
    }
  };

  const handleClose = () => {
    navigate('/admin/content-management');
  };

  return (
    <div className="bg-[#E6EDED] rounded-[28px] p-6 max-w-full font-outfit">
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-3xl font-semibold text-[#1C1C1C]">Important Message</h1>
        <div className="flex items-center gap-3">
          <Button variant="outline" size="lg" onClick={handleUpdate} className="">
            {isUpdating || isCreating ? <Loader size={18} color="##004D4D" /> : 'Update Message'}
          </Button>
          <button
            onClick={handleClose}
            className="w-10 h-10 rounded-lg cursor-pointer bg-[#004D4D] text-white flex items-center justify-center hover:bg-[#003333] transition-colors"
            aria-label="Close"
          >
            <svg
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M15 5L5 15M5 5L15 15"
                stroke="currentColor"
                strokeWidth="2"
                strokeLinecap="round"
                strokeLinejoin="round"
              />
            </svg>
          </button>
        </div>
      </div>

      <div className="space-y-4">
        <label className="block text-base font-normal text-[#001B1B]">
          Important Message by Admin to Professionals
        </label>
        <Input
          type="text"
          placeholder="Important Message by Admin"
          variant="filled"
          size="lg"
          value={message}
          onChange={e => setMessage(e.target.value)}
          className="max-w-3xl"
        />
      </div>
    </div>
  );
}
