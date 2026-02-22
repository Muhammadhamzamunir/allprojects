// import { useEffect, useState } from 'react';
// import {
//     Users,
//     ShoppingBag,
//     CreditCard,
//     Package,
//     AlertTriangle,
//     RefreshCcw,
//     Award,
//     X,
//     BarChart
// } from 'lucide-react';

// export default function DashboardHeader() {
//     const [totalUsers, setTotalUsers] = useState(0);
//     const [totalOrders, setTotalOrders] = useState(0);
//     const [totalRevenue, setTotalRevenue] = useState(0);
//     const [totalProducts, setTotalProducts] = useState(0);
//     const [lowStockProducts, setLowStockProducts] = useState([]);
//     const [topSellingProducts, setTopSellingProducts] = useState([]);
//     const [showLowStockModal, setShowLowStockModal] = useState(false);
//     const [showTopSellingModal, setShowTopSellingModal] = useState(false);
//     const [loading, setLoading] = useState(false);
//     const [metrics, setMetrics] = useState({
//         users: 0,
//         orders: 0,
//         revenue: 0,
//         products: 0,
//         lowStockAlerts: 0
//     });

//     const fetchDashboardData = async () => {
//         setLoading(true);
//         try {
//             const [productsRes, usersRes, ordersRes, transactionsRes] = await Promise.all([
//                 fetch('http://localhost:5000/products'),
//                 fetch('http://localhost:5000/users'),
//                 fetch('http://localhost:5000/orders'),
//                 fetch('http://localhost:5000/transactions')
//             ]);

//             const [productsData, usersData, ordersData, transactionsData] = await Promise.all([
//                 productsRes.json(),
//                 usersRes.json(),
//                 ordersRes.json(),
//                 transactionsRes.json()
//             ]);

//             const lowStock = productsData.filter(product => product.quantity <= 10);

//             // Sort products by number of orders
//             const productsWithOrderCount = productsData.map(product => {
//                 const orderCount = ordersData.filter(order => order.productId === product.id).length;
//                 return { ...product, orderCount };
//             });

//             const sortedTopSellingProducts = productsWithOrderCount.sort((a, b) => b.orderCount - a.orderCount);

//             const totalRevenueCalc = transactionsData.reduce((total, transaction) => total + transaction.amount, 0);

//             setTotalUsers(usersData.length);
//             setTotalOrders(ordersData.length);
//             setTotalRevenue(totalRevenueCalc);
//             setTotalProducts(productsData.length);
//             setLowStockProducts(lowStock);
//             setTopSellingProducts(sortedTopSellingProducts);

//             setMetrics({
//                 users: usersData.length,
//                 orders: ordersData.length,
//                 revenue: totalRevenueCalc,
//                 products: productsData.length,
//                 lowStockAlerts: lowStock.length
//             });

//         } catch (error) {
//             console.error('Error fetching dashboard data:', error);
//         } finally {
//             setLoading(false);
//         }
//     };

//     useEffect(() => {
//         fetchDashboardData();
//     }, []);

//     const Modal = ({ title, children, onClose }) => (
//         <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
//             <div className="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-screen overflow-auto">
//                 <div className="flex justify-between items-center p-6 border-b">
//                     <h2 className="text-2xl font-bold text-gray-800">{title}</h2>
//                     <button onClick={onClose} className="p-2 rounded-full hover:bg-gray-100 transition-colors">
//                         <X size={24} className="text-gray-500" />
//                     </button>
//                 </div>
//                 <div className="p-6">{children}</div>
//             </div>
//         </div>
//     );

//     return (
//         <div className="rounded-xl mb-6">
//             <div className="mb-6 flex flex-col lg:flex-row justify-between items-start lg:items-center">
//                 <div className="flex items-center">
//                     <BarChart size={24} className="text-blue-600 mr-3" />
//                     <div>
//                         <h1 className="text-2xl font-bold text-gray-800">Dashboard</h1>
//                         <p className="text-sm text-gray-500 mt-1">Business Analytics</p>
//                     </div>
//                 </div>
//                 <div className="flex items-center space-x-4 mt-4 lg:mt-0">
//                     <div className="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-sm font-medium">
//                         {new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
//                     </div>
//                     <button
//                         onClick={window.location.reload}
//                         className="flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg transition-colors"
//                     >
//                         <RefreshCcw size={16} className="mr-2" />
//                         <span>Refresh Data</span>
//                     </button>
//                 </div>
//             </div>

//             <div className="flex gap-4 justify-between flex-wrap">
//                 {[
//                     { label: 'Total Users', value: totalUsers, icon: Users, gradient: 'from-blue-500 to-blue-600', textColor: 'text-blue-100' },
//                     { label: 'Total Orders', value: totalOrders, icon: ShoppingBag, gradient: 'from-green-500 to-green-600', textColor: 'text-green-100' },
//                     { label: 'Total Revenue', value: ` $ ${totalRevenue}`, icon: CreditCard, gradient: 'from-purple-500 to-purple-600', textColor: 'text-purple-100' },
//                     { label: 'Total Products', value: totalProducts, icon: Package, gradient: 'from-orange-500 to-orange-600', textColor: 'text-orange-100' },
//                     { label: 'Low Stock Alerts', value: metrics.lowStockAlerts, icon: AlertTriangle, gradient: 'from-red-500 to-red-600', textColor: 'text-red-100', onClick: () => setShowLowStockModal(true) },
//                     { label: 'Top Selling', value: "View Products", icon: Award, gradient: 'from-blue-600 to-blue-700', textColor: 'text-blue-100', onClick: () => setShowTopSellingModal(true), isText: true }
//                 ].map(({ label, value, icon: Icon, gradient, textColor, onClick, isText }) => (
//                     <div
//                         key={label}
//                         onClick={onClick}
//                         className={`flex-shrink-0 w-[180px] bg-gradient-to-r ${gradient} p-3 rounded-lg text-white ${onClick ? 'cursor-pointer hover:scale-105 transition-transform' : ''}`}
//                     >
//                         <div className="flex justify-between items-center">
//                             <div>
//                                 <p className={`text-xs ${textColor}`}>{label}</p>
//                                 <p className={`font-bold ${isText ? 'text-sm' : 'text-lg'}`}>
//                                     {typeof value === 'number' ? value.toLocaleString() : value}
//                                 </p>
//                             </div>
//                             <div className="p-2 bg-white bg-opacity-20 rounded-full">
//                                 <Icon size={16} className="text-black" />
//                             </div>
//                         </div>
//                     </div>
//                 ))}
//             </div>

//             {showLowStockModal && (
//                 <Modal title="Low Stock Products" onClose={() => setShowLowStockModal(false)}>
//                     <div className="overflow-x-auto">
//                         <table className="min-w-full bg-white">
//                             <thead>
//                                 <tr className="bg-black-0 text-gray-600 uppercase text-sm leading-normal">
//                                     <th className="py-3 px-6 text-left">Product Name</th>
//                                     <th className="py-3 px-6 text-left">SKU</th>
//                                     <th className="py-3 px-6 text-center">Quantity</th>
//                                     <th className="py-3 px-6 text-center">Category</th>
//                                     <th className="py-3 px-6 text-right">Price</th>
//                                 </tr>
//                             </thead>
//                             <tbody className="text-gray-600 text-sm">
//                                 {lowStockProducts.map(product => (
//                                     <tr key={product.id} className="border-b border-gray-200 hover:bg-gray-50">
//                                         <td className="py-3 px-6 text-left font-medium">{product.name}</td>
//                                         <td className="py-3 px-6 text-left">{product.sku}</td>
//                                         <td className="py-3 px-6 text-center">
//                                             <span className={`py-1 px-3 rounded-full text-xs ${product.quantity <= 3 ? 'bg-red-200 text-red-800'
//                                                 : product.quantity <= 6 ? 'bg-orange-200 text-orange-800'
//                                                     : 'bg-yellow-200 text-yellow-800'
//                                                 }`}>
//                                                 {product.quantity}
//                                             </span>
//                                         </td>
//                                         <td className="py-3 px-6 text-center">{product.category}</td>
//                                         <td className="py-3 px-6 text-right font-medium">$ {product.price}</td>
//                                     </tr>
//                                 ))}
//                             </tbody>
//                         </table>
//                     </div>
//                 </Modal>
//             )}

//             {showTopSellingModal && (
//                 <Modal title="Top Selling Products" onClose={() => setShowTopSellingModal(false)}>
//                     <div className="overflow-x-auto">
//                         <table className="min-w-full bg-white">
//                             <thead>
//                                 <tr className="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
//                                     <th className="py-3 px-6 text-left">Rank</th>
//                                     <th className="py-3 px-6 text-left">Product Name</th>
//                                     <th className="py-3 px-6 text-left">SKU</th>
//                                 </tr>
//                             </thead>
//                             <tbody className="text-gray-600 text-sm">
//                                 {topSellingProducts.map((product, index) => (
//                                     <tr key={product.id} className="border-b border-gray-200 hover:bg-gray-50">
//                                         <td className="py-3 px-6 text-left">
//                                             <div className={`w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold ${index === 0 ? 'bg-yellow-100 text-yellow-800 border-2 border-yellow-300'
//                                                 : index === 1 ? 'bg-gray-200 text-gray-800 border-2 border-gray-300'
//                                                     : index === 2 ? 'bg-orange-100 text-orange-800 border-2 border-orange-300'
//                                                         : 'bg-blue-50 text-blue-800'
//                                                 }`}>
//                                                 {index + 1}
//                                             </div>
//                                         </td>
//                                         <td className="py-3 px-6 text-left font-medium">{product.name}</td>
//                                         <td className="py-3 px-6 text-left">{product.sku}</td>
//                                     </tr>
//                                 ))}
//                             </tbody>
//                         </table>
//                     </div>
//                 </Modal>
//             )}
//         </div>
//     );
// }


import { useEffect, useState } from 'react';
import {
    Users,
    ShoppingBag,
    CreditCard,
    Package,
    AlertTriangle,
    RefreshCcw,
    Award,
    X,
    BarChart
} from 'lucide-react';

export default function DashboardHeader() {
    const [role, setRole] = useState('');
    const [totalUsers, setTotalUsers] = useState(0);
    const [totalOrders, setTotalOrders] = useState(0);
    const [totalRevenue, setTotalRevenue] = useState(0);
    const [totalProducts, setTotalProducts] = useState(0);
    const [lowStockProducts, setLowStockProducts] = useState([]);
    const [topSellingProducts, setTopSellingProducts] = useState([]);
    const [showLowStockModal, setShowLowStockModal] = useState(false);
    const [showTopSellingModal, setShowTopSellingModal] = useState(false);
    const [loading, setLoading] = useState(false);
    const [metrics, setMetrics] = useState({
        users: 0,
        orders: 0,
        revenue: 0,
        products: 0,
        lowStockAlerts: 0
    });

    // Get role from localStorage
    useEffect(() => {
        const userRole = localStorage.getItem('role');
        setRole(userRole || '');
    }, []);

    const fetchDashboardData = async () => {
        setLoading(true);
        try {
            const [usersRes, ordersRes, transactionsRes, productsRes] = await Promise.all([
                fetch('http://localhost:5000/users'),
                fetch('http://localhost:5000/orders'),
                fetch('http://localhost:5000/transactions'),
                fetch('http://localhost:5000/products')
            ]);

            const [usersData, ordersData, transactionsData, productsData] = await Promise.all([
                usersRes.json(),
                ordersRes.json(),
                transactionsRes.json(),
                productsRes.json()
            ]);

            // Low stock products (quantity <= 10)
            const lowStock = productsData.filter(product => product.quantity <= 10);

            // Top selling products: add order count to each product
            const productsWithOrderCount = productsData.map(product => {
                const orderCount = ordersData.filter(order => order.productId === product.id).length;
                return { ...product, orderCount };
            });

            const sortedTopSellingProducts = productsWithOrderCount.sort((a, b) => b.orderCount - a.orderCount);

            // Total revenue
            const totalRevenueCalc = transactionsData.reduce((total, transaction) => total + transaction.amount, 0);

            // Set states
            setTotalUsers(usersData.length);
            setTotalOrders(ordersData.length);
            setTotalRevenue(totalRevenueCalc.toFixed(2));
            setTotalProducts(productsData.length);
            setLowStockProducts(lowStock);
            setTopSellingProducts(sortedTopSellingProducts);

            setMetrics({
                users: usersData.length,
                orders: ordersData.length,
                revenue: totalRevenueCalc,
                products: productsData.length,
                lowStockAlerts: lowStock.length
            });
        } catch (err) {
            console.error('Error fetching dashboard data:', err);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchDashboardData();
    }, []);

    const Modal = ({ title, children, onClose }) => (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div className="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-screen overflow-auto">
                <div className="flex justify-between items-center p-6 border-b">
                    <h2 className="text-2xl font-bold text-gray-800">{title}</h2>
                    <button onClick={onClose} className="p-2 rounded-full hover:bg-gray-100 transition-colors">
                        <X size={24} className="text-gray-500" />
                    </button>
                </div>
                <div className="p-6">{children}</div>
            </div>
        </div>
    );

    const cards = [
        { label: 'Total Users', value: totalUsers, icon: Users, gradient: 'from-blue-500 to-blue-600', textColor: 'text-blue-100', roles: ['Admin', 'Manager'] },
        { label: 'Total Orders', value: totalOrders, icon: ShoppingBag, gradient: 'from-green-500 to-green-600', textColor: 'text-green-100', roles: ['Admin', 'Manager', 'Staff'] },
        { label: 'Total Revenue', value: `$ ${totalRevenue}`, icon: CreditCard, gradient: 'from-purple-500 to-purple-600', textColor: 'text-purple-100', roles: ['Admin', 'Manager'] },
        { label: 'Total Products', value: totalProducts, icon: Package, gradient: 'from-orange-500 to-orange-600', textColor: 'text-orange-100', roles: ['Admin', 'Manager'] },
        { label: 'Low Stock Alerts', value: metrics.lowStockAlerts, icon: AlertTriangle, gradient: 'from-red-500 to-red-600', textColor: 'text-red-100', onClick: () => setShowLowStockModal(true), roles: ['Admin', 'Manager', 'Staff'] },
        { label: 'Top Selling', value: "View Products", icon: Award, gradient: 'from-blue-600 to-blue-700', textColor: 'text-blue-100', onClick: () => setShowTopSellingModal(true), isText: true, roles: ['Admin', 'Manager'] }
    ];

    return (
        <div className="rounded-xl mb-6">
            <div className="mb-6 flex flex-col lg:flex-row justify-between items-start lg:items-center">
                <div className="flex items-center">
                    <BarChart size={24} className="text-blue-600 mr-3" />
                    <div>
                        <h1 className="text-2xl font-bold text-gray-800">Dashboard</h1>
                        <p className="text-sm text-gray-500 mt-1">Business Analytics</p>
                    </div>
                </div>
                <div className="flex items-center space-x-4 mt-4 lg:mt-0">
                    <div className="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-sm font-medium">
                        {new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                    </div>
                    <button
                        onClick={window.location.reload}
                        className="flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg transition-colors"
                    >
                        <RefreshCcw size={16} className="mr-2" />
                        <span>Refresh Data</span>
                    </button>
                </div>
            </div>

            <div className="flex gap-4 justify-between flex-wrap">
                {cards.filter(card => card.roles.includes(role)).map(({ label, value, icon: Icon, gradient, textColor, onClick, isText }) => (
                    <div
                        key={label}
                        onClick={onClick}
                        className={`flex-shrink-0 w-[180px] bg-gradient-to-r ${gradient} p-3 rounded-lg text-white ${onClick ? 'cursor-pointer hover:scale-105 transition-transform' : ''}`}
                    >
                        <div className="flex justify-between items-center">
                            <div>
                                <p className={`text-xs ${textColor}`}>{label}</p>
                                <p className={`font-bold ${isText ? 'text-sm' : 'text-lg'}`}>
                                    {typeof value === 'number' ? value.toLocaleString() : value}
                                </p>
                            </div>
                            <div className="p-2 bg-white bg-opacity-20 rounded-full">
                                <Icon size={16} className="text-black" />
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {showLowStockModal && (
                <Modal title="Low Stock Products" onClose={() => setShowLowStockModal(false)}>
                    <div className="overflow-x-auto">
                        <table className="min-w-full bg-white">
                            <thead>
                                <tr className="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                    <th className="py-3 px-6 text-left">Product Name</th>
                                    <th className="py-3 px-6 text-left">SKU</th>
                                    <th className="py-3 px-6 text-center">Quantity</th>
                                    <th className="py-3 px-6 text-center">Category</th>
                                    <th className="py-3 px-6 text-right">Price</th>
                                </tr>
                            </thead>
                            <tbody className="text-gray-600 text-sm">
                                {lowStockProducts.map(product => (
                                    <tr key={product.id} className="border-b border-gray-200 hover:bg-gray-50">
                                        <td className="py-3 px-6 text-left font-medium">{product.name}</td>
                                        <td className="py-3 px-6 text-left">{product.sku}</td>
                                        <td className="py-3 px-6 text-center">{product.quantity}</td>
                                        <td className="py-3 px-6 text-center">{product.category}</td>
                                        <td className="py-3 px-6 text-right font-medium">$ {product.price}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </Modal>
            )}

            {showTopSellingModal && (
                <Modal title="Top Selling Products" onClose={() => setShowTopSellingModal(false)}>
                    <div className="overflow-x-auto">
                        <table className="min-w-full bg-white">
                            <thead>
                                <tr className="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                    <th className="py-3 px-6 text-left">Rank</th>
                                    <th className="py-3 px-6 text-left">Product Name</th>
                                    <th className="py-3 px-6 text-left">SKU</th>
                                </tr>
                            </thead>
                            <tbody className="text-gray-600 text-sm">
                                {topSellingProducts.map((product, index) => (
                                    <tr key={product.id} className="border-b border-gray-200 hover:bg-gray-50">
                                        <td className="py-3 px-6 text-left">{index + 1}</td>
                                        <td className="py-3 px-6 text-left font-medium">{product.name}</td>
                                        <td className="py-3 px-6 text-left">{product.sku}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </Modal>
            )}
        </div>
    );
}
