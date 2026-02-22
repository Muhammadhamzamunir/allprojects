// import React, { useState } from 'react';
// import { User, Lock, Mail, ArrowRight } from 'lucide-react';
// import registerImg from '../images/warehouse-management-software.png';
// import TopHeader from '../unauthComponents/TopHeader';
// import { useNavigate } from 'react-router-dom';
// import { toast } from 'react-toastify';

// const RegisterForm = ({ setIsAuthenticated }) => {
//   const [showPassword, setShowPassword] = useState(false);
//   const [username, setUsername] = useState('');
//   const [email, setEmail] = useState('');
//   const [role, setRole] = useState('Staff');
//   const [password, setPassword] = useState('');
//   const [isLoading, setIsLoading] = useState(false);
//   const navigate = useNavigate();

//   const handleSubmit = async (event) => {
//   event.preventDefault();
//   setIsLoading(true);

//   try {
//     const response = await fetch('http://localhost:5000/auth/register', {
//       method: 'POST',
//       headers: { 'Content-Type': 'application/json' },
//       body: JSON.stringify({ username, email, password, role }),
//     });

//     const data = await response.json();

//     if (response.ok) {
//       toast.success('Registration Successful! Please log in.');
//       // After successful registration -> go to login page
//       navigate("/login");
//     } else {
//       toast.error(data.message || 'Registration failed, please try again.');
//     }
//   } catch (error) {
//     console.error('Error:', error);
//     toast.error('Something went wrong, please try again.');
//   } finally {
//     setIsLoading(false);
//   }
// };

//   return (
//     <div className="min-h-screen flex flex-col bg-gray-100">
//       <TopHeader />

//       <div className="flex flex-1 pt-16">
//         {/* Left Section */}
//         <div className="w-1/2 hidden lg:flex relative overflow-hidden">
//           <div className="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-900 opacity-90 z-10"></div>
//           <img src={registerImg} alt="Register" className="absolute object-cover w-full h-full" />

//           <div className="relative z-20 flex flex-col justify-center items-start p-16 h-full">
//             <h2 className="text-4xl font-bold text-white mb-6">Join Smart Inventory System</h2>
//             <p className="text-blue-100 text-lg max-w-md mb-8">
//               Manage your warehouse efficiently with real-time insights.
//             </p>
//           </div>
//         </div>

//         {/* Right Form Section */}
//         <div className="w-full lg:w-1/2 flex justify-center items-center p-8">
//           <div className="w-full max-w-md">
//             <div className="bg-white rounded-2xl shadow-xl p-8">
//               <div className="mb-8 text-center">
//                 <h2 className="text-3xl font-bold text-gray-800">Create an Account</h2>
//                 <p className="text-gray-500 mt-2">Sign up to get started</p>
//               </div>

//               <form className="space-y-5" onSubmit={handleSubmit}>
//                 {/* Username */}
//                 <div>
//                   <label className="text-sm font-medium text-gray-700 mb-1 block">Username</label>
//                   <div className="relative">
//                     <User size={18} className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
//                     <input
//                       type="text"
//                       value={username}
//                       onChange={(e) => setUsername(e.target.value)}
//                       className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
//                       placeholder="Enter your username"
//                       required
//                     />
//                   </div>
//                 </div>

//                 {/* Email */}
//                 <div>
//                   <label className="text-sm font-medium text-gray-700 mb-1 block">Email</label>
//                   <div className="relative">
//                     <Mail size={18} className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
//                     <input
//                       type="email"
//                       value={email}
//                       onChange={(e) => setEmail(e.target.value)}
//                       className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
//                       placeholder="Enter your email"
//                       required
//                     />
//                   </div>
//                 </div>

//                 {/* Password */}
//                 <div>
//                   <label className="text-sm font-medium text-gray-700 mb-1 block">Password</label>
//                   <div className="relative">
//                     <Lock size={18} className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
//                     <input
//                       type={showPassword ? "text" : "password"}
//                       value={password}
//                       onChange={(e) => setPassword(e.target.value)}
//                       className="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
//                       placeholder="Enter your password"
//                       required
//                     />
//                     <button
//                       type="button"
//                       onClick={() => setShowPassword(!showPassword)}
//                       className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
//                     >
//                       {showPassword ? "🙈" : "👁️"}
//                     </button>
//                   </div>
//                 </div>

//                 {/* Role Select */}
//                 <div>
//                   <label className="text-sm font-medium text-gray-700 mb-1 block">Role</label>
//                   <select
//                     value={role}
//                     onChange={(e) => setRole(e.target.value)}
//                     className="w-full pl-3 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
//                   >
//                     <option value="Staff">Staff</option>
//                     <option value="Manager">Manager</option>
//                   </select>
//                 </div>

//                 {/* Submit */}
//                 <button
//                   type="submit"
//                   disabled={isLoading}
//                   className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 flex items-center justify-center"
//                 >
//                   {isLoading ? (
//                     <svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
//                       <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
//                       <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
//                     </svg>
//                   ) : (
//                     <>Register <ArrowRight size={18} className="ml-2" /></>
//                   )}
//                 </button>
//               </form>

//               {/* Link to Login */}
//               <p className="text-sm text-gray-500 mt-6 text-center">
//                 Already have an account?{' '}
//                 <a href="/login" className="text-blue-600 hover:text-blue-800 font-medium">Login</a>
//               </p>
//             </div>
//           </div>
//         </div>
//       </div>
//     </div>
//   );
// };

// export default RegisterForm;
import React, { useState } from 'react';
import { User, Lock, Mail, ArrowRight } from 'lucide-react';
import registerImg from '../images/warehouse-management-software.png';
import TopHeader from '../unauthComponents/TopHeader';
import { useNavigate } from 'react-router-dom';
import { toast } from 'react-toastify';

const RegisterForm = ({ setIsAuthenticated }) => {
  const [showPassword, setShowPassword] = useState(false);
  const [username, setUsername] = useState('');
  const [email, setEmail] = useState('');
  const [role, setRole] = useState('Staff');
  const [password, setPassword] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const navigate = useNavigate();

  const handleSubmit = async (event) => {
    event.preventDefault();
    setIsLoading(true);

    try {
      const response = await fetch('http://localhost:5000/auth/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, email, password, role }),
      });

      const data = await response.json();

      if (response.ok) {
        toast.info(
          'Registration successful! Your account is pending admin approval.'
        );
        // Wait a bit before redirecting so user can read the message
        setTimeout(() => navigate('/login'), 2500);
      } else {
        toast.error(data.message || 'Registration failed, please try again.');
      }
    } catch (error) {
      console.error('Error:', error);
      toast.error('Something went wrong, please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex flex-col bg-gray-100">
      <TopHeader />

      <div className="flex flex-1 pt-16">
        {/* Left Section */}
        <div className="w-1/2 hidden lg:flex relative overflow-hidden">
          <div className="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-900 opacity-90 z-10"></div>
          <img
            src={registerImg}
            alt="Register"
            className="absolute object-cover w-full h-full"
          />

          <div className="relative z-20 flex flex-col justify-center items-start p-16 h-full">
            <h2 className="text-4xl font-bold text-white mb-6">
              Join Smart Inventory System
            </h2>
            <p className="text-blue-100 text-lg max-w-md mb-8">
              Manage your warehouse efficiently with real-time insights.
            </p>
          </div>
        </div>

        {/* Right Form Section */}
        <div className="w-full lg:w-1/2 flex justify-center items-center p-8">
          <div className="w-full max-w-md">
            <div className="bg-white rounded-2xl shadow-xl p-8">
              <div className="mb-8 text-center">
                <h2 className="text-3xl font-bold text-gray-800">
                  Create an Account
                </h2>
                <p className="text-gray-500 mt-2">
                  Sign up to get started (Admin approval required)
                </p>
              </div>

              <form className="space-y-5" onSubmit={handleSubmit}>
                {/* Username */}
                <div>
                  <label className="text-sm font-medium text-gray-700 mb-1 block">
                    Username
                  </label>
                  <div className="relative">
                    <User
                      size={18}
                      className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                    />
                    <input
                      type="text"
                      value={username}
                      onChange={(e) => setUsername(e.target.value)}
                      className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                      placeholder="Enter your username"
                      required
                    />
                  </div>
                </div>

                {/* Email */}
                <div>
                  <label className="text-sm font-medium text-gray-700 mb-1 block">
                    Email
                  </label>
                  <div className="relative">
                    <Mail
                      size={18}
                      className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                    />
                    <input
                      type="email"
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                      placeholder="Enter your email"
                      required
                    />
                  </div>
                </div>

                {/* Password */}
                <div>
                  <label className="text-sm font-medium text-gray-700 mb-1 block">
                    Password
                  </label>
                  <div className="relative">
                    <Lock
                      size={18}
                      className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                    />
                    <input
                      type={showPassword ? 'text' : 'password'}
                      value={password}
                      onChange={(e) => setPassword(e.target.value)}
                      className="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                      placeholder="Enter your password"
                      required
                    />
                    <button
                      type="button"
                      onClick={() => setShowPassword(!showPassword)}
                      className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    >
                      {showPassword ? '🙈' : '👁️'}
                    </button>
                  </div>
                </div>

                {/* Role Select */}
                <div>
                  <label className="text-sm font-medium text-gray-700 mb-1 block">
                    Role
                  </label>
                  <select
                    value={role}
                    onChange={(e) => setRole(e.target.value)}
                    className="w-full pl-3 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                  >
                    <option value="Staff">Staff</option>
                    <option value="Manager">Manager</option>
                  </select>
                </div>

                {/* Submit */}
                <button
                  type="submit"
                  disabled={isLoading}
                  className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 flex items-center justify-center"
                >
                  {isLoading ? (
                    <svg
                      className="animate-spin h-5 w-5 text-white"
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                    >
                      <circle
                        className="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        strokeWidth="4"
                      ></circle>
                      <path
                        className="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                      ></path>
                    </svg>
                  ) : (
                    <>
                      Register <ArrowRight size={18} className="ml-2" />
                    </>
                  )}
                </button>
              </form>

              {/* Link to Login */}
              <p className="text-sm text-gray-500 mt-6 text-center">
                Already have an account?{' '}
                <a
                  href="/login"
                  className="text-blue-600 hover:text-blue-800 font-medium"
                >
                  Login
                </a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default RegisterForm;
