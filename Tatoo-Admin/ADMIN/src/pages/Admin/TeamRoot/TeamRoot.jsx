import { Outlet, useNavigate } from "react-router-dom";
import { useContext, useEffect, useState } from "react";

import { Header, PageLoader, Sidebar } from "../../../components";
import AuthContext from "../../../contexts/AuthContext";
import "../../../../src/index.css";

const TeamRoot = () => {
  const navigate = useNavigate();
  const { authUser } = useContext(AuthContext);
  const [isMenuOpen, setIsMenuOpen] = useState(false);

  
const handleSelectedMenu = () =>{
  console.log(isMenuOpen);
  setIsMenuOpen(!isMenuOpen);
  
}
  // const toggleMenu = () => {
  //   console.log(isMenuOpen);
  //   setIsMenuOpen(!isMenuOpen);
  // };

  useEffect(() => {
    console.log(navigate);
    // if (authUser.loading === false && authUser.auth === false)
    //     navigate("/auth/login", { replace: true });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  if (authUser.loading === true) return <PageLoader />;

  return (
    <div className="Team_flow flex min-h-screen w-full bg-[#efefef]">
      <div className="w-full relative z-50">
        <div className="fixed h-20 w-full z-50">
          <Header onMenuToggle={setIsMenuOpen}  handleSelectedMenu={handleSelectedMenu} />
        </div>
        <div className="self-stretch mt-20 hidden md:block relative z-10">
          <Sidebar />
        </div>

        <main
          className={`md:ml-[235px] mt-[5rem] z-0 ${isMenuOpen ? "blur-md" : ""}`}
        >
          <Outlet />
        </main>
      </div>
    </div>
  );
};

export default TeamRoot;
