import { BrowserRouter as Router } from "react-router-dom";
import AppRoutes from "./Routing/AppRoutes";
import Layout from "./Layout/Layout";
import { Toaster } from "react-hot-toast";
export default function App() {
  return (
    <Layout>
    <Router>
      <AppRoutes />
       <Toaster position="top-right" reverseOrder={false} />
    </Router>
    </Layout>
  );
}
