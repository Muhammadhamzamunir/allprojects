import axios from "axios";
import config from "../config/config";

const http = axios.create({
  baseURL: config.apiUrl,
});

http.interceptors.request.use((config) => {
  config.headers["Authorization"] = localStorage.getItem("tcn");
  config.headers["VerifyMe"] = "RGVlcGFrS3VzaHdhaGE5Mzk5MzY5ODU0";
  return config;
});

// AUTH APIs
export const login = (data, params, headers) => {
  const phone = data.contact_number;
  return http.get(`team.find/${phone}`, { params, headers });
};
// User Detail
export const getUserDetail = (id, params, headers) => {
  return http.get(`team.get/${id}`, { params, headers });
};
//Todays Attendence Detail
export const getTodaysAttendenceDetail = (teamId, params, headers) => {
  return http.get(`attendance.get/${teamId}`, { params, headers });
};
//Appoinments
export const getAppointment = (teamId, params, headers) => {
  return http.get(`appointment.getAll/${teamId}`, { params, headers });
};
//Appoinment Detail
export const getAppointmentDetail = (id, params, headers) => {
  return http.get(`appointment.get/${id}`, { params, headers });
};
//Attendence
export const getAttendence = (teamId, params, headers) => {
  return http.get(`attendance.getAll/${teamId}`, { params, headers });
};
//Mark Attendence
export const markAttendence = (data, params, headers) => {
  return http.post(`attendance.mark`, data, { params, headers });
};
//Deactivate
export const deactivate = (id, params, headers) => {
  return http.get(`attendance.logout/${id}`, { params, headers });
};

export const getExpense = (id, params, headers) => {
  return http.get(`expenses.team/${id}`, { params, headers });
};

//Leave request
export const leaveRequest = (data, params, headers) => {
  return http.post(`leaveReq.ask`, data, { params, headers });
};
//update service Qty
export const updateServiceQTY = (data, params, headers) => {
  return http.put(`appointment.updateQuantity`, data, { params, headers });
};
//Generate Bill generateBill
export const generateBill = (data, params, headers) => {
  return http.post(`generateBill`, data, { params, headers });
};
//add Customer
export const addCustomer = (data, params, headers) => {
  return http.post(`addCustomer`, data, { params, headers });
};
// Upload Image(Invoice)
export const UploadFile = (data, params, headers) =>
  http.post("/upload", data, { params, headers });

//Add Expense
export const AddExpense = (data, params, headers) =>
  http.post("/expenses.create", data, { params, headers });
// Business Detail
export const getBusinessDetail = (businessId, params, headers) => {
  return http.get(`businesses.get/${businessId}`, { params, headers });
};
export const getTeamSalary = (id,month,year, params, headers) => {
    return http.get(`team.getSalary?id=${id}&month=${month}&year=${year}`, { params, headers });
  };
  export const getWages = (id,month,year, params, headers) => {
    return http.get(`team.getWages?id=${id}&month=${month}&year=${year}`, { params, headers });
  };
  export const getPayout = (id,month,year, params, headers) => {
    return http.get(`team.getEarning?id=${id}&month=${month}&year=${year}`, { params, headers });
  };
// Business Detail
export const getCoupons = (params, headers) => {
  return http.get(`team.coupons`, { params, headers });
};
//edit team member
export const editTeamMemberDetail = (id,data, params, headers) => {
  return http.put(`team.update/${id}`, data,{ params, headers });
};
export const signUp = (data, params, headers) =>
  http.post("/api/v1/user/create", data, { params, headers });
export const validateLogin = (params, headers) => true;
// export const validateLogin = (params, headers) => http.get("/api/v1/auth/validate", { params, headers });

// LOAN APPLICATION APIs
export const getAllLoanApplications = (params, headers) =>
  http.get("/api/v1/loan-application/allData", { params, headers });

export const getExcelLoanApplications = (params, headers) =>
  http.get("/api/v1/loan-application/datas", { params, headers });

export const getLoanApplications = (params, headers) =>
  http.get("/api/v1/loan-application/all", { params, headers });

export const getLoanApplicationById = (id, params, headers) =>
  http.get(`/api/v1/loan-application/by-id/${id}`, { params, headers });

export const updateLoanApplications = (id, data, params, headers) =>
  http.patch(`/api/v1/loan-application/update-application/${id}`, data, {
    params,
    headers,
  });

export const addLoanApplicationDisbursal = (id, data, params, headers) =>
  http.patch(`/api/v1/loan-application/add-application-disbusal/${id}`, data, {
    params,
    headers,
  });

// USERS APIs
export const getUsers = (params, headers) =>
  http.get("/api/v1/user/all", { params, headers });

// USERS APIs
export const getMessages = (params, headers) =>
  http.get("/api/v1/message/all", { params, headers });
export const deleteMessages = (id, params, headers) =>
  http.delete(`/api/v1/message/delete/${id}`, { params, headers });

export const getUserMessages = (id, params, headers) =>
  http.get(`/api/v1/user-messages/${id}`, { params, headers });
export const deleteUserMessages = (id, params, headers) =>
  http.delete(`/api/v1/user-message/delete/${id}`, { params, headers });
