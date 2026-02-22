import { Outlet, useNavigate } from "react-router-dom";
import AuthContext from "../../contexts/AuthContext";
import { useContext, useEffect } from "react";

const Auth = () => {
  const navigate = useNavigate();
  const { authUser } = useContext(AuthContext);

  useEffect(() => {
    if (authUser.loading === false && authUser.auth === true)
      navigate("/admin/dashboard", { replace: true });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  return <Outlet />;
};

export default Auth;
