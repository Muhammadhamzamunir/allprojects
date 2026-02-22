const Task = require('../models/TaskModel');
const User = require('../models/UserModel');

const getAllTasks = async (req, res) => {
    try {
        const { status, priority, category, assignedTo } = req.query;
        const userRole = req.user?.role;
        const userId = req.user?.id;

        let filter = {};

       
        if (userRole === 'Staff') {
            filter.assignedTo = userId;
        }

        if (status) filter.status = status;
        if (priority) filter.priority = priority;
        if (category) filter.category = category;
        if (assignedTo) filter.assignedTo = assignedTo;

        const tasks = await Task.find(filter)
            .populate('assignedTo', 'username email role')
            .populate('assignedBy', 'username email role')
            .populate('notes.addedBy', 'username')
            .sort({ createdAt: -1 });

        res.json(tasks);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

const getTaskById = async (req, res) => {
    try {
        const task = await Task.findById(req.params.id)
            .populate('assignedTo', 'username email role')
            .populate('assignedBy', 'username email role')
            .populate('notes.addedBy', 'username');

        if (!task) {
            return res.status(404).json({ message: 'Task not found' });
        }

        const userRole = req.user?.role;
        const userId = req.user?.id;

        if (userRole === 'Staff' && task.assignedTo._id.toString() !== userId) {
            return res.status(403).json({ message: 'Access denied' });
        }

        res.json(task);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const createTask = async (req, res) => {
    try {
        const { title, description, assignedTo, priority, category, dueDate } = req.body;
        const assignedBy = req.user.id;

        const assignedUser = await User.findById(assignedTo);
        if (!assignedUser) {
            return res.status(404).json({ message: 'Assigned user not found' });
        }

        if (assignedUser.role !== 'Staff') {
            return res.status(400).json({ message: 'Can only assign tasks to Staff members' });
        }

        const newTask = new Task({
            title,
            description,
            assignedTo,
            assignedBy,
            priority,
            category,
            dueDate
        });

        const savedTask = await newTask.save();
        const populatedTask = await Task.findById(savedTask._id)
            .populate('assignedTo', 'username email role')
            .populate('assignedBy', 'username email role');

        res.status(201).json(populatedTask);
    } catch (error) {
        res.status(400).json({ message: error.message });
    }
};


const updateTask = async (req, res) => {
    try {
        const { status, notes, priority, dueDate, description, title } = req.body;
        const taskId = req.params.id;
        const userId = req.user.id;
        const userRole = req.user.role;

        const task = await Task.findById(taskId);
        if (!task) {
            return res.status(404).json({ message: 'Task not found' });
        }

       
        if (userRole === 'Staff' && task.assignedTo.toString() !== userId) {
            return res.status(403).json({ message: 'Access denied' });
        }

        const updateData = {};

       
        if (userRole === 'Staff') {
            if (status) updateData.status = status;
            if (notes) {
                updateData.$push = {
                    notes: {
                        note: notes,
                        addedBy: userId
                    }
                };
            }
           
            if (status === 'Completed') {
                updateData.completedDate = new Date();
            }
        } else {
           
            if (status) updateData.status = status;
            if (priority) updateData.priority = priority;
            if (dueDate) updateData.dueDate = dueDate;
            if (description) updateData.description = description;
            if (notes) {
                updateData.$push = {
                    notes: {
                        note: notes,
                        addedBy: userId
                    }
                };
            }
            if (status === 'Completed') {
                updateData.completedDate = new Date();
            }
            if(title){
                updateData.title = title;
            }
        }

        const updatedTask = await Task.findByIdAndUpdate(
            taskId,
            updateData,
            { new: true, runValidators: true }
        ).populate('assignedTo', 'username email role')
         .populate('assignedBy', 'username email role')
         .populate('notes.addedBy', 'username');

        res.json(updatedTask);
    } catch (error) {
        res.status(400).json({ message: error.message });
    }
};


const deleteTask = async (req, res) => {
    try {
        const task = await Task.findById(req.params.id);
        if (!task) {
            return res.status(404).json({ message: 'Task not found' });
        }

        await Task.findByIdAndDelete(req.params.id);
        res.json({ message: 'Task deleted successfully' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};


const getTaskStats = async (req, res) => {
    try {
        const userId = req.user.id;
        const userRole = req.user.role;

        let matchFilter = {};
        if (userRole === 'Staff') {
            matchFilter.assignedTo = userId;
        }

        const stats = await Task.aggregate([
            { $match: matchFilter },
            {
                $group: {
                    _id: '$status',
                    count: { $sum: 1 }
                }
            }
        ]);

        const totalTasks = await Task.countDocuments(matchFilter);
        const overdueTasks = await Task.countDocuments({
            ...matchFilter,
            dueDate: { $lt: new Date() },
            status: { $nin: ['Completed', 'Cancelled'] }
        });

        res.json({
            totalTasks,
            overdueTasks,
            statusBreakdown: stats,
            overdueCount: overdueTasks
        });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

module.exports = {
    getAllTasks,
    getTaskById,
    createTask,
    updateTask,
    deleteTask,
    getTaskStats
};
