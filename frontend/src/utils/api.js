import axios from "axios"

const api = axios.create({
    baseURL: "http://finance-api-13.local/api",
});

// optional: attach token otomatis
api.interceptors.request.use((config) => {
    const token = localStorage.getItem("token")
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config;
});

export default api;
