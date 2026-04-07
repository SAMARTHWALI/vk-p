import React, { useState, useEffect } from 'react';
import {
    View,
    Text,
    StyleSheet,
    FlatList,
    TouchableOpacity,
    ActivityIndicator,
    Alert,
    SafeAreaView,
    Platform
} from 'react-native';
import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from '../utils/storage';
import { TrackingService } from '../utils/tracking';
import CategoryCard from '../components/CategoryCard';
import { COLORS, SIZES, FONTS, SHADOWS } from '../constants/theme';

const CategorySelectionScreen = ({ navigation }) => {
    const [categories, setCategories] = useState([]);
    const [selectedIds, setSelectedIds] = useState([]);
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        fetchCategories();
    }, []);

    const fetchCategories = async () => {
        try {
            // 1. Fetch all categories
            const response = await axios.get(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.CATEGORIES_LIST}`);
            if (response.data.success) {
                setCategories(response.data.data.categories);
            }

            // 2. Fetch existing preferences if any
            const browserToken = await StorageService.getBrowserToken();
            if (browserToken) {
                console.log('Fetching preferences for token:', browserToken);
                const prefResponse = await axios.get(
                    `${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GET_CATEGORIES}`,
                    { params: { browser_token: browserToken } }
                );
                
                if (prefResponse.data.success && prefResponse.data.data.category_ids) {
                    console.log('Found existing preferences:', prefResponse.data.data.category_ids);
                    setSelectedIds(prefResponse.data.data.category_ids);
                }
            }
        } catch (error) {
            console.error('Error fetching categories or preferences:', error);
            Alert.alert('Error', 'Failed to load categories. Please check your internet connection.');
        } finally {
            setLoading(false);
        }
    };

    const toggleSelection = (id) => {
        if (selectedIds.includes(id)) {
            setSelectedIds(selectedIds.filter(catId => catId !== id));
        } else {
            setSelectedIds([...selectedIds, id]);
        }
    };

    const handleContinue = async () => {
        console.log('handleContinue called with selectedIds:', selectedIds);

        if (selectedIds.length === 0) {
            const message = 'Please select at least one category to continue.';
            if (Platform.OS === 'web') {
                window.alert(message);
            } else {
                Alert.alert('Selection Required', message);
            }
            return;
        }

        setSubmitting(true);
        console.log('Starting API calls...');

        try {
            // 1. Generate/Get Guest Token
            let browserToken = await StorageService.getBrowserToken();
            console.log('Existing browser token:', browserToken);

            if (!browserToken) {
                console.log('No token found, registering new token...');
                // Call Register Token API
                const platform = Platform.OS === 'web' ? 'web' : 'app';
                const tokenResponse = await axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GUEST_REGISTER}`, {
                    platform: platform,
                    device_type: Platform.OS === 'web' ? 'desktop' : 'mobile',
                    os: Platform.OS
                });

                console.log('Token response:', tokenResponse.data);

                if (tokenResponse.data.success) {
                    browserToken = tokenResponse.data.data.browser_token;
                    await StorageService.setBrowserToken(browserToken);
                    console.log('New token saved:', browserToken);
                } else {
                    throw new Error('Failed to generate token');
                }
            }

            // 2. Save Preferences
            console.log('Saving categories:', selectedIds);
            const saveResponse = await axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.SAVE_CATEGORIES}`, {
                browser_token: browserToken,
                category_ids: selectedIds,
                is_initial: true,
                platform: Platform.OS === 'web' ? 'web' : 'app'
            });

            console.log('Save response:', saveResponse.data);

            if (saveResponse.data.success) {
                // 3. Save locally for quick access
                await StorageService.setSelectedCategories(selectedIds);
                console.log('Categories saved to local storage');

                // 4. Log Action
                selectedIds.forEach(id => TrackingService.logCategorySelect(id));

                // 5. Navigate Home
                console.log('Navigating to Main...');
                navigation.replace('Main');
            } else {
                throw new Error(saveResponse.data.message || 'Failed to save categories');
            }

        } catch (error) {
            console.error('Error saving preferences:', error);
            console.error('Error details:', error.response?.data || error.message);
            console.error('Full error:', JSON.stringify(error, null, 2));

            const errorMessage = `Failed to save your preferences. ${error.response?.data?.message || error.message || 'Please try again.'}`;
            if (Platform.OS === 'web') {
                window.alert(errorMessage);
            } else {
                Alert.alert('Error', errorMessage);
            }
        } finally {
            setSubmitting(false);
        }
    };

    const renderItem = ({ item }) => (
        <CategoryCard
            category={item}
            isSelected={selectedIds.includes(item.id)}
            onPress={() => toggleSelection(item.id)}
        />
    );

    return (
        <SafeAreaView style={styles.container}>
            <View style={styles.header}>
                <Text style={styles.title}>Personalize Your Feed</Text>
                <Text style={styles.subtitle}>Select topics you are interested in</Text>
            </View>

            {loading ? (
                <ActivityIndicator size="large" color={COLORS.primary} style={styles.loader} />
            ) : (
                <FlatList
                    data={categories}
                    renderItem={renderItem}
                    keyExtractor={item => item.id.toString()}
                    numColumns={2}
                    contentContainerStyle={styles.listContainer}
                />
            )}

            <View style={styles.footer}>
                <TouchableOpacity
                    style={[styles.button, selectedIds.length === 0 && styles.buttonDisabled]}
                    onPress={() => {
                        console.log('Continue button pressed, selected:', selectedIds);
                        handleContinue();
                    }}
                    disabled={submitting}
                >
                    {submitting ? (
                        <ActivityIndicator color={COLORS.white} />
                    ) : (
                        <Text style={styles.buttonText}>
                            Continue {selectedIds.length > 0 && `(${selectedIds.length})`}
                        </Text>
                    )}
                </TouchableOpacity>
            </View>
        </SafeAreaView>
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: 'transparent',
    },
    header: {
        padding: SIZES.padding_lg,
        paddingTop: SIZES.padding_lg * 2,
        alignItems: 'center',
        maxWidth: SIZES.containerWidth,
        width: '100%',
        alignSelf: 'center',
    },
    title: {
        fontSize: 32,
        fontWeight: '800',
        color: COLORS.textPrimary,
        marginBottom: 12,
        textAlign: 'center',
        fontFamily: 'Poppins-Bold',
        letterSpacing: -1,
    },
    subtitle: {
        fontSize: 16,
        color: COLORS.textSecondary,
        textAlign: 'center',
        maxWidth: 400,
        lineHeight: 24,
    },
    loader: {
        flex: 1,
    },
    listContainer: {
        padding: SIZES.padding_md,
        paddingBottom: 140,
        maxWidth: SIZES.containerWidth,
        width: '100%',
        alignSelf: 'center',
    },
    footer: {
        position: 'absolute',
        bottom: 0,
        left: 0,
        right: 0,
        padding: SIZES.padding_lg,
        backgroundColor: 'rgba(255, 255, 255, 0.8)',
        borderTopWidth: 1,
        borderTopColor: 'rgba(211, 47, 47, 0.1)',
        backdropFilter: 'blur(20px)',
        WebkitBackdropFilter: 'blur(20px)',
        zIndex: 10,
    },
    button: {
        backgroundColor: COLORS.primary,
        paddingVertical: 18,
        borderRadius: SIZES.radius_lg,
        alignItems: 'center',
        maxWidth: SIZES.containerWidth,
        width: '100%',
        alignSelf: 'center',
        ...SHADOWS.medium,
        transition: 'transform 0.2s ease',
    },
    buttonDisabled: {
        backgroundColor: COLORS.border,
        opacity: 0.5,
    },
    buttonText: {
        color: COLORS.white,
        fontSize: 18,
        fontWeight: '700',
        letterSpacing: 0.5,
    },
});

export default CategorySelectionScreen;
