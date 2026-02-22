import React, { useEffect, useRef, useState } from "react";
import { IoCallOutline } from "react-icons/io5";
import { HiOutlineMailOpen } from "react-icons/hi";
import { FiUpload } from "react-icons/fi";
import { MdNavigateNext } from "react-icons/md";
import { IoMdAddCircle } from "react-icons/io";
import { Toaster } from "react-hot-toast";
import "../../../assets/css/completeProfile.css";
import { Header } from "../../../components";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import { getPlan } from "../../../apis";
import { useNavigate } from "react-router-dom";
import { width } from "@mui/system";
import { UploadFile, signUp } from "../../../apis";
import toast from "react-hot-toast";
import { Link } from "react-router-dom";
function CompleteProfile() {
    const [selectedDate, setSelectedDate] = useState(null);
    const [datePickers, setDatePickers] = useState(false);
    const [plan, setPlan] = useState(null);
    const navigate = useNavigate();
    const [selectedImage, setSelectedImage] = useState(
        null
    );
    const [formData, setFormData] = useState({
        email: "",
        salesPersonName: "",
        phone: "",
        address: "",
        dob: "",
        gender: "",
        verificationDocument: null,
        image: null,
        firstName: '',
        lastName: ""
    });
    useEffect(() => {
        const fetchData = async () => {
            const obj = await JSON.parse(localStorage.getItem('unregistered_user'))
            if (!obj.selectedPlan) {
                navigate('/auth/plans')
            } else if (!obj.name) {
                navigate('/auth/login')
            } else {

                let newFormData = { ...formData, firstName: obj.name, email: obj.email, phone: obj.contact_number }
                setFormData(newFormData);
                const { data } = await getPlan(obj.selectedPlan)
                if (data.status) {

                    setPlan(data.plan)
                }
            }
        }
        fetchData();
    }, [])





    const handleImageChange = (event) => {
        const file = event.target.files[0];

        setFormData((prevData) => ({ ...prevData, image: file }));
        setSelectedImage(file);
    };

    // Function to trigger file input click
    const handleCameraClick = () => {
        document.getElementById("fileInput").click();
    };

    const fileInputRef = useRef(null);



    const handleIconClick = () => {
        fileInputRef.current.click();
    };

    const handleFileChange = (event) => {
        const file = event.target.files[0]
        setFormData((prevData) => ({ ...prevData, verificationDocument: file }));
    };

    const handleChange = (event) => {
        const { id, value } = event.target;
        setFormData((prevData) => ({ ...prevData, [id]: value }));
    };
    const handleDateChange = (date) => {
        setSelectedDate(date);
        setFormData((prevFormData) => ({
            ...prevFormData,
            dob: date ? date : "",
        }));
        setDatePickers(false);
    };

    const handleSubmit = async (event) => {
        event.preventDefault();
        const isEmpty = Object.values(formData).some(value => value === '');

        if (isEmpty) {
            toast.error('Please fill in all fields.');
            return;
        } else {


            const tr = toast.loading("Submitting....");
            try {

                const imageFormData = new FormData();
                imageFormData.append('file', formData.image);

                const verificationFormData = new FormData();
                verificationFormData.append('file', formData.verificationDocument);

                const [imageUploadResponse, verificationUploadResponse] = await Promise.all([
                    UploadFile(imageFormData),
                    UploadFile(verificationFormData)
                ]);



                let obj = {
                    "avatar": imageUploadResponse.data.fileUrl,
                    "firstName": formData.firstName,
                    "lastName": formData.lastName,
                    "email": formData.email,
                    "salesPersonName": formData.salesPersonName,
                    "phone": formData.phone,
                    "address": formData.address,
                    "dob": formData.dob.toISOString().split('T')[0],
                    "gender": formData.gender,
                    "verificationDocument": verificationUploadResponse.data.fileUrl,
                    "selectedPlanId": plan.id
                }

                const { data } = await signUp(obj);
                toast.remove(tr)
                if (!data.status) return toast.error(data.message)
                toast.success(data.message)
                localStorage.removeItem('unregistered_user');
                navigate('/auth/status')

            } catch (error) {
                toast.error(error.response.data.message)
                toast.remove(tr)
            }
        }
    };
    return (
        <>
            <Helmet>
                <title>Complete Profile | Team </title>
            </Helmet>
            <Toaster />
            <Header CompleteProfile={CompleteProfile} />
            <div className="w-[100vw] bg-[#efefef] pb-4 ">
                <div className="flex justify-center ">
                    <div className=" w-[90vw] h-[251px] bg-[#1a3a36] z-0 mt-[38px] "></div>
                </div>
                <div className="flex flex-wrap justify-center gap-5">
                    {
                        plan && (
                            <div className="profile w-[80%] my-10 md:w-[350px] md:max-w-[362px] h-[556px] bg-white-A700 mt-[-200px] z-10 border-[1px] shadow-lg">
                                <div className="  flex flex-col items-center font-ubuntu gap-4 p-6">

                                    <div className="text-center font-[400] text-[22px] leading-[22px] bg-[#1a3a36] p-4 px-10 md:p-5 md:px-10  text-white-A700">{plan.name} - {plan.price}/-</div>

                                    <ul className="list-disc  text-left pl-[10px] p-2 md:p-3 mx-2">
                                        {
                                            plan.benefits.map((benefit, index) => (
                                                <li key={index} className='py-3'>{benefit} </li>
                                            ))
                                        }

                                    </ul>


                                    {/* <div className="bg-[#1a3a36] text-white py-2 flex justify-center flex-row md:gap-8 gap-5 text-white-A700 text-[14px] leading-[22px] font-[500]"> <span className=" px-3 pl-9">Start Date</span><span className="md:px-8 md:pr-9 px-8 pr-9">01 Jan 2024</span></div>
                                    <div className="bg-[#1a3a36] text-white py-2 flex justify-center flex-row md:gap-10 gap-6 text-white-A700 text-[14px] leading-[22px] font-[500]"> <span className=" px-3 pl-9">End Date</span><span className="md:px-8 md:pr-9 px-8 pr-9">31 Dec 2024</span></div> */}


                                    <Link to="/auth/plans">
                                        <button className="bg-white text-xl py-3 drop-shadow-xl rounded text-[#1a3a36] font-ubuntu font-[500] mt-6 text-[20px] leading-[23px] ">UPGRADE PLANS</button>
                                    </Link>

                                </div>

                            </div>
                        )
                    }

                    <div className="w-[80%] lg:w-[60%]  bg-white-A700 lg:mt-[-200px] z-10 p-6 py-10 shadow-lg border-[1px]">
                        <form
                            onSubmit={handleSubmit}
                            className="space-y-[40px] font-[400]"
                        >
                            <div className="flex md:flex-row flex-col-reverse">
                                <div className="space-y-[40px] font-[400]  md:w-[70%]">
                                    <div className="flex md:gap-20 gap-y-[40px] flex-col md:flex-row">
                                        <input
                                            type="text"
                                            placeholder="First Name"
                                            className="shadow-xl input-filed font-ubuntu rounded h-[45px] border-0"
                                            id="firstName"
                                            value={formData.firstName}
                                            onChange={handleChange}
                                        />
                                        <input
                                            type="text"
                                            placeholder="Last Name"
                                            className="shadow-xl input-filed font-ubuntu rounded h-[45px] border-0"
                                            id="lastName"
                                            value={formData.lastName}
                                            onChange={handleChange}
                                        />
                                    </div>
                                    <input
                                        type="text"
                                        className="shadow-xl input-filed font-ubuntu rounded h-[45px] border-0"
                                        placeholder="Email"
                                        id="email"
                                        value={formData.email}
                                        onChange={handleChange}
                                    />
                                    <input
                                        type="text"
                                        className="shadow-xl input-filed font-ubuntu rounded h-[45px] border-0"
                                        placeholder="User Name/Sales Person Name"
                                        id="salesPersonName"
                                        value={formData.salesPersonName}
                                        onChange={handleChange}
                                    />
                                </div>

                                <div className=" relative md:left-16 left-20 mb-10 md:mb-0">
                                    <img
                                        src="/images/camera.png"
                                        alt="camera"
                                        className="absolute md:bottom-[68px] md:right-[-5px] bottom-[-5px] right-[160px] cursor-pointer"
                                        onClick={handleCameraClick}
                                    />
                                    <input
                                        type="file"
                                        id="fileInput"
                                        accept="image/*"
                                        style={{ display: "none" }}
                                        onChange={handleImageChange}
                                    />
                                    <img
                                        className="w-[140px] h-[140px] rounded-full overflow-hidden"
                                        src={selectedImage ? URL.createObjectURL(selectedImage) : "/images/dummyprofile.png"}
                                        alt="profile"
                                    />
                                </div>

                            </div>
                            <input
                                type="text"
                                className="shadow-xl font-ubuntu input-filed  rounded h-[45px] border-0"
                                placeholder="Contact Details "
                                id="phone"
                                value={formData.phone}
                                onChange={handleChange}
                                readOnly
                                disabled
                            />

                            <textarea
                                placeholder="Address Details"
                                id="address"
                                className="shadow-lg rounded border-0 w-full text-[14px] font-ubuntu text-[#575757]"
                                rows={4}
                                cols={40}
                                value={formData.address}
                                onChange={handleChange}
                            />
                            <div className="w-full relative">
                                <div style={{ width: '100%' }}>
                                    <DatePicker
                                        selected={selectedDate}
                                        onChange={handleDateChange}
                                        placeholderText="DOB"
                                        className="input-filed md:w-[400px]"
                                        isClearable
                                    />
                                </div>
                            </div>



                            <div className="">
                                <div className="flex flex-col lg:flex-row flex-wrap  justify-between items-center ">

                                    <div className="flex flex-col lg:flex-row gap-6 flex-wrap items-center justify-center  ">
                                        <div className="lg:mr-[2rem] font-ubuntu">
                                            <p>Select Gender</p>
                                        </div>
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Male"
                                                ? "bg-gray-300"
                                                : ""
                                                }`}
                                            onClick={() =>
                                                setFormData((prevData) => ({
                                                    ...prevData,
                                                    gender: "Male",
                                                }))
                                            }
                                        >
                                            <p className="font-ubuntu rounded">Male</p>
                                        </div>
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Female"
                                                ? "bg-gray-300"
                                                : ""
                                                }`}
                                            onClick={() =>
                                                setFormData((prevData) => ({
                                                    ...prevData,
                                                    gender: "Female",
                                                }))
                                            }
                                        >
                                            <p className=" rounded font-ubuntu">
                                                Female
                                            </p>
                                        </div>
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Others"
                                                ? "bg-gray-300"
                                                : ""
                                                }`}
                                            onClick={() =>
                                                setFormData((prevData) => ({
                                                    ...prevData,
                                                    gender: "Others",
                                                }))
                                            }
                                        >
                                            <p className="rounded font-ubuntu">
                                                Others
                                            </p>
                                        </div>
                                    </div>
                                </div>


                                <div className="deocuments mt-10">
                                    <div>
                                        <div className="font-ubuntu">
                                            <p>Upload verification Documents (Any Business Proof)</p>
                                        </div>
                                        <div
                                            className="h-[85px] my-5 flex justify-center items-center shadow-xl cursor-pointer"
                                            onClick={handleIconClick}
                                        >
                                            <span>
                                                <FiUpload />
                                            </span>
                                            <input
                                                type="file"
                                                multiple={false}
                                                ref={fileInputRef}
                                                style={{ display: "none" }}
                                                onChange={handleFileChange}
                                            />
                                        </div>
                                        {formData.verificationDocument && formData.verificationDocument.name}
                                    </div>
                                </div>


                            </div>
                        </form>
                        <div className="mt-[140px]">
                            <button
                                className="h-[45px] w-[192px] bg-[#1B3B36] text-white-A700"
                                type="submit"
                                onClick={handleSubmit}
                            >
                                Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
export default CompleteProfile;
