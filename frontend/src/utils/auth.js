import api from "./api";
import { ref, computed } from "vue";

export const login = (data) => {
    return api.post("v1/login", data);
};

export function useAuth() {
    const token = ref(localStorage.getItem("token"));
    const user = ref(JSON.parse(localStorage.getItem("user") || "null"));

    const isAuthenticated = computed(() => !!token.value);

    const getUser = () => user.value;

    const getRole = () => user.value?.role?.slug || null;

    const hasRole = (roleSlug) => {
        return user.value?.role?.slug === roleSlug;
    };

    const logout = () => {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        token.value = null;
        user.value = null;
    };

    return {
        token,
        user,
        isAuthenticated,
        getUser,
        getRole,
        hasRole,
        logout,
    };
}

export function logout() {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
}
