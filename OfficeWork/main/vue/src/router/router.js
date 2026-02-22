
import { createRouter, createWebHistory } from 'vue-router';
import store from "../store/index.js";
import SaleComponent from "../components/sale/SaleComponent.vue";
import DashboardComponent from '../components/Dashboard/DashboardComponent.vue'
import ServerDownComponent from "../components/auth/ServerDownComponent.vue"
import HelloWorld from "../components/HelloWorld.vue";
import WorkOrderComponent from "../components/work-order/WorkOrderComponent.vue";
import WorkOrdersComponent from "../components/work-order/WorkOrdersComponent.vue";
import NotFoundComponent from "../components/auth/NotFoundComponent.vue"
import LoginComponent from "../components/auth/LoginComponent.vue"
import RegisterDemoComponent from "../components/auth/RegisterDemoComponent.vue"
import RegisterComponent from "../components/auth/RegisterComponent.vue"
import SettingsComponent from "../components/settings/SettingsComponent.vue";
import CustomersComponent from "../components/customers/CustomersComponent.vue";
import LeadsComponent from "../components/leads/LeadsComponent.vue";
import SearchInventory from "../components/inventory/components/SearchInventory.vue"
import Taxes from "../components/inventory/components/tax/Taxes.vue"
import AddTax from "../components/inventory/components/tax/AddTax.vue"
import Discounts from "../components/inventory/components/discounts/Discounts.vue"
import AddDiscount from "../components/inventory/components/discounts/AddDiscount.vue"
import ImportInventory from "../components/inventory/components/ImportInventory.vue"
import InventoryComponent from "../components/inventory/InventoryComponent.vue"
import AddInventory from '../components/inventory/components/Add Inventory/AddInventory.vue';
import General from '../components/settings/components/General/General.vue';
import Business from '../components/settings/components/Business/Business.vue';
import Location from '../components/settings/components/location/Location.vue';
import Users from '../components/settings/components/Users/Users.vue'
import Discount from '../components/settings/components/Discount/Discount.vue'
import Statuses from '../components/settings/components/Statuses/Statuses.vue'
import TemplatesComponent from '../components/settings/components/./Print/TemplatesComponent.vue'
import NotificationTemplatesComponent from '../components/settings/components/Notification/NotificationsComponent.vue'
import  invoiceComponent from '../components/invoice/InoiceComponent.vue'
import CheckLists from '../components/settings/components/CheckLists/CheckLists.vue'
import Profile from '../components/settings/components/Profile/Profile.vue';
import RolesAndPermissionsComponent from  '../components/settings/components/RolesAndPermissions/RolesAndPermissionsComponent.vue';
import TaxComponent from  '../components/settings/components/Tax/TaxComponent.vue';
import FeedbackComponent from  '../components/feedback/FeedbackComponent.vue';
import CustomerDetailComponent from '../components/customers/CustomerDetailComponent.vue';
import ForgotPassword from '../components/auth/ForgotPassword.vue'
import ResetPassword from '../components/auth/ResetPassword.vue'
import RegisteryComponent from '../components/settings/components/Registery/RegisteryComponent.vue';
import Assets from '../components/inventory/components/Assets/Assets.vue'
import QuotesAndEstimates from '../components/quotes-and-estimates/QuotesAndEstimates.vue';
import NeedToOrders from "../components/inventory/components/NeedToOrders/NeedToOrders.vue";
import SpecialOrders from "../components/inventory/components/SpecialOrders/SpecialOrders.vue";
import PurchaseOrders from "../components/inventory/components/PurchaseOrders/PurchaseOrders.vue";
import TasksComponent from  "../components/Tasks/TasksComponent.vue"
import Registers from "../components/settings/components/Registers/Registers.vue";
import ReportsComponent from "../components/report/ReportsComponent.vue";
import EmployeeHoursReportComponent from "../components/report/employees/EmployeeHoursReportComponent.vue";
import LowStockReportComponent from "../components/report/inventory/LowStockReportComponent.vue";
import TimesheetReportComponent from "../components/report/employees/TimesheetReportComponent.vue";
import CloseRegisterComponent from "../components/registers/CloseRegisterComponent.vue";
import HistoryRegisterComponent from "../components/registers/HistoryRegisterComponent.vue";
import BrandComponent from "../components/inventory/components/Brands/BrandComponent.vue";
import FinanceComponent from "../components/finance/FinanceComponent.vue";
import CreateSaleComponent from "../components/sale/CreateSaleComponent.vue";
import CategoryComponent from "../components/inventory/components/Categories/InventoryCategoriesComponent.vue";
import UserScheduleComponent from "../components/settings/components/UserSchedule/UserScheduleComponent.vue";
import PricingComponent from "../components/pricing/PricingComponent.vue";
import CreatePurchaseOrders from '../components/inventory/components/PurchaseOrders/CreatePurchaseOrder.vue'
import GRNPreview from '../components/inventory/components/PurchaseOrders/GRNPreview.vue'
import Postings from "../components/inventory/components/Postings/Postings.vue";
import VendorComponent from '../components/inventory/components/Vendors/VendorComponent.vue'
import UserDetailComponent from '../components/settings/components/Users/UserDetailComponent.vue'
import UserGeneralComponent from '../components/settings/components/Users/UserGeneralComponent.vue'
import UserPayrollComponent from '../components/settings/components/Users/UserPayrollComponent.vue'
import PayrollAndCommissionsComponent from '../components/settings/components/PayrollAndCommission/PayrollAndCommissionComponent.vue'
import BalanceComponent from "../components/settings/components/Users/UserBalanceComponent.vue";
import CustomerBalanceComponent from "../components/customers/CustomerBalanceComponent.vue";
import CustomerGeneralComponent from "../components/customers/CustomerGeneralComponent.vue";
import CustomerHistoryComponent from "../components/customers/CustomerHistoryComponent.vue";
import UserPermissionsComponent from "../components/settings/components/Users/UserPermissionsComponent.vue";
import VendorDetailComponent from '../components/inventory/components/Vendors/VendorDetailComponent.vue';
import VendorGeneralComponent from '../components/inventory/components/Vendors/VendorGeneralComponent.vue';
import VendorBalanceComponent from '../components/inventory/components/Vendors/VendorBalanceComponent.vue';
import CustomerLeadsComponent from '../components/customers/CustomerLeadsComponent.vue';
import Widget from '../components/settings/components/Widget/Widget.vue';
import FormCustomizationComponent from '../components/settings/components/FormCustomization/FormCustomizationComponent.vue'
import PaymentMethods from '../components/settings/components/PaymentMethods/PaymentMethods.vue'
import IntegrationComponent from "../components/settings/components/Integration/IntegrationComponent.vue";
import BookingComponent from "../components/Booking/BookingComponent.vue";
import ProfileComponent from '../components/settings/components/Profile/ProfileComponent.vue'
import SecurityComponent from '../components/settings/components/Profile/SecurityComponent.vue'
import ProfilePayrollComponent from '../components/settings/components/Profile/PayrollComponent.vue'
import PricingGroupComponent from '../components/settings/components/PricingGroup/PricingGroupComponent.vue';
import RMAComponent from '../components/inventory/components/rma/RMAComponent.vue'
import ReturnsComponent from '../components/inventory/components/Returns/ReturnsComponent.vue'
import BuyBackComponent from '../components/inventory/components/Buy Back/BuyBackComponent.vue';
import ExpiredLink from '../components/auth/ExpiredLink.vue';
import { useGroupPermission } from '../composables/useGroupPermission.js';
import WorkOrderDetailPage from '../components/work-order/WorkOrderDetail/WorkOrderDetailPage.vue';
import WorkOrderCreatePage from '../components/work-order/WorkOrderDetail/WorkOrderCreatePage.vue';
import { before } from 'lodash';
const routes = [
    {
        path: '/',
        redirect: '/dashboard',
        component: () => import('../components/PageComponent.vue'),
        meta: { requiresAuth: true },
        children: [
            { path: '/dashboard', name: 'Dashboard', component: DashboardComponent },
            { path: '/inventory', name: 'Inventory', component: InventoryComponent},
            { path: '/inventory/create', name: 'AddInventory', component: AddInventory, beforeEnter: requirePermission('inventory'), },
            { path: '/inventory/:id', name: 'EditInventory', component: AddInventory, beforeEnter: requirePermission('inventory'), },
            { path: '/inventory/search', name: 'SearchInventory', component: SearchInventory, beforeEnter: requirePermission('inventory'), },
            { path: '/inventory/import', name: 'ImportInventory', component: ImportInventory, beforeEnter: requirePermission('inventory'), },
            { path: '/inventory/taxes', name: 'Taxes', component: Taxes },
            { path: '/inventory/taxes/create', name: 'AddTax', component: AddTax },
            { path: '/inventory/taxes/:id', name: 'EditTax', component: AddTax },
            { path: '/inventory/discounts', name: 'Discounts', component: Discounts },
            { path: '/inventory/vendors', name: 'Vendors', component: VendorComponent, beforeEnter: requirePermission('vendors'), },
            { path: '/inventory/discounts/create', name: 'AddDiscount', component: AddDiscount },
            { path: '/inventory/discounts/:id', name: 'EditDiscount', component: AddDiscount },
            { path: '/inventory/need-to-orders', name: 'NeedToOrders', component: NeedToOrders },
            { path: '/inventory/special-orders', name: 'SpecialOrders', component: SpecialOrders, beforeEnter: requirePermission('special-orders'), },
            { path: '/inventory/purchase-orders', name: 'PurchaseOrders', component: PurchaseOrders, beforeEnter: requirePermission('purchase-orders'), },
            { path: '/inventory/rmas', name: 'RMAs', component: RMAComponent },
            { path: '/inventory/returns', name: 'Returns', component: ReturnsComponent },
            { path: '/inventory/purchase-orders/create', name: 'CreatePurchaseOrder', component: CreatePurchaseOrders, beforeEnter: requirePermission('purchase-orders'), },
            { path: '/inventory/purchase-orders/:id', name: 'EditPurchaseOrder', component: CreatePurchaseOrders, beforeEnter: requirePermission('purchase-orders'), },
            { path: '/inventory/categories', name: 'InventoryCategories', component: CategoryComponent, beforeEnter: requirePermission('inventory-categories'), },
            {
                path: '/finance',
                name: 'finance',
                component: FinanceComponent,
                beforeEnter: (to, from, next) => {
                    if (!to.hash) {
                        next({ path: '/finance', hash: '#overview' });
                    } else {
                        next();
                    }
                },
            },
            { path: '/inventory/brands', name: 'Brands', component: BrandComponent, beforeEnter: requirePermission('inventory-brands'), },
            { path: '/inventory/postings', name: 'Postings', component: Postings },
            { path: '/inventory/buy-back', name: 'BuyBack', component: BuyBackComponent },
            { path: '/feedback', name: 'FeedbackService', component: FeedbackComponent },
            { path: '/inventory/assets', name: 'Assets', component: Assets },
            {
                path: '/settings', name: 'Settings',
                component: SettingsComponent
            },
            {
                path: '/settings/general',
                name: 'GeneralSetting',
                component: General,
                beforeEnter: requirePermission('general'),
            },
            {
                path: '/settings/business',
                name: 'BusinessSetting',
                component: Business
            },
            {
                path: '/settings/location',
                name: 'LocationSetting',
                component: Location
            },
            {
                path: '/settings/pricing-groups',
                name: 'PricingGroupSetting',
                component: PricingGroupComponent
            },
            {
                path: '/settings/discounts',
                name: 'DiscountsSetting',
                component: Discount,
                beforeEnter: requirePermission('discounts'),
            }
            ,{
                path: '/settings/checklists',
                name: 'ChecklistsSetting',
                component: CheckLists,
                beforeEnter: requirePermission('checklists'),
            },{
                path: '/settings/registers',
                name: 'RegistersSetting',
                component: Registers,
                beforeEnter: requirePermission('registers'),
            },
            {
                path: '/settings/statuses',
                name: 'StatusesSetting',
                component: Statuses,
                beforeEnter: requirePermissionWithDefaultHash('statuses', '#Work Order'),
            },
            {
                path: '/settings/form-customization',
                name: 'FormCustomizationSetting',
                component: FormCustomizationComponent
            },
            {
                path: '/settings/employees',
                name: 'UsersSet' + 'ting',
                component: Users,
                beforeEnter: requirePermission('employees'),
            },
            {
                path: '/settings/widgets',
                name: 'WidgetsSetting',
                component: Widget
            },
            {
                path: '/settings/integrations',
                name: 'IntegrationsSetting',
                component: IntegrationComponent
            },
            {
                path: '/settings/prints',
                name: 'PrintsSetting',
                component: TemplatesComponent
            },
            {
                path: '/settings/notifications',
                name: 'NotificationsSetting',
                component: NotificationTemplatesComponent
            },
            {
                path: '/settings/employees/:id',
                name: 'EmployeeDetail',
                component: UserDetailComponent,
                beforeEnter: requirePermission('employees'),
                children: [
                    { path: 'general', name: 'UserGeneral', component: UserGeneralComponent },
                    { path: 'balance', name: 'UserBalance', component: BalanceComponent },
                    { path: 'payroll', name: 'UserPayroll', component: UserPayrollComponent },
                    { path: 'permissions', name: 'UserPermissions', component: UserPermissionsComponent }
                ]
            },{
                path: '/settings/profile',
                name: 'ProfileComponent',
                component: ProfileComponent,
                children: [
                    { path: 'general', name: 'Profile', component: Profile },
                    { path: 'security', name: 'ProfileSecurity', component: SecurityComponent },
                    { path: 'payroll', name: 'ProfilePayrolls', component: ProfilePayrollComponent },

                ]
            },
            {
                path: '/settings/payroll-and-commission-rules',
                name: 'PayrollAndCommissionsSetting',
                component: PayrollAndCommissionsComponent,
                beforeEnter: requirePermissionWithDefaultHash('payroll-and-commissions', '#payroll'),
            },
            {
                path: '/settings/roles-and-permissions',
                name: 'RolesAndPermissionsSetting',
                component: RolesAndPermissionsComponent,
                beforeEnter: requirePermission('roles-permissions'),
            },
            {
                path: '/settings/taxes',
                name: 'TaxSetting',
                component: TaxComponent,
                beforeEnter: requirePermission('taxes'),
            },
            {
                path: '/settings/employee-schedule',
                name: 'UserScheduleSetting',
                component: UserScheduleComponent,
                beforeEnter: requirePermission('employee-schedules'),
            },
            { path: '/settings/resource-catalog', name: 'ResourceCatalog', component: RegisteryComponent, beforeEnter: requirePermission('resource-catalog'), },
            {
                path: '/settings/payment-methods',
                name: 'PaymentMethods',
                component: PaymentMethods,

            },
            {
                path: '/reports',
                name: 'Reports',
                component: ReportsComponent,
                beforeEnter: requirePermissionWithDefaultHash('reports', '#Totals'),
            },
            { path: '/reports/clocked-entries', name: 'ClockedEntriesReport', component: TimesheetReportComponent },
            { path: '/reports/employee-hours', name: 'EmployeeHoursReport', component: EmployeeHoursReportComponent },
            { path: '/reports/low-stock-and-orders', name: 'LowStockReport', component: LowStockReportComponent },

            { path: '/sale', name: 'Sale', component: SaleComponent,    beforeEnter: requirePermission('sales'),   },
            { path: '/sale/:id', name: 'EditSale', component: CreateSaleComponent, beforeEnter: requirePermission('sales'),   },
            { path: '/sale/create', name: 'CreateSale', component: CreateSaleComponent, beforeEnter: requirePermission('sales'),   },
            { path: '/tasks', name: 'Tasks', component: TasksComponent, beforeEnter: requirePermission('tasks'),   },
            { path: '/bookings', name: 'Booking', component: BookingComponent },
            { path: '/work-orders', name: 'WorkOrders', component: WorkOrdersComponent, beforeEnter: requirePermission('work-orders'), },
            { path: '/work-orders/create', name: 'WorkOrderCreate', component: WorkOrderDetailPage, beforeEnter: requirePermission('work-orders') },
            { path: '/work-orders/:id', name: 'WorkOrderDetails', component: WorkOrderDetailPage, beforeEnter: requirePermission('work-orders') },
            { path: '/estimates/create', name: 'EstimateCreate', component: WorkOrderDetailPage, beforeEnter: requirePermission('work-orders') },
            { path: '/estimates/:id', name: 'EstimateDetails', component: WorkOrderDetailPage, beforeEnter: requirePermission('work-orders') },
            { path: '/leads', name: 'Leads', component: LeadsComponent, beforeEnter: requirePermission('leads') },
            { path: '/clients', name: 'Customers', component: CustomersComponent, beforeEnter: requirePermission('customers') },
            { path: '/clients/:id',
                name: 'CustomerDetails',
                component: CustomerDetailComponent,
                children: [
                    { path: 'general', name: 'CustomerGeneral', component: CustomerGeneralComponent },
                    { path: 'balance', name: 'CustomerBalance', component: CustomerBalanceComponent },
                    { path: 'customer-leads', name: 'CustomerLeads', component: CustomerLeadsComponent },
                    { path: 'history', name: 'CustomerHistory', component: CustomerHistoryComponent }
                ]
            },
            { path: '/inventory/vendors/:id',
                name: 'VendorDetails',
                component: VendorDetailComponent,
                children: [
                    { path: 'general', name: 'VendorGeneral', component: VendorGeneralComponent },
                    { path: 'balance', name: 'VendorBalance', component: VendorBalanceComponent },
                ]
            },
            { path: '/invoices', name: 'Invoice', component: invoiceComponent },
            { path: '/register', name: 'Register', component: RegisterComponent },
            { path: '/register/close/:id', name: 'CloseRegister', component: CloseRegisterComponent },
            { path: '/register/history/:id', name: 'RegisterHistory', component: HistoryRegisterComponent },

            { path: '/pricing', name: 'Pricing', component: PricingComponent },
        ]
    },
    { path: '/quote/:id', name: 'QuotesAndEstimates', component: QuotesAndEstimates },
    { path: '/grn/:id', name: 'GRNPreview', component: GRNPreview },
    { path: '/test', name: 'Test', component: HelloWorld },
    { path: '/login', name: 'Login', component: LoginComponent },
    { path: '/demo', name: 'RegisterDemo', component: RegisterDemoComponent },
    { path: '/reset-password', name: 'ResetPassword', component: ResetPassword },
    { path: '/forgot-password', name: 'ForgotPassword', component: ForgotPassword },
    { path: '/expired-link', name: 'ExpiredLink', component: ExpiredLink },
    { path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFoundComponent },
    {
        path: '/service-down',
        name: 'ServiceDown',
        component: ServerDownComponent,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(async (to, from, next) => {

    const refresh_token = store.state.user.refresh_token;
    const refresh_token_expire = store.state.user.refresh_token_expires_at;

    if (to.meta.requiresAuth) {
        if (refresh_token && !isTokenExpired(refresh_token_expire) ) {
            next();
        } else {
            console.log("Token expired or missing. Redirecting to login.");
            store.dispatch('auth/removeTokens').then(()=>{
                next({ name: 'Login' });
            });
        }
    } else if (to.name === 'Login' || to.name === 'Register') {
        if (refresh_token && !isTokenExpired(refresh_token_expire)) {
            next({ name: 'Dashboard' });
        } else {
            next();
        }
    } else {
        next();
    }
});
function isTokenExpired(expiry) {
    const currentTime = new Date().getTime();
    const expiryTime = new Date(expiry).getTime();
    return currentTime > expiryTime;
}

function requirePermission(group) {
    return async (to, from, next) => {
        const allowed = await useGroupPermission(group)
        if (!allowed) {
            return next({ name: 'NotFound' })
        }

        next()
    }
}
function requirePermissionWithDefaultHash(group, defaultHash) {
    const baseGuard = requirePermission(group);

    return async (to, from, next) => {
        await baseGuard(to, from, (result) => {
            if (result !== undefined) {
                return next(result);
            }

            if (!to.hash && defaultHash) {
                return next({ path: to.path, hash: defaultHash });
            }

            next();
        });
    };
}
export default router;

