import React, { useState, useRef, useEffect } from 'react';
import { FiUpload } from "react-icons/fi";
import { Link, useParams } from 'react-router-dom';
import DatePicker from "react-datepicker";
import { useContext } from 'react';
import AuthContext from '../../../contexts/AuthContext';
import toast from 'react-hot-toast';
import "react-datepicker/dist/react-datepicker.css";
import { addBusiness, UploadFile, editBusinessDetail, getBusinessDetail } from '../../../apis';
import { useNavigate } from 'react-router-dom';

const initialServiceState = {
    id: 1,
    image: null,
    serviceName: "",
    serviceType: "",
    description: "",
    price: "",
    time: {
        from: "",
        till: ""
    }
}

const EditBusiness = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const { authUser } = useContext(AuthContext)
    const [businessName, setBusinessName] = useState(null);
    const [businessType, setBusinessType] = useState("");
    const [aboutBusiness, setAboutBusiness] = useState("");
    const [studioAddress, setStudioAddress] = useState("");
    const [studioContactDetails, setStudioContactDetails] = useState("");
    const [email, setEmail] = useState("");
    const [website, setWebsite] = useState("");
    const [selectedDate, setSelectedDate] = useState(null);
    const [iconFile, setIconFile] = useState(null);
    const [datePickers, setDatePickers] = useState({
        Date: false,
        Time: false,
    });
    const [dateChnage, setDateChnage] = useState(false)
    const [socialMediaLinks, setSocialMediaLinks] = useState([""]);
    const [services, setServices] = useState([initialServiceState]);
    const [iconchange, setIconChange] = useState(false)
    const [serviceImageChnage, setServiceImageChnage] = useState(false);
    const iconFileInputRef = useRef(null);
    const serviceFileInputRefs = useRef([]);

    const handleIconClick = () => {
        iconFileInputRef.current.click();
    };

    const handleIconFileChange = (event) => {
        const file = event.target.files[0];
        setIconChange(true);
        setIconFile(file);
    };

    const handleServiceFileChange = (index, event) => {
        const file = event.target.files[0];
        const updatedServices = [...services];
        updatedServices[index].image = file;
        setServices(updatedServices);
    };

    const toggleDatePicker = (pickerName) => {

        setDatePickers(prevState => ({
            ...prevState,
            [pickerName]: !prevState[pickerName]
        }));
    };

    const handleSocialMediaLinkChange = (index, value) => {
        const updatedLinks = [...socialMediaLinks];
        updatedLinks[index] = value;
        setSocialMediaLinks(updatedLinks);
    };

    const addSocialMediaLink = () => {
        if (socialMediaLinks[socialMediaLinks.length - 1] !== "") {
            setSocialMediaLinks([...socialMediaLinks, ""]);
        } else {
            toast.error("Please fill out the current social media link before adding a new one.");
        }
    };

    const handleServiceFieldChange = (index, fieldName, value) => {
        const updatedServices = [...services];
        updatedServices[index][fieldName] = value;
        setServices(updatedServices);
    };

    const handleServiceTimeChange = (index, fieldName, value) => {
        const updatedServices = [...services];
        updatedServices[index].time[fieldName] = value;
        setServices(updatedServices);
    };

    const addService = () => {
        const lastService = services[services.length - 1];
        if (lastService.serviceName && lastService.serviceType && lastService.description && lastService.price && lastService.time.from && lastService.time.till && lastService.image) {
            setServices([...services, {


                image: null,
                serviceName: "",
                serviceType: "",
                description: "",
                price: "",
                time: {
                    from: "",
                    till: ""
                }
                ,
                id: services.length + 1
            }]);
        } else {
            toast.error("Please fill out all fields for the current service before adding a new one.");
        }
    };

    const validateForm = () => {
        if (!businessName && !selectedDate && !website && !email && !studioContactDetails && !studioAddress && !aboutBusiness && !businessType) {
            toast.error("Please fill out all Filed.");
            return false;
        }
        if (!iconFile) {
            toast.error("Please upload Profile.");
            return false;
        }

        if (!selectedDate) {
            toast.error("Please select an opening date.");
            return false;
        }

        if (socialMediaLinks.some(link => link === "")) {
            toast.error("Please fill out all social media links and upload images.");
            return false;
        }

        for (const service of services) {
            if (!service.serviceName || !service.serviceType || !service.description || !service.price || !service.time.from || !service.time.till || !service.image) {
                toast.error("Please fill out all fields for each service and upload images.");
                return false;
            }
        }

        return true;
    };



    useEffect(() => {
        const getData = async () => {
            const { data } = await getBusinessDetail(id)
            setBusinessName(data.business.businessName)
            setBusinessType(data.business.businessType)
            setSelectedDate(data.business.dateOfOpening)
            setAboutBusiness(data.business.aboutBusiness)
            setStudioAddress(data.business.studioAddress)
            setStudioContactDetails(data.business.studioContactDetails)
            setEmail(data.business.email);
            setWebsite(data.business.website)
            setSocialMediaLinks(data.business.socialMediaLink)
            setServices(data.business.services)
            setIconFile(data.business.image)
        }
        getData()
    }, [id])



    const handleSave = async () => {
        const isValid = validateForm();
        if (isValid) {
            const tr = toast.loading("Submitting....");
            try {
                var iconUploadResponse;
                if (iconchange) {
                    const iconFormData = new FormData();
                    iconFormData.append('file', iconFile);
                    iconUploadResponse = await UploadFile(iconFormData);
                }

                // Filter services to get those with File objects for image
                const servicesWithFileObjects = services.map((service, index) => ({
                    service,
                    index
                })).filter(({ service }) => service.image instanceof File);

                // Create an array of promises for uploading images
                const serviceImageUploadPromises = servicesWithFileObjects.map(({ service }) => {
                    const serviceImageFormData = new FormData();
                    serviceImageFormData.append('file', service.image);
                    return UploadFile(serviceImageFormData);
                });

                // Wait for all uploads to complete
                const serviceImageUploadResponses = await Promise.all(serviceImageUploadPromises);

                // Update services array with new file URLs
                serviceImageUploadResponses.forEach((response, idx) => {
                    const { index } = servicesWithFileObjects[idx];
                    services[index].image = response.data.fileUrl;
                });

                // Create the final object to be sent
                const obj = {
                    adminId: authUser.user.id,
                    image: !iconchange ? iconFile : iconUploadResponse.data.fileUrl,
                    businessName: businessName,
                    businessType: businessType,
                    dateOfOpening: dateChnage ? selectedDate.toISOString().split('T')[0] : selectedDate,
                    aboutBusiness: aboutBusiness,
                    studioAddress: studioAddress,
                    studioContactDetails: studioContactDetails,
                    email: email,
                    website: website,
                    socialMediaLink: socialMediaLinks,
                    services: services.map(service => ({
                        id: service.id,
                        image: service.image,
                        serviceName: service.serviceName,
                        serviceType: service.serviceType,
                        description: service.description,
                        price: service.price,
                        time: service.time,
                    })),
                };

                const { data } = await editBusinessDetail(id, obj);
                if (!data.status) {
                    toast.error(data.message);
                }

                if (data.status) {
                    toast.success(data.message);
                    navigate('/admin/view-business');
                }
                toast.remove(tr);
            } catch (error) {
                toast.remove(tr);

                toast.error(error.data.message ? error.data.message : "Something Went Wrong");
            }
        }
    };

    const handleRemoveService = (id) => {
        const newservices = services.filter((service) => service.id !== id);

        setServices(newservices)
        toast.success("Serice Removed.But You click to save button for Permanent Remove")
    }

    return (
        <div className='w-full min-h-[100vh] shadow-lg m-3 p-3 md:px-10 text-[#575757] bg-white-A700'>
            <div className='rounded shadow-lg px-5 py-3 md:px-10'>
                <div className="flex items-center w-full justify-between">
                    <div className="flex gap-4 my-10 px-5">
                        <span>
                            <Link to={"/admin/view-business"}>
                                <img
                                    src="/images/back_arrow.png"
                                    alt="back"
                                />
                            </Link>
                        </span>
                        <span>Add business details</span>
                    </div>
                </div>

                <div className='flex flex-col gap-y-6 md:flex-row md:justify-between md:gap-16 justify-center'>
                    <div className='flex justify-center'>
                        <div className='flex flex-col justify-center w-[97px]'>
                            <div
                                className="h-[97px] w-[97px] rounded-full mt-5 flex justify-center items-center shadow-xl cursor-pointer bg-[#D9D9D9]"
                                onClick={handleIconClick}
                            >
                                <span>
                                    <FiUpload />
                                </span>
                                <input
                                    type="file"
                                    name="iconFile"
                                    multiple={false}
                                    ref={iconFileInputRef}
                                    style={{ display: "none" }}
                                    onChange={handleIconFileChange}
                                    required
                                />
                            </div>
                            <p className=' -ml-2 text-[12px] font-ubuntu mt-1 text-[#575757]  '>
                                {!iconFile ? "Upload Icon" : !iconchange ? iconFile : iconFile.name}
                            </p>
                        </div>
                    </div>

                    <div className='flex flex-1 items-center'>
                        <input
                            type="text"
                            name="businessName"
                            placeholder='BUSINESS NAME'
                            className='input-filed shadow-lg'
                            value={businessName}
                            onChange={(e) => setBusinessName(e.target.value)}
                            required
                        />
                    </div>
                </div>

                <div className='flex gap-5 md:ml-[160px] mt-6 md:mt-0'>
                    {/* <input
                        type="text"
                        name="businessType"
                        placeholder='BUSINESS TYPE'
                        className='input-filed'
                        value={businessType}
                        onChange={(e) => setBusinessType(e.target.value)}
                        required
                    /> */}
                    <select
                        id="expenseType"
                        className="font-ubuntu border-0 rounded  focus:outline-none focus:ring-0  shadow-xl  w-full  appearance-none bg-white cursor-pointer"
                        value={businessType}
                        onChange={(e) => setBusinessType(e.target.value)}
                        style={{ textAlignLast: "left" }}
                    >
                        <option value="" disabled>
                            Select Business Type
                        </option>
                        <option value="Hair">Hair</option>
                        <option value="Tattoo">Tattoo</option>
                        <option value="Face">Face</option>
                    </select>
                    <div className="w-full bg-white-A700" style={{ position: "relative", display: "inline-block" }}>
                        <button
                            type="button"
                            className="input-filed bg-white-A700 w-full h-12"
                            onClick={() => toggleDatePicker("Date")}
                        >
                            <span className="flex items-center">
                                {selectedDate ? (
                                    <span>{!dateChnage ? selectedDate : selectedDate.toISOString().split('T')[0]}</span>
                                ) : (
                                    <span className='font-ubuntu font-[400] text-[#575757] text-[14px]'>OPENING DATE</span>
                                )}
                            </span>
                        </button>
                        {datePickers.Date && (
                            <div
                                style={{ position: "absolute", top: "30px", zIndex: 1 }}
                                className="mt-8"
                            >
                                <DatePicker
                                    selected={selectedDate}
                                    onChange={(date) => {
                                        setSelectedDate(date);
                                        setDateChnage(true)
                                        toggleDatePicker("Date");
                                    }}
                                    inline
                                    required
                                />
                            </div>
                        )}
                    </div>
                </div>

                <input
                    type="text"
                    name="aboutBusiness"
                    placeholder='ABOUT BUSINESS'
                    className='input-filed my-8'
                    value={aboutBusiness}
                    onChange={(e) => setAboutBusiness(e.target.value)}
                    required
                />
                <input
                    type="text"
                    name="studioAddress"
                    placeholder='STUDIO ADDRESS'
                    className='input-filed mb-8'
                    value={studioAddress}
                    onChange={(e) => setStudioAddress(e.target.value)}
                    required
                />
                <input
                    type="text"
                    name="studioContactDetails"
                    placeholder='STUDIO CONTACT DETAILS'
                    className='input-filed mb-8'
                    value={studioContactDetails}
                    onChange={(e) => setStudioContactDetails(e.target.value)}
                    required
                />
                <div className='flex flex-col md:flex-row md:gap-5 md:mt-0'>
                    <input
                        type="text"
                        name="email"
                        placeholder='EMAIL'
                        className='input-filed'
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                    />
                    <input
                        type="text"
                        name="website"
                        placeholder='WEBSITE'
                        className='input-filed '
                        value={website}
                        onChange={(e) => setWebsite(e.target.value)}
                        required
                    />
                </div>
                {socialMediaLinks.map((link, index) => (
                    <div key={index} className="flex flex-col md:flex-row md:gap-5">
                        <input
                            type="text"
                            name={`socialMediaLink_${index}`}
                            placeholder='SOCIAL MEDIA LINK'
                            className='input-filed  mt-8'
                            value={link}
                            onChange={(e) => handleSocialMediaLinkChange(index, e.target.value)}
                            required
                        />
                    </div>
                ))}
                <p
                    className='text-right mt-3 text-[#1B3B36] text-[13px] leading-4 font-ubuntu font-[400] underline cursor-pointer'
                    onClick={addSocialMediaLink}
                >
                    ADD MORE
                </p>

                {/* Service */}
                <div className='mt-20'>
                    <div className="font-ubuntu font-medium text-[18px] uppercase mb-2">
                        <p>Service</p>
                        {services.map((service, index) => (
                            <>
                                <div className={`${!index === 0 ? "mt-36" : ""} flex gap-8 flex-col md:flex-row items-center justify-center`}  >
                                    <div className='flex flex-col justify-center w-[70px] '>
                                        <div
                                            className="h-[70px] w-[70px] rounded-full mt-5  flex justify-center items-center shadow-xl cursor-pointer bg-[#D9D9D9]"
                                            onClick={() => serviceFileInputRefs.current[index].click()}
                                        >
                                            <span>
                                                <FiUpload />
                                            </span>
                                            <input
                                                type="file"
                                                name={`serviceImage_${index}`}
                                                multiple={false}
                                                ref={(el) => (serviceFileInputRefs.current[index] = el)}
                                                style={{ display: "none" }}
                                                onChange={(e) => handleServiceFileChange(index, e)}
                                                required
                                            />

                                        </div>
                                    </div>
                                    <p className='text-center text-[12px] font-ubuntu mt-1 text-[#575757]'>
                                        {!service.image ? "Upload Image" : !service.image.name ? service.image : service.image.name}
                                    </p>
                                    <input
                                        type="text"
                                        name={`serviceName_${index}`}
                                        placeholder='SERVICE NAME'
                                        className='input-filed h-12'
                                        value={service.serviceName}
                                        onChange={(e) => handleServiceFieldChange(index, 'serviceName', e.target.value)}
                                        required
                                    />
                                    <input
                                        type="text"
                                        name={`serviceType_${index}`}
                                        placeholder='SERVICE TYPE'
                                        className='input-filed h-12'
                                        value={service.serviceType}
                                        onChange={(e) => handleServiceFieldChange(index, 'serviceType', e.target.value)}
                                        required
                                    />
                                </div>
                                <input
                                    type="text"
                                    name={`description_${index}`}
                                    placeholder='DESCRIPTION'
                                    className='input-filed my-8'
                                    value={service.description}
                                    onChange={(e) => handleServiceFieldChange(index, 'description', e.target.value)}
                                    required
                                />
                                <div className='flex flex-col md:flex-row md:gap-4 justify-between'>
                                    <input
                                        type="text"
                                        name={`price_${index}`}
                                        placeholder='PRICE /UNIT'
                                        className='input-filed mb-3'
                                        value={service.price}
                                        onChange={(e) => handleServiceFieldChange(index, 'price', e.target.value)}
                                        required
                                    />
                                    <input
                                        type="time"
                                        id="timepickerFrom"
                                        name={`timeFrom_${index}`}
                                        placeholder='TIME FROM'
                                        className='input-filed mb-3 '
                                        value={service.time.from}
                                        onChange={(e) => handleServiceTimeChange(index, 'from', e.target.value)}
                                        required
                                    />
                                    <input
                                        type="time"
                                        id='timepickerTill'
                                        name={`timeTill_${index}`}
                                        placeholder='TIME TILL'
                                        className='input-filed mb-3'
                                        value={service.time.till}
                                        onChange={(e) => handleServiceTimeChange(index, 'till', e.target.value)}
                                        required
                                    />

                                </div>
                                <div className='flex justify-end mb-16'>
                                    <p onClick={() => { handleRemoveService(service.id) }} className='bg-red-400 cursor-pointer text-white-A700 p-2 text-[14px] font-ubuntu'>Remove</p>

                                </div>
                            </>
                        ))}
                    </div>


                    <div className='flex justify-end mt-2'>
                        <button onClick={addService} className='   bg-[#1B3B36] p-2 rounded mb-3 text-white-A700 text-[16px] font-ubuntu font-[400]'>
                            ADD MORE SERVICE
                        </button>
                    </div>
                </div>




                <button onClick={handleSave} className='mt-16  w-[200px]  bg-[#1B3B36] p-2  my-8 text-white-A700 text-[16px] font-ubuntu font-[400]'>
                    SAVE
                </button>
            </div>
        </div >
    );
};

export default EditBusiness;













