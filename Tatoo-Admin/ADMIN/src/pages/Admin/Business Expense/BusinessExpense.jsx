
import React from "react";
import { useState, useEffect, useContext, useRef } from "react";
import { FiUpload } from "react-icons/fi";
import { FiArrowDown, FiEdit, FiDownload, FiChevronDown } from "react-icons/fi";
import { getBusinessExpense } from "../../../apis";
import AuthContext from "../../../contexts/AuthContext";
import { addBusinessExpense, getBusinesses, UploadFile, getTeamOfBusiness } from "../../../apis";
import toast from "react-hot-toast";
import { updateBusinessExpense } from "../../../apis";
import * as XLSX from "xlsx";
import { saveAs } from "file-saver";
export default function BusinessExpense() {
  const { authUser } = useContext(AuthContext);
  const [businesses, setBusinesses] = useState([]);
  const [selectedBusiness, setSelectedBusiness] = useState(null);
  const [type, setType] = useState("");
  const [amount, setAmount] = useState("");
  const [name, setName] = useState("");
  const [image, setImage] = useState(null);
  const [image2, setImage2] = useState(null);
  const [description, setDescription] = useState("");
  const [expenses, setExpenses] = useState([]);
  const [isOpen, setIsOpen] = useState(false);
  const [expenseId, setExpenseId] = useState("");
  const [searchTerm, setSearchTerm] = useState('');
  const [filteredExpenses, setFilteredExpenses] = useState([]);
  const [expenseId2, setExpenseId2] = useState("");
  const [type2, setType2] = useState("");
  const [selectedBusiness2, setSelectedBusiness2] = useState(null);
  const [name2, setName2] = useState("");
  const [amount2, setAmount2] = useState("");
  const [description2, setDescription2] = useState("");
  const [imageName, setImageName] = useState("");
  const [isImageSelected, setIsImageSelected] = useState(false);
  const [imageName2, setImageName2] = useState("");
  const [isImageSelected2, setIsImageSelected2] = useState(false);
  const handleEditClick = (expense) => {
    setIsOpen(true);
    setExpenseId2(expense.id);
    setType2(expense.type);
    setSelectedBusiness2(expense.businessId);
    setName2(expense.name);
    setAmount2(expense.amount);
    setDescription2(expense.description);
    setIsImageSelected2(!!expense.invoice);
    setImageName2(expense.invoice || "");
  };

  useEffect(() => {
    setFilteredExpenses(expenses);
  }, [expenses]);

  const handleSearchChange = (e) => {
    setSearchTerm(e.target.value);
    if (e.target.value == '') {
      setFilteredExpenses(expenses);
    } else {
      const filtered = expenses.filter(expense => expense.business.businessName.toLowerCase().includes(e.target.value.toLowerCase()));
      setFilteredExpenses(filtered);

    }

  };



  const exportToExcel = () => {
    try {
      const worksheet = XLSX.utils.json_to_sheet(expenses);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");

      const excelBuffer = XLSX.write(workbook, {
        bookType: "xlsx",
        type: "array",
      });
      const blob = new Blob([excelBuffer], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8",
      });

      saveAs(blob, "exported_data.xlsx");
    } catch (error) {
      console.error("Error exporting to Excel:", error);
    }
  };

  const [teams2, setTeams2] = useState([]);
  const [selectedTeamId2, setSelectedTeamId2] = useState(null);
  useEffect(() => {
    const getData = async () => {
      const { data } = await getTeamOfBusiness(selectedBusiness2)
      setTeams2(data.teams);

    }
    getData();
  }, [selectedBusiness2])
  const handleUpdate = async () => {
  
    if(!selectedTeamId2||!name2||!amount2||!selectedBusiness2 ||!type2 ||!description2){
     return toast.error("Fill all fileds")
    }
    try {
      let imageUrl = imageName2;
      if (image2) {
        const imageFormData = new FormData();
        imageFormData.append("file", image2);
        const imageUploadResponse = await UploadFile(imageFormData);
        imageUrl = imageUploadResponse.data.fileUrl;
      }

      const data = {
        adminId: authUser.user.id,
        businessId: parseInt(selectedBusiness2),
        name: name2,
        type: type2,
        description: description2,
        amount: parseFloat(amount2),
        invoice: imageUrl,
        teamId: parseInt(selectedTeamId2)
      };
     
      updateBusinessExpense(expenseId2, data, {}, {})
        .then((response) => {
          toast.success("Business updated successfully");
          getData()
          setIsOpen(false);
        })
        .catch((error) => {
          console.error(
            "Error updating expense:",
            error.response ? error.response.data : error.message
          );
        });
    } catch (error) {
      toast.error("Failed to update expense. Please try again.");
    }
  };


  useEffect(() => {
    getData()
  }, [authUser]);

  const getData = async () => {
    if (authUser && authUser.user && authUser.user.id) {
      getBusinessExpense(authUser.user.id)
        .then((response) => {
          setExpenses(response.data.expenses.sort((a, b) => b.id - a.id));
        })
        .catch((error) => {
          console.error("Error fetching business expenses:", error);
          setExpenses([]);
        });
    }
  }

  useEffect(() => {
    if (authUser && authUser.user && authUser.user.id) {
      getBusinesses(authUser.user.id)
        .then((response) => {
          const data = response.data;

          if (Array.isArray(data.businesses)) {
            setBusinesses(data.businesses);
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
  const [teams, setteams] = useState([]);
  const [selectedTeamId, setSelectedTeamId] = useState(null);
  useEffect(() => {
    const getTeams = async () => {
      const { data } = await getTeamOfBusiness(selectedBusiness);
      setteams(data.teams);

    }
    getTeams()
  }, [selectedBusiness])

  const validateForm = () => {
    if (!type || !selectedBusiness || !amount || !image || !description || !selectedTeamId) {
      toast.error("All fields are required");
      return false;
    }
    return true;
  };

  const handleSave = async () => {
    const isValid = validateForm();
    if (isValid) {
      try {
        const imageFormData = new FormData();
        imageFormData.append("file", image);
        const imageUploadResponse = await UploadFile(imageFormData);

        const data = {
          adminId: authUser.user.id,
          businessId: parseInt(selectedBusiness),
          teamId: parseInt(selectedTeamId),
          name: name,
          type: type,
          description: description,
          amount: parseFloat(amount),
          invoice: imageUploadResponse.data.fileUrl,
        };

      

        const response = await addBusinessExpense(data);

        if (response.status === 201) {
          toast.success("Expense added successfully!");
          setType("");
          // setSelectedBusiness("");
          setAmount("");
          setImage(null);
          setDescription("");
          setImageName("");
          setIsImageSelected(false);
          getData()
        } else {
          toast.error("Failed to add expense. Please try again.");
        }
      } catch (error) {
        console.error(
          "Error adding expense:",
          error.response ? error.response.data : error.message
        );
        toast.error("Failed to add expense. Please try again.");
      }
    }
  };
  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);
  const currentDate = new Date();
  const [month, setMonth] = useState(currentDate.getMonth());
  const [year, setYear] = useState(currentDate.getFullYear());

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
  const invoice2 = useRef(null)
  const currentYear = new Date().getFullYear();
  const startYear = currentYear - 105;
  const endYear = currentYear;
  const years = generateYears(startYear, endYear);

  const invoice = useRef(null);
  const handleInvoiceClick = () => {
    invoice.current.click();
  };
  const handleInvoiceClick2 = () => {
    invoice2.current.click();
  };

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setImage(file);
      setImageName(file.name);
      setIsImageSelected(true);
    }
  };
  const handleFileChange2 = (e) => {
    const file = e.target.files[0];
    if (file) {
      setImage2(file);
      setImageName2(file.name);
      setIsImageSelected2(true);
    }
  };
  // const handleDownload = (invoiceUrl) => {
  //   const link = document.createElement('a');
  //   link.href = invoiceUrl;
  //   link.download = 'invoice';
  //   document.body.appendChild(link);
  //   link.click();
  //   document.body.removeChild(link);
  // };

  useEffect(() => {
    const filtered = expenses.filter(expense => {
      const expenseDate = new Date(expense.createdAt);
      const expenseMonth = expenseDate.getMonth();
      const expenseYear = expenseDate.getFullYear();

      return expenseMonth === month && expenseYear === year;
    });

    setFilteredExpenses(filtered);

  }, [month, year, expenses]);

  return (
    <>
      <div className="p-6 bg-white-A700">
        <div className="font-ubuntu font-[500] ">ADD BUSINESS EXPENSE</div>
        <div className="p-6 mt-4 bg-[#F7F7F7]">
          <div className="flex items-center m-4">
            <input
              id="type-fine"
              type="checkbox"
              value="fine"
              className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
              checked={type === "fine"}
              onChange={() => setType("fine")}
            />
            <label
              htmlFor="type-fine"
              className="ms-2 text-sm font-medium text-gray-900"
            >
              FINE
            </label>
            <div className="flex items-center ml-16">
              <input
                id="type-reward"
                type="checkbox"
                value="reward"
                className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
                checked={type === "reward"}
                onChange={() => setType("reward")}
              />
              <label
                htmlFor="type-reward"
                className="ms-2 text-sm font-medium text-gray-900"
              >
                REWARD
              </label>
            </div>
            <div className="flex items-center ml-16">
              <input
                id="type-advance"
                type="checkbox"
                value="advance"
                className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
                checked={type === "advance"}
                onChange={() => setType("advance")}
              />
              <label
                htmlFor="type-advance"
                className="ms-2 text-sm font-medium text-gray-900"
              >
                ADVANCE
              </label>
            </div>
          </div>
          <div className="m-4">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              <div className="flex flex-col">
                <label className="mt-8 font-[500] font-ubuntu">
                  SELECT BUSINESS
                </label>
                <select
                  className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                  value={selectedBusiness}
                  onChange={(e) => setSelectedBusiness(e.target.value)}
                >
                  <option value="" disabled selected>Select Business</option>
                  {businesses.length > 0 ?
                    businesses.map((business) => (
                      <option key={business.id} value={business.id}>
                        {business.businessName}
                      </option>
                    )) : <option disabled>No Business Found</option>
                  }
                </select>
              </div>

              <div className="flex flex-col">
                <label className="mt-8 font-[500] font-ubuntu">TEAM NAME</label>

                <select
                  className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                  value={selectedTeamId}
                  onChange={(e) => {
                    const selectedIndex = e.target.selectedIndex;
                    const selectedOption = e.target.options[selectedIndex];
                    const dataInfo = selectedOption.getAttribute('data-info');
                    setSelectedTeamId(e.target.value)
                    setName(dataInfo);

                  }

                  }
                >
                  <option value="" disabled selected>Select Team Member</option>
                  {teams.length > 0 ?
                    teams.map((team) => (
                      <option key={team.id} value={team.id} data-info={team.name}>
                        {team.name}
                      </option>
                    )) : <option disabled>{selectedBusiness ? "No Team Found" : "Select Business First"}</option>
                  }
                </select>


              </div>

              <div className="flex flex-col">
                <label className="mt-8 font-[500] font-ubuntu">
                  TOTAL AMOUNT
                </label>
                <input
                  type="number"
                  className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                  value={amount}
                  onChange={(e) => setAmount(e.target.value)}
                />
              </div>

              <div className="flex flex-col">
                <label className="mt-8 font-[500] font-ubuntu">
                  UPLOAD IMAGE
                </label>
                <div
                  className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded flex justify-center items-center cursor-pointer border-none shadow-lg mt-2"
                  onClick={handleInvoiceClick}
                >
                  {isImageSelected ? (
                    <span className="ml-2">{imageName}</span>
                  ) : (
                    <span>
                      <FiUpload />
                    </span>
                  )}
                  <input
                    type="file"
                    multiple={false}
                    ref={invoice}
                    style={{ display: "none" }}
                    onChange={handleFileChange}
                  />
                </div>
              </div>

              <div className="flex flex-col">
                <label className="mt-8 font-[500] font-ubuntu">
                  DESCRIPTION
                </label>
                <input
                  type="text"
                  className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                  value={description}
                  onChange={(e) => setDescription(e.target.value)}
                />
              </div>
            </div>

            <div className="flex justify-center items-center mt-12">
              <button
                className="w-[113px] h-[34px] bg-[#1B3B36] text-white-A700 font-ubuntu font-[500]"
                onClick={handleSave}
              >
                Save
              </button>
            </div>
          </div>
        </div>
        <div className="flex justify-between mt-5 items-center">
          <div className="font-ubuntu font-[500]">ALL BUSINESS EXPENSE</div>
          <img
            src="/images/Exporttoexcel.png"
            alt=""
            className=" w-[150px] cursor-pointer"
            onClick={exportToExcel}
          />
        </div>
        <div className="flex mt-10">
          <div className="relative flex items-center mb-12  mx-1 w-3/4">
            <input
              type="search"
              name="search"
              value={searchTerm}
              onChange={handleSearchChange}
              placeholder="Search business name"
              className="w-full lg:min-w-[450px] placeholder:text-[#575757] rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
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
        {isOpen && (
          <div className="fixed inset-0 flex items-center bg-black-900 justify-center z-50 bg-black bg-opacity-50">
            <div className="bg-white-A700 p-6 rounded shadow-lg z-50   max-h-[80vh] overflow-y-auto">
              <div className="font-ubuntu font-[400] mb-4">
                EDIT BUSINESS EXPENSE
              </div>

              <div className="flex items-center mb-4">
                <input
                  id="type-fine"
                  type="checkbox"
                  value="fine"
                  className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
                  checked={type2 === "fine"}
                  onChange={() => setType2("fine")}
                />
                <label
                  htmlFor="type-fine"
                  className="ms-2 text-sm font-medium text-gray-900"
                >
                  FINE
                </label>
                <div className="flex items-center ml-16">
                  <input
                    id="type-reward"
                    type="checkbox"
                    value="reward"
                    className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
                    checked={type2 === "reward"}
                    onChange={() => setType2("reward")}
                  />
                  <label
                    htmlFor="type-reward"
                    className="ms-2 text-sm font-medium text-gray-900"
                  >
                    REWARD
                  </label>
                </div>
                <div className="flex items-center ml-16">
                  <input
                    id="type-advance"
                    type="checkbox"
                    value="advance"
                    className="w-[23px] h-[22px] text-blue-600 border-gray-300 rounded"
                    checked={type2 === "advance"}
                    onChange={() => setType2("advance")}
                  />
                  <label
                    htmlFor="type-advance"
                    className="ms-2 text-sm font-medium text-gray-900"
                  >
                    ADVANCE
                  </label>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div className="flex flex-col">

                  <label className="mt-8 font-[400] font-ubuntu">
                    SELECT BUSINESS
                  </label>
                  <select
                    className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                    value={selectedBusiness2}
                    onChange={(e) => setSelectedBusiness2(e.target.value)}
                  >
                    <option value="">Select Business</option>
                    {businesses.map((business) => (
                      <option key={business.id} value={business.id}>
                        {business.businessName}
                      </option>
                    ))}
                  </select>
                </div>

                <div className="flex flex-col">
                  <label className="mt-8 font-[400] font-ubuntu">
                    SELECT TEAM
                  </label>
                  <select
                    className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                    value={name2}
                    onChange={(e) => {
                      const selectedIndex = e.target.selectedIndex;
                      const selectedOption = e.target.options[selectedIndex];
                      const dataInfo = selectedOption.getAttribute('data-info');
                     
                      setSelectedTeamId2(dataInfo)
                      setName2(e.target.value);

                    }

                    }
                  >
                    <option value={null}>{selectedBusiness2 ? "" : "Select Business First"}</option>
                    {teams2.length > 0 &&
                      teams2.map((team) => (
                        <option key={team.id} value={team.name} data-info={team.id} onClick={() => {
                          
                          setSelectedTeamId2(team.id)
                          setName2(team.name)
                        }}>
                          {team.name}
                        </option>
                      ))
                    }
                  </select>


                </div>

                <div className="flex flex-col">
                  <label className="mt-8 font-[400] font-ubuntu">
                    TOTAL AMOUNT
                  </label>
                  <input
                    type="number"
                    className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                    value={amount2}
                    onChange={(e) => setAmount2(e.target.value)}
                  />
                </div>

                <div className="flex flex-col">
                  <label className="mt-8 font-[400] font-ubuntu">
                    UPLOAD IMAGE
                  </label>
                  <div
                    className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded flex justify-center items-center cursor-pointer border-none shadow-lg mt-2"
                    onClick={handleInvoiceClick2}
                  >
                    {isImageSelected2 ? (
                      <span className="ml-2">{imageName2}</span>
                    ) : (
                      <span>
                        <FiUpload />
                      </span>
                    )}
                    <input
                      type="file"
                      multiple={false}
                      ref={invoice2}
                      style={{ display: "none" }}
                      onChange={handleFileChange2}
                    />
                  </div>
                </div>

                <div className="flex flex-col ">
                  <label className="mt-8 font-[400] font-ubuntu">
                    DESCRIPTION
                  </label>
                  <input
                    type="text"
                    className="p-3 font-ubuntu bg-white-A700 w-full h-[45px] rounded border-none shadow-lg mt-2"
                    value={description2}
                    onChange={(e) => setDescription2(e.target.value)}
                  />
                </div>
              </div>

              <div className="flex justify-center items-center mt-12 gap-6">
                <button
                  className="w-[113px]  bg-[#1B3B36] text-white-A700 font-ubuntu font-[500]"
                  onClick={handleUpdate}
                >
                  Update
                </button>
                <button
                  className="w-[113px]  border-[#1B3B36] text-[#1B3B36] font-ubuntu font-[500]"
                  onClick={() => {
                    setIsOpen(false)
                  }}
                >
                  Cancel
                </button>
              </div>

            </div>
          </div>
        )}
        <div className="relative overflow-x-auto border shadow">
          <table className="w-full font-normal text-left rtl:text-right  text-gray-500 table-auto">
            <thead className="text-xs border-b text-[#575757] font-ubuntu font-[400]">
              <tr>
                <th scope="col" className="px-4 py-8"></th>
                <th scope="col" className="px-4 py-8">
                  Name
                </th>
                <th scope="col" className="px-4 py-8">
                  Business Name
                </th>
                <th scope="col" className="px-4 py-8">
                  Expense Type
                </th>
                <th scope="col" className="px-4 py-8">
                  Amount
                </th>
                <th scope="col" className="px-4 py-8">
                  Invoice
                </th>
                <th scope="col" className="px-4 py-8">
                  Edit
                </th>
              </tr>
            </thead>
            <tbody>
              {
                filteredExpenses.length > 0 ? filteredExpenses.map((expense, index) => (
                  <tr key={index} className="bg-white border-b text-[#000000]">
                    <td className=""></td>
                    <td className="px-4 py-8">{expense.name}</td>
                    <td className="px-4 py-8">{expense.business.businessName}</td>
                    <td className="px-4 py-8">{expense.type}</td>
                    <td className="px-4 py-8">{expense.amount}</td>
                    <td className="px-4 py-8 flex gap-3 items-center">
                      <img
                        src="/images/pdf.png"
                        // src={expense.invoice}
                        alt="Invoice"
                        className="w-[19px]"
                      />
                      <span>INVOICE</span>
                      <span
                        className="cursor-pointer"
                      // onClick={() => handleDownload(expense.invoice)}
                      >
                        <a href={`https://tattoo.shellcode.cloud${expense.invoice}`} target="_blank"><FiDownload /></a>
                      </span>
                    </td>
                    <td
                      className="px-4 py-8 cursor-pointer"
                      onClick={() => handleEditClick(expense)}
                    >
                      <FiEdit />
                    </td>
                  </tr>
                )) : (
                  <tr ><td className="text-red-500 text-[20px] text-center my-6">NO RECORD FOUND  </td></tr>
                )
              }
            </tbody>
          </table>
        </div>

      </div>
    </>
  );
}
