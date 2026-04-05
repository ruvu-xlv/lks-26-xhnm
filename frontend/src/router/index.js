import { createRouter, createWebHistory } from "vue-router";

// layouts
import BaseLayout from "../layouts/BaseLayout.vue";
import AuthLayout from "../layouts/AuthLayout.vue";

// pages
import Home from "../views/Home.vue";
import About from "../views/About.vue";
import Login from "../views/Login.vue";
// import Register from "../views/Register.vue";

import Umkm from "../views/umkm/Index.vue";
import UmkmAdd from "../views/umkm/Add.vue";
import UmkmUpdate from "../views/umkm/Update.vue";
import UmkmShow from "../views/umkm/Show.vue";

import Loan from "../views/loan/Index.vue";
import LoanAdd from "../views/loan/Add.vue";
import LoanUpdate from "../views/loan/Update.vue";
import LoanShow from "../views/loan/Show.vue";

import Payment from "../views/payment/Index.vue";

const routes = [
    {
        path: "/",
        component: BaseLayout,
        children: [
            {
                path: "",
                name: "home",
                component: Home,
            },
            {
                path: "about",
                name: "about",
                component: About,
            },
            {
                path: "umkm",
                name: "umkm",
                component: Umkm,
                meta: { requiresAuth: true },
            },
            {
                path: "umkm/add",
                name: "umkm-add",
                component: UmkmAdd,
                meta: { requiresAuth: true },
            },
            {
                path: "umkm/update/:id",
                name: "umkm-update",
                component: UmkmUpdate,
                meta: { requiresAuth: true },
            },
            {
                path: "umkm/show/:id",
                name: "umkm-show",
                component: UmkmShow,
                meta: { requiresAuth: true },
            },
            {
                path: "loan",
                name: "loan",
                component: Loan,
                meta: { requiresAuth: true },
            },
            {
                path: "loan/add",
                name: "loan-add",
                component: LoanAdd,
                meta: { requiresAuth: true },
            },
            {
                path: "loan/update/:id",
                name: "loan-update",
                component: LoanUpdate,
                meta: { requiresAuth: true },
            },
            {
                path: "loan/show/:id",
                name: "loan-show",
                component: LoanShow,
                meta: { requiresAuth: true },
            },
            {
                path: "payment",
                name: "payment",
                component: Payment,
                meta: { requiresAuth: true },
            },
        ],
    },
    {
        path: "/auth",
        component: AuthLayout,
        children: [
            {
                path: "sign-in",
                name: "login",
                component: Login,
                meta: { requiresGuest: true },
            },
            // { path: "register", name: "register", component: Register },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation Guard - Global Guard
router.beforeEach((to, from, next) => {
    // Ambil token dari localStorage
    const token = localStorage.getItem("token");
    const isAuthenticated = !!token; // true jika token ada, false jika tidak

    // Cek apakah route memerlukan autentikasi
    if (to.meta.requiresAuth && !isAuthenticated) {
        // Jika belum login, redirect ke halaman login
        next({ name: "login", query: { redirect: to.fullPath } });
    }
    // Cek apakah route untuk guest (hanya bisa diakses jika belum login)
    else if (to.meta.requiresGuest && isAuthenticated) {
        // Jika sudah login, redirect ke home
        next({ name: "home" });
    } else {
        // Lanjutkan navigasi
        next();
    }
});

export default router;
