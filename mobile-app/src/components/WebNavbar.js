import React, { useState, useEffect } from 'react';
import { View, Text, TouchableOpacity, StyleSheet, Platform, useWindowDimensions } from 'react-native';
import { useNavigation, useNavigationState } from '@react-navigation/native';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';
import { StorageService } from '../utils/storage';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import Header from './Header';

const WebNavbar = () => {
    const navigation = useNavigation();
    const { width } = useWindowDimensions();
    const [isLoggedIn, setIsLoggedIn] = useState(false);

    // Get current feedType from navigation state
    const feedType = useNavigationState(state => {
        const route = state?.routes[state.index];
        return route?.params?.feedType || 'recommended';
    });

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
            />
        );
    }

    // Magazine Desktop View
    return (
        <View style={styles.headerWrapper}>
            {/* Top Bar for utility links */}
            <View style={styles.topUtilityBar}>
                <View style={[styles.contentBlock, styles.utilityContent]}>
                    <View style={styles.utilityLeft}>
                        <Text style={styles.dateText}>
                            {new Date().toLocaleDateString(undefined, {
                                weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'
                            }).toUpperCase()}
                        </Text>
                    </View>
                    <View style={styles.utilityRight}>
                        {isLoggedIn ? (
                            <TouchableOpacity style={styles.utilityItem} onPress={() => navigation.navigate('Main', { screen: 'ProfileTab' })}>
                                <Text style={styles.utilityLinkText}>ACCOUNT</Text>
                            </TouchableOpacity>
                        ) : (
                            <TouchableOpacity style={styles.utilityItem} onPress={() => navigation.navigate('Login')}>
                                <Text style={styles.utilityLinkText}>SIGN IN / SUBSCRIBE</Text>
                            </TouchableOpacity>
                        )}
                    </View>
                </View>
            </View>

            {/* Main Masthead Area */}
            <View style={styles.masthead}>
                <View style={[styles.contentBlock, styles.mastheadContent]}>
                    <TouchableOpacity 
                        onPress={() => navigation.navigate('Main', { screen: 'HomeTab' })} 
                        style={styles.logoWrapper}
                    >
                        <Text style={styles.mainBrandText}>ವಿಶ್ವ ಕನ್ನಡ ನಾಡಿ</Text>
                        <Text style={styles.sloganText}>THE VOICE OF KARNATAKA</Text>
                    </TouchableOpacity>
                </View>
            </View>

            {/* Navigation Bar */}
            <View style={styles.subNavBar}>
                <View style={[styles.contentBlock, styles.subNavContent]}>
                    <View style={styles.links}>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab' })}>
                            <Text style={[styles.navItemText, feedType === 'recommended' && styles.navItemActive]}>HOME</Text>
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab', params: { feedType: 'latest' } })}>
                            <Text style={[styles.navItemText, feedType === 'latest' && styles.navItemActive]}>LATEST</Text>
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('Main', { screen: 'HomeTab', params: { feedType: 'trending' } })}>
                            <Text style={[styles.navItemText, feedType === 'trending' && styles.navItemActive]}>TRENDING</Text>
                        </TouchableOpacity>
                        <TouchableOpacity style={styles.navItem} onPress={() => navigation.navigate('CategorySelection')}>
                            <Text style={styles.navItemText}>CATEGORIES</Text>
                        </TouchableOpacity>
                    </View>

                    <View style={styles.navRight}>
                        <TouchableOpacity style={styles.searchBtn}>
                            <VectorIcon name="search" size={20} color={COLORS.textPrimary} />
                        </TouchableOpacity>
                    </View>
                </View>
            </View>
        </View>
    );
};

const styles = StyleSheet.create({
    headerWrapper: {
        width: '100%',
        backgroundColor: COLORS.white,
        borderBottomWidth: 4,
        borderBottomColor: COLORS.textPrimary,
        zIndex: 1000,
    },
    topUtilityBar: {
        height: 32, // Reduced from 40
        borderBottomWidth: 1,
        borderBottomColor: COLORS.border,
        justifyContent: 'center',
    },
    utilityContent: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    dateText: {
        fontSize: 11,
        fontWeight: '700',
        color: COLORS.textTertiary,
        letterSpacing: 1,
    },
    utilityRight: {
        flexDirection: 'row',
    },
    utilityItem: {
        marginLeft: 20,
    },
    utilityLinkText: {
        fontSize: 11,
        fontWeight: '800',
        color: COLORS.textPrimary,
        letterSpacing: 1,
    },
    masthead: {
        paddingVertical: 12, // Reduced from 30
        backgroundColor: COLORS.white,
    },
    contentBlock: {
        maxWidth: 1200,
        width: '100%',
        alignSelf: 'center',
        paddingHorizontal: SIZES.spacing_lg,
    },
    mastheadContent: {
        alignItems: 'center',
        justifyContent: 'center',
    },
    logoWrapper: {
        alignItems: 'center',
    },
    mainBrandText: {
        fontSize: 36, // Reduced from 64
        fontWeight: '900',
        color: COLORS.textPrimary,
        fontFamily: 'Playfair Display',
        letterSpacing: -1,
        lineHeight: 40,
    },
    sloganText: {
        fontSize: 10, // Reduced from 12
        fontWeight: '800',
        color: COLORS.primary,
        letterSpacing: 4,
        marginTop: 2,
        textTransform: 'uppercase',
    },
    subNavBar: {
        height: 44, // Reduced from 50
        borderTopWidth: 1,
        borderTopColor: COLORS.border,
        justifyContent: 'center',
    },
    subNavContent: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    links: {
        flexDirection: 'row',
    },
    navItem: {
        marginRight: 35,
    },
    navItemText: {
        fontSize: 13,
        fontWeight: '800',
        color: COLORS.textPrimary,
        letterSpacing: 1.5,
    },
    navItemActive: {
        color: COLORS.primary,
        borderBottomWidth: 2,
        borderBottomColor: COLORS.primary,
    },
    navRight: {
        flexDirection: 'row',
    },
    searchBtn: {
        padding: 5,
    },
});

export default WebNavbar;
