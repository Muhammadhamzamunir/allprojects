# Smart Inventory Management System (SIMS)

A full-stack, intelligent inventory management platform built to meet the operational needs of Small and Medium-sized Enterprises (SMEs). This system offers real-time inventory tracking, forecasting, user role-based access, and visual sales analytics — all in a modern, scalable web application.

## 🔧 System Features

- 🔄 **Real-time Inventory Tracking**
- 📊 **Sales Trend Forecasting (via Chart.js)**
- 🧑‍💼 **Role-based Access (Admin, Manager, Staff)**
- 🚨 **Smart Stock Alerts**
- 🔒 **Secure JWT Authentication**
- 📈 **Dynamic Graphical Dashboards**

---

## 📁 Project Structure

```
INVENTORY SYSTEM/
│
├── backend/                      # Node.js + Express backend API
│   ├── controllers/              # Request handlers
│   │   ├── OrderController.js
│   │   ├── ProductController.js
│   │   ├── TransactionController.js
│   │   └── UserController.js
│   ├── models/                   # Mongoose models
│   │   ├── OrderModel.js
│   │   ├── ProductModel.js
│   │   ├── TransactionModel.js
│   │   └── UserModel.js
│   ├── routes/                   # API routing logic
│   │   ├── authRouter.js
│   │   ├── forecastRouter.js
│   │   ├── categoryRouter.js
│   │   ├── productRouter.js
│   │   ├── userRouter.js
│   │   └── transactionRouter.js
│   ├── middleware/               # Auth & middleware utilities
│   ├── node_modules/
│   ├── .gitignore
│   ├── package-lock.json
│   ├── package.json
│   └── index.js                  # Entry point for server
│
├── frontend/                     # React + Tailwind CSS + Chart.js frontend
│   ├── node_modules/
│   ├── public/
│   │   └── assets/
│   ├── src/
│   │   ├── components/           # Reusable UI components
│   │   │   ├── dashboardHeader.jsx
│   │   │   └── Header.jsx
│   │   ├── images/
│   │   ├── pages/                # Page-level components
│   │   │   ├── adminPanel.jsx
│   │   │   ├── adminUserPage.jsx
│   │   │   ├── Dashboard.jsx
│   │   │   ├── CategoryPage.jsx
│   │   │   ├── LandingPage.jsx
│   │   │   ├── LoginPage.jsx
│   │   │   ├── OrderPage.jsx
│   │   │   ├── ProductPage.jsx
│   │   │   └── userComponents/
│   │   │       ├── ContactSection.jsx
│   │   │       ├── FaqSection.jsx
│   │   │       ├── FeatureHighlights.jsx
│   │   │       ├── GetStarted.jsx
│   │   │       ├── HeroSection.jsx
│   │   │       ├── Pricing.jsx
│   │   │       └── Testimonials.jsx
│   │   ├── App.jsx               # App wrapper
│   │   ├── TopHeader.jsx
│   │   ├── main.jsx
│   │   └── index.css
│   ├── .gitignore
│   ├── package-lock.json
│   ├── package.json
│   ├── vite.config.js            # Vite configuration
│ 
│
├── README.md
└── .gitignore
```

---

## 💻 Tech Stack

### Frontend
- **React.js** – SPA architecture and UI rendering
- **Tailwind CSS** – Responsive styling
- **Chart.js** – Graphs and forecasting charts
- **Axios** – API communication

### Backend
- **Node.js + Express** – REST API structure
- **MongoDB + Mongoose** – NoSQL database and ORM
- **JWT (jsonwebtoken)** – Authentication
- **Bcrypt.js** – Password hashing

---

## ⚙️ Requirements

- Node.js (v14+ recommended)
- npm
- MongoDB (local or cloud)
- 8 GB RAM, Core i5 processor minimum

---

## 🚀 Setup Instructions

### 1. Clone the Repository
```bash
git clone <your-repo-url>
cd INVENTORY\ SYSTEM
```

### 2. Setup Backend
```bash
cd backend
npm install
```

🔑 Create a `.env` file in `/backend` with:
```ini
MONGO_URL=your_mongodb_uri
JWT_SECRET=your_jwt_secret_key
```

Then, start the backend server:
```bash
npm start
```

### 3. Setup Frontend
```bash
cd ../frontend
npm install --legacy-peer-deps
npm run dev
```

> **Note:** If you encounter dependency errors during frontend installation, use the `--legacy-peer-deps` flag as shown above.

React frontend will start on http://localhost:5173/

Make sure the backend is running on its respective port (default: http://localhost:5000).

---

## 🧪 Testing

- API tested via Postman
- Unit testing of key endpoints (CRUD for Products, Orders, Transactions)
- Manual QA with real user flows and UI feedback
- Graph validation with real sales datasets

---

## 🔐 Security & Privacy

- JWT tokens used for protected routes
- Passwords hashed using bcrypt.js
- Secure access roles (Admin, Manager, Staff)
- GDPR-aligned data privacy practices
- Ethical AI forecasting with explainable models

---

## 📊 Dashboards

- **Admin Dashboard**: Full control over users, products, and inventory
- **Manager Dashboard**: Operational oversight with analytics
- **Staff Dashboard**: Limited to stock entry and alerts

---

## 📣 Notes

- This system was developed using the MVC pattern
- Charts and forecasting help in decision-making for restocking and purchasing
- Responsive UI using Tailwind CSS for multi-device support

---

## 📄 API Documentation

### Authentication
- `POST /api/auth/register` - Register a new user
- `POST /api/auth/login` - User login
- `GET /api/auth/profile` - Get user profile (protected)

### Products
- `GET /api/products` - Get all products
- `GET /api/products/:id` - Get product by ID
- `POST /api/products` - Add a new product (Admin/Manager)
- `PUT /api/products/:id` - Update product (Admin/Manager)
- `DELETE /api/products/:id` - Delete product (Admin only)

### Inventory
- `GET /api/inventory` - Get inventory status
- `POST /api/inventory/stock` - Update stock levels
- `GET /api/inventory/alerts` - Get low stock alerts

### Orders
- `GET /api/orders` - Get all orders
- `POST /api/orders` - Create a new order
- `GET /api/orders/:id` - Get order details
- `PUT /api/orders/:id` - Update order status

### Analytics
- `GET /api/analytics/sales` - Get sales data
- `GET /api/analytics/forecast` - Get sales forecast
- `GET /api/analytics/dashboard` - Get dashboard summary

---

## 👥 User Roles

### Admin
- Full system access
- User management
- System configuration
- All analytics

### Manager
- Inventory management
- Order processing
- Staff management
- Operational analytics

### Staff
- Basic inventory updates
- Order entry
- View assigned alerts
- Limited dashboard access

---

## 🔮 Future Enhancements

- Mobile application
- Barcode/QR code scanning
- Integration with accounting software
- Advanced AI-powered demand forecasting
- Multi-location inventory management

---

## 📞 Support

For assistance with setup or troubleshooting:
- Open an issue on this repository
- Contact the development team at support@sims.example.com

---

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.