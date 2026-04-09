export const API_CONFIG = {
  // Base URL for API
  BASE_URL: (typeof window !== 'undefined' && window.document)
    ? 'http://localhost/vk/vishwakannadanaadi-public/api'
    : 'http://10.0.2.2/vk/vishwakannadanaadi-public/api',

  // Base URL for Images (Root of the project)
  BASE_IMAGE_URL: (typeof window !== 'undefined' && window.document)
    ? 'http://localhost/vk/vishwakannadanaadi-public'
    : 'http://10.0.2.2/vk/vishwakannadanaadi-public',

  ENDPOINTS: {
    GUEST_REGISTER: '/guest/register-token.php',
    SAVE_CATEGORIES: '/guest/save-categories.php',
    GET_CATEGORIES: '/guest/get-categories.php',
    USER_REGISTER: '/user/register.php',
    USER_LOGIN: '/user/login.php',
    CATEGORIES_LIST: '/categories/list.php',
    FEED: '/articles/feed.php',
    ARTICLE_DETAIL: '/articles/detail.php',
    ARTICLE_VIEW: '/articles/view.php',
    ARTICLE_LIKE: '/articles/like.php',
    LOG_ACTIVITY: '/logging/track.php',
  },

  TIMEOUT: 10000,
};
