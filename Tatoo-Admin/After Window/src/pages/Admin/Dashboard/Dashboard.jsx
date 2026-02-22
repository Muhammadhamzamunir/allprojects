import React, { useEffect, useRef, useState } from "react";
import { FiUpload } from "react-icons/fi";
import { Bar } from "react-chartjs-2";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
  ArcElement,
} from "chart.js";
import ChartDataLabels from "chartjs-plugin-datalabels";
import moment from 'moment';
import { Pie } from "react-chartjs-2";
import { Link } from "react-router-dom";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import { UploadFile, AddExpense, getTeamOfBusiness } from "../../../apis";
import toast from "react-hot-toast";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { getAppointment } from "../../../apis";
import { PageLoader } from "../../../components";
import { getDashboardData } from "../../../apis";
import { getBusinesses } from "../../../apis";
import { DateRangePicker } from "react-date-range";
import "react-date-range/dist/styles.css";
import "react-date-range/dist/theme/default.css";
import { getPayoutWithCustomFilter } from "../../../apis";
import { getPayoutWithoutCustomFilter } from "../../../apis";
import {
  updateLeaveRequest,
  getWagesWithCustomFilter,
  getWagesWithoutCustomFilter,
} from "../../../apis";

ChartJS.register(
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
  ChartDataLabels,
  ArcElement
);

const data = {
  labels: ["Customer", "Business"],
  datasets: [
    {
      data: [12, 29],
      backgroundColor: ["rgba(255, 99, 132, 0.2)", "rgba(54, 162, 235, 0.2)"],
      borderWidth: 1,
    },
  ],
};

const Card = ({ title, value }) => (
  <div className=" rounded-lg p-4 flex flex-col items-center justify-center">
    <h3 className="text-lg font-normal font-ubuntu mb-2 ">{title}</h3>
    <div className="text-2xl font-bold font-ubuntu flex items-center justify-center shadow-xl h-[51px] w-full">
   
      {value ==='NaN'?'0.00'  :value } 
    </div>
  </div>
);

const ProgressBar = ({ title, value }) => (
  <div className="mb-4 mt-4 flex items-center justify-center gap-4 ">
    <div>
      <span className="text-sm font-medium whitespace-nowrap">{title}</span>
    </div>
    <div className="w-full flex items-center gap-4 bg-gray-200  h-2.5">
      <div></div>
      <div
        className="bg-[#1B3B36] h-2.5 relative -left-4 "
        style={{ width: `${value}%` }}
      ></div>
    </div>
  </div>
);

function Dashboard() {
  const { authUser } = useContext(AuthContext);
  const [dashboardData, setDashboardData] = useState([]);
  const [busineses, setBusineses] = useState([]);
  const [leaveRequests, setleaveRequests] = useState([]);
  const [payoutData, setPayoutData] = useState("");
  const [wageData, setWageData] = useState("");
  const [selectedPayoutBusiness, setSelectedPayoutBusiness] = useState("");
  const [selectedWageBusiness, setSelectedWageBusiness] = useState("");
  const [payoutFilteredData, setPayoutFilteredData] = useState([]);
  const [wageFilteredData, setWageFilteredData] = useState([]);
  const [dateRange1, setDateRange1] = useState([
    {
      startDate: new Date(),
      endDate: new Date(),
      key: "selection1",
    },
  ]);
  const [dateRange2, setDateRange2] = useState([
    {
      startDate: new Date(),
      endDate: new Date(),
      key: "selection2",
    },
  ]);
  const handleRangeChange1 = (ranges) => {
    const { selection1 } = ranges;
    setDateRange1([selection1]);
  };

  const [datePickers, setDatePickers] = useState({
    payout: false,
    wages: false,
  });
  const [selected1, setSelected1] = useState("today");
  const [selected2, setSelected2] = useState("today");
  const handleTodayClick1 = () => {
    setDatePickers({ ...datePickers, payout: false });
    setSelected1("today");
    const today = new Date();
    // setStartDate1(today);
  };

  const handleCurrentMonthClick1 = () => {
    setDatePickers({ ...datePickers, payout: false });
    setSelected1("currentMonth");
    const firstDay = new Date(
      new Date().getFullYear(),
      new Date().getMonth(),
      1
    );
    // setStartDate1(firstDay);
  };
  const handleRangeChange2 = (ranges) => {
    const { selection2 } = ranges;
    setDateRange2([selection2]);
  };
  const handleClick = (picker) => {
    setSelected1("custom");
    setDatePickers({ ...datePickers, [picker]: !datePickers[picker] });
  };
  const handleClick2 = (picker) => {
    setSelected2("custom");
    setDatePickers({ ...datePickers, [picker]: !datePickers[picker] });
  };
  const handleTodayClick2 = () => {
    setDatePickers({ ...datePickers, wages: false });
    setSelected2("today");
    const today = new Date();
    // setStartDate2(today);
  };

  const handleCurrentMonthClick2 = () => {
    setDatePickers({ ...datePickers, wages: false });
    setSelected2("currentMonth");
    const firstDay = new Date(
      new Date().getFullYear(),
      new Date().getMonth(),
      1
    );
    // setStartDate2(firstDay);
  };

  useEffect(() => {
  
    if (selectedPayoutBusiness) {
      const filtered = payoutData.find(
        (data) => data.businessName === selectedPayoutBusiness
      );
      if (filtered) {
        setPayoutFilteredData(filtered);

      } else {
        setPayoutFilteredData({
          businessName: "",
          totalSale: 0,
          totalExpense: 0,
          totalServicesServed: 0,
          teamTarget: 0,
          bonus: 0,
          teamBonus: 0,
          adminEarning: 0,
        });
      }
    }
  }, [selectedPayoutBusiness, payoutData]);

  useEffect(() => {
    const getPayoutData = async () => {
      try {
       
        if (selected1 === "custom") {
          const { data } = await getPayoutWithCustomFilter(
            authUser.user.id,
            moment(dateRange1[0].startDate).format('YYYY-MM-DD'),
            moment(dateRange1[0].endDate).format('YYYY-MM-DD')
          );


          setPayoutData(data.payouts);

          setSelectedPayoutBusiness(data?.payouts[0]?.businessName);
        } else {
          const { data } = await getPayoutWithoutCustomFilter(
            authUser.user.id,
            selected1
          );
          
          setPayoutData(data.payouts);

          setSelectedPayoutBusiness(data?.payouts[0]?.businessName);
        }
      } catch (error) { }
    };
    getPayoutData();
    
    
  }, [dateRange1, authUser, selected1]);

  useEffect(() => {


    if (selectedWageBusiness) {
      const filtered = wageData.find(
        (data) => data.businessName === selectedWageBusiness
      );
      if (filtered) {
        setWageFilteredData(filtered);
      } else {
        setWageFilteredData({
          businessName: "",
          totalSale: 0,
          totalExpense: 0,
          totalServicesServed: 0,
          teamTarget: 0,
          bonus: 0,
          teamBonus: 0,
        });
      }
    }
  }, [selectedWageBusiness, wageData]);
  const targets = wageFilteredData.tragets || [];

  useEffect(() => {
    const getWageData = async () => {
      try {
        if (selected2 === "custom") {
          const { data } = await getWagesWithCustomFilter(
            authUser.user.id,
            moment(dateRange2[0].startDate).format('YYYY-MM-DD'),
            moment(dateRange2[0].endDate).format('YYYY-MM-DD')
          );
          setWageData(data.payouts);

          setSelectedWageBusiness(data?.payouts[0]?.businessName);
        } else {
          const { data } = await getWagesWithoutCustomFilter(
            authUser.user.id,
            selected2
          );
          setWageData(data.payouts);

          setSelectedWageBusiness(data?.payouts[0]?.businessName);
        }
      } catch (error) { }
    };
    getWageData();
  }, [dateRange2, authUser, selected2]);
  //Start

  const updateRequest = (id) => {
    const data = {
      status: "Approved",
    };

    updateLeaveRequest(id, data, {}, {})
      .then((response) => {

        toast.success(response.data.message);
      })
      .catch((error) => {
        console.error("Error Updating Leave Request:", error);
      });
    getDashboarddata();
  };

  const rejectRequest = (id) => {
    const data = {
      status: "Denied",
    };

    updateLeaveRequest(id, data, {}, {})
      .then((response) => {

        toast.success(response.data.message);
      })
      .catch((error) => {
        console.error("Error Updating Leave Request:", error);
      });
    getDashboarddata();
  };
  const [filtereddashboardData, setfiltereddashboardData] = useState([])
  const getDashboarddata = () => {
    const tr = toast.loading("Data Loading");
    getDashboardData(authUser.user.id)
      .then((response) => {
        setDashboardData(response.data.target);
        setleaveRequests(response.data.leaveRequests);
        setfiltereddashboardData(response.data.target)

      })
      .catch((error) => {
        console.error("Error fetching dashboard data:", error);
        setDashboardData([]);
      })
      .finally(() => {
        toast.remove(tr);
      });
  };
  //End
  useEffect(() => {
    getDashboarddata();
  }, [authUser.user.id]);

  useEffect(() => {
    if (authUser && authUser.user && authUser.user.id) {
      getBusinesses(authUser.user.id)
        .then((response) => {
          const data = response.data;
          if (Array.isArray(data.businesses)) {
            setBusineses(data.businesses);
          } else {
            console.error("Expected array but got:", data);
            setBusineses([]);
          }
        })
        .catch((error) => {
          console.error("Error fetching businesses:", error);
          setBusineses([]);
        });
    }
  }, [authUser]);

  const fileInputRef = useRef(null);

  const [isVisible, setIsVisible] = useState(-1);

  const handleToggle = (index) => {
    setIsVisible(index === isVisible ? -1 : index);
  };

  const [formData, setFormData] = useState({
    expenseType: "",
    amount: "",
    description: "",
    name: '',
    teamId: null,
    files: [],
    business: ""
  });

  const handlefileinputRef = () => {
    fileInputRef.current.click();
  };
  const [teams, setteams] = useState([]);
  const [selectedTeamId, setSelectedTeamId] = useState(null);
  const [selectedBusiness, setSelectedBusiness] = useState(null);
  useEffect(() => {
    const getTeams = async () => {
      const { data } = await getTeamOfBusiness(selectedBusiness);
      setteams(data.teams);
    }
    getTeams()
  }, [selectedBusiness])

  const handleformChange = (e) => {
  
    const { id, value } = e.target;
    
    if (id === "amount") {
      const numericValue = parseInt(value, 10);
      setFormData((prevFormData) => ({
        ...prevFormData,
        [id]: isNaN(numericValue) ? "" : numericValue,
      }));
    } else {
      setFormData((prevFormData) => ({
        ...prevFormData,
        [id]: value,
      }));
    }
  };

  const handleFileChange = (e) => {
    if (e.target.files.length === 0) {
      setFormData({
        ...formData,
        files: [],
      });
      return;
    }
    setFormData({
      ...formData,
      files: [...e.target.files],
    });
  };

  const handleSubmit = async (e) => {
    
    e.preventDefault();
    const tr = toast.loading("Submitting.....");

    if (
      formData.files.length > 0 &&
      formData.expenseType &&
      formData.business &&
      formData.description &&
      formData.amount &&
      formData.teamId
    ) {
      const fileData = new FormData();
      fileData.append("file", formData.files[0]);

      try {
        const uploadResponse = await UploadFile(fileData);
        if (uploadResponse.data && uploadResponse.data.fileUrl) {
          const imageUrl = uploadResponse.data.fileUrl;

          const expenseData = {
            adminId: parseInt(authUser.user.id),
            businessId: parseInt(formData.business),
            teamId: parseInt(formData.teamId),
            name: formData.name,
            type: formData.expenseType,
            description: formData.description,
            amount: parseFloat(formData.amount),
            invoice: imageUrl,
          };

          const response = await AddExpense(expenseData);
          if (response.status) toast.success("Expense successfully added!");
          toast.remove(tr);
          setFormData({
            expenseType: "",
            amount: "",
            name: "",
            description: "",
            files: [],
          });
        } else {
          throw new Error("File upload failed");
          toast.remove(tr);
        }
      } catch (error) {
        toast.error(error.message);
        console.error("Error:", error);
      }
    } else {
      toast.error("Please Fill all Fields and Upload Invoice ");
      toast.remove(tr);
    }
  };

  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);








  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);


  const [loading, setLoading] = useState(true);

  const [appointments, setAppointments] = useState([]);
  const [openBusinessIndex, setOpenBusinessIndex] = useState(-1);
  const [businesses, setBusinesses] = useState([]);
  useEffect(() => {
    const fetchData = async () => {
      const { data } = await getDashboardData(authUser.user.id);

      setBusinesses(data.appointments);
      setAppointments(data.appointments.map((app) => app.appointments));
      setLoading(false);
    };

    fetchData();
  }, [authUser]);

  const handleBusinessClick = (index) => {
    setOpenBusinessIndex(index === openBusinessIndex ? -1 : index);
  };

  const handleSearch = (e) => {

    if (e.target.value == '') {
      setfiltereddashboardData(dashboardData)
    } else {
      const filtered = dashboardData.filter(data => data.businessName.toLowerCase().includes(e.target.value.toLowerCase()));
      setfiltereddashboardData(filtered)

    }
  }
  const calculateSegments = (targets) => {
  
    const colors = ["bg-[#510B79]", "bg-[#FFE45F]", "bg-[#FB8A2E]"];
    const segments = targets.slice(0, 3).map((target, index) => ({
      percentage: parseFloat(target.obtainPercent) || 0,
      color: colors[index],
    }));
    while (segments.length < 3) {
      segments.push({ percentage: 0, color: "bg-gray-200" });
    }

    return segments;
  };

  const calculateTotals = (targets) => {
    return targets.slice(0, 3).reduce(
      (totals, target) => {
        totals.percentage += parseFloat(target.percentage) || 0;
        totals.amount += parseFloat(target.amount) || 0;
        totals.bonus += parseFloat(target.bonus) || 0;
        return totals;
      },
      { percentage: 0, amount: 0, bonus: 0 }
    );
  };

  const StackedProgressBar = ({ segments }) => {
    const totalPercentage = segments.reduce(
      (total, segment) => total + segment.percentage,
      0
    );

    return (
      <div className="w-full bg-gray-200 h-[12px] overflow-hidden">
        <div className="flex h-full">
          {segments.map((segment, index) => (
            <div
              key={index}
              className={`h-full ${segment.color} transition-all duration-300`}
              style={{ width: `${segment.percentage}%` }}
            />
          ))}
        </div>
      </div>
    );
  };
  const formatTime = (dateTimeString) => {
    const options = {
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    };
    return new Date(dateTimeString).toLocaleTimeString(undefined, options);
  };
  return (
    <>
      <Helmet>
        <title>Dashboard | Admin </title>
      </Helmet>
      <div className="w-full min-h-screen py-3 px-2 bg-white-A700">
        <div className="lg:flex gap-3">
          <div className="w-full lg:max-w-[60vw] shadow p-5  bg-white-A700 ">

            <div className="py-2 h-[800px] overflow-y-auto">
              <div className="flex flex-wrap items-center justify-center md:justify-between mx-4 my-2">
                <p className="text-[20px] font-ubuntu font-semibold capitalize mb-2 text-black-900">
                  Business Target
                </p>
                <div className="flex flex-wrap items-center justify-center  gap-4">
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
                  {/* <div>
                                        <Link to={"/admin/add-customer"}>
                                            <button className="bg-[#1b3b36] text-white-A700 font-ubuntu">
                                                ADD CUSTOMER
                                            </button>
                                        </Link>
                                    </div> */}
                </div>
              </div>
              <div className="mt-10 overflow-x-auto">
                <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
                  <thead>
                    <tr className="border-b text-center text-[#6B6B6B] border-dotted border-[#D9D9D9] text-[16px] font-ubuntu font-medium h-[85px]">
                      <th className="p-3 px-0"></th>
                      {["#510B79", "#FFE45F", "#FB8A2E"].map((color, index) => (
                        <th key={index} className="p-3">
                          <span
                            style={{
                              display: "inline-block",
                              width: "10px",
                              height: "10px",
                              backgroundColor: color,
                              borderRadius: "50%",
                              marginRight: "8px",
                            }}
                          ></span>
                          Target {index + 1}
                        </th>
                      ))}
                
                      <th className="p-3 w-6">Amount</th>
                      <th className="p-3 w-6">Bonus</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filtereddashboardData.length > 0 ? filtereddashboardData.map((business, index) => {
                      const allTargets = business.targets.flatMap(
                        (b) => b.targets
                      );

                      const segments = calculateSegments(allTargets);
                      const totals = calculateTotals(allTargets);

                      return (
                        <tr
                          key={index}
                          className="border-b text-center text-[#6B6B6B] border-dotted border-[#D9D9D9] font-ubuntu h-[85px]"
                        >
                          <td className="p-3 px-0">{business.businessName}</td>
                          <td className="" colSpan="3">
                            <StackedProgressBar segments={segments} />
                          </td>
                          
                          <td className="p-3">{business?.targets[0]?.totalSale || 0.0}</td>
                          <td className="p-3">{business?.targets[0]?.bonus || 0.0}</td>
                        </tr>
                      );
                    }) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16 text-red-600">NO RECORD FOUND</td>


                      </tr>
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div className="w-full lg:max-w-[24vw] shadow bg-white-A700">
            <div className="container mx-auto p-4 rounded-md">
              <h1 className="text-xl font-semibold text-left mb-6 ">
                Add Expenses
              </h1>

              <form className="space-y-8" onSubmit={handleSubmit}>
                <div className="flex flex-col items-center">
                  <select
                    id="expenseType"
                    className="font-ubuntu border-0  focus:outline-none focus:ring-0  shadow-xl h-[51px] w-full  appearance-none bg-white cursor-pointer"
                    value={formData.expenseType}
                    onChange={handleformChange}
                    style={{ textAlignLast: "left" }}
                  >
                    <option value="" disabled>
                      Select Expense Type
                    </option>
                    <option value="fine">Fine</option>
                    <option value="reward">Reward</option>
                    <option value="advance">Advance</option>
                  </select>
                </div>
                <div className="flex flex-col items-center">
                  <select
                    id="business"
                    className="font-ubuntu border-0  focus:outline-none focus:ring-0  shadow-xl h-[51px] w-full  appearance-none bg-white cursor-pointer"
                    value={formData.business}
                    onChange={(e) => {
                      handleformChange(e)
                      setSelectedBusiness(e.target.value)
                    }
                    }
                    style={{ textAlignLast: "left" }}
                  >
                    <option value="">Select Business</option>
                    {busineses.map((business) => (
                      <option key={business.id} value={business.id}>
                        {business.businessName}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="flex  flex-col  gap-4 ">
                 
                  <select
                    className="font-ubuntu border-0 focus:outline-none focus:ring-0 shadow-xl h-[51px]"
                    value={formData.name}
                    id="name"
                    onChange={(e) => {
                      handleformChange(e)
                      const selectedIndex = e.target.selectedIndex;
                      const selectedOption = e.target.options[selectedIndex];
                      const dataInfo = selectedOption.getAttribute('data-info');
                      
                      setFormData((prevFormData) => ({
                        ...prevFormData,
                        'teamId': dataInfo,
                      }));
                   

                    }

                    }
                  >
                    <option value="" disabled selected>Select Team Member</option>
                    {teams.length > 0 ?
                      teams.map((team) => (
                        <option key={team.id} value={team.name} data-info={team.id}>
                          {team.name}
                        </option>
                      )) : <option disabled>{selectedBusiness ? "No Team Found" : "Select Business First"}</option>
                    }
                  </select>
                  {/* <input
                    type="text"
                    id="name"
                    className="font-ubuntu border-0 focus:outline-none focus:ring-0 shadow-xl h-[51px]"
                    placeholder=""
                    value={formData.name}
                    onChange={handleformChange}
                  /> */}
                </div>
                <div className="flex  flex-col  gap-4 ">
                  <label
                    htmlFor="description"
                    className="w-1/3 text-start mr-2 "
                  >
                    Amount
                  </label>
                  <input
                    type="number"
                    id="amount"
                    className="font-ubuntu border-0 focus:outline-none focus:ring-0 shadow-xl h-[51px]"
                    placeholder=""
                    value={formData.amount}
                    onChange={handleformChange}
                  />
                </div>

                <div className="font-ubuntu ">
                  <p>Upload Invoice</p>
                  <div
                    onClick={handlefileinputRef}
                    className="my-5 flex justify-center items-center cursor-pointer h-[51px]  shadow-xl "
                  >
                    <span>
                      <FiUpload />
                    </span>
                    <input
                      type="file"
                      multiple
                      ref={fileInputRef}
                      style={{ display: "none" }}
                      onChange={handleFileChange}
                    />
                  </div>
                  {formData.files &&
                    formData.files.map((file, index) => (
                      <div key={index} className="flex items-center">
                        <p>{file.name}</p>
                      </div>
                    ))}
                </div>

                <div className="flex flex-col  gap-4 ">
                  <label
                    htmlFor="description"
                    className="w-1/3 text-start mr-2 "
                  >
                    Description
                  </label>
                  <input
                    type="text"
                    id="description"
                    className="font-ubuntu border-0 focus:outline-none focus:ring-0 h-[51px] shadow-xl"
                    value={formData.description}
                    onChange={handleformChange}
                  />
                </div>

                <div className="min-w-fit flex justify-center">
                  <button
                    type="submit"
                    className="btn-primary mt-4 px-8 bg-[#1b3b36] text-white-A700"
                  >
                    ADD
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        {/* //Leave */}
        <div className="shadow-xl rounded my-8 p-4 bg-white-A700">
          <h3 className="text-xl font-ubuntu  mb-4 font-semibold">
            Leave Request
          </h3>
          <div className="mt-10 overflow-x-auto">
            <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
              <thead>
                <tr className=" text-center  text-[#6B6B6B] text-[16px] font-ubuntu font-medium h-[85px]">
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    Name
                  </th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    Business Name
                  </th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    Leave Type
                  </th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    From Date
                  </th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    To Date
                  </th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                    Reason
                  </th>
                  <th className="p-3"></th>
                  <th className="p-3"></th>
                </tr>
              </thead>
              <tbody>
                {leaveRequests.length > 0 ? leaveRequests.map((leaveRequest, index) => (
                  <tr
                    key={leaveRequest.id}
                    className="text-center text-[#6B6B6B] font-ubuntu h-[85px]"
                  >
                    <td className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                      {leaveRequest.name}
                    </td>
                    <td className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                      {leaveRequest.businessName}
                    </td>
                    <td className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                      {leaveRequest.leaveType}
                    </td>
                    <td className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                      {new Date(leaveRequest.startDate).toLocaleDateString()}
                    </td>
                    <td className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">
                      {new Date(leaveRequest.endDate).toLocaleDateString()}
                    </td>
                    <td className="p-9 flex justify-center relative border-b-[2px] border-[#D9D9D9] border-dotted">
                      <img
                        className="cursor-pointer"
                        src="/images/eye.png"
                        alt="View"
                        onClick={() => handleToggle(index)}
                      />
                      <p
                        className={`p-3 absolute z-10 top-16 w-[300px] bg-white-A700 shadow-2xl ${isVisible === index ? "" : "hidden"
                          }`}
                      >
                        {leaveRequest.reason}
                      </p>
                    </td>
                    <td className="p-3">
                      <button
                        className="bg-[#00704A] w-[91px] p-2 text-white-A700"
                        onClick={() => updateRequest(leaveRequest.id)}
                      >
                        Accept
                      </button>
                    </td>
                    <td className="p-3">
                      <button
                        className="bg-[#E73D3D] w-[91px] p-2 text-white-A700 "
                        onClick={() => rejectRequest(leaveRequest.id)}
                      >
                        Reject
                      </button>
                    </td>
                  </tr>
                )) : (<tr className="text-red-500 uppercase text-center py-16">
                  <td className="text-center py-16"></td>

                  <td className="text-center py-16"></td>
                  <td className="text-center py-16 text-red-600">NO RECORD FOUND</td>


                </tr>)}
              </tbody>
            </table>
          </div>
        </div>
        <div className="my-8 ">
          <div className="  flex rounded flex-col gap-4 lg:flex-row  justify-evenly  items-start w-full   ">
            <div className="  chart-container w-full  lg:max-w-[45vw] pb-12    p-4 bg-white-A700 ">
              <div className="flex flex-col gap-y-8">
                <div className=" shadow-lg p-4">
                  <div className="relative">
                    <div className="mt-12 relative flex flex-col gap-4 lg:flex-row items-center justify-between mb-6">
                      <div className="">
                        <p className="font-ubuntu font-semibold text-[20px]">
                          Payout
                        </p>
                      </div>
                      <div className="flex flex-col lg:flex-row items-center justify-center gap-2">
                        <button
                          onClick={handleTodayClick1}
                          className={`w-[140px] ${selected1 === "today"
                            ? "bg-[#1b3b36] text-white-A700"
                            : " border-[#1b3b36]"
                            }`}
                        >
                          Today
                        </button>
                        <button
                          onClick={handleCurrentMonthClick1}
                          className={`w-[140px] whitespace-nowrap  ${selected1 === "currentMonth"
                            ? "bg-[#1b3b36] text-white-A700"
                            : " border-[#1b3b36]"
                            }`}
                        >
                          Current Month
                        </button>
                        <button
                          className={`${selected1 === "custom"
                            ? "border-[#1b3b36] bg-[#1b3b36] text-white-A700"
                            : " border-0 border-white-A700"
                            }`}
                          onClick={() => handleClick("payout")}
                        >
                          <img
                            className="h-[20px] w-[20px]"
                            src="/images/selectdate.png"
                            alt="Select date"
                          />
                        </button>
                      </div>
                    </div>
                    <div className="absolute flex md:right-0">
                      {datePickers.payout && (
                        <DateRangePicker
                          ranges={dateRange1}
                          onChange={handleRangeChange1}
                          rangeColors={["#1b3b36"]}
                          className="z-10"
                        />
                      )}
                    </div>
                  </div>
                  <div className="flex flex-col">
                    <select
                      className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                      value={selectedPayoutBusiness}
                      onChange={(e) => {
                        setSelectedPayoutBusiness(e.target.value)
                      }
                      }
                    >
                      {/* <option value="">Select Business</option> */}
                      {busineses.map((business) => (
                        <option key={business.id} value={business.businessName}>
                          {business.businessName}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div className="w-full lg:max-w-[40vw]">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-11">
                   
                      <Card
                        title="Total Service Served"
                        value={Number(
                          payoutFilteredData.totalServicesServed
                        ).toFixed(2) }
                      />
                      <Card
                        title="Total Sales"
                        value={Number(payoutFilteredData.totalSale).toFixed(2)}
                      />
                      <Card
                        title="Team Target "
                        value={Number(payoutFilteredData.teamTarget).toFixed(2)}
                      />
                      <Card
                        title="Bonus"
                        value={Number(payoutFilteredData.bonus).toFixed(2)}
                      />
                      <Card
                        title="Team Bonus"
                        value={Number(payoutFilteredData.teamBonus).toFixed(2)}
                      />
                      <Card
                        title="Total Expenses"
                        value={Number(payoutFilteredData.totalExpense).toFixed(
                          2
                        )}
                      />
                    </div>
                    <div className="mt-4">
                      <Card
                        title="Total Earning (Admin)"
                        value={Number(payoutFilteredData.adminEarning).toFixed(
                          2
                        )}
                      />
                    </div>
                  </div>
                </div>

                <div className=" bg-white-A700 mx-auto p-4 chart-container w-full  lg:max-w-[45vw] py-12 shadow-lg ">
                  <div className="relative">
                    <div className="mt-4 flex flex-col gap-4 lg:flex-row items-center justify-between mb-6">
                      <div className="">
                        <p className="font-ubuntu text-[20px] font-semibold">
                          Wages
                        </p>
                      </div>
                      <div className="flex flex-col lg:flex-row items-center justify-center gap-2">
                        <button
                          onClick={handleTodayClick2}
                          className={`w-[140px] ${selected2 === "today"
                            ? "bg-[#1b3b36] text-white-A700"
                            : " border-[#1b3b36]"
                            }`}
                        >
                          Today
                        </button>
                        <button
                          onClick={handleCurrentMonthClick2}
                          className={`w-[140px] whitespace-nowrap  ${selected2 === "currentMonth"
                            ? "bg-[#1b3b36] text-white-A700"
                            : " border-[#1b3b36]"
                            }`}
                        >
                          Current Month
                        </button>
                        <button
                          className={`${selected2 === "custom"
                            ? "border-[#1b3b36] bg-[#1b3b36] text-white-A700"
                            : " border-0 border-white-A700"
                            }`}
                          onClick={() => handleClick2("wages")}
                        >
                          <img
                            className="h-[20px] w-[20px]"
                            src="/images/selectdate.png"
                            alt="Select date"
                          />
                        </button>
                      </div>
                    </div>
                    <div className="absolute flex md:right-0">
                      {datePickers.wages && (
                        <DateRangePicker
                          ranges={dateRange2}
                          onChange={handleRangeChange2}
                          rangeColors={["#1b3b36"]}
                          className="z-10"
                        />
                      )}
                    </div>
                  </div>
                  <div className="flex flex-col">
                    <select
                      className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                      value={selectedWageBusiness}
                      onChange={(e) => setSelectedWageBusiness(e.target.value)}
                    >
                      {/* <option value="">Select Business</option> */}
                      {busineses.map((business) => (
                        <option key={business.id} value={business.businessName}>
                          {business.businessName}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div className="container bg-white-A700 mx-auto flex flex-col   justify-between">
                    <div className="w-full lg:max-w-[40vw]">
                      <div className="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-11">
                        <Card
                          title="Total Sales"
                          value={Number(wageFilteredData.totalSale).toFixed(2)}
                        />
                        <Card
                          title="Bonus"
                          value={Number(wageFilteredData.bonus).toFixed(2)}
                        />
                        <Card
                          title="Team Bonus"
                          value={Number(wageFilteredData.teamBonus).toFixed(2)}
                        />

                        <Card
                          title="Salary Generated"
                          value={Number(
                            wageFilteredData.salaryGenerated
                          ).toFixed(2)}
                        />

                        <Card
                          title="Fine"
                          value={Number(wageFilteredData.fine).toFixed(2)}
                        />
                        <Card
                          title="Rewards"
                          value={Number(wageFilteredData.reward).toFixed(2)}
                        />
                      </div>
                    </div>

                    {/* <div className="hidden lg:block lg:border-r-[1px] lg:border-[#BFBFBF] lg:h-[450px]"></div> */}

                    <div className="w-full lg:max-w-[40vw]">
                      <div className="flex flex-col justify-between ">
                        {targets.length > 0 ? (
                          targets
                            .slice(0, 3)
                            .map((target, index) => (
                              <ProgressBar
                                key={index}
                                title={target.name}
                                value={target.percentageComplete}
                              />
                            ))
                        ) : (
                          <div className="text-center py-4">NO TARGETS</div>
                        )}
                        <div className="mt-4">
                          <Card
                            title="Total Target Achived"
                            value={wageFilteredData.totalTargetAcre}
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div className="chart-container w-full rounded lg:max-w-[45vw] p-4  bg-white-A700 min-h-[500px]">
              <div className="p-4 shadow-lg min-h-[500px]">
                <div className="flex flex-col lg:flex-row items-center justify-between mb-6">
                  <p className="font-ubuntu text-[20px] mb-6 font-semibold">
                    Appointments
                  </p>
                </div>

                <div className="flex flex-col gap-4">
                {businesses.length>0 ?

                  businesses.map((business, index) => (
                    <div key={index}>
                      <div
                        onClick={() => handleBusinessClick(index)}
                        className="cursor-pointer flex items-center justify-between mb-8"
                      >
                        <p className="font-ubuntu text-[20px] font-[400] leading-[22.98px]">{` ${business.businessName}`}</p>
                        <img
                          src="/images/left-arrow.png"
                          alt=""
                          className={`h-[9px] ${openBusinessIndex === index
                            ? "rotate-90 transition-transform"
                            : ""
                            }`}
                        />
                      </div>
                      {openBusinessIndex === index && (
                        <table className="min-w-full bg-white mt-2 text-[#575757]">
                          <thead>
                            <tr>
                              <th className="py-2">Customer's Name</th>
                              <th className="py-2">Service</th>
                              <th className="py-2">Payment Status</th>
                            </tr>
                          </thead>
                          <tbody>
                            {appointments[index].length > 0 ? appointments[index].map((appointment, id) => (
                              <tr
                                key={id}
                                className="border-dotted border-b-[2px] text-center"
                              >
                                <td className="py-4 px-4">
                                  {/* {appointment.name} */}
                                  Admin
                                  <br />
                                  {formatTime(appointment.createdAt)}
                                </td>
                                <td className="py-4 px-4">
                                  {appointment.services.length > 0 && (
                                    <div>
                                      {appointment.services[0].serviceName}
                                    </div>
                                  )}
                                </td>
                                <td className="py-4 px-4 ">
                                  <span className="bg-[#1b3b36]  text-white-A700 p-2 inline-block w-20 text-center ">
                                    {appointment.status === "completed"
                                      ? "Paid"
                                      : "Pending"}
                                  </span>
                                </td>
                              </tr>
                            )) : (<tr className="text-red-500 uppercase text-center py-16">
                              <td className="text-center py-16"></td>


                              <td className="text-center py-16 text-red-600">NO RECORD FOUND</td>


                            </tr>)}
                          </tbody>
                        </table>
                      )}
                    </div>
                  )):<h4 className="text-center text-red-600">No Businss, No Appointment Found </h4> }
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}

export default Dashboard;
