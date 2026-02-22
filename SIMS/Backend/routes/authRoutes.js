const express = require('express');
const router = express.Router();
const { register, login } = require('../controllers/authController');
const User = require('../models/UserModel');


router.post('/register', register);
router.post('/login', login);
router.get('/pending-users', async (req, res) => {
  try {
    const pendingUsers = await User.find({ isApproved: false });
    res.json(pendingUsers);
  } catch (err) {
    res.status(500).json({ message: err.message });
  }
});
router.put('/approve/:id', async (req, res) => {
  try {
    const user = await User.findByIdAndUpdate(
      req.params.id,
      { isApproved: true },
      { new: true }
    );
    if (!user) return res.status(404).json({ message: 'User not found' });

    res.json({ message: 'User approved successfully', user });
  } catch (err) {
    res.status(500).json({ message: err.message });
  }
});

router.put('/reject/:id', async (req, res) => {
  try {
    const user = await User.findById(req.params.id);
    if (!user) return res.status(404).json({ message: 'User not found' });

    await User.findByIdAndDelete(req.params.id);
    res.json({ message: ' User rejected and removed successfully' });
  } catch (err) {
    res.status(500).json({ message: err.message });
  }
});




module.exports = router;
