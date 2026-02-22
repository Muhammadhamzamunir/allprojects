import React, { useState, useEffect } from "react";
import { Helmet } from "react-helmet";
import { Link } from "react-router-dom";
import { getAppointmentDetail } from "../../../apis";
import { useParams } from 'react-router-dom';
import { useNavigate } from "react-router-dom";
import { PageLoader } from "../../../components";
const GeneratedBill = () => {
  let { id } = useParams();
  const navigate = useNavigate()
  const [appointment, setAppointment] = useState();
  const [billDetails, setBillDetails] = useState(null);
  useEffect(() => {
    const fetchData = async () => {
      const { data } = await getAppointmentDetail(id);
      if (!data.appointment.status === "upcoming") {
        navigate(`/team/bill-generate/${id}`)
      } else {
        setAppointment(data.appointment)
        setBillDetails(data.billDetails)
      }
    }
    fetchData();
  }, [])
  return (
    <>
      <Helmet>
        <title>Generated Bil | Team </title>

      </Helmet>
      <div className="w-full  min-h-screen py-3 px-2  bg-[#efefef]">
        <div className="shadow-lg mx-auto p-5 bg-white-A700">
          <div className="flex gap-4 items-center ">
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
              Generated Bill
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
              <div className="bg-white rounded-lg p-6 shadow-lg  space-y-2">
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
                  <SummaryItem label="Final Amount Paid" value={appointment.finalAmount} />
                  <SummaryItem label="Taxes and Fees" value={appointment.taxAndFee} />
                  <SummaryItem label="Service Charges" value={appointment.serviceCharge} />
                  <SummaryItem label="Coupon Discount" value={appointment.couponDiscount} />
                  <div className="border-b-2 border-[#575757] "></div>
                  <div className="flex justify-between font-semibold">
                    <span>Total</span>
                    <span>{appointment.finalAmount}$</span>
                  </div>
                </div>
              </div>
            </div>
            <div className="space-y-4 w-full flex-grow">
              <div className="bg-white shadow rounded-lg p-4">
                <div className="h-[45px] bg-[#1b3b36] text-white-A700  text-[20px] rounded-md flex items-center justify-center">
                  <p>{appointment.finalAmount} $ Bill Paid on {new Date(appointment.dateTime).toLocaleDateString("en-GB", { weekday: "long", day: "numeric", month: "long", year: "numeric" })}</p>
                </div>
                <div className="mt-4 space-y-4">
                  <div className="space-y-2">
                    <label className="block font-ubuntu font-medium ">
                      Client Name
                    </label>
                    <p className="flex items-center px-2 shadow-xl font-ubuntu h-[45px] border-0 ">
                      {appointment.userDetails.name}
                    </p>
                  </div>
                  <div className="space-y-2">
                    <label className="block font-ubuntu font-medium ">
                      Email Id
                    </label>
                    <p className="flex items-center px-2 shadow-xl font-ubuntu h-[45px] border-0 ">
                      {appointment.userDetails.email}
                    </p>
                  </div>
                  <div className="space-y-2">
                    <label className="block font-ubuntu font-medium ">
                      Contact Number
                    </label>
                    <p className="flex items-center px-2 shadow-xl font-ubuntu h-[45px] border-0 ">
                      {appointment.userDetails.phone}
                    </p>
                  </div>
                </div>
              </div>
              <div className="bg-white shadow rounded-lg p-4">
                <h2 className="text-lg font-medium">Amount Paid</h2>
                <div className="mt-4 space-y-8">
                  <AmountInput method="Card" appointment={billDetails} />
                  <AmountInput method="Cash" appointment={billDetails} />
                  <AmountInput method="UPI" appointment={billDetails} />
                </div>
              </div>

              {appointment.isCouponUsed &&
                <div className="mt-8">
                  <div className="font-ubuntu font-medium mt-8">
                    <h1 className="text-[20px]">Coupon Applied</h1>
                  </div>
                  <div className="flex items-center my-8 shadow-xl h-[80px] justify-around gap-5">
                    <div>
                      <img src="/images/coupologo.png" alt="coupon img" />
                    </div>
                    <div>
                      <p className="text-ubuntu font-bold text-[#163ED4]">
                        Code: {appointment.coupon}
                      </p>
                    </div>
                  </div>

                </div>}
              <div className="bg-white flex flex-col items-center justify-center my-10 shadow rounded-xl p-4 mx-4">
                <h2 className="text-lg font-medium font-ubuntu">
                  Total Bill Generated
                </h2>
                <div className="text-center text-2xl font-bold my-10">{appointment.finalAmount}$</div>
              </div>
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
      <img className="w-[18px] h-[18px]" src={img} alt={icon} />
    </span>
    <span className="font-ubuntu font-[500]">{text}</span>
  </div>
);

const ServiceItem = ({ service, description, price, quantity }) => (
  <div className="flex justify-between items-center border-b pb-2">
    <div>
      <h3 className="font-ubuntu font-semibold">{service}</h3>
      <p className="text-gray-600">{description}</p>
    </div>
    <div className="flex  items-end ">
      <span className="font-ubuntu font-medium mr-8">{price}</span>
      <div className="flex items-center gap-x-[1px]">
        <button className="bg-[#1b3b36] p-1 text-white-A700  w-[50px]">
          -
        </button>
        <span className="bg-[#1b3b36] p-1 text-white-A700 text-center  w-[50px]">
          {quantity}
        </span>
        <button className="bg-[#1b3b36] p-1 text-white-A700 w-[50px]">+</button>
      </div>
    </div>
  </div>
);

const SummaryItem = ({ label, value }) => (
  <div className="flex justify-between">
    <span className="font-ubuntu font-[18px]">{label}</span>
    <span className="font-ubuntu font-medium">{value}$</span>
  </div>
);

const AmountInput = ({ method, appointment }) => (
  <div className="flex items-center gap-8 justify-between">
    <span
      className={`px-4 py-2 w-[90px] text-center border-[#1b3b36] border-[1px] cursor-pointe ${appointment?.paymentMethod === method && "bg-[#1b3b36] text-white-A700"
        } `}
    >
      {method}
    </span>

    <p className="flex items-center px-2 font-ubuntu h-[45px] w-full shadow-xl">

      {appointment?.paymentMethod === method && `${appointment.finalAmount} /-`}
    </p>
  </div>
);

export default GeneratedBill;
