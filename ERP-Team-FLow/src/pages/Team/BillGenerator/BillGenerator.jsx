import React, { useState, useEffect } from "react";
import { Helmet } from "react-helmet";
import { Link } from "react-router-dom";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { useParams } from 'react-router-dom';
import { getAppointmentDetail, updateServiceQTY, getCoupons, generateBill } from "../../../apis";
import { PageLoader } from "../../../components";
import toast from "react-hot-toast";
import { useNavigate } from "react-router-dom";
const BillGenerator = () => {
  const navigate = useNavigate()
  let { id } = useParams();
  const { authUser } = useContext(AuthContext);
  const [payMethod, setPayMethod] = useState("Card");
  const [appointment, setAppointment] = useState();
  const [coupons, setCoupons] = useState([]);
  const [selectedCoupon, setSelectedCoupon] = useState("");
  const [isOpenCoupan, setIsOpenCoupan] = useState(false);
  const [total, setToatal] = useState(0);
  const [grandTotal, setGrandTotal] = useState(0)
  useEffect(() => {
    const fetchData = async () => {
      const { data } = await getAppointmentDetail(id);
      console.log(data);
      setAppointment(data.appointment);
      setToatal(data.appointment.finalAmount)
      // const response = {
      //   "status": true,
      //   "message": "Coupons Retrieved",
      //   "coupons": [{
      //     id: 1,
      //     discountpercent: 12,
      //     description: "HELLO",
      //     code: "HHHHHHHHHHH"
      //   }, {
      //     id: 2,
      //     discountpercent: 2,
      //     description: "ddd",
      //     code: "sdsdfsfsd"
      //   }]
      // }
      const response = await getCoupons();
      setCoupons(response.data.coupons)
    }
    fetchData();

  }, [])
  const toggleAccordionCoupan = () => {
    setIsOpenCoupan(!isOpenCoupan);
  };


  const ServiceItem = ({ id, service, description, price, quantity, appointmentId }) => (
    <div className="flex justify-between  items-center border-b pb-2">
      <div>
        <h3 className="font-ubuntu font-semibold">{service}</h3>
        <p className="text-gray-600">{description}</p>
      </div>
      <div className="flex items-center space-x-1">
        <span className="font-ubuntu font-medium">{price}</span>
        <button onClick={() => { handleupdateQTY(appointmentId, id, quantity - 1) }} className="bg-[#1b3b36] p-1 text-white-A700  w-[40px]">-</button>
        <span className="bg-[#1b3b36] p-1 text-center text-white-A700  w-[40px]">{quantity}</span>
        <button onClick={() => { handleupdateQTY(appointmentId, id, quantity + 1) }} className="bg-[#1b3b36] p-1 text-white-A700 w-[40px]">+</button>
      </div>
    </div>
  );


  const handleupdateQTY = async (appointmentId, serviceId, qty) => {
    const tr = toast.loading("wait.....")
    const obj = {
      "appointmentId": appointmentId,
      "serviceId": serviceId,
      "qty": qty
    }
    await updateServiceQTY(obj)
    const { data } = await getAppointmentDetail(id);
    setAppointment(data.appointment)
    setToatal(data.appointment.finalAmount)
    toast.remove(tr)

  }


  const handleGenerateBill = async () => {
    const tr = toast.loading("Submitting....")
    console.log(total);
    const obj = {
      "adminId": authUser.user.adminId,
      "businessId": authUser.user.businessId,
      "teamId": authUser.user.id,
      "appointmentId": appointment.id,
      "finalAmount": total,
      "paymentMethod": payMethod,
      "coupon": selectedCoupon ? selectedCoupon.code : ""
    }
    console.log(obj);
    const { data } = await generateBill(obj);
    toast.remove(tr);
    if (!data.status) return toast.error("data.message")
    toast.success(data.message)
    navigate(`/team/generated-bill/${id}`);
  }
  const copyToClipboard = (code) => {
    navigator.clipboard.writeText(code)
      .then(() => {
        toast.success(`Copied ${code} to clipboard`)
      })
      .catch((err) => {
        toast.error("Failed to copy")
      });
  };
  useEffect(() => {

    if (selectedCoupon) {
      if (selectedCoupon.discountType === 'amount') {
        const newTotal = total - selectedCoupon.discount;
        setGrandTotal(newTotal);
        if (newTotal < 0) {
          setGrandTotal(0);
        } else {
          setGrandTotal(newTotal);
        }
      } else {
        const discountAmount = (total * selectedCoupon.discount) / 100;
        const newTotal = total - discountAmount;
        if (newTotal < 0) {
          setGrandTotal(0);
        } else {
          setGrandTotal(newTotal);
        }


      }
    } else {
      setGrandTotal(total)
    }


  }, [total, selectedCoupon])
  return (
    <>
      <Helmet>
        <title>Generate Bill | Team </title>
      </Helmet>
      <div className="py-3 px-2">
        <div className="mx-auto shadow-xl  bg-white-A700 p-5">
          <div className="flex gap-4 items-center mb-4">
            <Link to={"/team/dashboard"}>
              <span className="mx-4 cursor-pointer">
                <img
                  className="h-[22px] w-[22px]"
                  src="/images/back_arrow.png"
                  alt="back"
                />
              </span>
            </Link>
            <h1 className="text-[20px] font-semibold font-ubuntu ">
              Generate Bill
            </h1>
          </div>
          {appointment ? (<div className="flex flex-col lg:flex-row gap-6 ">
            <div className="space-y-4 w-full lg:min-w-[50vw]">
              <div className="bg-white shadow rounded-lg p-4">
                <h2 className="text-lg font-medium">Business Name</h2>
                <div className="mt-4 space-y-2">
                  <InfoBlock
                    icon="location"
                    img="/images/location-pin.png"
                    text={appointment.location}
                  />
                  <InfoBlock
                    icon="calendar"
                    img="/images/selectdate.png"

                    text={new Date(appointment.dateTime).toLocaleDateString("en-GB", { weekday: "long", day: "numeric", month: "long", year: "numeric" })}
                  />
                  <InfoBlock
                    icon="clock"
                    img="/images/clock.png"

                    text={new Date(appointment.dateTime).toLocaleTimeString("en-US", { hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: true })}
                  />
                  {/* <InfoBlock
                    icon="user"
                    img="/images/layer2.png"
                    text="Service Served By"
                  /> */}
                </div>
              </div>
              <div className="bg-white shadow-lg rounded-lg p-4">
                <h2 className="text-lg font-medium font-ubuntu">Description</h2>
                <p className="mt-2 text-[#575757]">
                  {appointment.description}
                </p>
              </div>
              <div className="bg-white overflow-x-auto rounded-lg p-6 shadow-lg  space-y-2">
                {
                  appointment.services.map((service) => (
                    <ServiceItem
                      id={service.id}
                      service={service.serviceName}
                      description={service.description}
                      price={service.price + "$"}
                      quantity={service.qty}
                      appointmentId={appointment.id}
                    />
                  ))
                }

              </div>
              <div className="bg-white shadow rounded-lg p-4">
                <h2 className="text-[20px] font-ubuntu font-medium">
                  Payment Summary
                </h2>
                <div className="mt-4 space-y-3">
                  <SummaryItem label="Service & Product Total" value={total} />
                  <SummaryItem label="Taxes and Fees" value={appointment.taxAndFee} />
                  <SummaryItem label="Service Charges" value={appointment.serviceCharge} />
                  <SummaryItem label="Coupon & Offer" value={
                    selectedCoupon
                      ? `${selectedCoupon.discount}${selectedCoupon.discountType === 'amount' ? '$' : '%'}`
                      : '0'
                  } />
                  <div className="border-b-2 border-[#575757] "></div>
                  <div className="flex justify-between font-semibold">
                    <span>Total</span>
                    <span>{grandTotal}$</span>
                  </div>
                </div>
              </div>
            </div>
            <div className="space-y-4 w-full flex-grow">
              <div className="bg-white shadow rounded-lg p-4">
                <div className="mt-4 space-y-4">
                  <div className="space-y-2">
                    <label className="block font-ubuntu font-medium ">
                      Client Name
                    </label>
                    <input
                      readOnly
                      type="text"
                      placeholder={appointment.userDetails.name}
                      //   className="mt-1 block w-full bg-gray-100 border border-gray-300 rounded-md p-2"
                      className="shadow-xl font-ubuntu h-[45px] border-0 focus:outline-none focus:ring-0"
                    />
                  </div>
                  <div className="space-y-2 shadow-xl p-2">
                    <label className="block font-ubuntu font-medium">
                      Email Id
                    </label>
                    <input readOnly
                      type="email"
                      placeholder={appointment.userDetails.email}
                      className=" font-ubuntu h-[45px] border-0 focus:outline-none focus:ring-0"
                    />
                  </div>
                  <div className="space-y-2 shadow-xl p-2 ">
                    <label className="block font-ubuntu font-medium">
                      Contact Number
                    </label>
                    <input readOnly
                      type="number"
                      placeholder={appointment.userDetails.phone}
                      className=" font-ubuntu h-[45px] border-0 focus:outline-none focus:ring-0"
                    />
                  </div>
                </div>
              </div>
              <div className="bg-white shadow rounded-lg p-4">
                <h2 className="text-lg font-medium">Add Amount</h2>
                <div className="mt-4 space-y-8">
                  <AmountInput
                    method="Card"
                    payMethod={payMethod}
                    setPayMethod={setPayMethod}
                  />
                  <AmountInput
                    method="Cash"
                    payMethod={payMethod}
                    setPayMethod={setPayMethod}
                  />
                  <AmountInput
                    method="UPI"
                    payMethod={payMethod}
                    setPayMethod={setPayMethod}
                  />
                </div>
              </div>
             
              {/* <div className="coupons flex justify-between p-5 items-center shadow-xl my-3 w-full">
                <div className="flex items-center gap-5">
                  <div>
                    <img src="/images/coupologo.png" alt="coupon img" />
                  </div>
                  <div className="space-y-2">
                    <p className="font-ubuntu font-bold">Coupons and Offers</p>
                    <p className="font-ubuntu">Save on this boking</p>
                  </div>
                </div>
                <div>
                  <img src="/images/right-arrow.png" alt="right-arrow" />
                </div>
              </div> */}
             {
              !appointment.isCouponUsed && <div className="border-b-2 border-gray-300 my-8 w-full lg:pb-10 p-5">
                 <div className="font-ubuntu font-medium my-6">
                <h1 className="text-[20px]">Add Coupon</h1>
              </div>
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
                <div className="accordion-content transition-opacity">
                  {
                    coupons.length > 0 ? (
                      coupons.map((coupon) => (
                        <div className="flex-1 shadow-xl p-5 mt-5">
                          <div className="flex justify-between ">
                            <div className="cpUpLeft">
                              <h2 className="mb-2 text-[20px] font-ubuntu font-bold ">{coupon.discount} {coupon.discountType == 'amount' ? "$" : "%"} OFF</h2>
                              <h4 className="font-[400]  font-ubuntu text-[14px]">{coupon.description}</h4>

                            </div>
                            <div className="mt-4">
                              <button onClick={() => setSelectedCoupon(coupon)} className="bg-[#1b3b36]  text-white-A700 py-1 px-4 w-[105px] ">
                                APPLY
                              </button>
                            </div>
                          </div>
                          <div className="flex mt-4 justify-between items-center shadow-xl p-4">
                            <h3 className="text-blue-800 font-semibold text-[15px] font-ubuntu">Code: {coupon.code}</h3>

                            <img className="w-6 cursor-pointer"
                              src="/images/copy.png"
                              alt="location img"
                              onClick={() => copyToClipboard(coupon.code)}
                            />
                          </div>
                        </div>
                      ))
                    ) : (<div className="flex mt-4 justify-between items-center shadow-xl p-4">
                      <h3 className="font-semibold text-red-600 text-[17px] w-full">NO COUPON HERE</h3>


                    </div>)
                  }


                </div>
              )}
            </div>
             }
              <div className="bg-white flex flex-col items-center justify-center my-10 shadow rounded-xl p-4 mx-4">
                <h2 className="text-lg font-medium font-ubuntu">
                  Total Bill Generated
                </h2>
                <div className="text-center text-2xl font-bold my-10">{grandTotal}$</div>
              </div>

              <button onClick={() => { handleGenerateBill() }} className="w-full bg-[#1b3b36] text-white-A700 p-2  rounded-lg">
                Submit
              </button>

            </div>
          </div>) : (<div className=" m-auto w-[100%] h-[70vh]"><PageLoader /></div>)}

        </div>
      </div>
    </>
  );
};

const InfoBlock = ({ icon, text, img }) => (
  <div className="flex items-center space-x-6 shadow-xl font-ubuntu  border-0 p-5">
    <span className={``}>
      <img className="min-w-[18px] h-[18px]" src={img} alt={icon} />
    </span>
    <span className="font-ubuntu font-[500]">{text}</span>
  </div>
);


const SummaryItem = ({ label, value }) => (
  <div className="flex justify-between">
    <span className="font-ubuntu font-[18px]">{label}</span>
    <span className="font-ubuntu font-medium">{value}</span>
  </div>
);

const AmountInput = ({ method, payMethod, setPayMethod }) => (
  <div className="flex flex-col lg:flex-row  items-center gap-8 justify-between">
    <span
      className={`px-4 py-2 w-[90px] text-center border-[#1b3b36] border-[1px] cursor-pointer   ${payMethod === method && "bg-[#1b3b36] text-white-A700"
        } `}
      onClick={() => setPayMethod(method)}
    >
      {method}
    </span>
    <input
      type="text"
      className=" font-ubuntu h-[45px] border-0 focus:outline-none focus:ring-0 shadow-xl"
      placeholder="Enter Amount"
    />
  </div>
);

export default BillGenerator;
