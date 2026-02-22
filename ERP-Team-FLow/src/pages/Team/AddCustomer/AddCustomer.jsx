import React, { useState, useContext,useEffect } from "react";
import "../../../assets/css/addcustomer.css";
import { useNavigate } from "react-router-dom";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import { addCustomer } from "../../../apis";
import AuthContext from "../../../contexts/AuthContext";
import toast from "react-hot-toast";
import { getBusinessDetail,getCoupons } from "../../../apis";
const AddCustomer = () => {
  const navigate = useNavigate();
  const { authUser } = useContext(AuthContext);
  const [location, setLocation] = useState("");
  const [selectedDate, setSelectedDate] = useState(null);
  const [selectedTime, setSelectedTime] = useState(null);
  const [datePickers, setDatePickers] = useState({
    Date: false,
    Time: false,
  });
  const [formData, setFormData] = useState({
    clientName: "",
    emailId: "",
    contactNumber: "",
    description: "",
  });
  const [formErrors, setFormErrors] = useState({});
  const [isOpenCoupan, setIsOpenCoupan] = useState(false);
  const [services,setServices] = useState([])
  const [askedServices,setAskedServices]= useState([]);
  const [coupons, setCoupons] = useState([]);
  const [selectedCoupon, setSelectedCoupon] =useState("");
  const [total,setToatal] =useState(0);
  const [grandTotal,setGrandTotal]= useState(0)
  const [filteredServices,setFilteredServices]= useState([])
  const toggleAccordionCoupan = () => {
    setIsOpenCoupan(!isOpenCoupan);
  };
  const toggleDatePicker = (pickerName) => {
    setDatePickers((prevState) => ({
      ...prevState,
      [pickerName]: !prevState[pickerName],
    }));
  };
useEffect(()=>{
  const fetchServices = async()=>{
   const {data} = await getBusinessDetail(authUser.user.businessId)
   setServices(data.business.services);
   setFilteredServices(data.business.services);
   const response = await getCoupons();
   setCoupons(response.data.coupons)
  }
  fetchServices()
},[])
const handleSearch = (e) => {
   
  if (e.target.value == '') {
    setFilteredServices(services)
  } else {
    const filtered = services.filter(service => service.serviceName.toLowerCase().includes(e.target.value.toLowerCase()));
    setFilteredServices(filtered)

  }
}
  const validateForm = () => {
    const errors = {};
    if (!formData.clientName) errors.clientName = "Client Name is required";
    if (!formData.emailId) {
      errors.emailId = "Email Id is required";
    } else if (!/\S+@\S+\.\S+/.test(formData.emailId)) {
      errors.emailId = "Email Id is invalid";
    }
    if (!formData.contactNumber) {
      errors.contactNumber = "Contact Number is required ";
    } 
    if(!formData.description)  errors.description= "Description is Required"
    if (!location) errors.location = "Location is required";
    if (!selectedDate) errors.selectedDate = "Date is required";
    if (!selectedTime) errors.selectedTime = "Time is required";
    setFormErrors(errors);
    return Object.keys(errors).length === 0;
  };

  const handleSubmit =async (e) => {
     e.preventDefault();
    if (!validateForm()) {
      toast.error("Please correct the errors in the form");
      return;
    }
   if(askedServices.length>0){
    const tr = toast("Submitting....")
    const obj = {
      adminId: authUser.user.adminId,
      businessId: authUser.user.businessId,
      teamId: authUser.user.id,
      name: formData.clientName,
      email: formData.emailId,
      phone: formData.contactNumber,
      location: location,
      dateTime: `${selectedDate.toLocaleDateString('en-CA')} ${selectedTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }).replace(/\u200E/g, '')}`,
      description: formData.description,
      coupon: selectedCoupon ? selectedCoupon.code:"", 
      askedServices: askedServices
       
    };
    console.log(obj);
    const {data} = await addCustomer(obj);
    toast.remove(tr)
   
    if(!data.status) return toast.error(data.message)
    toast.success(data.message)
    navigate("/team/dashboard");
  }else{
    toast.error("Please Select Service")
  }
  };
  const copyToClipboard = (code) => {
    navigator.clipboard.writeText(code)
        .then(() => {
            toast.success(`Copied ${code} to clipboard`)
        })
        .catch((err) => {
           toast.error("Failed to copy")
        });
};
  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData({ ...formData, [name]: value });
  };
  
  const handleAddService = (service) => {
    const serviceExist = askedServices.find((ser) => ser.id === service.id);
    if (!serviceExist) {
      let updatedServices = [...askedServices,{ ...service, qty: 1 }]
        setAskedServices(updatedServices)
    } else {
      
      const updatedServices = askedServices.map((ser, index) =>
        ser.id === service.id ? { ...ser, qty: ser.qty + 1 } : ser
    );
    setAskedServices(updatedServices);
        
    }
}

useEffect(()=>{
  var product=0
  askedServices.map((service)=>{
   product +=service.price*service.qty
  })
  setToatal(product);
  
  if(selectedCoupon){
    if(selectedCoupon.discountType==='amount'){
      const newTotal = product - selectedCoupon.discount;
      setGrandTotal(newTotal);
      if(newTotal<0){
        setGrandTotal(0);
      }else{
        setGrandTotal(newTotal);
      }
    }else{
      const discountAmount = (product * selectedCoupon.discount) / 100;
      const newTotal = product - discountAmount;
      if(newTotal<0){
        setGrandTotal(0);
      }else{
        setGrandTotal(newTotal);
      }
      

    }
   
  }else{
    setGrandTotal(product)
  }
  

},[askedServices,selectedCoupon])

 
const handleupdateQTY=(service,operator)=>{
  if(operator==='+'){
    const updatedServices = askedServices.map((ser, index) =>
      ser.id === service.id ? { ...ser, qty: ser.qty + 1 } : ser
   );
   setAskedServices(updatedServices);
  }else{
    if (service.qty > 1) {
      const updatedServices = askedServices.map((ser) =>
          ser.id === service.id ? { ...ser, qty: ser.qty - 1 } : ser
      );
      setAskedServices(updatedServices);
  } else {
      const updatedServices = askedServices.filter((ser) => ser.id !== service.id);
      setAskedServices(updatedServices);
  }
  }

    
  }
  const ServiceItem = ({service}) => (
    <div className="flex justify-between  items-center border-b pb-2">
      <div>
        <h3 className="font-ubuntu font-semibold">{service.serviceName}</h3>
        <p className="text-gray-600">{service.description}</p>
      </div>
      <div className="flex items-center space-x-1">
        <span className="font-ubuntu font-medium">{service.price}$</span>
        <button onClick={()=>{handleupdateQTY(service,'-')}} className="bg-[#1b3b36] p-1 text-white-A700  w-[40px]">-</button>
        <span  className="bg-[#1b3b36] p-1 text-center text-white-A700  w-[40px]">{service.qty}</span>
        <button onClick={()=>{handleupdateQTY(service,'+')}} className="bg-[#1b3b36] p-1 text-white-A700 w-[40px]">+</button>
      </div>
    </div>
  );
  return (
    <>
      <Helmet>
        <title>Add Customer | Team </title>
      </Helmet>
      <div className="py-3 px-2  ">
        <div className="bg-white-A700 shadow">
          <div className="min-h-screen max-w-full flex flex-wrap items-start justify-start gap-y-10 ">
            <div className="w-full lg:w-3/5 h-full bg-white-A700 ">
              <div className="p-5">
                <h1 className="font-ubuntu text-[20px]">Add Customer</h1>
              </div>
              <div className="bg-white p-5 rounded-lg w-full">
                <form className="space-y-6" onSubmit={handleSubmit}>
                  <div className="space-y-3  p-2 border-0">
                    <label
                      htmlFor="clientName"
                      className="block text-[16px] font-medium pt-1 px-2  font-ubuntu  "
                    >
                      Client Name
                    </label>
                    <input
                      type="text"
                      name="clientName"
                      className="font-ubuntu border-0 shadow-xl  h-[55px]  focus:outline-none focus:ring-0"
                      id="clientName"
                      value={formData.clientName}
                      onChange={handleChange}
                    />
                    {formErrors.clientName && (
                      <p className="text-red-500">{formErrors.clientName}</p>
                    )}
                  </div>
                  <div className="space-y-3  p-2 border-0">
                    <label
                      htmlFor="emailId"
                      className="block text-[16px] font-medium pt-1 px-2  font-ubuntu "
                    >
                      Email Id
                    </label>
                    <input
                      type="email"
                      name="emailId"
                      id="emailId"
                      className="font-ubuntu border-0 shadow-xl  h-[55px] focus:outline-none focus:ring-0"
                      value={formData.emailId}
                      onChange={handleChange}
                    />
                    {formErrors.emailId && (
                      <p className="text-red-500">{formErrors.emailId}</p>
                    )}
                  </div>
                  <div className="space-y-3  p-2  border-0">
                    <label
                      htmlFor="contactNumber"
                      className="block text-[16px] font-medium pt-1 px-2  font-ubuntu "
                    >
                      Contact Number
                    </label>
                    <input
                      type="tel"
                      name="contactNumber"
                      id="contactNumber"
                      className="font-ubuntu border-0 shadow-xl  h-[55px] focus:outline-none focus:ring-0"
                      value={formData.contactNumber}
                      onChange={handleChange}
                    />
                    {formErrors.contactNumber && (
                      <p className="text-red-500">{formErrors.contactNumber}</p>
                    )}
                  </div>
                  <div className="space-y-3  p-2  border-0">
                  <label
                      htmlFor="contactNumber"
                      className="block text-[16px] font-medium pt-1 px-2  font-ubuntu "
                    >
                      Location
                    </label>
                    
                      <input
                       className="font-ubuntu border-0 shadow-xl  h-[55px] focus:outline-none focus:ring-0"

                        type="text"
                        value={location}
                        onChange={(e) => setLocation(e.target.value)}
                        
                      />
                  
                    {formErrors.location && (
                      <p className="text-red-500">{formErrors.location}</p>
                    )}
                  </div>
                  <div
                    className="w-full"
                    style={{ position: "relative", display: "inline-block" }}
                  >
                    <button
                      type="button"
                      className=" mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
                      onClick={() => toggleDatePicker("Date")}
                    >
                      <span className="flex items-center">
                        <span className="mx-3">
                          <img
                            src="/images/selectdate.png"
                            className="h-[17px] w-[17px]"
                            alt="datepicker img"
                          />
                        </span>
                        {selectedDate ? (
                          <span>{selectedDate.toLocaleDateString()}</span>
                        ) : (
                          <span>Select Date</span>
                        )}
                        <span className="ml-auto">
                          <img
                            src="/images/right-arrow.png"
                            alt="right-arrow"
                          />
                        </span>
                      </span>
                    </button>
                    {datePickers.Date && (
                      <div
                        style={{
                          position: "absolute",
                          top: "30px",
                          zIndex: 1,
                        }}
                        className=" mt-8"
                      >
                        <DatePicker
                          selected={selectedDate}
                          onChange={(date) => {
                            setSelectedDate(date);
                            toggleDatePicker("Date");
                          }}
                          inline
                        />
                      </div>
                    )}
                    {formErrors.selectedDate && (
                      <p className="text-red-500">{formErrors.selectedDate}</p>
                    )}
                  </div>
                  <div>
                    <button
                      type="button"
                      className="mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
                      onClick={() => toggleDatePicker("Time")}
                    >
                      <span className="flex items-center">
                        <span className="mx-3">
                          <img src="/images/clock.png" alt="clock" />
                        </span>
                        <span>
                          {selectedTime
                            ? selectedTime.toLocaleTimeString()
                            : "Select Time"}
                        </span>
                        <span className="ml-auto">
                          <img
                            src="/images/right-arrow.png"
                            alt="right-arrow"
                          />
                        </span>
                      </span>
                    </button>
                    {datePickers.Time && (
                      <DatePicker
                        selected={new Date()}
                        onChange={(date) => {
                          setSelectedTime(date);
                          toggleDatePicker("Time");
                        }}
                        showTimeSelect
                        showTimeSelectOnly
                        timeIntervals={15}
                        timeCaption="Time"
                        dateFormat="h:mm aa"
                        className="mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
                      />
                    )}
                    {formErrors.selectedTime && (
                      <p className="text-red-500">{formErrors.selectedTime}</p>
                    )}
                  </div>
                  {/* <div>
                    <button
                      type="button"
                      className="mt-1 block w-full py-2 px-3 border text-[16px] bg-white rounded-md shadow-xl text-left cursor-pointer font-ubuntu  h-[62px] "
                    >
                      <span className="flex items-center">
                        <span className="mx-3">
                          <img src="/images/layer2.png" alt="img" />
                        </span>
                        <span>Service Served By</span>
                        <span className="ml-auto">
                          <img
                            src="/images/right-arrow.png"
                            alt="right-arraw"
                          />
                        </span>
                      </span>
                    </button>
                  </div> */}
                  <div className="space-y-3 h-[230px] px-5 shadow-lg p-5">
                    <span className="">
                      <label
                        htmlFor="description"
                        className="block text-[16px] font-ubuntu font-medium "
                      >
                        ADD DESCRIPTION
                      </label>
                    </span>
                    <textarea
                      id="description"
                      name="description"
                      rows="4"
                      className="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                      placeholder="Add description"
                      value={formData.description}
                      onChange={handleChange}
                    ></textarea>
                  </div>
                  {formErrors.description && (
                      <p className="text-red-500">{formErrors.description}</p>
                    )}
                  <div className="lg:mb-[150px]">
                    <button
                      type="submit"
                      className="mt-8 lg:mt-[100px] w-[144px] h-[42px] py-2 px-4 bg-[#1b3b36] text-white-A700 font-semibold  shadow-sm "
                    >
                      SUBMIT
                    </button>
                  </div>
                </form>
              </div>
            </div>
            <div className="w-full lg:w-2/5 h-full">
              <div className="flex-1  flex flex-col   rounded-lg  ">
                <div className="w-full  shadow-xl  bg-white-A700 ">
                  <div className="p-5 lg:mt-16 border-b-2 border-gray-300">
                    <div className="flex flex-col pb-5 lg:flex-row justify-start gap-4 items-center">
                      <h1 className="text-[18px] text-nowrap font-ubuntu font-medium">
                        ADD SERVICES
                      </h1>
                      <div className="relative flex items-center w-full">
                        <input
                          type="search"
                          name="search"
                          placeholder="Search Service"
                          onChange={handleSearch}
                          className="w-full rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-0 "
                        />
                        <img
                          src="/images/serach-icon.png"
                          alt="Search icon"
                          className="absolute left-4  h-5 w-5 text-gray-400"
                        />
                      </div>
                    </div>
                    <div className="mx-auto p-4 overflow-auto max-h-96 mb-32">
                      <div className="bg-white p-4 rounded-lg w-full ">
                        {filteredServices?.map((service, index) => (
                          <div
                            key={index}
                            className="flex justify-between items-center border-b border-gray-200 py-4"
                          >
                            <div>
                              <p className="text-gray-500">
                                {service?.serviceName}
                              </p>
                              <p className="font-bold">{service?.serviceType}</p>
                            </div>
                            <div className="flex items-center space-x-4">
                              <p className="font-bold">{service?.price}$</p>
                              <button onClick={()=>{handleAddService(service)}} className="bg-[#1b3b36] text-white-A700 py-1 px-4 w-[85px] ">
                                ADD
                              </button>
                            </div>
                          </div>
                        ))}
                      </div>
                    </div>
                    {
                    askedServices.length>0 && (
                     <div>
                       <h1 className="pb-5 text-[18px] text-nowrap font-ubuntu font-medium">
                        SERVICES
                      </h1>
                      {
                         askedServices.map((service)=>(
                          <ServiceItem service={service}/>
                          ))
                      }
                     </div>
                    )
                  }
                  </div>
                  

                 <div className="border-b-2 border-gray-300 my-8 w-full lg:pb-10 p-5">
                 <div onClick={toggleAccordionCoupan} className="coupons cursor-pointer flex justify-between items-center ">
                    <div className="flex items-center gap-5">
                      <div>
                        <img src="/images/coupologo.png" alt="coupon img" />
                      </div>
                      <div className="space-y-2" >
                        <p className="font-ubuntu font-bold">
                          Coupons and Offers
                        </p>
                        <p className="font-ubuntu">Save on this boking</p>
                      </div>
                    </div>
                    <div>
                      <img src="/images/right-arrow.png" alt="right-arrow" />
                    </div>
                  </div>
                  {isOpenCoupan && (
                        <div className="accordion-content">
                          {
                            coupons.length>0?(
                              coupons.map((coupon)=>(
                                <div className="flex-1 shadow-xl p-5 mt-5">
                                <div className="flex justify-between ">
                                    <div className="cpUpLeft"> 
                                        <h2 className="mb-2 text-[20px] font-ubuntu font-bold ">{coupon.discount} {coupon.discountType=='amount' ?"$":"%"} OFF</h2>
                                        <h4 className="font-[400]  font-ubuntu text-[14px]">{coupon.description}</h4>
    
                                    </div>
                                    <div className="mt-4">
                                    <button onClick={()=>setSelectedCoupon(coupon)} className="bg-[#1b3b36]   text-white-A700 py-1 px-4 w-[105px] ">
                                    APPLY
                                  </button>
                                    </div>
                                </div>
                                <div className="flex mt-4 justify-between items-center shadow-xl p-4">
                                    <h3 className="text-blue-800 font-semibold text-[17px] font-ubuntu">Code: {coupon.code}</h3>
                                    
                                    <img className="w-6 cursor-pointer"
                                      src="/images/copy.png"
                                      alt="location img"
                                      onClick={() => copyToClipboard(coupon.code)}
                                    />
                                </div>
                              </div>
                              ))
                            ):( <div className="flex mt-4 justify-between items-center shadow-xl p-4">
                              <h3 className="font-semibold text-red-600 text-[17px] w-full">NO COUPON HERE</h3>
                              
                              
                          </div>)
                          }
                         
                          
                        </div>
                      )}
                 </div>
                  <div className="payment-summary my-5 flex flex-col p-5 w-full">
                    <div className="my-4">
                      <h1 className="text-[20px] font-medium font-ubuntu">
                        Payment Summary
                      </h1>
                    </div>
                    <div className="space-y-5">
                      <div className="flex justify-between font-ubuntu font-light items-center">
                        <p>Service & Product Total</p>
                        <p>{total}$</p>
                      </div>
                      <div className="flex justify-between font-ubuntu font-light items-center">
                        <p>Taxes and Fees</p>
                        <p>0$</p>
                      </div>
                      <div className="flex justify-between font-ubuntu font-light items-center">
                        <p>Service Charges</p>
                        <p>0$</p>
                      </div>
                      <div className="flex justify-between font-ubuntu font-light items-center">
                        <p>Coupon & Offer</p>
                        <p>{selectedCoupon? selectedCoupon.discount: 0}{selectedCoupon && selectedCoupon.discountType=='amount' ?"$":"%"}</p>
                      </div>
                    </div>
                    <div className="border-b-2 border-[#575757] my-4"></div>
                    <div className="flex justify-between font-ubuntu font-light items-center">
                      <p>Total</p>
                      <p>{grandTotal}$</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default AddCustomer;







// import React, { useState } from "react";
// import "../../../assets/css/addcustomer.css";
// import { useNavigate } from "react-router-dom";
// import { Helmet } from "react-helmet";
// import DatePicker from "react-datepicker";
// import "react-datepicker/dist/react-datepicker.css";
// import { addCustomer } from "../../../apis";
// import AuthContext from "../../../contexts/AuthContext";
// import { useContext } from "react";
// import toast from "react-hot-toast";
// const AddCustomer = () => {
//   const navigate = useNavigate();
//   const {authUser} = useContext(AuthContext);
//   const [location, setLocation] = useState("");
//   const [selectedDate, setSelectedDate] = useState(null);
//   const [selectedTime, setSelectedTime] = useState(null);
//   const [datePickers, setDatePickers] = useState({
//     Date: false,
//     Time: false,
//   });

//   const toggleDatePicker = (pickerName) => {
//     setDatePickers((prevState) => ({
//       ...prevState,
//       [pickerName]: !prevState[pickerName],
//     }));
//   };

//   const services = [
//     { category: "Hair", service: "Hair Cut", price: "350$" },
//     { category: "Hair", service: "Hair Cut", price: "350$" },
//     { category: "Hair", service: "Hair Cut", price: "350$" },
//     { category: "Hair", service: "Hair Cut", price: "350$" },
//     { category: "Hair", service: "Hair Cut", price: "350$" },
//   ];

//   const handleAutofillLocation = () => {
//     if (navigator.geolocation) {
//       navigator.geolocation.getCurrentPosition(
//         (position) => {
//           const { latitude, longitude } = position.coords;
//           // Here, you can use reverse geocoding to get the location based on coordinates
//           // For simplicity, let's just concatenate latitude and longitude
//           setLocation(`Latitude: ${latitude}, Longitude: ${longitude}`);
//         },
//         (error) => {
//           console.error("Error getting location:", error);
//         }
//       );
//     } else {
//       console.error("Geolocation is not supported by this browser.");
//     }
//   };

//   const handleSubmit = () => {
//     const tr = toast("Submitting....")
//     const obj ={
//       "adminId": authUser.adminId,
//       "businessId": authUser.businessId,
//       "teamId": authUser.id,
//       "name": "Deepak",
//       "email": "conatct@alhn.dev",
//       "phone": "9399369854",
//       "location": "Raipur",
//       "dateTime": "yyyy-MM-dd hh:mm",
//       "description": "TEXT",
//       "coupon": "", // optional
//       "askedServices": [
//           {
//               "id": 1,
//               "image": "/uploads/1719555259701.png",
//               "serviceName": "Xyz",
//               "serviceType": "Abc",
//               "description": "TEXT",
//               "price": 1200,
//               "time": {
//                   "from": "08:00", //24 h format
//                   "till": "20:00" // 24 h format
//               },
//               "qty": 1 //int only
//           }
//       ]
//   }
//     navigate("/team/dashboard");
//   };

//   return (
//     <>
//       <Helmet>
//         <title>Add Customer | Team </title>
//       </Helmet>
//       <div className="py-3 px-2  ">
//         <div className="bg-white-A700 shadow">
//           <div className="min-h-screen max-w-full flex flex-wrap items-start justify-start gap-y-10 ">
//             <div className="w-full lg:w-3/5 h-full bg-white-A700 ">
//               <div className="p-5">
//                 <h1 className="font-ubuntu text-[20px]">Add Customer</h1>
//               </div>
//               <div className="bg-white p-5 rounded-lg w-full">
//                 <form className="space-y-6">
//                   <div className="space-y-3  p-2 border-0">
//                     <label
//                       htmlFor="clientName"
//                       className="block text-[16px] font-medium pt-1 px-2  font-ubuntu  "
//                     >
//                       Client Name
//                     </label>

//                     <input
//                       type="text"
//                       className="font-ubuntu border-0 shadow-xl  h-[55px]  focus:outline-none focus:ring-0"
//                       //   placeholder="Client Name"
//                       id="clientName"
//                     />
//                   </div>
//                   <div className="space-y-3  p-2 border-0">
//                     <label
//                       htmlFor="emailId"
//                       className="block text-[16px] font-medium pt-1 px-2  font-ubuntu "
//                     >
//                       Email Id
//                     </label>
//                     <input
//                       type="email"
//                       id="emailId"
//                       className="font-ubuntu border-0 shadow-xl  h-[55px] focus:outline-none focus:ring-0"
//                     />
//                   </div>
//                   <div className="space-y-3  p-2  border-0">
//                     <label
//                       htmlFor="contactNumber"
//                       className="block text-[16px] font-medium pt-1 px-2  font-ubuntu "
//                     >
//                       Contact Number
//                     </label>
//                     <input
//                       type="tel"
//                       id="contactNumber"
//                       className="font-ubuntu border-0 shadow-xl  h-[55px] focus:outline-none focus:ring-0"
//                     />
//                   </div>
//                   <div>
//                     <button
//                       type="button"
//                       className="mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
//                       onClick={handleAutofillLocation}
//                     >
//                       <span className="flex items-center">
//                         <span className="mx-3">
//                           <img
//                             src="/images/location-pin.png"
//                             alt="location img"
//                           />
//                         </span>
//                         <span>Autofill Location</span>
//                       </span>
//                     </button>
//                     {location && (
//                       <input
//                         type="text"
//                         value={location}
//                         onChange={(e) => setLocation(e.target.value)}
//                         placeholder="Location"
//                       />
//                     )}
//                   </div>
//                   <div
//                     className="w-full"
//                     style={{ position: "relative", display: "inline-block" }}
//                   >
//                     <button
//                       type="button"
//                       className=" mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
//                       onClick={() => toggleDatePicker("Date")}
//                     >
//                       <span className="flex items-center">
//                         <span className="mx-3">
//                           <img
//                             src="/images/selectdate.png"
//                             className="h-[17px] w-[17px]"
//                             alt="datepicker img"
//                           />
//                         </span>
//                         {selectedDate ? (
//                           <span>{selectedDate.toLocaleDateString()}</span>
//                         ) : (
//                           <span>Select Date</span>
//                         )}
//                         <span className="ml-auto">
//                           <img
//                             src="/images/right-arrow.png"
//                             alt="right-arrow"
//                           />
//                         </span>
//                       </span>
//                     </button>
//                     {datePickers.Date && (
//                       <div
//                         style={{
//                           position: "absolute",
//                           top: "30px",
//                           zIndex: 1,
//                         }}
//                         className=" mt-8"
//                       >
//                         <DatePicker
//                           selected={selectedDate}
//                           onChange={(date) => {
//                             setSelectedDate(date);
//                             toggleDatePicker("Date");
//                           }}
//                           inline
//                         />
//                       </div>
//                     )}
//                   </div>
//                   <div>
//                     <button
//                       type="button"
//                       className="mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
//                       onClick={() => toggleDatePicker("Time")}
//                     >
//                       <span className="flex items-center">
//                         <span className="mx-3">
//                           <img src="/images/clock.png" alt="clock" />
//                         </span>
//                         <span>
//                           {selectedTime
//                             ? selectedTime.toLocaleTimeString()
//                             : "Select Time"}
//                         </span>
//                         <span className="ml-auto">
//                           <img
//                             src="/images/right-arrow.png"
//                             alt="right-arrow"
//                           />
//                         </span>
//                       </span>
//                     </button>
//                     {datePickers.Time && (
//                       <DatePicker
//                         selected={new Date()}
//                         onChange={(date) => {
//                           setSelectedTime(date);
//                           toggleDatePicker("Time");
//                         }}
//                         showTimeSelect
//                         showTimeSelectOnly
//                         timeIntervals={15}
//                         timeCaption="Time"
//                         dateFormat="h:mm aa"
//                         className="mt-1 block w-full py-2 px-3 bg-white rounded-md shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[62px] border-0"
//                       />
//                     )}
//                   </div>
//                   <div>
//                     <button
//                       type="button"
//                       className="mt-1 block w-full py-2 px-3 border text-[16px] bg-white rounded-md shadow-xl text-left cursor-pointer font-ubuntu  h-[62px] "
//                     >
//                       <span className="flex items-center">
//                         <span className="mx-3">
//                           <img src="/images/layer2.png" alt="img" />
//                         </span>
//                         <span>Service Served By</span>
//                         <span className="ml-auto">
//                           <img
//                             src="/images/right-arrow.png"
//                             alt="right-arraw"
//                           />
//                         </span>
//                       </span>
//                     </button>
//                   </div>
//                   <div className="space-y-3 h-[230px] px-5 shadow-lg p-5">
//                     <span className="">
//                       <label
//                         htmlFor="description"
//                         className="block text-[16px] font-ubuntu font-medium "
//                       >
//                         ADD DESCRIPTION
//                       </label>
//                     </span>
//                     <textarea
//                       id="description"
//                       rows="4"
//                       className="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
//                       placeholder="Add description"
//                     ></textarea>
//                   </div>
//                 </form>
//                 <div className="lg:mb-[150px]">
//                   <button
//                     onClick={handleSubmit}
//                     type="submit"
//                     className="mt-8 lg:mt-[100px] w-[144px] h-[42px] py-2 px-4 bg-[#1b3b36] text-white-A700 font-semibold  shadow-sm "
//                   >
//                     SUBMIT
//                   </button>
//                 </div>
//               </div>
//             </div>
//             <div className="w-full lg:w-2/5 h-full">
//               <div className="flex-1  flex flex-col   rounded-lg  ">
//                 <div className="w-full  shadow-xl  bg-white-A700 ">
//                   <div className="p-5 lg:mt-16 border-b-2 border-gray-300">
//                     <div className="flex flex-col lg:flex-row justify-start gap-4 items-center">
//                       <h1 className="text-[18px] text-nowrap font-ubuntu font-medium">
//                         ADD SERVICES
//                       </h1>

//                       <div className="relative flex items-center w-full">
//                         <input
//                           type="search"
//                           name="search"
//                           placeholder="Search Service"
//                           className="w-full rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-0 "
//                         />
//                         <img
//                           src="/images/serach-icon.png"
//                           alt="Search icon"
//                           className="absolute left-4  h-5 w-5 text-gray-400"
//                         />
//                       </div>
//                     </div>
                    
//                     <div className="mx-auto p-4">
//                       <div className="bg-white p-4 rounded-lg  w-full">
//                         {services.map((service, index) => (
//                           <div
//                             key={index}
//                             className="flex justify-between items-center border-b border-gray-200 py-4"
//                           >
//                             <div>
//                               <p className="text-gray-500">
//                                 {service.category}
//                               </p>
//                               <p className="font-bold">{service.service}</p>
//                             </div>
//                             <div className="flex items-center space-x-4">
//                               <p className="font-bold">{service.price}</p>
//                               <button className="bg-[#1b3b36] text-white-A700 py-1 px-4 w-[85px] ">
//                                 ADD
//                               </button>
//                             </div>
//                           </div>
//                         ))}
//                       </div>
//                     </div>
//                   </div>
//                   <div className="coupons flex justify-between p-5 items-center border-b-2 border-gray-300 my-8 w-full lg:pb-10">
//                     <div className="flex items-center gap-5">
//                       <div>
//                         <img src="/images/coupologo.png" alt="coupon img" />
//                       </div>
//                       <div className="space-y-2">
//                         <p className="font-ubuntu font-bold">
//                           Coupons and Offers
//                         </p>
//                         <p className="font-ubuntu">Save on this boking</p>
//                       </div>
//                     </div>
//                     <div>
//                       <img src="/images/right-arrow.png" alt="right-arrow" />
//                     </div>
//                   </div>
//                   <div className="payment-summary my-5 flex flex-col p-5 w-full">
//                     <div className="my-4">
//                       <h1 className="text-[20px] font-medium font-ubuntu">
//                         Payment Summary
//                       </h1>
//                     </div>
//                     <div className="space-y-5">
//                       <div className="flex justify-between font-ubuntu font-light items-center">
//                         <p>Service & Product Total</p>
//                         <p>350$</p>
//                       </div>
//                       <div className="flex justify-between font-ubuntu font-light items-center">
//                         <p>Taxes and Fees</p>
//                         <p>15$</p>
//                       </div>
//                       <div className="flex justify-between font-ubuntu font-light items-center">
//                         <p>Service Charges</p>
//                         <p>15$</p>
//                       </div>
//                       <div className="flex justify-between font-ubuntu font-light items-center">
//                         <p>Coupon & Offer</p>
//                         <p>15$</p>
//                       </div>
//                     </div>
//                     <div className="border-b-2 border-[#575757] my-4"></div>
//                     <div className="flex justify-between font-ubuntu font-light items-center">
//                       <p>Total</p>
//                       <p>350$</p>
//                     </div>
//                   </div>
//                 </div>
//               </div>
//             </div>
//           </div>
//         </div>
//       </div>
//     </>
//   );
// };

// export default AddCustomer;
