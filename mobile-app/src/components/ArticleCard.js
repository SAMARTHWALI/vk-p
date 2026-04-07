import React from 'react';
import { View, Text, Image, StyleSheet, TouchableOpacity, Platform, Dimensions } from 'react-native';
import LikeButton from './LikeButton';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';
import { getImageUrl } from '../utils/images';

const ArticleCard = ({ article, onPress, isFeatured = false }) => {
    // Only show image when there is a real featured_image (not null/empty)
    const hasImage = article.featured_image &&
        !article.featured_image.includes('placeholder') &&
        article.featured_image.trim() !== '';
    const imageUrl = hasImage ? getImageUrl(article.featured_image) : null;

    return (
        <View style={styles.cardContainer}>
            <TouchableOpacity
                onPress={onPress}
                activeOpacity={0.9}
            >
                {/* Image Section - only rendered when a real image exists */}
                {hasImage && (
                    <View style={styles.imageContainer}>
                        <Image
                            source={{ uri: imageUrl }}
                            style={styles.image}
                            resizeMode="cover"
                        />
                        <View style={styles.imageOverlay} />
                        <View style={styles.categoryBadge}>
                            <Text style={styles.categoryText}>
                                {article.category_name || 'NEWS'}
                            </Text>
                        </View>
                    </View>
                )}

                {/* Content Section */}
                <View style={styles.content}>
                    {!hasImage && (
                        <Text style={styles.categoryTextPlain}>
                            {article.category_name || 'NEWS'}
                        </Text>
                    )}

                    {/* Headline */}
                    <Text style={isFeatured ? styles.titleFeatured : styles.title} numberOfLines={isFeatured ? 3 : 2}>
                        {article.title}
                    </Text>

                    {/* Description */}
                    <Text style={styles.excerpt} numberOfLines={3}>
                        {article.content_preview || 'Tap to read more about this story...'}
                    </Text>

                    {/* Meta Row (Now below excerpt like typical news sites) */}
                    <View style={styles.metaRow}>
                        <Text style={styles.date}>
                            {new Date(article.created_at).toLocaleDateString(undefined, {
                                month: 'long', day: 'numeric', year: 'numeric'
                            })}
                        </Text>
                        <View style={styles.dotSeparator} />
                        <View style={styles.viewCountContainer}>
                            <VectorIcon name="visibility" size={14} color={COLORS.textSecondary} />
                            <Text style={styles.viewCountText}>{article.view_count || 0}</Text>
                        </View>
                    </View>
                </View>
            </TouchableOpacity>

            {/* Like Button Footer - Separated from main touchable */}
            <View style={styles.footerContainer}>
                <LikeButton
                    articleId={article.id}
                    initialCount={article.like_count}
                    initialLiked={article.is_liked}
                    size={20}
                />
            </View>
        </View>
    );
};

const styles = StyleSheet.create({
    cardContainer: {
        backgroundColor: 'transparent',
        borderRadius: 0,
        overflow: 'hidden',
        marginBottom: 32,
        paddingBottom: 24,
        borderBottomWidth: 1,
        borderBottomColor: 'rgba(0,0,0,0.1)',
        cursor: 'pointer',
    },
    imageContainer: {
        position: 'relative',
        width: '100%',
        aspectRatio: 16 / 9,
        backgroundColor: COLORS.surfaceDark,
        overflow: 'hidden',
        marginBottom: 16,
    },
    image: {
        width: '100%',
        height: '100%',
    },
    imageOverlay: {
        ...StyleSheet.absoluteFillObject,
        backgroundColor: 'rgba(0,0,0,0.02)',
    },
    categoryBadge: {
        position: 'absolute',
        top: 0,
        left: 0,
        backgroundColor: '#d32f2f',
        paddingHorizontal: 10,
        paddingVertical: 4,
        zIndex: 10,
    },
    categoryText: {
        fontSize: 10,
        fontWeight: '800',
        color: COLORS.white,
        letterSpacing: 1,
        textTransform: 'uppercase',
    },
    categoryTextPlain: {
        fontSize: 12,
        fontWeight: '800',
        color: '#d32f2f',
        letterSpacing: 1,
        textTransform: 'uppercase',
        marginBottom: 8,
        fontFamily: 'system-ui, -apple-system, sans-serif',
    },
    content: {
        paddingHorizontal: 0,
        paddingTop: 0,
    },
    metaRow: {
        flexDirection: 'row',
        alignItems: 'center',
        marginTop: 12,
        marginBottom: 16,
    },
    date: {
        fontSize: 13,
        fontWeight: '500',
        color: COLORS.textSecondary,
        fontFamily: 'system-ui, -apple-system, sans-serif',
    },
    dotSeparator: {
        width: 3,
        height: 3,
        borderRadius: 1.5,
        backgroundColor: COLORS.borderDark,
        marginHorizontal: 10,
    },
    viewCountContainer: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    viewCountText: {
        fontSize: 13,
        color: COLORS.textSecondary,
        marginLeft: 4,
        fontWeight: '500',
    },
    title: {
        fontSize: 20,
        lineHeight: 28,
        fontWeight: '800',
        color: '#111111',
        marginBottom: 12,
        fontFamily: 'system-ui, -apple-system, sans-serif',
        letterSpacing: -0.5,
    },
    titleFeatured: {
        fontSize: 32,
        lineHeight: 40,
        fontWeight: '800',
        color: '#111111',
        marginBottom: 16,
        fontFamily: 'Georgia, serif', // Adding serif option for massive feature titles
        letterSpacing: -0.5,
    },
    excerpt: {
        fontSize: 15,
        lineHeight: 24,
        color: '#555555',
        fontFamily: 'system-ui, -apple-system, sans-serif',
    },
    footerContainer: {
        paddingHorizontal: 0,
        paddingTop: 16,
        flexDirection: 'row',
        alignItems: 'center',
        justifyContent: 'space-between',
    },
});

export default ArticleCard;
