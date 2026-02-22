import React, { useState, useEffect, useContext } from "react";
import { FiChevronDown, FiChevronUp } from "react-icons/fi";
import { getTeamPerformance, getBusinesses } from "../../../apis";
import AuthContext from "../../../contexts/AuthContext";
import { tr } from "date-fns/locale";
import * as XLSX from 'xlsx';
import { saveAs } from 'file-saver';
import { set } from "lodash";
export default function TeamPerformance() {
  const { authUser } = useContext(AuthContext);
  const currentDate = new Date();
  const [month, setMonth] = useState(currentDate.getMonth());
  const [year, setYear] = useState(currentDate.getFullYear());
  const [businesses, setBusinesses] = useState([]);
  const [selectedBusiness, setSelectedBusiness] = useState(1);
  const [attendance, setAttendance] = useState([]);
  const [paymentModeTotal, setPaymentModeTotal] = useState(null);
  const [bonusData, setBonusData] = useState({});
  const [serviceServedPayoutData, setServiceServedPayoutData] = useState([]);
  const [advanceDetailsData, setAdvanceDetailsData] = useState([]);
  const [finalCalculationData, setFinalCalculationData] = useState([]);
  const [totalEarningofTeamMember, setTotalEaringofTeamMember] = useState([]);
  const [totalSale, setTotalSale] = useState();
  const [targetChart, settargetChart] = useState([]);
  const [bonusX, setbonusX] = useState("0x")
  // Dropdown state
  const [openDropdown, setOpenDropdown] = useState(null);

  useEffect(() => {
    if (authUser && authUser.user && authUser.user.id) {
      getBusinesses(authUser.user.id)
        .then((response) => {
          const data = response.data;
          if (Array.isArray(data.businesses)) {
            setBusinesses(data.businesses);
            setSelectedBusiness(data.businesses[0]?.id)
          } else {
            console.error("Expected array but got:", data);
            setBusinesses([]);
          }
        })
        .catch((error) => {
          console.error("Error fetching businesses:", error);
          setBusinesses([]);
        });
    }
  }, [authUser]);
  const [completeDataForExcel, setCompleteDataforExcel] = useState(null);
  const fetchData = async (businessId) => {

    try {
      const response = await getTeamPerformance(
        authUser.user.id,
        businessId,
        month + 1,
        year
      );
      const team = response.data.data;
      setCompleteDataforExcel(team);
      setAttendance(team.attendanceData);
      setbonusX(team.bonusValue);
      settargetChart(team.targetChart)
      setPaymentModeTotal(team.paymentModeTotal);
      setBonusData(team.bonusData);
      setServiceServedPayoutData(team.serviceServedPayoutData);
      setAdvanceDetailsData(team.advanceDetailsData);
      setFinalCalculationData(team.finalCalculationData);
      setTotalSale(team.totalSale);
    } catch (err) {
      console.error(err);
    }
  };

  useEffect(() => {

    fetchData(selectedBusiness);
  }, [selectedBusiness, month, year]);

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

  const currentYear = new Date().getFullYear();
  const startYear = currentYear - 105;
  const endYear = currentYear;
  const years = generateYears(startYear, endYear);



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
              style={{
                width: `${(segment.percentage / totalPercentage) * 100}%`,
              }}
            ></div>
          ))}
        </div>
      </div>
    );
  };
  const exportToExcel = () => {
    try {
      // Flatten the completeDataForExcel
      const flatData = flattenData(completeDataForExcel);

      // Convert data to xlsx format
      const worksheet = XLSX.utils.json_to_sheet(flatData);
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

  const flattenData = (data) => {
    let flatArray = [];

    if (Array.isArray(data.targetChart)) {
      data.targetChart.forEach(item => {
        const { targets, commissions, teamPerformanceTargets, individualPerformanceTargets, ...rest } = item;

        if (Array.isArray(targets)) {
          targets.forEach(target => {
            flatArray.push({ ...rest, ...target });
          });
        }

        if (Array.isArray(commissions)) {
          commissions.forEach(commission => {
            flatArray.push({ ...rest, ...commission });
          });
        }

        if (Array.isArray(teamPerformanceTargets)) {
          teamPerformanceTargets.forEach(target => {
            flatArray.push({ ...rest, ...target });
          });
        }

        if (Array.isArray(individualPerformanceTargets)) {
          individualPerformanceTargets.forEach(target => {
            flatArray.push({ ...rest, ...target });
          });
        }
      });
    }

    if (Array.isArray(data.attendanceData)) {
      data.attendanceData.forEach(item => {
        flatArray.push({ ...item });
      });
    }

    if (Array.isArray(data.serviceServedPayoutData)) {
      data.serviceServedPayoutData.forEach(item => {
        flatArray.push({ ...item });
      });
    }

    if (Array.isArray(data.finalCalculationData)) {
      data.finalCalculationData.forEach(item => {
        flatArray.push({ ...item });
      });
    }

    // Add the rest of the properties (single objects or primitives)
    flatArray.push({
      bonusValue: data.bonusValue,
      totalSale: data.totalSale,
      paymentModeTotalCash: data.paymentModeTotal.cash,
      paymentModeTotalCard: data.paymentModeTotal.card,
      paymentModeTotalUpi: data.paymentModeTotal.upi,
      paymentModeTotalOther: data.paymentModeTotal.other,
      bonusDataBusiness: data.bonusData.business,
      bonusDataBonus: data.bonusData.bonus,
      bonusDataTeamBonus: data.bonusData.teamBonus,
    });

    return flatArray;
  };

  const handleDropdownClick = (dropdown) => {
    setOpenDropdown((prev) => (prev === dropdown ? null : dropdown));
  };
  const calculateSegments = (targets) => {
    const colors = ["bg-[#510B79]", "bg-[#FFE45F]", "bg-[#FB8A2E]"];
    const segments = (targets.slice(0, 3) || []).map((target, index) => ({
      percentage: parseFloat(target?.obtainPercent) || 0,
      color: colors[index],
    }));
    while (segments.length < 3) {
      segments.push({ percentage: 0, color: "bg-gray-200" });
    }

    return segments;
  };

  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);


  return (
    <>
      <div className="bg-white-A700 m-2 p-4 rounded">
        <div className="flex p-2">

          <div className="flex h-[42px] w-full justify-end gap-2 space-x-2 md:px-4">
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
        <div className="flex p-2 gap-4">
          <div className="flex p-2 gap-2 flex-wrap">
            {businesses.map((business) => (
              <button
                key={business.id}
                className={`font-ubuntu font-normal border-1 ${selectedBusiness === business.id
                  ? "bg-[#1B3B36] text-white-A700"
                  : "border-[#1B3B36] text-[#1B3B36]"
                  }`}
                onClick={() => setSelectedBusiness(business.id)}
              >
                {business?.businessName}
              </button>
            ))}
          </div>
        </div>
        <div className="mt-5 overflow-x-auto md:px-4 md:pr-8">
          <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
            <thead>
              <tr className="border-b text-center text-[#6B6B6B] border-dotted border-[#D9D9D9] text-[16px] font-ubuntu font-medium h-[85px]">
                <th className="p-3"></th>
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
                <th className="p-3 w-6">Bonus</th>
              </tr>
            </thead>
            <tbody>
              {targetChart.length > 0 ? targetChart.map((business, index) => {

                const allTargets = business.targets.flatMap((b) => b.targets || [b]);
                const segments = calculateSegments(allTargets);
                // const totals = calculateTotals(allTargets);

                return (
                  <tr
                    key={index}
                    className="border-b py-16 text-center text-[#6B6B6B] border-dotted border-[#D9D9D9] font-ubuntu h-[85px]"
                  >
                    <td className="p-3">{businesses.find((bus) => bus.id === selectedBusiness)?.businessName}</td>
                    <td className="" colSpan="3">
                      <StackedProgressBar segments={segments} />
                    </td>
                    <td className="p-3 whitespace-nowrap">{business.bonus|| '0.0'}</td>
                  </tr>
                );
              }) : (
                <tr className="text-red-500 uppercase text-center py-16">
                  <td className="text-center py-16"></td>

                  <td className="text-center py-16"></td>
                  <td className="text-center py-16">NO RECORD FOUND</td>


                </tr>
              )}
            </tbody>
          </table>
        </div>

        <div className="flex mt-4 justify-between p-3">
          <p className="shadow-lg font-ubuntu font-[500] bg-white-A700 text-[#6B6B6B] p-3 px-16">
            TOTAL SALES <span className="mx-3 text-[22px] text-[#000000]">
              {totalSale}
            </span>
          </p>
          <img src="/images/Exporttoexcel.png" alt="" className="h-[31px] cursor-pointer" onClick={exportToExcel} />
        </div>
        <div className="container mx-auto p-4">
          <div className="p-4 shadow-lg rounded ">
            <div className="flex items-center justify-between">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">ATTENDANCE</p>
              <button
                className="flex items-center justify-center bg-white-A700 border-0 hover:border-0"
                onClick={() => handleDropdownClick("attendance")}
              >
                {openDropdown === "attendance" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "attendance" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full border-collapse table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">Team</th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Total HRS
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        PERFORMED HRS
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        LEAVE
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        WEEK OFF
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    {attendance.length > 0 ? attendance.map((record, index) => (
                      <tr key={index} className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                          {record.teamName}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.totalHrs}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.performedHrs}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.totalLeave}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.weekOff}
                        </td>
                      </tr>
                    )) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16">NO RECORD FOUND</td>


                      </tr>
                    )
                    }
                  </tbody>
                </table>
              </div>
            )}
          </div>

          <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">
                PAYMENT MODE TOTAL
              </p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("paymentModeTotal")}
              >
                {openDropdown === "paymentModeTotal" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "paymentModeTotal" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      {
                        paymentModeTotal ? (
                          Object.entries(paymentModeTotal).map(([mode, amount], index) => (
                            <th key={index} className="font-ubuntu text-[16px] uppercase p-6 text-[#575757] ]">
                              {mode}
                            </th>
                          ))

                        ) : (
                          <>
                            <td className="text-center py-16"></td>


                            <td className="text-center py-16 text-red-600 uppercase">NO RECORD FOUND</td></>
                        )
                      }
                    </tr>
                  </thead>
                  <tbody>
                    <tr className="border-b-[1px] border-b-[#A5A5A5] text-center">
                      {paymentModeTotal && Object.entries(paymentModeTotal).map(
                        ([mode, amount], index) => (
                          <td key={index} className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                            {amount}
                          </td>
                        )
                      )}
                    </tr>
                  </tbody>
                </table>
              </div>
            )}
          </div>

          <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">BONUS DATA</p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("bonusData")}
              >
                {openDropdown === "bonusData" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "bonusData" && (
              <div className="overflow-x-auto mt-2">
                <div className="overflow-x-auto mt-2">
                  <table className="min-w-full border-collapse table-auto mx-auto">
                    <thead>
                      <tr className="border-b-[1px] border-b-[#A5A5A5]">
                        <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">Business</th>
                        <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                          Bonus
                        </th>
                        <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                          Team Bonus
                        </th>

                      </tr>
                    </thead>
                    <tbody>
                      <tr className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        {bonusData ? Object.entries(bonusData).map(([mode, amount], index) => (
                          <td key={index} className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                            {amount}
                          </td>

                        )) : (
                          <tr className="text-red-500 uppercase text-center py-16">
                            <td className="text-center py-16"></td>
                            <td className="text-center py-16">NO RECORD FOUND</td>

                          </tr>
                        )
                        }
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            )}

          </div>
          <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">
                SERVICE SERVED PAYOUT DATA
              </p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("serviceServedPayoutData")}
              >
                {openDropdown === "serviceServedPayoutData" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "serviceServedPayoutData" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full border-collapse table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">Name</th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Service
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Amount
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Cash
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Card
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        UPI
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Sale
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        Team Bonus
                      </th>

                    </tr>
                  </thead>
                  <tbody>
                    {serviceServedPayoutData.length > 0 ? serviceServedPayoutData.map((record, index) => (
                      <tr key={index} className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                          {record.name}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.service}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.amount}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.cash}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.card}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.upi}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.sale}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.teamBonus}
                        </td>

                      </tr>
                    )) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16">NO RECORD FOUND</td>


                      </tr>
                    )
                    }
                  </tbody>
                </table>
              </div>
            )}
          </div>




          {/* <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">
                TOTAL EARNINGS OF TEAM MEMBER
              </p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("totalEarningofTeamMember")}
              >
                {openDropdown === "totalEarningofTeamMember" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "totalEarningofTeamMember" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full border-collapse table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">TEAM</th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        partially paid
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        TOTAL
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        STUDIO
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        BONUS
                      </th>



                    </tr>
                  </thead>
                  <tbody>
                    {totalEarningofTeamMember.length > 0 ? totalEarningofTeamMember.map((record, index) => (
                      <tr key={index} className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                          {record.toBePaid}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.name}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.deduction}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.advance}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.basic}
                        </td>


                      </tr>
                    )) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16">NO RECORD FOUND</td>


                      </tr>
                    )
                    }
                  </tbody>
                </table>
              </div>
            )}
          </div> */}





          <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">
                ADVANCE DETAILS DATA
              </p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("advanceDetailsData")}
              >
                {openDropdown === "advanceDetailsData" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "advanceDetailsData" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full border-collapse table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">TEAM</th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        FINE
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        REWARD
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        ADVANCE
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        EXPENSE
                      </th>

                    </tr>
                  </thead>
                  <tbody>
                    {advanceDetailsData.length > 0 ? advanceDetailsData.map((record, index) => (
                      <tr key={index} className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                          {record.name}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.fine}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.advance}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.expense}
                        </td>


                      </tr>
                    )) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16">NO RECORD FOUND</td>


                      </tr>
                    )
                    }
                  </tbody>
                </table>
              </div>
            )}
          </div>

          <div className="p-4 shadow-lg rounded mt-4">
            <div className="flex items-center justify-between ">
              <p className="font-ubuntu text-[18px] text-[#575757] font-[500]">
                FINAL CALCULATION DATA
              </p>
              <button
                className="flex items-center justify-center bg-white-A700"
                onClick={() => handleDropdownClick("finalCalculationData")}
              >
                {openDropdown === "finalCalculationData" ? (
                  <FiChevronUp className="w-6 h-6 bg-white-A700" />
                ) : (
                  <FiChevronDown className="w-6 h-6 bg-white-A700" />
                )}
              </button>
            </div>
            {openDropdown === "finalCalculationData" && (
              <div className="overflow-x-auto mt-2">
                <table className="min-w-full border-collapse table-auto mx-auto">
                  <thead>
                    <tr className="border-b-[1px] border-b-[#A5A5A5]">
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">To BE PAID</th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        TEAM
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        DEDUCTION
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        ADVANCE
                      </th>
                      <th className="font-ubuntu text-[16px] uppercase p-4 text-[#575757] ]">
                        BASIC
                      </th>



                    </tr>
                  </thead>
                  <tbody>
                    {finalCalculationData.length > 0 ? finalCalculationData.map((record, index) => (
                      <tr key={index} className="text-center border-b-[1px] border-b-[#A5A5A5]">
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ">
                          {record.toBePaid}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.name}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.deduction}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.advance}
                        </td>
                        <td className="font-ubuntu text-[16px] uppercase p-6 text-[#000000] ]">
                          {record.basic}
                        </td>


                      </tr>
                    )) : (
                      <tr className="text-red-500 uppercase text-center py-16">
                        <td className="text-center py-16"></td>

                        <td className="text-center py-16"></td>
                        <td className="text-center py-16">NO RECORD FOUND</td>


                      </tr>
                    )
                    }
                  </tbody>
                </table>
              </div>
            )}
          </div>
        </div>
      </div>
    </>
  );
}

