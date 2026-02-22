import React, { useRef, useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import AuthContext from '../../../contexts/AuthContext';
import { useContext } from 'react';
import toast from 'react-hot-toast';
import { UploadFile, createserviceConfiguration, getServiceConfiguration, getBusinesses, updateServiceConfiguration } from '../../../apis';
export default function ServiceConfiguration() {
    const canclationPolicyRef = useRef(null);
    const { authUser } = useContext(AuthContext)
    const tncRef = useRef(null);
    const privacyPolicyRef = useRef(null);
    const otherDetailRef = useRef([]);
    const [otherDetails, setotherDetails] = useState(['']);
    const [config, setConfig] = useState([{ serviceId: '', serviceName: '', do: '', dont: '' }]);
    const [faq, setFaq] = useState([{ q: "", a: "" }])
    const [cancellationPolicy, setcancellationPolicy] = useState(null);
    const [tnc, settnc] = useState(null);
    const [privacyPolicy, setprivacyPolicy] = useState(null);
    const [allbusinesses, setAllBusinesses] = useState([]);
    const [serviceConfiguration, setServiceConfiguration] = useState([]);
    const [selectedBusiness, setSelectedBusiness] = useState(null);
    const [tncChnage, settncChange] = useState(false);
    const [privacyPolicyChnage, setPrivacyPolicyChnage] = useState(false);
    const [cancellationPolicychnage, setcancellationPolicyChnage] = useState(false);
    const handleAddMore = () => {
        setConfig([...config, { serviceId: '', serviceName: '', do: '', dont: '' }]);
    }

    const handleAddMoreFAQ = () => {
        setFaq([...faq, {
            q: "",
            a: ""
        }])
    }

    useEffect(() => {

        fetchData()
    }, []);
    const fetchData = async () => {
        const [businesses, addedConfigurstion] = await Promise.all(
            [getBusinesses(authUser.user.id), getServiceConfiguration(authUser.user.id)]
        )

        setAllBusinesses(businesses.data.businesses);
        setSelectedBusiness(businesses.data?.businesses[0]?.id)
        setServiceConfiguration(addedConfigurstion.data.serviceConfigurations);
        setPrivacyPolicyChnage(false)
        settncChange(false)
        setcancellationPolicyChnage(false)

    }

    useEffect(() => {
        const filtered = serviceConfiguration.find((service) => service.businessId === selectedBusiness)
        if (filtered) {
            setConfig(filtered.config);
            setFaq(filtered.faq)
            settnc(filtered.tnc)
            setotherDetails(filtered.otherDetails)
            setcancellationPolicy(filtered.cancellationPolicy)
            setprivacyPolicy(filtered.privacyPolicy)
            setPrivacyPolicyChnage(false)
            settncChange(false)
            setcancellationPolicyChnage(false)
        } else {
            setConfig([{ serviceId: '', serviceName: '', do: '', dont: '' }])
            setFaq([{ q: "", a: "" }]);
            setcancellationPolicy(null)
            setprivacyPolicy(null)
            setotherDetails([''])
            settnc(null)
            setPrivacyPolicyChnage(false)
            settncChange(false)
            setcancellationPolicyChnage(false)
        }
    }, [selectedBusiness])






    const handleAddMoreotherDetails = () => {
        setotherDetails([...otherDetails, ""])
    }
    const handleotherDetailsInputChange = (index, event) => {
        const file = event.target.files[0];
        const newotherDetails = [...otherDetails];
        newotherDetails[index] = file;
        setotherDetails(newotherDetails);
    }
    const handleFAQInputChange = (index, field, value) => {
        const newFAQ = [...faq];
        newFAQ[index][field] = value;
        setFaq(newFAQ);
       
    }
    const handleInputChange = (index, field, value) => {
        const newConfig = [...config];
        newConfig[index][field] = value;
        setConfig(newConfig);
    }
    const handleCanclationPolicyButtonClick = () => {
        canclationPolicyRef.current.click();
    };
    const handleCanclationPolicy = (event) => {
        const file = event.target.files[0];
        setcancellationPolicy(file);
        setcancellationPolicyChnage(true);
    };
    const handletncButtonClick = () => {
        tncRef.current.click();
    };
    const handletnc = (event) => {
        const file = event.target.files[0];
        settnc(file);
        settncChange(true)
    };
    const handleprivacyPolicyButtonClick = () => {
        privacyPolicyRef.current.click();
    };
    const handleprivacyPolicy = (event) => {
        const file = event.target.files[0];
        setprivacyPolicy(file);
        setPrivacyPolicyChnage(true);
    };
    const [openIndex, setOpenIndex] = useState(null);



    const handleToggle = (index) => {
        setOpenIndex(openIndex === index ? null : index);
    };
    const handleSave = async () => {
        if (
            !config.length ||
            !faq.length ||
            !cancellationPolicy ||
            !tnc ||
            !privacyPolicy ||
            !otherDetails.every((item) => item)
        ) {
            toast.error("Please fill in all required fields.");
        } else {
            const tr =toast.loading("Submitting....")
            var privacyPolicyResponse, tncResponse, cancellationResponse
            console.log(cancellationPolicychnage,tncChnage,privacyPolicyChnage);
            if (cancellationPolicychnage) {
                const cancellationPolicyFormData = new FormData();
                cancellationPolicyFormData.append('file', cancellationPolicy);
                cancellationResponse = await UploadFile(cancellationPolicyFormData)
            }
            if (tncChnage) {
                const tncFormData = new FormData();
                tncFormData.append('file', tnc);
                tncResponse = await UploadFile(tncFormData)
            }
            if (privacyPolicyChnage) {
                const privacyPolicyFormData = new FormData();
                privacyPolicyFormData.append('file', privacyPolicy);
                privacyPolicyResponse = await UploadFile(privacyPolicyFormData)
            }





            const otherDetailWithFileObjects = otherDetails.map((detail, index) => ({
                detail,
                index
            })).filter(({ detail }) => detail instanceof File);



            const otherDetailsUploadPromises = otherDetailWithFileObjects.map(({ detail }) => {
                const otherDetailFormData = new FormData();
                otherDetailFormData.append('file', detail);
                return UploadFile(otherDetailFormData);
            });


            const otherDetailUploadPromises = await Promise.all(otherDetailsUploadPromises);


            const otherDetail = otherDetailUploadPromises.forEach((response, idx) => {
                const { index } = otherDetailWithFileObjects[idx];
                otherDetails[index] = response.data.fileUrl;
            });



            let obj = {
                "adminId": authUser.user.id,
                "businessId": selectedBusiness,
                "config": config,
                "faq": faq,
                "cancellationPolicy": cancellationPolicychnage ? cancellationResponse.data.fileUrl : cancellationPolicy,
                "tnc": tncChnage ? tncResponse.data.fileUrl : tnc,
                "privacyPolicy": privacyPolicyChnage ? privacyPolicyResponse.data.fileUrl : privacyPolicy,
                "otherDetails": otherDetails.map((item, index) => {

                    return item;
                })
            }
            let data;
            const updateOrAdd = serviceConfiguration.find((service) => service.businessId === selectedBusiness)
            if (updateOrAdd) {
                const { data: updateData } = await updateServiceConfiguration(updateOrAdd.id, obj);
                data = updateData;
            } else {

                const { data: createData } = await createserviceConfiguration(obj);
                data = createData;
            }
            if (!data.status) return toast.error(data.message)
            toast.success(data.message)
            fetchData();
            toast.remove(tr)
        }
    }
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);
    return (
        <div className='w-full bg-white-A700 min-h-[100vh] p-3 z-0'>
            <div className="flex items-center w-full justify-between">
                <div className="flex gap-4 mt-10 px-2">
                    <span>
                        <Link to={"/admin/view-business"}>
                            <img src="/images/back_arrow.png" alt="back" />
                        </Link>
                    </span>
                    <span>Add Service Configuration</span>
                </div>
            </div>


            <div className='my-4  md:mx-5'>
                {
                    allbusinesses.map((business, index) => (
                        <button
                            key={business.id}
                            className={`mr-4 mb-3 border-[#1B3B36] rounded-none ${(selectedBusiness === business.id) ? "bg-[#1B3B36] text-white-A700" : "bg-white-A700 text-[#1B3B36] "}`}
                            onClick={() => { setSelectedBusiness(business.id) }}
                        >
                            {business.businessName}
                        </button>
                    ))
                }


            </div>
            <div className='p-7'>
                <div className="font-ubuntu font-[400] my-3 mt-6     leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>Do/Don't</p>
                </div>
                {config.map((item, index) => (
                    <div key={index} className='grid grid-cols-2 md:grid-cols-3 gap-5 mb-4'>
                        <div>
                            <select
                                id="expenseType"
                                className="input-filed w-full cursor-pointer"
                                style={{ textAlignLast: 'left' }}
                                value={item.serviceId}
                                onChange={(e) => {
                                    const selectedIndex = e.target.selectedIndex;
                                    const selectedOption = e.target.options[selectedIndex];
                                    handleInputChange(index, 'serviceId', e.target.value);
                                    handleInputChange(index, 'serviceName', selectedOption.text);
                                }}
                            >
                                <option value="" disabled>SERVICE</option>
                                {allbusinesses.find((business) => business.id === selectedBusiness)?.services.map((service, index) => (
                                    <option key={index} value={service.id}>{service.serviceName}</option>


                                ))}
                            </select>
                        </div>
                        <input
                            type="text"
                            name="do"
                            placeholder='AFTER CARE TIPS - DO’S'
                            className='input-filed shadow-lg'
                            value={item.do}
                            onChange={(e) => handleInputChange(index, 'do', e.target.value)}
                            required
                        />
                        <input
                            type="text"
                            name="dont"
                            placeholder='AFTER CARE TIPS - DONT'
                            className='input-filed shadow-lg'
                            value={item.dont}
                            onChange={(e) => handleInputChange(index, 'dont', e.target.value)}
                            required
                        />
                    </div>
                ))}
                <div className='flex justify-end mt-2'>
                    <p onClick={handleAddMore} className='font-ubuntu text-[#407BFF] text-[13px] cursor-pointer'>ADD MORE</p>
                </div>

                <div className="font-ubuntu font-[400] my-3 mt-6     leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>F&q ‘s</p>
                </div>
                {
                    faq.map((item, index) => (
                        <div key={index} className='grid grid-cols-2 gap-5 mb-4'>

                            <input
                                type="text"
                                name="q"
                                placeholder='QUESTION'
                                className='input-filed shadow-lg'
                                value={item.q}
                                onChange={(e) => handleFAQInputChange(index, 'q', e.target.value)}
                                required
                            />
                            <input
                                type="text"
                                name="a"
                                placeholder='ANSWER'
                                className='input-filed shadow-lg'
                                value={item.a}
                                onChange={(e) => handleFAQInputChange(index, 'a', e.target.value)}
                                required
                            />
                        </div>
                    ))
                }
                <div className='flex justify-end mt-2'>
                    <p onClick={handleAddMoreFAQ} className='font-ubuntu text-[#407BFF] text-[13px] cursor-pointer'>ADD MORE</p>
                </div>

                <div className="font-ubuntu font-[400] my-3 mt-6 leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>Cancellation policy</p>
                </div>

                <div
                    className="input-filed flex  items-center shadow-xl cursor-pointer bg-white-A700"
                    onClick={handleCanclationPolicyButtonClick}
                >
                    <p className='text-left text-[14px] font-[400] font-ubuntu mt-1 text-[#575757]'>
                        UPLOAD FILE
                    </p>
                    <input
                        type="file"
                        name="Profile"
                        multiple={false}
                        accept=".pdf, .txt"
                        ref={canclationPolicyRef}
                        style={{ display: "none" }}
                        onChange={handleCanclationPolicy}

                    />
                </div>
                <p className='text-left text-[12px] font-ubuntu mt-1 text-[#575757]'>
                    {cancellationPolicy ? !cancellationPolicy.name ? cancellationPolicy : cancellationPolicy?.name : ''}

                </p>

                <div className="font-ubuntu font-[400] my-3 mt-16 leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>Terms and Conditions</p>
                </div>

                <div
                    className="input-filed flex  items-center shadow-xl cursor-pointer bg-white-A700"
                    onClick={handletncButtonClick}
                >
                    <p className='text-left text-[14px] font-[400] font-ubuntu mt-1 text-[#575757]'>
                        UPLOAD FILE
                    </p>
                    <input
                        type="file"
                        name="Profile"
                        multiple={false}
                        accept=".pdf, .txt"
                        ref={tncRef}
                        style={{ display: "none" }}
                        onChange={handletnc}

                    />
                </div>
                <p className='text-left text-[12px] font-ubuntu mt-1 text-[#575757]'>
                    {tnc ? !tnc?.name ? tnc : tnc?.name : ''}

                </p>

                <div className="font-ubuntu font-[400] my-3 mt-16 leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>privacy policy</p>
                </div>

                <div
                    className="input-filed flex  items-center shadow-xl cursor-pointer bg-white-A700"
                    onClick={handleprivacyPolicyButtonClick}
                >
                    <p className='text-left text-[14px] font-[400] font-ubuntu mt-1 text-[#575757]'>
                        UPLOAD FILE
                    </p>
                    <input
                        type="file"
                        name="Profile"
                        multiple={false}
                        accept=".pdf, .txt"
                        ref={privacyPolicyRef}
                        style={{ display: "none" }}
                        onChange={handleprivacyPolicy}

                    />
                </div>
                <p className='text-left text-[12px] font-ubuntu mt-1 text-[#575757]'>
                    {privacyPolicy ? !privacyPolicy?.name ? privacyPolicy : privacyPolicy?.name : ''}
                </p>



                <div className="font-ubuntu font-[400] my-3 mt-16 leading-7 tex-[#575757] text-[18px] uppercase ">
                    <p className='uppercase font-[500]'>add other details</p>
                </div>

                {otherDetails?.map((item, index) => (
                    <div key={index} className=' mb-4'>

                        <div
                            className="input-filed flex  items-center shadow-xl cursor-pointer bg-white-A700"
                            onClick={() => otherDetailRef.current[index].click()}
                        >
                            <p className='text-left text-[14px] font-[400] font-ubuntu mt-1 text-[#575757]'>
                                OTHER DETAILS
                            </p>
                            <input
                                type="file"
                                accept=".pdf, .txt"
                                name="otherdetails"
                                multiple={false}
                                ref={(el) => (otherDetailRef.current[index] = el)}
                                style={{ display: "none" }}
                                onChange={(e) => handleotherDetailsInputChange(index, e)}


                            />
                        </div>
                        <p>{item ? !item.name ? item : item.name : ""}</p>
                    </div>
                ))}
                <div className='flex justify-end mt-2'>
                    <p onClick={handleAddMoreotherDetails} className='font-ubuntu text-[#407BFF] text-[13px] cursor-pointer'>ADD MORE</p>
                </div>




                <button onClick={handleSave} className='mt-16 w-[200px] bg-[#1B3B36] p-2 my-8 text-white-A700 text-[16px] font-ubuntu font-[400]'>
                    SAVE
                </button>

            </div>



            <div className='p-3 z-0 border-red-900'>
                <div className="font-ubuntu font-[400]  my-3 mt-6 leading-7 text-[#000000] text-[20px] uppercase ">
                    <p className='uppercase font-[500]'>added Service configuration</p>
                </div>

                <div className="overflow-x-auto mt-10 p-2 mb-36 z-0">
                    <table className="min-w-full table-autoo z-0 ">
                        <tbody className="min-w-full mx-auto rounded-md min-h-96">
                            {serviceConfiguration.map((service, index) => (
                                <tr key={index} className="text-center border-b-2">
                                    <td className="w-16">
                                        <img
                                            src="/images/saloon.png"
                                            alt=""
                                            className="w-12 aspect-square rounded-full p-2 m-auto"
                                        />
                                    </td>
                                    <td>
                                        <p className="font-ubuntu font-[400] text-black text-lg">
                                            {service.business.businessName}
                                        </p>
                                    </td>
                                    <td>
                                        <div className="flex gap-3 items-center justify-center group cursor-pointer relative">
                                            <p className="font-ubuntu font-[400] text-black text-lg">
                                                After Care Tips
                                            </p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt=""
                                                className="h-[20px] w-[20px]"
                                            />
                                            <div className='shadow-lg w-[370px] -right-60  md:w-[600px] mx-9 p-6 z-50   hidden group-hover:block absolute top-8 bg-white-A700'>
                                                {
                                                    service.config.map((config, index) => (<>
                                                       <h2 className='text-left font-bold'>{config.serviceName}</h2>
                                                        <div className='flex gap-2 mt-2 items-center'>
                                                            <img src="/images/do.png" alt="" />
                                                            <p>{config.do}</p>
                                                        </div>
                                                        <div className='flex gap-2 mt-2 items-center'>
                                                            <img src="/images/dont.png" alt="" />
                                                            <p>{config.dont}</p>
                                                        </div></>
                                                    ))
                                                }


                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="flex gap-3 items-center justify-center group cursor-pointer relative">
                                            <p className="font-ubuntu font-[400] text-black text-lg">
                                                FAQ’S
                                            </p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt=""
                                                className="h-[20px] w-[20px]"
                                            />
                                            <div className='shadow-lg w-[370px] -right-64  md:w-[600px] p-6 z-50   hidden group-hover:block absolute top-7 bg-white-A700'>
                                                {service.faq.map((faq, index) => (
                                                    <div key={index} className=''>
                                                        <div className='flex gap-2  items-center justify-between group' onClick={() => handleToggle(index)}>
                                                            <div className='flex gap-3'>
                                                                <img src="/images/ask.png" alt="Question" className='w-5 h-5 aspect-square rounded-full' />
                                                                <p className='text-[16px] font-ubuntu text-[#575757] leading-6'>{faq.q}</p>
                                                            </div>
                                                            <img
                                                                src="/images/right-arrow.png"
                                                                alt=""
                                                                className={`transition-transform ${openIndex === index ? 'rotate-90' : 'rotate-0'}`}
                                                            />
                                                        </div>

                                                        {openIndex === index && (
                                                            <div className="mt-2 p-4 text-left">
                                                                <p>{faq.a}</p>
                                                            </div>
                                                        )}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="flex gap-3 items-center justify-center group cursor-pointer relative">
                                            <p className="font-ubuntu font-[400] text-black text-lg">
                                                Policies
                                            </p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt=""
                                                className="h-[20px] w-[20px]"
                                            />
                                            <div className='shadow-lg w-[320px] p-5  -right-64 md:right-0 z-50 hidden group-hover:block absolute top-8 bg-white-A700'>
                                                <p className="font-ubuntu font-[400] text-left text-lg my-2 uppercase">
                                                    Cancellation policy
                                                </p>
                                                <div className='flex justify-between my-6 font-ubuntu'>
                                                    <div className='flex gap-3 flex-1'>
                                                        <img src="/images/pdf.png" alt="" />
                                                        <p> Cancellation policy</p>
                                                    </div>
                                                    <a href={`https://tattoo.shellcode.cloud${service.cancellationPolicy}`} target='_blank' download>
                                                        <img src="/images/downloadlogo.png" alt="Download" className='cursor-pointer' />
                                                    </a>

                                                </div>
                                                <p className="font-ubuntu font-[400] text-left text-lg my-2 uppercase">
                                                    Privacy policy
                                                </p>
                                                <div className='flex justify-between my-6 font-ubuntu'>
                                                    <div className='flex gap-3 flex-1'>
                                                        <img src="/images/pdf.png" alt="" />
                                                        <p>Privacy policy</p>
                                                    </div>

                                                    <a href={`https://tattoo.shellcode.cloud${service.privacyPolicy}`} download>
                                                        <img src="/images/downloadlogo.png" alt="Download" className='cursor-pointer' />
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="flex gap-3 items-center justify-center group cursor-pointer relative">
                                            <p className="font-ubuntu font-[400] text-black text-lg">
                                                T&C
                                            </p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt=""
                                                className="h-[20px] w-[20px]"
                                            />
                                            <div className='shadow-lg w-[320px] p-5 z-50 hidden -right-64 md:right-0 group-hover:block absolute top-8 bg-white-A700'>

                                                <p className="font-ubuntu font-[400] text-left text-lg my-2 uppercase">
                                                    Terms & conditions
                                                </p>
                                                <div className='flex justify-between my-6'>
                                                    <div className='flex gap-3 flex-1'>
                                                        <img src="/images/pdf.png" alt="" />
                                                        <p>Terms & conditions</p>
                                                    </div>
                                                    <a href={`https://tattoo.shellcode.cloud${service.tnc}`} download>
                                                        <img src="/images/downloadlogo.png" alt="Download" className='cursor-pointer' />
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="flex gap-3 items-center justify-center group cursor-pointer relative">
                                            <p className="font-ubuntu font-[400] text-black text-lg">
                                                Other Details
                                            </p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt=""
                                                className="h-[20px] w-[20px]"
                                            />
                                            <div className='shadow-lg w-[300px] p-6 z-50 -right-36 md:right-8 hidden group-hover:block absolute top-8 bg-white-A700'>
                                                {service.otherDetails.map((detail, index) =>
                                                    (<div className='flex justify-between my-6 font-ubuntu'>
                                                        <div className='flex gap-3 flex-1'>
                                                            <img src="/images/pdf.png" alt="" />
                                                            <p>Detail </p>
                                                        </div>
    
                                                        <a href={`https://tattoo.shellcode.cloud${detail}`} download>
                                                            <img src="/images/downloadlogo.png" alt="Download" className='cursor-pointer' />
                                                        </a>
                                                    </div>)

                                                )

                                                }
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>


            </div>

        </div>
    )
}
