import { Platform } from 'react-native';
import messaging from '@react-native-firebase/messaging';
import { StorageService } from './storage';

export const NotificationService = {
    // Request permission for push notifications
    requestUserPermission: async () => {
        if (Platform.OS === 'web') {
            // Use Firebase JS SDK logic for web if needed, but for native app we use messaging()
            if (!('Notification' in window)) return false;
            const permission = await Notification.requestPermission();
            return permission === 'granted';
        }

        const authStatus = await messaging().requestPermission();
        const enabled =
            authStatus === messaging.AuthorizationStatus.AUTHORIZED ||
            authStatus === messaging.AuthorizationStatus.PROVISIONAL;

        return enabled;
    },

    // Get the FCM token for the device
    getFCMToken: async () => {
        try {
            if (Platform.OS === 'web') {
                return null; // Advanced Web Push FCM requires VAPID key setup
            }
            
            const token = await messaging().getToken();
            if (token) {
                // Here you would typically send this token to your PHP backend to pair with the user ID
                console.log('FCM Device Token:', token);
            }
            return token;
        } catch (error) {
            console.error('Failed to get FCM token:', error);
            return null;
        }
    },

    // Handle deep linking when clicking a notification
    setupNotificationListeners: (navigationRef) => {
        if (Platform.OS === 'web') return;

        // Foreground listener (shows alert or updates UI when app is open)
        const unsubscribe = messaging().onMessage(async remoteMessage => {
            console.log('A new FCM message arrived!', JSON.stringify(remoteMessage));
            // You can use a Toast to show the notification manually
        });

        // App opened from background via notification tap
        messaging().onNotificationOpenedApp(remoteMessage => {
            console.log('Notification caused app to open from background:', remoteMessage.notification);
            if (remoteMessage.data && remoteMessage.data.articleId) {
                navigationRef.navigate('ArticleDetail', { 
                    articleId: remoteMessage.data.articleId,
                    title: remoteMessage.notification.title || "Article" 
                });
            }
        });

        // App opened from a completely quit state via notification tap
        messaging()
            .getInitialNotification()
            .then(remoteMessage => {
                if (remoteMessage) {
                    console.log('Notification caused app to open from quit state:', remoteMessage.notification);
                    if (remoteMessage.data && remoteMessage.data.articleId) {
                        navigationRef.navigate('ArticleDetail', { 
                            articleId: remoteMessage.data.articleId,
                            title: remoteMessage.notification.title || "Article" 
                        });
                    }
                }
            });

        return unsubscribe;
    }
};
