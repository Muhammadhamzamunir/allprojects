import React, { useState, useRef, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useSelector } from 'react-redux';
import Button from '../../../modules/atoms/button';
import CloseIcon from '../../../components/svgIcons/close';
import Loader from '../../../modules/atoms/loader';
import { selectProfile } from '../../../store/slices/professionalProfileSlice';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { useUpdateProfessionalProfileMutation } from '../../../store/api/professional/professionalApi';
export default function UploadPortfolio() {
  const navigate = useNavigate();
  const profile = useSelector(selectProfile);
  const currentUser = useSelector(selectCurrentUser);
  const [updateProfessionalProfile, { isLoading: isSaving }] =
    useUpdateProfessionalProfileMutation();
  const [dragActive, setDragActive] = useState(false);
  const [selectedImages, setSelectedImages] = useState([]); // Array of {file, preview, name, size, url, isUrl}
  const [urlInput, setUrlInput] = useState('');
  const [urlLoading, setUrlLoading] = useState(false);
  const fileInputRef = useRef(null);
  // Format file size
  const formatFileSize = bytes => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
  };

  const handleDrag = e => {
    e.preventDefault();
    e.stopPropagation();
    if (e.type === 'dragenter' || e.type === 'dragover') {
      setDragActive(true);
    } else if (e.type === 'dragleave') {
      setDragActive(false);
    }
  };

  const handleDrop = e => {
    e.preventDefault();
    e.stopPropagation();
    setDragActive(false);

    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      handleFiles(e.dataTransfer.files);
    }
  };

  const handleFileInput = e => {
    if (e.target.files && e.target.files[0]) {
      handleFiles(e.target.files);
    }
  };

  const handleFiles = async files => {
    const fileArray = Array.from(files);
    const imageFiles = fileArray.filter(file => file.type.startsWith('image/'));

    const newImages = await Promise.all(
      imageFiles.map(file => {
        return new Promise(resolve => {
          const reader = new FileReader();
          reader.onloadend = () => {
            resolve({
              file,
              preview: reader.result,
              name: file.name,
              size: file.size,
              isUrl: false,
            });
          };
          reader.readAsDataURL(file);
        });
      })
    );

    setSelectedImages(prev => [...prev, ...newImages]);
  };

  const handleBrowseClick = () => {
    fileInputRef.current?.click();
  };

  const handleUrlUpload = async () => {
    if (!urlInput.trim()) return;

    setUrlLoading(true);
    try {
      // Validate URL is an image
      const imageUrl = urlInput.trim();

      // Create a temporary image to validate
      const img = new Image();
      img.crossOrigin = 'anonymous';

      img.onload = () => {
        // Extract filename from URL or use default
        const urlParts = imageUrl.split('/');
        const filename = urlParts[urlParts.length - 1].split('?')[0] || 'image.jpg';

        // Try to get file size via fetch (may not work due to CORS)
        fetch(imageUrl, { method: 'HEAD' })
          .then(response => {
            const size = response.headers.get('content-length') || 0;

            const newImage = {
              url: imageUrl,
              preview: imageUrl,
              name: filename,
              size: parseInt(size, 10),
              isUrl: true,
            };

            setSelectedImages(prev => [...prev, newImage]);
            setUrlInput('');
            setUrlLoading(false);
          })
          .catch(() => {
            // If we can't get size, use 0
            const newImage = {
              url: imageUrl,
              preview: imageUrl,
              name: filename,
              size: 0,
              isUrl: true,
            };

            setSelectedImages(prev => [...prev, newImage]);
            setUrlInput('');
            setUrlLoading(false);
          });
      };

      img.onerror = () => {
        alert('Invalid image URL. Please enter a valid image URL.');
        setUrlLoading(false);
      };

      img.src = imageUrl;
    } catch (error) {
      console.error('Error loading image from URL:', error);
      alert('Error loading image from URL. Please try again.');
      setUrlLoading(false);
    }
  };

  const handleRemoveImage = index => {
    setSelectedImages(prev => prev.filter((_, i) => i !== index));
  };

  const handleSave = () => {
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

    // Append both existing links and new files into the same "portfolio" array field
    selectedImages.forEach(img => {
      if (img.isUrl && img.url) {
        formData.append('portfolio', img.url);
      } else if (!img.isUrl && img.file) {
        formData.append('portfolio', img.file);
      }
    });

    updateProfessionalProfile(formData)
      .unwrap()
      .then(() => {
        navigate('/professional');
      })
      .catch(error => {
        console.error('Failed to save portfolio', error);
      });
  };

  // Populate initial portfolio from profile (array of links)
  useEffect(() => {
    if (profile?.portfolio?.length) {
      const existingImages = profile.portfolio.map(link => {
        const url = typeof link === 'string' ? link : link?.url || '';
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

      setSelectedImages(existingImages);
    }
  }, [profile]);

  // Cleanup preview URLs when component unmounts
  useEffect(
    () => () => {
      selectedImages.forEach(img => {
        if (img.preview && !img.isUrl && img.preview.startsWith('blob:')) {
          URL.revokeObjectURL(img.preview);
        }
      });
    },
    [selectedImages]
  );

  return (
    <div className="bg-white flex items-center justify-center">
      <div className="w-full max-w-[1028px]">
        <div className="bg-[#E6EDED] rounded-[28px] p-6 relative">
          {/* Header */}
          <div className="mb-8">
            <h1 className="text-[24px] lg:text-[32px] font-medium text-[#202224] font-outfit tracking-[-1px] mb-4">
              Upload Portfolio
            </h1>
            <p className="text-[14px] lg:text-[16px] font-normal text-black font-outfit leading-[27.923px] tracking-[-0.32px]">
              Complete these tasks to set up your account
            </p>
          </div>

          <div className="flex flex-col gap-[30px] items-center">
            {/* Upload Section */}
            <div className="flex flex-col gap-[20px] items-start w-full">
              {/* Drag and Drop Area */}
              <div
                className={`relative rounded-[14px] h-[257px] flex flex-col items-center justify-center px-[22px] py-4 cursor-pointer transition-colors w-full ${
                  dragActive ? 'bg-[#004D4D]/5' : 'bg-white'
                }`}
                onDragEnter={handleDrag}
                onDragLeave={handleDrag}
                onDragOver={handleDrag}
                onDrop={handleDrop}
                onClick={handleBrowseClick}
              >
                {/* Custom Dashed Border */}
                <svg
                  className="absolute inset-0 w-full h-full pointer-events-none"
                  style={{ borderRadius: '14px' }}
                >
                  <rect
                    x="0.5"
                    y="0.5"
                    width="calc(100% - 1px)"
                    height="calc(100% - 1px)"
                    rx="13.5"
                    fill="none"
                    stroke={dragActive ? '#004D4D' : 'rgba(2,2,2,0.55)'}
                    strokeWidth="1"
                    strokeDasharray="12 8"
                    strokeDashoffset="0"
                  />
                </svg>
                <div className="flex flex-col gap-4 items-center justify-center text-center">
                  {/* Image Icon */}
                  <div className="w-[60px] h-[60px] flex items-center justify-center">
                    <svg
                      width="60"
                      height="60"
                      viewBox="0 0 60 60"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M45 15H15C12.7909 15 11 16.7909 11 19V41C11 43.2091 12.7909 45 15 45H45C47.2091 45 49 43.2091 49 41V19C49 16.7909 47.2091 15 45 15Z"
                        stroke="#004D4D"
                        strokeWidth="2"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                      <path
                        d="M21 23C22.6569 23 24 21.6569 24 20C24 18.3431 22.6569 17 21 17C19.3431 17 18 18.3431 18 20C18 21.6569 19.3431 23 21 23Z"
                        stroke="#004D4D"
                        strokeWidth="2"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                      <path
                        d="M11 35L18 28L25 35L35 25L45 35L49 31"
                        stroke="#004D4D"
                        strokeWidth="2"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                    </svg>
                  </div>

                  {/* Text */}
                  <div className="flex flex-col gap-1 items-center text-center max-w-[250px]">
                    <p className="text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                      Drop your image here, or <span className="text-[#004D4D]">browse</span>
                    </p>
                    <p className="text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                      Supports: PNG, JPG, JPEG, WEBP
                    </p>
                  </div>
                </div>

                <input
                  ref={fileInputRef}
                  type="file"
                  accept="image/png,image/jpg,image/jpeg,image/webp"
                  multiple
                  onChange={handleFileInput}
                  className="hidden"
                />
              </div>

              {/* Uploaded Images Preview */}
              {selectedImages.length > 0 && (
                <div className="flex flex-col gap-[10px] w-full">
                  {selectedImages.map((image, index) => (
                    <div
                      key={index}
                      className="bg-white border border-[rgba(2,2,2,0.2)] rounded-[14px] px-[15px] py-[15px] flex flex-col gap-[10px]"
                    >
                      <div className="flex gap-4 items-start w-full">
                        {/* Thumbnail */}
                        <div className="bg-[#D9D9D9] rounded-[5px] w-[54px] h-[54px] shrink-0 overflow-hidden">
                          <img
                            src={image.preview}
                            alt={image.name}
                            className="w-full h-full object-cover"
                          />
                        </div>

                        {/* File Info */}
                        <div className="flex-1 flex flex-col gap-1 min-w-0">
                          <div className="flex gap-[10px] items-center h-full justify-between">
                            <p className="flex-1 text-[16px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.48px] truncate">
                              {image.name}
                            </p>
                            {selectedImages.find(img => img.url) > 1 && (
                              <button
                                onClick={() => handleRemoveImage(index)}
                                className="flex  cursor-pointer items-start justify-start hover:opacity-70 transition-opacity"
                                aria-label="Remove image"
                              >
                                <CloseIcon className="w-5 h-5 text-[#004C4C]" />
                              </button>
                            )}
                          </div>
                          <div className="flex gap-1 items-start text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                            <p className="whitespace-nowrap">
                              {image.size > 0 ? formatFileSize(image.size) : ''}
                            </p>
                          </div>
                        </div>
                      </div>

                      {/* Progress Bar */}
                      <div className="h-[4px] w-full bg-[#E6EDED] rounded-full overflow-hidden">
                        <div
                          className="h-full bg-[#004D4D] rounded-full transition-all duration-300"
                          style={{ width: '100%' }}
                        />
                      </div>
                    </div>
                  ))}
                </div>
              )}

              {/* <div className="flex flex-col gap-2 w-full">
                <label className="text-[15px] font-normal text-[#001B1B] font-outfit leading-[20px]">
                  Import from URL
                </label>
                <div className="flex flex-col md:flex-row gap-2 bg-[#F2F2F2] border border-black/20 rounded-lg p-2">
                  <input
                    type="text"
                    placeholder="Add file URL"
                    value={urlInput}
                    onChange={e => setUrlInput(e.target.value)}
                    onKeyPress={e => e.key === 'Enter' && handleUrlUpload()}
                    disabled={urlLoading}
                    className="flex-1 px-[14px] py-[10px] text-[15px] text-[grey] font-outfit placeholder:text-[grey] outline-none disabled:opacity-50"
                  />
                  <Button
                    variant="outline"
                    size="sm"
                    onClick={handleUrlUpload}
                    disabled={urlLoading}
                    // containerClassName="w-full"
                    className="rounded-lg! w-full! md:w-auto!"
                  >
                    {urlLoading ? <Loader size={18} color="#ffffff" /> : 'Upload'}
                  </Button>
                </div>
              </div> */}
            </div>

            {/* Save Button */}
            <div className="flex items-center justify-between gap-4 w-full">
              <Button
                variant="outline"
                size="xxl"
                type="button"
                className="w-full mt-8! "
                onClick={() => navigate('/professional')}
              >
                Cancel
              </Button>
              <Button variant="tertiary" onClick={handleSave} className="w-ful">
                {isSaving ? <Loader size={18} color="#ffffff" /> : 'Save Portfolio'}
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
