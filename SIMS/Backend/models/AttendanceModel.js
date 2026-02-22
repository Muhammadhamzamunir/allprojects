const mongoose = require('mongoose');

const attendanceSchema = new mongoose.Schema({
    user: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        required: true
    },
    date: {
        type: Date,
        required: true,
        default: Date.now
    },
    checkIn: {
        type: Date
    },
    checkOut: {
        type: Date
    },
    breakStart: {
        type: Date
    },
    breakEnd: {
        type: Date
    },
    totalHours: {
        type: Number,
        default: 0
    },
    breakDuration: {
        type: Number,
        default: 0
    },
    status: {
        type: String,
        enum: ['Present', 'Absent', 'Late', 'Half Day', 'Leave'],
        default: 'Present'
    },
    notes: {
        type: String
    },
    location: {
        type: String,
        default: 'Office'
    },
    isApproved: {
        type: Boolean,
        default: false
    },
    approvedBy: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User'
    },
    approvedAt: {
        type: Date
    }
}, {
    timestamps: true
});

// Index for better query performance
attendanceSchema.index({ user: 1, date: 1 });
attendanceSchema.index({ date: 1 });

// Calculate total hours before saving
attendanceSchema.pre('save', function(next) {
    if (this.checkIn && this.checkOut) {
        const totalMs = this.checkOut - this.checkIn;
        const breakMs = this.breakDuration * 60 * 1000; // Convert minutes to milliseconds
        this.totalHours = Math.round((totalMs - breakMs) / (1000 * 60 * 60) * 100) / 100; // Round to 2 decimal places
    }
    next();
});

const Attendance = mongoose.model('Attendance', attendanceSchema);

module.exports = Attendance;
