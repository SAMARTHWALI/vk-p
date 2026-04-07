import React, { useState, useEffect } from 'react';
import { View, Text, TouchableOpacity, StyleSheet, Platform, useWindowDimensions } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';
import { StorageService } from '../utils/storage';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import Header from './Header';

const WebNavbar = () => {
    const navigation = useNavigation();
    const { width } = useWindowDimensions();
    const [isLoggedIn, setIsLoggedIn] = useState(false);

    useEffect(() => {
        checkLoginStatus();
    }, []);

    const checkLoginStatus = async () => {
        const userInfo = await StorageService.getUserInfo();
        setIsLoggedIn(!!userInfo);
    };

    if (Platform.OS !== 'web') return null;

    // Mobile View (Width < 768px)
    if (width < 768) {
        return (
            <Header
                title="ವಿಶ್ವ ಕನ್ನಡ ನಾಡಿ"
                showSearch
                onSearchPress={() => { }}
                showProfile
                onProfilePress={() => navigation.navigate('Main', { screen: 'ProfileTab' })}
            />
        );
    }

    // Magazine Desktop View
    return (
        <View style={styles.headerWrapper}>
            {/* Top Red Banner Area */}
            <View style={styles.topBanner}>
                <View style={[styles.contentBlock, styles.bannerContent]}>
                    <View style={styles.bannerLeft}>
                        {/* Placeholder for top small links or social */}
                        <Text style={styles.topSmallText}></Text>
                    </View>
                    
                    {/* Main Brand Logo */}
                    <TouchableOpacity onPress={() => navigation.navigate('Main', { screen: 'HomeTab' })} style={styles.logoWrapper}>
                        <Text style={styles.mainBrandText}>ವಿಶ್ವ ಕನ್ನಡ ನಾಡಿ</Text>
                    </TouchableOpacity>

                    <View style={styles.bannerRight}>
                        <TouchableOpacity style={styles.searchBtn}>
                            <Text style={styles.searchBtnText}>SEARCH</Text>
                            <VectorIcon name="search" size={18} color={COLORS.white} />
                        </TouchableOpacity>
                    </View>
                </View>
            </View>

            {/* Sub-Navigation Black Bar */}
            <View style={styles.subNavBar}>
                <View style={[styles.contentBlock, styles.subNavContent]}>
                    <View style={styles.links}>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab' })}>
                            <Text style={[styles.navItemText, styles.navItemActive]}>HOME</Text>
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('CategorySelection')}>
                            <Text style={styles.navItemText}>CATEGORIES</Text>
                            <VectorIcon name="keyboard-arrow-down" size={16} color={COLORS.white} />
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab', params: { feedType: 'latest' } })}>
                            <Text style={styles.navItemText}>LATEST NEWS</Text>
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab', params: { feedType: 'trending' } })}>
                            <Text style={styles.navItemText}>TRENDING</Text>
                        </TouchableOpacity>
                    </View>

                    {/* Auth Action */}
                    {isLoggedIn ? (
                        <TouchableOpacity
                            style={styles.loginButton}
                            onPress={() => navigation.navigate('Main', { screen: 'ProfileTab' })}
                        >
                            <VectorIcon name="person" size={16} color={COLORS.white} style={{ marginRight: 6 }} />
                            <Text style={styles.loginButtonText}>MY ACCOUNT</Text>
                        </TouchableOpacity>
                    ) : (
                        <TouchableOpacity
                            style={styles.loginButton}
                            onPress={() => navigation.navigate('Login')}
                        >
                            <Text style={styles.loginButtonText}>LOGIN</Text>
                        </TouchableOpacity>
                    )}
                </View>
            </View>
        </View>
    );
};

const styles = StyleSheet.create({
    headerWrapper: {
        width: '100%',
        position: 'sticky',
        top: 0,
        zIndex: 1000,
        backgroundColor: COLORS.background,
    },
    topBanner: {
        backgroundColor: '#d32f2f', // Premium deep red matching reference
        width: '100%',
        paddingVertical: 20,
    },
    contentBlock: {
        maxWidth: 1200,
        width: '100%',
        alignSelf: 'center',
        paddingHorizontal: SIZES.spacing_lg,
    },
    bannerContent: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    bannerLeft: {
        flex: 1,
    },
    topSmallText: {
        color: 'rgba(255,255,255,0.8)',
        fontSize: 12,
        fontWeight: '600',
    },
    logoWrapper: {
        flex: 2,
        alignItems: 'center',
    },
    mainBrandText: {
        fontSize: 48,
        fontWeight: '800',
        color: COLORS.white,
        fontFamily: 'Noto Sans Kannada',
        letterSpacing: -1,
        textShadowColor: 'rgba(0, 0, 0, 0.1)',
        textShadowOffset: { width: 0, height: 2 },
        textShadowRadius: 4,
    },
    bannerRight: {
        flex: 1,
        alignItems: 'flex-end',
    },
    searchBtn: {
        flexDirection: 'row',
        alignItems: 'center',
        paddingHorizontal: 16,
        paddingVertical: 8,
        borderRadius: 20,
        backgroundColor: 'rgba(255,255,255,0.1)',
        borderWidth: 1,
        borderColor: 'rgba(255,255,255,0.2)',
    },
    searchBtnText: {
        color: COLORS.white,
        fontWeight: '600',
        fontSize: 12,
        marginRight: 6,
        letterSpacing: 1,
    },
    subNavBar: {
        backgroundColor: '#000000',
        width: '100%',
    },
    subNavContent: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        height: 50,
    },
    links: {
        flexDirection: 'row',
        height: '100%',
    },
    navItem: {
        paddingHorizontal: 20,
        height: '100%',
        justifyContent: 'center',
        alignItems: 'center',
        flexDirection: 'row',
        borderRightWidth: 1,
        borderRightColor: 'rgba(255,255,255,0.1)',
    },
    navItemText: {
        color: COLORS.white,
        fontWeight: '700',
        fontSize: 13,
        letterSpacing: 1,
    },
    navItemActive: {
        color: '#d32f2f', // Red active state
    },
    loginButton: {
        flexDirection: 'row',
        alignItems: 'center',
        paddingHorizontal: 15,
    },
    loginButtonText: {
        color: COLORS.white,
        fontWeight: '700',
        fontSize: 12,
        letterSpacing: 1,
    },
});

export default WebNavbar;
