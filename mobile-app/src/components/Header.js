import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity, Platform, SafeAreaView, StatusBar } from 'react-native';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';

const Header = ({ title, showSearch, onSearchPress, showProfile, onProfilePress }) => {
    return (
        <View style={styles.container}>
            <StatusBar backgroundColor={COLORS.surface} barStyle="dark-content" />
            <SafeAreaView style={styles.safeArea}>
                <View style={styles.content}>
                    {/* Left: Logo/Title */}
                    <View style={styles.leftContainer}>
                        <View style={styles.logoPlaceholder}>
                            <Text style={styles.logoText}>VKN</Text>
                        </View>
                        <Text style={styles.title}>{title || 'Vishva Kannada Naadi'}</Text>
                    </View>

                    {/* Right: Actions */}
                    <View style={styles.rightContainer}>
                        {showSearch && (
                            <TouchableOpacity onPress={onSearchPress} style={styles.iconButton}>
                                <VectorIcon name="search" size={24} color={COLORS.textPrimary} />
                            </TouchableOpacity>
                        )}

                        {showProfile && (
                            <TouchableOpacity onPress={onProfilePress} style={styles.profileButton}>
                                <VectorIcon name="person" size={20} color={COLORS.white} />
                            </TouchableOpacity>
                        )}
                    </View>
                </View>
            </SafeAreaView>
        </View>
    );
};

const styles = StyleSheet.create({
    container: {
        backgroundColor: COLORS.surface, // White
        borderBottomWidth: 1,
        borderBottomColor: COLORS.border, // Subtle border
        ...SHADOWS.header,
        zIndex: 100,
    },
    safeArea: {
        paddingTop: Platform.OS === 'android' ? StatusBar.currentHeight : 0,
    },
    content: {
        height: SIZES.headerHeight, // 64px
        flexDirection: 'row',
        alignItems: 'center',
        justifyContent: 'space-between',
        paddingHorizontal: SIZES.spacing_md,
    },
    leftContainer: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    logoPlaceholder: {
        width: 36,
        height: 36,
        backgroundColor: COLORS.primary, // Red logo background
        borderRadius: 8,
        justifyContent: 'center',
        alignItems: 'center',
        marginRight: 12,
    },
    logoText: {
        color: COLORS.white,
        fontWeight: 'bold',
        fontSize: 14,
    },
    title: {
        fontSize: 18,
        fontWeight: '600',
        color: COLORS.textPrimary,
    },
    rightContainer: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    iconButton: {
        marginLeft: SIZES.spacing_md,
        padding: 8,
    },
    profileButton: {
        backgroundColor: COLORS.primary, // Red pill button
        borderRadius: SIZES.radius_pill,
        paddingHorizontal: 14,
        paddingVertical: 8,
        marginLeft: SIZES.spacing_md,
        flexDirection: 'row',
        alignItems: 'center',
    },
});

export default Header;
