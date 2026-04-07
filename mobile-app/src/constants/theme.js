export const COLORS = {
    // Brand Colors
    primary: '#D32F2F', // Deep Red
    primaryDark: '#B71C1C',
    primaryLight: '#FFCDD2',

    secondary: '#FFC107', // Golden Yellow
    secondaryDark: '#FFA000',
    secondaryLight: '#FFECB3',

    // Backgrounds
    background: '#FAFAFA', // Soft off-white
    surface: '#FFFFFF', // Pure white
    surfaceDark: '#F5F5F5',

    // Text (Professional hierarchy)
    textPrimary: '#212121', // Headlines & important text
    textSecondary: '#757575', // Meta information
    textBody: '#424242', // Body text
    textTertiary: '#9E9E9E',
    white: '#FFFFFF',

    // Status
    error: '#D32F2F',
    success: '#388E3C',
    warning: '#FBC02D',
    info: '#1976D2',

    // Common
    transparent: 'transparent',
    overlay: 'rgba(0,0,0,0.5)',
    border: '#F0F0F0', // Subtle border
    borderDark: '#E0E0E0',
};

// 8px Spacing System (Professional & Consistent)
export const SIZES = {
    // Base spacing unit (8px)
    base: 8,
    spacing_xs: 4,  // 0.5x
    spacing_sm: 8,  // 1x
    spacing_md: 16, // 2x (normal gap)
    spacing_lg: 24, // 3x (section gap)
    spacing_xl: 32, // 4x
    spacing_xxl: 40, // 5x

    // Border Radius (Softer, more modern)
    radius: 12,
    radius_sm: 8,
    radius_md: 12,
    radius_lg: 16,
    radius_xl: 20,
    radius_pill: 999,

    // Padding shortcuts
    padding: 16,
    padding_sm: 8,
    padding_md: 16,
    padding_lg: 24,

    // Font Sizes (Refined for readability)
    h1: 20, // Card headlines
    h2: 18,
    h3: 16,
    h4: 14,
    body1: 15, // Description
    body2: 14,
    body3: 13, // Meta text
    body4: 11, // Category tag
    caption: 12,

    // App Dimensions
    containerWidth: 760, // Max content width
    headerHeight: 64,
};

export const FONTS = {
    // Headlines (Strong and clear)
    h1: { fontFamily: 'Poppins-SemiBold', fontSize: SIZES.h1, lineHeight: 28, fontWeight: '600' },
    h2: { fontFamily: 'Poppins-SemiBold', fontSize: SIZES.h2, lineHeight: 26, fontWeight: '600' },
    h3: { fontFamily: 'Poppins-SemiBold', fontSize: SIZES.h3, lineHeight: 24, fontWeight: '600' },
    h4: { fontFamily: 'Poppins-Medium', fontSize: SIZES.h4, lineHeight: 22, fontWeight: '500' },

    // Body text (Readable and calm)
    body1: { fontFamily: 'Inter-Regular', fontSize: SIZES.body1, lineHeight: 24 }, // 1.6 ratio
    body2: { fontFamily: 'Inter-Regular', fontSize: SIZES.body2, lineHeight: 22 },
    body3: { fontFamily: 'Inter-Regular', fontSize: SIZES.body3, lineHeight: 20 },

    // Small text (Meta, captions)
    meta: { fontFamily: 'Inter-Regular', fontSize: SIZES.body3, lineHeight: 18 },
    caption: { fontFamily: 'Inter-Medium', fontSize: SIZES.caption, lineHeight: 16, fontWeight: '500' },

    // Category tag (Tight and premium)
    tag: {
        fontFamily: 'Inter-SemiBold',
        fontSize: SIZES.body4,
        lineHeight: 16,
        fontWeight: '600',
        letterSpacing: 0.5
    },

    // Kannada specific
    kannadaTitle: { fontFamily: 'NotoSansKannada-Bold', fontSize: SIZES.h2, lineHeight: 28 },
    kannadaBody: { fontFamily: 'NotoSansKannada-Regular', fontSize: SIZES.body1, lineHeight: 24 },
};

// Professional shadows (Soft and subtle)
export const SHADOWS = {
    none: {
        shadowColor: 'transparent',
        shadowOffset: { width: 0, height: 0 },
        shadowOpacity: 0,
        shadowRadius: 0,
        elevation: 0,
    },
    card: {
        // Professional card shadow: 0 4px 16px rgba(0,0,0,0.06)
        shadowColor: '#000000',
        shadowOffset: { width: 0, height: 4 },
        shadowOpacity: 0.06,
        shadowRadius: 16,
        elevation: 3,
    },
    light: {
        shadowColor: '#000000',
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.04,
        shadowRadius: 8,
        elevation: 2,
    },
    medium: {
        shadowColor: '#000000',
        shadowOffset: { width: 0, height: 4 },
        shadowOpacity: 0.08,
        shadowRadius: 12,
        elevation: 4,
    },
    header: {
        shadowColor: '#000000',
        shadowOffset: { width: 0, height: 1 },
        shadowOpacity: 0.05,
        shadowRadius: 4,
        elevation: 2,
    },
};

const appTheme = { COLORS, SIZES, FONTS, SHADOWS };

export default appTheme;
