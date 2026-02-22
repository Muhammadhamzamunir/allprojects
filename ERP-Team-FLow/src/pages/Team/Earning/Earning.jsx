import axios from "axios";
import React, { useEffect, useRef, useState } from "react";
import { Helmet } from "react-helmet";
import { FiUpload } from "react-icons/fi";
import DatePicker from "react-datepicker";
import AuthContext from "../../../contexts/AuthContext";
import "react-datepicker/dist/react-datepicker.css";
import { useContext } from "react";
import { AddExpense } from "../../../apis";
import { getTeamSalary, UploadFile, getWages, getPayout, getExpense } from "../../../apis";
import toast from "react-hot-toast";

const Earning = () => {
    const { authUser } = useContext(AuthContext);

    const [expenses, setexpenses] = useState([
        { type: "", amount: "", invoice: "" },

    ])
    const [expenseType, setExpenseType] = useState("");
    const [amount, setAmount] = useState("");
    const [description, setDescription] = useState("");
    const [invoices, setInvoices] = useState([]);
    const [data, setData] = useState({
        "totalBusiness": "157.00",
        "bonus": "0.00",
        "teamBonus": "0.00",
        "fine": "0.00",
        "advance": "0.00",
        "reward": "0.00",
        "expense": "16.00",
        "totalTargetAcr": "0.00",
        "totalServiceServed": 5,
        "totalAmout": "141.00",
        "month": "7",
        "year": 2024,
        "totalTargetAcre": 9.9,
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
    const [datePickers, setDatePickers] = useState({
        earnings: false,
        wages: false,
    });

    const [selectedEarningsDate, setSelectedEarningsDate] = useState(new Date());
    const [selectedWagesDate, setSelectedWagesDate] = useState(new Date());
    const fetchWages = async (userId, month, year) => {
        try {
            const { data: wages } = await getWages(userId, month, year);
            setWageData(wages.data);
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
            console.error("Error fetching wages", error);
        }
    };

    const fetchPayout = async (userId, month, year) => {
        console.log("fetchPayout", month, year);
        try {
            const { data: payout } = await getPayout(userId, month, year);
            setPayout(payout.data);
        } catch (error) {
            setPayout({
                "totalSale": "0.00",
                "bonus": "0.00",
                "teamBonus": "0.00",
                "totalExpense": "0.00",
                "totalClients": 0,
                "totalWorkingHours": 0
            });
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
        const fetchExpense = async () => {
            const { data } = await getExpense(authUser.user.id)
        setexpenses(data.expenses);
        }
        fetchExpense()
    }, [authUser])
    const [formData, setFormData] = useState({
        expenseType: "",
        amount: "",
        description: "",
        files: [],
    });
    // const [expenses, setExpenses] = useState([]);
    const handleFileUploadClick = () => {
        fileInputRef.current.click();
    }
    const fileInputRef = useRef(null);

    const handleformChange = (e) => {
        const { id, value } = e.target;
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
        console.log("hello");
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
                        teamId: authUser.user.id,
                        name: authUser.user.name,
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
                    toast.remove(tr)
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

    const [showModal, setShowModal] = useState(false);
    const [modalDescription, setModalDescription] = useState("");

    const openModal = (description) => {
        setModalDescription(description);
        setShowModal(true);
    };

    const closeModal = () => {
        setShowModal(false);
        setModalDescription("");
    };const Modal = ({ showModal, closeModal, description }) => {
        if (!showModal) return null;
        return (
            <div className="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 bg-black-900 z-50">
                <div className="bg-white rounded-lg shadow-2xl p-6 w-[90%] max-w-lg bg-white-A700 ">
                    <h2 className="text-[16px] font-semibold mb-4"> Description</h2>
                    <p>{description}</p>
                    <button 
                        className="mt-4 bg-[#575757] text-white-A700 text-white px-4 py-2 rounded" 
                        onClick={closeModal}
                    >
                        Close
                    </button>
                </div>
            </div>
        );
    };
    


    return (
        <>
            <Helmet>
                <title>Earnings | Team </title>
            </Helmet>
            <Modal showModal={showModal} closeModal={closeModal} description={modalDescription} />
            <div className="min-h-screen bg-[#efefef] py-3 px-2 ">
                <div className=" p-5 bg-white-A700 shadow">
                    <div className=" mx-auto bg-white-A700 lg:h-[270px]">
                        <div className="flex items-center justify-between">
                            <p className="font-ubuntu text-[20px] font-medium">
                                Your Earnings
                            </p>
                            <div className="relative cursor-pointer">
                                <span>
                                    <img
                                        src="/images/selectdate.png"
                                        className="h-[20px] w-[20px]"
                                        alt="img"
                                        onClick={() =>
                                            handleDateClick("earnings")
                                        }
                                    />
                                </span>
                                <div className="absolute right-0 top-6">
                                    {datePickers.earnings && (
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
                                    )}
                                </div>
                            </div>
                        </div>
                        <div className="my-[40px]">
                            <p className="font-ubuntu font-medium text-[20px]">
                                Jan 2024
                            </p>
                        </div>
                        <div className="h-[170px]">
                            <div className="overflow-auto my-4">
                                <table className="min-w-full bg-white border border-solid border-gray-400 p-5">
                                    <thead>
                                        <tr className="text-center border border-solid border-gray-400">
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total working Hours
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total number of Clients
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total Sale
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Bonus
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Team Bonus
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total expenses
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="p-4">
                                        <tr className="text-center border border-solid border-gray-400">
                                            <td className="py-4 px-4 border border-solid border-gray-400">
                                                {payout.totalWorkingHours || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {payout.totalClients ||
                                                    "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {payout.totalSale || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {payout.bonus || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {payout.teamBonus || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {payout.totalExpense || "00000"}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div className=" mt-[100px] mx-auto bg-white-A700 lg:h-[270px]">
                        <div className="flex items-center justify-between">
                            <p className="font-ubuntu text-[20px] font-medium">
                                Wages
                            </p>
                            <div className="relative cursor-pointer">
                                <span>
                                    <img
                                        src="/images/selectdate.png"
                                        className="h-[20px] w-[20px]"
                                        alt="img"
                                        onClick={() =>
                                            handleDateClick("wages")
                                        }
                                    />
                                </span>
                                <div className="absolute right-0 top-6">
                                    {datePickers.wages && (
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
                                    )}
                                </div>
                            </div>
                        </div>
                        <div className="my-[40px]">
                            <p className="font-ubuntu font-medium text-[20px]">
                                Jan 2024
                            </p>
                        </div>
                        <div className="h-[170px]">
                            <div className="overflow-auto my-4">
                                <table className="min-w-full bg-white border border-solid border-gray-400 p-5">
                                    <thead>
                                        <tr className="text-center border border-solid border-gray-400">
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Basic salary
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Reward
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Fine
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total target achieved
                                            </th>
                                            <th className="py-4 px-4 border border-solid border-gray-400">
                                                Total Payment Generated
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="p-4">
                                        <tr className="text-center border border-solid border-gray-400">
                                            <td className="py-4 px-4 border border-solid border-gray-400">
                                                {wageData.basicSalary ||
                                                    "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {wageData.reward || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {wageData.fine || "00000"}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {wageData.totalTargetArc}
                                            </td>
                                            <td className="py-8 px-4 border border-solid border-gray-400">
                                                {wageData.totalPaymentGenerated ||
                                                    "00000"}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <div className="mt-12 my-6 shadow-xl py-4">
                        <div>
                            <div className="w-full shadow-x bg-white-A700">
                                <div className="container mx-auto p-4 rounded-md">

                                    <h1 className="text-xl font-medium text-left mb-6">
                                        Add Expenses
                                    </h1>

                                    <form
                                        className="space-y-2"
                                        onSubmit={handleSubmit}
                                    >
                                        <div className="flex items-center gap-4 my-4 justify-between w-full">
                                            <div className="flex flex-col w-full items-center">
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

                                            <div className="flex items-center w-full">
                                                <input
                                                    type="number"
                                                    id="amount"
                                                    className="font-ubuntu border-0 focus:outline-none focus:ring-0 shadow-xl h-[51px]"
                                                    placeholder="Amount"
                                                    value={formData.amount}
                                                    onChange={handleformChange}
                                                    onWheel={event => event.currentTarget.blur()}
                                                />
                                            </div>
                                        </div>

                                        <div className="font-ubuntu py-5">
                                            <p>Upload Invoice</p>
                                            <div
                                                className="my-5 flex justify-center items-center h-[51px] shadow-xl cursor-pointer"
                                                onClick={handleFileUploadClick}
                                            >
                                                <FiUpload />
                                                <span className="ml-2">
                                                    Click to upload
                                                </span>
                                                <input
                                                    type="file"
                                                    multiple
                                                    style={{ display: "none" }}
                                                    ref={fileInputRef}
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

                                        <div className="flex flex-col items-start gap-4 py-5">
                                            <label
                                                htmlFor="description"
                                                className="w-1/3 text-start mr-2"
                                            >
                                                Description
                                            </label>
                                            <input
                                                type="text"
                                                id="description"
                                                className="font-ubuntu border-0 focus:outline-none focus:ring-0 shadow-xl h-[70px]"
                                                value={formData.description}
                                                onChange={handleformChange}
                                            />
                                        </div>

                                        <div className="min-w-fit flex justify-start">
                                            <button
                                                type="submit"
                                                className="btn-primary mt-4 px-8 bg-[#1b3b36] text-white-A700"
                                            >
                                                SUBMIT
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div></div>
                    </div>
                    <div>
                        <div className=" mx-auto p-4">
                            <h2 className="text-xl font-ubuntu text-[20px] mb-4">
                                Past Expenses
                            </h2>
                        </div>
                    </div>
                   {
                    expenses.length>0?(
                        

                    <div className="overflow-x-auto">
                        <table className="w-full  bg-white border table-auto overflow-x-auto">
                            <thead>
                                <tr>
                                    <th className="lg:px-6 w-[22%] py-3 border-b-2 border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider align-middle">
                                        Expense Type
                                    </th>
                                    <th className="lg:px-6 w-[22%] py-3 border-b-2 border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider align-middle">
                                        Amount
                                    </th>
                                    <th className="lg:px-6 w-[33%] text-center  py-3 border-b-2 border-gray-200 bg-gray-50  text-xs font-semibold text-gray-600 uppercase tracking-wider align-middle">
                                        Invoice
                                    </th>
                                    <th className="lg:px-6 py-3 w-[22%] border-b-2 border-gray-200 bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center ">
                                        View Description
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {expenses.map((expense, index) => (
                                    <tr key={index}>
                                        <td className="lg:px-6 w-[22%] text-center py-4 whitespace-no-wrap border-b border-gray-200 align-middle">
                                            {expense.type}
                                        </td>
                                        <td className="lg:px-6 w-[22%] text-center py-4 whitespace-no-wrap border-b border-gray-200 align-middle">
                                            {expense.amount}
                                        </td>
                                        <td className="lg:px-6 text-center w-[33%] py-4 whitespace-no-wrap border-b border-gray-200 align-middle">
                                            <div className="flex  items-center justify-center gap-1 lg:gap-10">
                                                <span className="">
                                                    <img
                                                        src="/images/pdflogo.png"
                                                        className="hidden lg:block min-h-[16px] min-w-[16px]"
                                                        alt="pdf"
                                                    />
                                                </span>
                                                <span>Invoice</span>
                                                <a href={`https://tattoo.shellcode.cloud${expense.invoice}`} download={true} target="_blank"
                                                    rel="noopener noreferrer" className="cursor-pointer">
                                                    <span>
                                                        <img
                                                            src="/images/downloadlogo.png"
                                                            alt="download"
                                                            className="min-h-[16px] min-w-[16px]"
                                                        />
                                                    </span>
                                                </a>
                                            </div>
                                        </td>
                                        <td className="lg:px-6 mx-auto w-[22%] py-4 whitespace-no-wrap border-b border-gray-200 text-center align-middle">
                                            <span
                                                className="cursor-pointer text-gray-600 flex items-center justify-center"
                                                onClick={() => openModal(expense.description)}
                                            >
                                                <img
                                                    src="/images/viewlogo.png"
                                                    alt="view"
                                                />
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    ):(
                        <h2 className="text-center -text-[18px] text-red-500">No Past Expense</h2>
                    )
                   }
                </div>
            </div>
        </>
    );
};

export default Earning;
