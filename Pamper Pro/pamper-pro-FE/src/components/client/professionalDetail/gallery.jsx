import React, { useState } from 'react';
import Masonry from 'react-masonry-css';

function Gallery({ gallery = [] }) {
  const [selectedImage, setSelectedImage] = useState(null);

  if (!gallery || gallery.length === 0) {
    return (
      <div className="text-center py-10 text-[#1C1C1C] font-outfit font-normal">
        No portfolio images available
      </div>
    );
  }

  const breakpointColumnsObj = {
    default: 3,
    1024: 3,
    768: 2,
    640: 1,
  };

  const openModal = image => {
    setSelectedImage(image);
  };

  const closeModal = () => {
    setSelectedImage(null);
  };

  return (
    <div>
      <Masonry
        breakpointCols={breakpointColumnsObj}
        className="flex w-auto -ml-4"
        columnClassName="pl-4 bg-clip-padding"
      >
        {gallery.map((image, index) => (
          <div
            key={index}
            className="mb-4 break-inside-avoid cursor-pointer group relative overflow-hidden rounded-[14px]"
            onClick={() => openModal(image)}
          >
            <img
              src={image}
              alt={`Portfolio ${index + 1}`}
              className="w-full h-auto object-cover transition-transform duration-300 group-hover:scale-105"
              loading="lazy"
            />
            <div className="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300 rounded-[14px]" />
          </div>
        ))}
      </Masonry>

      {/* Image Modal */}
      {selectedImage && (
        <div
          className="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4"
          onClick={closeModal}
        >
          <div className="relative max-w-7xl max-h-full">
            <button
              onClick={closeModal}
              className="absolute top-4 right-4 text-white text-4xl font-bold hover:text-gray-300 z-10"
              aria-label="Close"
            >
              ×
            </button>
            <img
              src={selectedImage}
              alt="Portfolio"
              className="max-w-full max-h-[90vh] object-contain"
              onClick={e => e.stopPropagation()}
            />
          </div>
        </div>
      )}
    </div>
  );
}

export default Gallery;
