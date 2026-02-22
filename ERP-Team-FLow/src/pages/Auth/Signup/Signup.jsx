import { Helmet } from "react-helmet";
import { useContext, useState } from "react";
import toast from "react-hot-toast";
import { Button, Img, Input, Text } from "../../../components";
import AuthContext from "../../../contexts/AuthContext";
import { login } from "../../../apis";
import handleError from "../../../utils/errorHandler";
import { Navigate, useNavigate } from "react-router-dom";

const Signup = () => {
  const { setAuthUser } = useContext(AuthContext);
  const navigate = useNavigate();

  const [creds, setCreds] = useState({ contact_number: "", otp: "" });

  const handleChangeCreds = (e) => {
    const { name, value } = e.target;
    setCreds({ ...creds, [name]: value });
  };

  const handleSubmitForm = async (e) => {
    e.preventDefault();
    // const ti = toast.loading("Checking email and password...");
    try {
      //   const { data } = await login(creds);
      //   if (data.status !== "success") throw new Error(data.message);

      navigate("/profile/complete-profile");

      localStorage.setItem("erp_super_tcn", data.token);

      toast.remove(ti);
      toast.success("SignUp successful");

      setAuthUser({
        loading: false,
        auth: true,
        user: data?.data,
      });

      navigate("/complete-profile");
    } catch (err) {
      handleError(err, ti);
    }
  };

  return (
    <>
      <Helmet>
        <title>SignUp | Team</title>
      </Helmet>
      <div className="md:min-h-screen  flex flex-wrap-reverse w-full items-start  justify-between bg-white-A700 mb-4 lg:mb-0 ">
        <div className=" w-full md:w-1/2  md:min-h-screen flex flex-col justify-center items-center bg-white-A700  max-w-[60vw] mx-auto  ">
          <Text
            size="5xl"
            as="p"
           className="uppercase font-ubuntu !text-primary font-bold my-4"
          >
            sign up
          </Text>
           <form className="w-full mx-auto md:max-w-[400px]" onSubmit={handleSubmitForm}>
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="text"
              name="name"
              placeholder={`Name`}
               className="self-stretch mx-auto w-[60vw] md:max-w-[386px] font-ubuntu uppercase  md:my-10"
              onChange={handleChangeCreds}
              value={creds.name}
            />
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="email"
              name="email"
              placeholder={`Email`}
              className="self-stretch mx-auto w-[60vw] md:max-w-[386px] placeholder:uppercase sm:pr-5 my-6"
              onChange={handleChangeCreds}
              value={creds.email}
            />
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="number"
              name="contact_number"
              placeholder={`Phone Number`}
              className="self-stretch  mx-auto w-[60vw] md:max-w-[386px]   placeholder:uppercase sm:pr-5 my-6"
              onChange={handleChangeCreds}
              value={creds.contact_number}
            />
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="number"
              name="otp"
              placeholder={`Otp`}
              className="self-stretch  mx-auto w-[60vw] md:max-w-[386px]   placeholder:uppercase sm:pr-5 mt-12 mb-6"
              onChange={handleChangeCreds}
              value={creds.otp}
            />
            <Text
              size="lg"
              as="p"
               className="self-end capitalize !text-blue_gray-900_01 underline text-right my-6 cursor-pointer"
            >
              generate otp
            </Text>
            <Button
              color="blue_gray_900_01"
              size="lg"
              shape="round"
              className="bg-primary flex justify-center items-center w-52 mx-auto text-white rounded py-2 uppercase"
            >
              sign up
            </Button>
          </form>
        </div>
          <div className="w-full md:w-1/2 bg-primary flex justify-center items-center min-h-[50vh] md:h-screen md:py-10">
          <Img
            src="/images/signup_img.png"
            alt="sign up "
            // className="md:w-1/3 sm:w-[90vw] w-auto md:max-h-[40vh]"
            className={"w-auto"}
          />
        </div>
      </div>
    </>
  );
};

export default Signup;
