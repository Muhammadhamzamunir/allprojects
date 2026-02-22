import React, { useEffect, useRef, useState } from "react";
import { IoCallOutline } from "react-icons/io5";
import { HiOutlineMailOpen } from "react-icons/hi";
import { FiUpload } from "react-icons/fi";
import { MdNavigateNext } from "react-icons/md";
import { IoMdAddCircle } from "react-icons/io";

import "../../../assets/css/completeProfile.css";
import { Header } from "../../../components";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
function CompleteProfile() {
    const [selectedDate, setSelectedDate] = useState(null);
    const [datePickers, setDatePickers] = useState(false);
    const [selectedImage, setSelectedImage] = useState(
        "/images/dummyprofile.png"
    );

    const handleImageChange = (event) => {
        const file = event.target.files;
        console.log(file);
        if (file.length < 1) {
            setSelectedImage("/images/dummyprofile.png");

            return;
        }
        const imageUrl = URL.createObjectURL(file[0]);
        setSelectedImage(imageUrl);
    };

    // Function to trigger file input click
    const handleCameraClick = () => {
        document.getElementById("fileInput").click();
    };

    const fileInputRef = useRef(null);
    const [formData, setFormData] = useState({
        name: "",
        email: "",
        username: "",
        contactDetails: "",
        addressDetails: "",
        dob: "",
        gender: "",
        accountNumber: "",
        ifsc: "",
        branch: "",
        upi: "",
        files: [],
        image: "",
    });

    // const handleImageChange = (e) => {
    //   const selectedImage = e.target.files[0];
    //   if (selectedImage) {
    //     setFormData({
    //       ...formData,
    //       image: selectedImage,
    //     });
    //   }
    // };

    const handleIconClick = () => {
        fileInputRef.current.click();
    };

    const handleFileChange = (event) => {
        const files = Array.from(event.target.files);
        setFormData((prevData) => ({ ...prevData, files }));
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

    const handleSubmit = (event) => {
        event.preventDefault();
        console.log(formData);
        // Handle the form data submission here (e.g., send it to an API)
        // Example:
        // fetch('/api/submit-profile', {
        //   method: 'POST',
        //   headers: {
        //     'Content-Type': 'application/json',
        //   },
        //   body: JSON.stringify(formData),
        // }).then(response => response.json())
        // .then(data => console.log(data));
    };
    return (
        <>
            <Helmet>
                <title>Complete Profile | Team </title>
            </Helmet>
            <Header CompleteProfile={CompleteProfile} />
            <div className="w-[100vw] bg-[#efefef] pb-4 ">
                <div className="flex justify-center ">
                    <div className=" w-[90vw] h-[251px] bg-[#1a3a36] z-0 mt-[38px] "></div>
                </div>
                <div className="flex flex-wrap justify-center gap-5">
                    <div className="profile w-[80%] my-10 md:w-[350px] md:max-w-[350px] h-[450px] bg-white-A700 mt-[-200px] z-10 border-[1px] shadow-lg">
                        <div className="  flex flex-col items-center font-ubuntu gap-4 p-5">
                            <div className="mt-[45px] relative">
                                <img
                                    src="/images/camera.png"
                                    alt="camera"
                                    className="absolute bottom-0 right-0 cursor-pointer"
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
                                    src={selectedImage}
                                    alt="profile"
                                />
                            </div>
                            <p className="mt-[35px] text-[18px] font-ubuntu text-[#000]">
                                Name Surname
                            </p>
                            <div className="flex flex-col gap-[24px] mt-[35px]">
                                <div className="flex items-center">
                                    <span className="mr-5">
                                        <IoCallOutline color="#000000 w-[22px] h-[22px]" />
                                    </span>
                                    <span className="inline-block text-[18px] font-ubuntu text-[#000]">
                                        +91 9087654321
                                    </span>
                                </div>
                                <div className="flex items-center">
                                    <span className="mr-4">
                                        <HiOutlineMailOpen color="#000000 w-[22px] h-[22px]" />
                                    </span>
                                    <span className="inline-block text-[18px] font-ubuntu text-[#000]">
                                        admin@gmail.com
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="w-[80%] lg:w-[60%]  bg-white-A700 lg:mt-[-200px] z-10 p-5 py-10 shadow-lg border-[1px]">
                        <form
                            onSubmit={handleSubmit}
                            className="space-y-[40px] font-[400]"
                        >
                            <input
                                type="text"
                                placeholder="Name"
                                className="shadow-xl font-ubuntu  h-[45px] border-0"
                                id="name"
                                value={formData.name}
                                onChange={handleChange}
                            />
                            <input
                                type="text"
                                className="shadow-xl font-ubuntu h-[45px] border-0"
                                placeholder="Email"
                                id="email"
                                value={formData.email}
                                onChange={handleChange}
                            />
                            <input
                                type="text"
                                className="shadow-xl font-ubuntu  h-[45px] border-0"
                                placeholder="User Name"
                                id="username"
                                value={formData.username}
                                onChange={handleChange}
                            />
                            <input
                                type="text"
                                className="shadow-xl font-ubuntu h-[45px] border-0"
                                placeholder="Contact Details"
                                id="contactDetails"
                                value={formData.contactDetails}
                                onChange={handleChange}
                            />

                            <textarea
                                placeholder="Address Details"
                                id="addressDetails"
                                className="shadow-lg  border-0 w-full"
                                rows={4}
                                cols={40}
                                value={formData.addressDetails}
                                onChange={handleChange}
                            />

                            <div
                                className="relative"
                                onClick={() => setDatePickers(true)}
                            >
                                <div className="flex items-center shadow-lg h-[45px] border-0 pl-3">
                                    {selectedDate
                                        ? selectedDate.toLocaleDateString()
                                        : "DOB"}
                                </div>
                                {datePickers && (
                                    <div
                                        style={{
                                            position: "absolute",
                                            top: "45px",
                                            zIndex: 1,
                                        }}
                                        className="mt-2"
                                        onClick={(e) => e.stopPropagation()} // Prevent closing when clicking inside the date picker
                                    >
                                        <DatePicker
                                            selected={selectedDate}
                                            onChange={handleDateChange}
                                            inline
                                        />
                                    </div>
                                )}
                            </div>
                            <div className="lg:mx-5">
                                <div className="flex flex-col lg:flex-row flex-wrap  justify-center items-center ">
                                    <div className="lg:mr-[6rem] font-ubuntu my-4">
                                        <p>Select Gender</p>
                                    </div>
                                    <div className="flex flex-col lg:flex-row gap-4 flex-wrap items-center justify-center  ">
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${
                                                formData.gender === "Male"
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
                                            <p className="font-ubuntu">Male</p>
                                        </div>
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${
                                                formData.gender === "Female"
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
                                            <p className="font-ubuntu">
                                                Female
                                            </p>
                                        </div>
                                        <div
                                            className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${
                                                formData.gender === "Others"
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
                                            <p className="font-ubuntu">
                                                Others
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div className="bank-details mt-[90px]">
                                    <div className="font-ubuntu">
                                        <p className="text-[14px] font-[400]">
                                            BANK ACCOUNT DETAILS
                                        </p>
                                    </div>
                                    <div className="font-ubuntu my-10 grid grid-cols-1 lg:grid-cols-2 gap-5">
                                        <div className="w-full lg:max-w-[370px] h-[45px] shadow-xl flex justify-start items-center">
                                            <input
                                                type="number"
                                                className=" font-ubuntu h-[45px] border-0 "
                                                placeholder="Account Number"
                                                id="accountNumber"
                                                value={formData.accountNumber}
                                                onChange={handleChange}
                                            />
                                        </div>
                                        <div className="w-full lg:max-w-[370px] h-[45px] shadow-xl flex justify-start items-center">
                                            <input
                                                type="text"
                                                className=" font-ubuntu font-[400] h-[45px] border-0"
                                                placeholder="IFSC"
                                                id="ifsc"
                                                value={formData.ifsc}
                                                onChange={handleChange}
                                            />
                                        </div>
                                        <div className="w-full lg:max-w-[370px] h-[45px] shadow-xl flex justify-start items-center">
                                            <input
                                                type="text"
                                                className="font-ubuntu h-[45px] border-0"
                                                placeholder="BRANCH"
                                                id="branch"
                                                value={formData.branch}
                                                onChange={handleChange}
                                            />
                                        </div>
                                        <div className="w-full lg:max-w-[370px] h-[45px] shadow-xl flex justify-start items-center">
                                            <input
                                                type="text"
                                                className=" font-ubuntu h-[45px] border-0"
                                                placeholder="UPI ID"
                                                id="upi"
                                                value={formData.upi}
                                                onChange={handleChange}
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div className="deocuments">
                                    <div>
                                        <div className="font-ubuntu">
                                            <p>Upload verification Documents</p>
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
                                                multiple={true}
                                                ref={fileInputRef}
                                                style={{ display: "none" }}
                                                onChange={handleFileChange}
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div className="service">
                                    <div className="font-ubuntu">
                                        <p>Add services</p>
                                    </div>
                                    <div className="h-[60px] my-5 flex justify-between px-5 font-ubuntu items-center shadow-xl ">
                                        <span>
                                            Services added in this business
                                        </span>
                                        <span className="h-[24px] w-[24px]">
                                            <MdNavigateNext />
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <div className="flex flex-col justify-center items-end">
                                        <span className="w-[22px] h-[22px]">
                                            <IoMdAddCircle />
                                        </span>
                                        <p className="text-[8px]">ADD more</p>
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
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
export default CompleteProfile;
