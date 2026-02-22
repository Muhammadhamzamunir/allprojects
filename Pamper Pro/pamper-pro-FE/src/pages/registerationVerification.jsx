import { useNavigate } from 'react-router-dom';
import { useState } from 'react';
import { Passport } from '../components/svgIcons/passport';
import { NationalCard } from '../components/svgIcons/nationalCard';
import { HealthCard } from '../components/svgIcons/healthCard';
import ChevronDown from '../components/svgIcons/chevronDown';
import Button from '../modules/atoms/button';
import { VerifcationCard } from '../components/svgIcons/verifcationCard';
import { ExclamationTriangle } from '../components/svgIcons/exclamationTriangle';

export default function RegisterationVerificationPage() {
  const navigate = useNavigate();
  const [selectedDoc, setSelectedDoc] = useState(null);
  const [error, setError] = useState('');

  const documents = [
    {
      id: 'passport',
      icon: Passport,
      title: 'Passport',
      displayName: 'Passport',
      description: 'One side',
      iconColor: '#231F20',
      warning:
        'PamperPro does not accept Any other ID card for identity verification other than Nigerian ID.',
    },
    {
      id: 'nationalCard',
      icon: NationalCard,
      title: 'National Identity Card',
      displayName: 'National Identity Card',
      description: 'Both sides',
      iconColor: '#231F20',
      warning:
        'PamperPro does not accept Any other ID card for identity verification Except Nigerian ID.',
    },
    {
      id: 'healthCard',
      icon: HealthCard,
      title: 'National Health Insurance Card',
      displayName: 'National Health Insurance Card',
      description: 'Both sides',
      iconColor: '#231F20',
      warning:
        'PamperPro does not accept Any other ID card for identity verification other than National Health Insurance Card.',
    },
  ];

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="max-w-7xl mx-auto flex items-center justify-center w-full gap-10 lg:gap-16">
        <div className="mb-8 flex items-start justify-start w-full">
          <button
            onClick={() => navigate('/signup')}
            className="font-normal cursor-pointer text-[#0a2e2e] text-xl underline whitespace-nowrap"
          >
            Back
          </button>
        </div>
        <div className="relative lg:w-2/4 mx-auto flex flex-col items-center justify-center w-full ">
          <div className="flex flex-col items-center justify-center w-full">
            <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
              <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                Verify Your Identity
              </h2>
              <p className="font-outfit text-[#828282] text-light mb-6">
                To verify your identity, you can upload one of the following documents:
              </p>

              <div className="flex flex-col w-full items-start gap-3 mb-4">
                {documents.map(doc => {
                  const IconComponent = doc.icon;
                  const isSelected = selectedDoc === doc.id;

                  return (
                    <div
                      key={doc.id}
                      className="flex flex-col items-start  relative self-stretch w-full"
                    >
                      <div
                        className={`group flex items-center justify-between pl-4 sm:pl-6 pr-4 py-3.5 relative self-stretch w-full rounded-lg cursor-pointer transition-all duration-300 ease-in-out ${
                          isSelected ? 'bg-[#004C4C]' : 'bg-[#E6EDED] hover:bg-[#004C4C]'
                        }`}
                        onClick={() => {
                          setSelectedDoc(isSelected ? null : doc.id);
                          setError('');
                        }}
                      >
                        <div className="inline-flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
                          <div className="shrink-0">
                            <div
                              className={`w-8 h-8 sm:w-[34px] sm:h-[34px] transition-colors duration-300 ${
                                isSelected
                                  ? 'text-white [&_svg_path]:fill-white!'
                                  : 'text-[#231F20] group-hover:text-white [&_svg_path]:group-hover:fill-white!'
                              }`}
                            >
                              <IconComponent className="w-full h-full" />
                            </div>
                          </div>
                          <div className="flex flex-col items-start gap-1 flex-1 min-w-0">
                            <div
                              className={`w-full font-bold text-base transition-colors duration-300 ${
                                isSelected ? 'text-white' : 'text-[#231F20] group-hover:text-white'
                              }`}
                            >
                              {doc.title}
                            </div>
                            <div
                              className={`w-full text-xs tracking-[0.25px] transition-colors duration-300 ${
                                isSelected
                                  ? 'text-white/80'
                                  : 'text-[#61626B] group-hover:text-white/80'
                              }`}
                            >
                              {doc.description}
                            </div>
                          </div>
                        </div>
                        <div className="flex w-6 items-center gap-2 shrink-0">
                          <div
                            className={`relative w-6 h-6 text-[#231F20] group-hover:text-white ${isSelected ? 'text-white' : 'rotate-270'}`}
                          >
                            <ChevronDown className="w-full h-full" />
                          </div>
                        </div>
                      </div>
                      <div
                        className={`flex  items-center gap-2 bg-[#FFF7D6] p-4 rounded-b-lg w-full ${isSelected ? 'block' : 'hidden'}`}
                      >
                        <ExclamationTriangle className="w-5 h-5 text-[#AC8C00]" />
                        <p className="text-[#AC8C00] text-xs">{doc.warning}</p>
                      </div>
                    </div>
                  );
                })}
              </div>

              <div className="flex flex-col items-center gap-[29px] self-stretch w-full">
                {error && <p className="text-red-600 text-sm text-left w-full">{error}</p>}
                <Button
                  type="button"
                  onClick={() => {
                    if (selectedDoc) {
                      setError('');
                      const docType = documents.find(doc => doc.id === selectedDoc);
                      navigate(
                        `/upload-front?docType=${selectedDoc}&docName=${encodeURIComponent(docType.displayName)}`
                      );
                    } else {
                      setError('Please select a document type to continue');
                    }
                  }}
                  className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2"
                >
                  <span className="flex items-center gap-2">
                    <VerifcationCard className="w-6 h-6" /> Continue to Verification
                  </span>
                </Button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
