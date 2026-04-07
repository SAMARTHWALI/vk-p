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
                } else {
                    setArticles(prev => [...prev, ...newArticles]);
                }

                if (newArticles.length < 10) {
                    setHasMore(false);
                }
            }
        } catch (error) {
            console.error('Error fetching feed:', error);
        } finally {
            setLoading(false);
            setRefreshing(false);
        }
    }, [feedType]);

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
            <Text style={styles.greetingText}>{greeting}, Reader 👋</Text>
            
            {featuredArticle && (
                <View style={styles.heroSection}>
                    <ArticleCard
                        article={featuredArticle}
                        onPress={() => handleArticlePress(featuredArticle)}
                        isFeatured={true}
                    />
                </View>
            )}
            
            {feedType === 'latest' && <Text style={styles.sectionTitle}>Latest News</Text>}
            {feedType === 'trending' && <Text style={styles.sectionTitle}>Trending Stories</Text>}
            {feedType === 'recommended' && <Text style={styles.sectionTitle}>Recommended For You</Text>}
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
        backgroundColor: COLORS.background, // #FAFAFA
    },
    contentContainer: {
        flex: 1,
        maxWidth: 1200, // Expanded for Magazine layout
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
        paddingHorizontal: SIZES.spacing_md, // 16px
        paddingVertical: SIZES.spacing_lg, // 24px
    },
    columnWrapper: {
        justifyContent: 'flex-start',
        marginHorizontal: -10, // counteract item padding
    },
    gridItem: {
        paddingHorizontal: 10,
        marginBottom: 20,
    },
    listItem: {
        width: '100%',
        paddingBottom: 0,
    },
    heroSection: {
        marginTop: 16,
        marginBottom: 32,
    },
    listHeader: {
        marginBottom: SIZES.spacing_lg,
    },
    greetingText: {
        fontSize: 32,
        fontWeight: '800',
        color: COLORS.textPrimary,
        marginBottom: 8,
        fontFamily: 'Poppins-Bold',
        letterSpacing: -1,
    },
    sectionTitle: {
        fontSize: 14,
        fontWeight: '700',
        color: COLORS.primary,
        textTransform: 'uppercase',
        letterSpacing: 2,
        fontFamily: 'Poppins-Medium',
    },
    footerLoader: {
        paddingVertical: SIZES.spacing_lg,
        alignItems: 'center',
    },
    emptyText: {
        fontSize: 18,
        color: COLORS.textSecondary,
        fontWeight: '600',
    },
    subEmptyText: {
        fontSize: 14,
        color: COLORS.textTertiary,
        marginTop: SIZES.spacing_sm,
    },
});

export default HomeScreen;
