import { Platform } from 'react-native';

// Web-safe stub for NotificationService
// This prevents @react-native-firebase from being bundled on web
export const NotificationService = {
    requestUserPermission: async () => {
        if (Platform.OS === 'web') {
            if (!('Notification' in window)) return false;
            const permission = await Notification.requestPermission();
            return permission === 'granted';
        }
        return false;
    },

    getFCMToken: async () => {
        return null; // FCM native token not available on web via this stub
    },

    setupNotificationListeners: (navigationRef) => {
        // No-op for web
        return () => {};
    }
};
