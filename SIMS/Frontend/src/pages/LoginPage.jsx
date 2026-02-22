import React, { useState } from 'react';
import { Eye, EyeOff, User, Lock, ArrowRight } from 'lucide-react';
import loginImg from '../images/warehouse-management-software.png';
import TopHeader from '../unauthComponents/TopHeader';
import { useNavigate } from 'react-router-dom';
import { toast } from 'react-toastify'; 

const LoginForm = ({setIsAuthenticated}) => {
    const [showPassword, setShowPassword] = useState(false);
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [isLoading, setIsLoading] = useState(false);
    const navigate = useNavigate();

    const handleSubmit = async (event) => {
        event.preventDefault();
        setIsLoading(true);

        try {
            const response = await fetch('http://localhost:5000/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                }),
            });

            const data = await response.json();

            if (response.ok) {
                // Login success
                toast.success('Login Successful!');  // Show success toast
                console.log('User Data:', data.user);
                const token = data.user.token;
                const userId = data.user.userId;
                const role = data.user.role;
                localStorage.setItem('userId', userId);
                localStorage.setItem('role', role);
                localStorage.setItem('token', token);
                setIsAuthenticated(true);
                // Navigate after successful login
                navigate("/panel");
            } else {
                // Login failed
                toast.error(data.message || 'Login failed, please try again.');  // Show error toast
            }
        } catch (error) {
            console.error('Error:', error);
            toast.error('Something went wrong, please try again.');  // Show error toast
        } finally {
            setIsLoading(false);
        }
    };

    return (
        <div className="min-h-screen flex flex-col bg-gray-100">
            <TopHeader />

            {/* Main Content */}
            <div className="flex flex-1 pt-16">
                {/* Left Image Section */}
                <div className="w-1/2 hidden lg:flex relative overflow-hidden">
                    <div className="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-900 opacity-90 z-10"></div>
                    <div className="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,_rgba(0,0,0,0)_0%,_rgba(0,0,0,0.4)_100%)]"></div>
                    <img
                        src={loginImg}
                        alt="Inventory Management"
                        className="absolute object-cover w-full h-full"
                    />

                    <div className="relative z-20 flex flex-col justify-center items-start p-16 h-full">
                        <h2 className="text-4xl font-bold text-white mb-6">Smart Inventory System</h2>
                        <p className="text-blue-100 text-lg max-w-md mb-8">
                            Streamline your inventory management with our powerful and intuitive platform.
                        </p>

                        <div className="flex flex-col space-y-4 w-full max-w-md">
                            <div className="flex items-center">
                                <div className="bg-white/20 p-2 rounded-full mr-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" strokeWidth="2">
                                        <path d="M20 7h-3V6a5 5 0 0 0-10 0v1H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z" />
                                        <path d="M12 12v3" />
                                        <circle cx="12" cy="12" r="1" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 className="text-white font-bold">Secure Access</h3>
                                    <p className="text-blue-100 text-sm">Advanced encryption for your data</p>
                                </div>
                            </div>

                            <div className="flex items-center">
                                <div className="bg-white/20 p-2 rounded-full mr-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" strokeWidth="2">
                                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 className="text-white font-bold">Real-time Updates</h3>
                                    <p className="text-blue-100 text-sm">Instant synchronization across devices</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Right Login Form Section */}
                <div className="w-full lg:w-1/2 flex justify-center items-center p-8">
                    <div className="w-full max-w-md">
                        <div className="bg-white rounded-2xl shadow-xl p-8">
                            <div className="mb-8 text-center">
                                <h2 className="text-3xl font-bold text-gray-800">Welcome Back!</h2>
                                <p className="text-gray-500 mt-2">Please sign in to access your account</p>
                            </div>

                            <form className="space-y-5" onSubmit={handleSubmit}>
                                <div className="relative">
                                    <label className="text-sm font-medium text-gray-700 mb-1 block">Email or Username</label>
                                    <div className="relative">
                                        <User size={18} className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
                                        <input
                                            type="text"
                                            value={email}
                                            onChange={(e) => setEmail(e.target.value)}
                                            className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                            placeholder="Enter your email or username"
                                            required
                                        />
                                    </div>
                                </div>

                                <div className="relative">
                                    <div className="flex items-center justify-between mb-1">
                                        <label className="text-sm font-medium text-gray-700">Password</label>
                                        <a href="#forgot" className="text-sm text-blue-600 hover:text-blue-800">Forgot password?</a>
                                    </div>
                                    <div className="relative">
                                        <Lock size={18} className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
                                        <input
                                            type={showPassword ? "text" : "password"}
                                            value={password}
                                            onChange={(e) => setPassword(e.target.value)}
                                            className="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                            placeholder="Enter your password"
                                            required
                                        />
                                        <button
                                            type="button"
                                            onClick={() => setShowPassword(!showPassword)}
                                            className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        >
                                            {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                                        </button>
                                    </div>
                                </div>

                                <div className="flex items-center">
                                    <input
                                        id="remember-me"
                                        type="checkbox"
                                        className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                    />
                                    <label htmlFor="remember-me" className="ml-2 block text-sm text-gray-700">
                                        Remember me
                                    </label>
                                </div>

                                <button
                                    type="submit"
                                    disabled={isLoading}
                                    className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 flex items-center justify-center"
                                >
                                    {isLoading ? (
                                        <svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    ) : (
                                        <>
                                            Login <ArrowRight size={18} className="ml-2" />
                                        </>
                                    )}
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default LoginForm;
