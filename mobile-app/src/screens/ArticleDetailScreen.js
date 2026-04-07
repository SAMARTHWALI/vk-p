import React, { useState, useEffect } from 'react';
import {
    View,
    Text,
    StyleSheet,
    Image,
    ScrollView,
    ActivityIndicator,
    Share,
    Platform,
    TouchableOpacity,
    StatusBar
} from 'react-native';
import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from '../utils/storage';
import { TrackingService } from '../utils/tracking';
import LikeButton from '../components/LikeButton';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';
import { getRandomImage, getImageUrl } from '../utils/images';

const ArticleDetailScreen = ({ route, navigation }) => {
    const { articleId, title } = route.params; // Get ID and Title immediately
    const [article, setArticle] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [randomImg, setRandomImg] = useState(null);

    useEffect(() => {
        // Set a random image immediately to avoid pop-in
        setRandomImg(getRandomImage('general'));
        fetchArticleDetails();
    }, [articleId]);

    const fetchArticleDetails = async () => {
        try {
            setLoading(true);
            const browserToken = await StorageService.getBrowserToken();

            const response = await axios.get(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.ARTICLE_DETAIL}`, {
                params: {
                    id: articleId,
                    browser_token: browserToken
                }
            });

            if (response.data.success) {
                const data = response.data.data;
                setArticle(data);

                // If article has no image, pick one based on category
                if (!data.featured_image || data.featured_image.includes('placeholder')) {
                    setRandomImg(getRandomImage(data.category_name));
                }

                // Log View — only once per user per article (local + server deduplication)
                const alreadyViewed = await StorageService.hasViewedArticle(articleId);
                if (!alreadyViewed) {
                    axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.ARTICLE_VIEW}`, {
                        browser_token: browserToken,
                        article_id: articleId,
                        platform: Platform.OS === 'web' ? 'web' : 'app'
                    }).then(viewResp => {
                        if (viewResp.data.success && viewResp.data.data.view_count !== undefined) {
                            setArticle(prev => ({
                                ...prev,
                                view_count: viewResp.data.data.view_count
                            }));
                        }
                        // Cache locally so we never send this request again for this article
                        StorageService.markArticleViewed(articleId);
                    }).catch(err => console.log('View log error:', err));
                }

                TrackingService.logArticleView(articleId);
            } else {
                setError('Failed to load article details.');
            }

        } catch (error) {
            console.error('Error loading article:', error);
            setError('Error loading article. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    const handleShare = async () => {
        try {
            await Share.share({
                message: `Check out this article: ${article?.title || title}`,
            });
        } catch (error) {
            console.log(error);
        }
    };

    if (loading) {
        return (
            <View style={styles.centerContainer}>
                <ActivityIndicator size="large" color={COLORS.primary} />
            </View>
        );
    }

    if (error || !article) {
        return (
            <View style={styles.centerContainer}>
                <Text style={styles.errorText}>{error || 'Article not found'}</Text>
                <TouchableOpacity style={styles.retryButton} onPress={fetchArticleDetails}>
                    <Text style={styles.retryText}>Retry</Text>
                </TouchableOpacity>
            </View>
        );
    }

    const isWeb = Platform.OS === 'web';
    
    // Determine Image (only use real images on Web)
    const displayImage = article.featured_image && !article.featured_image.includes('placeholder')
        ? getImageUrl(article.featured_image) 
        : null;

    if (isWeb) {
        return (
            <View style={{ flex: 1, backgroundColor: COLORS.surface }}>
                <ScrollView contentContainerStyle={styles.webScrollViewContent}>
                    <View style={styles.webArticleContainer}>
                        
                        {/* Meta Under Title */}
                        <View style={styles.webMetaHeader}>
                            <Text style={styles.webCategoryText}>{article.category_name || 'News'}</Text>
                        </View>

                        {/* Title First */}
                        <Text style={styles.webTitle}>{article.title}</Text>
                        
                        <View style={styles.webActionBar}>
                            <View style={{flexDirection: 'row', alignItems: 'center'}}>
                                <Text style={styles.webAuthorDate}>By Vishva Kannada Naadi</Text>
                                <View style={styles.dotSeparator} />
                                <Text style={styles.webAuthorDate}>
                                    {new Date(article.created_at).toLocaleDateString(undefined, {
                                        year: 'numeric', month: 'long', day: 'numeric'
                                    })}
                                </Text>
                            </View>
                            <View style={styles.actionRight}>
                                <LikeButton
                                    articleId={article.id}
                                    initialCount={article.like_count}
                                    initialLiked={article.is_liked}
                                    size={20}
                                />
                                <TouchableOpacity onPress={handleShare} style={styles.iconButton}>
                                    <VectorIcon name="share" size={20} color={COLORS.textSecondary} />
                                </TouchableOpacity>
                            </View>
                        </View>

                        <View style={styles.webDivider} />

                        {/* Inline Image */}
                        {displayImage && (
                            <View style={styles.webInlineImageContainer}>
                                <Image source={{ uri: displayImage }} style={styles.webInlineImage} resizeMode="cover" />
                            </View>
                        )}

                        {/* Content */}
                        <Text style={styles.webContent}>
                            {article.content
                                ? article.content.replace(/<[^>]*>?/gm, '')
                                : 'No content available for this article.'}
                        </Text>
                    </View>
                </ScrollView>
            </View>
        );
    }

    // --- NATIVE MOBILE APP LAYOUT ---
    const nativeDisplayImage = displayImage || randomImg;

    return (
        <ScrollView style={styles.container} contentContainerStyle={{ flexGrow: 1 }}>
            <StatusBar translucent backgroundColor="transparent" />

            {/* Header Image with Gradient or Overlay */}
            <View style={styles.imageContainer}>
                <Image
                    source={{ uri: nativeDisplayImage }}
                    style={styles.image}
                    resizeMode="cover"
                />
                <View style={styles.imageOverlay} />

                <TouchableOpacity
                    style={styles.backButton}
                    onPress={() => navigation.goBack()}
                >
                    <VectorIcon name="arrow-back" size={24} color={COLORS.white} />
                </TouchableOpacity>
            </View>

            <View style={styles.contentContainer}>
                {/* Category & Date */}
                <View style={styles.metaHeader}>
                    <View style={styles.categoryBadge}>
                        <Text style={styles.categoryText}>{article.category_name || 'News'}</Text>
                    </View>
                    <Text style={styles.date}>
                        {new Date(article.created_at).toLocaleDateString(undefined, {
                            year: 'numeric', month: 'long', day: 'numeric'
                        })}
                    </Text>
                </View>

                {/* Title */}
                <Text style={styles.title}>{article.title}</Text>

                {/* User Actions Bar */}
                <View style={styles.actionBar}>
                    <View style={styles.actionLeft}>
                        <Text style={styles.sourceText}>By Vishva Kannada Naadi</Text>
                    </View>
                    <View style={styles.actionRight}>
                        <LikeButton
                            articleId={article.id}
                            initialCount={article.like_count}
                            initialLiked={article.is_liked}
                            size={24}
                        />
                        <TouchableOpacity onPress={handleShare} style={styles.iconButton}>
                            <VectorIcon name="share" size={24} color={COLORS.textSecondary} />
                        </TouchableOpacity>
                    </View>
                </View>

                <View style={styles.divider} />

                {/* Content */}
                <Text style={styles.content}>
                    {article.content
                        ? article.content.replace(/<[^>]*>?/gm, '')
                        : 'No content available for this article.'}
                </Text>

                {/* Bottom Spacer */}
                <View style={{ height: 40 }} />
            </View>
        </ScrollView>
    );
};

const styles = StyleSheet.create({
    webScrollViewContent: {
        paddingVertical: 40,
        paddingHorizontal: 20,
        alignItems: 'center',
    },
    webArticleContainer: {
        width: '100%',
        maxWidth: 800,
        backgroundColor: COLORS.surface,
        paddingVertical: 20,
    },
    webMetaHeader: {
        flexDirection: 'row',
        alignItems: 'center',
        marginBottom: 16,
    },
    webCategoryText: {
        color: '#d32f2f',
        fontSize: 14,
        fontWeight: '800',
        textTransform: 'uppercase',
        letterSpacing: 1,
        fontFamily: 'system-ui, -apple-system, sans-serif',
    },
    webTitle: {
        fontSize: 48,
        lineHeight: 56,
        fontWeight: '800',
        color: '#111',
        marginBottom: 24,
        fontFamily: 'Georgia, serif',
    },
    webActionBar: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        marginBottom: 24,
    },
    webAuthorDate: {
        fontSize: 14,
        color: COLORS.textSecondary,
        fontWeight: '500',
        fontFamily: 'system-ui, -apple-system, sans-serif',
    },
    dotSeparator: {
        width: 4,
        height: 4,
        borderRadius: 2,
        backgroundColor: COLORS.textTertiary,
        marginHorizontal: 12,
    },
    webDivider: {
        height: 1,
        backgroundColor: 'rgba(0,0,0,0.1)',
        marginBottom: 32,
    },
    webInlineImageContainer: {
        width: '100%',
        aspectRatio: 16 / 9,
        marginBottom: 32,
        backgroundColor: COLORS.surfaceDark,
    },
    webInlineImage: {
        width: '100%',
        height: '100%',
    },
    webContent: {
        fontSize: 20,
        lineHeight: 34,
        color: '#333',
        fontFamily: 'Georgia, serif',
    },
    container: {
        flex: 1,
        backgroundColor: COLORS.background,
    },
    centerContainer: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center',
        backgroundColor: COLORS.background,
    },
    imageContainer: {
        height: 350, // Taller image
        width: '100%',
        position: 'relative',
    },
    image: {
        width: '100%',
        height: '100%',
        backgroundColor: COLORS.surfaceDark,
    },
    imageOverlay: {
        ...StyleSheet.absoluteFillObject,
        backgroundColor: 'rgba(0,0,0,0.2)', // Gentle overlay for back button contrast
    },
    backButton: {
        position: 'absolute',
        top: Platform.OS === 'web' ? 20 : 50,
        left: 20,
        width: 40,
        height: 40,
        borderRadius: 20,
        backgroundColor: 'rgba(0,0,0,0.5)',
        justifyContent: 'center',
        alignItems: 'center',
        zIndex: 10,
    },
    contentContainer: {
        flex: 1,
        marginTop: -40,
        borderTopLeftRadius: 30,
        borderTopRightRadius: 30,
        backgroundColor: COLORS.surface,
        paddingHorizontal: Platform.OS === 'web' ? 40 : 24, // More padding on web
        paddingTop: 30,
        ...SHADOWS.dark, // Enhanced shadow
        maxWidth: 800, // Tighter width for better reading
        width: '100%',
        alignSelf: 'center',
        minHeight: 500, // Ensure it looks substantial
    },
    metaHeader: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        marginBottom: 16,
    },
    categoryBadge: {
        backgroundColor: COLORS.secondary, // Yellow
        paddingHorizontal: 16,
        paddingVertical: 6,
        borderRadius: SIZES.radius_lg,
    },
    categoryText: {
        color: COLORS.textPrimary,
        fontSize: 12,
        fontWeight: 'bold',
        textTransform: 'uppercase',
    },
    date: {
        color: COLORS.textSecondary,
        fontSize: 14,
        fontWeight: '500',
    },
    title: {
        ...FONTS.h1, // Use theme H1
        fontSize: 28,
        color: COLORS.textPrimary,
        marginBottom: 20,
        lineHeight: 36,
    },
    actionBar: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        marginBottom: 24,
    },
    sourceText: {
        color: COLORS.textSecondary,
        fontSize: 14,
        fontStyle: 'italic',
    },
    actionRight: {
        flexDirection: 'row',
        alignItems: 'center',
        gap: 16,
    },
    iconButton: {
        padding: 8,
        backgroundColor: COLORS.background,
        borderRadius: 50,
        marginLeft: 16,
    },
    divider: {
        height: 1,
        backgroundColor: COLORS.border,
        marginBottom: 24,
    },
    content: {
        ...FONTS.body1,
        fontSize: 18,
        lineHeight: 32, // Better readability
        color: COLORS.textPrimary,
        fontFamily: Platform.OS === 'web' ? 'Georgia, serif' : FONTS.body1.fontFamily, // Better reading font on web
    },
    errorText: {
        color: COLORS.error,
        fontSize: 16,
        marginBottom: 16,
    },
    retryButton: {
        paddingHorizontal: 24,
        paddingVertical: 12,
        backgroundColor: COLORS.primary,
        borderRadius: 8,
    },
    retryText: {
        color: COLORS.white,
        fontWeight: 'bold',
    }
});

export default ArticleDetailScreen;
