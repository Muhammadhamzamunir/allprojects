import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { Loader, Download, Plus } from 'lucide-react';

const OrdersPage = () => {
  const [orders, setOrders] = useState([]);
  const [products, setProducts] = useState([]);
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState(null);
  const userId = localStorage.getItem('userId')
  const [filterStatus, setFilterStatus] = useState('all'); // 'all', 'pending', 'completed', 'cancelled'
  const [searchQuery, setSearchQuery] = useState(''); // Search by Order ID or Product Name
  const [sortKey, setSortKey] = useState('orderDate'); // default sort field
  const [sortOrder, setSortOrder] = useState('desc'); // 'asc' or 'desc'


  // For creating/editing order
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [selectedProducts, setSelectedProducts] = useState([]);
  const [currentOrder, setCurrentOrder] = useState(null);
  const [totalPrice, setTotalPrice] = useState(0);

  // For payment modal
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false);
  const [paymentMethod, setPaymentMethod] = useState('');
  const [processingOrder, setProcessingOrder] = useState(null);
  const [showQR, setShowQR] = useState(false);

  // Fetch all orders and products on component mount
  useEffect(() => {
    const fetchOrdersAndProducts = async () => {
      setIsLoading(true);
      try {
        const [ordersResponse, productsResponse] = await Promise.all([
          axios.get('http://localhost:5000/orders'),
          axios.get('http://localhost:5000/products')
        ]);

        setOrders(ordersResponse.data);
        setProducts(productsResponse.data);
        setError(null);
      } catch (err) {
        setError('Failed to fetch data. Please try again later.');
        console.error('Error fetching data:', err);
      } finally {
        setIsLoading(false);
      }
    };

    fetchOrdersAndProducts();
  }, []);

  // Calculate total price based on selected products
  useEffect(() => {
    const total = selectedProducts.reduce((sum, item) => {
      const product = products.find(p => p._id === item.product);
      return sum + (product ? product.price * item.quantity : 0);
    }, 0);

    setTotalPrice(total);
  }, [selectedProducts, products]);

  // Handle order deletion
  const handleDeleteOrder = async (orderId) => {
    if (window.confirm('Are you sure you want to delete this order?')) {
      try {
        await axios.delete(`/api/orders/${orderId}`);
        setOrders(orders.filter(order => order._id !== orderId));
      } catch (err) {
        setError('Failed to delete the order.');
        console.error('Error deleting order:', err);
      }
    }
  };
  const filteredOrders = orders
    .filter(order => {
      // Filter by status
      if (filterStatus !== 'all' && order.status !== filterStatus) return false;

      // Filter by search query (Order ID or Product Name)
      if (searchQuery) {
        const orderIdMatch = order._id.toLowerCase().includes(searchQuery.toLowerCase());
        const productMatch = order.products.some(item => {
          const product = products.find(p => p._id === item.product);
          return product && product.name.toLowerCase().includes(searchQuery.toLowerCase());
        });
        return orderIdMatch || productMatch;
      }

      return true;
    })
    .sort((a, b) => {
      let valA, valB;

      if (sortKey === 'totalPrice') {
        valA = a.totalPrice;
        valB = b.totalPrice;
      } else if (sortKey === 'orderDate') {
        valA = new Date(a.orderDate).getTime();
        valB = new Date(b.orderDate).getTime();
      } else if (sortKey === 'status') {
        valA = a.status || '';
        valB = b.status || '';
      }

      if (valA < valB) return sortOrder === 'asc' ? -1 : 1;
      if (valA > valB) return sortOrder === 'asc' ? 1 : -1;
      return 0;
    });


  // Open modal to create new order
  const handleCreateOrder = () => {
    setCurrentOrder(null);
    setSelectedProducts([]);
    setTotalPrice(0);
    setIsModalOpen(true);
  };

  // Open modal to edit existing order
  const handleEditOrder = (order) => {
    setCurrentOrder(order);
    setSelectedProducts(order.products);
    setIsModalOpen(true);
  };

  // Handle adding product to order
  const handleAddProduct = () => {
    setSelectedProducts([...selectedProducts, { product: '', quantity: 1 }]);
  };

  // Handle product selection change
  const handleProductChange = (index, productId) => {
    const updatedProducts = [...selectedProducts];
    updatedProducts[index].product = productId;
    setSelectedProducts(updatedProducts);
  };

  // Handle quantity change
  const handleQuantityChange = (index, quantity) => {
    const updatedProducts = [...selectedProducts];
    updatedProducts[index].quantity = parseInt(quantity) || 1;
    setSelectedProducts(updatedProducts);
  };

  // Remove product from order
  const handleRemoveProduct = (index) => {
    const updatedProducts = [...selectedProducts];
    updatedProducts.splice(index, 1);
    setSelectedProducts(updatedProducts);
  };

  // Open payment modal for transaction completion
  const handleInitiatePayment = (order) => {
    setProcessingOrder(order);
    setPaymentMethod('');
    setShowQR(false);
    setIsPaymentModalOpen(true);
  };

  // Handle payment method selection
  const handlePaymentMethodSelect = (method) => {
    setPaymentMethod(method);
    if (method === 'online') {
      setShowQR(true);
    } else {
      setShowQR(false);
    }
  };

  const handleCompleteTransaction = async () => {
    if (!processingOrder) {
      alert('No order selected for transaction.');
      return;
    }

    if (!paymentMethod) {
      alert('Please select a payment method.');
      return;
    }

    try {
      const payload = {
        paymentMethod: paymentMethod,
        user: processingOrder.user,
        order: processingOrder._id,
        products: processingOrder.products,
        amount: processingOrder.totalPrice
      };
      const response = await axios.post(
        `http://localhost:5000/transactions/complete`,
        payload
      );

      setOrders(prevOrders =>
        prevOrders.map(order =>
          order._id === processingOrder._id
            ? { ...order, status: 'completed' }
            : order
        )
      );

      setIsPaymentModalOpen(false);
      setProcessingOrder(null);
      setPaymentMethod('');
      setShowQR(false);
      setError(null);

      console.log('Transaction Completed:', response.data);
    } catch (err) {
      console.error('Error completing transaction:', err);
      setError(err.response?.data?.message || 'Failed to complete the transaction.');
    }
  };



  const handleSubmitOrder = async () => {
    if (selectedProducts.length === 0) {
      alert('Please add at least one product to the order');
      return;
    }

    if (!userId) {
      alert('User ID is missing, please select user.');
      return;
    }

    const orderData = {
      products: selectedProducts.map(item => ({
        product: typeof item.product === 'object' ? item.product._id : item.product,
        quantity: item.quantity
      })),
      totalPrice,
      user: userId,
      status: currentOrder ? currentOrder.status : 'pending'
    };

    console.log('Submitting Order:', orderData);

    try {
      if (currentOrder) {
        // Update existing order
        await axios.put(`http://localhost:5000/orders/${currentOrder._id}`, orderData);
        setOrders(orders.map(order =>
          order._id === currentOrder._id ? { ...order, ...orderData } : order
        ));
      } else {
        // Create new order
        const response = await axios.post('http://localhost:5000/orders', orderData);
        setOrders([...orders, response.data]);
      }

      setIsModalOpen(false);
      setError(null);  // Clear any previous errors
    } catch (err) {
      console.error('Error saving order:', err);
      setError(err.response?.data?.message || 'Failed to save the order.');
    }
  };

  // Get status badge class based on status
  const getStatusBadgeClass = (status) => {
    switch (status) {
      case 'completed':
        return 'bg-green-100 text-green-800';
      case 'pending':
        return 'bg-yellow-100 text-yellow-800';
      case 'cancelled':
        return 'bg-red-100 text-red-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  // SVG QR Code (simulated)
  const QRCodeSVG = () => (
    <svg width="200" height="200" viewBox="0 0 200 200" className="mx-auto">
      <rect x="0" y="0" width="200" height="200" fill="white" />
      <rect x="20" y="20" width="160" height="160" fill="white" stroke="black" strokeWidth="2" />
      <g transform="translate(40, 40)">
        {/* QR code pattern (simplified for demonstration) */}
        <rect x="0" y="0" width="16" height="16" fill="black" />
        <rect x="16" y="0" width="16" height="16" fill="black" />
        <rect x="32" y="0" width="16" height="16" fill="black" />
        <rect x="64" y="0" width="16" height="16" fill="black" />
        <rect x="96" y="0" width="16" height="16" fill="black" />
        <rect x="0" y="16" width="16" height="16" fill="black" />
        <rect x="96" y="16" width="16" height="16" fill="black" />
        <rect x="0" y="32" width="16" height="16" fill="black" />
        <rect x="32" y="32" width="16" height="16" fill="black" />
        <rect x="48" y="32" width="16" height="16" fill="black" />
        <rect x="64" y="32" width="16" height="16" fill="black" />
        <rect x="96" y="32" width="16" height="16" fill="black" />
        <rect x="0" y="48" width="16" height="16" fill="black" />
        <rect x="96" y="48" width="16" height="16" fill="black" />
        <rect x="0" y="64" width="16" height="16" fill="black" />
        <rect x="16" y="64" width="16" height="16" fill="black" />
        <rect x="32" y="64" width="16" height="16" fill="black" />
        <rect x="48" y="64" width="16" height="16" fill="black" />
        <rect x="64" y="64" width="16" height="16" fill="black" />
        <rect x="80" y="64" width="16" height="16" fill="black" />
        <rect x="96" y="64" width="16" height="16" fill="black" />
        <rect x="32" y="80" width="16" height="16" fill="black" />
        <rect x="64" y="80" width="16" height="16" fill="black" />
        <rect x="0" y="96" width="16" height="16" fill="black" />
        <rect x="16" y="96" width="16" height="16" fill="black" />
        <rect x="32" y="96" width="16" height="16" fill="black" />
        <rect x="48" y="96" width="16" height="16" fill="black" />
        <rect x="64" y="96" width="16" height="16" fill="black" />
        <rect x="80" y="96" width="16" height="16" fill="black" />
        <rect x="96" y="96" width="16" height="16" fill="black" />
      </g>
      {/* Positioning squares */}
      <rect x="40" y="40" width="24" height="24" fill="white" />
      <rect x="44" y="44" width="16" height="16" fill="black" />
      <rect x="40" y="120" width="24" height="24" fill="white" />
      <rect x="44" y="124" width="16" height="16" fill="black" />
      <rect x="120" y="40" width="24" height="24" fill="white" />
      <rect x="124" y="44" width="16" height="16" fill="black" />
    </svg>
  );

  // Render loading state
  if (isLoading) {
    return (
      <div className="flex flex-col items-center justify-center py-12">
        <Loader className="h-8 w-8 text-blue-600 animate-spin" />
        <p className="mt-4 text-gray-500">Loading orders...</p>
      </div>
    );
  }

  // Render error state
  if (error) {
    return (
      <div className="flex justify-center items-center h-screen">
        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
          <p>{error}</p>
        </div>
      </div>
    );
  }
  const exportToCSV = () => {
    // Ensure we have orders to export
    if (!orders || orders.length === 0) {
      alert('No orders available to export');
      return;
    }

    // Define fields to include in the CSV
    const fields = [
      { name: '_id', label: 'Order ID' },
      { name: 'orderDate', label: 'Date' },
      { name: 'products', label: 'Products' },
      { name: 'totalPrice', label: 'Total' },
      { name: 'status', label: 'Status' },
      { name: 'paymentMethod', label: 'Payment Method' }
    ];

    // Create CSV header row
    const csvHeader = fields.map(field => `"${field.label}"`).join(',') + '\n';

    // Create CSV rows from order data
    const csvRows = orders.map(order => {
      return fields.map(field => {
        let value = '';

        // Special handling for different fields
        if (field.name === 'orderDate') {
          // Format date
          value = new Date(order.orderDate).toLocaleDateString();
        } else if (field.name === 'products') {
          // Format products as a list
          value = order.products.map(item => {
            const product = products.find(p => p._id === item.product);
            return `${product ? product.name : 'Unknown Product'} (x${item.quantity})`;
          }).join('; ');
        } else if (field.name === 'totalPrice') {
          // Format price as currency
          value = `$${order.totalPrice.toFixed(2)}`;
        } else if (field.name === 'status') {
          // Capitalize status
          value = order.status
            ? order.status.charAt(0).toUpperCase() + order.status.slice(1)
            : 'Pending';
        } else if (field.name === 'paymentMethod') {
          // Handle payment method which might be undefined
          value = order.paymentMethod || '';
        } else {
          // Get regular field value
          value = order[field.name] !== undefined ? order[field.name].toString() : '';
        }

        // Escape quotes and wrap in quotes to handle commas
        return `"${value.replace(/"/g, '""')}"`;
      }).join(',');
    }).join('\n');

    // Combine header and rows
    const csvString = csvHeader + csvRows;

    // Create a blob and download link
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    // Set up download attributes
    const date = new Date().toISOString().split('T')[0]; // YYYY-MM-DD format
    link.setAttribute('href', url);
    link.setAttribute('download', `orders-${date}.csv`);
    link.style.visibility = 'hidden';

    // Append to document, trigger download, and clean up
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    // Clean up the URL object
    URL.revokeObjectURL(url);
  };
  return (
    <div className="container mx-auto px-4 py-8">
      <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-4">
        {/* Search */}
        <input
          type="text"
          placeholder="Search by Order ID or Product"
          value={searchQuery}
          onChange={(e) => setSearchQuery(e.target.value)}
          className="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-1/3"
        />

        {/* Filter by Status */}
        <select
          value={filterStatus}
          onChange={(e) => setFilterStatus(e.target.value)}
          className="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-1/4"
        >
          <option value="all">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="completed">Completed</option>
          <option value="cancelled">Cancelled</option>
        </select>

        {/* Sort */}
        <select
          value={sortKey + '-' + sortOrder}
          onChange={(e) => {
            const [key, order] = e.target.value.split('-');
            setSortKey(key);
            setSortOrder(order);
          }}
          className="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-1/4"
        >
          <option value="orderDate-desc">Date (Newest)</option>
          <option value="orderDate-asc">Date (Oldest)</option>
          <option value="totalPrice-desc">Total (High → Low)</option>
          <option value="totalPrice-asc">Total (Low → High)</option>
          <option value="status-asc">Status (A → Z)</option>
          <option value="status-desc">Status (Z → A)</option>
        </select>
      </div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold text-gray-800">Orders</h1>

        <div className=' flex gap-2'>
          <button
            onClick={exportToCSV}
            className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center"
          >
            <Download size={18} className="mr-1" />
            Export CSV
          </button>
          <button
            onClick={handleCreateOrder}
            className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out w-full md:w-auto justify-center"
          >
            <Plus className="h-5 w-5" />
            <span>Add New Order</span>
          </button>
        </div>

      </div>

      {/* Order list as table */}
      {orders.length === 0 ? (
        <div className="text-center py-10">
          <p className="text-gray-500 text-lg">No orders found. Create your first order!</p>
        </div>
      ) : (
        <div className="overflow-x-auto">
          <table className="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">
            <thead>
              <tr className="bg-gray-50">
                <th className="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Order ID</th>
                <th className="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Date</th>
                <th className="py-3 px-4 text-left text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Products</th>
                <th className="py-3 px-4 text-right text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Total</th>
                <th className="py-3 px-4 text-center text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Transaction Status</th>
                <th className="py-3 px-4 text-center text-sm font-medium text-gray-600 uppercase tracking-wider border-b">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-200">
              {filteredOrders.map(order => {
                // Compute totalPrice if not already present
                const totalPrice =
                  order.totalPrice ??
                  order.products.reduce((sum, item) => {
                    const product = products.find(p => p._id === item.product);
                    return sum + (product ? product.price * item.quantity : 0);
                  }, 0);

                return (
                  <tr key={order._id} className="hover:bg-gray-50">
                    <td className="py-3 px-4 whitespace-nowrap">#{order._id}</td>
                    <td className="py-3 px-4 whitespace-nowrap text-sm text-gray-500">
                      {new Date(order.orderDate).toLocaleDateString()}
                    </td>
                    <td className="py-3 px-4">
                      <table className="min-w-full">
                        <tbody>
                          {order.products.map((item, idx) => {
                            const product = products.find(p => p._id === item.product);
                            return (
                              <tr key={idx} className="border-b border-gray-100 last:border-b-0">
                                <td className="py-1 text-sm">{product ? product.name : 'Unknown Product'}</td>
                                <td className="py-1 text-sm text-right font-medium">x{item.quantity}</td>
                              </tr>
                            );
                          })}
                        </tbody>
                      </table>
                    </td>
                    <td className="py-3 px-4 whitespace-nowrap text-right font-bold">${totalPrice.toFixed(2)}</td>
                    <td className="py-3 px-4 text-center">
                      <span
                        className={`px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusBadgeClass(order.status || 'pending')}`}
                      >
                        {order.status ? order.status.charAt(0).toUpperCase() + order.status.slice(1) : 'Pending'}
                      </span>
                      {order.paymentMethod && (
                        <span className="block text-xs text-gray-500 mt-1">Paid via {order.paymentMethod}</span>
                      )}
                    </td>
                    <td className="py-3 px-4">
                      <div className="flex justify-center space-x-2">
                        <button
                          onClick={() => handleEditOrder(order)}
                          className="bg-gray-100 hover:bg-gray-200 text-gray-800 py-1 px-3 rounded text-sm"
                        >
                          Edit
                        </button>
                        {order.status !== 'completed' && (
                          <button
                            onClick={() => handleInitiatePayment(order)}
                            className="bg-green-100 hover:bg-green-200 text-green-800 py-1 px-3 rounded text-sm"
                          >
                            Complete
                          </button>
                        )}
                        <button
                          onClick={() => handleDeleteOrder(order._id)}
                          className="bg-red-50 hover:bg-red-100 text-red-600 py-1 px-3 rounded text-sm"
                        >
                          Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                );
              })}
            </tbody>

          </table>
        </div>
      )}

      {/* Order Form Modal */}
      {isModalOpen && (
        <div className="fixed inset-0 bg-black/50 bg-opacity-50 flex justify-center items-center z-50">
          <div className="bg-white rounded-lg shadow-xl w-full max-w-md p-6 max-h-screen overflow-y-auto">
            <div className="flex justify-between items-center mb-4">
              <h2 className="text-xl font-bold">
                {currentOrder ? 'Edit Order' : 'Create New Order'}
              </h2>
              <button
                onClick={() => setIsModalOpen(false)}
                className="text-gray-400 hover:text-gray-600"
              >
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
                </svg>
              </button>
            </div>

            <div className="space-y-4">
              {/* Product Selection */}
              <div>
                <div className="flex justify-between items-center mb-2">
                  <h3 className="font-medium">Products</h3>
                  <button
                    onClick={handleAddProduct}
                    className="text-blue-600 hover:text-blue-700 text-sm font-medium"
                  >
                    + Add Product
                  </button>
                </div>

                {selectedProducts.length === 0 ? (
                  <p className="text-gray-500 text-sm py-2">No products added yet</p>
                ) : (
                  <table className="min-w-full border border-gray-200 rounded-md">
                    <thead className="bg-gray-50">
                      <tr>
                        <th className="py-2 px-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th className="py-2 px-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Qty</th>
                        <th className="py-2 px-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-12">Action</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-gray-200">
                      {selectedProducts.map((item, index) => (
                        <tr key={index}>
                          <td className="py-2 px-3">
                            <select
                              value={item.product}
                              onChange={(e) => handleProductChange(index, e.target.value)}
                              className="w-full border border-gray-300 rounded-md px-2 py-1 text-sm"
                              required
                            >
                              <option value="">Select a product</option>
                              {products.map(product => (
                                <option key={product._id} value={product._id}>
                                  {product.name} - ${product.price}
                                </option>
                              ))}
                            </select>
                          </td>
                          <td className="py-2 px-3 text-center">
                            <input
                              type="number"
                              min="1"
                              value={item.quantity}
                              onChange={(e) => handleQuantityChange(index, e.target.value)}
                              className="w-16 border border-gray-300 rounded-md px-2 py-1 text-sm text-center"
                              required
                            />
                          </td>
                          <td className="py-2 px-3 text-center">
                            <button
                              onClick={() => handleRemoveProduct(index)}
                              className="text-red-500 hover:text-red-700"
                            >
                              <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clipRule="evenodd" />
                              </svg>
                            </button>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                )}
              </div>

              {/* Order Summary */}
              <div className="border-t border-gray-200 pt-4">
                <table className="min-w-full">
                  <tbody>
                    <tr>
                      <td className="py-2 font-medium">Total Price:</td>
                      <td className="py-2 text-right font-bold text-lg">${totalPrice.toFixed(2)}</td>
                    </tr>
                    {currentOrder && (
                      <tr>
                        <td className="py-2 font-medium">Transaction Status:</td>
                        <td className="py-2 text-right">
                          <select
                            className="border border-gray-300 rounded-md px-2 py-1 text-sm"
                            defaultValue={currentOrder.status || 'pending'}
                            onChange={(e) => setCurrentOrder({ ...currentOrder, status: e.target.value })}
                          >
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                          </select>
                        </td>
                      </tr>
                    )}
                  </tbody>
                </table>
              </div>

              {/* Form Actions */}
              <div className="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <button
                  onClick={() => setIsModalOpen(false)}
                  className="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
                >
                  Cancel
                </button>
                <button
                  onClick={handleSubmitOrder}
                  className="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                >
                  {currentOrder ? 'Update Order' : 'Create Order'}
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Payment Modal */}
      {isPaymentModalOpen && processingOrder && (
        <div className="fixed inset-0 bg-black/50 bg-opacity-50 flex justify-center items-center z-50">
          <div className="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
            <div className="flex justify-between items-center mb-4">
              <h2 className="text-xl font-bold">Complete Transaction</h2>
              <button
                onClick={() => setIsPaymentModalOpen(false)}
                className="text-gray-400 hover:text-gray-600"
              >
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
                </svg>
              </button>
            </div>

            <div className="mb-4">
              <p className="text-gray-700 mb-2">Order #{processingOrder._id.slice(-6)}</p>
              <p className="text-lg font-bold">Total: ${processingOrder.totalPrice.toFixed(2)}</p>
            </div>

            <div className="mb-6">
              <h3 className="font-medium mb-3">Select Payment Method</h3>
              <div className="grid grid-cols-2 gap-4">
                <div
                  className={`border rounded-lg p-4 text-center cursor-pointer transition ${paymentMethod === 'cash' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300'}`}
                  onClick={() => handlePaymentMethodSelect('cash')}
                >
                  <div className="mb-2">
                    <svg className="w-8 h-8 mx-auto text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                      <path fillRule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                    </svg>
                  </div>
                  <span className="font-medium">Cash</span>
                </div>
                <div
                  className={`border rounded-lg p-4 text-center cursor-pointer transition ${paymentMethod === 'online' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300'}`}
                  onClick={() => handlePaymentMethodSelect('online')}
                >
                  <div className="mb-2">
                    <svg className="w-8 h-8 mx-auto text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                      <path fillRule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                    </svg>
                  </div>
                  <span className="font-medium">Online</span>
                </div>
              </div>
            </div>

            {/* QR Code for online payment */}
            {showQR && (
              <div className="mb-6 text-center">
                <h3 className="font-medium mb-2">Scan QR Code to Pay</h3>
                <div className="border border-gray-200 rounded-lg p-4 bg-white">
                  <QRCodeSVG />
                  <p className="mt-3 text-sm text-gray-500">Scan with your banking app</p>
                </div>
              </div>
            )}

            <div className="flex justify-end space-x-3">
              <button
                onClick={() => setIsPaymentModalOpen(false)}
                className="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
              >
                Cancel
              </button>
              <button
                onClick={handleCompleteTransaction}
                disabled={!paymentMethod}
                className={`px-4 py-2 rounded-md ${paymentMethod ? 'bg-green-600 hover:bg-green-700 text-white' : 'bg-gray-200 text-gray-500 cursor-not-allowed'}`}
              >
                Complete Payment
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default OrdersPage;