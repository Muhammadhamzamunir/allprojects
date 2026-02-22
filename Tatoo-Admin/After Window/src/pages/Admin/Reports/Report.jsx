
import React, { useEffect, useState } from 'react'
import { Line, Bar, Pie } from 'react-chartjs-2';
import DatePicker from "react-datepicker";
import AuthContext from "../../../contexts/AuthContext";
import moment from 'moment';
import { useContext } from 'react';
import toast from 'react-hot-toast';
import { addDays } from 'date-fns';
import { DateRangePicker } from 'react-date-range';
import 'react-date-range/dist/styles.css';
import 'react-date-range/dist/theme/default.css';
import { getPayoutWithCustomFilter, getPayoutWithoutCustomFilter, getWagesWithCustomFilter, getWagesWithoutCustomFilter } from '../../../apis';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js';
ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
);
export default function Report() {
  const { authUser } = useContext(AuthContext);
  const [dateRange1, setDateRange1] = useState([
    {
      startDate: new Date(),
      endDate: new Date(),
      key: 'selection1'
    }
  ]);
  const [dateRange2, setDateRange2] = useState([
    {
      startDate: new Date(),
      endDate: new Date(),
      key: 'selection2'
    }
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
    setSelected1("custom")
    setDatePickers({ ...datePickers, [picker]: !datePickers[picker] });
  };
  const handleClick2 = (picker) => {
    setSelected2("custom")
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




  const [wagesGraphData, setwagesGraphData] = useState([0, 0, 0])
  const [payoutGraphData, setPayoutGraphData] = useState([0, 0, 0, 0, 0, 0])
  const [selectedPayoutBusiness, setSelectedPayoutBusiness] = useState(null)
  const [selectedWagesBusiness, setSelectedWagesBusiness] = useState(null);
  const [payoutFilteredData, setPayoutFilteredData] = useState(
    {
      businessName: '',
      totalSale: 0,
      totalExpense: 0,
      totalServicesServed: 0,
      teamTarget: 0,
      bonus: 0,
      teamBonus: 0,
      adminEarning: 0
    }
  )

  const [wagesFilterData, setWagesFilterData] = useState({

    "totalSale": 0,
    "bonus": 0,
    "teamBonus": 0,
    "salaryGenerated": "000.00",
    "fine": "00.00",
    "reward": "00.00",
    "tragets": [
      {
        "name": "",
        "percentageComplete": "00.00"
      },

    ],
    "totalTargetAcre": 0
  })
  const [payoutData, setPayoutData] = useState([
  ])
  const [WagesData, setWagesData] = useState([
  ])
  const order = [
    'totalSale',
    'totalExpense',
    'totalServicesServed',
    'teamTarget',
    'bonus',
    'teamBonus'
  ];
  useEffect(() => {

    if (selectedPayoutBusiness) {
      const filtered = payoutData.find((data) => data.businessName === selectedPayoutBusiness)
      if (filtered) {
        const chartData = order.map(key => parseFloat(filtered[key]));
        setPayoutGraphData(chartData);
        setPayoutFilteredData(filtered)
      } else {
        setPayoutGraphData([0, 0, 0, 0, 0, 0]);
        setPayoutFilteredData({
          businessName: '',
          totalSale: 0,
          totalExpense: 0,
          totalServicesServed: 0,
          teamTarget: 0,
          bonus: 0,
          teamBonus: 0,
          adminEarning: 0
        })
      }

    }

  }, [selectedPayoutBusiness, payoutData])


  useEffect(() => {
    const getPayoutData = async () => {
      try {
        if (selected1 === 'custom') {
          const { data } = await getPayoutWithCustomFilter(authUser.user.id,
            moment(dateRange1[0].startDate).format('YYYY-MM-DD'),
            moment(dateRange1[0].endDate).format('YYYY-MM-DD')
          )
          setPayoutData(data.payouts)
          setSelectedPayoutBusiness(data?.payouts[0]?.businessName);

        } else {
          const { data } = await getPayoutWithoutCustomFilter(authUser.user.id, selected1)
          setPayoutData(data.payouts)
          setSelectedPayoutBusiness(data?.payouts[0]?.businessName);
        }
      } catch (error) {

      }
    }
    getPayoutData()

  }, [dateRange1, authUser, selected1])

  const order2 = [
    'totalSale',
    'reward',
    'bonus'
  ]

  useEffect(() => {
    wagesFilteration()

  }, [selectedWagesBusiness, WagesData])
  const wagesFilteration = () => {

    if (selectedWagesBusiness) {
      const filtered = WagesData.find((data) => data.businessName === selectedWagesBusiness)

      if (filtered) {
        const chartData = order2.map(key => parseFloat(filtered[key]));
        setwagesGraphData(chartData);
        setWagesFilterData(filtered)
      } else {
        setwagesGraphData([0, 0, 0]);
        setWagesFilterData({
          "totalSale": 0,
          "bonus": 0,
          "teamBonus": 0,
          "salaryGenerated": "000.00",
          "fine": "00.00",
          "reward": "00.00",
          "tragets": [
            {
              "name": "",
              "percentageComplete": "00.00"
            },

          ],
          "totalTargetAcre": 0
        })
      }

    }
  }

  useEffect(() => {
    const getWagesData = async () => {


      try {
        if (selected2 === 'custom') {

          const { data } = await getWagesWithCustomFilter(authUser.user.id,
            moment(dateRange2[0].startDate).format('YYYY-MM-DD'),
            moment(dateRange2[0].endDate).format('YYYY-MM-DD')
          )
          setWagesData(data.payouts)
          setSelectedWagesBusiness(data?.payouts[0]?.businessName);
          wagesFilteration()

        } else {

          const { data } = await getWagesWithoutCustomFilter(authUser.user.id, selected2)
          setWagesData(data.payouts)
          setSelectedWagesBusiness(data.payouts[0].businessName);
          wagesFilteration()
        }
      } catch (error) {

      }
    }
    getWagesData()

  }, [dateRange2, authUser, selected2])















  const data = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    datasets: [
      {
        label: 'Business 1',
        data: [10, 50, 10, 70, 15, 20, 25, 30, 10, 50, 150, 20],
        fill: true,
        backgroundColor: 'rgba(255, 206, 86, 0.2)',
        borderColor: 'rgba(75, 192, 192, 1)',
        tension: 0.4,
      }
    ],
  };

  const options = {
    responsive: true,
    plugins: {
      legend: {
        position: 'top',
      },
      title: {
        display: true,
        text: ' Chart',
      },
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: function (value) {
            return value + 'k';
          },
        },
      },
    },
  };
  const piedata = {
    labels: ["Total Sale", "Reward", "Bonus"],
    datasets: [
      {

        data: wagesGraphData,
        backgroundColor: ["#B4E7C8", "#3DFF89", "#F8C5C5"],
        borderColor: [

          "rgba(255, 255, 255, 1)",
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
  const bardata = {
    labels: [
      "Total sale",
      "Expenses",
      "Service Served",
      "Team Target",
      "Bonus",
      "Team Bonus",

    ],
    datasets: [
      {
        label: "",
        data: payoutGraphData,
        // backgroundColor: "rgba(54, 162, 235, 0.5)",
        backgroundColor: "#90B2FE",
        width: "30px",
      },
    ],
  };

  const baroptions = {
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
  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);
  return (
    <div className='w-full bg-white-A700 min-h-[100vh] p-3 z-0'>

      {/* <div className=' flex flex-col md:flex-row gap-5'>
        <div className='flex-1 p-3'>
          <div className='flex justify-between items-center'>
            <div className="font-ubuntu font-[400] my-3 mt-6 leading-7 text-[#000000] text-[20px] uppercase ">
              <p className='uppercase'>Business Growth</p>
            </div>

            <select
              id="expenseType"
              className="     cursor-pointer rounded-xl px-6 w-[186px] p-1 mt-5 "
              value="FIlters"
              // value={businessID}
              // onChange={(e) => setBusinessID(e.target.value)}
              style={{ textAlignLast: 'left' }}
            >
              <option value="" disabled>Filters</option>
              <option value="1">Filter</option>
              <option value="2">Reward</option>
              <option value="3">Advance</option>
            </select>

          </div>
          <div className='flex justify-between items-center mt-3'>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 '>Tattoo Studio Baneer</p>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 '>Total Employees - 50</p>
          </div>
          <Line data={data} options={options} />


        </div>
        <div className='md:w-1/4 w-full items-center justify-center'>
          <div className='m-6 '>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center'>Total Client Served</p>
            <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>0000</div>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center'>Total Sale</p>
            <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px]'>0000</div>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center'>Total expenses</p>
            <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px]'>0000</div>
            <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center'>Total Profit</p>
            <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px]'>0000</div>
          </div>

        </div>
      </div> */}












      <div className=" w-full relative   py-20    p-5 bg-white-A700">

        <div className="flex flex-col gap-4 lg:flex-row w-full items-center justify-between mb-6 ">
          <div className="">
            <p className="font-ubuntu text-[20px]">Payout</p>
          </div>
          <div className="flex flex-col lg:flex-row items-center justify-center gap-2">

            <button
              onClick={handleTodayClick1}
              className={`w-[140px] ${selected1 === "today" ? "bg-[#1b3b36] text-white-A700" : " border-[#1b3b36]"}`}
            >
              Today
            </button>
            <button
              onClick={handleCurrentMonthClick1}
              className={`w-[140px] whitespace-nowrap  ${selected1 === "currentMonth" ? "bg-[#1b3b36] text-white-A700" : " border-[#1b3b36]"}`}
            >
              Current Month
            </button>
            <button
              className={`${selected1 === "custom" ? "border-[#1b3b36] bg-[#1b3b36] text-white-A700" : " border-0 border-white-A700"}`}
              onClick={() => handleClick('payout')}
            >
              <img
                className="h-[20px] w-[20px]"
                src="/images/selectdate.png"
                alt="Select date"
              />
            </button>
          </div>
        </div>
        <div className='flex justify-end absolute right-5'>
          {datePickers.payout && (
            <DateRangePicker
              ranges={dateRange1}
              onChange={handleRangeChange1}
              rangeColors={["#1b3b36"]}
              className="z-10"
            />
          )}
        </div>
        <div className='my-8 md:w-[60%]'>
          <select
            id="expenseType"
            className=" input-filed w-full   cursor-pointer"
            value={selectedPayoutBusiness}
            onChange={(e) => {
              setSelectedPayoutBusiness(e.target.value)
            }}
            style={{ textAlignLast: 'left' }}
          >
            <option disabled selected> Select Business</option>

            {
              payoutData.length > 0 ? payoutData.map((payout, index) => (

                <option key={index} value={payout.businessName}>{payout.businessName}</option>
              )) : (<option className='text-red-500' disabled selected> No Business Found</option>)
            }
          </select>
        </div>
        <div className=" ">

          <Bar
            data={bardata}
            options={baroptions}
            className="h-[400px]"
          />
        </div>
      </div>


      <div className='flex flex-wrap justify-center gap-5'>
        <div className='flex-1'> <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Total Service Served</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.totalServicesServed}
          </div>
        </div>

        <div className='flex-1'> <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Total Sale</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.totalSale}
          </div>
        </div>
        <div className='flex-1'> <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Team Target</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.teamTarget}
          </div>
        </div>
        <div className='flex-1'> <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Bonus</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.bonus}
          </div>
        </div>
        <div className='flex-1'> <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Team Bonus</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.teamBonus}
          </div>
        </div>
        <div className='flex-1'>
          <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Total expenses</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.totalExpense}
          </div>
        </div>
      </div>


      <div className='flex justify-center items-center'>
        <div className='w-[50%]'>
          <p className='font-ubuntu font-[400] text-[16px] text-[#575757] my-4 mt-8 text-center whitespace-nowrap'>Total Payment Generated</p>
          <div className='shadow-lg p-3 rounded text-center font-ubuntu font-[500] text-[20px] '>{payoutFilteredData.totalSale}
          </div>
        </div>

      </div>


      {/* <div className='flex flex-wrap gap-20 mt-16'>
        <div className='flex-1 shadow-lg p-6 rounded text-center mt-8'>
          <div className=' font-ubuntu font-[500] text-[20px] '>0000
          </div>
          <p className='font-ubuntu font-[400] text-[16px] text-[#000000] my-4  text-center uppercase whitespace-nowrap'>projected revenue</p>
        </div>

        <div className='flex-1 shadow-lg p-6 rounded text-center mt-8'>
          <div className=' font-ubuntu font-[500] text-[20px] '>0000
          </div>
          <p className='font-ubuntu font-[400] text-[16px] text-[#000000] my-4  text-center uppercase whitespace-nowrap'>day revenue</p>
        </div>

        <div className='flex-1 shadow-lg p-6 rounded text-center mt-8'>
          <div className=' font-ubuntu font-[500] text-[20px] '>0000
          </div>
          <p className='font-ubuntu font-[400] text-[16px] text-[#000000] my-4  text-center uppercase whitespace-nowrap'>month revenue</p>
        </div>
      </div> */}


      <div className='flex flex-col md:flex-row mt-20 '>
        <div className="chart-conatiner relative w-full lg:max-w-[45vw] py-10  px-10 p-3   lg:h-[580px]  bg-white-A700">
          <div className="flex flex-col gap-4 lg:flex-row items-center justify-between mb-6">
            <div className="">
              <p className="font-ubuntu text-[20px]">
                Wages
              </p>
            </div>
            <div className="flex flex-col lg:flex-row items-center justify-center gap-2">
              <button
                onClick={handleTodayClick2}
                className={`w-[140px] ${selected2 === "today" ? "bg-[#1b3b36] text-white-A700" : " border-[#1b3b36]"}`}
              >
                Today
              </button>
              <button
                onClick={handleCurrentMonthClick2}
                className={`w-[140px] whitespace-nowrap  ${selected2 === "currentMonth" ? "bg-[#1b3b36] text-white-A700" : " border-[#1b3b36]"}`}
              >
                Current Month
              </button>
              <button
                className={`${selected2 === "custom" ? "border-[#1b3b36] bg-[#1b3b36] text-white-A700" : " border-0 border-white-A700"}`}
                onClick={() => handleClick2('wages')}
              >
                <img
                  className="h-[20px] w-[20px]"
                  src="/images/selectdate.png"
                  alt="Select date"
                />
              </button>
            </div>

          </div>
          <div className='absolute flex md:left-36'>
            {datePickers.wages && (
              <DateRangePicker
                ranges={dateRange2}
                onChange={handleRangeChange2}
                rangeColors={["#1b3b36"]}
                className="z-10"
              />
            )}
          </div>
          <div className='md:mr-6'>
            <select
              id="expenseType"
              className=" input-filed w-full   cursor-pointer"
              value={selectedWagesBusiness}
              onChange={(e) => {

                setSelectedWagesBusiness(e.target.value)
              }}
              style={{ textAlignLast: 'left' }}
            >
              <option disabled selected> Select Business</option>

              {
                WagesData.length > 0 ? WagesData.map((wage, index) => (

                  <option key={index} value={wage.businessName}>{wage.businessName}</option>
                )) : (<option className='text-red-500' disabled selected> No Business Found</option>)
              }
            </select>
          </div>
          <div className="flex flex-col  gap-5 justify-center items-center lg:max-w-[586px] p-8 border-r-[2px]">
            <div className="h-[200px] w-[200px]">
              <Pie data={piedata} options={pieoptions} />
            </div>
            <div className="grid grid-cols-1  lg:grid-cols-2 gap-4 place-content-center">
              <div className="flex flex-col items-center justify-center gap-2">
                <p className="font-ubuntu text-[16px]">
                  Total Sale
                </p>
                <span className="px-5 py-2 bg-[#B4E7C8] text-center w-[200px] rounded-md font-ubuntu font-bold">
                  {wagesFilterData.totalSale}
                </span>
              </div>
              <div className="flex flex-col items-center justify-center gap-2">
                <p className="font-ubuntu text-[16px]">
                  Reward
                </p>
                <span className="px-5 py-2 bg-[#F8C5C5] text-center w-[200px] font-ubuntu font-bold rounded-md">
                  {wagesFilterData.reward}
                </span>
              </div>


            </div>
            <div className="flex flex-col items-center justify-center gap-2">
              <p className="font-ubuntu text-[16px]">
                Bonus
              </p>
              <span className="px-5 py-2 bg-[#00FF64] text-center w-[200px] font-ubuntu font-bold rounded-md">
                {wagesFilterData.bonus}
              </span>
            </div>
          </div>

        </div>
        <div className="w-full lg:max-w-[40vw] py-36  px-10">
          <div className="flex flex-col justify-between ">
            {
              wagesFilterData.tragets.map((target, index) => (
                <ProgressBar
                  title={target.name}
                  description=""
                  value={target.percentageComplete}
                />
              ))
            }

            <div className="mt-4">
              <div className=" rounded-lg p-4 flex flex-col items-center justify-center">
                <div className="text-2xl p-7 justify-between  font-bold font-ubuntu flex items-center  shadow-xl h-[51px] w-full">
                  <h3 className="text-lg font-normal font-ubuntu  uppercase ">total target achieved</h3>
                  {wagesFilterData.totalTargetAcre}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}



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