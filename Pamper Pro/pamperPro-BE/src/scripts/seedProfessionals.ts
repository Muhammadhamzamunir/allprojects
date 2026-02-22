import mongoose from 'mongoose';
import { UserModel } from '../models/userModel';
import { ProfessionalProfileModel } from '../models/professionalProfile';
import { MainServicesModel } from '../models/mainService';
import { connectDB } from '../config/database';
import { userRole, PersonaStatus } from '../utils/enums';

const PROFILE_PICTURE_URL = 'https://pamper-pro.s3.us-east-1.amazonaws.com/professional-profile-pictures/professional@gmail.com/1766064161151-nasir-nn.jpg';

// Sample professional names
const PROFESSIONAL_NAMES = [
  'Ahmed Ali', 'Fatima Khan', 'Hassan Malik', 'Ayesha Sheikh', 'Omar Farooq',
  'Zainab Hussain', 'Bilal Ahmed', 'Sana Iqbal', 'Usman Ali', 'Maryam Khan',
  'Tariq Mahmood', 'Nida Shah', 'Kamran Butt', 'Hina Raza', 'Faisal Sheikh',
  'Rabia Ali', 'Zeeshan Khan', 'Amina Malik', 'Saad Ahmed', 'Sara Khan',
  'Imran Ali', 'Noor Fatima', 'Waseem Malik', 'Aisha Khan', 'Hamza Ali',
  'Layla Ahmed', 'Rashid Khan', 'Zara Sheikh', 'Bilal Malik', 'Hira Ali',
  'Taha Khan', 'Mariam Ahmed', 'Salman Ali', 'Ayesha Malik', 'Zain Khan',
  'Hafsa Ali', 'Umar Sheikh', 'Noor Khan', 'Fahad Malik', 'Saba Ali',
  'Yusuf Khan', 'Amina Sheikh', 'Haris Ali', 'Zoya Malik', 'Tariq Khan',
  'Hina Ali', 'Bilal Sheikh', 'Nida Khan', 'Usman Malik', 'Maryam Ali',
  'Ahmed Sheikh'
];

// Sample locations in Pakistan (major cities)
const LOCATIONS = [
  { city: 'Lahore', coords: [74.3587, 31.5204], address: 'Lahore, Punjab, Pakistan' },
  { city: 'Karachi', coords: [67.0011, 24.8607], address: 'Karachi, Sindh, Pakistan' },
  { city: 'Islamabad', coords: [73.0479, 33.6844], address: 'Islamabad, Pakistan' },
  { city: 'Faisalabad', coords: [73.1350, 31.4504], address: 'Faisalabad, Punjab, Pakistan' },
  { city: 'Rawalpindi', coords: [73.0479, 33.5651], address: 'Rawalpindi, Punjab, Pakistan' },
  { city: 'Multan', coords: [71.4753, 30.1575], address: 'Multan, Punjab, Pakistan' },
  { city: 'Peshawar', coords: [71.5249, 34.0151], address: 'Peshawar, Khyber Pakhtunkhwa, Pakistan' },
  { city: 'Quetta', coords: [67.0011, 30.1798], address: 'Quetta, Balochistan, Pakistan' },
  { city: 'Sialkot', coords: [74.5407, 32.4945], address: 'Sialkot, Punjab, Pakistan' },
  { city: 'Gujranwala', coords: [74.1870, 32.1617], address: 'Gujranwala, Punjab, Pakistan' }
];

// Sample about texts
const ABOUT_TEXTS = [
  'Experienced professional with 5+ years in the industry. Dedicated to providing top-quality services.',
  'Passionate about delivering exceptional results. Specialized in modern techniques and premium products.',
  'Certified professional committed to client satisfaction. Years of experience and attention to detail.',
  'Expert in my field with a focus on personalized service. Always striving for excellence.',
  'Professional service provider with a track record of satisfied clients. Quality and care in every service.',
  'Skilled professional offering premium services. Your satisfaction is my priority.',
  'Experienced and certified professional. Providing top-notch services with attention to detail.',
  'Dedicated professional with expertise in modern techniques. Committed to exceeding expectations.',
  'Quality-focused professional with years of experience. Your comfort and satisfaction matter most.',
  'Professional service provider specializing in premium treatments. Excellence in every session.'
];

// Working hours template
const getWorkingHours = () => {
  const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
  return days.map((day, index) => {
    if (index === 5 || index === 6) { // Saturday and Sunday
      return {
        day,
        isOpen: Math.random() > 0.3, // 70% chance of being open on weekends
        openingTime: '09:00',
        closingTime: '18:00'
      };
    }
    return {
      day,
      isOpen: true,
      openingTime: '09:00',
      closingTime: '18:00'
    };
  }).filter(wh => wh.isOpen); // Only include open days
};

// Generate random date of birth (between 25-55 years old)
const getRandomDOB = () => {
  const today = new Date();
  const minAge = 25;
  const maxAge = 55;
  const age = Math.floor(Math.random() * (maxAge - minAge + 1)) + minAge;
  const year = today.getFullYear() - age;
  const month = Math.floor(Math.random() * 12);
  const day = Math.floor(Math.random() * 28) + 1;
  return new Date(year, month, day);
};

// Generate random phone number
const getRandomPhone = (index: number) => {
  const prefixes = ['0300', '0301', '0302', '0303', '0304', '0305', '0306', '0307', '0308', '0309',
                    '0310', '0311', '0312', '0313', '0314', '0315', '0316', '0317', '0318', '0319',
                    '0320', '0321', '0322', '0323', '0324', '0325', '0333', '0334', '0335', '0336'];
  const prefix = prefixes[index % prefixes.length];
  const suffix = Math.floor(1000000 + Math.random() * 9000000).toString();
  return `${prefix}${suffix}`;
};

async function seedProfessionals() {
  try {
    await connectDB();
    console.log('✅ Connected to database\n');

    // Get all active MainServices for speciality assignment
    const mainServices = await MainServicesModel.find({ isActive: true });
    
    if (mainServices.length === 0) {
      console.error('❌ No active MainServices found. Please seed MainServices first.');
      process.exit(1);
    }

    console.log(`📋 Found ${mainServices.length} active MainServices\n`);

    // Check if professionals already exist
    const existingCount = await UserModel.countDocuments({ role: userRole.PROFESSIONAL });
    if (existingCount >= 50) {
      console.log(`⚠️  Found ${existingCount} existing professionals.`);
      console.log('Skipping seed to avoid duplicates...');
      process.exit(0);
    }

    const professionalsToCreate = 50;
    const professionals = [];
    const profiles = [];

    console.log(`🌱 Creating ${professionalsToCreate} professionals...\n`);

    for (let i = 0; i < professionalsToCreate; i++) {
      const name = PROFESSIONAL_NAMES[i];
      const email = `professional${i + 1}@pamperpro.dev`;
      const phone = getRandomPhone(i);
      const location = LOCATIONS[i % LOCATIONS.length];
      const gender = i % 3 === 0 ? 'male' : i % 3 === 1 ? 'female' : 'other';
      const dob = getRandomDOB();
      const about = ABOUT_TEXTS[i % ABOUT_TEXTS.length];
      
      // Assign 1-3 random specialities
      const numSpecialities = Math.floor(Math.random() * 3) + 1;
      const specialities = [];
      const usedIndices = new Set<number>();
      for (let j = 0; j < numSpecialities && j < mainServices.length; j++) {
        let index;
        do {
          index = Math.floor(Math.random() * mainServices.length);
        } while (usedIndices.has(index));
        usedIndices.add(index);
        specialities.push(mainServices[index]._id);
      }

      // Create user
      const user = new UserModel({
        name,
        email,
        phone,
        password: 'Password123!', // Will be hashed by pre-save hook
        role: userRole.PROFESSIONAL,
        speciality: specialities,
        kycVerified: true,
        kycVerifiedAt: new Date(),
        signupOtpVerified: true,
        personaStatus: PersonaStatus.APPROVED,
        personaInquiryId: `inq_${Math.random().toString(36).substring(2, 15)}`,
        isDeleted: false,
        lastActivity: {
          activityName: 'login',
          datetime: new Date()
        },
        suspendedUser: {
          isSuspended: false
        }
      });

      professionals.push(user);
    }

    // Insert all users
    console.log('💾 Inserting professionals into database...');
    const insertedUsers = await UserModel.insertMany(professionals);
    console.log(`✅ Created ${insertedUsers.length} professionals\n`);

    // Create profiles for each professional
    console.log('👤 Creating professional profiles...\n');
    
    for (let i = 0; i < insertedUsers.length; i++) {
      const user = insertedUsers[i];
      const location = LOCATIONS[i % LOCATIONS.length];
      const gender = i % 3 === 0 ? 'male' : i % 3 === 1 ? 'female' : 'other';
      const dob = getRandomDOB();
      const about = ABOUT_TEXTS[i % ABOUT_TEXTS.length];
      const workingHours = getWorkingHours();

      const profile = new ProfessionalProfileModel({
        user: user._id,
        profilePicture: PROFILE_PICTURE_URL,
        dob,
        gender,
        location: {
          type: 'Point',
          coordinates: location.coords,
          address: location.address
        },
        workingHours,
        about,
        portfolio: [],
        isDeleted: false
      });

      profiles.push(profile);
    }

    // Insert all profiles
    const insertedProfiles = await ProfessionalProfileModel.insertMany(profiles);
    console.log(`✅ Created ${insertedProfiles.length} professional profiles\n`);

    // Summary
    console.log('📊 Summary:');
    console.log(`   - Professionals created: ${insertedUsers.length}`);
    console.log(`   - Profiles created: ${insertedProfiles.length}`);
    console.log(`   - All professionals have:`);
    console.log(`     ✓ kycVerified: true`);
    console.log(`     ✓ personaStatus: approved`);
    console.log(`     ✓ isDeleted: false`);
    console.log(`     ✓ signupOtpVerified: true`);
    console.log(`     ✓ Profile picture: ${PROFILE_PICTURE_URL}\n`);

    console.log('🎉 Seeding completed successfully!');
    process.exit(0);
  } catch (error: any) {
    console.error('❌ Error seeding professionals:', error.message);
    if (error.code === 11000) {
      console.error('Duplicate key error - some professionals may already exist');
    }
    console.error(error.stack);
    process.exit(1);
  }
}

// Run seed if called directly
if (require.main === module) {
  seedProfessionals();
}

export default seedProfessionals;

