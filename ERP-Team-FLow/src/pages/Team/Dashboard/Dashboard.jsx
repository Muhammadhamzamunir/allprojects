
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
import { Pie } from "react-chartjs-2";
import { Link } from "react-router-dom";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import { UploadFile, AddExpense } from "../../../apis";
import toast from "react-hot-toast";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { getAppointment, getPayout, getWages } from "../../../apis";
import { PageLoader } from "../../../components";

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
            backgroundColor: [
                "rgba(255, 99, 132, 0.2)",
                "rgba(54, 162, 235, 0.2)",
            ],
            borderWidth: 1,
        },
    ],
};

const Card = ({ title, value }) => (
    <div className=" rounded-lg p-4 flex flex-col items-center justify-center">
        <h3 className="text-lg font-normal font-ubuntu mb-2 ">{title}</h3>
        <div className="text-2xl font-bold font-ubuntu flex items-center justify-center shadow-xl h-[51px] w-full">
            {value}
        </div>
    </div>
);

const ProgressBar = ({ title, description, value }) => (
    <div className="mb-4 mt-4 flex items-center justify-center gap-4 ">
        <div>
            <span className="text-sm font-medium whitespace-nowrap">{title}</span>
        </div>
        <div className="w-full flex items-center gap-4 bg-gray-200  h-2.5">

            <div>

            </div>
            <div
                className="bg-[#1B3B36] h-2.5 relative -left-4 "
                style={{ width: `${value}%` }}
            ></div>
        </div>

    </div>
);

function Dashboard() {
    const { authUser } = useContext(AuthContext);
    const fileInputRef = useRef(null);
    const [selected1, setSelected1] = useState("today");
    const [selected2, setSelected2] = useState("today");
    const [startDate1, setStartDate1] = useState(null);
    const [startDate2, setStartDate2] = useState(null);
    const [datePickers, setDatePickers] = useState({
        earnings: false,
        wages: false,
    });

    const [formData, setFormData] = useState({
        expenseType: "",
        amount: "",
        description: "",
        files: [],
    });
    const [payout, setPayout] = useState({
        "totalSale": "0.00",
        "bonus": "0.00",
        "teamBonus": "0.00",
        "totalExpense": "0.00",
        "totalClients": 0,
        "totalWorkingHours": 0
    })
    const [wageData, setWageData] = useState({
        basicSalary: 0,
        reward: 0,
        fine: 0,
        totalTargetArc: 0,
        totalPaymentGenerated: 0,
    });
    const handlefileinputRef = () => {
        fileInputRef.current.click();
    };



    const handleformChange = (e) => {
        const { id, value } = e.target;
        console.log(value);
        if (id === "amount") {
            const numericValue = parseFloat(value, 10);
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
        const tr = toast.loading("Submitting.....")
        if (formData.files.length > 0 && formData.expenseType && formData.description && formData.amount) {
            const fileData = new FormData();
            fileData.append('file', formData.files[0]);

            try {
                const uploadResponse = await UploadFile(fileData);
                if (uploadResponse.data && uploadResponse.data.fileUrl) {
                    const imageUrl = uploadResponse.data.fileUrl;


                    const expenseData = {
                        adminId: authUser.user.adminId,
                        businessId: authUser.user.businessId,
                        isByAdmin: false,
                        name: authUser.user.name,
                        teamId: authUser.user.id,
                        type: formData.expenseType,
                        description: formData.description,
                        amount: formData.amount,
                        invoice: imageUrl
                    };

                    console.log(expenseData);
                    const response = await AddExpense(expenseData);
                    if (response.status)
                        toast.success('Expense successfully added!')
                    toast.remove(tr)
                    setFormData({ expenseType: "", amount: "", description: "", files: [] });
                } else {
                    throw new Error('File upload failed');
                    // toast.remove(tr)
                }
            } catch (error) {
                toast.error(error.message)
                console.error('Error:', error);

            }
        } else {
            toast.error("Please Fill all Fields and Upload Invoice ")
            toast.remove(tr)
        }
    };

    const [selectedEarningsDate, setSelectedEarningsDate] = useState(new Date());
    const [selectedWagesDate, setSelectedWagesDate] = useState(new Date());
    const fetchWages = async (userId, month, year) => {
        try {
            const { data: wages } = await getWages(userId, month, year);
            setWageData(wages.data);
            const piegraph = Object.values(wages.data.distribution).map(val => parseFloat(val))
            setpieGraphData(piegraph)
        } catch (error) {
            console.log(error);
            setWageData({
                "totalSale": "0.00",
                "bonus": "0.00",
                "teamBonus": "0.00",
                "totalExpense": "0.00",
                "totalClients": 0,
                "totalWorkingHours": 0
            });
            setpieGraphData([0,0,0,0])
            console.error("Error fetching wages", error);
        }
    };

    const fetchPayout = async (userId, month, year) => {
        console.log("fetchPayout", month, year);
        try {
            const { data: payout } = await getPayout(userId, month, year);
            setPayout(payout.data);
            const bargraph = Object.values(payout.data).map(val => parseFloat(val))
            setbarGraphData(bargraph)
        } catch (error) {
            setPayout({
                "totalSale": "0.00",
                "bonus": "0.00",
                "teamBonus": "0.00",
                "totalExpense": "0.00",
                "totalClients": 0,
                "totalWorkingHours": 0
            });
            setbarGraphData([0,0,0,0,0,0])
            console.log(error);
            console.error("Error fetching payout", error);
        }
    };


    useEffect(() => {
        const month = selectedEarningsDate.getMonth() + 1;
        const year = selectedEarningsDate.getFullYear();
        fetchPayout(authUser.user.id, month, year);
    }, [selectedEarningsDate]);

    useEffect(() => {
        const month = selectedWagesDate.getMonth() + 1;
        const year = selectedWagesDate.getFullYear();
        fetchWages(authUser.user.id, month, year);
    }, [selectedWagesDate]);


    const handleDateClick = (picker) => {
        setDatePickers((prev) => ({ ...prev, [picker]: !prev[picker] }));
    };

    const handleDateChange = (date, picker) => {
        if (picker === "earnings") {
            setSelectedEarningsDate(date);
        } else if (picker === "wages") {
            setSelectedWagesDate(date);
        }
        setDatePickers((prev) => ({ ...prev, [picker]: false }));
    };
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);

    const handleClick = (picker) => {
        console.log(picker);
        setDatePickers((prev) => ({ ...prev, [picker]: !prev[picker] }));
    };

    const handleChange = (date, picker) => {
        if (picker === "earnings") {
            setStartDate1(date);
            setDatePickers((prev) => ({ ...prev, [picker]: false }));
            return;
        }

        setStartDate2(date);
        setDatePickers((prev) => ({ ...prev, [picker]: false }));
        return;
    };

    const handleTodayClick1 = () => {
        setSelected1("today");
        const today = new Date();
        setStartDate1(today);
    };

    const handleCurrentMonthClick1 = () => {
        setSelected1("currentMonth");
        const firstDay = new Date(
            new Date().getFullYear(),
            new Date().getMonth(),
            1
        );
        setStartDate1(firstDay);
    };

    const handleTodayClick2 = () => {
        setSelected2("today");
        const today = new Date();
        setStartDate2(today);
    };

    const handleCurrentMonthClick2 = () => {
        setSelected2("currentMonth");
        const firstDay = new Date(
            new Date().getFullYear(),
            new Date().getMonth(),
            1
        );
        setStartDate2(firstDay);
    };
    const [bargraphData,setbarGraphData]= useState([0,0,0,0,0,0])
    const [piegraphData,setpieGraphData]= useState([0,0,0,0])
    const data = {
        labels: [
            "Total sale",
            "Bonus",
            "Team Bonus",
            'Expense',
            "Total clients",
            "Working Hours",
        ],
        datasets: [
            {
                label: "",
                data: bargraphData,
                // backgroundColor: "rgba(54, 162, 235, 0.5)",
                backgroundColor: "#90B2FE",
                width: "70px",
            },
        ],
    };

    const options = {
        responsive: true,
        plugins: {
            legend: {
                display: false,
                position: "top",
            },
            title: {
                display: false,
                text: "Chart.js Bar Chart",
            },
            datalabels: {
                display: false,
                anchor: "end",
                align: "end",
                formatter: (value) => value.toLocaleString(),
                color: "#000000",
                font: {
                    weight: "bold",
                },
            },
            scales: {
                yAxes: [
                    {
                        ticks: {
                            beginAtZero: true,
                        },
                    },
                ],
            },
        },
        maintainAspectRatio: false,
    };

    const piedata = {
        labels: ["Basic Salary", "Reward", "Fine", "Target Achived",],
        datasets: [
            {
               
                data: piegraphData,
                backgroundColor: ["#3DE900", "#FFD15B", "#9FBDFF", "#FFE11A"],
                borderColor: [
                    "rgba(255, 99, 132, 1)",
                    "rgba(54, 162, 235, 1)",
                    "rgba(255, 206, 86, 1)",
                    "rgba(75, 192, 192, 1)",
                ],
                borderWidth: 1,
            },
        ],
    };

    const pieoptions = {
        responsive: true,
        plugins: {
            legend: {
                display: false,
                position: "top",
            },
            tooltip: {
                enabled: true,
            },
        },
        maintainAspectRatio: false,
    };

    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);

    const [todaysAppointment, setTodaysAppointment] = useState([]);
    const [filteredTodaysAppoinments, setFilteredTodaysAppoinments] = useState([])
    const [loading, setLoading] = useState(true)
    useEffect(() => {
        const fetchData = async () => {
            const { data } = await getAppointment(authUser.user.id);
            console.log(data);
            setTodaysAppointment(data.appointments);
            setFilteredTodaysAppoinments(data.appointments);
            setLoading(false);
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

    return (
        <>
            <Helmet>
                <title>Dashboard | Team </title>
            </Helmet>
            <div className="w-full min-h-screen py-3 px-2 bg-[#efefef]">
                <div className="lg:flex gap-3">
                    <div className="w-full lg:max-w-[60vw] shadow p-5  bg-white-A700 ">
                        <div className="py-2 ">
                            <div className="flex flex-wrap items-center justify-center md:justify-between mx-4 my-2">
                                <p className="text-[20px] font-ubuntu font-medium capitalize mb-2">
                                    today’s appointments
                                </p>
                                <div className="flex flex-wrap items-center justify-center mx-4 gap-4">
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
                                    <div>
                                        <Link to={"/team/add-customer"}>
                                            <button className="bg-[#1b3b36] text-white-A700 font-ubuntu">
                                                ADD CUSTOMER
                                            </button>
                                        </Link>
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
                                                    <td className="p-3 flex items-  center justify-center  mt-4">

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
                    <div className="w-full lg:max-w-[24vw] shadow bg-white-A700">
                        <div className="container mx-auto p-4 rounded-md">
                            <h1 className="text-xl font-medium text-left mb-6">
                                Add Expenses
                            </h1>

                            <form className="space-y-8" onSubmit={handleSubmit}>
                                <div className="flex flex-col items-center">

                                    <select
                                        id="expenseType"
                                        className="font-ubuntu border-0  focus:outline-none focus:ring-0  shadow-xl h-[51px] w-full  appearance-none bg-white cursor-pointer"
                                        value={formData.expenseType}
                                        onChange={handleformChange}
                                        style={{ textAlignLast: 'left' }}
                                    >
                                        <option value="" disabled>Select Expense Type</option>
                                        <option value="fine">Fine</option>
                                        <option value="reward">Reward</option>
                                        <option value="advance">Advance</option>
                                    </select>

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
                                        onWheel={event => event.currentTarget.blur()}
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
                                            <div
                                                key={index}
                                                className="flex items-center"
                                            >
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

                <div className="my-8 ">
                    <div className=" flex flex-col gap-4 lg:flex-row  justify-evenly  items-start w-full ">
                        <div className="chart-container w-full  lg:max-w-[45vw] py-12 shadow lg:h-[580px]  p-3 bg-white-A700">
                            <div className="flex flex-col  gap-4 lg:flex-row w-full  lg:max-w-[45vw] items-center justify-between mb-6 ">
                                <div className="">
                                    <p className="font-ubuntu text-[20px]">
                                        You Earnings
                                    </p>
                                </div>
                                <div className="flex flex-col lg:flex-row items-center justify-center gap-2">
                                    {/* <button
                                        onClick={handleTodayClick1}
                                        className={`w-[140px]  ${selected1 === "today"
                                            ? "bg-[#1b3b36] text-white-A700"
                                            : " border-[#1b3b36]"
                                            }`}
                                    >
                                        Today
                                    </button>
                                    <button
                                        onClick={handleCurrentMonthClick1}
                                        className={`w-[150px]  ${selected1 === "currentMonth"
                                            ? "bg-[#1b3b36] text-white-A700"
                                            : "border-[#1b3b36]"
                                            }`}
                                    >
                                        Current Month
                                    </button> */}
                                    <div>
                                        <span></span>
                                    </div>
                                    <div
                                        style={{
                                            position: "relative",
                                            display: "inline-block",
                                        }}
                                    >
                                        <span
                                            onClick={() =>
                                                handleDateClick("earnings")
                                            }
                                            style={{ cursor: "pointer" }}
                                        >
                                            <img
                                                className="h-[20px] w-[20px]"
                                                src="/images/selectdate.png"
                                                alt="Select date"
                                            />
                                        </span>
                                        {datePickers.earnings && (
                                            <div
                                                style={{
                                                    position: "absolute",
                                                    top: "30px",
                                                    zIndex: 1,
                                                }}
                                                className="lg:-left-56 -left-44"
                                            >
                                                <DatePicker
                                                    selected={selectedEarningsDate}
                                                    onChange={(date) =>
                                                        handleDateChange(
                                                            date,
                                                            "earnings"
                                                        )
                                                    }
                                                    inline
                                                />
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>

                            <div className=" chart-container">
                                <Bar
                                    data={data}
                                    options={options}
                                    className="lg:max-w-[40vw]  h-[400px]"
                                />
                            </div>
                        </div>

                        <div className="chart-conatiner w-full lg:max-w-[45vw] py-10  px-10 p-3 shadow  lg:h-[580px]  bg-white-A700">
                            <div className="flex flex-col gap-4 lg:flex-row items-center justify-between mb-6">
                                <div className="">
                                    <p className="font-ubuntu text-[20px]">
                                        Wages
                                    </p>
                                </div>
                                <div className="flex flex-col lg:flex-row items-center  justify-center gap-2">
                                    {/* <button
                                        onClick={handleTodayClick2}
                                        className={`w-[140px]  ${selected2 === "today"
                                            ? "bg-[#1b3b36] text-white-A700"
                                            : " border-[#1b3b36]"
                                            }`}
                                    >
                                        Today
                                    </button>
                                    <button
                                        onClick={handleCurrentMonthClick2}
                                        className={`w-[150px]  ${selected2 === "currentMonth"
                                            ? "bg-[#1b3b36] text-white-A700"
                                            : "border-[#1b3b36]"
                                            }`}
                                    >
                                        Current Month
                                    </button> */}
                                    <div
                                        style={{
                                            position: "relative",
                                            display: "inline-block",
                                        }}
                                    >
                                        <span
                                            onClick={() => handleDateClick("wages")}
                                            style={{ cursor: "pointer" }}
                                        >
                                            <img
                                                className="h-[20px] w-[20px]"
                                                src="/images/selectdate.png"
                                                alt="Select date"
                                            />
                                        </span>
                                        {datePickers.wages && (
                                            <div
                                                style={{
                                                    position: "absolute",
                                                    top: "30px",
                                                    zIndex: 1,
                                                }}
                                                className="lg:-left-56 -left-44"
                                            >
                                                <DatePicker
                                                    selected={selectedWagesDate}
                                                    onChange={(date) =>
                                                        handleDateChange(
                                                            date,
                                                            "wages"
                                                        )
                                                    }
                                                    inline
                                                />
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                            <div className="flex flex-col gap-5 justify-center items-center lg:max-w-[586px]">
                                <div className="h-[200px] w-[200px]">
                                    <Pie data={piedata} options={pieoptions} />
                                </div>
                                <div className="grid grid-cols-1  lg:grid-cols-2 gap-4 place-content-center">
                                    <div className="flex flex-col items-center justify-center gap-2">
                                        <p className="font-ubuntu text-[16px]">
                                            Basic Sallery
                                        </p>
                                        <span className="px-5 py-2 bg-[#3DE900] text-center w-[200px] rounded-md font-ubuntu font-bold">
                                            {wageData.basicSalary ||
                                                "00000"}
                                        </span>
                                    </div>
                                    <div className="flex flex-col items-center justify-center gap-2">
                                        <p className="font-ubuntu text-[16px]">
                                            Reward
                                        </p>
                                        <span className="px-5 py-2 bg-[#FFD15B] text-center w-[200px] font-ubuntu font-bold rounded-md">
                                            {wageData.reward ||
                                                "00000"}
                                        </span>
                                    </div>
                                    <div className="flex flex-col items-center justify-center gap-2">
                                        <p className="font-ubuntu text-[16px]">
                                            Fine
                                        </p>
                                        <span className="px-5 py-2 bg-[#9FBDFF] text-center w-[200px] font-ubuntu font-bold rounded-md">
                                            {wageData.fine ||
                                                "00000"}
                                        </span>
                                    </div>
                                    <div className="flex flex-col items-center justify-center gap-2">
                                        <p className="font-ubuntu text-[16px]">
                                            Total Target Achived
                                        </p>
                                        <span className="px-5 py-2 bg-[#FFE11A] text-center w-[200px] font-ubuntu font-bold">
                                            {wageData.totalTargetArc ||
                                                "00000"}
                                        </span>
                                    </div>
                                </div>
                                <div className="flex lg:max-w-[418px] gap-3 justify-between items-center bg-[#9AF47A] rounded-md px-5 py-2">
                                    <p>Total Payment Generated</p>
                                    <span className="font-ubuntu font-bold">
                                        {wageData.totalPaymentGenerated ||
                                            "00000"}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="my-10 shadow ">
                        <div className="container bg-white-A700 mx-auto p-4 flex flex-col lg:flex-row gap-6 justify-between">
                            <div className="w-full lg:max-w-[40vw]">
                                <div className="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-11">
                                    <Card
                                        title="Total Working Hours"
                                        value={payout.totalWorkingHours || "00000"}
                                    />
                                    <Card
                                        title="Total Number Of Clients"
                                        value={payout.totalClients ||
                                            "00000"}
                                    />
                                    <Card title="Total Sale" value={payout.totalSale || "00000"} />
                                    <Card title="Bonus" value={payout.bonus || "00000"} />
                                    <Card title="Team Bonus" value={payout.teamBonus || "00000"} />
                                    <Card title="Total Expenses" value={payout.totalExpense || "00000"} />
                                </div>
                            </div>

                            <div className="hidden lg:block lg:border-r-[1px] lg:border-[#BFBFBF] lg:h-[450px]"></div>

                            <div className="w-full lg:max-w-[40vw]">
                                <div className="flex flex-col justify-between ">
                                    {
                                        wageData?.target?.length > 0 ?
                                            wageData?.target.map((target) => (
                                                <ProgressBar
                                                    title={target.name}
                                                    description=""
                                                    value={target.percentageComplete}
                                                />
                                            )) : (
                                                <p className="text ceter mt-20 min-h-44">No Target </p>
                                            )
                                    }
                                    <div className="mt-4">
                                        <Card
                                            title="Total Payment Generated"
                                            value={wageData.totalPaymentGenerated || "00000"}
                                        />
                                    </div>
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





