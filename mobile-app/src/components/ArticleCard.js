import React, { useState } from 'react';
import { View, Text, Image, StyleSheet, TouchableOpacity, Platform } from 'react-native';
import LikeButton from './LikeButton';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';
import { getImageUrl } from '../utils/images';

const ArticleCard = ({ article, onPress, isFeatured = false }) => {
    const [isHovered, setIsHovered] = useState(false);
    
    // Only show image when there is a real featured_image (not null/empty)
    const hasImage = article.featured_image && 
        !article.featured_image.includes('placeholder') && 
        article.featured_image.trim() !== '';
    const imageUrl = hasImage ? getImageUrl(article.featured_image) : null;

    return (
        <View 
            style={[styles.cardContainer, isHovered && styles.cardHovered]}
            onMouseEnter={() => Platform.OS === 'web' && setIsHovered(true)}
            onMouseLeave={() => Platform.OS === 'web' && setIsHovered(false)}
        >
            <TouchableOpacity
                onPress={onPress}
                activeOpacity={0.9}
            >
                {/* Image Section - Clean Editorial Crop */}
                {hasImage && (
                    <View style={styles.imageContainer}>
                        <Image
                            source={{ uri: imageUrl }}
                            style={styles.image}
                            resizeMode="cover"
                        />
                    </View>
                )}

                {/* Content Section */}
                <View style={styles.content}>
                    {/* Category Label above Title */}
                    <Text style={styles.categoryTextPlain}>
                        {article.category_name || 'NEWS'}
                    </Text>

                    {/* Headline - High Contrast Serif */}
                    <Text style={isFeatured ? styles.titleFeatured : styles.title} numberOfLines={isFeatured ? 3 : 2}>
                        {article.title}
                    </Text>

                    {/* Excerpt - Editorial Serif Body */}
                    <Text style={styles.excerpt} numberOfLines={isFeatured ? 4 : 3}>
                        {article.content_preview || 'Tap to read more about this editorial story from Vishva Kannada Naadi...'}
                    </Text>

                    {/* Meta Row - Technical Sans-Serif Contrast */}
                    <View style={styles.metaRow}>
                        <Text style={styles.authorDateText}>By Vishva Kannada Naadi</Text>
                        <View style={styles.dotSeparator} />
                        <Text style={styles.date}>
                            {new Date(article.created_at).toLocaleDateString(undefined, {
                                month: 'short', day: 'numeric', year: 'numeric'
                            }).toUpperCase()}
                        </Text>
                    </View>
                </View>
            </TouchableOpacity>
        </View>
    );
};

const styles = StyleSheet.create({
    cardContainer: {
        backgroundColor: COLORS.surface,
        borderRadius: 0,
        overflow: 'hidden',
        marginBottom: 30,
        transitionDuration: '0.2s',
        transitionProperty: 'opacity, transform',
        cursor: 'pointer',
    },
    cardHovered: {
        opacity: 0.9,
    },
    imageContainer: {
        position: 'relative',
        width: '100%',
        aspectRatio: 16 / 10,
        backgroundColor: COLORS.surfaceDark,
        overflow: 'hidden',
    },
    image: {
        width: '100%',
        height: '100%',
    },
    categoryTextPlain: {
        fontSize: 12,
        fontWeight: '900',
        color: COLORS.primary, // Red category like Fox New York
        letterSpacing: 1.5,
        textTransform: 'uppercase',
        marginBottom: 10,
        fontFamily: 'Inter',
    },
    content: {
        paddingVertical: 16,
        paddingHorizontal: 0, // Align text with image edges
    },
    metaRow: {
        flexDirection: 'row',
        alignItems: 'center',
        marginTop: 16,
        paddingTop: 16,
        borderTopWidth: 1,
        borderTopColor: COLORS.border,
    },
    authorDateText: {
        fontSize: 11,
        fontWeight: '700',
        color: COLORS.textTertiary,
        fontFamily: 'Inter',
        letterSpacing: 0.5,
        textTransform: 'uppercase',
    },
    date: {
        fontSize: 11,
        fontWeight: '700',
        color: COLORS.textTertiary,
        fontFamily: 'Inter',
        letterSpacing: 0.5,
    },
    dotSeparator: {
        width: 3,
        height: 3,
        borderRadius: 1.5,
        backgroundColor: COLORS.borderDark,
        marginHorizontal: 10,
    },
    title: {
        fontSize: 24,
        lineHeight: 30,
        fontWeight: '800',
        color: COLORS.textPrimary,
        marginBottom: 12,
        fontFamily: 'Playfair Display',
    },
    titleFeatured: {
        fontSize: 40,
        lineHeight: 48,
        fontWeight: '900',
        color: COLORS.textPrimary,
        marginBottom: 16,
        fontFamily: 'Playfair Display',
    },
    excerpt: {
        fontSize: 16,
        lineHeight: 26,
        color: COLORS.textSecondary,
        fontFamily: 'Georgia, serif',
    }
});

export default ArticleCard;
