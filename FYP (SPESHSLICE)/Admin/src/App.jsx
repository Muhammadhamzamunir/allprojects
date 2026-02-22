// App.js
import React from 'react';
import { BrowserRouter as Router, Route, Routes, Navigate } from 'react-router-dom';
import Home from './components/Home';
import Bakeries from './components/Bakeries';
import Products from './components/Products';
import Dashboard from './components/Dashboard';
import Login from './Login';
import Navbar from './components/Navbar';
import Sidebar from './components/Sidebar';
import ProtectedRoute from './components/ProtectedRoute';
import BakeryPaymentComponent from './components/BakeryPaymentComponent';
import './App.css';

const App = () => {
  const [isAuthenticated, setIsAuthenticated] = React.useState(
    sessionStorage.getItem('isAuthenticated') === 'true'
  );

  const handleLogin = (isLoggedIn) => {
    setIsAuthenticated(isLoggedIn);
  };

  return (
    <Router>
      <Navbar />
      <div className="app-container">
        <Sidebar />
        <main>
          <Routes>
            
            <Route path="/login" element={<Login onLogin={handleLogin} />} />
            <Route
              path="/dashboard"
              element={
                <ProtectedRoute>
                  <Dashboard />
                </ProtectedRoute>
              }
            />
            <Route
              path="/bakeries"
              element={
                <ProtectedRoute>
                  <Bakeries />
                </ProtectedRoute>
              }
            />
            <Route
              path="/"
              element={
                <ProtectedRoute>
                  <Home />
                </ProtectedRoute>
              }
            />
           
            <Route
              path="/products"
              element={
                <ProtectedRoute>
                  <Products />
                </ProtectedRoute>
              }
            />
              <Route
              path="/payments"
              element={
                <ProtectedRoute>
                  <BakeryPaymentComponent />
                </ProtectedRoute>
              }
            />
            <Route path="*" element={<Navigate to="/" />} />
          </Routes>
        </main>
      </div>
    </Router>
  );
};

export default App;
