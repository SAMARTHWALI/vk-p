/**
 * Normalizes image URLs for cross-platform compatibility
 * Note: Images are stored in /vishwakannadanaadi/ folder (old CMS location)
 * The database already has correct paths, we just prepend the base URL
 */

// Base URL for media — must match the running PHP server port
const MEDIA_BASE_URL = (typeof window !== 'undefined' && window.document)
    ? 'http://localhost/vk/vishwakannadanaadi/'
    : 'http://10.0.2.2/vk/vishwakannadanaadi/';

/**
 * Generate a local SVG data URI placeholder (no external service needed)
 */
const makePlaceholderSvg = (label = 'No Image', bgColor = '#C62828', textColor = '#FFFFFF') => {
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">
  <rect width="800" height="450" fill="${bgColor}"/>
  <text x="400" y="200" font-family="sans-serif" font-size="36" font-weight="bold" fill="${textColor}" text-anchor="middle" dominant-baseline="middle">${label}</text>
  <text x="400" y="260" font-family="sans-serif" font-size="22" fill="${textColor}" opacity="0.7" text-anchor="middle">Vishva Kannada Naadi</text>
</svg>`;
    return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;
};

export const getImageUrl = (imagePath) => {
    if (!imagePath || imagePath.includes('placeholder')) {
        return makePlaceholderSvg('No Image');
    }

    // Already absolute URL
    if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
        return imagePath;
    }

    // Sanitize path (strip leading slash if present to avoid double-slash)
    const sanitizedPath = imagePath.startsWith('/') ? imagePath.substring(1) : imagePath;

    // Check if the path already includes the target project folder
    if (sanitizedPath.includes('vishwakannadanaadi/')) {
        // Just prepend the hostname/base
        return `http://localhost/vk/${sanitizedPath}`;
    }

    // Standard CMS relative path from DB
    return `http://localhost/vk/vishwakannadanaadi/${sanitizedPath}`;
};

/**
 * Get a category-coloured local SVG placeholder (no external service needed)
 */
export const getRandomImage = (category) => {
    const palette = {
        'Politics':      ['#B71C1C', '#FFFFFF'],
        'Sports':        ['#0D47A1', '#FFFFFF'],
        'Entertainment': ['#880E4F', '#FFFFFF'],
        'Technology':    ['#004D40', '#FFFFFF'],
        'Business':      ['#E65100', '#FFFFFF'],
        'Culture':       ['#4A148C', '#FFFFFF'],
        'Health':        ['#1B5E20', '#FFFFFF'],
        'India':         ['#F57F17', '#FFFFFF'],
        'Karnataka':     ['#BF360C', '#FFFFFF'],
        'default':       ['#C62828', '#FFFFFF'],
    };

    const [bg, fg] = palette[category] || palette['default'];
    return makePlaceholderSvg(category || 'News', bg, fg);
};
