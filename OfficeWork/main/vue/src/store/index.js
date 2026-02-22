import  {createStore} from "vuex";
import axiosClient from "../axios.js";
import app from "./modules/app.js"
import inventory from "./modules/inventory.js";
import sale from "./modules/sale.js";
import customer from "./modules/customer.js";
import discount from "./modules/discount.js";
import tax from "./modules/tax.js";
import notification from "./modules/notification.js";
import navigation from "./modules/navigation.js";
import getters from "./getters.js";
import workorder from "./modules/workorder.js";
import employee from "./modules/employee.js";
import pricingGroup from "./modules/pricingGroup.js";
import checklist from "./modules/checklist.js";
import timeline from "./modules/timeline.js";
import auth from "./modules/auth.js";
import invoice from "./modules/invoice.js";
import category from "./modules/category.js";
import brand from "./modules/brand.js";
import vendor from "./modules/vendor.js";
import quote from "./modules/quote.js";
import settings from "./modules/settings.js";
import locations from "./modules/locations.js";
import status from "./modules/status.js";
import statusGroup from "./modules/statusGroup.js";
import checklists from './modules/checklists.js'
import lead from "./modules/lead.js";
import role from "./modules/role.js";
import users from "./modules/users.js";
import payment from "./modules/payment.js";
import pricing from "./modules/pricing.js";
import Profile from "./modules/Profile.js";
import registery from "./modules/registery.js";
import transactionRegister from "./modules/transactionRegister.js";
import issues from "./modules/issues.js";
import accesssories from "./modules/accesssories.js";
import assets from './modules/assets.js'
import reports from "./modules/reports.js";
import dashboard from "./modules/dashboard.js";
import feedback from "./modules/feedback.js";
import task from './modules/task.js'
import asset_locations from "./modules/asset_locations.js";
import userSchedule from "./modules/userSchedule.js";
import events from "./modules/events.js";
import purchaseOrder from "./modules/purchaseOrder.js"
import posting from "./modules/posting.js"
import print from "./modules/print.js"
import expense from "./modules/expense.js";
import transactionsledger from "./modules/transactionsledger.js"
import baseSalary from "./modules/baseSalary.js";
import commission from "./modules/commission.js"
import balance from "./modules/balance.js";
import table from "./modules/table.js";
import widget from "./modules/widget.js";
import permissions from "./modules/permissions.js";
import paymentMethods from "./modules/paymentMethods.js";
import income from  "./modules/income.js"
import formCustomization from "./modules/formCustomization.js";
import sms from "./modules/sms.js";
import booking from "./modules/booking.js"
import payroll from "./modules/payroll.js";
import rma from "./modules/rma.js";
import refund from "./modules/refund.js";
import printDocument from "./modules/printDocument.js";
import packageFeatures from "./modules/packageFeatures.js";
import refurbish from "./modules/refurbish.js";
import notification_template from "./modules/notification_template.js";
import buyback from "./modules/buyback.js";
import workOrderDetail from "./modules/workOrderDetail.js";
import orderType from "./modules/orderType.js";
import fault_item from "./modules/fault_item.js";
import estimate from "./modules/estimate.js";
const store = createStore({
    state: {
        business : localStorage.getItem("BUSINESS"),
        branch : localStorage.getItem("BRANCH"),
        register : localStorage.getItem("REGISTER"),
        user: {
            data: null,
            token: localStorage.getItem("TOKEN"),
            refresh_token: localStorage.getItem("REFRESH_TOKEN"),
            token_expires_at: localStorage.getItem("TOKEN_EXPIRES_AT"),
            refresh_token_expires_at: localStorage.getItem("REFRESH_TOKEN_EXPIRES_AT"),
        },
        customers: {
            loading: false,
            data: [],
        },
        appLock: localStorage.getItem("APP_LOCK"),
    },
    getters: getters,
    actions: {
        getApp({commit}) {
            return axiosClient.get('/app')
                .then( res => {
                    commit('setApp', res.data)
                    return res;
                }).catch( error => {
                    throw error;
                });
        },

        getPostApp({commit}) {
            return axiosClient.get('/app-post-flight')
                .then( res => {
                    commit('setPostApp', res.data)
                    return res;
                }).catch( error => {
                    throw error;
                });
        },
        updateUser({commit}, data) {
            commit('updateUser', data)
        }
    },
    mutations: {
        setApp: (state, data) => {
          state.user.data = data.user;
          state.app.business = data.business;
          state.app.current_branch = data.current_branch;
          state.app.business_setting = data.business_setting;
          state.app.register = data.register;
          state.app.appLock = data?.is_locked;
          localStorage.setItem("APP_LOCK", data?.is_locked);
          store.dispatch('widget/setBookingScript', data.business?.application_key);
          store.dispatch('permissions/setPermissions', data.user?.role?.permissions);
        },

        setPostApp: (state, data) => {
          state.app.business_branches = data.business_branches;
          state.app.timezones = data.timezones;
          state.app.roles = data.roles;
          state.tax.data = data.taxes;
          state.app.permissions = data.permissions;
          state.app.subscription = data.subscription;
          state.app.access = data.access;
          state.app.paymentMethods = data.payment_methods;
          store.dispatch('packageFeatures/setPackageFeatures', data.features)
        },
        updateUser: (state, data) => {
            state.user.data = data;
        }
    },
    modules: {
        auth,
        app,
        brand,
        category,
        notification,
        navigation,
        inventory,
        sale,
        customer,
        lead,
        discount,
        dashboard,
        tax,
        invoice,
        quote,
        estimate,
        workorder,
        employee,
        settings,
        locations,
        sms,
        status,
        statusGroup,
        checklist,
        vendor,
        timeline,
        checklists,
        role,
        users,
        payment,
        paymentMethods,
        pricing,
        transactionRegister,
        Profile,
        registery,
        accesssories,
        asset_locations,
        issues,
        assets,
        reports,
        feedback,
        task,
        userSchedule,
        events,
        purchaseOrder,
        posting,
        print,
        permissions,
        payroll,
        expense,
        balance,
        transactionsledger,
        baseSalary,
        commission,
        table,
        widget,
        income,
        formCustomization,
        booking,
        pricingGroup,
        rma,
        refund,
        packageFeatures,
        printDocument,
        refurbish,
        notification_template,
        buyback,
        workOrderDetail,
        orderType,
        fault_item
    }
});

export default store;
