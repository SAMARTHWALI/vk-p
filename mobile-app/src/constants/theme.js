export const COLORS = {
    // Brand Colors (Fox New York Inspired)
    primary: '#E21F26', // Bold News Red
    primaryDark: '#B70F22',
    primaryLight: '#FFEDF0',

    secondary: '#1A1A1A', // Jet Black
    secondaryDark: '#000000',
    secondaryLight: '#F5F5F5',

    // Backgrounds
    background: '#FFFFFF', // Pure White Editorial
    surface: '#FFFFFF',
    surfaceDark: '#F9F9F9',

    // Text (Classic Newspaper Hierarchy)
    textPrimary: '#000000', // Absolute Black for Headlines
    textSecondary: '#555555', // Sub-headlines / Excerpts
    textBody: '#333333', // Reading text
    textTertiary: '#888888', // Meta info
    white: '#FFFFFF',

    // Status
    error: '#C62828',
    success: '#2E7D32',
    warning: '#F9A825',
    info: '#1565C0',

    // Common
    transparent: 'transparent',
    overlay: 'rgba(0,0,0,0.5)',
    border: '#EAEAEA', // Thin Newsline
    borderDark: '#D1D1D1',
};

// Magazine Spacing System
export const SIZES = {
    base: 8,
    spacing_xs: 4,
    spacing_sm: 8,
    spacing_md: 16,
    spacing_lg: 24,
    spacing_xl: 32,
    spacing_xxl: 48,

    // Borders (Sharp Newspaper Corners)
    radius: 0,
    radius_sm: 0,
    radius_md: 0,
    radius_lg: 0,
    radius_xl: 0,
    radius_pill: 999,

    padding: 16,
    padding_sm: 10,
    padding_md: 20,
    padding_lg: 30,

    // Magazine Font Sizes
    h1: 42, // Main Hero Headline
    h2: 24, // Section Headings
    h3: 20, // Article Titles
    h4: 16, // Sub-titles
    body1: 17, // Editorial Body
    body2: 15, // Standard Body
    body3: 13, // Meta Info
    body4: 11, // Tags
    caption: 12,

    containerWidth: 1200, // Max Magazine width
    headerHeight: 140, // Compacted masthead
};

export const FONTS = {
    // Headlines (Serif - Playfair Display)
    h1: { fontFamily: 'Playfair Display', fontSize: SIZES.h1, lineHeight: 52, fontWeight: '900' },
    h2: { fontFamily: 'Playfair Display', fontSize: SIZES.h2, lineHeight: 32, fontWeight: '700' },
    h3: { fontFamily: 'Playfair Display', fontSize: SIZES.h3, lineHeight: 28, fontWeight: '700' },
    h4: { fontFamily: 'Playfair Display', fontSize: SIZES.h4, lineHeight: 24, fontWeight: '600' },

    // Body text (Editorial Serif - Frank Ruhl Libre)
    body1: { fontFamily: 'Frank Ruhl Libre', fontSize: SIZES.body1, lineHeight: 28 },
    body2: { fontFamily: 'Frank Ruhl Libre', fontSize: SIZES.body2, lineHeight: 24 },
    
    // UI Elements (Modern Sans-Serif - Inter)
    meta: { fontFamily: 'Inter', fontSize: SIZES.body3, lineHeight: 18, fontWeight: '500' },
    caption: { fontFamily: 'Inter', fontSize: SIZES.caption, lineHeight: 16, fontWeight: '400' },
    tag: {
        fontFamily: 'Inter',
        fontSize: SIZES.body4,
        lineHeight: 16,
        fontWeight: '700',
        letterSpacing: 2
    },

    // Kannada
    kannadaTitle: { fontFamily: 'NotoSansKannada-Bold', fontSize: SIZES.h2, lineHeight: 32 },
    kannadaBody: { fontFamily: 'NotoSansKannada-Regular', fontSize: SIZES.body1, lineHeight: 28 },
};

// Editorial Borders (Replace Shadows with Lines)
export const SHADOWS = {
    none: {
        shadowColor: 'transparent',
        shadowOffset: { width: 0, height: 0 },
        shadowOpacity: 0,
        shadowRadius: 0,
        elevation: 0,
        borderWidth: 0,
    },
    card: {
        borderWidth: 1,
        borderColor: COLORS.border,
        elevation: 0,
        shadowOpacity: 0,
    },
    hover: {
        borderWidth: 1,
        borderColor: COLORS.textPrimary,
        elevation: 0,
        shadowOpacity: 0,
    },
    light: {
        borderBottomWidth: 1,
        borderBottomColor: COLORS.border,
        elevation: 0,
    },
    header: {
        borderBottomWidth: 3,
        borderBottomColor: COLORS.textPrimary,
        elevation: 0,
    },
};

const appTheme = { COLORS, SIZES, FONTS, SHADOWS };

export default appTheme;
