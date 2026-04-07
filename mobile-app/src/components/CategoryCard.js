import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity, Dimensions } from 'react-native';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';

const { width } = Dimensions.get('window');
const CategoryCard = ({ category, isSelected, onPress }) => {
    return (
        <View style={styles.wrapper}>
            <TouchableOpacity
                style={[styles.card, isSelected && styles.cardSelected]}
                onPress={onPress}
                activeOpacity={0.7}
            >
                <View style={styles.iconContainer}>
                    {isSelected ? (
                        <VectorIcon name="check-circle" size={24} color={COLORS.secondary} />
                    ) : (
                        <VectorIcon name={category.icon || "article"} size={24} color={COLORS.primary} />
                    )}
                </View>
                <Text 
                    style={[styles.name, isSelected && styles.nameSelected]}
                    numberOfLines={2}
                >
                    {category.name}
                </Text>
            </TouchableOpacity>
        </View>
    );
};

const styles = StyleSheet.create({
    wrapper: {
        flex: 1,
        maxWidth: '50%', // Ensures exactly 2 columns
    },
    card: {
        height: 120,
        backgroundColor: COLORS.surface,
        borderRadius: 18,
        margin: SIZES.spacing_sm,
        padding: SIZES.padding_sm,
        justifyContent: 'center',
        alignItems: 'center',
        borderWidth: 1.5,
        borderColor: COLORS.border,
        ...SHADOWS.card,
        transition: 'all 0.3s ease',
    },
    cardSelected: {
        borderColor: COLORS.primary,
        backgroundColor: COLORS.white,
        transform: [{ scale: 1.05 }],
        shadowColor: COLORS.primary,
        shadowOpacity: 0.1,
        shadowRadius: 15,
    },
    iconContainer: {
        marginBottom: 12,
        height: 48,
        width: 48,
        borderRadius: 24,
        backgroundColor: '#FAFAFA',
        justifyContent: 'center',
        alignItems: 'center',
    },
    name: {
        fontSize: 16,
        color: COLORS.textPrimary,
        fontWeight: '600',
        textAlign: 'center',
        fontFamily: 'Poppins-Medium',
    },
    nameSelected: {
        color: COLORS.primary,
        fontWeight: '700',
    },
    checkIcon: {
        // Icon is secondary color in your theme
    }
});

export default CategoryCard;
