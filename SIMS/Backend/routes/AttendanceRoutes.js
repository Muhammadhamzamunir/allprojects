const express = require('express');
const router = express.Router();
const attendanceController = require('../controllers/AttendanceController');

// Middleware to verify JWT token
const authenticateToken = (req, res, next) => {
    const authHeader = req.headers['authorization'];
    const token = authHeader && authHeader.split(' ')[1];

    if (!token) {
        return res.status(401).json({ message: 'Access token required' });
    }

    const jwt = require('jsonwebtoken');
    jwt.verify(token, 'your_jwt_secret_key', (err, user) => {
        if (err) {
            return res.status(403).json({ message: 'Invalid or expired token' });
        }
        req.user = user;
        next();
    });
};

// Apply authentication middleware to all routes
router.use(authenticateToken);

// Attendance routes
router.post('/checkin', attendanceController.checkIn);
router.post('/checkout', attendanceController.checkOut);
router.post('/break/start', attendanceController.startBreak);
router.post('/break/end', attendanceController.endBreak);
router.get('/today', attendanceController.getTodayStatus);
router.get('/stats', attendanceController.getAttendanceStats);
router.get('/summary', attendanceController.getAttendanceSummary);
router.get('/users', attendanceController.getUsersForAttendance);
router.get('/', attendanceController.getAttendance);
router.put('/:attendanceId/approve', attendanceController.approveAttendance);

module.exports = router;
