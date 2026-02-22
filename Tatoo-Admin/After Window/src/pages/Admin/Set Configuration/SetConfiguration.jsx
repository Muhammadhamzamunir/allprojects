
import React, { useRef, useEffect } from "react";
import { useState } from "react";
import { FiUpload } from "react-icons/fi";
import { FiPlus } from "react-icons/fi";
import { useContext } from "react";
import AuthContext from "../../../contexts/AuthContext";
import { createbusinessConfiguration, getBusinesses, getTodaysExpenses } from "../../../apis";
import { getSpecificBusiness, UploadFile } from "../../../apis";
import { updateSpecificBusinessConfig } from "../../../apis";
import toast from "react-hot-toast";

export default function SetConfiguration() {
  const { authUser } = useContext(AuthContext);
  const [advbannerChnage, setadvbannerchnage] = useState(false)
  const [offerbannerChnage, setaofferbannerchnage] = useState(false)
  const [alreadyConfig, setalreadyConfig] = useState(false);
  const [alredayConfigId, setalredayConfigId] = useState(null)
  const [businesses, setBusinesses] = useState([]);
  const [selectedBusiness, setSelectedBusiness] = useState(null);
  const [selectedService, setSelectedService] = useState([{ serviceName: '', commissionPercentage: '', serviceId: '', businessId: selectedBusiness?.id, }]);
  const [additionalServices, setAdditionalServices] = useState([]);
  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);
  const [todayExpense, settodayExpense] = useState(0);
  const [MonthlyExpense, setMonthlyExpense] = useState(0);
  useEffect(() => {
    if (authUser && authUser.user && authUser.user.id) {
      const tr = toast.loading("Data Loading")
      getBusinesses(authUser.user.id)
        .then((response) => {
          const data = response.data;
        
          if (Array.isArray(data.businesses)) {
            setBusinesses(data.businesses);
            handleSelectBusiness(data?.businesses[0]);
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


  const handleSelectBusiness = async (business) => {
    setSelectedBusiness(business);
     
    const { data: expense } = await getTodaysExpenses(business.id);
    
    settodayExpense(expense.todaysExpense)
    const updatedLines = lines.map(line => ({
      ...line,
      perDayExpense: expense.todaysExpense
    }));
    setLines(updatedLines)
    setMonthlyExpense(expense.thisMonthExpense)
    const tr = toast.loading("Data Loading")
    getSpecificBusiness(authUser.user.id, business.id)
      .then((response) => {
        toast.remove(tr)
        const businessConfig = response.data.businessConfigurations[0];


        if (businessConfig) {
          setalreadyConfig(true)

          setalredayConfigId(businessConfig.id)
          setConfig(
            businessConfig.targets.map((target) => ({
              targetName: target.targetName,
              input: target.percentage,
              targetAmount:((parseInt(target.percentage) / 100) * MonthlyExpense) + MonthlyExpense,
              targetBonus: target.bonus,
              targetQuote: target.quote,
            }))
          );
          setaccaptedPaymentMethods(businessConfig.acceptedPaymentMethods);

          setSelectedService(businessConfig.commissions);

          setLines(
            businessConfig.teamPerformanceTargets.map((target) => ({
              saleOutTarget: target.saleTargetPercentage,
              teamBonus: target.bonusPercentage,
            }))
          );

          // setIndividual(
          //   businessConfig.individualPerformanceTargets.map((target) => ({
          //     saleOutTarget: target.saleTargetPercentage,
          //     teamBonus: target.bonusPercentage,
          //   }))
          // );

          setotherDetails(businessConfig.otherDetails);

          setofferBanners(businessConfig.offerBanners);
          setadvBanners(businessConfig.advBanners);

        } else {
          setalredayConfigId(null)
          setalreadyConfig(false)
          setaofferbannerchnage(false)
          setadvbannerchnage(false)
          setConfig([
            {
              targetName: "",
              input: "",
              targetAmount: "",
              targetBonus: "",
              targetQuote: "",
            },
          ]);
          setSelectedService([{ serviceName: '', commissionPercentage: '', serviceId: '', businessId: selectedBusiness?.id, }]);
          setLines([{ saleOutTarget: 0, teamBonus: 0, perDayExpense: 0 }]);
          setIndividual([{ saleOutTarget: 0, teamBonus: 0, perDayExpense: 0 }]);
          setaccaptedPaymentMethods([]);
          setotherDetails([""]);
          setpaymentMethods(["Cash", "Card", "Upi"])
          setofferBanners(null);
          setadvBanners(null);
        }
      })
      .catch((error) => {
        console.error("Error fetching specific business configuration:", error);
        toast.remove(tr)
        setConfig([
          {
            targetName: "",
            input: "",
            targetAmount: "",
            targetBonus: "",
            targetQuote: "",
          },
        ]);
        setService([{ serviceName: "", commission: "" }]);
        setSelectedService([{ serviceName: '', commissionPercentage: '', serviceId: '', businessId: selectedBusiness?.id }])
        setLines([{ saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense }]);
        setIndividual([{ saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense }]);
        setaccaptedPaymentMethods([]);
        setotherDetails([""]);
        setofferBanners(null);
        setadvBanners(null);
      })
      .finally(() => {
        toast.remove(tr)
      });
  };



  const offerBannerRef = useRef(null);
  const advBannersRef = useRef(null);
  const [config, setConfig] = useState([
    {
      targetName: "",
      input: "",
      targetAmount: "",
      targetBonus: "",
      targetQuote: "",
    },
  ]);
  const [service, setService] = useState([{ serviceName: '', commissionPercentage: '', serviceId: '', businessId: selectedBusiness?.id, }]);
  const handleAddMore = () => {
    setConfig([
      ...config,
      {
        targetName: "",
        input: "",
        targetAmount: "",
        targetBonus: "",
        targetQuote: "",
      },
    ]);
  };
  const [paymentMethods, setpaymentMethods] = useState(["Cash", "Card", "Upi"]);
  const [acceptedPaymentMethods, setaccaptedPaymentMethods] = useState([]);
  const [newPaymentMethod, setNewPaymentMethod] = useState("");
  const [addingPaymentMethod, setAddingPaymentMethod] = useState(false);
  const [offerBanners, setofferBanners] = useState(null);
  const [advBanners, setadvBanners] = useState(null);
  const [otherDetails, setotherDetails] = useState([""]);
  const [lines, setLines] = useState([{ saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense }]);
  const handleInputChange = (index, field, value) => {

    if (field === 'input') {
      const newConfig = [...config];
      const percentage = (value / 100) * MonthlyExpense;
      let newVal = percentage + MonthlyExpense;
      newConfig[index][field] = value;
      newConfig[index]['targetAmount'] = newVal;
      setConfig(newConfig);

    } else {
      const newConfig = [...config];
      newConfig[index][field] = value;
      setConfig(newConfig);
    }

  };

  const handleAddMoreService = () => {
    setSelectedService([...selectedService, { serviceName: '', commissionPercentage: '', serviceId: '', businessId: selectedBusiness?.id }]);
  };

  const handleServiceChange = (index, key, value, serviceId = '') => {
    const updatedServices = [...selectedService];
    updatedServices[index] = {
      ...updatedServices[index],
      [key]: value,
      businessId: selectedBusiness.id
    };
    setSelectedService(updatedServices);
  };

  const handleServiceChange2 = (index, key, value, serviceId = '') => {
    const updatedServices = [...selectedService];
    updatedServices[index] = {
      ...updatedServices[index],
      [key]: value,
      serviceId: serviceId,
      businessId: selectedBusiness.id
    };
    setSelectedService(updatedServices);
  };
  const handleAdditionalServiceChange = (index, key, value) => {
    const updatedAdditionalServices = [...additionalServices];
    updatedAdditionalServices[index][key] = value;
    setAdditionalServices(updatedAdditionalServices);
  };


  const handleAddMoreLines = () => {
    setLines([...lines, { saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense }]);
  };

  const handleInputChangeLines = (index, field, value) => {
    const newConfig = [...lines];
    newConfig[index][field] = value;
    setLines(newConfig);
  };
  const [individual, setIndividual] = useState([
    { saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense },
  ]);

  const handleAddMoreIndividual = () => {
    setIndividual([...individual, { saleOutTarget: 0, teamBonus: 0, perDayExpense: todayExpense }]);
  };
  const handleInputChangeIndividual = (index, field, value) => {

    const newConfig = [...individual];
    newConfig[index][field] = value;
    setIndividual(newConfig);
  };
  const handleAddMoreotherDetails = () => {
    setotherDetails([...otherDetails, ""]);
  };
  const handleotherDetailsInputChange = (index, value) => {
    const newotherDetails = [...otherDetails];
    newotherDetails[index] = value;
    setotherDetails(newotherDetails);
  };
  const handleOfferBannerImageChange = (event) => {
    const file = event.target.files[0];
    setofferBanners(file);
    setaofferbannerchnage(true)
  };
  const handleofferBannerClick = () => {
    offerBannerRef.current.click();
  };
  const handleadvBannersChange = (event) => {
    const file = event.target.files[0];
    setadvBanners(file);
    setadvbannerchnage(true);
  };
  const handleadvBannersClick = () => {
    advBannersRef.current.click();
  };
  const handleSelectPaymentMethod = (event) => {
    const value = event.target.value;
    let updatedMethods;
    if (acceptedPaymentMethods.includes(value)) {
      updatedMethods = acceptedPaymentMethods.filter(
        (method) => method !== value
      );
    } else {
      updatedMethods = [...acceptedPaymentMethods, value];
    }
    setaccaptedPaymentMethods(updatedMethods);
  };

  const handleAddPaymentMethod = () => {
    if (newPaymentMethod.trim() !== "") {
      setpaymentMethods([...paymentMethods, newPaymentMethod]);
      setNewPaymentMethod("");
      setAddingPaymentMethod(false);
    }
  };

  const handleSave = async () => {

    if (!advBanners || !offerBanners || otherDetails.length < 0 || !selectedService || !config || !lines || acceptedPaymentMethods.length < 0 || !individual) {
      return toast.error("Please Fill all Fileds and Upload Banner images")
    }


    if (selectedBusiness) {
      const tr = toast.loading("Submitting...")
      if (alreadyConfig) {
        try {
          let advBannerResponse, offerBannerResponse;
          if (offerbannerChnage) {

            const offerBannerFormData = new FormData();
            offerBannerFormData.append('file', offerBanners);
            const { data } = await UploadFile(offerBannerFormData)
            offerBannerResponse = data
          }
          if (advbannerChnage) {

            const advBannerFormData = new FormData();
            advBannerFormData.append('file', advBanners);
            const { data } = await UploadFile(advBannerFormData)
            advBannerResponse = data
          }

          const obj = {
            adminId: authUser.user.id,
            businessId: selectedBusiness.id,
            targets: config.map((target) => ({
              targetName: target.targetName,
              percentage: target.input,
              amount: target.targetAmount,
              bonus: target.targetBonus,
              quote: target.targetQuote,
            })),
            commissions: selectedService,
            teamPerformanceTargets: lines.map((line) => ({
              perDayExpense: todayExpense || 0,
              saleTargetPercentage: line.saleOutTarget,
              bonusPercentage: line.teamBonus,
            })),
            // individualPerformanceTargets: individual.map((line) => ({
            //   perDayExpense: todayExpense || 0,
            //   saleTargetPercentage: line.saleOutTarget,
            //   bonusPercentage: line.teamBonus,
            // })),
            acceptedPaymentMethods,
            offerBanners: offerbannerChnage ? offerBannerResponse.fileUrl : offerBanners,
            advBanners: advbannerChnage ? advBannerResponse?.fileUrl : advBanners,
            otherDetails,
          };

          const { data: res } = await createbusinessConfiguration(obj);
          toast.remove(tr)
          if (!res.status) return toast.error(res.message)
          toast.success(res.message)
          handleSelectBusiness(selectedBusiness);
        } catch (error) {

          toast.error(error?.response?.data?.message)
        }

        //update
      } else {
        try {
          const advBannerFormData = new FormData();
          advBannerFormData.append('file', advBanners);
          const offerBannerFormData = new FormData();
          offerBannerFormData.append('file', offerBanners);
          const [advBannerResponse, offerBannerResponse] = await Promise.all([
            UploadFile(advBannerFormData), UploadFile(offerBannerFormData)
          ]);
          const obj = {
            adminId: authUser.user.id,
            businessId: selectedBusiness.id,
            targets: config.map((target) => ({
              targetName: target.targetName,
              percentage: target.input,
              amount: target.targetAmount,
              bonus: target.targetBonus,
              quote: target.targetQuote,
            })),
            commissions: selectedService,
            teamPerformanceTargets: lines.map((line) => ({
              perDayExpense: todayExpense || 0,
              saleTargetPercentage: line.saleOutTarget,
              bonusPercentage: line.teamBonus,
            })),
            // individualPerformanceTargets: individual.map((line) => ({
            //   perDayExpense: todayExpense || 0,
            //   saleTargetPercentage: line.saleOutTarget,
            //   bonusPercentage: line.teamBonus,
            // })),
            acceptedPaymentMethods,
            offerBanners: offerBannerResponse.data.fileUrl,
            advBanners: advBannerResponse.data.fileUrl,
            otherDetails,
          };


          const { data } = await createbusinessConfiguration(obj);
          toast.remove(tr)
          if (!data.status) return toast.error(data.message)
          toast.success(data.message)
          handleSelectBusiness(selectedBusiness);
        } catch (error) {

          toast.error(error?.response?.data?.message)
        }
      }

      toast.remove(tr)
    }
  };
  useEffect(()=>{
    handleSelectBusiness(selectedBusiness);
  },[MonthlyExpense])
  useEffect(() => {
    const method = ["Cash", "Card", "Upi"]
    const updatedPaymentMethods = [...new Set([...method, ...acceptedPaymentMethods])];

    setpaymentMethods(updatedPaymentMethods);
  }, [acceptedPaymentMethods])
  return (
    <>
      <div className="bg-white-A700 m-2 p-4 rounded">
        <div className="flex p-2 gap-2 flex-wrap ">
          {businesses.map((business) => (
            <button
              key={business.id}
              onClick={() => handleSelectBusiness(business)}
              className={`font-ubuntu font-normal border-1 ${selectedBusiness && selectedBusiness.id === business.id
                ? "bg-[#1B3B36] text-white-A700"
                : " border-[#1B3B36] "
                }`}
            >
              {business.businessName}
            </button>
          ))}
        </div>
        <div className="p-2 mt-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
          <p>SET MULTIPLE TARGET</p>
        </div>
        <div>
          {config.map((item, index) => (
            <div
              key={index}
              className="grid grid-cols-2 md:grid-cols-5 gap-5 mb-4 mt-4"
            >
              <input
                type="text"
                name="targetName"
                placeholder="TARGET NAME"
                className="input-filed shadow-lg text-center text-[14px]"
                value={item.targetName}
                onChange={(e) =>
                  handleInputChange(index, "targetName", e.target.value)
                }
                required
              />
              <input
                type="number"
                name="input"
                placeholder="% INPUT"
                className="input-filed shadow-lg text-center text-[14px]"
                value={item.input}
                onChange={(e) =>
                  handleInputChange(index, "input", e.target.value)
                }
                required
              />
              <input disabled
                type="number"
                name="targetAmount"
                placeholder="TARGET AMOUNT"
                className="input-filed shadow-lg text-center text-[14px]"
                value={item.targetAmount}
                onChange={(e) =>
                  handleInputChange(index, "targetAmount", e.target.value)
                }
                required
              />
              <input
                type="number"
                name="targetBonus"
                placeholder="TARGET BONUS"
                className="input-filed shadow-lg text-center text-[14px]"
                value={item.targetBonus}
                onChange={(e) =>
                  handleInputChange(index, "targetBonus", e.target.value)
                }
                required
              />
              <input
                type="text"
                name="targetQuote"
                placeholder="TARGET QUOTE"
                className="input-filed shadow-lg text-center text-[14px]"
                value={item.targetQuote}
                onChange={(e) =>
                  handleInputChange(index, "targetQuote", e.target.value)
                }
                required
              />
            </div>
          ))}
        </div>
        <div className="flex justify-end">
          <a
            onClick={handleAddMore}
            className="underline cursor-pointer text-[#407BFF] font-ubuntu font-normal"
          >
            ADD MORE
          </a>
        </div>
        <div className="p-2 mt-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
          <p>ADD SERVICE COMMISSION</p>
        </div>
        <div>
          <div className="grid grid-cols-2 md:grid-cols-2 gap-5 mb-4 mt-4">
            {
              selectedService.map((service, index) => (
                <>

                  <select
                    name="serviceName"
                    className="input-filed shadow-lg text-[14px]"
                    value={service.serviceName}
                    onChange={(e) => {
                      const selectedIndex = e.target.selectedIndex;
                      const selectedOption = e.target.options[selectedIndex];
                      const dataInfo = selectedOption.getAttribute('data-info');
                      handleServiceChange2(index, 'serviceName', e.target.value, parseInt(dataInfo));
                    }}
                    required
                  >
                    <option >select Service</option>
                    {selectedBusiness?.services.length > 0 ?
                      selectedBusiness.services.map((serviceItem, serviceIndex) => (
                        <option key={serviceIndex} data-info={serviceItem.id} value={serviceItem.serviceName} >
                          {serviceItem.serviceName}
                        </option>
                      ))
                      :
                      <option>No Service</option>
                    }
                  </select>
                  <input
                    type="number"
                    name="commissionPercentage"
                    placeholder="COMMISSION (%)"
                    className="input-filed shadow-lg text-[14px]"
                    value={service.commissionPercentage}
                    onChange={(e) => handleServiceChange(index, 'commissionPercentage', e.target.value)}
                  />
                </>
              )
              )
            }

          </div>
          <div className="flex justify-end">
            <a
              onClick={handleAddMoreService}
              className="underline cursor-pointer text-[#407BFF] font-ubuntu font-normal"
            >
              ADD MORE
            </a>
          </div>
        </div>
        <div className=" mt-4 mb-4 font-ubuntu font-[500] text-[#575757] text-[18px]">
          TEAM PERFORMANCE TARGET
        </div>
        <div className="p-2 flex items-end flex-wrap  gap-8 mb-10 ">
          <div className="flex flex-col ">
            {lines.map((line, index) => (
              <div
                key={line.id}
                className="flex items-center flex-wrap space-x-4  mt-5  "
              >
                <div className=" text-sm flex-1 flex text-green-600 gap-2 mt-6 text-[14px]">
                  TOTAL EXPENSE/DAY: {todayExpense}
                  {/* <input type="number" className="input-filed "
                    value={line.perDayExpense}
                    onChange={(e) =>
                      handleInputChangeLines(
                        index,
                        "perDayExpense",
                        e.target.value
                      )
                    } /> */}
                </div>
                <div className="flex-1">
                  <label className="block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]">
                    SALE OUT TARGET IN %
                  </label>
                  <input
                    type="number"
                    name="saleOutTarget"
                    className="input-filed shadow-lg text-center text-[14px]"
                    value={line.saleOutTarget}
                    onChange={(e) =>
                      handleInputChangeLines(
                        index,
                        "saleOutTarget",
                        e.target.value
                      )
                    }
                    required
                  />
                </div>
                <div className="flex-1">
                  <label className="block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]">
                    TEAM BONUS IN %
                  </label>
                  <input
                    type="number"
                    name="teamBonus"
                    value={line.teamBonus}
                    onChange={(e) =>
                      handleInputChangeLines(index, "teamBonus", e.target.value)
                    }
                    className="input-filed shadow-lg text-center text-[14px]"
                    required
                  />
                </div>
              </div>
            ))}
          </div>
          <div className="mb-4">
            <a
              onClick={handleAddMoreLines}
              className="underline cursor-pointer text-blue-500 font-ubuntu font-normal"
            >
              ADD MORE
            </a>
          </div>
        </div>
        {/* <div className=" mt-4 mb-4 font-ubuntu font-[500] text-[#575757] text-[18px]">
          INDIVIDUAL PERFORMANCE TARGET
        </div>
        <div className="p-2 flex items-end flex-wrap  gap-8 mb-10 ">
          <div className="flex flex-col">
            {individual.map((line, index) => (
              <div
                key={line.id}
                className="flex flex-wrap items-center space-x-4 mt-5"
              >
                <div className=" text-sm flex-1 flex text-green-600 gap-2 mt-6 text-[14px]">
                  TOTAL EXPENSE/DAY: {todayExpense}
                  <input type="number" className="input-filed "
                    value={line.perDayExpense}
                    onChange={(e) =>
                      handleInputChangeIndividual(
                        index,
                        "perDayExpense",
                        e.target.value
                      )
                    } />
                </div>
                <div className="flex-1">
                  <label className="block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]">
                    SALE OUT TARGET IN %
                  </label>
                  <input
                    type="number"
                    name="saleOutTarget"
                    value={line.saleOutTarget}
                    className="input-filed shadow-lg text-center"
                    onChange={(e) =>
                      handleInputChangeIndividual(
                        index,
                        "saleOutTarget",
                        e.target.value
                      )
                    }
                    required
                  />
                </div>
                <div className="flex-1">
                  <label className="block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]">
                    TEAM BONUS IN %
                  </label>
                  <input
                    type="number"
                    name="teamBonus"
                    value={line.teamBonus}
                    onChange={(e) =>
                      handleInputChangeIndividual(
                        index,
                        "teamBonus",
                        e.target.value
                      )
                    }
                    className="input-filed shadow-lg text-center"
                    required
                  />
                </div>
              </div>
            ))}
          </div>
          <div className="mb-4">
            <a
              onClick={handleAddMoreIndividual}
              className="underline cursor-pointer text-blue-500 font-ubuntu font-normal"
            >
              ADD MORE
            </a>
          </div>
        </div> */}

        <div>
          <div>
            <div className="p-2 mt-4 uppercase mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
              <p>payment mode accepted</p>
            </div>

            <div className="shadow-lg rounded p-4">
              <div className="flex justify-between flex-wrap gap-3 my-4 mt-8 md:mx-20">
                {paymentMethods.map((method, index) => (
                  <div key={index}>
                    <input
                      type="checkbox"
                      className="p-2 rounded-full shadow-lg"
                      value={method}
                      checked={acceptedPaymentMethods.includes(method)}
                      onChange={handleSelectPaymentMethod}
                    />
                    <span className="font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1">
                      {method}
                    </span>
                  </div>
                ))}
                <div
                  className="flex cursor-pointer"
                  onClick={() => setAddingPaymentMethod(true)}
                >
                  <FiPlus className="w-[24px] h-[24px] p-1 mr-2 text-center items-center rounded-full border-[2px] text-[#407BFF] border-[#407BFF]" />
                  Add
                </div>
              </div>

              {addingPaymentMethod && (
                <div className="flex mt-4">
                  <input
                    type="text"
                    value={newPaymentMethod}
                    onChange={(e) => setNewPaymentMethod(e.target.value)}
                    className="input-filed shadow-lg text-center text-[14px]"
                    placeholder="Enter new payment method"
                  />
                  <button
                    onClick={handleAddPaymentMethod}
                    className="bg-blue-500 text-white p-2 ml-2 rounded"
                  >
                    Add
                  </button>
                </div>
              )}
            </div>
          </div>
        </div>

        <div className="flex flex-col md:flex-row gap-16">
          <div className="flex-1">
            <div className="p-2 mt-4 uppercase mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
              <p>add offers banner</p>
            </div>
            <div
              className="h-[85px] my-5 flex justify-center items-center shadow-xl cursor-pointer"
              onClick={handleofferBannerClick}
            >
              <span>
                <FiUpload />
              </span>
              <input
                type="file"
                name="Profile"
                multiple={false}
                ref={offerBannerRef}
                style={{ display: "none" }}
                onChange={handleOfferBannerImageChange}
              />
            </div>
            {offerBanners && (
              <div className="mt-1">
                {offerBanners ? !offerBanners.name ? offerBanners : offerBanners.name : ""}
              </div>
            )}
          </div>
          <div className="flex-1">
            <div className="p-2 mt-4 uppercase mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
              <p>add promotion / advertisement banner</p>
            </div>
            <div
              className="h-[85px] my-5 flex justify-center items-center shadow-xl cursor-pointer"
              onClick={handleadvBannersClick}
            >
              <span>
                <FiUpload />
              </span>
              <input
                type="file"
                name="Profile"
                multiple={false}
                ref={advBannersRef}
                style={{ display: "none" }}
                onChange={handleadvBannersChange}
              />
            </div>
            {advBanners && (
              <div className="mt-4">
                {advBanners ? !advBanners.name ? advBanners : advBanners.name : ""}
              </div>
            )}
          </div>
        </div>

        <div className="p-2 mt-4 mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]">
          <p>ADD OTHER DETAILS</p>
        </div>
        <div>
          {otherDetails.map((item, index) => (
            <div key={index} className=" mb-4">
              <input
                type="text"
                name="otherdetails"
                placeholder="OTHER DETAILS DISCRIPTION"
                className="shadow-lg p-8 rounded font-ubuntu text-[14px] border-0 text-[#575757] placeholder:text-[#575757]"
                value={item}
                onChange={(e) =>
                  handleotherDetailsInputChange(index, e.target.value)
                }
                required
              />
            </div>
          ))}
          <div className="flex justify-end mt-2">
            <p
              onClick={handleAddMoreotherDetails}
              className="font-ubuntu text-[#407BFF] text-[13px] cursor-pointer"
            >
              ADD MORE
            </p>
          </div>
        </div>
        <button
          onClick={handleSave}
          className="mt-16  w-[200px]  bg-[#1B3B36] p-2  my-8 text-white-A700 text-[16px] font-ubuntu font-[400]"
        >
          SAVE
        </button>
      </div>
    </>
  );
}










// import React, { useRef } from 'react'
// import { useState } from 'react';
// import { FiUpload } from 'react-icons/fi';
// import { FiPlus } from 'react-icons/fi';
// export default function SetConfiguration() {
//   const offerBannerRef = useRef(null);
//   const advBannersRef = useState(null);
//   const [config, setConfig] = useState([{ targetName: '', input: '', targetAmount: '', targetBonus: '', targetQuote: '' }]);
//   const [service, setService] = useState([{ serviceName: '', commission: '' }]);
//   const handleAddMore = () => {
//     setConfig([...config, { targetName: '', input: '', targetAmount: '', targetBonus: '', targetQuote: '' }]);
//   }
//   const [paymentMethods, setpaymentMethods] = useState(["Cash", "Card", "Upi"]);
//   const [acceptedPaymentMethods, setaccaptedPaymentMethods] = useState([]);
//   const [offerBanners, setofferBanners] = useState(null);
//   const [advBanners, setadvBanners] = useState(null);
//   const [otherDetails, setotherDetails] = useState(['']);
//   const handleInputChange = (index, field, value) => {
//     const newConfig = [...config];
//     newConfig[index][field] = value;
//     setConfig(newConfig);
//   }
//   const handleAddMoreService = () => {
//     setService([...service, { serviceName: '', commission: '' }]);
//   }
//   const handleInputChangeService = (index, field, value) => {
//     const newConfig = [...service];
//     newConfig[index][field] = value;
//     setService(newConfig);
//   }

//   const [lines, setLines] = useState([
//     { saleOutTarget: 0, teamBonus: 0 },
//   ]);

//   const handleAddMoreLines = () => {
//     setLines([...lines, { saleOutTarget: 0, teamBonus: 0 }]);
//   };

//   const handleInputChangeLines = (index, field, value) => {
//     const newConfig = [...lines];
//     newConfig[index][field] = value;
//     setLines(newConfig);
//   }
//   const [individual, setIndividual] = useState([
//     { saleOutTarget: 0, teamBonus: 0 },
//   ]);


//   const handleAddMoreIndividual = () => {
//     setIndividual([...individual, { saleOutTarget: 50, teamBonus: 1.5 }]);
//   };
//   const handleInputChangeIndividual = (index, field, value) => {
//     const newConfig = [...individual];
//     newConfig[index][field] = value;
//     setIndividual(newConfig);
//   }
//   const handleAddMoreotherDetails = () => {
//     setotherDetails([...otherDetails, ""])
//   }
//   const handleotherDetailsInputChange = (index, value) => {
//     const newotherDetails = [...otherDetails];
//     newotherDetails[index] = value;
//     setotherDetails(newotherDetails);
//   }
//   const handleOfferBannerImageChange = (event) => {
//     const file = event.target.files[0];
//     setofferBanners(file);
//   };
//   const handleofferBannerClick = () => {
//     offerBannerRef.current.click();
//   };
//   const handleadvBannersChange = (event) => {
//     const file = event.target.files[0];
//     setadvBanners(file);
//   };
//   const handleadvBannersClick = () => {
//     advBannersRef.current.click();
//   };
//   const handleSelectPaymentMethod = (event) => {
//     const value = event.target.value;
//     let exist = acceptedPaymentMethods.find((method) => method == value)
//     if (!exist) {
//       const mtd = [...acceptedPaymentMethods, value]
//       setaccaptedPaymentMethods(mtd)
//     } else {

//     }
//     setpaymentMethods((prevSelectedTeams) => {
//       if (event.target.checked) {
//         return [...prevSelectedTeams, value];
//       } else {
//         return prevSelectedTeams.filter((team) => team !== value);
//       }
//     });

//   };
//   return (
//     <>

//       <div className="bg-white-A700 m-2 p-4 rounded">
//         <div className="relative flex items-center mb-12  mx-1 ">
//           <input
//             type="search"
//             name="search"
//             placeholder="Search name"
//             className=" w-full lg:min-w-[450px]  placeholder:text-[#575757]  rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
//           />
//           <img
//             src="/images/serach-icon.png"
//             alt="Search icon"
//             className="absolute left-4  h-5 w-5 text-gray-400"
//           />
//         </div>
//         <div className="flex p-2 gap-2 flex-wrap ">
//           <button className="bg-[#1B3B36] text-white-A700 font-ubuntu font-normal">
//             RELAX MEN'S PARLOR-KP
//           </button>
//           <button className=" font-ubuntu font-normal border-1 border-[#1B3B36]">
//             RELAX MEN'S PARLOR-PIMPRI
//           </button>
//           <button className=" font-ubuntu font-normal border-1 border-[#1B3B36]">
//             RELAX MEN'S PARLOR-KHARADI
//           </button>
//         </div>
//         <div className='p-2 mt-4 font-ubuntu font-normal text-[18px] text-[#575757]'>
//           <p>SET MULTIPLE TARGET</p>
//         </div>
//         <div>
//           {config.map((item, index) => (
//             <div key={index} className='grid grid-cols-2 md:grid-cols-5 gap-5 mb-4 mt-4'>
//               <input
//                 type="text"
//                 name="targetName"
//                 placeholder='TARGET NAME'
//                 className='input-filed shadow-lg text-center text-[14px]'
//                 value={item.targetName}
//                 onChange={(e) => handleInputChange(index, 'targetName', e.target.value)}
//                 required
//               />
//               <input
//                 type="text"
//                 name="input"
//                 placeholder='% INPUT'
//                 className='input-filed shadow-lg text-center text-[14px]'
//                 value={item.input}
//                 onChange={(e) => handleInputChange(index, 'input', e.target.value)}
//                 required
//               />
//               <input
//                 type="text"
//                 name="targetAmount"
//                 placeholder='TARGET AMOUNT'
//                 className='input-filed shadow-lg text-center text-[14px]'
//                 value={item.targetAmount}
//                 onChange={(e) => handleInputChange(index, 'targetAmount', e.target.value)}
//                 required
//               />
//               <input
//                 type="text"
//                 name="targetBonus"
//                 placeholder='TARGET BONUS'
//                 className='input-filed shadow-lg text-center text-[14px]'
//                 value={item.targetBonus}
//                 onChange={(e) => handleInputChange(index, 'targetBonus', e.target.value)}
//                 required
//               />
//               <input
//                 type="text"
//                 name="targetQuote"
//                 placeholder='TARGET QUOTE'
//                 className='input-filed shadow-lg text-center text-[14px]'
//                 value={item.targetQuote}
//                 onChange={(e) => handleInputChange(index, 'targetQuote', e.target.value)}
//                 required
//               />
//             </div>
//           ))}
//         </div>
//         <div className='flex justify-end'>
//           <a onClick={handleAddMore} className='underline cursor-pointer text-[#407BFF] font-ubuntu font-normal'>ADD MORE</a>
//         </div>
//         <div className='p-2 mt-4 font-ubuntu font-normal text-[18px] text-[#575757]'>
//           <p>ADD SERVICE COMMISSION</p>
//         </div>
//         <div>
//           {service.map((item, index) => (
//             <div key={index} className='grid grid-cols-2 md:grid-cols-2 gap-5 mb-4 mt-4'>
//               <input
//                 type="text"
//                 name="serviceName"
//                 placeholder='SERVICE NAME'
//                 className='input-filed shadow-lg text-[14px]'
//                 value={item.serviceName}
//                 onChange={(e) => handleInputChangeService(index, 'serviceName', e.target.value)}
//                 required
//               />
//               <input
//                 type="text"
//                 name="commission"
//                 placeholder='COMMISSION (%)'
//                 className='input-filed shadow-lg text-[14px]'
//                 value={item.commission}
//                 onChange={(e) => handleInputChangeService(index, 'commission', e.target.value)}
//                 required
//               />


//             </div>
//           ))}
//         </div>
//         <div className='flex justify-end'>
//           <a onClick={handleAddMoreService} className='underline cursor-pointer text-[#407BFF] font-ubuntu font-normal'>ADD MORE</a>
//         </div>
//         <div className=' mt-4 mb-4 font-ubuntu font-[500] text-[#575757] text-[18px]'>TEAM PERFORMANCE TARGET</div>
//         <div className='p-2 flex items-end flex-wrap  gap-8 mb-10 '>

//           <div className='flex flex-col '>
//             {lines.map((line, index) => (
//               <div key={line.id} className='flex items-center flex-wrap space-x-4  mt-5  '>
//                 <div className=' text-sm flex-1 text-green-600 mt-6 text-[14px]'>TOTAL EXPENSE/DAY: 30000</div>
//                 <div className='flex-1'>
//                   <label className='block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]'>SALE OUT TARGET IN %</label>
//                   <input
//                     type='number'
//                     name="saleOutTarget"
//                     className='input-filed shadow-lg text-center text-[14px]'
//                     value={line.saleOutTarget}
//                     onChange={(e) => handleInputChangeLines(index, 'saleOutTarget', e.target.value)}
//                     required

//                   />

//                 </div>
//                 <div className='flex-1'>
//                   <label className='block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]'>TEAM BONUS IN %</label>
//                   <input
//                     type='number'
//                     name="teamBonus"
//                     value={line.teamBonus}
//                     onChange={(e) => handleInputChangeLines(index, 'teamBonus', e.target.value)}
//                     className='input-filed shadow-lg text-center text-[14px]'
//                     required
//                   />
//                 </div>
//               </div>
//             ))}
//           </div>
//           <div className='mb-4'>
//             <a onClick={handleAddMoreLines} className='underline cursor-pointer text-blue-500 font-ubuntu font-normal'>
//               ADD MORE
//             </a>
//           </div>
//         </div>
//         <div className=' mt-4 mb-4 font-ubuntu font-[500] text-[#575757] text-[18px]'>INDIVIDUAL PERFORMANCE TARGET</div>
//         <div className='p-2 flex items-end flex-wrap  gap-8 mb-10 '>
//           <div className='flex flex-col'>
//             {individual.map((line, index) => (
//               <div key={line.id} className='flex flex-wrap items-center space-x-4 mt-5'>
//                 <div className='mb-2 flex-1 text-sm text-green-600 mt-6 text-[14px]'>TOTAL EXPENSE/DAY: 30000</div>
//                 <div className='flex-1'>
//                   <label className='block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]'>SALE OUT TARGET IN %</label>
//                   <input
//                     type='number'
//                     name="saleOutTarget"
//                     value={line.saleOutTarget}
//                     className='input-filed shadow-lg text-center'
//                     onChange={(e) => handleInputChangeIndividual(index, 'saleOutTarget', e.target.value)}

//                     required

//                   />

//                 </div>
//                 <div className='flex-1'>
//                   <label className='block font-ubuntu font-normal text-[#575757] mb-2 text-[14px]'>TEAM BONUS IN %</label>
//                   <input
//                     type='number'
//                     name="teamBonus"
//                     value={line.teamBonus}
//                     onChange={(e) => handleInputChangeIndividual(index, 'teamBonus', e.target.value)}
//                     className='input-filed shadow-lg text-center'
//                     required
//                   />
//                 </div>
//               </div>
//             ))}
//           </div>
//           <div className='mb-4'>
//             <a onClick={handleAddMoreIndividual} className='underline cursor-pointer text-blue-500 font-ubuntu font-normal'>
//               ADD MORE
//             </a>
//           </div>
//         </div>

//         <div>
//           <div className='p-2 mt-4 uppercase mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]'>
//             <p>payment mode accepted</p>
//           </div>

//           <div className='shadow-lg rounded p-4'>
//             {

//               <div className='flex justify-between flex-wrap gap-3 my-4 mt-8 md:mx-20' onChange={handleSelectPaymentMethod}>
//                 {paymentMethods.map((method, index) => (
//                   <div>
//                     <input type="checkbox" className='p-2   rounded-full shadow-lg ' value={method} /><span className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>{method}</span>

//                   </div>
//                 ))}

//                 <div className='flex cursor-pointer'>
//                   <FiPlus className=' w-[24px] h-[24px] p-1 mr-2 text-center items-center rounded-full  border-[2px] text-[#407BFF] border-[#407BFF]'/>
//                   Add
//                 </div>
//               </div>

//             }

//           </div>
//         </div>



//         <div className='flex flex-col  md:flex-row gap-16'>
//           <div className='flex-1'>
//             <div className='p-2 mt-4 uppercase mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]'>
//               <p>add offers banner</p>
//             </div>
//             <div
//               className="h-[85px] my-5 flex justify-center items-center shadow-xl cursor-pointer"
//               onClick={handleofferBannerClick}
//             >
//               <span>
//                 <FiUpload />
//               </span>
//               <input
//                 type="file"
//                 name="Profile"
//                 multiple={false}
//                 ref={offerBannerRef}
//                 style={{ display: "none" }}
//                 onChange={handleOfferBannerImageChange}

//               />

//             </div>

//             {offerBanners && offerBanners.name}
//           </div>
//           <div className='flex-1'>
//             <div className='p-2  mt-4 uppercase mb-4 font-ubuntu font-normal text-[18px] text-[#575757]'>
//               <p>add promotion / advertisement banner</p>
//             </div>
//             <div
//               className="h-[85px] my-5 flex justify-center items-center shadow-xl cursor-pointer"
//               onClick={handleadvBannersClick}
//             >
//               <span>
//                 <FiUpload />
//               </span>
//               <input
//                 type="file"
//                 name="Profile"
//                 multiple={false}
//                 ref={advBannersRef}
//                 style={{ display: "none" }}
//                 onChange={handleadvBannersChange}

//               />

//             </div>

//             {advBanners && advBanners.name}
//           </div>

//         </div>




//         <div className='p-2 mt-4 mb-4 font-ubuntu font-[500] text-[18px] text-[#575757]'>
//           <p>ADD OTHER DETAILS</p>
//         </div>
//         <div>
//           {otherDetails.map((item, index) => (
//             <div key={index} className=' mb-4'>


//               <input
//                 type="text"
//                 name="otherdetails"
//                 placeholder='OTHER DETAILS DISCRIPTION'
//                 className='shadow-lg p-8 rounded font-ubuntu text-[14px] border-0 text-[#575757] placeholder:text-[#575757]'
//                 value={item}
//                 onChange={(e) => handleotherDetailsInputChange(index, e.target.value)}
//                 required
//               />
//             </div>
//           ))}
//           <div className='flex justify-end mt-2'>
//             <p onClick={handleAddMoreotherDetails} className='font-ubuntu text-[#407BFF] text-[13px] cursor-pointer'>ADD MORE</p>
//           </div>

//         </div>

//       </div>
//     </>
//   )
// }