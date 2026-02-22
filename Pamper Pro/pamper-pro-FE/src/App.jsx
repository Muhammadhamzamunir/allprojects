import './App.css';
import { Suspense, lazy } from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import Layout from './layout/layout';
import ClientLayout from './layout/clientLayout';
import ProfessionalLayout from './layout/professionalLayout';
import AdminLayout from './layout/adminLayout';
import ProtectedRoute from './middleware/protectedRoute';
import PermissionRoute from './middleware/permissionRoute';
import KycGuard from './middleware/kycGuardRoute';
import ProfessionalIntialsCompletedGuard from './middleware/professionalIntialsCompletedGuard';
import AuthInitializer from './components/auth/AuthInitializer';
import Loader from './modules/atoms/loader';

const Landing = lazy(() => import('./pages/landing'));
const Login = lazy(() => import('./pages/login'));
const HowItWorks = lazy(() => import('./pages/howItWorks'));
const AboutUs = lazy(() => import('./pages/aboutUs'));
const Banter = lazy(() => import('./pages/banter'));
const SignUp = lazy(() => import('./pages/signUp'));
const ForgotPassword = lazy(() => import('./pages/forgotPassword'));
const ForgotPasswordOtp = lazy(() => import('./pages/forgotPasswordOtp'));
const ResetPassword = lazy(() => import('./pages/resetPassword'));
const ResetSuccess = lazy(() => import('./pages/resetSuccess'));
const PrivacyPolicy = lazy(() => import('./pages/privacyPolicy'));
const Faqs = lazy(() => import('./pages/faqs'));
const RegisterationVerification = lazy(() => import('./pages/registerationVerification'));
const UploadFront = lazy(() => import('./pages/uploadFront'));
const UploadBack = lazy(() => import('./pages/uploadBack'));
const WaitingApproval = lazy(() => import('./pages/waitingApproval'));
const VerifyOtp = lazy(() => import('./pages/verifyOtp'));
const ClientDashboard = lazy(() => import('./pages/client/dashboard'));
const ClientProfessionalDetail = lazy(() => import('./pages/client/professionalDetail'));
const ProfessionalDashboard = lazy(() => import('./pages/professional/dashboard'));
const Bookings = lazy(() => import('./pages/professional/bookings'));
const AvailabilityCalendar = lazy(() => import('./pages/professional/availabilityCalendar'));
const BookingManagement = lazy(() => import('./pages/professional/bookingManagement'));
const ProfessionalReviews = lazy(() => import('./pages/professional/reviews'));
const Subscriptions = lazy(() => import('./pages/professional/subscriptions'));
const NotificationPreferences = lazy(
  () => import('./pages/professional/settings/notificationPreferences')
);
const DeactivateDeleteAccount = lazy(
  () => import('./pages/professional/settings/deactivateDeleteAccount')
);
const SecuritySettings = lazy(() => import('./pages/professional/settings/securitySettings'));
const PersonalInfo = lazy(() => import('./pages/professional/settings/personalInfo'));
const PortfolioUpload = lazy(() => import('./pages/professional/settings/portfolioUpload'));
const NotFound = lazy(() => import('./pages/status/notFound'));
const Maintenance = lazy(() => import('./pages/status/maintenance'));
const ServerDown = lazy(() => import('./pages/status/serverDown'));
const AdminDashboard = lazy(() => import('./pages/admin/dashboard'));
const UserManagement = lazy(() => import('./pages/admin/userManagement'));
const BookingOverview = lazy(() => import('./pages/admin/bookingOverview/bookingOverview'));
const ProfessionalDetails = lazy(() => import('./pages/admin/professionalDetails'));
const ClientDetails = lazy(() => import('./pages/admin/clientDetails'));
const ClientBookings = lazy(() => import('./pages/admin/bookingOverview/clientBookings'));
const ClientBookingsWithProfessional = lazy(
  () => import('./pages/admin/bookingOverview/clientBookingsWithProfessional')
);
const Setting = lazy(() => import('./pages/admin/settings/setting'));
const GeneralSettingLayout = lazy(
  () => import('./pages/admin/settings/general/generalSettingLayout')
);
const ContactInfo = lazy(() => import('./pages/admin/settings/general/contactInfo'));
const Timezone = lazy(() => import('./pages/admin/settings/general/timezone'));
const UserRoleAndPermissionsLayout = lazy(
  () => import('./pages/admin/settings/roleAndPermissions/roleAndPermissionLayout')
);
const UserRoleAndPermissions = lazy(
  () => import('./pages/admin/settings/roleAndPermissions/roleAndPermission')
);
const BookingAndServiceLayout = lazy(
  () => import('./pages/admin/settings/bookingAndService/bookingAndServiceLayout')
);
const DefaultBookingDuration = lazy(
  () => import('./pages/admin/settings/bookingAndService/defaultBookingDuration')
);
const CancellationRules = lazy(
  () => import('./pages/admin/settings/bookingAndService/cancellationRules')
);
const ReschedulePolicy = lazy(
  () => import('./pages/admin/settings/bookingAndService/reschedulePolicy')
);
const SystemSettingsLayout = lazy(
  () => import('./pages/admin/settings/systemSettings/systemSettingsLayout')
);
const PlatformVersion = lazy(() => import('./pages/admin/settings/systemSettings/platformVersion'));
const MaintenanceMode = lazy(() => import('./pages/admin/settings/systemSettings/maintenanceMode'));
const PaymentAndSubscriptionLayout = lazy(
  () => import('./pages/admin/settings/paymentAndSubscription/paymentAndSubscriptionLayout')
);
const SetupPaymentGateway = lazy(
  () => import('./pages/admin/settings/paymentAndSubscription/setupPaymentGateway')
);
const SubScriptionPlan = lazy(
  () => import('./pages/admin/settings/paymentAndSubscription/subScriptionPlan')
);
const EditPlan = lazy(() => import('./pages/admin/settings/paymentAndSubscription/editPlan'));
const CommissionPlatformFee = lazy(
  () => import('./pages/admin/settings/paymentAndSubscription/commissionPlatformFee')
);
const SubscriptionsPayments = lazy(() => import('./pages/admin/subscriptionsPayments'));
const Reviews = lazy(() => import('./pages/admin/reviews'));
const DisputedReviews = lazy(() => import('./pages/admin/disputedReviews'));
const Analytics = lazy(() => import('./pages/admin/analytics'));
const ContentManagement = lazy(() => import('./pages/admin/contentManagement/contentManagement'));
const PromotionMessage = lazy(() => import('./pages/admin/contentManagement/promotionMessage'));
const MainService = lazy(() => import('./pages/admin/contentManagement/mainService'));
const BlogDetail = lazy(() => import('./pages/admin/contentManagement/blogDetail'));
const ServiceManagement = lazy(
  () => import('./pages/professional/serviceManagement/serviceManagement')
);
const ServiceDetail = lazy(() => import('./pages/professional/serviceManagement/serviceDetail'));
const ServiceForm = lazy(() => import('./pages/professional/serviceManagement/serviceForm'));
const MainServiceForm = lazy(() => import('./pages/admin/contentManagement/mainServiceForm'));
const CategoryForm = lazy(() => import('./pages/professional/serviceManagement/categoryForm'));
const ProfessionalSettingsLayout = lazy(
  () => import('./pages/professional/settings/professionalSettingsLayout')
);
const IncomeAnalytics = lazy(() => import('./pages/professional/incomeAnalytics'));
const ProfileDetailsForm = lazy(() => import('./pages/professional/initials/profileDetailsForm'));
const FirstService = lazy(() => import('./pages/professional/initials/firstService'));
const SubscriptionPlans = lazy(() => import('./pages/professional/initials/subscriptionPlans'));
const UploadPortfolio = lazy(() => import('./pages/professional/initials/portfolioUpload'));
const ProfileLayout = lazy(() => import('./pages/client/profile/profileLayout'));
const FavoritesLayout = lazy(() => import('./pages/client/favorites/favoritesLayout'));
const SettingLayout = lazy(() => import('./pages/client/setting/settingLayout'));
const BookingLayout = lazy(() => import('./pages/client/booking/bookingLayout'));
const ClientSearch = lazy(() => import('./pages/client/search'));
const BlogForm = lazy(() => import('./pages/admin/contentManagement/blogForm'));

// Loading fallback component
const LoadingFallback = () => (
  <div className="flex justify-center items-center min-h-screen">
    <Loader size={48} color="#004C4C" />
  </div>
);
function App() {
  return (
    <Router>
      <AuthInitializer />
      <Suspense fallback={<LoadingFallback />}>
        <Routes>
          <Route path="maintenance" element={<Maintenance />} />
          <Route path="server-down" element={<ServerDown />} />

          <Route element={<ProtectedRoute allowedRoles={['client']} />}>
            <Route path="client" element={<ClientLayout />}>
              <Route index element={<ClientSearch />} />
              <Route path="professionals/:id" element={<ClientProfessionalDetail />} />
              <Route path="search" element={<ClientSearch />} />
              <Route path="profile" element={<ProfileLayout />} />
              <Route path="bookings" element={<BookingLayout />} />
              <Route path="favorites" element={<FavoritesLayout />} />
              <Route path="settings" element={<SettingLayout />} />
            </Route>
          </Route>
          {/* Professional Routes */}
          <Route element={<ProtectedRoute allowedRoles={['professional']} />}>
            <Route path="professional" element={<ProfessionalLayout />}>
              <Route element={<KycGuard />}>
                <Route element={<ProfessionalIntialsCompletedGuard />}>
                  <Route index element={<ProfessionalDashboard />} />
                  <Route path="service-management" element={<ServiceManagement />} />
                  <Route
                    path="service-management/service/add"
                    element={<ServiceForm mode="create" />}
                  />
                  <Route
                    path="service-management/service/:serviceId/edit"
                    element={<ServiceForm mode="edit" />}
                  />
                  <Route path="service-management/service/:serviceId" element={<ServiceDetail />} />
                  <Route
                    path="service-management/category/add"
                    element={<CategoryForm mode="create" />}
                  />
                  <Route
                    path="service-management/category/:categoryId/edit"
                    element={<CategoryForm mode="edit" />}
                  />
                  <Route path="income-analytics" element={<IncomeAnalytics />} />
                  <Route path="bookings" element={<Bookings />} />
                  <Route path="availability-calendar" element={<AvailabilityCalendar />} />
                  <Route path="booking-management" element={<BookingManagement />} />
                  <Route path="reviews" element={<ProfessionalReviews />} />
                  <Route path="subscriptions" element={<Subscriptions />} />
                  <Route path="settings" element={<ProfessionalSettingsLayout />}>
                    <Route index element={<Navigate to="personal-info" replace />} />
                    <Route path="personal-info" element={<PersonalInfo />} />
                    <Route path="portfolio-upload" element={<PortfolioUpload />} />
                    <Route path="notification-preferences" element={<NotificationPreferences />} />
                    <Route path="security-settings" element={<SecuritySettings />} />
                    <Route path="deactivate-delete-account" element={<DeactivateDeleteAccount />} />
                  </Route>
                  <Route path="profile-completion/details" element={<ProfileDetailsForm />} />
                  <Route path="profile-completion/add-service" element={<FirstService />} />
                  <Route path="profile-completion/upload-portfolio" element={<UploadPortfolio />} />
                  <Route
                    path="profile-completion/subscription-plans"
                    element={<SubscriptionPlans />}
                  />
                </Route>
              </Route>
            </Route>
          </Route>
          {/* Admin Routes */}
          <Route element={<ProtectedRoute allowedRoles={['admin', 'staff']} />}>
            <Route path="admin" element={<AdminLayout />}>
              <Route
                index
                element={
                  <PermissionRoute permission="home">
                    <AdminDashboard />
                  </PermissionRoute>
                }
              />
              <Route
                path="user-management"
                element={
                  <PermissionRoute permission="users">
                    <UserManagement />
                  </PermissionRoute>
                }
              />
              <Route
                path="booking-overview"
                element={
                  <PermissionRoute permission="booking">
                    <BookingOverview />
                  </PermissionRoute>
                }
              />
              <Route
                path="subscriptions-payments"
                element={
                  <PermissionRoute permission="subscriptionPlan">
                    <SubscriptionsPayments />
                  </PermissionRoute>
                }
              />
              <Route
                path="user-management/professional/:id"
                element={
                  <PermissionRoute permission="users">
                    <ProfessionalDetails />
                  </PermissionRoute>
                }
              />
              <Route
                path="user-management/client/:id"
                element={
                  <PermissionRoute permission="users">
                    <ClientDetails />
                  </PermissionRoute>
                }
              />
              <Route
                path="booking-overview/client/:id/bookings"
                element={
                  <PermissionRoute permission="booking">
                    <ClientBookings />
                  </PermissionRoute>
                }
              />

              <Route
                path="booking-overview/client/:clientId/professional/:professionalId/bookings"
                element={
                  <PermissionRoute permission="booking">
                    <ClientBookingsWithProfessional />
                  </PermissionRoute>
                }
              />
              <Route
                    path="content-management/main-service/add"
                    element={<MainServiceForm mode="create" />}
              />
              <Route
                path="content-management/blog/add"
                element={<BlogForm mode="create" />}
              />
              <Route
                path="content-management/blog/edit/:blogId"
                element={<BlogForm mode="edit" />}
              />
              <Route
                path="content-management/blog/:blogId"
                element={
                  <PermissionRoute permission="contentManagement">
                    <BlogDetail />
                  </PermissionRoute>
                }
              />
              <Route
                path="reviews"
                element={
                  <PermissionRoute permission="reviews">
                    <Reviews />
                  </PermissionRoute>
                }
              />
              <Route
                path="reviews/professional/:id/disputed-reviews"
                element={
                  <PermissionRoute permission="reviews">
                    <DisputedReviews />
                  </PermissionRoute>
                }
              />
              <Route
                path="analytics"
                element={
                  <PermissionRoute permission="analytics">
                    <Analytics />
                  </PermissionRoute>
                }
              />
              <Route
                path="content-management"
                element={
                  <PermissionRoute permission="contentManagement">
                    <ContentManagement />
                  </PermissionRoute>
                }
              />
              <Route
                path="content-management/promotion-message"
                element={
                  <PermissionRoute permission="contentManagement">
                    <PromotionMessage />
                  </PermissionRoute>
                }
              />
              <Route
                path="content-management/main-service"
                element={
                  <PermissionRoute permission="contentManagement">
                    <MainService />
                  </PermissionRoute>
                }
              />
              <Route
                path="content-management/main-service/edit/:serviceId"
                element={
                  <PermissionRoute permission="contentManagement">
                    <MainServiceForm mode="edit" />
                  </PermissionRoute>
                }
              />
              {/*Admin Settings Routes */}
              <Route
                path="settings"
                element={
                  <PermissionRoute permission="settings">
                    <Setting />
                  </PermissionRoute>
                }
              >
                <Route path="general" element={<GeneralSettingLayout />}>
                  <Route index element={<Navigate to="contact-info" replace />} />
                  <Route path="contact-info" element={<ContactInfo />} />
                  <Route path="timezone" element={<Timezone />} />
                </Route>
                <Route path="user-role-and-permissions" element={<UserRoleAndPermissionsLayout />}>
                  <Route index element={<UserRoleAndPermissions />} />
                </Route>
                <Route path="booking-and-service" element={<BookingAndServiceLayout />}>
                  <Route index element={<Navigate to="default-booking-duration" replace />} />
                  <Route path="default-booking-duration" element={<DefaultBookingDuration />} />
                  <Route path="cancellation-rules" element={<CancellationRules />} />
                  <Route path="reschedule-policy" element={<ReschedulePolicy />} />
                </Route>
                <Route path="system-settings" element={<SystemSettingsLayout />}>
                  <Route index element={<Navigate to="platform-version" replace />} />
                  <Route path="platform-version" element={<PlatformVersion />} />
                  <Route path="maintenance-mode" element={<MaintenanceMode />} />
                </Route>
                <Route path="payment-and-subscription" element={<PaymentAndSubscriptionLayout />}>
                  <Route index element={<Navigate to="setup-payment-gateway" replace />} />
                  <Route path="setup-payment-gateway" element={<SetupPaymentGateway />} />
                  <Route path="subscription-plan" element={<SubScriptionPlan />} />
                  <Route path="subscription-plan/edit/:planId" element={<EditPlan />} />
                  <Route path="commission-platform-fee" element={<CommissionPlatformFee />} />
                </Route>

              </Route>
            </Route>
          </Route>

          <Route element={<ProtectedRoute />}>
            <Route path="/" element={<Layout />}>
              <Route index element={<Landing />} />
              <Route path="login" element={<Login />} />
              <Route path="how-it-works" element={<HowItWorks />} />
              <Route path="about-us" element={<AboutUs />} />
              <Route path="pamperpro-banter" element={<Banter />} />
              <Route path="signup" element={<SignUp />} />
              <Route path="forgot-password" element={<ForgotPassword />} />
              <Route path="forgot-password/verify" element={<ForgotPasswordOtp />} />
              <Route path="reset-password" element={<ResetPassword />} />
              <Route path="forgot-password/success" element={<ResetSuccess />} />
              <Route path="privacy-policy" element={<PrivacyPolicy />} />
              <Route path="faqs" element={<Faqs />} />
              <Route path="registeration-verification" element={<RegisterationVerification />} />
              <Route path="upload-front" element={<UploadFront />} />
              <Route path="upload-back" element={<UploadBack />} />
              <Route path="waiting-approval" element={<WaitingApproval />} />
              <Route path="verify-otp/:email" element={<VerifyOtp />} />
            </Route>
          </Route>

          <Route path="*" element={<NotFound />} />
        </Routes>
      </Suspense>
    </Router>
  );
}

export default App;
