import AsyncStorage from '@react-native-async-storage/async-storage';

const KEYS = {
    BROWSER_TOKEN: 'vkn_browser_token',
    AUTH_TOKEN: 'vkn_auth_token',
    USER_INFO: 'vkn_user_info',
    SELECTED_CATEGORIES: 'vkn_selected_categories',
    THEME_MODE: 'vkn_theme_mode',
    LAST_APP_OPEN: 'vkn_last_app_open',
    VIEWED_ARTICLES: 'vkn_viewed_articles', // Locally cached viewed article IDs
    SAVED_ARTICLES: 'vkn_saved_articles', // Bookmarked articles
    CACHED_FEED: 'vkn_cached_feed', // Fallback cache for HomeScreen
};

export const StorageService = {
    // Browser Token (Guest)
    getBrowserToken: async () => {
        try {
            return await AsyncStorage.getItem(KEYS.BROWSER_TOKEN);
        } catch (e) {
            console.error('Error getting browser token', e);
            return null;
        }
    },

    setBrowserToken: async (token) => {
        try {
            await AsyncStorage.setItem(KEYS.BROWSER_TOKEN, token);
        } catch (e) {
            console.error('Error setting browser token', e);
        }
    },

    // Auth Token (Registered)
    getAuthToken: async () => {
        try {
            return await AsyncStorage.getItem(KEYS.AUTH_TOKEN);
        } catch (e) {
            console.error('Error getting auth token', e);
            return null;
        }
    },

    setAuthToken: async (token) => {
        try {
            await AsyncStorage.setItem(KEYS.AUTH_TOKEN, token);
        } catch (e) {
            console.error('Error setting auth token', e);
        }
    },

    // User Info
    getUserInfo: async () => {
        try {
            const jsonValue = await AsyncStorage.getItem(KEYS.USER_INFO);
            return jsonValue != null ? JSON.parse(jsonValue) : null;
        } catch (e) {
            console.error('Error getting user info', e);
            return null;
        }
    },

    setUserInfo: async (userInfo) => {
        try {
            const jsonValue = JSON.stringify(userInfo);
            await AsyncStorage.setItem(KEYS.USER_INFO, jsonValue);
        } catch (e) {
            console.error('Error setting user info', e);
        }
    },

    // Categories
    getSelectedCategories: async () => {
        try {
            const jsonValue = await AsyncStorage.getItem(KEYS.SELECTED_CATEGORIES);
            return jsonValue != null ? JSON.parse(jsonValue) : [];
        } catch (e) {
            console.error('Error getting categories', e);
            return [];
        }
    },

    setSelectedCategories: async (categories) => {
        try {
            const jsonValue = JSON.stringify(categories);
            await AsyncStorage.setItem(KEYS.SELECTED_CATEGORIES, jsonValue);
        } catch (e) {
            console.error('Error setting categories', e);
        }
    },

    // Clear All (Logout)
    clearAuth: async () => {
        try {
            await AsyncStorage.multiRemove([KEYS.AUTH_TOKEN, KEYS.USER_INFO]);
            // Note: We keep BROWSER_TOKEN to fallback to guest mode
        } catch (e) {
            console.error('Error clearing auth', e);
        }
    },

    // --- View Deduplication ---

    // Returns a Set of article IDs already viewed by this user
    getViewedArticles: async () => {
        try {
            const jsonValue = await AsyncStorage.getItem(KEYS.VIEWED_ARTICLES);
            return jsonValue != null ? new Set(JSON.parse(jsonValue)) : new Set();
        } catch (e) {
            console.error('Error getting viewed articles', e);
            return new Set();
        }
    },

    // Returns true if this article has already been viewed
    hasViewedArticle: async (articleId) => {
        try {
            const viewed = await AsyncStorage.getItem(KEYS.VIEWED_ARTICLES);
            if (!viewed) return false;
            const ids = JSON.parse(viewed);
            return ids.includes(String(articleId));
        } catch (e) {
            return false;
        }
    },

    // Marks an article as viewed locally (persisted across sessions)
    markArticleViewed: async (articleId) => {
        try {
            const viewed = await AsyncStorage.getItem(KEYS.VIEWED_ARTICLES);
            const ids = viewed ? JSON.parse(viewed) : [];
            const strId = String(articleId);
            if (!ids.includes(strId)) {
                ids.push(strId);
                await AsyncStorage.setItem(KEYS.VIEWED_ARTICLES, JSON.stringify(ids));
            }
        } catch (e) {
            console.error('Error marking article viewed', e);
        }
    },

    // --- Bookmark Service ---
    getSavedArticles: async () => {
        try {
            const jsonValue = await AsyncStorage.getItem(KEYS.SAVED_ARTICLES);
            return jsonValue != null ? JSON.parse(jsonValue) : [];
        } catch (e) {
            console.error('Error getting saved articles', e);
            return [];
        }
    },
    isArticleSaved: async (articleId) => {
        try {
            const saved = await StorageService.getSavedArticles();
            return saved.some(a => String(a.id) === String(articleId));
        } catch (e) {
            return false;
        }
    },
    toggleSavedArticle: async (article) => {
        try {
            let saved = await StorageService.getSavedArticles();
            const exists = saved.some(a => String(a.id) === String(article.id));
            if (exists) {
                saved = saved.filter(a => String(a.id) !== String(article.id));
            } else {
                saved.push(article);
            }
            await AsyncStorage.setItem(KEYS.SAVED_ARTICLES, JSON.stringify(saved));
            return !exists;
        } catch (e) {
            console.error('Error toggling saved article', e);
            return false;
        }
    },

    // --- Feed Caching ---
    setCachedFeed: async (feedData) => {
        try {
            await AsyncStorage.setItem(KEYS.CACHED_FEED, JSON.stringify(feedData));
        } catch (e) {
            console.error('Error setting cached feed', e);
        }
    },
    getCachedFeed: async () => {
        try {
            const jsonValue = await AsyncStorage.getItem(KEYS.CACHED_FEED);
            return jsonValue != null ? JSON.parse(jsonValue) : [];
        } catch (e) {
            console.error('Error getting cached feed', e);
            return [];
        }
    },

    KEYS // Export keys for direct access if needed
};
