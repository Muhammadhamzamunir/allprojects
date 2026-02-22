import { useContext, useEffect } from "react";
import { Outlet, useLocation, useNavigate } from "react-router-dom";
import { Toaster } from "react-hot-toast";

import AuthContext from "../../contexts/AuthContext";

const Root = () => {
  const location = useLocation();
  const navigate = useNavigate();
  const { authUser } = useContext(AuthContext);

  useEffect(() => {
    if (authUser?.loading === true) return;
    if (authUser?.auth === null) return;

    if (authUser?.auth === false) navigate("/auth/login", { replace: true });
    if (authUser?.auth === true && !location.pathname.startsWith("/team"))
      navigate("/team/dashboard", { replace: true });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [authUser]);

  return (
    <div className="w-screen">
      <Toaster />
      <Outlet />
    </div>
  );
};

export default Root;
