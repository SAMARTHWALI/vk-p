export const theme = {
    colors: {
        primary: '#D90429', // Brand Red (Vibrant)
        secondary: '#FFD700', // Brand Yellow (Gold)
        background: '#F8F9FA', // Light Gray
        surface: '#FFFFFF', // White
        text: '#212529', // Dark Gray
        textSecondary: '#6C757D', // Medium Gray
        border: '#DEE2E6',
        success: '#28A745',
        error: '#DC3545',
        warning: '#FFC107',
    },
    spacing: {
        xs: 4,
        s: 8,
        m: 16,
        l: 24,
        xl: 32,
    },
    typography: {
        h1: { fontSize: 32, fontWeight: 'bold' },
        h2: { fontSize: 24, fontWeight: 'bold' },
        h3: { fontSize: 20, fontWeight: 'bold' },
        body: { fontSize: 16 },
        caption: { fontSize: 12, color: '#6C757D' },
    },
    borderRadius: {
        s: 4,
        m: 8,
        l: 12,
        xl: 20,
    },
    shadows: {
        small: {
            shadowColor: "#000",
            shadowOffset: { width: 0, height: 2 },
            shadowOpacity: 0.1,
            shadowRadius: 4,
            elevation: 2,
        },
        medium: {
            shadowColor: "#000",
            shadowOffset: { width: 0, height: 4 },
            shadowOpacity: 0.15,
            shadowRadius: 8,
            elevation: 4,
        },
    }
};
