import { useNavigate } from 'react-router-dom';
import Button from '../modules/atoms/button';
import { Waiting } from '../components/svgIcons/waiting';
export default function WaitingApprovalPage() {
  const navigate = useNavigate();

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="flex flex-col items-center justify-center w-full xl:px-36">
        <div className="mb-8 flex items-start justify-start w-full">
          <button
            onClick={() => navigate('/registeration-verification')}
            className="font-normal cursor-pointer text-[#0a2e2e] text-xl underline whitespace-nowrap"
          >
            Back
          </button>
        </div>
        <div className="relative lg:w-2/4 mx-auto flex flex-col items-center justify-center w-full ">
          <div className="flex flex-col items-center justify-center w-full">
            <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
              <div className="relative flex items-center justify-center w-24 h-24 mx-auto mb-6">
                <div className="w-24 h-24 bg-[#004c4c] rounded-full border-2 border-solid border-[#004c4c]" />
                <div className="absolute inset-0 flex items-center justify-center">
                  <div className="w-6 h-6 text-white">
                    <Waiting />
                  </div>
                </div>
              </div>

              <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-4 text-center">
                Waiting for Approval
              </h2>

              <p className="font-outfit text-[#828282] text-light text-center mb-6 max-w-[500px] mx-auto">
                Congratulations! You have submitted your KYC documents. Our Team will review these
                documents.
              </p>
              <div className="flex flex-col gap-3 w-full">
                <Button
                  type="button"
                  onClick={() => navigate('/privacy-policy')}
                  className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center"
                >
                  Continue
                </Button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
