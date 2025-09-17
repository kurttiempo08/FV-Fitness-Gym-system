export default [
    {
        path: "/home",
        component: require("./components/home/HomeComponent.vue").default
    },
    {
        path: "/appointment",
        component: require("./components/appointment/AppointmentComponent.vue").default
    },

    {
        path: "/show-appointments",
        component: require("./components/instructor/InstructorAppointmentsComponent.vue").default
    },

    {
        path: "/user-listing",
        component: require("./components/admin/UserlistComponent.vue").default
    },

    {
        path: "/package-listing",
        component: require("./components/admin/PackageComponent.vue").default
    },

    {
        path: "/membership",
        component: require("./components/membership/MembershipComponent.vue").default
    },

    {
        path: "/membership-setting",
        component: require("./components/admin/MembershipFeeComponent.vue").default
    },

    {
        path: "/membership-verification",
        component: require("./components/admin/MembershipVerificationComponent.vue").default
    },

    {
        path: "/appointment-verification",
        component: require("./components/admin/AppointmentVerificationComponent.vue").default
    },

    {
        path: "/appointments-booked",
        component: require("./components/appointment/BookedComponent.vue").default
    },

    {
        path: "/for-payment",
        component: require("./components/instructor/ForPaymentComponent.vue").default
    },

    {
        path: "/sales-commission-report",
        component: require("./components/instructor/SalesAndCommissionComponent.vue").default
    },

    {
        path: "/settings",
        component: require("./components/setting/settingsComponent.vue").default
    },

    {
        path: "/client_profile",
        component: require("./components/clientprofile/clientprof.vue").default
    },
    
    
];
