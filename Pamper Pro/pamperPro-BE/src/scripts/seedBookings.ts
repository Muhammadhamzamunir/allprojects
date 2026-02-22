import mongoose from 'mongoose';
import { BookingModel } from '../models/booking';
import { ProfessionalService } from '../models/professionalService';
import { ClientProfileModel } from '../models/clientProfile';
import { ProfessionalProfileModel } from '../models/professionalProfile';
import { connectDB } from '../config/database';
import { bookingStatus } from '../utils/enums';

// Helper function to add minutes to time string (HH:MM format)
// Note: duration is already in minutes (no conversion needed)
function addMinutesToTime(time: string, minutes: number): string {
  const [hours, mins] = time.split(':').map(Number);
  const totalMinutes = hours * 60 + mins + minutes; // minutes parameter is already in minutes
  const newHours = Math.floor(totalMinutes / 60) % 24;
  const newMins = totalMinutes % 60;
  return `${String(newHours).padStart(2, '0')}:${String(newMins).padStart(2, '0')}`;
}

// Helper function to format time for display (HH:MM -> HH:MM AM/PM)
function formatTime(time: string): string {
  const [hours, mins] = time.split(':').map(Number);
  const period = hours >= 12 ? 'PM' : 'AM';
  const displayHours = hours % 12 || 12;
  return `${displayHours}:${String(mins).padStart(2, '0')} ${period}`;
}

async function seedBookings() {
  try {
    await connectDB();
    console.log('Connected to database\n');

    // Get all client profiles (check both with and without isDeleted filter)
    let clientProfiles = await ClientProfileModel.find({ isDeleted: false }).limit(5);
    
    // If no profiles found with isDeleted: false, try without filter
    if (clientProfiles.length === 0) {
      console.log('⚠️  No profiles with isDeleted: false, checking all profiles...');
      clientProfiles = await ClientProfileModel.find({}).limit(5);
    }
    
    // Check total count for debugging
    const totalClientProfiles = await ClientProfileModel.countDocuments({});
    console.log(`📊 Total client profiles in database: ${totalClientProfiles}`);
    
    if (clientProfiles.length === 0) {
      console.error('❌ No client profiles found in database. Please create client profiles first.');
      process.exit(1);
    }

    // Get all professional profiles (check both with and without isDeleted filter)
    let professionalProfiles = await ProfessionalProfileModel.find({ isDeleted: false });
    
    // If no profiles found with isDeleted: false, try without filter
    if (professionalProfiles.length === 0) {
      console.log('⚠️  No professional profiles with isDeleted: false, checking all profiles...');
      professionalProfiles = await ProfessionalProfileModel.find({});
    }
    
    // Check total count for debugging
    const totalProfessionalProfiles = await ProfessionalProfileModel.countDocuments({});
    console.log(`📊 Total professional profiles in database: ${totalProfessionalProfiles}\n`);
    
    if (professionalProfiles.length === 0) {
      console.error('❌ No professional profiles found in database. Please create professional profiles first.');
      process.exit(1);
    }

    console.log(`✅ Found ${clientProfiles.length} client profiles`);
    console.log(`✅ Found ${professionalProfiles.length} professional profiles\n`);

    // Get services grouped by professional
    const servicesByProfessional: { [key: string]: any[] } = {};
    for (const profProfile of professionalProfiles) {
      const services = await ProfessionalService.find({ 
        professional: profProfile.user 
      });
      if (services.length > 0) {
        servicesByProfessional[(profProfile._id as any).toString()] = services;
      }
    }

    if (Object.keys(servicesByProfessional).length === 0) {
      console.error('❌ No services found. Please run seed:services first.');
      process.exit(1);
    }

    console.log('✅ Found services for professionals:\n');
    Object.entries(servicesByProfessional).forEach(([profId, services]) => {
      const prof = professionalProfiles.find(p => (p._id as any).toString() === profId);
      console.log(`   ${prof?.user || profId}: ${services.length} services`);
    });
    console.log('');

    // Check if bookings already exist
    const existingBookings = await BookingModel.countDocuments();
    if (existingBookings > 0) {
      console.log(`⚠️  Found ${existingBookings} existing bookings`);
      console.log('Skipping seed to avoid duplicates...');
      process.exit(0);
    }

    // Create bookings
    const bookings = [];
    const today = new Date();
    const startTimes = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];

    // Create bookings for each client
    for (let i = 0; i < Math.min(clientProfiles.length, 3); i++) {
      const clientProfile = clientProfiles[i];
      
      // Get a random professional that has services
      const profIds = Object.keys(servicesByProfessional);
      const randomProfId = profIds[i % profIds.length];
      const professionalProfile = professionalProfiles.find(p => (p._id as any).toString() === randomProfId);
      
      if (!professionalProfile) continue;

      const availableServices = servicesByProfessional[randomProfId];
      
      // Create 2-3 bookings per client with the same professional
      const numBookings = 2 + (i % 2); // 2 or 3 bookings
      
      for (let j = 0; j < numBookings; j++) {
        // Select 1-3 services for this booking
        const numServices = Math.min(1 + (j % 3), availableServices.length);
        const selectedServices = availableServices.slice(0, numServices);
        
        // Calculate total duration (duration is already in minutes)
        const totalDuration = selectedServices.reduce((sum, service) => sum + service.duration, 0);
        
        // Set booking date (spread over next 7 days)
        const bookingDate = new Date(today);
        bookingDate.setDate(today.getDate() + (i * 2 + j));
        
        // Set start time
        const startTime = startTimes[(i * numBookings + j) % startTimes.length];
        const endTime = addMinutesToTime(startTime, totalDuration);
        
        // Determine status (mix of pending, confirmed, completed)
        const statuses = [bookingStatus.PENDING, bookingStatus.CONFIRMED, bookingStatus.COMPLETED];
        const status = j === 0 ? bookingStatus.COMPLETED : statuses[j % statuses.length];
        
        bookings.push({
          client: clientProfile.user,
          professional: professionalProfile.user,
          services: selectedServices.map(s => s._id),
          date: bookingDate,
          start_time: startTime,
          end_time: endTime,
          status: status
        });
      }
    }

    // Insert bookings
    const insertedBookings = await BookingModel.insertMany(bookings);
    console.log(`✅ Successfully seeded ${insertedBookings.length} bookings:\n`);

    // Display bookings grouped by client
    const bookingsByClient: { [key: string]: any[] } = {};
    insertedBookings.forEach((booking: any) => {
      const clientId = booking.client.toString();
      if (!bookingsByClient[clientId]) {
        bookingsByClient[clientId] = [];
      }
      bookingsByClient[clientId].push(booking);
    });

    for (const [clientId, clientBookings] of Object.entries(bookingsByClient)) {
      const clientProfile = clientProfiles.find((c: any) => c.user.toString() === clientId);
      console.log(`Client: ${clientId}`);
      
      for (const booking of clientBookings) {
        const profProfile = professionalProfiles.find((p: any) => p.user.toString() === (booking.professional as any).toString());
        const services = await ProfessionalService.find({ _id: { $in: booking.services } });
        const totalDuration = services.reduce((sum, s) => sum + s.duration, 0);
        
        console.log(`  📅 ${new Date(booking.date).toLocaleDateString()}`);
        console.log(`     Time: ${formatTime(booking.start_time)} - ${formatTime(booking.end_time)} (${totalDuration} min)`);
        console.log(`     Services: ${services.map(s => s.title).join(', ')}`);
        console.log(`     Status: ${booking.status}`);
        console.log(`     Professional: ${booking.professional}`);
        console.log('');
      }
    }

    process.exit(0);
  } catch (error: any) {
    console.error('❌ Error seeding bookings:', error.message);
    if (error.code === 11000) {
      console.error('Duplicate key error - some bookings may already exist');
    }
    process.exit(1);
  }
}

// Run seed if called directly
if (require.main === module) {
  seedBookings();
}

export default seedBookings;

