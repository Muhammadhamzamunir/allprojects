import { Schema, model } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { userRole } from '../utils/enums';
import bcrypt from 'bcryptjs';
import { PersonaStatus } from '../utils/enums';

const suspendedUserSchema = new Schema({
  isSuspended: {
    type: Boolean,
    default: false
  },
  reason: {
    type: String,
    required: function(this: any) {
      return this.isSuspended === true;
    }
  },
  suspendedAt: {
    type: Date,
    required: function(this: any) {
      return this.isSuspended === true;
    }
  }
}, { _id: false });

const permissionSchema = new Schema({
  name: {
    type: String,
    required: true,
  },
  isEdit: {
    type: Boolean,
    default: false,
  }
}, { _id: false });

const userSchema = new Schema(
  {
    name: {
      type: String,
      required: true,
    },
    email: {
      type: String,
      required: true,
      unique: true,
    },
    phone: {
      type: String,
      required: true,
    },
    password: {
      type: String,
      required: true,
      minlength: 8,
    },
    speciality: {
      type: [String],
      required: function (this: any) {
        return this.role === userRole.PROFESSIONAL; // required only for professionals
      },
      validate: {
        validator: function (val: unknown) {
          if (this.role !== userRole.PROFESSIONAL) return true;
          return Array.isArray(val) && val.length > 0;
        },
        message: 'Speciality is required for professional users',
      },
    },
    kycVerified: {
      type: Boolean,
      default: false,
    },
    kycVerifiedAt: {
      type: Date,
      default: undefined,
    },
    personaInquiryId: {
      type: String,
      unique: true,
      sparse: true,
      index: true,
    },
    personaStatus: {
      type: String,
      enum: Object.values(PersonaStatus),
      default: 'unverified',
    },
    role: {
      type: String,
      enum: Object.values(userRole),
      required: [true, 'Role is required'],
    },
    signupOtpVerified: {
      type: Boolean,
      default: false,
    },
    isDeleted:{
     type: Boolean,
     default: false
    },
    isDisabled:{
     type: Boolean,
     default: false
    },
    lastActivity: {
      activityName: {
        type: String,
        default: null,
      },
      datetime: {
        type: Date,
        default: Date.now,
      }
    },
    suspendedUser: {
      type: suspendedUserSchema,
      default: () => ({ isSuspended: false })
    },
    permissions: {
      type: [permissionSchema],
      default: [],
      required: function (this: any) {
        return this.role === userRole.STAFF;
      },
      validate: {
        validator: function (val: unknown) {
          if (this.role !== userRole.STAFF) return true;
          return Array.isArray(val);
        },
        message: 'Permissions are only for staff users'
      }
    }
  },
  timestampedSchemaOptions
);


userSchema.index({ email: 1 }, { unique: true }); 
userSchema.index({ phone: 1 }); 
userSchema.index({ role: 1 }); 
userSchema.index({ role: 1, kycVerified: 1 }); 
userSchema.index({ isDeleted: 1 }); 
userSchema.index({ isDisabled: 1 }); 
userSchema.index({ personaStatus: 1 }); 
userSchema.index({ role: 1, kycVerified: 1, isDeleted: 1, isDisabled: 1 }); 
userSchema.index({ 'suspendedUser.isSuspended': 1 }); 
userSchema.index({ 'lastActivity.datetime': -1 }); 

userSchema.pre('save', async function (next) {
  if (!this.isModified('password')) return next();

  try {
    const salt = await bcrypt.genSalt(10);
    this.password = await bcrypt.hash(this.password, salt);
    next();
  } catch (error: any) {
    next(error);
  }
});

// Ensure non-professional users do not retain professional-only fields
userSchema.pre('validate', function (this: any, next) {
  if (this.role !== userRole.PROFESSIONAL) {
    this.set('speciality', undefined);
  }
  // Remove permissions for non-staff users
  if (this.role !== userRole.STAFF) {
    this.set('permissions', undefined);
  }
  // Don't remove kycVerified - it's needed for webhook updates
  // this.set('kycVerified', undefined);
  next();
});

// Also enforce on findOneAndUpdate operations
userSchema.pre('findOneAndUpdate', async function (this: any, next) {
  try {
    const update = this.getUpdate() || {};

    // Determine the role that will apply after the update
    let targetRole = update.role;
    if (!targetRole) {
      const existing = await this.model.findOne(this.getQuery());
      targetRole = existing?.role;
    }

    if (targetRole !== userRole.PROFESSIONAL) {
      // Remove any attempts to set speciality for non-professionals
      if (update.$set) {
        delete update.$set.speciality;
        // Don't remove kycVerified - it's needed for webhook updates
        // delete update.$set.kycVerified
      }
      delete update.speciality;
      // Don't remove kycVerified - it's needed for webhook updates
      // delete update.kycVerified;

      update.$unset = { ...(update.$unset || {}), speciality: '' };
      this.setUpdate(update);
    }
    
    // Remove permissions for non-staff users
    if (targetRole !== userRole.STAFF) {
      if (update.$set) {
        delete update.$set.permissions;
      }
      delete update.permissions;
      update.$unset = { ...(update.$unset || {}), permissions: '' };
      this.setUpdate(update);
    }

    next();
  } catch (e) {
    next(e as any);
  }
});
userSchema.methods.comparePassword = async function (candidatePassword: string): Promise<boolean> {
  return bcrypt.compare(candidatePassword, this.password);
};

export interface ILastActivity {
  activityName?: string;
  datetime: Date;
}

export interface ISuspendedUser {
  isSuspended: boolean;
  reason?: string;
  suspendedAt?: Date;
}

export interface IPermission {
  name: string;
  isEdit: boolean;
}

export interface IUser extends BaseDocument {
  name: string;
  email: string;
  password: string;
  role: userRole;
  personaInquiryId?: string;
  personaStatus?: PersonaStatus;
  kycVerifiedAt?: Date;
  speciality?: string[];
  kycVerified: boolean;
  signupOtpVerified: boolean;
  isDeleted: boolean;
  isDisabled: boolean;
  comparePassword(candidatePassword: string): Promise<boolean>;
  lastActivity: ILastActivity;
  suspendedUser?: ISuspendedUser;
  permissions?: IPermission[];
}

export const UserModel = model<IUser>('User', userSchema);
