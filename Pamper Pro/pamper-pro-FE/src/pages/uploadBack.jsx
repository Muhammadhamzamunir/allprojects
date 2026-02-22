import { useNavigate, useSearchParams } from 'react-router-dom';
import { useState, useRef } from 'react';
import Button from '../modules/atoms/button';
import { ExclamationTriangle } from '../components/svgIcons/exclamationTriangle';
import { ImageBack } from '../components/svgIcons/imageBack';
export default function UploadBackPage() {
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const docType = searchParams.get('docType') || 'nationalCard';
  const docName = searchParams.get('docName') || 'Government ID';
  const [selectedFile, setSelectedFile] = useState(null);
  const [preview, setPreview] = useState(null);
  const [error, setError] = useState(null);
  const fileInputRef = useRef(null);

  const handleFileChange = e => {
    const file = e.target.files[0];
    if (file) {
      setSelectedFile(file);
      setError(null);
      const reader = new FileReader();
      reader.onloadend = () => {
        setPreview(reader.result);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleUploadClick = () => {
    fileInputRef.current?.click();
  };

  const handleConfirm = () => {
    // Navigate to waiting for approval page
    navigate('/waiting-approval');
  };

  const handleUploadAgain = () => {
    setSelectedFile(null);
    setPreview(null);
    setError(null);
    if (fileInputRef.current) {
      fileInputRef.current.value = '';
    }
  };

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="flex flex-col items-center justify-center w-full xl:px-36">
        <div className="mb-8 flex items-start justify-start w-full">
          <button
            onClick={() => navigate(-1)}
            className="font-normal cursor-pointer text-[#0a2e2e] text-xl underline whitespace-nowrap"
          >
            Back
          </button>
        </div>
        <div className="relative lg:w-2/4 mx-auto flex flex-col items-center justify-center w-full ">
          <div className="flex flex-col items-center justify-center w-full">
            <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
              <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                Back of {docName}
              </h2>
              <p className="font-outfit text-[#828282] text-light mb-6">
                To verify you, please upload all your {docName}.
              </p>

              <div className="w-full mb-6">
                {preview ? (
                  <div className="relative w-full aspect-[57/33] rounded-lg overflow-hidden bg-[#1C1C1C] border border-gray-200">
                    <img src={preview} alt="Preview" className="w-full h-full object-contain" />
                  </div>
                ) : (
                  <div
                    onClick={handleUploadClick}
                    className="relative w-full aspect-[57/33] rounded-lg bg-[#E6EDED] border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer hover:bg-[#D9E5E5] transition-colors"
                  >
                    <div className="flex flex-col items-center justify-center">
                      <ImageBack className="w-12 h-12 text-[#AD971F]! " />
                    </div>
                  </div>
                )}
                <input
                  type="file"
                  ref={fileInputRef}
                  onChange={handleFileChange}
                  accept="image/*"
                  className="hidden"
                />
              </div>

              {error && <p className="text-red-600 text-sm text-left w-full">{error}</p>}

              <div className="flex flex-col gap-3 w-full">
                {preview ? (
                  <>
                    <Button
                      type="button"
                      onClick={handleConfirm}
                      className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center"
                    >
                      Confirm
                    </Button>
                    <Button
                      type="button"
                      onClick={handleUploadAgain}
                      className="w-full text-base! h-[60px] bg-transparent! border-2 border-[#004C4C]! hover:bg-[#E6EDED]! text-[#004C4C]! font-outfit font-medium rounded-xl transition-colors flex items-center justify-center"
                    >
                      Upload Again
                    </Button>
                  </>
                ) : (
                  <Button
                    type="button"
                    onClick={handleUploadClick}
                    className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center"
                  >
                    Upload
                  </Button>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
