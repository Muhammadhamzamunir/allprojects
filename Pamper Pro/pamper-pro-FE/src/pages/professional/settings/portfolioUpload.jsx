import React, { useState, useEffect } from 'react';
import Masonry from 'react-masonry-css';
import Button from '../../../modules/atoms/button';
import PortfolioUploadModal from '../../../components/professional/portfolioUploadModal';
import CrossIcon from '../../../components/svgIcons/close';
import Modal from '../../../modules/atoms/modal';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import {
  useGetProfessionalDetailsQuery,
  useUpdateProfessionalProfileMutation,
} from '../../../store/api/professional/professionalApi';
import Loader from '../../../modules/atoms/loader';
export default function PortfolioUpload() {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [isModalSaving, setIsModalSaving] = useState(false);
  const [deleteIndex, setDeleteIndex] = useState(null);
  const [isDeleting, setIsDeleting] = useState(false);
  const currentUser = useSelector(selectCurrentUser);
  const { data: profileData, isLoading } = useGetProfessionalDetailsQuery(
    { userId: currentUser?._id },
    { skip: !currentUser?._id }
  );
  const [portfolioImages, setPortfolioImages] = useState([]);
  const [updateProfessionalProfile, { isLoading: isUpdating }] =
    useUpdateProfessionalProfileMutation();

  const profile = profileData?.data?.profile;

  useEffect(() => {
    if (profile?.portfolio?.length) {
      const existingImages = profile.portfolio.map(item => {
        const url = typeof item === 'string' ? item : item?.url || '';
        const urlParts = url.split('/');
        const filename = urlParts[urlParts.length - 1]?.split('?')[0] || 'image.jpg';

        return {
          url,
          preview: url,
          name: filename,
          size: 0,
          isUrl: true,
        };
      });

      setPortfolioImages(existingImages);
    } else {
      setPortfolioImages([]);
    }
  }, [profile]);

  const updatePortfolioOnServer = async nextImages => {
    if (!currentUser?._id || !profile?._id) return;

    const formData = new FormData();
    formData.append('_id', currentUser._id);
    formData.append('profileId', profile._id);
    formData.append('name', currentUser?.name || profile?.name || '');
    formData.append('email', currentUser?.email || profile?.email || '');
    formData.append('phone', currentUser?.phone || '');
    formData.append('dob', profile.dob || '');
    formData.append('gender', profile.gender || '');
    formData.append('location', JSON.stringify(profile.location || {}));
    formData.append('workingHours', JSON.stringify(profile.workingHours || []));
    formData.append('about', profile?.about || '');
    formData.append('profilePicture', profile.profilePicture);

    nextImages.forEach(img => {
      if (img.isUrl && img.url) {
        formData.append('portfolio', img.url);
      } else if (!img.isUrl && img.file) {
        formData.append('portfolio', img.file);
      }
      if (profile?.dob) {
      }
    });

    try {
      await updateProfessionalProfile(formData).unwrap();
      setPortfolioImages(nextImages);
    } catch (error) {
      console.error('Failed to update portfolio', error);
    }
  };

  const handleAddImages = () => {
    setIsModalOpen(true);
  };

  const handleModalContinue = async data => {
    try {
      setIsModalSaving(true);
      const newImages = data.allImages.map(img => {
        if (img.isUrl) {
          const url = img.url;
          const urlParts = url.split('/');
          const filename = urlParts[urlParts.length - 1]?.split('?')[0] || 'image.jpg';

          return {
            url,
            preview: url,
            name: filename,
            size: 0,
            isUrl: true,
          };
        }

        const file = img.file;
        const preview = img.preview || (file ? URL.createObjectURL(file) : '');

        return {
          file,
          preview,
          name: file?.name || 'image.jpg',
          size: file?.size || 0,
          isUrl: false,
        };
      });

      const merged = [...portfolioImages, ...newImages];
      await updatePortfolioOnServer(merged);
      setIsModalOpen(false);
    } catch (error) {
      console.error('Error uploading images:', error);
      // TODO: Show error toast
    } finally {
      setIsModalSaving(false);
    }
  };

  const handleDeleteImage = async index => {
    const updated = portfolioImages.filter((_, i) => i !== index);
    await updatePortfolioOnServer(updated);
  };

  // Masonry breakpoints
  const breakpointColumnsObj = {
    default: 3,
    1100: 3,
    700: 2,
    500: 1,
  };
  if (isLoading) {
    return (
      <div className="w-full">
        <Loader size={20} color="#004D4D" className="mx-auto" />
      </div>
    );
  }

  return (
    <div className="w-full">
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 md:p-6 relative lg:max-w-5xl w-full">
        <div className="mb-4 sm:mb-6 md:mb-8 flex items-center justify-between gap-4">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Portfolio
          </h2>
        </div>

        {portfolioImages.length > 0 ? (
          <Masonry
            breakpointCols={breakpointColumnsObj}
            className="flex w-auto -ml-2 sm:-ml-3 md:-ml-4"
            columnClassName="pl-2 sm:pl-3 md:pl-4 bg-clip-padding"
          >
            {portfolioImages.map((image, index) => (
              <div
                key={index}
                className="relative mb-2 sm:mb-3 md:mb-4 group cursor-pointer rounded-[10px] sm:rounded-[14px] overflow-hidden"
              >
                <img
                  src={image.preview || image.url}
                  alt={`Portfolio ${index + 1}`}
                  className="w-full h-auto object-cover rounded-[10px] sm:rounded-[14px]"
                  loading="lazy"
                />
                {portfolioImages.length > 1 && (
                  <button
                    onClick={() => setDeleteIndex(index)}
                    className="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 w-8 h-8 sm:w-10 sm:h-10 cursor-pointer bg-[#004D4D] text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-label="Delete image"
                  >
                    <CrossIcon className="w-3 h-3 sm:w-4 sm:h-4 fill-white stroke-white text-white" />
                  </button>
                )}
              </div>
            ))}
          </Masonry>
        ) : (
          <div className="text-center py-8 sm:py-12 md:py-16">
            <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#565A73] font-outfit mb-4 sm:mb-6">
              No portfolio images yet. Click the button below to add your first image.
            </p>
          </div>
        )}

        <div className="mt-4 sm:mt-6 md:mt-8">
          <Button
            variant="tertiary"
            size="md"
            onClick={handleAddImages}
            className="w-full bg-[#004D4D] hover:bg-[#003D3D] text-white font-outfit font-medium text-sm sm:text-base md:text-[16px] rounded-[10.698px] px-4 sm:px-5 md:px-6 py-3 sm:py-4 md:py-5"
          >
            + Add More Images
          </Button>
        </div>
      </div>

      <PortfolioUploadModal
        open={isModalOpen}
        onClose={() => {
          if (!isModalSaving) setIsModalOpen(false);
        }}
        onContinue={handleModalContinue}
        isSaving={isModalSaving}
      />

      {/* Delete Confirmation Modal */}
      <Modal
        open={deleteIndex !== null}
        onClose={() => {
          if (!isDeleting) setDeleteIndex(null);
        }}
        title="Remove image"
        maxWidth="420px"
      >
        <div className="pt-2 pb-4 flex flex-col gap-3 sm:gap-4 px-4 sm:px-6 md:px-0">
          <p className="text-xs sm:text-sm text-[#565A73] font-outfit wrap-break-word">
            Are you sure you want to remove this image from your portfolio? This action cannot be
            undone. The image will be removed from your public portfolio.
          </p>
          <div className="flex flex-col sm:flex-row justify-end gap-3 mt-2">
            <Button
              variant="outline"
              size="xxl"
              className="w-full sm:w-auto sm:mt-0 mt-4 sm:mt-8 text-sm sm:text-base"
              disabled={isDeleting}
              onClick={() => setDeleteIndex(null)}
            >
              Cancel
            </Button>
            <Button
              variant="tertiary"
              size="md"
              disabled={isDeleting || deleteIndex === null}
              onClick={async () => {
                if (deleteIndex === null) return;
                try {
                  setIsDeleting(true);
                  await handleDeleteImage(deleteIndex);
                  setDeleteIndex(null);
                } finally {
                  setIsDeleting(false);
                }
              }}
              className="bg-[#D92D20] hover:bg-[#B42318] text-sm sm:text-base"
            >
              {isDeleting ? <Loader size={18} color="#ffffff" /> : 'Delete'}
            </Button>
          </div>
        </div>
      </Modal>
    </div>
  );
}
