import mongoose from 'mongoose';
import { ProfessionalService } from '../models/professionalService';
import { ProfessionalServicesCategoryModel } from '../models/professionalServicesCategory';
import { connectDB } from '../config/database';

// Professional IDs from your database
const PROFESSIONALS = {
  testProfessional: '69142fa558a84616b379a1e6', // Men Grooming
  testProf: '6916d9bec144e69cc73fe048', // Men Grooming
  averyCollins: '6926ed4020735c561de3d45f', // Hair Stylist
  jordanPatel: '6926ed4120735c561de3d46b', // Makeup Artist
  rileyThompson: '6926ed4420735c561de3d491' // Barber
};

async function seedServices() {
  try {
    await connectDB();
    console.log('Connected to database');

    // Helper function to get or create category for a professional
    const getCategoryForProfessional = async (categoryName: string, professionalId: string) => {
      const profId = new mongoose.Types.ObjectId(professionalId);
      let category = await ProfessionalServicesCategoryModel.findOne({ 
        name: categoryName, 
        createdBy: profId 
      });
      
      if (!category) {
        // Create category if it doesn't exist for this professional
        category = await ProfessionalServicesCategoryModel.create({
          name: categoryName,
          createdBy: profId
        });
        console.log(`   Created ${categoryName} category for professional ${professionalId}`);
      }
      
      return category;
    };

    // Get categories for each professional (they need their own categories)
    console.log('📋 Getting categories for each professional...\n');
    
    // For Avery Collins (Hair Stylist) - needs Hair category
    const averyHairCategory = await getCategoryForProfessional('Hair', PROFESSIONALS.averyCollins);
    
    // For Riley Thompson (Barber) - needs Hair category
    const rileyHairCategory = await getCategoryForProfessional('Hair', PROFESSIONALS.rileyThompson);
    
    // For Jordan Patel (Makeup Artist) - needs Skin category
    const jordanSkinCategory = await getCategoryForProfessional('Skin', PROFESSIONALS.jordanPatel);
    
    // For Test Professional - needs Hair and Skin categories
    const testProfHairCategory = await getCategoryForProfessional('Hair', PROFESSIONALS.testProfessional);
    const testProfSkinCategory = await getCategoryForProfessional('Skin', PROFESSIONALS.testProfessional);
    
    // For Test Prof - needs Nails and Hair categories
    const testProf2NailsCategory = await getCategoryForProfessional('Nails', PROFESSIONALS.testProf);
    const testProf2HairCategory = await getCategoryForProfessional('Hair', PROFESSIONALS.testProf);
    
    console.log('');

    // Define services for each professional
    const services = [
      // Hair Stylist - Avery Collins
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.averyCollins),
        title: 'Hair Cut & Styling',
        category: averyHairCategory._id,
        description: 'Professional hair cut with modern styling techniques',
        price: 5000,
        duration: 60
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.averyCollins),
        title: 'Hair Coloring',
        category: averyHairCategory._id,
        description: 'Full hair coloring service with premium products',
        price: 15000,
        duration: 120
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.averyCollins),
        title: 'Hair Wash & Blow Dry',
        category: averyHairCategory._id,
        description: 'Relaxing hair wash with professional blow dry styling',
        price: 3000,
        duration: 45
      },

      // Barber - Riley Thompson
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.rileyThompson),
        title: 'Classic Haircut',
        category: rileyHairCategory._id,
        description: 'Traditional barber haircut with precision styling',
        price: 3500,
        duration: 40
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.rileyThompson),
        title: 'Beard Trim & Shape',
        category: rileyHairCategory._id,
        description: 'Professional beard trimming and shaping service',
        price: 2500,
        duration: 30
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.rileyThompson),
        title: 'Hot Towel Shave',
        category: rileyHairCategory._id,
        description: 'Traditional hot towel shave with premium products',
        price: 4000,
        duration: 35
      },

      // Makeup Artist - Jordan Patel
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.jordanPatel),
        title: 'Full Face Makeup',
        category: jordanSkinCategory._id,
        description: 'Complete makeup application for events and special occasions',
        price: 12000,
        duration: 90
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.jordanPatel),
        title: 'Bridal Makeup',
        category: jordanSkinCategory._id,
        description: 'Professional bridal makeup with long-lasting products',
        price: 25000,
        duration: 150
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.jordanPatel),
        title: 'Natural Makeup Look',
        category: jordanSkinCategory._id,
        description: 'Light, natural makeup for everyday wear',
        price: 8000,
        duration: 60
      },

      // Men Grooming - Test Professional
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.testProfessional),
        title: 'Facial Treatment',
        category: testProfSkinCategory._id,
        description: 'Deep cleansing facial treatment for men',
        price: 6000,
        duration: 60
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.testProfessional),
        title: 'Haircut & Grooming',
        category: testProfHairCategory._id,
        description: 'Complete men\'s haircut and grooming service',
        price: 4500,
        duration: 50
      },

      // Men Grooming - Test Prof
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.testProf),
        title: 'Manicure',
        category: testProf2NailsCategory._id,
        description: 'Professional men\'s manicure service',
        price: 3500,
        duration: 40
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.testProf),
        title: 'Pedicure',
        category: testProf2NailsCategory._id,
        description: 'Relaxing men\'s pedicure service',
        price: 4500,
        duration: 50
      },
      {
        professional: new mongoose.Types.ObjectId(PROFESSIONALS.testProf),
        title: 'Full Grooming Package',
        category: testProf2HairCategory._id,
        description: 'Complete grooming package: haircut, beard trim, and facial',
        price: 10000,
        duration: 120
      }
    ];

    // Check if services already exist for these professionals
    const existingServices = await ProfessionalService.find({
      professional: { 
        $in: Object.values(PROFESSIONALS).map(id => new mongoose.Types.ObjectId(id))
      }
    });

    if (existingServices.length > 0) {
      console.log(`⚠️  Found ${existingServices.length} existing services for these professionals`);
      console.log('Skipping seed to avoid duplicates...');
      process.exit(0);
    }

    // Insert services
    const insertedServices = await ProfessionalService.insertMany(services);
    console.log(`✅ Successfully seeded ${insertedServices.length} services:\n`);
    
    // Group by professional
    const servicesByProfessional: { [key: string]: any[] } = {};
    insertedServices.forEach(service => {
      const profId = service.professional.toString();
      if (!servicesByProfessional[profId]) {
        servicesByProfessional[profId] = [];
      }
      servicesByProfessional[profId].push(service);
    });

    Object.entries(servicesByProfessional).forEach(([profId, profServices]) => {
      const profName = Object.entries(PROFESSIONALS).find(([_, id]) => id === profId)?.[0] || profId;
      console.log(`${profName}:`);
      profServices.forEach(service => {
        console.log(`   - ${service.title} (₦${service.price}, ${service.duration}min)`);
      });
      console.log('');
    });

    process.exit(0);
  } catch (error: any) {
    console.error('❌ Error seeding services:', error.message);
    if (error.code === 11000) {
      console.error('Duplicate key error - some services may already exist');
    }
    process.exit(1);
  }
}

// Run seed if called directly
if (require.main === module) {
  seedServices();
}

export default seedServices;

