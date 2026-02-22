import React from 'react'
import AuthContext from '../../contexts/AuthContext'
import { useContext } from 'react'
import { getAttendence } from '../../apis'
import { useState,useEffect } from 'react'
const extractDateAndStatus = (attendanceData) => {
    return attendanceData.map(record => ({
      date: record.date,
      status: record.status
    }));
  };
export default function AttendenceTable() {
    const { authUser } = useContext(AuthContext);
    
  const currentDate = new Date();
  const [month, setMonth] = useState(currentDate.getMonth());
  const [year, setYear] = useState(currentDate.getFullYear());
  const [formattedDates, setFormattedDates] = useState([]);
  const [leaveType, setLeaveType] = useState("");
  const [reason, setReason] = useState("");


  const [attendanceData, setAttendanceData] = useState([]);
  const [summaryData, setSummaryData] = useState({
    totalWorkingDays: 0,
    paidLeave: 0,
    earnedLeave: 0,
    sickLeave: 0,
  });


  const [overallSummary, setOverallSummary] = useState({
    totalWorkingDays: 0,
    paidLeave: 0,
    earnedLeave: 0,
    sickLeave: 0,
  });


  const months = [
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


  const generateYears = (startYear, endYear) => {
    const years = [];
    for (let year = startYear; year <= endYear; year++) {
      years.push(year);
    }
    return years;
  };


  useEffect(() => {
    const fetchData = async () => {
      try {

        const { data } = await getAttendence(authUser.user.id);

        const extractedData = extractDateAndStatus(data.attendance);
        setAttendanceData(extractedData);

        // Calculate summary data for the selected month
        const monthData = extractedData.filter(record => new Date(record.date).getMonth() === month && new Date(record.date).getFullYear() === year);
        const totalWorkingDays = monthData.filter(record => record.status === "Present").length;
        const paidLeave = monthData.filter(record => record.status === "Paid Leave").length;
        const earnedLeave = monthData.filter(record => record.status === "Earned Leave").length;
        const sickLeave = monthData.filter(record => record.status === "Sick Leave").length;

        setSummaryData({
          totalWorkingDays,
          paidLeave,
          earnedLeave,
          sickLeave,
        });

        // Calculate overall summary data
        const totalOverallWorkingDays = extractedData.filter(record => record.status === "Present").length;
        const totalOverallPaidLeave = extractedData.filter(record => record.status === "Paid Leave").length;
        const totalOverallEarnedLeave = extractedData.filter(record => record.status === "Earned Leave").length;
        const totalOverallSickLeave = extractedData.filter(record => record.status === "Sick Leave").length;

        setOverallSummary({
          totalWorkingDays: totalOverallWorkingDays,
          paidLeave: totalOverallPaidLeave,
          earnedLeave: totalOverallEarnedLeave,
          sickLeave: totalOverallSickLeave,
        });
      } catch (error) {
        console.error("Error fetching attendance data:", error);
      }
    };

    fetchData();
  }, [month, year]);


  useEffect(() => {
    if (year && month >= 0 && month <= 11) {
      const dates = [];
      const firstDayOfMonth = new Date(year, month, 1);
      const lastDayOfMonth = new Date(year, month + 1, 0);

      for (let day = 1; day <= lastDayOfMonth.getDate(); day++) {
        const date = new Date(year, month, day);
        dates.push({
          date: day.toString(),
          dayOfWeek: date.toLocaleDateString("en-US", { weekday: "long" }),
        });
      }

      setFormattedDates(dates);
    }
  }, [month, year]);

  // Function to toggle the visibility of date pickers
  const toggleDatePicker = (pickerName) => {
    setDatePickers((prevState) => ({
      ...prevState,
      [pickerName]: !prevState[pickerName],
    }));
  };

 
 

  const selectedMonthName = months.find((m) => m.value === month)?.name || "";

  const currentYear = new Date().getFullYear();
  const startYear = currentYear - 15;
  const endYear = currentYear;
  const years = generateYears(startYear, endYear);

  return (
    <div className="">
        <div className="bg-white-A700 min-h-screen   p-8">
          <div className="">
            {/* <div className="flex justify-end items-center mb-4 md:mx-8">
              <img src="/images/Exporttoexcel.png" alt="export" />
            </div> */}
            <h2 className="text-[20px] font-ubuntu mb-4 md:mb-8">Attendance</h2>
            <div className="flex flex-wrap space-y-4 justify-between items-center mb-4">
              <div className="grid grid-cols-1 md:grid-cols-2 items-center justify-center lg:gap-x-16 md:gap-y-4 gap-y-2 px-4">
                <div className="flex items-center">
                  <span className="w-3 h-3 bg-gray-500 rounded-full inline-block mr-2"></span>
                  <span>Total Working Days</span>
                </div>
                <div className="flex items-center">
                  <span className="w-3 h-3 bg-blue-500 rounded-full inline-block mr-2"></span>
                  <span>
                    Earned Leave - <span className="text-blue-500">EL</span>
                  </span>
                </div>
                <div className="flex items-center">
                  <span className="w-3 h-3 bg-green-500 rounded-full inline-block mr-2"></span>
                  <span>
                    Paid Leave - <span className="text-green-500">PL</span>
                  </span>
                </div>
                <div className="flex items-center">
                  <span className="w-3 h-3 bg-red-500 rounded-full inline-block mr-2"></span>
                  <span>
                    Sick Leave - <span className="text-red-500">SL</span>
                  </span>
                </div>
              </div>
              <div className="flex flex-wrap gap-2 space-x-2 md:px-4">
                <select
                  value={month}
                  type="number"
                  onChange={(e) => setMonth(parseInt(e.target.value, 10))}
                  placeholder="Enter month (0-11)"
                  className="border rounded p-1 pr-10 pl-2 w-[152px] text-[#6B6B6B]"
                >
                  <option value="">Month</option>
                  {months.map((month, index) => (
                    <option key={index} value={month.value}>
                      {month.name}
                    </option>
                  ))}
                </select>
                <select
                  value={year}
                  onChange={(e) => setYear(parseInt(e.target.value))}
                  className="border rounded p-1 pr-10 pl-2 w-[152px] text-[#6B6B6B]"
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
            <div>
              <div className="lg:mx-4 h-[45px] flex items-center bg-[#1b3b36] text-white-A700">
                <p className="min-w-full text-center">
                  {selectedMonthName} {year}
                </p>
              </div>
              <div className="border rounded lg:px-4 mb-4 overflow-auto">
                <table className="min-w-full text-center border-t-0 border-[2px] border-collapse border-gray-300">
                  <tbody>
                    <tr className="h-16 border">
                      <td className="border border-b-2 border-gray-300">Date</td>
                      {formattedDates.map((data, index) => (
                        <th
                          key={index}
                          className="border border-b-2 border-gray-300"
                        >
                          <div className="font-ubuntu text-[#6B6B6B]">
                            {data.date}
                          </div>
                        </th>
                      ))}
                      <th className="h-16 border border-gray-300" rowSpan="2">
                        PD
                      </th>
                      <th className="h-16 border border-gray-300" rowSpan="2">
                        PL
                      </th>
                      <th className="h-16 border border-gray-300" rowSpan="2">
                        EL
                      </th>
                      <th className="h-16 border-r-0 border border-gray-300" rowSpan="2">
                        SL
                      </th>
                    </tr>
                    <tr className="h-16 border-b-2 border-gray-300">
                      <td className="border-b-2 border-gray-300">Day</td>
                      {formattedDates.map((data, index) => (
                        <th key={index} className="border border-b-2 border-gray-300">
                          <div className="font-ubuntu text-[#6B6B6B]">
                            {data.dayOfWeek.slice(0, 1)}
                          </div>
                        </th>
                      ))}
                    </tr>
                    <tr className="h-16 border border-gray-300">
                      <td className="border-b-2 border-gray-300">
                        Present <br /> Day
                      </td>
                      {formattedDates.map((data, index) => (
                        <td key={index} className="border border-b-2 border-gray-300">
                          {attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Present" ? "P" : "-"}
                        </td>
                      ))}
                      <td className="border border-b-2 border-gray-300">
                        {summaryData.totalWorkingDays}
                      </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border-r-0 border-b-2 border-gray-300"></td>
                    </tr>
                    <tr className="h-16 border border-b-2 border-gray-300">
                      <td className="border border-gray-300">
                        Paid <br /> Leave
                      </td>
                      {formattedDates.map((data, index) => (
                        <td key={index} className={`border border-b-2 border-gray-300 ${attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Paid Leave" ? "text-green-500" : ""}`}>
                          {attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Paid Leave" ? "PL" : "-"}
                        </td>
                      ))}
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300">{summaryData.paidLeave} </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border-r-0 border-b-2 border-gray-300"></td>
                    </tr>
                    <tr className="h-16 border border-b-2 border-gray-300">
                      <td className="border border-gray-300">
                        Earned <br />
                        Leave
                      </td>
                      {formattedDates.map((data, index) => (
                        <td key={index} className={`border border-b-2 border-gray-300 ${attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Earned Leave" ? "text-blue-500" : ""}`}>
                          {attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Earned Leave" ? "EL" : "-"}
                        </td>
                      ))}
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300">{summaryData.earnedLeave} </td>
                      <td className="border-r-0 border-b-2 border-gray-300"></td>
                    </tr>
                    <tr className="h-16 border border-b-2 border-gray-300">
                      <td className="border border-gray-300">
                        Sick <br /> Leave
                      </td>
                      {formattedDates.map((data, index) => (
                        <td key={index} className={`border border-gray-300 ${attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Sick Leave" ? "text-red-500" : ""}`}>
                          {attendanceData.find(att => att.date === `${year}-${String(month + 1).padStart(2, '0')}-${String(index + 1).padStart(2, '0')}`)?.status === "Sick Leave" ? "SL" : "-"}
                        </td>
                      ))}
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border border-b-2 border-gray-300"> </td>
                      <td className="border-r-0 border-b-2 border-gray-300">{summaryData.sickLeave}</td>
                    </tr>
                  </tbody>
                </table>
              </div>


              <div className="grid grid-cols-1 lg:grid-cols-4 gap-4 my-4">
                <div className="p-4 shadow-xl rounded text-center">
                  <span>Working Days</span>
                  <span className="block text-lg font-bold">
                    {overallSummary.totalWorkingDays}
                  </span>
                </div>
                <div className="p-4 shadow-xl rounded text-center">
                  <span className="w-3 h-3 bg-green-500 rounded-full inline-block mr-2"></span>
                  <span>Paid Leave</span>
                  <span className="block text-lg font-bold">
                    {overallSummary.paidLeave}
                  </span>
                </div>
                <div className="p-4 shadow-xl rounded text-center">
                  <span className="w-3 h-3 bg-blue-500 rounded-full inline-block mr-2"></span>
                  <span>Earned Leave</span>
                  <span className="block text-lg font-bold">
                    {overallSummary.earnedLeave}
                  </span>
                </div>
                <div className="p-4 shadow-xl rounded text-center">
                  <span className="w-3 h-3 bg-red-500 rounded-full inline-block mr-2"></span>
                  <span>Sick Leave</span>
                  <span className="block text-lg font-bold">
                    {overallSummary.sickLeave}
                  </span>
                </div>
              </div>

              
            </div>
          </div>
        </div>
      </div>
  )
}
