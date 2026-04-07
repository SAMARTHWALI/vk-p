import React, { useState, useEffect } from 'react';
import { View, Text, StyleSheet, TouchableOpacity, ScrollView, Platform, Alert } from 'react-native';
import { StorageService } from '../utils/storage';
import { theme } from '../config/theme';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';

const ProfileScreen = ({ navigation }) => {
    const [userInfo, setUserInfo] = useState(null);
    const [browserToken, setBrowserToken] = useState(null);

    useEffect(() => {
        loadData();
    }, []);

    const loadData = async () => {
        const user = await StorageService.getUserInfo();
        const token = await StorageService.getBrowserToken();
        setUserInfo(user);
        setBrowserToken(token);
    };

    const handleLogout = async () => {
        Alert.alert(
            "Logout",
            "Are you sure you want to logout?",
            [
                { text: "Cancel", style: "cancel" },
                {
                    text: "Logout",
                    style: "destructive",
                    onPress: async () => {
                        await StorageService.clearAuth();
                        navigation.reset({
                            index: 0,
                            routes: [{ name: 'Splash' }],
                        });
                    }
                }
            ]
        );
    };

    const MenuItem = ({ icon, title, onPress, danger }) => (
        <TouchableOpacity style={styles.menuItem} onPress={onPress}>
            <View style={[styles.iconContainer, danger && styles.dangerIcon]}>
                <VectorIcon
                    name={icon}
                    size={24}
                    color={danger ? theme.colors.error : theme.colors.primary}
                />
            </View>
            <Text style={[styles.menuText, danger && styles.dangerText]}>{title}</Text>
            <VectorIcon name="chevron-right" size={24} color={theme.colors.border} />
        </TouchableOpacity>
    );

    return (
        <ScrollView style={styles.container}>
            <View style={styles.header}>
                <View style={styles.avatar}>
                    <Text style={styles.avatarText}>
                        {userInfo ? userInfo.name.charAt(0).toUpperCase() : 'G'}
                    </Text>
                </View>
                <Text style={styles.name}>
                    {userInfo ? userInfo.name : 'Guest User'}
                </Text>
                <Text style={styles.email}>
                    {userInfo ? userInfo.email : `ID: ${browserToken}`}
                </Text>

                {!userInfo && (
                    <TouchableOpacity
                        style={styles.loginButton}
                        onPress={() => navigation.navigate('Login')}
                    >
                        <Text style={styles.loginButtonText}>Login / Register</Text>
                    </TouchableOpacity>
                )}
            </View>

            <View style={styles.section}>
                <Text style={styles.sectionTitle}>Preferences</Text>
                <MenuItem
                    icon="category"
                    title="Edit Topics"
                    onPress={() => navigation.navigate('CategorySelection')}
                />

                {userInfo && (
                    <MenuItem
                        icon="notifications"
                        title="Notifications"
                        onPress={() => Alert.alert('Coming Soon', 'Notification settings coming soon!')}
                    />
                )}
            </View>

            <View style={styles.section}>
                <Text style={styles.sectionTitle}>Support</Text>
                <MenuItem
                    icon="info"
                    title="About App"
                    onPress={() => Alert.alert('Vishva Kannada Naadi', 'Version 1.0.0')}
                />
                <MenuItem
                    icon="mail"
                    title="Contact Us"
                    onPress={() => { }}
                />
            </View>

            <View style={styles.section}>
                <MenuItem
                    icon="logout"
                    title={userInfo ? "Logout" : "Reset Guest Session"}
                    danger
                    onPress={handleLogout}
                />
            </View>

            <View style={styles.footer}>
                <Text style={styles.version}>v1.0.0</Text>
            </View>
        </ScrollView>
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: theme.colors.background,
    },
    header: {
        backgroundColor: theme.colors.surface,
        alignItems: 'center',
        paddingVertical: 40,
        paddingHorizontal: 20,
        borderBottomWidth: 1,
        borderBottomColor: theme.colors.border,
        marginBottom: 20,
    },
    avatar: {
        width: 80,
        height: 80,
        borderRadius: 40,
        backgroundColor: theme.colors.secondary,
        justifyContent: 'center',
        alignItems: 'center',
        marginBottom: 16,
        ...theme.shadows.medium,
    },
    avatarText: {
        fontSize: 32,
        fontWeight: 'bold',
        color: theme.colors.text,
    },
    name: {
        fontSize: 24,
        fontWeight: 'bold',
        color: theme.colors.text,
        marginBottom: 4,
    },
    email: {
        fontSize: 14,
        color: theme.colors.textSecondary,
        marginBottom: 20,
    },
    loginButton: {
        backgroundColor: theme.colors.primary,
        paddingHorizontal: 24,
        paddingVertical: 10,
        borderRadius: 20,
        ...theme.shadows.small,
    },
    loginButtonText: {
        color: '#fff',
        fontWeight: 'bold',
    },
    section: {
        backgroundColor: theme.colors.surface,
        marginBottom: 20,
        borderTopWidth: 1,
        borderBottomWidth: 1,
        borderColor: theme.colors.border,
    },
    sectionTitle: {
        fontSize: 14,
        fontWeight: 'bold',
        color: theme.colors.textSecondary,
        marginLeft: 20,
        marginTop: 16,
        marginBottom: 8,
        textTransform: 'uppercase',
    },
    menuItem: {
        flexDirection: 'row',
        alignItems: 'center',
        paddingVertical: 16,
        paddingHorizontal: 20,
        borderBottomWidth: 1,
        borderBottomColor: '#f0f0f0',
    },
    iconContainer: {
        width: 32,
        alignItems: 'center',
        marginRight: 16,
    },
    menuText: {
        flex: 1,
        fontSize: 16,
        color: theme.colors.text,
    },
    dangerIcon: {
        // color handling inside component
    },
    dangerText: {
        color: theme.colors.error,
    },
    footer: {
        alignItems: 'center',
        paddingBottom: 40,
    },
    version: {
        color: theme.colors.textSecondary,
        fontSize: 12,
    },
});

export default ProfileScreen;
