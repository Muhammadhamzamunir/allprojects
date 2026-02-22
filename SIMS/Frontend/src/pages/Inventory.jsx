import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { QrReader } from '@blackbox-vision/react-qr-reader';
import { Download, Edit2, Loader, Plus, QrCode, Search, Trash2, X } from 'lucide-react';

const InventoryPage = () => {
    const [products, setProducts] = useState([]);
    const [showModal, setShowModal] = useState(false);
    const [scanning, setScanning] = useState(false);
    const [searchTerm, setSearchTerm] = useState('');
    const [sortBy, setSortBy] = useState('name');
    const [sortOrder, setSortOrder] = useState('asc');
    const [loading, setLoading] = useState(true);

    // Form state
    const [name, setName] = useState('');
    const [description, setDescription] = useState('');
    const [sku, setSku] = useState('');
    const [price, setPrice] = useState('');
    const [quantity, setQuantity] = useState('');
    const [category, setCategory] = useState('');
    const [categories, setCategories] = useState([]);
    const [isEditing, setIsEditing] = useState(false);
    const [editingProductId, setEditingProductId] = useState(null);

    useEffect(() => {
        fetchProducts();
        fetchCategories();
    }, []);



    const fetchProducts = async () => {
        setLoading(true);
        try {
            const response = await axios.get('http://localhost:5000/products');
            setProducts(response.data);
        } catch (error) {
            console.error('Error fetching products:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchCategories = async () => {
        try {


            const response = await axios.get('http://localhost:5000/categories');
            setCategories(response.data);
        } catch (error) {
            console.error('Error fetching categories:', error);
        }
    };

    const resetForm = () => {
        setName('');
        setDescription('');
        setSku('');
        setPrice('');
        setQuantity('');
        setCategory('');
        setIsEditing(false);
        setEditingProductId(null);
    };

    const handleOpenModal = (product = null) => {
        if (product) {
            setName(product.name);
            setDescription(product.description || '');
            setSku(product.sku);
            setPrice(product.price);
            setQuantity(product.quantity);
            setCategory(product.category || '');
            setIsEditing(true);
            setEditingProductId(product._id);
        } else {
            resetForm();
        }
        setShowModal(true);
    };

    const handleCloseModal = () => {
        setShowModal(false);
        resetForm();
        setScanning(false);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        const productData = {
            name,
            description,
            sku,
            price: parseFloat(price),
            quantity: parseInt(quantity),
            category: category || undefined
        };

        try {
            if (isEditing) {
                const response = await axios.put(`http://localhost:5000/products/${editingProductId}`, productData);
                setProducts(prev =>
                    prev.map(p => p._id === editingProductId ? response.data : p)
                );
            } else {
                const response = await axios.post('http://localhost:5000/products', productData);
                setProducts(prev => [...prev, response.data]);
            }
            handleCloseModal();
        } catch (error) {
            console.error('Error saving product:', error);
        }
    };

    const handleDeleteProduct = async (productId) => {
        if (window.confirm('Are you sure you want to delete this product?')) {
            try {
                await axios.delete(`http://localhost:5000/products/${productId}`);
                setProducts(prev => prev.filter(product => product._id !== productId));
            } catch (error) {
                console.error('Error deleting product:', error);
            }
        }
    };

    const handleSort = (field) => {
        if (sortBy === field) {
            setSortOrder(sortOrder === 'asc' ? 'desc' : 'asc');
        } else {
            setSortBy(field);
            setSortOrder('asc');
        }
    };

    const sortedAndFilteredProducts = products
        .filter(product =>
            product.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            product.sku.toLowerCase().includes(searchTerm.toLowerCase()) ||
            (product.description && product.description.toLowerCase().includes(searchTerm.toLowerCase()))
        )
        .sort((a, b) => {
            let valueA = a[sortBy];
            let valueB = b[sortBy];

            if (typeof valueA === 'string') {
                valueA = valueA.toLowerCase();
                valueB = valueB.toLowerCase();
            }

            if (valueA < valueB) return sortOrder === 'asc' ? -1 : 1;
            if (valueA > valueB) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });

    const getStockStatusColor = (quantity) => {
        if (quantity > 10) return 'bg-green-100 text-green-800';
        if (quantity > 0) return 'bg-yellow-100 text-yellow-800';
        return 'bg-red-100 text-red-800';
    };
    const exportToCSV = () => {
        // Ensure we have products to export
        if (!sortedAndFilteredProducts || sortedAndFilteredProducts.length === 0) {
          alert('No products available to export');
          return;
        }
      
        // Define fields to include in the CSV 
        const fields = [
          { name: 'name', label: 'Product Name' },
          { name: 'description', label: 'Description' },
          { name: 'sku', label: 'SKU' },
          { name: 'price', label: 'Price' },
          { name: 'quantity', label: 'Quantity' },
          { name: 'category', label: 'Category' }
        ];
        
        // Create CSV header row
        const csvHeader = fields.map(field => `"${field.label}"`).join(',') + '\n';
        
        // Create CSV rows from product data
        const csvRows = sortedAndFilteredProducts.map(product => {
          return fields.map(field => {
            let value = '';
            
            // Special handling for category (which is an ID reference)
            if (field.name === 'category' && product.category) {
              // Find category name if we have a category ID
              const categoryObj = categories.find(cat => cat._id === product.category);
              value = categoryObj ? categoryObj.name : product.category;
            } else if (field.name === 'price' && product.price !== undefined) {
              // Format price as currency
              value = `$${product.price.toFixed(2)}`;
            } else {
              // Get regular field value
              value = product[field.name] !== undefined ? product[field.name].toString() : '';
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
        link.setAttribute('download', `inventory-${date}.csv`);
        link.style.visibility = 'hidden';
        
        // Append to document, trigger download, and clean up
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Clean up the URL object
        URL.revokeObjectURL(url);
      };
    return (
        <div className="flex flex-col min-h-screen bg-gray-50">
            <div className="bg-white shadow">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <h1 className="text-2xl font-bold text-gray-900">Inventory Management</h1>
                </div>
            </div>

            <div className="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                    <div className="relative w-full md:w-64">
                        <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <Search className="h-5 w-5 text-gray-400" />
                        </div>
                        <input
                            type="text"
                            placeholder="Search products..."
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                            className="pl-10 w-full border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>


                    <div className="flex space-x-2">
                        <button
                            onClick={exportToCSV}
                            className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center"
                        >
                            <Download size={18} className="mr-1" />
                            Export CSV
                        </button>
                        <button
                            onClick={() => handleOpenModal()}
                            className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out w-full md:w-auto justify-center"
                        >
                            <Plus className="h-5 w-5" />
                            <span>Add New Product</span>
                        </button>
                    </div>

                </div>

                <div className="bg-white rounded-lg shadow overflow-hidden">
                    {loading ? (
                        <div className="flex flex-col items-center justify-center py-12">
                            <Loader className="h-8 w-8 text-blue-600 animate-spin" />
                            <p className="mt-4 text-gray-500">Loading categories...</p>
                        </div>
                    ) : (
                        <>
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-gray-200">
                                    <thead className="bg-gray-50">
                                        <tr>
                                            <th
                                                className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                                                onClick={() => handleSort('name')}
                                            >
                                                <div className="flex items-center gap-1">
                                                    Product
                                                    {sortBy === 'name' && (
                                                        <span>{sortOrder === 'asc' ? '↑' : '↓'}</span>
                                                    )}
                                                </div>
                                            </th>
                                            <th
                                                className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                                                onClick={() => handleSort('sku')}
                                            >
                                                <div className="flex items-center gap-1">
                                                    SKU
                                                    {sortBy === 'sku' && (
                                                        <span>{sortOrder === 'asc' ? '↑' : '↓'}</span>
                                                    )}
                                                </div>
                                            </th>
                                            <th
                                                className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                                                onClick={() => handleSort('price')}
                                            >
                                                <div className="flex items-center gap-1">
                                                    Price
                                                    {sortBy === 'price' && (
                                                        <span>{sortOrder === 'asc' ? '↑' : '↓'}</span>
                                                    )}
                                                </div>
                                            </th>
                                            <th
                                                className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                                                onClick={() => handleSort('quantity')}
                                            >
                                                <div className="flex items-center gap-1">
                                                    Quantity
                                                    {sortBy === 'quantity' && (
                                                        <span>{sortOrder === 'asc' ? '↑' : '↓'}</span>
                                                    )}
                                                </div>
                                            </th>
                                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="bg-white divide-y divide-gray-200">
                                        {sortedAndFilteredProducts.length > 0 ? (
                                            sortedAndFilteredProducts.map(product => (
                                                <tr key={product._id} className="hover:bg-gray-50">
                                                    <td className="px-6 py-4 whitespace-nowrap">
                                                        <div className="flex flex-col">
                                                            <div className="font-medium text-gray-900">{product.name}</div>
                                                            {product.description && (
                                                                <div className="text-sm text-gray-500 truncate max-w-xs">
                                                                    {product.description}
                                                                </div>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {product.sku}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        ${product.price.toFixed(2)}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap">
                                                        <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStockStatusColor(product.quantity)
                                                            }`}>
                                                            {product.quantity}
                                                        </span>
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        <div className="flex justify-end gap-3">
                                                            <button
                                                                onClick={() => handleOpenModal(product)}
                                                                className="text-blue-600 hover:text-blue-900 flex items-center gap-1"
                                                            >
                                                                <Edit2 className="h-4 w-4" />
                                                                <span>Edit</span>
                                                            </button>
                                                            <button
                                                                onClick={() => handleDeleteProduct(product._id)}
                                                                className="text-red-600 hover:text-red-900 flex items-center gap-1"
                                                            >
                                                                <Trash2 className="h-4 w-4" />
                                                                <span>Delete</span>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            ))
                                        ) : (
                                            <tr>
                                                <td colSpan="5" className="px-6 py-12 text-center">
                                                    <div className="flex flex-col items-center">
                                                        <svg className="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                        </svg>
                                                        <p className="mt-2 text-lg font-medium text-gray-900">No products found</p>
                                                        <p className="mt-1 text-sm text-gray-500">
                                                            {searchTerm ? 'Try adjusting your search term' : 'Add some products to your inventory'}
                                                        </p>
                                                        {searchTerm && (
                                                            <button
                                                                onClick={() => setSearchTerm('')}
                                                                className="mt-4 inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                            >
                                                                Clear search
                                                            </button>
                                                        )}
                                                    </div>
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            {sortedAndFilteredProducts.length > 0 && (
                                <div className="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
                                    <div className="text-sm text-gray-700">
                                        Showing <span className="font-medium">{sortedAndFilteredProducts.length}</span> products
                                    </div>
                                </div>
                            )}
                        </>
                    )}
                </div>
            </div>

            {/* Product Modal */}
            {showModal && (
                <div className="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4 overflow-y-auto">
                    <div className="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-full overflow-hidden">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                            <h3 className="text-lg font-medium text-gray-900">
                                {isEditing ? 'Edit Product' : 'Add New Product'}
                            </h3>
                            <button
                                onClick={handleCloseModal}
                                className="text-gray-400 hover:text-gray-500"
                            >
                                <X className="h-5 w-5" />
                            </button>
                        </div>

                        <div className="px-6 py-4 max-h-[500px] overflow-y-auto">
                            <form onSubmit={handleSubmit}>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div className="space-y-1">
                                        <label htmlFor="name" className="block text-sm font-medium text-gray-700">
                                            Product Name*
                                        </label>
                                        <input
                                            id="name"
                                            type="text"
                                            value={name}
                                            onChange={(e) => setName(e.target.value)}
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                            required
                                        />
                                    </div>

                                    <div className="space-y-1">
                                        <label className="flex items-center justify-between text-sm font-medium text-gray-700">
                                            <span>SKU*</span>
                                            <button
                                                type="button"
                                                onClick={() => setScanning(!scanning)}
                                                className="inline-flex items-center text-blue-600 hover:text-blue-500 text-xs"
                                            >
                                                <QrCode className="h-4 w-4 mr-1" />
                                                {scanning ? 'Cancel Scan' : 'Scan Barcode'}
                                            </button>
                                        </label>
                                        <input
                                            type="text"
                                            value={sku}
                                            onChange={(e) => setSku(e.target.value)}
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                            required
                                        />
                                    </div>

                                    {scanning && (
                                        <div className="md:col-span-2 p-4 border-2 border-dashed border-gray-300 rounded-lg">
                                            <QrReader
                                                constraints={{ facingMode: 'environment' }}
                                                onResult={(result, error) => {
                                                    if (!!result) {
                                                        setSku(result?.text);
                                                        setScanning(false);
                                                    }
                                                }}
                                                style={{ width: '100%' }}
                                            />
                                            <p className="mt-2 text-xs text-gray-500 text-center">
                                                Position the barcode in front of your camera
                                            </p>
                                        </div>
                                    )}

                                    <div className="space-y-1">
                                        <label htmlFor="price" className="block text-sm font-medium text-gray-700">
                                            Price ($)*
                                        </label>
                                        <input
                                            id="price"
                                            type="number"
                                            value={price}
                                            onChange={(e) => setPrice(e.target.value)}
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                            step="0.01"
                                            min="0"
                                            required
                                        />
                                    </div>

                                    <div className="space-y-1">
                                        <label htmlFor="quantity" className="block text-sm font-medium text-gray-700">
                                            Quantity*
                                        </label>
                                        <input
                                            id="quantity"
                                            type="number"
                                            value={quantity}
                                            onChange={(e) => setQuantity(e.target.value)}
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                            min="0"
                                            required
                                        />
                                    </div>

                                    <div className="space-y-1 md:col-span-2">
                                        <label htmlFor="category" className="block text-sm font-medium text-gray-700">
                                            Category
                                        </label>
                                        <select
                                            id="category"
                                            value={category}
                                            onChange={(e) => setCategory(e.target.value)}
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        >
                                            <option value="">Select Category</option>
                                            {categories.map(cat => (
                                                <option key={cat._id} value={cat._id}>
                                                    {cat.name}
                                                </option>
                                            ))}
                                        </select>
                                    </div>

                                    <div className="space-y-1 md:col-span-2">
                                        <label htmlFor="description" className="block text-sm font-medium text-gray-700">
                                            Description
                                        </label>
                                        <textarea
                                            id="description"
                                            value={description}
                                            onChange={(e) => setDescription(e.target.value)}
                                            rows="3"
                                            className="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        />
                                    </div>
                                </div>

                                <div className="mt-6 flex justify-end gap-3">
                                    <button
                                        type="button"
                                        onClick={handleCloseModal}
                                        className="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                    >
                                        {isEditing ? 'Update Product' : 'Add Product'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default InventoryPage;