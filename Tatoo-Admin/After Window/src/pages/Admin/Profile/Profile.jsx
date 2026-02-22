import React, { useEffect } from "react";
import { useState, useRef } from "react";
import { Link } from "react-router-dom";
import { FiUpload } from "react-icons/fi";
import { IoMdAddCircle } from "react-icons/io";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { getAdminDetail } from "../../../apis";
export default function Profile() {
  const { authUser } = useContext(AuthContext)
  const [selectedDate, setSelectedDate] = useState(authUser.user.dob);
  const [datePickers, setDatePickers] = useState(false);
  const [selectedImage, setSelectedImage] = useState(
    authUser.user.avatar
  );
  const [businesses, setBusiness] = useState([]);
  const fileInputRef = useRef(null);
  const [formData, setFormData] = useState({
    name: authUser.user.firstName + " " + authUser.user.lastName,
    email: authUser.user.email,
    salesPersonName: authUser.user.salesPersonName,
    contactDetails: authUser.user.phone,
    addressDetails: authUser.user.address,
    dob: authUser.user.dob,
    gender: authUser.user.gender,
    files: authUser.user.verificationDocument,
    image: authUser.user.avatar,
  });

  const handleIconClick = () => {
    fileInputRef.current.click();
  };

  useEffect(() => {
    const getadminDetails = async () => {
      const { data } = await getAdminDetail(authUser.user.id)
      setBusiness(data.businesses);
    }
    getadminDetails()
  }, [])




  return (
    <>
      <div className="bg-white-A700 rounded shadow m-4 p-6">
        <div className="flex flex-col-reverse  gap-10 lg:flex-row justify-between md:mr-10">
          <div className="flex flex-col md:w-[681px]">
            <input
              type="text"
              placeholder="First Name"
              className="shadow-xl font-ubuntu rounded h-[45px] border-0    mb-4"
              id="name"
              value={formData.name}
              disabled
            />
            <input
              type="text"
              className="shadow-xl font-ubuntu rounded h-[45px] border-0    mb-4"
              placeholder="Email"
              id="email"
              value={formData.email}
              disabled
            />
          </div>
          <div className="relative ">

            <img
              className="w-[140px] h-[140px] rounded-full overflow-hidden "
              src={`https://tattoo.shellcode.cloud/${selectedImage}`}
              alt="profile"
            />


          </div>
        </div>
        <div className="flex flex-col">
          <input
            type="text"
            className="shadow-xl font-ubuntu rounded md:w-[681px] h-[45px] border-0   mb-4"
            placeholder="User Name/Sales Person Name"
            id="salesPersonName"
            value={formData.salesPersonName}
            disabled
          />
          <input
            type="text"
            className="shadow-xl font-ubuntu rounded h-[45px] md:w-[681px] border-0    mb-4"
            placeholder="Contact Details"
            id="contactDetails"
            value={formData.contactDetails}
            disabled
          />
          <textarea
            placeholder="Address Details"
            id="addressDetails"
            className="shadow-lg rounded border-0 md:w-[681px]    mb-4"
            rows={4}
            cols={40}
            value={formData.addressDetails}
            disabled
          />
        </div>
        <div className="relative" >
          <div className="flex items-center rounded md:w-[681px] shadow-lg h-[45px] border-0 pl-3    mb-4">
            {selectedDate ? selectedDate : "DOB"}
          </div>

        </div>
        <div className="flex flex-col lg:flex-row flex-wrap  justify-between items-center ">
          <div className="flex flex-col lg:flex-row gap-6 flex-wrap items-center justify-center  ">
            <div className="lg:mr-[2rem] font-ubuntu">
              <p>Gender</p>
            </div>
            <div
              className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Male" ? "bg-gray-300" : ""
                }`}

            >
              <p className="font-ubuntu rounded">Male</p>
            </div>
            <div
              className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Female" ? "bg-gray-300" : ""
                }`}

            >
              <p className=" rounded font-ubuntu">Female</p>
            </div>
            <div
              className={`flex items-center justify-center mr-2 lg:mr-[5rem] h-[45px] w-[100px] shadow-xl cursor-pointer ${formData.gender === "Others" ? "bg-gray-300" : ""
                }`}

            >
              <p className="rounded font-ubuntu">Others</p>
            </div>
          </div>
        </div>

        <div className="deocuments mt-10">
          <div>
            <div className="font-ubuntu">
              <p>Upload verification Documents  </p>
            </div>
            <div
              className="h-[85px] my-5 md:w-[681px] flex justify-center gap-3 items-center shadow-xl cursor-pointer   "
              onClick={handleIconClick}
            >
              <img src="/images/pdf.png" alt="" className=" w-[19px]" />
              <span>Documents</span>
              <span>
                <FiUpload />
              </span>
              <Link ref={fileInputRef} to={`https://tattoo.shellcode.cloud${formData.files}`} target="_blank" download></Link>
            </div>
          </div>
        </div>
        <div className="  ">
          <ul className="space-y-4">
            {
              businesses.length > 0 ? (
                businesses.map((business) => (
                  <li className="flex justify-between md:w-[681px] items-center py-4 font-ubuntu ">
                    <span>{business.businessName}</span>
                    <Link to={`/admin/business/${business.id}`}>
                      <button className="bg-[#1a3a36] text-white py-2 px-4 text-white-A700 w-[140px] font-ubuntu  font-[400]">
                        VIEW DETAILS
                      </button></Link>
                  </li>

                ))
              ) : (<p class="mt-10 text-red-900">NO BUSINESS FOUND</p>)
            }

          </ul>
        </div>
      </div>
    </>
  );
}
