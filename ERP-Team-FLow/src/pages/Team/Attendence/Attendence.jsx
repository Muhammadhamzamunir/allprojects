import React, { useEffect, useState } from "react";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import AttendenceTable from "../../../components/Attendence Table/AttendenceTable";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { leaveRequest } from "../../../apis";
import toast from "react-hot-toast";

const Attendance = () => {
  const { authUser } = useContext(AuthContext);
  const [selectedToDate, setSelectedToDate] = useState(null);
  const [selectedFromDate, setSelectedFromDate] = useState(null);
  const [datePickers, setDatePickers] = useState({
    fromDate: false,
    toDate: false,
  });

  const [leaveType, setLeaveType] = useState("");
  const [reason, setReason] = useState("");

  const toggleDatePicker = (pickerName) => {
    setDatePickers((prevState) => ({
      ...prevState,
      [pickerName]: !prevState[pickerName],
    }));
  };


  const handleLeaveSubmit =async () => {
    if(!leaveType || !selectedFromDate?.toLocaleDateString() || !selectedToDate?.toLocaleDateString()|| !reason){
      return toast.error("please Fill All Fields");
    }else{
     if(selectedFromDate.toISOString().split('T')[0] <= selectedToDate.toISOString().split('T')[0]){
      const tr = toast.loading("Submitting Leave")
      const obj=
        {
          "adminId": authUser.user.adminId,
          "teamId": authUser.user.id,
          "leaveType": leaveType, 
          "startDate": selectedFromDate.toISOString().split('T')[0],
          "endDate": selectedToDate.toISOString().split('T')[0],
          "reason": reason
      }
   
      const {data} = await leaveRequest(obj)
      toast.remove(tr)
      toast.success(data.message)}else{
        toast.error("The start date must be earlier than the end date.");

      }
    }
    
  };
  return (
    <div>
      <Helmet>
        <title>Attendance | Team</title>
      </Helmet>
     
      <div className="py-3 px-2">
        <div className="bg-white-A700 min-h-screen  p-8">
          <div className="shadow rounded-md">
            <div className="flex justify-end items-center  md:mx-8">
              <img src="/images/Exporttoexcel.png" alt="export" />
            </div>
            <AttendenceTable/>
          </div>
          <div className="shadow-xl rounded my-8 p-4 bg-white-A700">
                <h3 className="text-xl font-ubuntu font-bold mb-4">
                  Update Leave
                </h3>
                <div className="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-4 items-center p-5">
                  <select
                    id="expenseType"
                    className="lg:col-span-2 shadow-xl font-ubuntu h-[45px] border-0"
                    value={leaveType}
                    onChange={(e) => setLeaveType(e.target.value)}
                    style={{ textAlignLast: 'left' }}
                  >
                    <option value="" disabled>Select Leave Type</option>
                    <option value="Paid">Paid</option>
                    <option value="Earned">Earned</option>
                    <option value="Sick">Sick</option>
                  </select>
                  <div
                    className="w-full"
                    style={{ position: "relative", display: "inline-block" }}
                  >
                    <button
                      type="button"
                      className="mt-1 block w-full bg-white shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[45px] border-0"
                      onClick={() => toggleDatePicker("fromDate")}
                    >
                      <span className="flex items-center justify-between">
                        {selectedFromDate ? (
                          <span>{selectedFromDate.toLocaleDateString()}</span>
                        ) : (
                          <span>From Date</span>
                        )}
                        <span className="mx-3">
                          <img
                            src="/images/selectdate.png"
                            className="h-[17px] w-[17px]"
                            alt="datepicker img"
                          />
                        </span>
                      </span>
                    </button>
                    {datePickers.fromDate && (
                      <div
                        style={{
                          position: "absolute",
                          top: "30px",
                          zIndex: 1,
                        }}
                        className="mt-8"
                      >
                        <DatePicker
                          selected={selectedFromDate}
                          onChange={(selectedFromDate) => {
                            setSelectedFromDate(selectedFromDate);
                            toggleDatePicker("fromDate");
                          }}
                          inline
                        />
                      </div>
                    )}
                  </div>
                  <div
                    className="w-full"
                    style={{ position: "relative", display: "inline-block" }}
                  >
                    <button
                      type="button"
                      className="mt-1 block w-full bg-white shadow-xl text-left text-[16px] cursor-pointer font-ubuntu h-[45px] border-0"
                      onClick={() => toggleDatePicker("toDate")}
                    >
                      <span className="flex items-center justify-between">
                        {selectedToDate ? (
                          <span>{selectedToDate.toLocaleDateString()}</span>
                        ) : (
                          <span>To Date</span>
                        )}
                        <span className="mx-3">
                          <img
                            src="/images/selectdate.png"
                            className="h-[17px] w-[17px]"
                            alt="datepicker img"
                          />
                        </span>
                      </span>
                    </button>
                    {datePickers.toDate && (
                      <div
                        style={{
                          position: "absolute",
                          top: "30px",
                          zIndex: 1,
                        }}
                        className="mt-8"
                      >
                        <DatePicker
                          selected={selectedToDate}
                          onChange={(selectedToDate) => {
                            setSelectedToDate(selectedToDate);
                            toggleDatePicker("toDate");
                          }}
                          inline
                        />
                      </div>
                    )}
                  </div>
                </div>
                <div className="font-ubuntu flex flex-col my-2 p-5">
                  <textarea
                    placeholder="Reason of Leave"
                    name="reasonofleave"
                    id="reasonofleave"
                    className="shadow-xl font-ubuntu border-0 my-4"
                    value={reason}
                    onChange={(e) => setReason(e.target.value)}
                    rows={4}
                  ></textarea>
                </div>
                <div className="p-5">
                  <button
                    onClick={handleLeaveSubmit}
                    className="px-4 py-2 bg-[#1b3b36] text-white-A700 rounded"
                  >
                    SUBMIT
                  </button>
                </div>
              </div> 
        </div>
      </div>

       
    </div>
  )
};
export default Attendance;


  
  




