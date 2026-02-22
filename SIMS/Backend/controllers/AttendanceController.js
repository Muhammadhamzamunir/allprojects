const Attendance = require('../models/AttendanceModel');
const User = require('../models/UserModel');

const checkIn = async (req, res) => {
    try {
        const userId = req.user.id;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const existingAttendance = await Attendance.findOne({
            user: userId,
            date: {
                $gte: today,
                $lt: new Date(today.getTime() + 24 * 60 * 60 * 1000)
            }
        });

        if (existingAttendance && existingAttendance.checkIn) {
            return res.status(400).json({ message: 'Already checked in today' });
        }

        const attendance = new Attendance({
            user: userId,
            checkIn: new Date(),
            date: today
        });

        await attendance.save();
        res.json({ message: 'Checked in successfully', attendance });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const checkOut = async (req, res) => {
    try {
        const userId = req.user.id;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const attendance = await Attendance.findOne({
            user: userId,
            date: {
                $gte: today,
                $lt: new Date(today.getTime() + 24 * 60 * 60 * 1000)
            }
        });

        if (!attendance) {
            return res.status(404).json({ message: 'No check-in record found for today' });
        }

        if (attendance.checkOut) {
            return res.status(400).json({ message: 'Already checked out today' });
        }

        attendance.checkOut = new Date();
        
        if (attendance.checkIn && attendance.checkOut) {
            const totalMs = attendance.checkOut - attendance.checkIn;
            const breakMs = (attendance.breakDuration || 0) * 60 * 1000; 
            attendance.totalHours = Math.round((totalMs - breakMs) / (1000 * 60 * 60) * 100) / 100; 
        }
        
        await attendance.save();

        res.json({ message: 'Checked out successfully', attendance });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

const startBreak = async (req, res) => {
    try {
        const userId = req.user.id;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const attendance = await Attendance.findOne({
            user: userId,
            date: {
                $gte: today,
                $lt: new Date(today.getTime() + 24 * 60 * 60 * 1000)
            }
        });

        if (!attendance) {
            return res.status(404).json({ message: 'No attendance record found for today' });
        }

        if (attendance.breakStart) {
            return res.status(400).json({ message: 'Break already started' });
        }

        attendance.breakStart = new Date();
        await attendance.save();

        res.json({ message: 'Break started', attendance });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const endBreak = async (req, res) => {
    try {
        const userId = req.user.id;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const attendance = await Attendance.findOne({
            user: userId,
            date: {
                $gte: today,
                $lt: new Date(today.getTime() + 24 * 60 * 60 * 1000)
            }
        });

        if (!attendance) {
            return res.status(404).json({ message: 'No attendance record found for today' });
        }

        if (!attendance.breakStart) {
            return res.status(400).json({ message: 'No break started' });
        }

        if (attendance.breakEnd) {
            return res.status(400).json({ message: 'Break already ended' });
        }

        attendance.breakEnd = new Date();
        
       
        const breakDuration = (attendance.breakEnd - attendance.breakStart) / (1000 * 60);
        attendance.breakDuration = Math.round(breakDuration);

        await attendance.save();

        res.json({ message: 'Break ended', attendance });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getAttendance = async (req, res) => {
    try {
        const { userId, startDate, endDate, month, year, role, limit = 30 } = req.query;
        const userRole = req.user.role;
        const currentUserId = req.user.id;

        let filter = {};

        
        if (userRole === 'Staff') {
            filter.user = currentUserId;
        } else if (userRole === 'Manager') {
            if (userId) {
                filter.user = userId;
            } else {
                const staffUsers = await User.find({ role: 'Staff' }).select('_id');
                filter.user = { $in: staffUsers.map(u => u._id) };
            }
        } else if (userRole === 'Admin') {
            if (userId) {
                filter.user = userId;
            } else if (role) {
                const users = await User.find({ role: role }).select('_id');
                filter.user = { $in: users.map(u => u._id) };
            } else {
                const allUsers = await User.find({ role: { $in: ['Staff', 'Manager'] } }).select('_id');
                filter.user = { $in: allUsers.map(u => u._id) };
            }
        }

        if (startDate && endDate) {
            filter.date = {
                $gte: new Date(startDate),
                $lte: new Date(endDate)
            };
        } else if (month && year) {
            const startDate = new Date(year, month - 1, 1);
            const endDate = new Date(year, month, 0, 23, 59, 59, 999);
            filter.date = {
                $gte: startDate,
                $lte: endDate
            };
        }

        const attendance = await Attendance.find(filter)
            .populate('user', 'username email role')
            .populate('approvedBy', 'username')
            .sort({ date: -1 })
            .limit(parseInt(limit));

        res.json(attendance);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getTodayStatus = async (req, res) => {
    try {
        const userId = req.user.id;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const attendance = await Attendance.findOne({
            user: userId,
            date: {
                $gte: today,
                $lt: new Date(today.getTime() + 24 * 60 * 60 * 1000)
            }
        });

        res.json(attendance || { message: 'No attendance record for today' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const approveAttendance = async (req, res) => {
    try {
        const { attendanceId } = req.params;
        const approvedBy = req.user.id;

        const attendance = await Attendance.findById(attendanceId);
        if (!attendance) {
            return res.status(404).json({ message: 'Attendance record not found' });
        }

        attendance.isApproved = true;
        attendance.approvedBy = approvedBy;
        attendance.approvedAt = new Date();

        await attendance.save();

        res.json({ message: 'Attendance approved', attendance });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getAttendanceStats = async (req, res) => {
    try {
        const { userId, month, year, role } = req.query;
        const userRole = req.user.role;
        const currentUserId = req.user.id;

        let filter = {};

        if (userRole === 'Staff') {
            filter.user = currentUserId;
        } else if (userRole === 'Manager') {
            if (userId) {
                filter.user = userId;
            } else {
                const staffUsers = await User.find({ role: 'Staff' }).select('_id');
                filter.user = { $in: staffUsers.map(u => u._id) };
            }
        } else if (userRole === 'Admin') {
            if (userId) {
                filter.user = userId;
            } else if (role) {
                const users = await User.find({ role: role }).select('_id');
                filter.user = { $in: users.map(u => u._id) };
            } else {
                const allUsers = await User.find({ role: { $in: ['Staff', 'Manager'] } }).select('_id');
                filter.user = { $in: allUsers.map(u => u._id) };
            }
        }

        if (month && year) {
            const startDate = new Date(year, month - 1, 1);
            const endDate = new Date(year, month, 0, 23, 59, 59, 999); 
            filter.date = { $gte: startDate, $lte: endDate };
        }

        const stats = await Attendance.aggregate([
            { $match: filter },
            {
                $group: {
                    _id: null,
                    totalDays: { $sum: 1 },
                    totalHours: { $sum: '$totalHours' },
                    averageHours: { $avg: '$totalHours' },
                    presentDays: {
                        $sum: {
                            $cond: [{ $ne: ['$checkOut', null] }, 1, 0]
                        }
                    }
                }
            }
        ]);

        res.json(stats[0] || { totalDays: 0, totalHours: 0, averageHours: 0, presentDays: 0 });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getUsersForAttendance = async (req, res) => {
    try {
        const userRole = req.user.role;
        const { role } = req.query;
        
        if (userRole === 'Staff') {
            return res.status(403).json({ message: 'Access denied' });
        }

        let filter = {};
        if (userRole === 'Manager') {
            filter.role = 'Staff';
        } else if (userRole === 'Admin') {
            if (role) {
                filter.role = role;
            } else {
                filter.role = { $in: ['Staff', 'Manager'] };
            }
        }

        const users = await User.find(filter).select('_id username email role');
        res.json(users);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getAttendanceSummary = async (req, res) => {
    try {
        const userRole = req.user.role;
        const { month, year, role } = req.query;
        
        if (userRole === 'Staff') {
            return res.status(403).json({ message: 'Access denied' });
        }

        let userFilter = {};
        if (userRole === 'Manager') {
            userFilter.role = 'Staff';
        } else if (userRole === 'Admin') {
            if (role) {
                userFilter.role = role;
            } else {
                userFilter.role = { $in: ['Staff', 'Manager'] };
            }
        }

        const users = await User.find(userFilter).select('_id username email role');
        
        const summary = await Promise.all(users.map(async (user) => {
            let filter = { user: user._id };
            
            if (month && year) {
                const startDate = new Date(year, month - 1, 1);
                const endDate = new Date(year, month, 0, 23, 59, 59, 999); 
                filter.date = { $gte: startDate, $lte: endDate };
            }

            const stats = await Attendance.aggregate([
                { $match: filter },
                {
                    $group: {
                        _id: null,
                        totalDays: { $sum: 1 },
                        totalHours: { $sum: '$totalHours' },
                        presentDays: {
                            $sum: {
                                $cond: [{ $ne: ['$checkOut', null] }, 1, 0]
                            }
                        }
                    }
                }
            ]);

            return {
                user: {
                    _id: user._id,
                    username: user.username,
                    email: user.email,
                    role: user.role
                },
                stats: stats[0] || { totalDays: 0, totalHours: 0, presentDays: 0 }
            };
        }));

        res.json(summary);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

module.exports = {
    checkIn,
    checkOut,
    startBreak,
    endBreak,
    getAttendance,
    getTodayStatus,
    approveAttendance,
    getAttendanceStats,
    getUsersForAttendance,
    getAttendanceSummary
};
