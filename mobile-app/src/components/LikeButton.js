import React, { useState } from 'react';
import { TouchableOpacity, Text, StyleSheet, Animated, Platform } from 'react-native';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from '../utils/storage';
import { COLORS, FONTS } from '../constants/theme';

const LikeButton = ({ articleId, initialCount, initialLiked, size = 24 }) => {
    const [liked, setLiked] = useState(initialLiked);
    const [count, setCount] = useState(initialCount);
    const [loading, setLoading] = useState(false);
    const scaleValue = new Animated.Value(1);

    const handlePress = async (event) => {
        // Prevent parent TouchableOpacity from triggering
        if (event && event.stopPropagation) {
            event.stopPropagation();
        }

        if (loading) return;

        // Optimistic Update
        const newLiked = !liked;
        const newCount = newLiked ? count + 1 : Math.max(0, count - 1);

        setLiked(newLiked);
        setCount(newCount);

        // Animation
        Animated.sequence([
            Animated.timing(scaleValue, { toValue: 1.2, duration: 100, useNativeDriver: true }),
            Animated.timing(scaleValue, { toValue: 1, duration: 100, useNativeDriver: true }),
        ]).start();

        setLoading(true);
        try {
            const browserToken = await StorageService.getBrowserToken();
            if (!browserToken) {
                console.error('No browser token found');
                return;
            }

            // Using existing endpoint
            await axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.ARTICLE_LIKE}`, {
                browser_token: browserToken,
                article_id: articleId,
                action: newLiked ? 'like' : 'unlike',
                platform: Platform.OS === 'web' ? 'web' : 'app'
            });

        } catch (error) {
            console.error('Error liking article:', error);
            // Revert on error
            setLiked(!newLiked);
            setCount(count);
        } finally {
            setLoading(false);
        }
    };

    return (
        <TouchableOpacity
            onPress={handlePress}
            style={styles.container}
            activeOpacity={0.7}
            hitSlop={{ top: 10, bottom: 10, left: 10, right: 10 }}
        >
            <Animated.View style={{ transform: [{ scale: scaleValue }] }}>
                <VectorIcon
                    name={liked ? "favorite" : "favorite-border"}
                    size={size}
                    color={liked ? COLORS.primary : COLORS.textTertiary}
                />
            </Animated.View>
            <Text style={[styles.count, liked && styles.countLiked]}>
                {count}
            </Text>
        </TouchableOpacity>
    );
};

const styles = StyleSheet.create({
    container: {
        flexDirection: 'row',
        alignItems: 'center',
        padding: 4,
    },
    count: {
        marginLeft: 6,
        ...FONTS.body3,
        color: COLORS.textSecondary,
    },
    countLiked: {
        color: COLORS.primary,
        fontWeight: 'bold',
    },
});

export default LikeButton;
