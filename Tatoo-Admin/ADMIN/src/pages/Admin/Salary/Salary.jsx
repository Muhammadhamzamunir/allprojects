import React, { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import AuthContext from '../../../contexts/AuthContext';
import { useContext } from 'react';
import toast from 'react-hot-toast';
import { getSalary, getBusinesses, approveSalary } from '../../../apis';
import * as XLSX from 'xlsx';
import { saveAs } from 'file-saver';
export default function Salary() {
  const currentDate = new Date();
  const { authUser } = useContext(AuthContext)
  const [month, setMonth] = useState(currentDate.getMonth());
  const [year, setYear] = useState(currentDate.getFullYear());
  const [allbusinesses, setAllBusinesses] = useState([]);
  const [selectedBusiness, setSelectedBusiness] = useState(null);
  const [businessSalary, setBusinessSalary] = useState([])
  const [filteredSalary, setFilteredSalary] = useState([])
  useEffect(() => {
    const getData = async () => {
      const { data } = await getBusinesses(authUser.user.id)
      setAllBusinesses(data.businesses);

      setSelectedBusiness(data?.businesses[0]?.id)
    }
    getData()
  }, [authUser])

  useEffect(() => {

    getSalaryData()
  }, [selectedBusiness])

  const getSalaryData = async () => {
    const { data } = await getSalary(selectedBusiness)
    setBusinessSalary(data.salary.filter((sal) => sal.status === "generated"))
    setFilteredSalary(data.salary.filter((sal) => sal.status === "generated"))

  }
  const generateYears = (startYear, endYear) => {
    const years = [];
    for (let year = startYear; year <= endYear; year++) {
      years.push(year);
    }
    return years;
  };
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
  const selectedMonthName = months.find((m) => m.value === month)?.name || "";

  const currentYear = new Date().getFullYear();
  const startYear = currentYear - 105;
  const endYear = currentYear;
  const years = generateYears(startYear, endYear);

  const exportToExcel = () => {
    try {
      // Convert data to xlsx format
      const worksheet = XLSX.utils.json_to_sheet(businessSalary);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

      // Generate a Blob object containing the XLSX file
      const excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
      const blob = new Blob([excelBuffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8' });

      // Save the file using FileSaver.js
      saveAs(blob, 'exported_data.xlsx');
    } catch (error) {
      console.error('Error exporting to Excel:', error);
    }
  };
  const handleSearch = (e) => {

    if (e.target.value == '') {
      setFilteredSalary(businessSalary)
    } else {
      const filtered = businessSalary.filter(salary => salary.teamDetails.name.toLowerCase().includes(e.target.value.toLowerCase()));
      setFilteredSalary(filtered)

    }
  }
  useEffect(() => {

    const filtered = businessSalary.filter(salary => {
      const salaryMonth = parseInt(salary.month); 
      const salaryYear = parseInt(salary.year); 

      return salaryMonth === month+1 && salaryYear === year;
    });

    setFilteredSalary(filtered);
  }, [month, year])
  useEffect(() => {
    window.scrollTo(0, 0);
}, []);
  const handleApproveSalary = async (id) => {

    const tr = toast.loading("Submitting")
    try {
      const obj = {
        "status": "approved"
      }
      const { data } = await approveSalary(id, obj)
      toast.remove(tr)
      if (!data.status) return toast.error(data.message)
      toast.success(data.message)
      getSalaryData()
    } catch (error) {
      toast.error(error?.response?.data?.message)
    }
    toast.remove(tr)

  }
  return (
    <div className='w-full min-h-[100vh] shadow-lg m-3 p-3 md:px-10 text-[#575757] bg-white-A700'>
      <p className="font-ubuntu px-5 mt-5 font-medium text-[18px] uppercase mb-2">Salary</p>
      <div className='flex mt-10 md:flex-row flex-col '>
        <div className="relative flex items-center md:mb-12  mx-1 w-3/4">
          <input
            type="search"
            name="search"
            placeholder="Search Team Member Name"
            onChange={handleSearch}
            className=" w-full lg:min-w-[450px]  placeholder:text-[#575757]  rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
          />
          <img
            src="/images/serach-icon.png"
            alt="Search icon"
            className="absolute left-4  h-5 w-5 text-gray-400"
          />
        </div>
        <div className="flex h-[42px] gap-2 space-x-2 md:px-4">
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
      <div className='my-4  md:mx-5 mt-9'>
        {
          allbusinesses.map((business, index) => (
            <button
              key={business.id}
              className={`mr-4 mb-3 border-[#1B3B36] rounded-none ${(selectedBusiness === business.id) ? "bg-[#1B3B36] text-white-A700" : "bg-white-A700 text-[#1B3B36] "}`}
              onClick={() => { setSelectedBusiness(business.id) }}
            >
              {business.businessName}
            </button>
          ))
        }


      </div>
      <div className="flex justify-between items-center mb-4 mr-2">
        <p className="font-ubuntu px-5 mt-5 font-medium text-[18px] uppercase mb-2">Generate salary</p>
        <img src="/images/Exporttoexcel.png" alt="export" className='cursor-pointer' onClick={exportToExcel} />
      </div>
      {
        filteredSalary.length > 0 ? (
          <div className="my-10 overflow-x-auto m-2 shadow-xl rounded">
            <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
              <thead>
                <tr className=" text-center  text-[#575757] font-[200]    text-[18px] font-ubuntu  h-[85px]">
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted"></th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted ">Name</th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted ">Total Working
                    Days</th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted ">Total Served
                    Services</th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Total Salary
                    Generated</th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Review
                    details</th>
                  <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted"></th>
                </tr>
              </thead>
              <tbody>
                {
                  filteredSalary.map((salary, index) => (
                    <tr key={index} className="text-center border-b-[2px] border-[#D9D9D9] border-dotted text-[#6B6B6B] font-ubuntu h-[85px] ">
                      <td className="p-3 flex justify-center items-center relative">
                        <img src={`https://tattoo.shellcode.cloud${salary.teamDetails.avatar}`} alt="" className="rounded-full w-[46px] aspect-square mt-2 " />
                      </td>
                      <td className="p-3 ">{salary.teamDetails.name}</td>
                      <td className="p-3 ">{salary.totalWorkingDays}</td>
                      <td className="p-3 ">{salary.totalServiceServed}</td>
                      <td className="p-3  ">{salary.teamDetails.basicSalary}</td>
                      <td className="p-3 md:pl-16 pl-8">
                        <Link to={`/admin/team/${salary.teamDetails.id}`}>
                          <img
                            className="cursor-pointer"
                            src="/images/eye.png"
                            alt=""
                          /></Link>

                      </td>
                      <td className="p-3 ">
                        <button onClick={() => { handleApproveSalary(salary.id) }} className='w-[116px] bg-[#00704A] p-3 text-white-A700'>
                          Approve
                        </button>
                      </td>

                    </tr>
                  ))
                }

              </tbody>
            </table>

          </div>
        ) : (
          <p className="text-red-700 text-center text-[20px]">NO DATA FOUND</p>
        )
      }

    </div>
  )
}
