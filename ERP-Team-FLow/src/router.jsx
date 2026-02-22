import { createBrowserRouter } from "react-router-dom";
import {
  AddCustomer,
  Appointment,
  Attendance,
  Auth,
  BillGenerator,
  CompleteProfile,
  Dashboard,
  Earning,
  EditProfile,
  GeneratedBill,
  Home,
  Login,
  ProfileView,
  Root,
  Signup,
  TeamRoot,
} from "./pages";
import ErrorPage from "./pages/Auth/ErrorPage";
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
        path: "team",
        element: <TeamRoot />,
        children: [
          {
            index: true,
            element: <Dashboard />,
          },

          {
            path: "dashboard",
            element: <Dashboard />,
          },

          {
            path: "bill-generate/:id",
            element: <BillGenerator />,
          },
          {
            path: "generated-bill/:id",
            element: <GeneratedBill />,
          },

          {
            path: "appointment",
            element: <Appointment />,
          },
          {
            path: "earning",
            element: <Earning />,
          },
          {
            path: "attendance",
            element: <Attendance />,
          },
          {
            path: "add-customer",
            element: <AddCustomer />,
          },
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
          
        ],
      },
      
    ],
  },
  {
    path: "/team/profile/view-profile",
    element: <ProfileView />,
  },
  {
    path: "profile/complete-profile",
    element: <CompleteProfile />,
  },
  {
    path: "/team/view-profile/edit-profile",
    element: <EditProfile />,
  },
  {
    path:"*",
    element:<ErrorPage/>
  }
]);

export default router;
