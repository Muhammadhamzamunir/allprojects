import React, { useState, useEffect } from "react";
import { Helmet } from "react-helmet";
import { Link } from "react-router-dom";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import { getAppointment } from "../../../apis";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { PageLoader } from "../../../components";
const Appointment = () => {
  const { authUser } = useContext(AuthContext);
  const [selectedDate, setSelectedDate] = useState(null);
  const [datePickers, setDatePickers] = useState({
    today: false,
    past: false,
  });
  const [todaysAppointment, setTodaysAppointment] = useState([]);
  const [filteredTodaysAppoinments, setFilteredTodaysAppoinments] = useState([])
  const [pastAppointments, setPastAppointments] = useState([]);
  const [filteredPastAppoinments, setFilteredPastAppoinments] = useState([])
  const [dashboadRecord, setDashboardRecord] = useState({
    "todayCount": 0, "currentMonthCount": 0, "overallCount": 0
  });
  const [loading, setLoading] = useState(true)
  useEffect(() => {
    const fetchData = async () => {
      const { data } = await getAppointment(authUser.user.id);
      setTodaysAppointment(data.appointments);
      setFilteredTodaysAppoinments(data.appointments)
      setPastAppointments(data.pastAppointments)
      setFilteredPastAppoinments(data.pastAppointments)
      setDashboardRecord(data.dashboard)
      setLoading(false)
    }
    fetchData();
  }, [])

  const handleSearch = (e) => {

    if (e.target.value == '') {
      setFilteredTodaysAppoinments(todaysAppointment)
    } else {
      const filtered = todaysAppointment.filter(appoinment => appoinment.userDetails.name.toLowerCase().includes(e.target.value.toLowerCase()));
      setFilteredTodaysAppoinments(filtered)

    }
  }

  const handlePastAppoinmentSearch = (e) => {

    if (e.target.value == '') {
      setFilteredPastAppoinments(pastAppointments)
    } else {
      const filtered = pastAppointments.filter(appoinment => appoinment.userDetails.name.toLowerCase().includes(e.target.value.toLowerCase()));
      setFilteredPastAppoinments(filtered)

    }
  }


  const handleClick = (picker) => {
    console.log(picker);
    setDatePickers((prev) => ({ ...prev, [picker]: !prev[picker] }));
  };

  const toggleDatePicker = (pickerName) => {
    setDatePickers((prevState) => ({
      ...prevState,
      [pickerName]: !prevState[pickerName],
    }));
  };

  const handleChange = (date, picker) => {
    console.log(date);
    setSelectedDate(date);
    setDatePickers((prev) => ({ ...prev, [picker]: false }));

    //  try {
    //     const response = await axios.post("YOUR_API_ENDPOINT", { date: formattedDate });
    //     setPastAppointments(response.data);
    //   } catch (error) {
    //     console.error("Error fetching data:", error);
    //   }
  };

  return (
    <>
      <Helmet>
        <title>Appointments | Team </title>
      </Helmet>
      <div className="w-full min-h-screen py-3 px-2 bg-[#efefef]">
        <div className="lg:flex gap-3">

          <div className="w-full lg:max-w-[60vw] shadow p-5  bg-white-A700 ">
            <div className="py-2">

              <div className="flex flex-wrap items-center justify-center gap-y-4 md:justify-between mx-4 my-2">
                <p className="text-[20px] font-ubuntu font-medium capitalize">
                  today’s appointments
                </p>
                <div className="flex items-center mx-4 gap-4">
                  <div className="relative flex items-center  mx-1">
                    <input
                      type="search"
                      name="search"
                      placeholder="Search Name"
                      onChange={handleSearch}
                      className=" w-full lg:min-w-[450px]  rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                    />
                    <img
                      src="/images/serach-icon.png"
                      alt="Search icon"
                      className="absolute left-4  h-5 w-5 text-gray-400"
                    />
                  </div>

                </div>
              </div>
              <div className="mt-10 overflow-x-auto">
                {
                  !loading ? (todaysAppointment.length > 0 ? (<table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
                    <thead>
                      <tr className="border-b border-dotted border-[#D9D9D9] text-left text-[16px] font-ubuntu font-medium h-[85px]">
                        <th className="p-3">Customer Name</th>
                        <th className="p-3">Service</th>
                        <th className="p-3">Time</th>
                        <th className="p-3 flex items-center justify-center  mt-4">Payment Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      {filteredTodaysAppoinments.map((item, index) => (
                        <tr
                          key={index}
                          className="border-b border-dotted border-[#D9D9D9] text-left font-ubuntu h-[85px]"
                        >
                          <td className="p-3">{item.userDetails.name}</td>
                          <td className="p-3">{item?.services[0].serviceName}</td>
                          <td className="p-3">
                            {new Date(item.dateTime).toISOString().substr(11, 5)}
                          </td>
                          <td className="p-3 flex items-center justify-center  mt-4">

                            {item.status != "upcoming" ?
                              <Link to={`/team/generated-bill/${item.id}`}>
                                <button className="btn-secondary bg-[#00704A] text-[11px] text-white-A700 w-full max-w-[120px] md:w-[120px]">
                                  Paid
                                </button> </Link> :
                              <Link to={`/team/bill-generate/${item.id}`}>
                                <button className="btn-secondary bg-[#1b3b36] text-[11px] text-white-A700 w-full max-w-[120px] md:w-[120px]">
                                  Generate Bill
                                </button>
                              </Link>

                            }
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>) : (<div className=" m-auto w-[100%] text-center text-red-A700"><h3>No Todays Appoinments</h3></div>))
                    : (<div className=" m-auto w-[100%]"><PageLoader /></div>)
                }
              </div>
            </div>
          </div>
          <div className="w-full lg:max-w-[25vw] shadow   bg-white-A700 ">
            <div className="p-5">
              <p className="font-ubuntu font-medium text-[20px]">
                Service Served{" "}
              </p>
              <div className="my-8 space-y-12">
                <div className="space-y-4">
                  <p className="font-ubuntu text-[16px]">Todays</p>

                  <p
                    contentEditable="true"
                    className="shadow-xl w-full lg:max-w-[350px] text-center font-semibold   h-[50px] lg:h-[70px] flex items-center justify-center text-[25px]"
                  >
                    {dashboadRecord.todayCount}
                  </p>

                </div>
                <div className="space-y-4">
                  <p className="font-ubuntu text-[16px]">This Month</p>

                  <p
                    contentEditable="true"
                    className="shadow-xl w-full lg:max-w-[350px] text-center font-semibold   h-[50px] lg:h-[70px] flex items-center justify-center text-[25px]"
                  >
                    {dashboadRecord.currentMonthCount}
                  </p>
                </div>
                <div className="space-y-6">
                  <p className="font-ubuntu text-[16px]">
                    Total Service Served
                  </p>

                  <p
                    contentEditable="true"
                    className="shadow-xl w-full lg:max-w-[350px] text-center font-semibold  h-[50px] lg:h-[70px] flex items-center justify-center text-[25px]"
                  >
                    {dashboadRecord.overallCount}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="my-4 py-2 bg-white-A700 shadow">
          <div className="mx-4 shadow-xl">
            <div className="flex flex-wrap space-y-4 items-center justify-center md:justify-between mx-4 my-2">
              <div className="flex items-center justify-between">
                <p className="text-[20px] font-ubuntu font-medium capitalize py-2">
                  Past appointments
                </p>
              </div>
              <div className="flex flex-wrap items-center justify-between w-full lg:max-w-[45vw]">
                <div className="relative flex items-center mx-1">
                  <input
                    type="search"
                    name="search"
                    placeholder="Search Name"
                    onChange={handlePastAppoinmentSearch}
                    className=" w-full lg:min-w-[450px]  rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                  />
                  <img
                    src="/images/serach-icon.png"
                    alt="Search icon"
                    className="absolute left-4 h-5 w-5 text-gray-400"
                  />
                </div>
                <div style={{ position: "relative", display: "inline-block" }}>
                  <span
                    onClick={() => handleClick("past")}
                    style={{ cursor: "pointer" }}
                  >
                    <img
                      className="h-[20px] w-[20px]"
                      src="/images/selectdate.png"
                      alt="Select date"
                    />
                  </span>
                  {datePickers.past && (
                    <div
                      style={{ position: "absolute", top: "30px", zIndex: 1 }}
                      // className="lg:right-6 right-0"
                      className="right-0"
                    >
                      <DatePicker
                        selected={selectedDate}
                        onChange={(date) => handleChange(date, "past")}
                        inline
                      />
                    </div>
                  )}
                </div>
              </div>
            </div>
            <div className="my-10 overflow-x-auto">
              {
                !loading ? (pastAppointments.length > 0 ? (<table className="table-auto w-[100%] p-2 mx-auto rounded-md overflow-x-auto">
                  <thead>
                    <tr className="border-b border-dotted border-[#D9D9D9] text-left text-[16px] font-ubuntu font-medium h-[85px]">
                      <th className="p-3">Customer Name</th>
                      <th className="p-3">Service</th>
                      <th className="p-3">Date</th>
                      <th className="p-3">Time</th>
                      <th className="p-3 flex items-center justify-center  mt-4">Payment Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredPastAppoinments.map((appointment, index) => (
                      <tr
                        key={index}
                        className="border-b border-dotted border-[#D9D9D9] text-left font-ubuntu h-[85px]"
                      >
                        <td className="p-3">{appointment.userDetails.name}</td>
                        <td className="p-3">{appointment?.services[0].serviceName}</td>
                        <td className="p-3">{new Date(appointment.dateTime).toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric" })}</td>
                        <td className="p-3">
                          {new Date(appointment.dateTime).toISOString().substr(11, 5)}
                        </td>                        <td className="p-3 flex items-center justify-center  mt-4">
                          {appointment.status != "upcoming" ?
                            <Link to={`/team/generated-bill/${appointment.id}`}>
                              <button className="btn-secondary bg-[#00704A] text-[11px] text-white-A700 w-full max-w-[120px] md:w-[120px]">
                                Paid
                              </button> </Link> :
                            <Link to={`/team/bill-generate/${appointment.id}`}>
                              <button className="btn-secondary bg-[#1b3b36] text-[11px] text-white-A700 w-full max-w-[120px] md:w-[120px]">
                                Generate Bill
                              </button>
                            </Link>

                          }
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>) : (<div className=" m-auto w-[100%] text-center text-red-A700"><h3>No Past Appoinments</h3></div>))
                  : (<div className=" m-auto w-[100%]"><PageLoader /></div>)
              }
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default Appointment;
