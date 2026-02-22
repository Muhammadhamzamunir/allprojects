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

//GET PLANS
export const getPlans = (params, headers) => {
  return http.get(`plans.getAll`, { params, headers });
};

//GET SPECIFIC PLAN
export const getPlan = (id, params, headers) => {
  return http.get(`plans.get/${id}`, { params, headers });
};

//UPLOAD IMAGE
export const UploadFile = (data, params, headers) =>
  http.post("/upload", data, { params, headers });

//SIGN UP
export const signUp = (data, params, headers) => {
  return http.post(`admins.create`, data, { params, headers });
};
//LOGIN
export const login = (data, params, headers) => {
  const phone = data.contact_number;
  return http.get(`admins.find/${phone}`, { params, headers });
};
// ADMIN Detail
export const getAdminDetail = (id, params, headers) => {
  return http.get(`admins.get/${id}`, { params, headers });
};

//ADD BUSINESS
export const addBusiness = (data, params, headers) => {
  return http.post("businesses.create", data, { params, headers });
};

//ADD TEAM
export const addTeam = (data, params, headers) => {
  return http.post("team.create", data, { params, headers });
};

//GET BUSINESS
export const getBusinesses = (id, params, headers) => {
  return http.get(`businesses.getAll/${id}`, { params, headers });
};
//GET TEAM MEMEBERS
export const getTeamMembers = (id, params, headers) => {
  return http.get(`team.getAll/${id}`, { params, headers });
};
// BUSINESS Detail
export const getBusinessDetail = (id, params, headers) => {
  return http.get(`businesses.get/${id}`, { params, headers });
};
//EDIT BUSINESS
export const editBusinessDetail = (id, data, params, headers) => {
  return http.put(`businesses.update/${id}`, data, { params, headers });
};
//TEAM MEMBER DETAIL
export const getTeamMemberDetail = (id, params, headers) => {
  return http.get(`team.get/${id}`, { params, headers });
};
//EDIT TEAM MEMBER
export const editTeamMemberDetail = (id, data, params, headers) => {
  return http.put(`team.update/${id}`, data, { params, headers });
};
//GET COUPON
export const getCoupon = (id, params, headers) => {
  return http.get(`coupons.get/${id}`, { params, headers });
};
//CREATE COUPON
export const createCoupon = (data, params, headers) => {
  return http.post("coupons.create", data, { params, headers });
};
//UPDATE COUPON
export const updateCoupon = (id, data, params, headers) => {
  return http.put(`coupons.update/${id}`, data, { params, headers });
};
//DELETE COUPON
export const deleteCoupon = (id, params, headers) => {
  return http.delete(`coupons.delete/${id}`, { params, headers });
};
//GET SPECIFIC BUSINESS
export const getSpecificBusiness = (id, businessId, params, headers) => {
  return http.get(`businessConfigurations.get/${id}/${businessId}`, {
    params,
    headers,
  });
};

//UPDATE SPECIFIC BUSINESS
export const updateSpecificBusinessConfig = (id, data, params, headers) => {
  return http.put(`businessConfigurations.update/${id}`, data, {
    params,
    headers,
  });
};

//CREATE BUSINESS CONFIGURATION

export const createbusinessConfiguration = (data, params, headers) => {
  return http.post("businessConfigurations.create", data, { params, headers });
};
//CREATE SERVICE CONFIGURATION
export const createserviceConfiguration = (data, params, headers) => {
  return http.post("serviceConfiguration.create", data, { params, headers });
};

//GET SERVICE CONFIGURATION
export const getServiceConfiguration = (id, params, headers) => {
  return http.get(`serviceConfiguration.get/${id}`, { params, headers });
};
//UPDATE SERVICE CONFIGURSTION
export const updateServiceConfiguration = (id, data, params, headers) => {
  return http.put(`serviceConfiguration.update/${id}`, data, {
    params,
    headers,
  });
};
//UPGRADE PLAN
export const upgradePlan = (data, params, headers) => {
  return http.put(`admin.upgradePlan`, data, { params, headers });
};
//TEAM OF BUSINESS
export const getTeamOfBusiness = (id, params, headers) => {
  return http.get(`team.ofBusiness/${id}`, { params, headers });
};
//TEAM SALARY
export const getTeamSalary = (id, month, year, params, headers) => {
  return http.get(`team.getSalary?id=${id}&month=${month}&year=${year}`, {
    params,
    headers,
  });
};
//Attendence
export const getAttendence = (teamId, params, headers) => {
  return http.get(`attendance.getAll/${teamId}`, { params, headers });
};
//CREATE TEAM CONFIGURATION
export const createTeamConfiguration = (data, params, headers) => {
  return http.post("teamConfiguration.create", data, { params, headers });
};
//UPDATE TEAM CONFIGURATION
export const updateTeamConfiguration = (id, data, params, headers) => {
  return http.put(`teamConfiguration.update/${id}`, data, { params, headers });
};
//GET TEAM CONFIGURATION
export const getTeamConfiguration = (adminId, businessId, params, headers) => {
  return http.get(`teamConfiguration.get/${adminId}/${businessId}`, {
    params,
    headers,
  });
};
//GET SALARIES
export const getSalary = (id, params, headers) => {
  return http.get(`admin.salary/${id}`, { params, headers });
};
//APPROVE SALARY
export const approveSalary = (id, data, params, headers) => {
  return http.put(`admin.salary/${id}`, data, { params, headers });
};

//GET PAYOUT WITHOUT CUSTOM FILTER
export const getPayoutWithoutCustomFilter = (id, filter, params, headers) => {
  return http.get(`admin.dashboardPayout/${id}?range=${filter}`, {
    params,
    headers,
  });
};
//GET PAYOUT WITH CUSTOM FILTER
export const getPayoutWithCustomFilter = (id, start, end, params, headers) => {
  return http.get(
    `admin.dashboardPayout/${id}?range=custom&startDate=${start}&endDate=${end}`,
    { params, headers }
  );
};

//GET WAGES WITHOUT CUSTOM FILTER
export const getWagesWithoutCustomFilter = (id, filter, params, headers) => {
  return http.get(`admin.dashboardWages/${id}?range=${filter}`, {
    params,
    headers,
  });
};

//GET WAGES WITH CUSTOM FILTER
export const getWagesWithCustomFilter = (id, start, end, params, headers) => {
  return http.get(
    `admin.dashboardWages/${id}?range=custom&startDate=${start}&endDate=${end}`,
    { params, headers }
  );
};
// Dashboard Data
export const getDashboardData = (id, params, headers) => {
  return http.get(`admin.dashboard/${id}`, { params, headers });
};
// Get Payout Data
export const getPayoutData = (id, params, headers) => {
  return http.get(`admin.dashboardPayout/${id}`, { params, headers });
};

// Get Wage Data
export const getWageData = (id, params, headers) => {
  return http.get(`admin.dashboardWages/${id}`, { params, headers });
};

// Get Business Expense
export const getBusinessExpense = (id, params, headers) => {
  return http.get(`expenses.get/${id}`, { params, headers });
};

//ADD Business Expense
export const addBusinessExpense = (data, params, headers) => {
  return http.post(`expenses.create`, data, { params, headers });
};

//Update Business Expense
export const updateBusinessExpense = (id,data, params, headers) => {
  return http.put(`expenses.update/${id}`, data, { params, headers });
};

//Update Leave Request 
export const updateLeaveRequest = (id,data, params, headers) => {
  return http.put(`leaveReq.updateStatus/${id}`, data, { params, headers });
};


// Get Team Performance
export const getTeamPerformance = (id,businessId,month,year, params, headers) => {
  return http.get(`admin.teamPerformance/${id}/${businessId}?month=${month}&year=${year}`, { params, headers });
};
//Todays Attendence EXPENSE
export const getTodaysExpenses = (businessId, params, headers) => {
  return http.get(`getTodaysExpenses/${businessId}`, { params, headers });
};







































//Appoinments
export const getAppointment = (teamId, params, headers) => {
  return http.get(`appointment.getAll/${teamId}`, { params, headers });
};
//Appoinment Detail
export const getAppointmentDetail = (id, params, headers) => {
  return http.get(`appointment.get/${id}`, { params, headers });
};

//Mark Attendence
export const markAttendence = (data, params, headers) => {
  return http.post(`attendance.mark`, data, { params, headers });
};
//Deactivate
export const deactivate = (id, params, headers) => {
  return http.get(`attendance.logout/${id}`, { params, headers });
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

//Add Expense
export const AddExpense = (data, params, headers) =>
  http.post("/expenses.create", data, { params, headers });
// Business Detail
// export const getBusinessDetail = (businessId, params, headers) => {
//   return http.get(`businesses.get/${businessId}`, { params, headers });
// };

// Business Detail
export const getCoupons = (params, headers) => {
  return http.get(`team.coupons`, { params, headers });
};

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
