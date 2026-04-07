import React, { useEffect } from 'react';
import { View, Text, StyleSheet, ActivityIndicator, Image } from 'react-native';
import { StorageService } from '../utils/storage';
import { TrackingService } from '../utils/tracking';

const SplashScreen = ({ navigation }) => {
    useEffect(() => {
        checkUserStatus();
    }, []);

    const checkUserStatus = async () => {
        try {
            // 1. Log App Open
            await TrackingService.logAppOpen();

            // 2. Check for Token and Category Preferences
            const browserToken = await StorageService.getBrowserToken();
            const authToken = await StorageService.getAuthToken();
            const selectedCategories = await StorageService.getSelectedCategories();

            // Simulate splash delay (optional, for branding)
            await new Promise(resolve => setTimeout(resolve, 2000));

            // Check if user has selected categories (onboarding complete)
            const hasCompletedOnboarding = selectedCategories && selectedCategories.length > 0;

            if (authToken) {
                // Registered User
                if (hasCompletedOnboarding) {
                    navigation.replace('Main');
                } else {
                    // Registered but no categories -> Onboarding
                    navigation.replace('CategorySelection');
                }
            } else if (browserToken) {
                // Guest User
                if (hasCompletedOnboarding) {
                    navigation.replace('Main');
                } else {
                    // Guest but no categories -> Onboarding
                    navigation.replace('CategorySelection');
                }
            } else {
                // New User -> Go to Category Selection (Onboarding)
                navigation.replace('CategorySelection');
            }
        } catch (error) {
            console.error('Splash Screen Error:', error);
            // Fallback to Category Selection on error
            navigation.replace('CategorySelection');
        }
    };

    return (
        <View style={styles.container}>
            {/* Replace with actual Logo */}
            <View style={styles.logoContainer}>
                <Text style={styles.logoText}>Vishva Kannada Naadi</Text>
                <Text style={styles.tagline}>Your Voice, Your News</Text>
            </View>
            <ActivityIndicator size="large" color="#E63946" style={styles.loader} />
        </View>
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: '#ffffff',
        justifyContent: 'center',
        alignItems: 'center',
    },
    logoContainer: {
        alignItems: 'center',
        marginBottom: 30,
    },
    logoText: {
        fontSize: 28,
        fontWeight: 'bold',
        color: '#E63946',
        marginBottom: 10,
    },
    tagline: {
        fontSize: 16,
        color: '#666',
    },
    loader: {
        marginTop: 20,
    },
});

export default SplashScreen;
