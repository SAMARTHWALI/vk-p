import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from './storage';
import { Platform } from 'react-native';

// Create axios instance
const api = axios.create({
    baseURL: API_CONFIG.BASE_URL,
    timeout: API_CONFIG.TIMEOUT,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor to add tokens
api.interceptors.request.use(
    async (config) => {
        // Add Auth token if available
        const authToken = await StorageService.getAuthToken();
        if (authToken) {
            config.headers.Authorization = `Bearer ${authToken}`;
        }

        // Add default device info
        // In a real app, use react-native-device-info
        if (config.method === 'post') {
            config.data = {
                ...config.data,
                platform: Platform.OS === 'web' ? 'web' : 'app', // API accepts 'app' or 'web'
                device_type: Platform.OS, // Store actual OS in device_type
                // Optional: os_version
            };
        }

        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export const TrackingService = {
    // Log any user action
    trackAction: async (actionType, additionalData = {}) => {
        try {
            const browserToken = await StorageService.getBrowserToken();
            // If no browser token and no auth token, we can't track properly yet
            // But passing null is handled by backend validation usually

            const payload = {
                action_type: actionType,
                browser_token: browserToken,
                ...additionalData
            };

            await api.post(API_CONFIG.ENDPOINTS.LOG_ACTIVITY, payload);
        } catch (error) {
            // Fail silently for tracking errors to not disrupt user experience
            console.log('Tracking error:', error.message);
        }
    },

    // Specific helpers
    logAppOpen: () => TrackingService.trackAction('app_open'),

    logArticleView: (articleId) => TrackingService.trackAction('article_view', { article_id: articleId }),

    logCategorySelect: (categoryId) => TrackingService.trackAction('category_select', { category_id: categoryId }),
};

export default api;
