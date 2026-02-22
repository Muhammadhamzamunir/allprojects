import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { Table, Button, Image, Input } from 'antd';

const Products = () => {
  const [products, setProducts] = useState([]);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    fetchProducts();
  }, []);

  const fetchProducts = async () => {
    try {
      const response = await axios.get('http://127.0.0.1:8000/api/getAllProducts'); // Adjust API endpoint as needed
      setProducts(response.data.data); // Ensure this matches the structure of your response
    } catch (error) {
      console.error('Failed to fetch products:', error);
    }
  };

  const toggleProductStatus = async (id, disabled) => {
    const url = `http://127.0.0.1:8000/api/${disabled ? 'enable-product' : 'disable-product'}/${id}`;
    try {
      await axios.post(url);
      setProducts(products.map(product => product.id === id ? { ...product, disabled: !disabled } : product));
    } catch (error) {
      console.error(`Failed to toggle status for product ID: ${id}`, error);
    }
  };

  const handleSearch = (e) => {
    setSearchQuery(e.target.value);
  };

  const filteredProducts = products.filter(product =>
    product.name.toLowerCase().startsWith(searchQuery.toLowerCase())
  );

  const sortedProducts = filteredProducts.sort((a, b) => {
    if (a.name.toLowerCase().startsWith(searchQuery.toLowerCase())) return -1;
    if (b.name.toLowerCase().startsWith(searchQuery.toLowerCase())) return 1;
    return 0;
  });

  const columns = [
    {
      title: 'Image',
      dataIndex: 'image_url',
      key: 'image_url',
      render: imageUrl => <Image width={50} src={imageUrl} alt="Product Image" />
    },
    {
      title: 'Name',
      dataIndex: 'name',
      key: 'name',
    },
    {
      title: 'Category',
      dataIndex: 'category',
      key: 'category_name',
      render: category => category.name
    },
    {
      title: 'Bakery',
      dataIndex: 'bakery',
      key: 'bakery_name',
      render: bakery => bakery.business_name
    },
    {
      title: 'Rating',
      dataIndex: 'rating',
      key: 'rating',
    },
    {
      title: 'Price',
      dataIndex: 'price',
      key: 'price',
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
          onClick={() => toggleProductStatus(record.id, record.disabled)}
        >
          {record.disabled ? "Enable" : "Disable"}
        </Button>
      ),
    },
  ];

  return (
    <div className='md:mx-32'>
      <Input
        placeholder="Search by product name"
        value={searchQuery}
        onChange={handleSearch}
        style={{ marginBottom: 20 }}
      />
      <Table dataSource={sortedProducts} columns={columns} rowKey="id" />
    </div>
  );
};

export default Products;
