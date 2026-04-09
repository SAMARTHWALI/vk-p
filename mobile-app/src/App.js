import React, { useEffect, useState } from 'react';
import AppNavigator from './navigation/AppNavigator';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { StatusBar, View, ActivityIndicator, Platform } from 'react-native';
import { HelmetProvider } from 'react-helmet-async';
import { createNavigationContainerRef } from '@react-navigation/native';
import { NotificationService } from './utils/NotificationService';
import { StorageService } from './utils/storage';
import axios from 'axios';
import { API_CONFIG } from './config/api';

const navigationRef = createNavigationContainerRef();

const App = () => {
    const [isReady, setIsReady] = useState(false);

    useEffect(() => {
        const initSession = async () => {
            try {
                // Check if we have a browser token
                let token = await StorageService.getBrowserToken();

                if (!token) {
                    console.log('App: No token found, generating new guest session...');
                    try {
                        const platform = Platform.OS === 'web' ? 'web' : 'app';
                        const response = await axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GUEST_REGISTER}`, {
                            platform: platform,
                            device_type: Platform.OS === 'web' ? 'desktop' : 'mobile',
                            os: Platform.OS
                        });

                        if (response.data.success) {
                            token = response.data.data.browser_token;
                            await StorageService.setBrowserToken(token);
                            console.log('App: New token generated:', token);
                        }
                    } catch (err) {
                        console.error('App: Failed to register guest token', err);
                        // We continue anyway, hoping ArticleDetail might handle it or user can retry
                    }
                } else {
                    console.log('App: Session restored:', token);
                }
            } catch (e) {
                console.error('App: Session init error', e);
            } finally {
                setIsReady(true);
            }
        };

        initSession();

        // Push Notifications
        NotificationService.requestUserPermission().then(granted => {
            if (granted) NotificationService.getFCMToken();
        });
        
        const unsubscribeNotifications = NotificationService.setupNotificationListeners(navigationRef);
        return () => {
            if (unsubscribeNotifications) unsubscribeNotifications();
        }
    }, []);

    if (!isReady) {
        return (
            <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: '#fff' }}>
                <ActivityIndicator size="large" color="#E63946" />
            </View>
        );
    }

    return (
        <HelmetProvider>
            <SafeAreaProvider>
                <StatusBar barStyle="dark-content" backgroundColor="#ffffff" />
                <AppNavigator navigationRef={navigationRef} />
            </SafeAreaProvider>
        </HelmetProvider>
    );
};

export default App;
