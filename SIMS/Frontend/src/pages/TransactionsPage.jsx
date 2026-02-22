import React, { useState, useEffect } from 'react';
import axios from 'axios';
import {
  Search,
  Filter,
  Download,
  CreditCard,
  Calendar,
  CheckCircle,
  AlertCircle,
  Clock,
  ChevronDown,
  ChevronUp,
  ArrowUpDown,
  User,
  DollarSign,
  RefreshCcw,
  X,
  Package,
  Hash,
  ShoppingBag,
  ExternalLink,
  Copy,
  Loader
} from 'lucide-react';

const TransactionsPage = () => {
  const [transactions, setTransactions] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [searchTerm, setSearchTerm] = useState('');
  const [sortField, setSortField] = useState('transactionDate');
  const [sortDirection, setSortDirection] = useState('desc');
  const [filterStatus, setFilterStatus] = useState('all');
  const [isFilterOpen, setIsFilterOpen] = useState(false);
  const [selectedTransaction, setSelectedTransaction] = useState(null);
  const [isModalOpen, setIsModalOpen] = useState(false);

  useEffect(() => {
    fetchTransactions();
  }, []);

  const handleDeleteTransaction = async (id) => {
    if (!window.confirm('Are you sure you want to delete this transaction?')) return;
    try {
      await axios.delete(`http://localhost:5000/transactions/${id}`);
      // Remove deleted transaction from state
      setTransactions(transactions.filter(tx => tx._id !== id));
      closeModal();
      alert('Transaction deleted successfully.');
    } catch (error) {
      console.error('Error deleting transaction:', error);
      alert('Failed to delete transaction. Please try again.');
    }
  };

  // Edit transaction (example: update status or amount)
  const handleEditTransaction = async (updatedFields) => {
    try {
      const response = await axios.put(
        `http://localhost:5000/transactions/${selectedTransaction._id}`,
        updatedFields
      );
      // Update transaction in state
      setTransactions(transactions.map(tx => tx._id === response.data._id ? response.data : tx));
      setSelectedTransaction(response.data); // Update modal
      alert('Transaction updated successfully.');
    } catch (error) {
      console.error('Error updating transaction:', error);
      alert('Failed to update transaction. Please try again.');
    }
  };


  const fetchTransactions = () => {
    setLoading(true);
    axios.get('http://localhost:5000/transactions')
      .then(response => {
        setTransactions(response.data);
        setLoading(false);
      })
      .catch(error => {
        console.error('Error fetching transactions:', error);
        setError('Failed to load transactions. Please try again.');
        setLoading(false);
      });
  };

  // Format date to readable format
  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-IN', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
    }).format(date);
  };

  // Format time to readable format
  const formatTime = (dateString) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-IN', {
      hour: '2-digit',
      minute: '2-digit',
      hour12: true
    }).format(date);
  };

  // Get appropriate status badge color
  const getStatusColor = (status) => {
    switch (status) {
      case 'completed':
        return 'bg-green-100 text-green-800';
      case 'failed':
        return 'bg-red-100 text-red-800';
      default:
        return 'bg-yellow-100 text-yellow-800';
    }
  };

  // Get status icon
  const getStatusIcon = (status) => {
    switch (status) {
      case 'completed':
        return <CheckCircle size={16} className="text-green-600" />;
      case 'failed':
        return <AlertCircle size={16} className="text-red-600" />;
      default:
        return <Clock size={16} className="text-yellow-600" />;
    }
  };

  // Handle sorting
  const handleSort = (field) => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
  };

  // Open transaction details modal
  const openTransactionDetails = (transaction) => {
    setSelectedTransaction(transaction);
    setIsModalOpen(true);
  };

  // Close transaction details modal
  const closeModal = () => {
    setIsModalOpen(false);
    setSelectedTransaction(null);
  };

  // Copy to clipboard function
  const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    // You could add a toast notification here
  };

  // Filter and sort transactions
  const filteredTransactions = transactions
    .filter(transaction => {
      // Apply status filter
      if (filterStatus !== 'all' && transaction.status !== filterStatus) {
        return false;
      }

      // Apply search term
      if (searchTerm) {
        const searchLower = searchTerm.toLowerCase();
        return (
          transaction._id.toLowerCase().includes(searchLower) ||
          transaction.order.toLowerCase().includes(searchLower) ||
          transaction.paymentMethod.toLowerCase().includes(searchLower) ||
          transaction.status.toLowerCase().includes(searchLower) ||
          transaction.amount.toString().includes(searchLower)
        );
      }

      return true;
    })
    .sort((a, b) => {
      // Apply sorting
      if (sortField === 'amount') {
        return sortDirection === 'asc' ? a.amount - b.amount : b.amount - a.amount;
      } else if (sortField === 'transactionDate') {
        return sortDirection === 'asc'
          ? new Date(a.transactionDate) - new Date(b.transactionDate)
          : new Date(b.transactionDate) - new Date(a.transactionDate);
      } else {
        // For string fields
        const fieldA = a[sortField]?.toLowerCase() || '';
        const fieldB = b[sortField]?.toLowerCase() || '';
        return sortDirection === 'asc'
          ? fieldA.localeCompare(fieldB)
          : fieldB.localeCompare(fieldA);
      }
    });
  const exportToCSV = () => {
    // Ensure we have transactions to export
    if (!filteredTransactions || filteredTransactions.length === 0) {
      alert('No transactions available to export');
      return;
    }

    // Define fields to include in the CSV
    const fields = [
      { name: '_id', label: 'Transaction ID' },
      { name: 'transactionDate', label: 'Date & Time' },
      { name: 'user', label: 'Customer ID' },
      { name: 'order', label: 'Order ID' },
      { name: 'paymentMethod', label: 'Payment Method' },
      { name: 'amount', label: 'Amount' },
      { name: 'status', label: 'Status' },
      { name: 'productsCount', label: 'Products Count' }
    ];

    // Create CSV header row
    const csvHeader = fields.map(field => `"${field.label}"`).join(',') + '\n';

    // Create CSV rows from transaction data
    const csvRows = filteredTransactions.map(transaction => {
      return fields.map(field => {
        let value = '';

        // Handle special fields
        if (field.name === 'transactionDate') {
          // Format date as YYYY-MM-DD HH:MM:SS
          const date = new Date(transaction.transactionDate);
          value = date.toLocaleString('en-GB');
        } else if (field.name === 'amount') {
          // Format amount as currency
          value = `$${transaction.amount.toFixed(2)}`;
        } else if (field.name === 'productsCount') {
          // Count products
          value = transaction.products?.length || 0;
        } else {
          // Get regular field value
          value = transaction[field.name] !== undefined ? transaction[field.name].toString() : '';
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
    link.setAttribute('download', `transactions-${date}.csv`);
    link.style.visibility = 'hidden';

    // Append to document, trigger download, and clean up
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    // Clean up the URL object
    URL.revokeObjectURL(url);
  };
  return (
    <div className="min-h-screen bg-gray-50">


      {!loading && !error && filteredTransactions.length > 0 && (
        <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {/* Total Transactions */}
          <div className="bg-white overflow-hidden shadow rounded-lg">
            <div className="px-4 py-5 sm:p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0 bg-indigo-100 rounded-md p-3">
                  <CreditCard className="h-6 w-6 text-indigo-600" />
                </div>
                <div className="ml-5 w-0 flex-1">
                  <dl>
                    <dt className="text-sm font-medium text-gray-500 truncate">Total Transactions</dt>
                    <dd className="text-lg font-semibold text-gray-900">{filteredTransactions.length}</dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          {/* Total Revenue */}
          <div className="bg-white overflow-hidden shadow rounded-lg">
            <div className="px-4 py-5 sm:p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0 bg-green-100 rounded-md p-3">
                  <DollarSign className="h-6 w-6 text-green-600" />
                </div>
                <div className="ml-5 w-0 flex-1">
                  <dl>
                    <dt className="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                    <dd className="text-lg font-semibold text-gray-900">
                      ${filteredTransactions.reduce((sum, tx) => sum + tx.amount, 0).toLocaleString()}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          {/* Completed Transactions */}
          <div className="bg-white overflow-hidden shadow rounded-lg">
            <div className="px-4 py-5 sm:p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0 bg-green-100 rounded-md p-3">
                  <CheckCircle className="h-6 w-6 text-green-600" />
                </div>
                <div className="ml-5 w-0 flex-1">
                  <dl>
                    <dt className="text-sm font-medium text-gray-500 truncate">Completed</dt>
                    <dd className="text-lg font-semibold text-gray-900">
                      {filteredTransactions.filter(tx => tx.status === 'completed').length}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          {/* Failed Transactions */}
          <div className="bg-white overflow-hidden shadow rounded-lg">
            <div className="px-4 py-5 sm:p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0 bg-red-100 rounded-md p-3">
                  <AlertCircle className="h-6 w-6 text-red-600" />
                </div>
                <div className="ml-5 w-0 flex-1">
                  <dl>
                    <dt className="text-sm font-medium text-gray-500 truncate">Failed</dt>
                    <dd className="text-lg font-semibold text-gray-900">
                      {filteredTransactions.filter(tx => tx.status === 'failed').length}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}


      {/* Page Header */}
      <div className="bg-white shadow">
        <div className="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center">
            <h1 className="text-2xl font-bold text-gray-900">Transactions</h1>
            <div className="flex items-center space-x-3">
              <button
                onClick={fetchTransactions}
                className="p-2 rounded-full hover:bg-gray-100"
                title="Refresh transactions"
              >
                <RefreshCcw size={20} className="text-gray-600" />
              </button>
              <button
                onClick={exportToCSV}

                className="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center">
                <Download size={16} className="mr-2" />
                Export
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Search and Filters */}
        <div className="mb-6">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            {/* Search */}
            <div className="relative rounded-md shadow-sm max-w-md">
              <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <Search size={18} className="text-gray-400" />
              </div>
              <input
                type="text"
                className="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md"
                placeholder="Search by ID, amount, or status..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
              />
            </div>

            {/* Filter Button */}
            <div className="flex items-center space-x-3">
              <button
                className="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                onClick={() => setIsFilterOpen(!isFilterOpen)}
              >
                <Filter size={16} className="mr-2 text-gray-500" />
                Filter
                {isFilterOpen ? <ChevronUp size={16} className="ml-2" /> : <ChevronDown size={16} className="ml-2" />}
              </button>
            </div>
          </div>

          {/* Filter Options */}
          {isFilterOpen && (
            <div className="mt-4 bg-white p-4 rounded-md shadow">
              <h3 className="text-sm font-medium text-gray-700 mb-3">Filter by Status</h3>
              <div className="flex flex-wrap gap-2">
                <button
                  className={`px-3 py-1 rounded-full text-xs font-medium ${filterStatus === 'all' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800'}`}
                  onClick={() => setFilterStatus('all')}
                >
                  All
                </button>
                <button
                  className={`px-3 py-1 rounded-full text-xs font-medium ${filterStatus === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}`}
                  onClick={() => setFilterStatus('completed')}
                >
                  <CheckCircle size={12} className="inline mr-1" />
                  Completed
                </button>
                <button
                  className={`px-3 py-1 rounded-full text-xs font-medium ${filterStatus === 'initiated' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'}`}
                  onClick={() => setFilterStatus('initiated')}
                >
                  <Clock size={12} className="inline mr-1" />
                  Initiated
                </button>
                <button
                  className={`px-3 py-1 rounded-full text-xs font-medium ${filterStatus === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'}`}
                  onClick={() => setFilterStatus('failed')}
                >
                  <AlertCircle size={12} className="inline mr-1" />
                  Failed
                </button>
              </div>
            </div>
          )}
        </div>

        {/* Transactions List */}
        {loading ? (


          <div className="flex flex-col items-center justify-center py-12">
            <Loader className="h-8 w-8 text-blue-600 animate-spin" />
            <p className="mt-4 text-gray-500">Loading transactions...</p>
          </div>
        ) : error ? (
          <div className="bg-red-50 p-4 rounded-md">
            <div className="flex items-center">
              <AlertCircle className="text-red-400 mr-2" size={20} />
              <p className="text-red-800">{error}</p>
            </div>
            <button
              className="mt-2 text-red-600 hover:text-red-500 text-sm font-medium flex items-center"
              onClick={fetchTransactions}
            >
              <RefreshCcw size={14} className="mr-1" /> Try Again
            </button>
          </div>
        ) : filteredTransactions.length === 0 ? (
          <div className="text-center py-12 bg-white rounded-lg shadow">
            <div className="mx-auto w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">
              <CreditCard size={24} className="text-gray-400" />
            </div>
            <h3 className="mt-2 text-sm font-medium text-gray-900">No transactions found</h3>
            <p className="mt-1 text-sm text-gray-500">
              {searchTerm || filterStatus !== 'all' ?
                "Try adjusting your search or filter to find what you're looking for." :
                "There are no transactions to display yet."}
            </p>
          </div>
        ) : (
          <div className="bg-white shadow overflow-hidden sm:rounded-lg">
            <div className="overflow-x-auto">
              <table className="min-w-full divide-y divide-gray-200">
                <thead className="bg-gray-50">
                  <tr>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                      onClick={() => handleSort('_id')}
                    >
                      <div className="flex items-center">
                        Transaction ID
                        <ArrowUpDown size={14} className="ml-1 text-gray-400" />
                      </div>
                    </th>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                      onClick={() => handleSort('transactionDate')}
                    >
                      <div className="flex items-center">
                        Date & Time
                        <ArrowUpDown size={14} className="ml-1 text-gray-400" />
                      </div>
                    </th>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Customer
                    </th>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                      onClick={() => handleSort('paymentMethod')}
                    >
                      <div className="flex items-center">
                        Payment Method
                        <ArrowUpDown size={14} className="ml-1 text-gray-400" />
                      </div>
                    </th>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                      onClick={() => handleSort('amount')}
                    >
                      <div className="flex items-center">
                        Amount
                        <ArrowUpDown size={14} className="ml-1 text-gray-400" />
                      </div>
                    </th>
                    <th
                      scope="col"
                      className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                      onClick={() => handleSort('status')}
                    >
                      <div className="flex items-center">
                        Status
                        <ArrowUpDown size={14} className="ml-1 text-gray-400" />
                      </div>
                    </th>
                    <th scope="col" className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody className="bg-white divide-y divide-gray-200">
                  {filteredTransactions.map(transaction => (
                    <tr key={transaction._id} className="hover:bg-gray-50">
                      <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #{transaction._id.substring(transaction._id.length - 6)}
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm text-gray-900">{formatDate(transaction.transactionDate)}</div>
                        <div className="text-sm text-gray-500">{formatTime(transaction.transactionDate)}</div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="flex items-center">
                          <div className="flex-shrink-0 h-8 w-8 bg-gray-200 rounded-full flex items-center justify-center">
                            <User size={16} className="text-gray-500" />
                          </div>
                          <div className="ml-3">
                            <div className="text-sm font-medium text-gray-900">
                              User #{transaction.user.substring(transaction.user.length - 6)}
                            </div>
                          </div>
                        </div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span className="inline-flex items-center">
                          <CreditCard size={16} className="mr-1 text-gray-400" />
                          <span className="capitalize">{transaction.paymentMethod}</span>
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm font-medium text-gray-900">${transaction.amount.toLocaleString()}</div>
                        <div className="text-xs text-gray-500">
                          {transaction.products?.length || 0} item{transaction.products?.length !== 1 ? 's' : ''}
                        </div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(transaction.status)}`}>
                          {getStatusIcon(transaction.status)}
                          <span className="ml-1 capitalize">{transaction.status}</span>
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button
                          onClick={() => openTransactionDetails(transaction)}
                          className="text-indigo-600 hover:text-indigo-900 font-medium"
                        >
                          View Details
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* Stats Summary */}

      </div>

      {/* Transaction Details Modal */}
      {isModalOpen && selectedTransaction && (
        <div className="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-full overflow-hidden flex flex-col">
            {/* Modal Header */}
            <div className="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
              <div className="flex items-center">
                <h3 className="text-lg font-medium text-gray-900">Transaction Details</h3>
                <span className={`ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(selectedTransaction.status)}`}>
                  {getStatusIcon(selectedTransaction.status)}
                  <span className="ml-1 capitalize">{selectedTransaction.status}</span>
                </span>
              </div>
              <button
                onClick={closeModal}
                className="text-gray-400 hover:text-gray-500 focus:outline-none"
              >
                <X size={24} />
              </button>
            </div>

            {/* Modal Body - With Scrollable Content */}
            <div className="overflow-y-auto p-6 flex-grow">
              {/* Transaction ID and Date Section */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div className="bg-gray-50 rounded-lg p-4">
                  <div className="flex items-start">
                    <Hash size={18} className="text-gray-500 mt-1 mr-2" />
                    <div>
                      <p className="text-sm font-medium text-gray-500">Transaction ID</p>
                      <div className="flex items-center">
                        <p className="text-base font-medium text-gray-900 mt-1">
                          {selectedTransaction._id}
                        </p>
                        <button
                          className="ml-2 text-gray-400 hover:text-gray-600"
                          onClick={() => copyToClipboard(selectedTransaction._id)}
                          title="Copy to clipboard"
                        >
                          <Copy size={14} />
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div className="bg-gray-50 rounded-lg p-4">
                  <div className="flex items-start">
                    <Calendar size={18} className="text-gray-500 mt-1 mr-2" />
                    <div>
                      <p className="text-sm font-medium text-gray-500">Transaction Date & Time</p>
                      <p className="text-base font-medium text-gray-900 mt-1">
                        {formatDate(selectedTransaction.transactionDate)} at {formatTime(selectedTransaction.transactionDate)}
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              {/* Key Details Section */}
              <div className="mb-6">
                <h4 className="text-sm font-medium text-gray-500 mb-3">Key Details</h4>
                <div className="bg-white border border-gray-200 rounded-lg overflow-hidden">
                  <div className="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200">
                    <div className="p-4">
                      <div className="flex items-center">
                        <User size={16} className="text-gray-500 mr-2" />
                        <p className="text-sm font-medium text-gray-500">Customer ID</p>
                      </div>
                      <div className="mt-1 flex items-center">
                        <p className="text-base font-medium text-gray-900">{selectedTransaction.user}</p>
                        <button
                          className="ml-2 text-gray-400 hover:text-gray-600"
                          onClick={() => copyToClipboard(selectedTransaction.user)}
                          title="Copy to clipboard"
                        >
                          <Copy size={14} />
                        </button>
                      </div>
                    </div>
                    <div className="p-4">
                      <div className="flex items-center">
                        <ShoppingBag size={16} className="text-gray-500 mr-2" />
                        <p className="text-sm font-medium text-gray-500">Order ID</p>
                      </div>
                      <div className="mt-1 flex items-center">
                        <p className="text-base font-medium text-gray-900">{selectedTransaction.order}</p>
                        <button
                          className="ml-2 text-gray-400 hover:text-gray-600"
                          onClick={() => copyToClipboard(selectedTransaction.order)}
                          title="Copy to clipboard"
                        >
                          <Copy size={14} />
                        </button>
                      </div>
                    </div>
                  </div>
                  <div className="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200 border-t border-gray-200">
                    <div className="p-4">
                      <div className="flex items-center">
                        <CreditCard size={16} className="text-gray-500 mr-2" />
                        <p className="text-sm font-medium text-gray-500">Payment Method</p>
                      </div>
                      <p className="text-base font-medium text-gray-900 mt-1 capitalize">{selectedTransaction.paymentMethod}</p>
                    </div>
                    <div className="p-4">
                      <div className="flex items-center">
                        <DollarSign size={16} className="text-gray-500 mr-2" />
                        <p className="text-sm font-medium text-gray-500">Amount</p>
                      </div>
                      <p className="text-xl font-bold text-indigo-600 mt-1">${selectedTransaction.amount.toLocaleString()}</p>
                    </div>
                  </div>
                </div>
              </div>

              {/* Products Section */}
              <div className="mb-6">
                <h4 className="text-sm font-medium text-gray-500 mb-3">Products ({selectedTransaction.products?.length || 0})</h4>
                <div className="bg-white border border-gray-200 rounded-lg overflow-hidden">
                  {selectedTransaction.products && selectedTransaction.products.length > 0 ? (
                    <div className="overflow-x-auto">
                      <table className="min-w-full divide-y divide-gray-200">
                        <thead className="bg-gray-50">
                          <tr>
                            <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Product ID
                            </th>
                            <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Quantity
                            </th>
                            <th scope="col" className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Actions
                            </th>
                          </tr>
                        </thead>
                        <tbody className="bg-white divide-y divide-gray-200">
                          {selectedTransaction.products.map((product) => (
                            <tr key={product._id} className="hover:bg-gray-50">
                              <td className="px-6 py-4 whitespace-nowrap">
                                <div className="flex items-center">
                                  <div className="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-md flex items-center justify-center">
                                    <Package size={20} className="text-gray-500" />
                                  </div>
                                  <div className="ml-4">
                                    <div className="text-sm font-medium text-gray-900">
                                      {product.product}
                                    </div>
                                  </div>
                                </div>
                              </td>
                              <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {product.quantity}
                              </td>
                              <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">

                                <button
                                  className="text-indigo-600 hover:text-indigo-900"
                                //   onClick={() => handleProductAction(product)}
                                >
                                  View
                                </button>
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  ) : (
                    <div className="p-4 text-center text-sm text-gray-500">
                      No products found for this transaction.
                    </div>
                  )}
                </div>
              </div>
            </div>


            {/* Modal Footer */}
            <div className="bg-gray-50 px-6 py-3 border-t border-gray-200 flex justify-end space-x-3">
             
              <button
                onClick={() => handleDeleteTransaction(selectedTransaction._id)}
                className="inline-flex justify-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none"
              >
                Delete
              </button>
              <button
                onClick={closeModal}
                className="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none"
              >
                Close
              </button>
            </div>

          </div>
        </div>
      )}
    </div>
  );
};
export default TransactionsPage;