
import { useContext, useState,useEffect } from "react";
import toast from "react-hot-toast";
import { Button, Img, Input, Text } from "../../../components";
import AuthContext from "../../../contexts/AuthContext";
import { login, getAdminDetail } from "../../../apis";
import { auth } from "../../../Firebase/Firebase.config";
import handleError from "../../../utils/errorHandler";
import { Helmet } from "react-helmet";
import { Link, useNavigate } from "react-router-dom";
import { signInWithPhoneNumber, RecaptchaVerifier } from "firebase/auth";

const Login = () => {
  const { setAuthUser } = useContext(AuthContext);
  const navigate = useNavigate();

  const [creds, setCreds] = useState({ contact_number: "", otp: "" });
  const [adminId, setadminId] = useState();
  const handleChangeCreds = (e) => {
    const { name, value } = e.target;
    setCreds({ ...creds, [name]: value });
  };
  useEffect(()=>{
    localStorage.setItem('loggedIn_admin_id', 2);
  },[])

  const verifyOTPAndLogin = async () => {
    if (!creds.contact_number || !creds.otp) {
      return toast.error("Please Enter Phone Number and OTP");
    }
    const code = creds.otp;
    window.confirmationResult.confirm(code)
      .then(async (result) => {
        const user = result.user;

        const { data } = await getAdminDetail(adminId);
        if (!data) return toast.error("Some Thing went Wrong!")
        if (data.admin.status === "Pending") {
          return navigate('/auth/status');
        }
        localStorage.setItem('loggedIn_admin_id', adminId);
        setAuthUser({
          loading: false,
          auth: true,
          user: data?.admin,
        });
        toast.success("Login successful");
        // localStorage.setItem("erp_super_tcn", data.token);
        navigate("/admin/dashboard");
      }).catch((error) => {
        toast.error(error.code);
        console.log(error);
      });
  };

  const configureRecaptcha = () => {


    if (!window.recaptchaVerifier) {
      window.recaptchaVerifier = new RecaptchaVerifier(auth, 'sign-in-button', {
        'size': 'invisible',
        'callback': (response) => {

          sendOTP(e);
        }
      });


    }
  };

  const sendOTP = (e) => {
    e.preventDefault();
    configureRecaptcha();
    const phoneNumber = "+91" + creds.contact_number;
    const appVerifier = window.recaptchaVerifier;

    signInWithPhoneNumber(auth, phoneNumber, appVerifier)
      .then((confirmationResult) => {
        window.confirmationResult = confirmationResult;
        toast.success("OTP Sent To The Number");
      }).catch((error) => {
        if (error.code === 'auth/too-many-requests') {
          toast.error("Too many requests. Please try again later.");
        } else {
          toast.error("Recaptcha Error...");
        }
        console.log(error);
      });
  };

  const validateLoginAndGenerateOTP = async (e) => {
    e.preventDefault();
    const ti = toast.loading("Checking Number...");
    try {
      if (!creds.contact_number) throw new Error("Please Enter Phone Number");
      const { data } = await login(creds);
      if (!data.status) throw new Error(data.message);
      toast.remove(ti);
      setadminId(data.admin.id);
      sendOTP(e);
    } catch (err) {
      handleError(err, ti);
    }
  };

  return (
    <>
      <Helmet>
        <title>Login | Admin</title>
      </Helmet>

      <div className="md:min-h-screen flex flex-wrap-reverse w-full items-start justify-between bg-white-A700 mb-4 lg:mb-0 ">
        <div className="w-full md:w-1/2 md:min-h-screen flex flex-col justify-center items-center bg-white-A700 max-w-[60vw] mx-auto">
          <Text
            size="5xl"
            as="p"
            className="uppercase font-ubuntu !text-primary font-bold my-4"
          >
            log in
          </Text>
          <div id="recaptcha-container"></div>
          <div id="sign-in-button"></div>
          <div className="w-full mx-auto md:max-w-[400px]">
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="number"
              name="contact_number"
              placeholder="contact number"
              className="self-stretch mx-auto w-[60vw] md:max-w-[386px] font-ubuntu uppercase md:my-10"
              onChange={handleChangeCreds}
              value={creds.contact_number}
            />
            <Input
              color="blue_gray_900_01"
              variant="outline"
              shape="round"
              type="number"
              name="otp"
              placeholder="otp"
              className="self-stretch mx-auto w-[60vw] md:max-w-[386px] font-ubuntu uppercase sm:pr-5 sm:my-4 my-6"
              onChange={handleChangeCreds}
              value={creds.otp}
            />
            <Text onClick={validateLoginAndGenerateOTP}
              size="lg"
              as="p"
              className="self-end capitalize !text-primary underline underline-offset-4 text-right sm:my-4 my-6 cursor-pointer"
            >
              generate otp
            </Text>
            <Button onClick={verifyOTPAndLogin}
              color="blue_gray_900_01"
              size="lg"
              shape="round"
              className="bg-primary font-ubuntu flex justify-center items-center w-52 mx-auto text-white rounded py-2 uppercase"
            >
              login
            </Button>
          </div>

          <div className="flex items-center justify-center flex-wrap gap-2">
            <Text
              size="sm"
              as="p"
              className="md:mt-6 mt-10 flex !font-ubuntu !text-primary"
            >
              Don’t have an account?
            </Text>
            <Link
              to={"/auth/signup"}
              className="text-primary ml-1 underline font-semibold hover:text-primary md:mt-6 mt-10"
            >
              Sign up
            </Link>
          </div>
        </div>

        <div className="w-full md:w-1/2 bg-primary flex justify-center items-center min-h-[50vh] md:h-screen">
          <Img
            src="/images/login_img.png"
            alt="Login Illustration"
            className="w-auto"
          />
        </div>
      </div>
    </>
  );
};

export default Login;



