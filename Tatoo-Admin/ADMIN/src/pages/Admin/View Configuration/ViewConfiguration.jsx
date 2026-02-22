import React, { useContext, useEffect, useState } from "react";
import AuthContext from "../../../contexts/AuthContext";
import { getBusinesses, getSpecificBusiness } from "../../../apis";
import toast from "react-hot-toast";
import { FiDownload } from "react-icons/fi";

const ViewConfiguration = () => {
  const { authUser } = useContext(AuthContext);
  const [businesses, setBusinesses] = useState([]);
  const [selectedBusiness, setSelectedBusiness] = useState(null);
  const [config, setConfig] = useState([]);
  const [service, setService] = useState([]);
  const [lines, setLines] = useState([]);
  const [individual, setIndividual] = useState([]);
  const [acceptedPaymentMethods, setAcceptedPaymentMethods] = useState([]);
  const [otherDetails, setOtherDetails] = useState([]);
  const [offerBanners, setOfferBanners] = useState([]);
  const [advBanners, setAdvBanners] = useState([]);
  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);
  useEffect(() => {
    if (authUser && authUser.user && authUser.user.id) {
      const tr = toast.loading("Business Loading")
      getBusinesses(authUser.user.id)
        .then((response) => {
          const data = response.data;
          if (Array.isArray(data.businesses)) {
            setBusinesses(data.businesses);
            handleSelectBusiness(data.businesses[0])
          } else {
            console.error("Expected array but got:", data);
            setBusinesses([]);
          }
        })
        .catch((error) => {
          console.error("Error fetching businesses:", error);
          setBusinesses([]);
        })
        .finally(() => {
          toast.remove(tr)
        });
    }
  }, [authUser]);

  const handleSelectBusiness = (business) => {
    setSelectedBusiness(business);

    const tr = toast.loading("Data Loading")
    getSpecificBusiness(authUser.user.id, business.id)
      .then((response) => {
        const businessConfig = response.data.businessConfigurations[0];

        if (businessConfig) {
          console.log(businessConfig);
          setConfig(
            businessConfig.targets.map((target) => ({
              targetName: target.targetName,
              input: target.percentage,
              targetAmount: target.amount,
              targetBonus: target.bonus,
              targetQuote: target.quote,
            }))
          );
         
          setService(
            businessConfig.commissions.map((commission) => ({
              serviceName: commission.serviceName,
              commission: commission.commissionPercentage,
            }))
          );

          setLines(
            businessConfig.teamPerformanceTargets.map((target) => ({
              saleOutTarget: target.saleTargetPercentage,
              teamBonus: target.bonusPercentage,
            }))
          );

          // setIndividual(
          //   businessConfig?.individualPerformanceTargets.map((target) => ({
          //     saleOutTarget: target.saleTargetPercentage,
          //     teamBonus: target.bonusPercentage,
          //   }))
          // );

          setAcceptedPaymentMethods(businessConfig.acceptedPaymentMethods);
          setOtherDetails(businessConfig.otherDetails);
          setOfferBanners(businessConfig.offerBanners);
          setAdvBanners(businessConfig.advBanners);
        } else {
          setConfig([]);
          setService([]);
          setLines([]);
          setIndividual([]);
          setAcceptedPaymentMethods([]);
          setOtherDetails([]);
          setOfferBanners([]);
          setAdvBanners([]);
        }
      })
      .catch((error) => {
        console.error("Error fetching specific business configuration:", error);

        setConfig([

        ]);
        setService([]);
        setLines([]);
        setIndividual([]);
        setAcceptedPaymentMethods([]);
        setOtherDetails([]);
        setOfferBanners([]);
        setAdvBanners([]);
      })
      .finally(() => {
        toast.remove(tr)
      });
  };

  return (
    <div className="w-full min-h-[100vh] m-3 p-3 md:px-10 text-[#575757] bg-white-A700">
      <p className="font-ubuntu mt-5 font-medium text-[18px] uppercase mb-2">
        Business Configuration
      </p>

      <div className="flex gap-4 mt-10 flex-wrap mb-16 px-2 ">
        {businesses.map((business, index) => (
          <button
            key={index}
            className={`p-2 px-4 ${selectedBusiness && selectedBusiness.id === business.id
              ? "text-white-A700 bg-[#1B3B36]"
              : "text-[#1B3B36] border-[#1B3B36]"
              }`}
            onClick={() => handleSelectBusiness(business)}
          >
            {business.businessName}
          </button>
        ))}
      </div>

      <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase">
        Multiple Target
      </p>
      <div className="mb-10 overflow-x-auto m-2">
        <table className="min-w-full mx-auto rounded-md overflow-x-auto">
          <thead>
            <tr className="text-left text-[#575757] text-[18px] font-ubuntu h-[85px]">
              <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                Target Name
              </th>
              <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase border-l-0">
                Target Amount
              </th>
              <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                Target Bonus
              </th>
              <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                Target Quote
              </th>
            </tr>
          </thead>
          <tbody>
            {config.length > 0 ? config.map((target, index) => (
              <tr
                key={index}
                className="text-left uppercase border-b-[2px] border-[#D9D9D9] text-[#6B6B6B] font-ubuntu h-[85px]"
              >
                <td className="py-2 border-b-[2px]">{target.targetName}</td>
                <td className="py-2 border-b-[2px]">{target.targetAmount}</td>
                <td className="py-2 border-b-[2px]">{target.targetBonus}</td>
                <td className="py-2 border-b-[2px]">{target.targetQuote}</td>
              </tr>
            )) : (
              <tr

                className="text-left  h-[85px]"
              >
                <td className="py-2  text-red-500 ">No Record Found</td>

              </tr>
            )


            }
          </tbody>
        </table>
      </div>

      <div className="flex flex-col md:flex-row gap-16 mt-20">
        <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase">
            Service Commission
          </p>
          <div className="mb-10 overflow-x-auto m-2">
            <table className="min-w-full mx-auto overflow-x-auto">
              <thead>
                <tr className="text-left text-[#575757] text-[18px] font-ubuntu h-[85px]">
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                    Service Name
                  </th>
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase border-l-0">
                    Commission (%)
                  </th>
                </tr>
              </thead>
              <tbody>
                {service.length > 0 ?
                  service.map((commission, index) => (
                    <tr
                      key={index}
                      className="text-left border-b-[2px] border-[#D9D9D9] text-[#6B6B6B] uppercase font-ubuntu h-[85px]"
                    >
                      <td className="py-2 border-b-[2px]">
                        {commission.serviceName}
                      </td>
                      <td className="py-2 border-b-[2px]">
                        {commission.commission}%
                      </td>
                    </tr>
                  )) : (<tr

                    className="text-left  h-[85px]"
                  >
                    <td className="py-2  text-red-500 ">No Record Found</td>

                  </tr>)}
              </tbody>
            </table>
          </div>
        </div>
        <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase">
            Team Performance Target
          </p>
          <div className="mb-10 overflow-x-auto m-2">
            <table className="min-w-full mx-auto overflow-x-auto">
              <thead>
                <tr className="text-left text-[#575757] text-[18px] font-ubuntu h-[85px]">
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                    Sale Out Target
                  </th>
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase border-l-0">
                    Team Bonus (%)
                  </th>
                </tr>
              </thead>
              <tbody>
                {lines.length > 0 ? lines.map((target, index) => (
                  <tr
                    key={index}
                    className="text-left border-b-[2px] border-[#D9D9D9] text-[#6B6B6B] uppercase font-ubuntu h-[85px]"
                  >
                    <td className="py-2 border-b-[2px]">
                      {target.saleOutTarget}
                    </td>
                    <td className="py-2 border-b-[2px]">{target.teamBonus}%</td>
                  </tr>
                )) : (<tr

                  className="text-left fon h-[85px]"
                >
                  <td className="py-2  text-red-500 ">No Record Found</td>

                </tr>)

                }
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div className="flex flex-col md:flex-row gap-16 mt-20">
        {/* <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase">
            Individual Performance Target
          </p>
          <div className="mb-10 overflow-x-auto m-2">
            <table className="min-w-full mx-auto overflow-x-auto">
              <thead>
                <tr className="text-left text-[#575757] text-[18px] font-ubuntu h-[85px]">
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase">
                    Service Name
                  </th>
                  <th className="py-2 border-b-[2px] border-[#D9D9D9] uppercase border-l-0">
                    Commission (%)
                  </th>
                </tr>
              </thead>
              <tbody>
                {individual.length > 0 ? individual.map((target, index) => (
                  <tr
                    key={index}
                    className="text-left border-b-[2px] border-[#D9D9D9] text-[#6B6B6B] uppercase font-ubuntu h-[85px]"
                  >
                    <td className="py-2 border-b-[2px]">
                      {target.saleOutTarget}
                    </td>
                    <td className="py-2 border-b-[2px]">{target.teamBonus}%</td>
                  </tr>
                )) : (<tr

                  className="text-left fon h-[85px]"
                >
                  <td className="py-2  text-red-500 ">No Record Found</td>

                </tr>)
                }
              </tbody>
            </table>
          </div>
        </div> */}
        <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase">
            Accepted Payment Methods
          </p>
          <div className="shadow-lg h-[200px]  p-4 flex flex-col mt-10 md:w-[444px] rounded">
            <ul>
              {acceptedPaymentMethods.length > 0 ? acceptedPaymentMethods.map((method, index) => (
                <li key={index} className="flex items-center space-x-2 p-2">
                  <div className="bg-[#1B3B36] rounded-full h-4 w-4"></div>
                  <span>{method}</span>
                </li>
              )) : (<tr

                className="text-left fon h-[85px]"
              >
                <td className="py-2  text-red-500 ">No Record Found</td>

              </tr>)}
            </ul>
          </div>
        </div>
      </div>

      <div className="flex flex-col md:flex-row gap-16 mt-20">
        <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase ">
            Offer Banners
          </p>
          <div className="shadow-lg   p-8 flex flex-col mt-8 md:w-[444px] rounded">
            {offerBanners.length > 0 ? (
              <div className=" flex justify-center gap-4">
                <img
                  src="/images/pdf.png"
                  alt="Advertisement Banner"
                  className=""
                />
                <p>Offer Banner</p>
                <a target="_blank" href={`https://tattoo.shellcode.cloud${offerBanners}`}>
                  <FiDownload />
                </a>
              </div>
            ) : (<p className="flex justify-center text-red-600">Not Found</p>)
            }
          </div>
        </div>
        <div className="flex-1">
          <p className="font-ubuntu mt-5 font-[500] leading-[29px] text-[18px] uppercase ">
            promotion / advertisement banner
          </p>
          <div className="shadow-lg   p-8 flex flex-col mt-8 md:w-[444px] rounded">
            {advBanners.length > 0 ? (
              <div className=" flex justify-center gap-4">
                <img
                  src="/images/pdf.png"
                  alt="Advertisement Banner"
                  className=""
                />
                <p>promotion Banner</p>
                <a target="_blank" href={`https://tattoo.shellcode.cloud${advBanners}`}>
                  <FiDownload />
                </a>
              </div>
            ) : (<p className="flex justify-center text-red-600">Not Found</p>)
            }
          </div>
        </div>
      </div>

      <div className="font-ubuntu mt-16 font-[400] leading-[29px] text-[18px] uppercase ">
        Other Details
      </div>
      <div className="flex flex-col mt-8">
        {otherDetails.length > 0 ? otherDetails.map((item, index) => (
          <div key={index} className="mb-4">
            <p className="shadow-lg p-8 rounded font-ubuntu text-[14px] text-[#575757] ">
              {item}
            </p>
          </div>
        )) : (<tr

          className="text-left fon h-[85px]"
        >
          <td className="py-2  text-red-500 ">No Record Found</td>

        </tr>)}
      </div>
    </div>
  );
};

export default ViewConfiguration;
