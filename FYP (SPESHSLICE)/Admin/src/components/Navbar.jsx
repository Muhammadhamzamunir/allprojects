

import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { useNavigate } from 'react-router-dom';
import { MdChat } from 'react-icons/md';
import { Button, Select, Spin } from 'antd';
import logo from '../assets/Images/myLogo.png';
 import Butn from './Button';

const { Option } = Select;

const Navbar = () => {
  const navigate = useNavigate();
  const [allProducts, setAllProducts] = useState([]);
  const [allBakeries, setAllBakeries] = useState([]);
  const [filteredProducts, setFilteredProducts] = useState([]);
  const [filteredBakeries, setFilteredBakeries] = useState([]);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    fetchAllData();
  }, []);

  const fetchAllData = async () => {
    setLoading(true);
    try {
      const [productsResponse, bakeriesResponse] = await Promise.all([
        axios.get('http://127.0.0.1:8000/api/getAllProducts'),
        axios.get('http://127.0.0.1:8000/api/getAllBakeries')
      ]);
      setAllProducts(productsResponse.data.data);
      setAllBakeries(bakeriesResponse.data.data);
      setFilteredProducts(productsResponse.data.data);
      setFilteredBakeries(bakeriesResponse.data.data);
    } catch (error) {
      console.error('Failed to fetch data:', error);
    }
    setLoading(false);
  };

  const onSearch = (value) => {
    if (!value) {
      setFilteredProducts(allProducts);
      setFilteredBakeries(allBakeries);
    } else {
      const lowerQuery = value.toLowerCase();
      const searchedProducts = allProducts.filter(product =>
        product.name.toLowerCase().includes(lowerQuery)
      );
      const searchedBakeries = allBakeries.filter(bakery =>
        bakery.business_name.toLowerCase().includes(lowerQuery) ||
        bakery.email.toLowerCase().includes(lowerQuery)
      );
      setFilteredProducts(searchedProducts);
      setFilteredBakeries(searchedBakeries);
    }
  };

  const toggleStatus = async (item, isProduct) => {
    const url = `http://127.0.0.1:8000/api/${item.disabled ? 'enable' : 'disable'}-${isProduct ? 'product' : 'bakery'}/${item.id}`;
    try {
      const response = await axios.post(url);
      console.log(`Toggled status for ${isProduct ? 'product' : 'bakery'} ${item.id}`, response.data);
      fetchAllData(); // Refresh data to reflect changes
    } catch (error) {
      console.error(`Failed to toggle status for ${isProduct ? 'product' : 'bakery'} ${item.id}`, error);
    }
  };

  const handleLogout = () => {
    sessionStorage.removeItem('isAuthenticated');
    navigate('/login');
  };

  return (
    <div className='fixed top-0 left-0 right-0 flex justify-between items-center p-5 pb-0 border-b-[1px] border-slate-200 bg-white z-50'>
      <img src={logo} alt="Logo" className='h-12'/>
      {/* <Select
        showSearch
        placeholder="Search products or bakeries"
        style={{ width: 700 }}
        onSearch={onSearch}
        notFoundContent={loading ? <Spin size="small" /> : null}
        filterOption={false}
      >
        {filteredProducts.map(product => (
          <Option key={`product-${product.id}`} value={`product-${product.id}`}>
            <div style={{ display: 'flex', justifyContent: 'space-between', width: '100%' }}>
              {product.name} - ${product.price}
              <Button size="small" onClick={(e) => {
                e.stopPropagation();
                toggleStatus(product, true);
              }}>
                {product.disabled ? "Enable" : "Disable"}
              </Button>
            </div>
          </Option>
        ))}
        {filteredBakeries.map(bakery => (
          <Option key={`bakery-${bakery.id}`} value={`bakery-${bakery.id}`}>
            <div style={{ display: 'flex', justifyContent: 'space-between', width: '100%' }}>
              {bakery.business_name} - {bakery.email}
              <Button size="small" onClick={(e) => {
                e.stopPropagation();
                toggleStatus(bakery, false);
              }}>
                {bakery.disabled ? "Enable" : "Disable"}
              </Button>
            </div>
          </Option>
        ))}
      </Select> */}
      <div className="flex items-center gap-2">
        <a href="https://dashboard.tawk.to/" className='flex items-center'>
          <MdChat />
        </a>
        <Butn type="button" className="flex-1" onClick={handleLogout}>Logout</Butn>
      </div>
    </div>
  );
};

export default Navbar;



// // Navbar.js
// import React, { useState, useEffect } from 'react';
// import { useNavigate } from 'react-router-dom';
// import Button from './Button';
// import logo from '../assets/Images/myLogo.png';
// import { MdChat } from 'react-icons/md';

// const Navbar = () => {
//   const navigate = useNavigate();
//   const [user,setUser] = useState();
//   const handleLogout = () => {
//     sessionStorage.removeItem('isAuthenticated');
//     navigate('/login');
//   };

//   useEffect(() => {
//     let item = sessionStorage.getItem('isAuthenticated');
//   setUser(item)
   
//   },)
  

//   return (
//     <div className='fixed top-0 left-0 right-0 flex justify-between items-center p-5 pb-0 border-b-[1px] border-slate-200 bg-white z-50'>
//       <img src={logo} alt="Logo" className='h-12'/>
// {user &&   <div className="mb-4 flex text-xl items-center gap-2">
//         <a href="https://dashboard.tawk.to/" className='flex items-center'>

//           <MdChat />
//         </a>
//         <Button type="button" className="flex-1" onClick={handleLogout}>Logout</Button>
//       </div>}
    
//     </div>
//   );
// };

// export default Navbar;

// import React, { useState, useEffect } from 'react';
// import axios from 'axios';
// import { Table, Input, Button } from 'antd';

// const SearchableData = () => {
//   const [allProducts, setAllProducts] = useState([]);
//   const [allBakeries, setAllBakeries] = useState([]);
//   const [filteredProducts, setFilteredProducts] = useState([]);
//   const [filteredBakeries, setFilteredBakeries] = useState([]);
//   const [searchQuery, setSearchQuery] = useState('');
//   const [loading, setLoading] = useState(false);

//   useEffect(() => {
//     fetchAllData();
//   }, []);

//   useEffect(() => {
//     filterData();
//   }, [searchQuery, allProducts, allBakeries]);

//   const fetchAllData = async () => {
//     setLoading(true);
//     try {
//       const [productsResponse, bakeriesResponse] = await Promise.all([
//         axios.get('http://127.0.0.1:8000/api/getAllProducts'),
//         axios.get('http://127.0.0.1:8000/api/getAllBakeries')
//       ]);
//       setAllProducts(productsResponse.data.data);
//       setAllBakeries(bakeriesResponse.data.data);
//     } catch (error) {
//       console.error('Failed to fetch data:', error);
//     }
//     setLoading(false);
//   };

//   const filterData = () => {
//     const lowerQuery = searchQuery.toLowerCase();
//     setFilteredProducts(allProducts.filter(product =>
//       product.name.toLowerCase().includes(lowerQuery) ||
//       (product.category && product.category.name.toLowerCase().includes(lowerQuery))
//     ));
//     setFilteredBakeries(allBakeries.filter(bakery =>
//       bakery.business_name.toLowerCase().includes(lowerQuery) ||
//       bakery.email.toLowerCase().includes(lowerQuery)
//     ));
//   };

//   const toggleProductStatus = async (product) => {
//     const updatedStatus = !product.disabled;
//     const url = `http://127.0.0.1:8000/api/${updatedStatus ? 'enable-product' : 'disable-product'}/${product.id}`;
//     try {
//       await axios.post(url);
//       setAllProducts(allProducts.map(p => p.id === product.id ? { ...p, disabled: updatedStatus } : p));
//       filterData();
//     } catch (error) {
//       console.error('Failed to toggle product status:', error);
//     }
//   };

//   const toggleBakeryStatus = async (bakery) => {
//     const updatedStatus = !bakery.disabled;
//     const url = `http://127.0.0.1:8000/api/${updatedStatus ? 'enable-bakery' : 'disable-bakery'}/${bakery.id}`;
//     try {
//       await axios.post(url);
//       setAllBakeries(allBakeries.map(b => b.id === bakery.id ? { ...b, disabled: updatedStatus } : b));
//       filterData();
//     } catch (error) {
//       console.error('Failed to toggle bakery status:', error);
//     }
//   };

//   const productColumns = [
//     { title: 'Name', dataIndex: 'name', key: 'name' },
//     { title: 'Category', dataIndex: 'category', key: 'category', render: category => category?.name },
//     { title: 'Price', dataIndex: 'price', key: 'price' },
//     { title: 'Action', key: 'action', render: (_, record) => (
//         <Button onClick={() => toggleProductStatus(record)}>
//           {record.disabled ? "Enable" : "Disable"}
//         </Button>
//       )
//     },
//   ];

//   const bakeryColumns = [
//     { title: 'Business Name', dataIndex: 'business_name', key: 'business_name' },
//     { title: 'Email', dataIndex: 'email', key: 'email' },
//     { title: 'Phone', dataIndex: 'phone', key: 'phone' },
//     { title: 'Action', key: 'action', render: (_, record) => (
//         <Button onClick={() => toggleBakeryStatus(record)}>
//           {record.disabled ? "Enable" : "Disable"}
//         </Button>
//       )
//     },
//   ];

//   return (
//     <div className='md:mx-32'>
//       <Input
//         placeholder="Search bakeries and products..."
//         value={searchQuery}
//         onChange={e => setSearchQuery(e.target.value)}
//         style={{ marginBottom: 20 }}
//       />
//       {loading ? <p>Loading data...</p> : (
//         <>
//           <h2>Products</h2>
//           <Table dataSource={filteredProducts} columns={productColumns} rowKey="id" />
//           <h2>Bakeries</h2>
//           <Table dataSource={filteredBakeries} columns={bakeryColumns} rowKey="id" />
//         </>
//       )}
//     </div>
//   );
// };

// export default SearchableData;

