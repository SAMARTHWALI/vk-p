import React, { useState, useEffect, useCallback } from 'react';
import {
    View,
    FlatList,
    StyleSheet,
    ActivityIndicator,
    RefreshControl,
    Text,
    Platform,
    StatusBar,
    useWindowDimensions
} from 'react-native';
import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from '../utils/storage';
import ArticleCard from '../components/ArticleCard';
import Header from '../components/Header';
import { COLORS, SIZES, FONTS } from '../constants/theme';

const HomeScreen = ({ route, navigation }) => {
    const [articles, setArticles] = useState([]);
    const [loading, setLoading] = useState(true);
    const [refreshing, setRefreshing] = useState(false);
    const [page, setPage] = useState(1);
    const [hasMore, setHasMore] = useState(true);
    const [greeting, setGreeting] = useState('Welcome Back');

    const feedType = route?.params?.feedType || 'recommended';

    const fetchFeed = useCallback(async (pageNum = 1, shouldRefresh = false) => {
        try {
            // 1. Initial fast-paint via Cache
            if (pageNum === 1 && shouldRefresh && articles.length === 0) {
                const cached = await StorageService.getCachedFeed();
                if (cached && cached.length > 0) {
                    setArticles(cached);
                    setLoading(false);
                }
            }

            const browserToken = await StorageService.getBrowserToken();

            const params = {
                browser_token: browserToken,
                page: pageNum,
                limit: 10
            };
            if (feedType !== 'recommended') {
                params.type = feedType;
            }

            const response = await axios.get(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.FEED}`, {
                params: params
            });

            if (response.data.success) {
                const newArticles = response.data.data?.articles || [];

                if (shouldRefresh) {
                    setArticles(newArticles);
                    // Update cache for initial page
                    if (pageNum === 1) StorageService.setCachedFeed(newArticles);
                } else {
                    setArticles(prev => {
                        const updated = [...prev, ...newArticles];
                        return updated;
                    });
                }

                if (newArticles.length < 10) {
                    setHasMore(false);
                }
            }
        } catch (error) {
            console.error('Error fetching feed:', error);
            // It hit an offline state or error. We retain what we have seamlessly.
        } finally {
            setLoading(false);
            setRefreshing(false);
        }
    }, [feedType, articles.length]);

    // Use focus effect to refresh feed when user returns from detail screen
    const { useFocusEffect } = require('@react-navigation/native');
    useFocusEffect(
        useCallback(() => {
            fetchFeed(1, true);
        }, [fetchFeed, feedType])
    );

    useEffect(() => {
        const hour = new Date().getHours();
        if (hour < 12) setGreeting('Good Morning');
        else if (hour < 18) setGreeting('Good Afternoon');
        else setGreeting('Good Evening');
    }, []);

    const handleRefresh = () => {
        setRefreshing(true);
        setPage(1);
        setHasMore(true);
        fetchFeed(1, true);
    };

    const handleLoadMore = () => {
        if (!loading && hasMore) {
            const nextPage = page + 1;
            setPage(nextPage);
            fetchFeed(nextPage, false);
        }
    };

    const handleArticlePress = (article) => {
        navigation.navigate('ArticleDetail', {
            articleId: article.id,
            title: article.title
        });
    };

    const renderFooter = () => {
        if (!loading) return null;
        return (
            <View style={styles.footerLoader}>
                <ActivityIndicator size="small" color={COLORS.primary} />
            </View>
        );
    };

    const { width } = useWindowDimensions();
    const isWeb = Platform.OS === 'web';
    const numColumns = isWeb ? (width > 1024 ? 3 : width > 768 ? 2 : 1) : 1;

    const featuredArticle = isWeb && numColumns > 1 && articles.length > 0 ? articles[0] : null;
    const listData = (isWeb && numColumns > 1 && articles.length > 0) ? articles.slice(1) : articles;

    const renderHeader = () => (
        <View style={styles.listHeader}>
            <View style={styles.mastheadDateHeader}>
                <Text style={styles.greetingText}>THE DAILY DIGEST</Text>
                <View style={styles.mastheadStats}>
                   <Text style={styles.statsText}>{articles.length} STORIES TODAY</Text>
                </View>
            </View>
            
            {featuredArticle && (
                <View style={styles.heroSection}>
                    <ArticleCard
                        article={featuredArticle}
                        onPress={() => handleArticlePress(featuredArticle)}
                        isFeatured={true}
                    />
                </View>
            )}
            
            <View style={styles.sectionDivider}>
                <View style={styles.dividerLine} />
                {feedType === 'latest' && <Text style={styles.sectionTitle}>LATEST UPDATES</Text>}
                {feedType === 'trending' && <Text style={styles.sectionTitle}>TRENDING NOW</Text>}
                {feedType === 'recommended' && <Text style={styles.sectionTitle}>EDITOR'S PICKS</Text>}
                <View style={styles.dividerLine} />
            </View>
        </View>
    );

    if (loading && page === 1) {
        return (
            <View style={styles.container}>
                {Platform.OS !== 'web' && <Header title="Vishva Kannada Naadi" />}
                <View style={styles.centerContainer}>
                    <ActivityIndicator size="large" color={COLORS.primary} />
                </View>
            </View>
        );
    }

    return (
        <View style={styles.container}>
            {Platform.OS !== 'web' && (
                <Header
                    title="Vishva Kannada Naadi"
                    showSearch
                    onSearchPress={() => { }}
                    showProfile
                    onProfilePress={() => navigation.navigate('ProfileTab')}
                />
            )}

            <View style={styles.contentContainer}>
                <FlatList
                    key={numColumns} // Force re-render when columns change
                    data={listData}
                    numColumns={numColumns}
                    columnWrapperStyle={numColumns > 1 ? styles.columnWrapper : null}
                    renderItem={({ item }) => (
                        <View style={[
                            numColumns > 1 ? styles.gridItem : styles.listItem,
                            numColumns > 1 && { width: `${100 / numColumns}%` }
                        ]}>
                            <ArticleCard
                                article={item}
                                onPress={() => handleArticlePress(item)}
                                isFeatured={false}
                            />
                        </View>
                    )}
                    keyExtractor={(item) => item.id.toString()}
                    contentContainerStyle={styles.list}
                    ListHeaderComponent={renderHeader}
                    refreshControl={
                        <RefreshControl
                            refreshing={refreshing}
                            onRefresh={handleRefresh}
                            colors={[COLORS.primary]}
                            tintColor={COLORS.primary}
                        />
                    }
                    onEndReached={handleLoadMore}
                    onEndReachedThreshold={0.5}
                    ListFooterComponent={renderFooter}
                    ListEmptyComponent={
                        !loading && (
                            <View style={styles.centerContainer}>
                                <Text style={styles.emptyText}>No articles found.</Text>
                                <Text style={styles.subEmptyText}>Try selecting different categories.</Text>
                            </View>
                        )
                    }
                    removeClippedSubviews={true}
                    maxToRenderPerBatch={5}
                />
            </View>
        </View>
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: COLORS.background, // #FFFFFF
    },
    contentContainer: {
        flex: 1,
        maxWidth: 1300, 
        width: '100%',
        alignSelf: 'center',
    },
    centerContainer: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center',
        padding: SIZES.spacing_lg,
        height: 400,
    },
    list: {
        paddingHorizontal: SIZES.spacing_md,
        paddingVertical: SIZES.spacing_xl,
    },
    columnWrapper: {
        justifyContent: 'flex-start',
    },
    gridItem: {
        paddingHorizontal: 15,
        marginBottom: 30,
    },
    listItem: {
        width: '100%',
        paddingBottom: 0,
    },
    heroSection: {
        marginTop: 0,
        marginBottom: 48,
    },
    listHeader: {
        marginBottom: SIZES.spacing_xl,
    },
    mastheadDateHeader: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'baseline',
        borderBottomWidth: 1,
        borderBottomColor: COLORS.border,
        paddingBottom: 15,
        marginBottom: 40,
    },
    greetingText: {
        fontSize: 24,
        fontWeight: '900',
        color: COLORS.textPrimary,
        fontFamily: 'Playfair Display',
        letterSpacing: 2,
    },
    mastheadStats: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    statsText: {
        fontSize: 11,
        fontWeight: '800',
        color: COLORS.textTertiary,
        letterSpacing: 1.5,
    },
    sectionDivider: {
        flexDirection: 'row',
        alignItems: 'center',
        marginVertical: 40,
    },
    dividerLine: {
        flex: 1,
        height: 1,
        backgroundColor: COLORS.border,
    },
    sectionTitle: {
        fontSize: 13,
        fontWeight: '900',
        color: COLORS.textPrimary,
        textTransform: 'uppercase',
        letterSpacing: 4,
        paddingHorizontal: 25,
        fontFamily: 'Inter',
    },
    footerLoader: {
        paddingVertical: SIZES.spacing_lg,
        alignItems: 'center',
    },
    emptyText: {
        fontSize: 18,
        color: COLORS.textSecondary,
        fontFamily: 'Playfair Display',
        fontWeight: '700',
    },
    subEmptyText: {
        fontSize: 14,
        color: COLORS.textTertiary,
        marginTop: SIZES.spacing_sm,
        fontFamily: 'Inter',
    },
});

export default HomeScreen;
