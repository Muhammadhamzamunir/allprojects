import { Pie } from "react-chartjs-2";
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";
// import { useEffect, useState } from "react";
import axios from "axios";
import "../../../assets/css/profile.css";
import { Link } from "react-router-dom";
import { Helmet } from "react-helmet";
import { Header } from "../../../components";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { getTeamSalary } from "../../../apis";
import { useState, useEffect } from "react";
import AttendenceTable from "../../../components/Attendence Table/AttendenceTable";
import { useNavigate } from "react-router-dom";
ChartJS.register(ArcElement, Tooltip, Legend);

const monthMap = [
    { name: "January", value: 0 },
    { name: "February", value: 1 },
    { name: "March", value: 2 },
    { name: "April", value: 3 },
    { name: "May", value: 4 },
    { name: "June", value: 5 },
    { name: "July", value: 6 },
    { name: "August", value: 7 },
    { name: "September", value: 8 },
    { name: "October", value: 9 },
    { name: "November", value: 10 },
    { name: "December", value: 11 },
];

// Function to generate an array of years from startYear to endYear
const generateYears = (startYear, endYear) => {
    const years = [];
    for (let year = startYear; year <= endYear; year++) {
        years.push(year);
    }
    return years;
};

const ProfileView = () => {
    const navigate = useNavigate();
    const [Profiledata, setProfileData] = useState(
        {
            "totalBusiness": "0.00",
            "bonus": "0.00",
            "teamBonus": "0.00",
            "fine": "0.00",
            "advance": "0.00",
            "reward": "0.00",
            "expense": "00.00",
            "totalTargetAcr": "0.00",
            "totalServiceServed": 0,
            "totalAmout": "0.00",
            "chart": {
                "finePercentage": "0.00",
                "bonusPercentage": "0.00",
                "rewardPercentage": "0.00",
                "advancePercentage": "0.00",
                "expensePercentage": "00.00",
                "teamBonusPercentage": "0.00"
            },
            "targets": [
                {
                    "name": " ",
                    "percentageComplete": "0"
                },
                
            ],
            "totalTargetAcre": 0,
            "slip": "",
        })
    const { authUser } = useContext(AuthContext);
    useEffect(() => {
        if (!authUser.auth) {
            navigate('/auth/login')
        }

    }, [])
    const [month, setMonth] = useState(new Date().getMonth());
    const [year, setYear] = useState(new Date().getFullYear());
    const [attendanceData, setAttendanceData] = useState([]);
    const [leaveType, setLeaveType] = useState("");
    const [fromDate, setFromDate] = useState("");
    const [toDate, setToDate] = useState("");
    const [reason, setReason] = useState("");
    const [formattedDates, setFormattedDates] = useState([]);
    const [pieChartData, setPieChartData] = useState([0, 0, 0, 0, 0, 0])
    useEffect(() => {
        const fetchData = async () => {
            try {
                console.log(authUser);
                const { data } = await getTeamSalary(authUser.user.id, month + 1, year);

                setProfileData(data.salary);
                const chartData = Object.values(data.salary.chart).map(val => parseFloat(val));
                setPieChartData(chartData);

            } catch (error) {
                setProfileData({
                    "totalBusiness": "0.00",
                    "bonus": "0.00",
                    "teamBonus": "0.00",
                    "fine": "0.00",
                    "advance": "0.00",
                    "reward": "0.00",
                    "expense": "0.00",
                    "totalTargetAcr": "0.00",
                    "totalServiceServed": 0,
                    "totalAmout": "0.00",
                    "chart": {
                        "finePercentage": "0.00",
                        "bonusPercentage": "0.00",
                        "rewardPercentage": "0.00",
                        "advancePercentage": "0.00",
                        "expensePercentage": "00.00",
                        "teamBonusPercentage": "0.00"
                    },
                    "targets": [
                        {
                            "name": " ",
                            "percentageComplete": "0"
                        },
                        
                    ],
                    "totalTargetAcre": 0,
                    "slip": "",
                })
                setPieChartData([0, 0, 0, 0, 0, 0])
                console.error("Error fetching data", error);
            }
        };

        fetchData();
    }, [authUser, year, month]);

   

    const handleDownload = (file) => {
        const link = document.createElement("a");
        link.href = file;
        link.download = file.split("/").pop();
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    const data = {
        labels: ["Fine", "Bonus", "Reward", "Advance ", "Expense", "Team Bonus"],
        datasets: [
            {
                data: pieChartData,
                backgroundColor: [
                    "#D02760",
                    "#034732",
                    "#BFFF00",
                    "#FAAE2B",
                    "#D6A2E8",
                    "#0096FF",
                ],
                hoverOffset: 4,
            },
        ],
    };

    const legendItems = [
        { color: "#034732", label: "Bonus" },
        { color: "#0096FF", label: "Team Bonus" },
        { color: "#D02760", label: "Fine" },
        { color: "#FAAE2B", label: "Advance" },
        { color: "#BFFF00", label: "Reward" },
        { color: "#D6A2E8", label: "Expense" },
    ];

    const options = {
        responsive: true,
        plugins: {
            legend: {
                display: false,
                position: "top",
            },
            // title: {
            //   display: false,
            //   text: "Chart.js Bar Chart",
            // },
            // datalabels: {
            //   display: false,
            //   anchor: "end",
            //   align: "end",
            //   formatter: (value) => value.toLocaleString(),
            //   color: "#000000",
            //   font: {
            //     weight: "bold",
            //   },
            // },
        },
        responsive: true,
    };

    // useEffect(() => {
    //     if (year && month >= 0 && month <= 11) {
    //         const dates = [];
    //         const firstDayOfMonth = new Date(year, month, 1);
    //         const lastDayOfMonth = new Date(year, month + 1, 0);

    //         for (let day = 1; day <= lastDayOfMonth.getDate(); day++) {
    //             const date = new Date(year, month, day);
    //             dates.push({
    //                 date: day.toString(),
    //                 dayOfWeek: date.toLocaleDateString("en-US", {
    //                     weekday: "long",
    //                 }),
    //             });
    //         }

    //         setFormattedDates(dates);
    //     }
    // }, [month, year]);

    const selectedMonthName =
        monthMap.find((m) => m.value === month)?.name || "";

    const currentYear = new Date().getFullYear();
    const startYear = currentYear - 35;
    const endYear = currentYear;
    const years = generateYears(startYear, endYear);

    return (
        <>
            <Helmet>
                <title>Profile | Team </title>
            </Helmet>
            <Header />
            <div className="w-[100vw] mx-auto p-5 min-h-screen bg-[#efefef]">
                <div className="w-full mx-auto max-w-[90vw] bg-[#1b3b36] min-h-[250px] -z-10"></div>
                <div className="flex flex-col max-w-[80vw] mx-auto justify-between  mt-[-200px] md:mt-[-150px] z-10 px-5 bg-white-A700 shadow-lg my-4">
                    <div className=" flex items-center w-full justify-between">
                        <div className="flex  gap-4 my-10 px-5">
                            <span>
                                <Link to={"/team/dashboard"}>
                                    <img
                                        src="/images/back_arrow.png"
                                        alt="back"
                                    />
                                </Link>
                            </span>
                            <span>View Profile</span>
                        </div>
                        <div className="lg:mx-16">
                            <Link to={"/team/view-profile/edit-profile"}>
                                <img src="/images/edit.png" alt="edit" />
                            </Link>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-start gap-6 w-full justify-between lg:mx-8">
                        <div className="flex flex-wrap items-center gap-6">
                            <div className="mr-[3rem]">
                                <img src={`https://tattoo.shellcode.cloud${authUser.user.avatar}`} alt="" className="w-44 rounded-full aspect-square" />
                            </div>
                            <div className="space-y-3 font-ubuntu uppercase">
                                <p className="">Hair Expert</p>
                                <p className="text-[20px] font-medium">
                                    {authUser.user.name}
                                </p>
                                <p>{authUser.user.designation}</p>
                            </div>
                        </div>
                        <div className="lg:mx-8 text-[#575757]">
                            <p>Enrollment Date : {authUser.user?.createdAt?.split('T')[0]}</p>
                        </div>
                    </div>

                    <div className="Details flex flex-col my-8 lg:mx-8 ">
                        <div className="font-ubuntu font-medium text-[18px] uppercase mb-4">
                            <p>Personal Details</p>
                        </div>

                        <div className="space-y-4">
                            <div className="flex flex-wrap font-ubuntu lg:gap-12 gap-y-2 gap-x-2 ">
                                <p className="lg:min-w-[130px] text-[#575757]">
                                    Contact Number
                                </p>
                                <p>{authUser.user.phone}</p>
                            </div>
                            <div className="flex flex-wrap font-ubuntu   lg:gap-12  gap-y-2 gap-x-2">
                                <p className="lg:min-w-[130px] text-[#575757]">
                                    Email Address
                                </p>
                                <p>{authUser.user.email}</p>
                            </div>
                            <div className="flex flex-wrap font-ubuntu  lg:gap-12 gap-y-2 gap-x-2 ">
                                <p className=" lg:min-w-[130px] text-[#575757]">
                                    Home Address
                                </p>
                                <p>
                                    {authUser.user.address}
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* <div className="service mt-6 lg:mx-8">
                        <div className="font-ubuntu">
                            <p className="text-[18px] font-ubuntu font-medium">
                                SERVICES
                            </p>
                        </div>
                        <div className="font-ubuntu my-10 grid grid-cols-1  lg:grid-cols-2 gap-5">
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu  border-0 w-full mx-2">
                                    {" "}
                                    HAIR CUT
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu border-0 w-full mx-2 ">
                                    {" "}
                                    HAIR SPA
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu  border-0 w-full mx-2 ">
                                    {" "}
                                    HAIR CUT
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl  flex justify-start items-center">
                                <span className=" font-ubuntu start border-0 w-full mx-2 ">
                                    {" "}
                                    HAIR SPA
                                </span>
                            </div>
                        </div>
                    </div> */}

                    <div className="salary mt-6 lg:mx-8">
                        <div className="font-ubuntu">
                            <p className="text-[18px] font-ubuntu font-medium">
                                Salary & Advance{" "}
                            </p>
                        </div>
                        <div className="font-ubuntu my-10 grid grid-cols-1 lg:grid-cols-2 gap-5">
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu  border-0 w-full mx-2">
                                    {" "}
                                    Salary : {authUser.user.basicSalary}
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu border-0 w-full mx-2 ">
                                    {" "}
                                    Advance : {authUser.user.advance} /-
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="bank-details mt-6 lg:mx-8">
                        <div className="font-ubuntu">
                            <p className="text-[18px] font-ubuntu font-medium">
                                BANK ACCOUNT DETAILS
                            </p>
                        </div>
                        <div className="font-ubuntu my-10 grid grid-cols-1  lg:grid-cols-2 gap-5">
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu  border-0 w-full mx-2">
                                    {" "}
                                    {authUser.user.bankDetails?.accountNumber}
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu border-0 w-full mx-2 ">
                                    {" "}
                                    {authUser.user.bankDetails?.ifsc}
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                <span className=" font-ubuntu  border-0 w-full mx-2 ">
                                    {" "}
                                    {authUser.user.bankDetails?.branch}
                                </span>
                            </div>
                            <div className=" h-[45px] shadow-xl  flex justify-start items-center">
                                <span className=" font-ubuntu start border-0 w-full mx-2 ">
                                    {" "}
                                    {authUser.user.bankDetails?.upi}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white shadow rounded-lg p-4">
                        <div className="flex flex-wrap items-center justify-between lg:mx-8">
                            <h3 className="text-lg font-medium">Performance</h3>
                            <div className="flex justify-between items-center mt-2">
                                <div className="space-y-2">
                                    <select className="border rounded p-1 pr-10 pl-2" onChange={(e) =>
                                        setMonth(
                                            parseInt(e.target.value)
                                        )
                                    }>
                                        <option value="">Month</option>
                                        {monthMap.map((month, index) => (
                                            <option
                                                key={index}
                                                value={month.value}
                                            >
                                                {month.name}
                                            </option>
                                        ))}
                                    </select>

                                    <select onChange={(e) =>
                                        setYear(
                                            parseInt(e.target.value)
                                        )
                                    } className="border rounded p-1 pr-10 pl-2 ml-2" >
                                        <option value="">Year</option>
                                        {years.map((year, index) => (
                                            <option key={index} value={year}>
                                                {year}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div className="overflow-auto my-4">
                            <table className="min-w-full bg-white border border-solid border-gray-400 p-5">
                                <thead>
                                    <tr className="text-center border border-solid border-gray-400">
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Total Business
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Bonus
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Team Bonus
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Fine
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Advance
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Reward
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Expense
                                        </th>
                                        <th className="py-4 px-4 border border-solid border-gray-400">
                                            Total Amount
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="p-4">
                                    <tr className="text-center border border-solid border-gray-400">
                                        <td className="py-4 px-4 border border-solid border-gray-400">
                                            {Profiledata?.totalBusiness}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.bonus}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.teamBonus}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.fine}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.advance}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.reward}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.expense}
                                        </td>
                                        <td className="py-8 px-4 border border-solid border-gray-400">
                                            {Profiledata?.totalAmout}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div className="my-6 flex flex-wrap  items-center justify-between lg:gap-10 w-full">
                        <div className="w-full lg:max-w-[30vw]  p-5 ">
                            <h3 className="text-lg font-medium mb-4">Target</h3>
                            <div className="flex flex-col justify-evenly ">

                                {Profiledata.targets.map((target) => (
                                    <ProgressBar
                                        title={target.name}
                                        description=" "
                                        value={target.percentageComplete}
                                    />
                                ))}
                            </div>
                            <div className="flex my-6 justify-between mx-6 capitalize font-ubuntu ">
                                <p>total target achieved</p>
                                <p className="font-bold">{Profiledata?.totalTargetAcre}</p>
                            </div>
                            <div className="border-b-[1px]  border-gray-300"></div>
                        </div>

                        <div className="w-full lg:max-w-[35vw]  p-5">
                            <div className="flex flex-wrap justify-between items-center">
                                <div className="mt-8">
                                    {legendItems.map((item) => (
                                        <div
                                            key={item.label}
                                            className="flex items-center mb-4"
                                        >
                                            <div
                                                className="w-4 h-4 rounded-full"
                                                style={{
                                                    backgroundColor: item.color,
                                                }}
                                            ></div>
                                            <span className="ml-2">
                                                {item.label}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                                <div className="w-1/2">
                                    <Pie
                                        data={data}
                                        className="]"
                                        options={options}
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div className=" flex flex-wrap  justify-center lg:justify-between lg:mx-10 items-center w-full lg:max-w-[30vw] font-ubuntu capitalize gap-y-4">
                        <div className="flex flex-col items-center gap-2 lg:gap-4">
                            <p>total service served</p>
                            <p className="font-ubuntu font-bold text-[20px]">
                                {Profiledata?.totalServiceServed}
                            </p>
                        </div>
                        <div className="flex flex-col items-center gap-2 lg:gap-4">
                            <p>total payment generated</p>
                            <p className="font-ubuntu font-bold text-[20px]">
                                {Profiledata?.totalAmout} /-
                            </p>
                        </div>
                    </div>

                    <div className="my-10 lg:p-5">
                        <div className="lg:p-6">
                            <div>
                                <p className="font-ubuntu font-medium uppercase">
                                    Salary
                                </p>
                            </div>

                            <div className="my-4 flex flex-wrap space-y-2 justify-between">
                                <div>
                                    <p className="font-ubuntu">
                                        {new Date(new Date().setMonth(month)).toLocaleDateString('en-US', { month: 'long' })} {year} Salary Slip
                                    </p>

                                </div>
                                <div className="flex items-center flex-wrap gap-3">
                                    <select
                                        value={month}
                                        type="number"
                                        onChange={(e) =>
                                            setMonth(
                                                parseInt(e.target.value, 10)
                                            )
                                        }
                                        className="border rounded p-1 pr-10 pl-2"
                                    >
                                        <option value="">Month</option>
                                        {monthMap.map((month, index) => (
                                            <option
                                                key={index}
                                                value={month.value}
                                            >
                                                {month.name}
                                            </option>
                                        ))}
                                    </select>

                                    <select
                                        value={year}
                                        onChange={(e) =>
                                            setYear(parseInt(e.target.value))
                                        }
                                        className="border rounded p-1 pr-10 pl-2"
                                    >
                                        <option value="">Year</option>
                                        {years.map((year, index) => (
                                            <option key={index} value={year}>
                                                {year}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div className="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-10">

                                {Profiledata.slip !== '' ?
                                    <div

                                        className="flex items-center justify-between p-4 border rounded"
                                    >
                                        <div className="flex items-center">
                                            <img
                                                src="/images/pdflogo.png"
                                                alt="PDF Icon"
                                                className="w-8 h-8 mr-4"
                                            />
                                            <span> {new Date(new Date().setMonth(month)).toLocaleDateString('en-US', { month: 'long' })} {year} Salary SLip</span>
                                        </div>
                                        <a href={`https://tattoo.shellcode.cloud${Profiledata.slip}`} download={true} target="_blank"
                                            rel="noopener noreferrer" className="cursor-pointer">
                                            <button

                                            // className="p-2 bg-blue-500 text-white rounded"
                                            >
                                                <img
                                                    src="/images/downloadlogo.png"
                                                    alt=""
                                                />
                                            </button></a>
                                    </div> : (
                                        <p className="text-red-700">No Slary Slip for {new Date(new Date().setMonth(month)).toLocaleDateString('en-US', { month: 'long' })} {year} </p>
                                    )

                                }

                            </div>
                        </div>
                    </div>
                    <AttendenceTable />
                    {/* <div className=" md:px-6">
                        <div className="bg-white-A700 min-h-screen  ">
                            <div className="py-2">
                                <h2 className="text-[20px] font-medium font-ubuntu mb-4">
                                    Attendance
                                </h2>
                                <div className="flex flex-wrap space-y-4 justify-between items-center mb-4 p-5">
                                    <div className="grid grid-cols-1 lg:grid-cols-2 items-center justify-center lg:gap-x-16 lg:gap-y-4   gap-y-2 md:px-4">
                                        <div className="flex items-center">
                                            <span className="w-3 h-3 bg-gray-500 rounded-full inline-block mr-2"></span>
                                            <span>Total Working Days</span>
                                        </div>
                                        <div className="flex items-center">
                                            <span className="w-3 h-3 bg-blue-500 rounded-full inline-block mr-2"></span>
                                            <span>Earned Leave - EL</span>
                                        </div>
                                        <div className="flex items-center">
                                            <span className="w-3 h-3 bg-green-500 rounded-full inline-block mr-2"></span>
                                            <span>Paid Leave - PL</span>
                                        </div>
                                        <div className="flex items-center">
                                            <span className="w-3 h-3 bg-red-500 rounded-full inline-block mr-2"></span>
                                            <span>Sick Leave - SL</span>
                                        </div>
                                    </div>
                                    <div className="flex space-x-2">
                                        <select
                                            value={month}
                                            type="number"
                                            onChange={(e) =>
                                                setMonth(
                                                    parseInt(e.target.value, 10)
                                                )
                                            }
                                            placeholder="Enter month (0-11)"
                                            className="border rounded p-1 pr-10 pl-2"
                                        >
                                            <option value="">Month</option>
                                            {monthMap.map((month, index) => (
                                                <option
                                                    key={index}
                                                    value={month.value}
                                                >
                                                    {month.name}
                                                </option>
                                            ))}
                                        </select>
                                        <select
                                            value={year}
                                            onChange={(e) =>
                                                setYear(
                                                    parseInt(e.target.value)
                                                )
                                            }
                                            className="border rounded p-1 pr-10 pl-2"
                                        >
                                            <option value="">Year</option>
                                            {years.map((year, index) => (
                                                <option
                                                    key={index}
                                                    value={year}
                                                >
                                                    {year}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <div className="lg:mx-4 h-[45px] flex items-center bg-[#1b3b36] text-white-A700">
                                        <p className="min-w-full    text-center">
                                            {selectedMonthName} {year}
                                        </p>
                                    </div>
                                    <div className="border rounded lg:px-4 mb-4 overflow-auto">
                                        <table className="min-w-full text-center border-t-0 border-[2px]  border-collapse border-gray-300">
                                            <tbody>
                                                <tr className="h-16 border">
                                                    <td className="border border-b-2 border-gray-300">
                                                        Date
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <th
                                                                key={index}
                                                                className="border  border-b-2 border-gray-300"
                                                            >
                                                                <div className="font-ubuntu text-[#6B6B6B]">
                                                                    {data.date}
                                                                </div>
                                                            </th>
                                                        )
                                                    )}
                                                    <th
                                                        className=" h-16 border border-gray-300 "
                                                        rowSpan="2"
                                                    >
                                                        PD
                                                    </th>
                                                    <th
                                                        className=" h-16 border border-gray-300  "
                                                        rowSpan="2"
                                                    >
                                                        PL
                                                    </th>
                                                    <th
                                                        className="h-16 border border-gray-300  "
                                                        rowSpan="2"
                                                    >
                                                        EL
                                                    </th>
                                                    <th
                                                        className="h-16 border-r-0  border border-gray-300  "
                                                        rowSpan="2"
                                                    >
                                                        SL
                                                    </th>
                                                </tr>
                                                <tr className="h-16  border-b-2 border-gray-300">
                                                    <td className=" border-b-2 border-gray-300">
                                                        Day
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <th
                                                                key={index}
                                                                className="border border-b-2 border-gray-300"
                                                            >
                                                                <div className="font-ubuntu text-[#6B6B6B]">
                                                                    {data.dayOfWeek.slice(
                                                                        0,
                                                                        1
                                                                    )}
                                                                </div>
                                                            </th>
                                                        )
                                                    )}
                                                </tr>
                                                <tr className="h-16 border border-gray-300">
                                                    <td className="border-b-2 border-gray-300">
                                                        Present <br /> Day
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <td
                                                                key={index}
                                                                className="border border-b-2  border-gray-300"
                                                            >
                                                                {index % 2 === 0
                                                                    ? "P"
                                                                    : "-"}
                                                            </td>
                                                        )
                                                    )}
                                                    <td className="border border-b-2 border-gray-300">
                                                        15{" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className=" border-r-0 border-b-2 border-gray-300"></td>
                                                </tr>
                                                <tr className="h-16 border border-b-2 border-gray-300">
                                                    <td className="border border-gray-300">
                                                        Paid <br /> Leave
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <td
                                                                key={index}
                                                                className={`border border-b-2 border-gray-300 ${index %
                                                                    4 ===
                                                                    0 &&
                                                                    "text-green-500"
                                                                    }`}
                                                            >
                                                                {index % 4 === 0
                                                                    ? "PL"
                                                                    : "-"}
                                                            </td>
                                                        )
                                                    )}
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className=" border-r-0 border-b-2 border-gray-300"></td>
                                                </tr>
                                                <tr className="h-16 border border-b-2 border-gray-300">
                                                    <td className="border border-gray-300">
                                                        Earned <br />
                                                        Leave
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <td
                                                                key={index}
                                                                className={`border border-b-2 border-gray-300 ${index %
                                                                    7 ===
                                                                    0 &&
                                                                    "text-blue-500"
                                                                    }`}
                                                            >
                                                                {index % 7 === 0
                                                                    ? "EL"
                                                                    : "-"}
                                                            </td>
                                                        )
                                                    )}
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className=" border-r-0 border-b-2 border-gray-300"></td>
                                                </tr>
                                                <tr className="h-16 border border-b-2 border-gray-300">
                                                    <td className="border border-gray-300">
                                                        Sick <br /> Leave
                                                    </td>
                                                    {formattedDates.map(
                                                        (data, index) => (
                                                            <td
                                                                key={index}
                                                                className={`border border-gray-300 ${index %
                                                                    5 ===
                                                                    0 &&
                                                                    "text-red-500"
                                                                    }`}
                                                            >
                                                                {index % 5 === 0
                                                                    ? "SL"
                                                                    : "-"}
                                                            </td>
                                                        )
                                                    )}
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className="border border-b-2 border-gray-300">
                                                        {" "}
                                                    </td>
                                                    <td className=" border-r-0 border-b-2 border-gray-300"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div className="grid grid-cols-1  lg:grid-cols-4 gap-4 my-4">
                                    <div className="p-4 shadow-xl rounded text-center">
                                        <span>Working Days</span>

                                        <span className="block text-lg font-bold">
                                            {attendanceData.workingDays || 0}
                                        </span>
                                    </div>
                                    <div className="p-4 shadow-xl rounded text-center">
                                        <span className="w-3 h-3 bg-green-500 rounded-full inline-block mr-2"></span>
                                        <span>Paid Leave</span>

                                        <span className="block text-lg font-bold">
                                            {attendanceData.paidLeave || 0}
                                        </span>
                                    </div>
                                    <div className="p-4 shadow-xl rounded text-center">
                                        <span className="w-3 h-3 bg-blue-500 rounded-full inline-block mr-2"></span>
                                        <span>Earned Leave</span>

                                        <span className="block text-lg font-bold">
                                            {attendanceData.earnedLeave || 0}
                                        </span>
                                    </div>
                                    <div className="p-4 shadow-xl rounded text-center">
                                        <span className="w-3 h-3 bg-red-500 rounded-full inline-block mr-2"></span>
                                        <span>Sick Leave</span>

                                        <span className="block text-lg font-bold">
                                            {attendanceData.sickLeave || 0}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> */}
                </div>
            </div>
        </>
    );
};
export default ProfileView;

const Card = ({ title, value }) => (
    <div className="border rounded-lg p-4 flex flex-col items-center justify-center">
        <h3 className="text-lg font-medium mb-2">{title}</h3>
        <div className="text-2xl font-bold">{value}</div>
    </div>
);
const ProgressBar = ({ title, description, value }) => (
    <div className="mb-4 mt-4 flex  items-center">
        <div className="w-full flex  justify-center items-start gap-4  lg:gap-10 ">
            <span className="text-[16px] font-ubuntu font-medium text-nowrap">
                {title}
            </span>

            <div className="flex flex-col w-full items-start justify-start">
                <div className="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                    <div
                        className="bg-[#1B3B36] h-full rounded-full"
                        style={{ width: `${value}%` }}
                    ></div>
                </div>
                <span className="text-sm mt-1">{description}</span>
            </div>
        </div>
    </div>
);
