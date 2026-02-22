import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { Table, Button, Image, Input } from 'antd';

const Bakeries = () => {
  const [bakeries, setBakeries] = useState([]);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    fetchBakeries();
  }, []);

  const fetchBakeries = async () => {
    try {
      const response = await axios.get('http://127.0.0.1:8000/api/getAllBakeries');
      setBakeries(response.data.data);  // Adjust depending on the actual response structure
    } catch (error) {
      console.error('Failed to fetch bakeries:', error);
    }
  };

  const toggleBakeryStatus = async (id, disabled) => {
    const url = `http://127.0.0.1:8000/api/${disabled ? 'enable-bakery' : 'disable-bakery'}/${id}`;
    try {
      await axios.post(url);
      setBakeries(bakeries.map(bakery => bakery.id === id ? { ...bakery, disabled: !disabled } : bakery));
    } catch (error) {
      console.error(`Failed to toggle status for bakery ID: ${id}`, error);
    }
  };

  const handleSearch = (e) => {
    setSearchQuery(e.target.value);
  };

  const filteredBakeries = bakeries.filter(bakery =>
    bakery.business_name.toLowerCase().startsWith(searchQuery.toLowerCase())
  );

  const sortedBakeries = filteredBakeries.sort((a, b) => {
    if (a.business_name.toLowerCase().startsWith(searchQuery.toLowerCase())) return -1;
    if (b.business_name.toLowerCase().startsWith(searchQuery.toLowerCase())) return 1;
    return 0;
  });

  const columns = [
    {
      title: 'Logo',
      dataIndex: 'logo_url',
      key: 'logo_url',
      render: logoUrl => <Image width={50} src={logoUrl} alt="Logo" />
    },
    {
      title: 'Name',
      dataIndex: 'business_name',
      key: 'business_name',
    },
    {
      title: 'Email',
      dataIndex: 'email',
      key: 'email',
    },
    {
      title: 'Phone',
      dataIndex: 'phone',
      key: 'phone',
    },
    {
      title: 'Rating',
      dataIndex: 'averageRating',
      key: 'averageRating',
    },
    {
      title: 'Action',
      key: 'action',
      render: (_, record) => (
        <Button
          className={record.disabled
            ? "bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300"
            : "bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-red-900 dark:text-red-300"
          }
          onClick={() => toggleBakeryStatus(record.id, record.disabled)}
        >
          {record.disabled ? "Enable" : "Disable"}
        </Button>
      ),
    },
  ];

  return (
    <div className='md:px-32'>
      <Input
        placeholder="Search by bakery name"
        value={searchQuery}
        onChange={handleSearch}
        style={{ marginBottom: 20 }}
      />
      <Table dataSource={sortedBakeries} columns={columns} rowKey="id" />
    </div>
  );
};

export default Bakeries;






// import React, { useState, useEffect } from 'react';
// import axios from 'axios';
// import { Table, Button, Image } from 'antd';

// const Bakeries = () => {
//   const [bakeries, setBakeries] = useState([]);

//   useEffect(() => {
//     // Fetch bakeries data when the component mounts
//     fetchBakeries();
//   }, []);

//   const fetchBakeries = async () => {
//     try {
//       // Fetch bakery data from the API using the correct endpoint
//       const response = await axios.get('http://127.0.0.1:8000/api/getAllBakeries');
//       console.log('Fetched bakeries:', response.data); // Log the response data to inspect its structure
//       setBakeries(response.data.data); // Adjust this depending on the actual response structure
//     } catch (error) {
//       console.error('Failed to fetch bakeries:', error);
//     }
//   };
  

//   const toggleBakeryStatus = (id, isDisabled) => {
//     // Update the state with the new status without making any API call
//     setBakeries(bakeries.map(bakery => bakery.id === id ? { ...bakery, isDisabled: !isDisabled } : bakery));
//   };

//   const columns = [
//     {
//       title: 'Logo',
//       dataIndex: 'logo_url',
//       key: 'logo_url',
//       render: logoUrl => <Image width={50} src={logoUrl} alt="Logo" />
//     },
//     {
//       title: 'Name',
//       dataIndex: 'business_name',
//       key: 'business_name',
//     },
//     {
//       title: 'Email',
//       dataIndex: 'email',
//       key: 'email',
//     },
//     {
//       title: 'Phone',
//       dataIndex: 'phone',
//       key: 'phone',
//     },
//     {
//       title: 'Rating',
//       dataIndex: 'averageRating',
//       key: 'averageRating',
//     },
//     {
//       title: 'Action',
//       key: 'action',
//       render: (_, record) => (
//         <Button 
//           type={record.isDisabled ? "primary" : "danger"}
//           onClick={() => toggleBakeryStatus(record.id, record.isDisabled)}
//         >
//           {record.isDisabled ? "Enable" : "Disable"}
//         </Button>
//       ),
//     },
//   ];

//   return (
//     <div className='md:px-32'>
//       <Table dataSource={bakeries} columns={columns} rowKey="id" />
//     </div>
//   );
// };

// export default Bakeries;





