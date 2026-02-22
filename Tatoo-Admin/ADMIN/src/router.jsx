import { createBrowserRouter } from "react-router-dom";
import {
  Auth,
  CompleteProfile,
  Dashboard,
  Plans,
  Home,
  Login,
  TeamProfile,EditTeam,EditBusiness,
  Root, Profile, SetConfiguration, TeamPerformance, BusinessExpense,
  Signup, CreateCoupon, Subscription, ViewConfiguration, ServiceConfiguration, Reports,
  TeamRoot, BusinessDetail, ViewBusiness, AddBusiness, AddTeam, TeamConfiguration, GeneratedSalary, Salary
} from "./pages";
import PopUp from "./pages/Pop Up/PopUp";
const router = createBrowserRouter([
  {
    path: "/",
    element: <Root />,
    children: [
      {
        index: true,
        element: <Home />,
      },
      {
        path: "admin",
        element: <TeamRoot />,
        children: [
          {
            index: true,
            element: <Dashboard />,
          },
          {
            path: "view-business",
            element: <ViewBusiness />
          },
          {
            path: "business/:id",
            element: <BusinessDetail />
          }
          , {
            path: "add-business",
            element: <AddBusiness />
          },

          {
            path: "add-team",
            element: <AddTeam />
          },
          {
            path: "team-configuration",
            element: <TeamConfiguration />
          },
          {
            path: "salary",
            element: <Salary />
          },
          {
            path: "generate-salary",
            element: <GeneratedSalary />
          },
          {
            path: "coupon",
            element: <CreateCoupon />
          },
          {
            path: "subscription",
            element: <Subscription />
          },
          {
            path: "configuration",
            element: <ViewConfiguration />
          },
          {
            path: "service-configuration",
            element: <ServiceConfiguration />
          },
          {
            path: "reports",
            element: <Reports />
          },

          {
            path: "set-configuration",
            element: <SetConfiguration />
          },
          {
            path: "business-expense",
            element: <BusinessExpense />
          },
          {
            path: "profile",
            element: <Profile />
          },
          {
            path: "team/:id",
            element: <TeamProfile />
          },
          {
            path: "edit-team/:id",
            element: <EditTeam />
          },
          {
            path: "edit-business/:id",
            element: <EditBusiness />
          },
          {
            path:'team-performance',
            element:<TeamPerformance/>
          },

          //Yeh  bad ma Sary nikal dny han is sy nechy filhal pry rhny do
          {
            path: "dashboard",
            element: <Dashboard />,
          },
          // {
          //   path: "view-business",
          //   element: <ViewBusiness />
          // },

          // {
          //   path: "bill-generate/:id",
          //   element: <BillGenerator />,
          // },
          // {
          //   path: "generated-bill/:id",
          //   element: <GeneratedBill />,
          // },

          // {
          //   path: "appointment",
          //   element: <Appointment />,
          // },
          // {
          //   path: "earning",
          //   element: <Earning />,
          // },
          // {
          //   path: "attendance",
          //   element: <Attendance />,
          // },
          // {
          //   path: "add-customer",
          //   element: <AddCustomer />,
          // },
        ],
      },
      {
        path: "auth",
        element: <Auth />,
        children: [
          {
            index: true,
            element: <Login />,
          },
          {
            path: "login",
            element: <Login />,
          },
          {
            path: "signup",
            element: <Signup />,
          },
          {

            path: "plans",
            element: <Plans />,

          },
          {
            path: "complete-profile",
            element: <CompleteProfile />,
          },
          {
            path: "status",
            element: <PopUp />,
          },
        ],
      },
    ],
  },
  //yeh wasy hi pry han yeh bad ma remove krny hn
  // {
  //   path: "/admin/profile/view-profile",
  //   element: <ProfileView />,
  // },
  // {
  //   path: "profile/complete-profile",
  //   element: <CompleteProfile />,
  // },
  // {
  //   path: "/admin/view-profile/edit-profile",
  //   element: <EditProfile />,
  // },

]);

export default router;
