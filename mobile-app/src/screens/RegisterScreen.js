import React, { useState } from 'react';
import {
    View,
    Text,
    TextInput,
    TouchableOpacity,
    StyleSheet,
    ActivityIndicator,
    Alert,
    Platform,
    KeyboardAvoidingView,
    ScrollView
} from 'react-native';
import axios from 'axios';
import { API_CONFIG } from '../config/api';
import { StorageService } from '../utils/storage';
import { theme } from '../config/theme';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';

const RegisterScreen = ({ navigation }) => {
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [loading, setLoading] = useState(false);

    const handleRegister = async () => {
        if (!name || !email || !password) {
            Alert.alert('Error', 'Please fill in all fields');
            return;
        }

        if (password.length < 6) {
            Alert.alert('Error', 'Password must be at least 6 characters');
            return;
        }

        setLoading(true);
        try {
            // Get browser token to migrate history
            const browserToken = await StorageService.getBrowserToken();

            const response = await axios.post(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.USER_REGISTER}`, {
                name,
                email,
                password,
                browser_token: browserToken // Migrate guest data
            });

            if (response.data.success) {
                const { token, user_id, name: userName, email: userEmail } = response.data.data;

                // Save User Data
                await StorageService.saveUserInfo({
                    id: user_id,
                    name: userName,
                    email: userEmail,
                    token
                });

                Alert.alert('Success', 'Account created successfully!', [
                    {
                        text: 'OK', onPress: () => navigation.reset({
                            index: 0,
                            routes: [{ name: 'Main' }],
                        })
                    }
                ]);
            }
        } catch (error) {
            console.error('Registration error:', error);
            const msg = error.response?.data?.error?.message || 'Registration failed.';
            Alert.alert('Registration Failed', msg);
        } finally {
            setLoading(false);
        }
    };

    return (
        <KeyboardAvoidingView
            behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
            style={styles.container}
        >
            <ScrollView contentContainerStyle={styles.scrollContent}>
                {navigation.canGoBack() && (
                    <TouchableOpacity 
                        style={styles.backButton} 
                        onPress={() => navigation.goBack()}
                    >
                        <VectorIcon name="arrow-back" size={24} color={theme.colors.text} />
                    </TouchableOpacity>
                )}
                <View style={styles.header}>
                    <Text style={styles.title}>Create Account</Text>
                    <Text style={styles.subtitle}>Join Vishva Kannada Naadi</Text>
                </View>

                <View style={styles.form}>
                    <View style={styles.inputGroup}>
                        <Text style={styles.label}>Full Name</Text>
                        <TextInput
                            style={styles.input}
                            placeholder="Enter your name"
                            value={name}
                            onChangeText={setName}
                        />
                    </View>

                    <View style={styles.inputGroup}>
                        <Text style={styles.label}>Email Address</Text>
                        <TextInput
                            style={styles.input}
                            placeholder="Enter your email"
                            value={email}
                            onChangeText={setEmail}
                            keyboardType="email-address"
                            autoCapitalize="none"
                        />
                    </View>

                    <View style={styles.inputGroup}>
                        <Text style={styles.label}>Password</Text>
                        <TextInput
                            style={styles.input}
                            placeholder="Create a password (min 6 chars)"
                            value={password}
                            onChangeText={setPassword}
                            secureTextEntry
                        />
                    </View>

                    <TouchableOpacity
                        style={styles.button}
                        onPress={handleRegister}
                        disabled={loading}
                    >
                        {loading ? (
                            <ActivityIndicator color="#fff" />
                        ) : (
                            <Text style={styles.buttonText}>Sign Up</Text>
                        )}
                    </TouchableOpacity>

                    <View style={styles.footer}>
                        <Text style={styles.footerText}>Already have an account? </Text>
                        <TouchableOpacity onPress={() => navigation.navigate('Login')}>
                            <Text style={styles.link}>Sign In</Text>
                        </TouchableOpacity>
                    </View>
                </View>
            </ScrollView>
        </KeyboardAvoidingView>
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: theme.colors.surface,
    },
    scrollContent: {
        flexGrow: 1,
        justifyContent: 'center',
        padding: 24,
        position: 'relative',
    },
    backButton: {
        position: 'absolute',
        top: 24,
        left: 24,
        zIndex: 10,
        padding: 8,
    },
    header: {
        marginBottom: 40,
        alignItems: 'center',
    },
    title: {
        ...theme.typography.h1,
        fontSize: 28,
        color: theme.colors.primary,
        marginBottom: 8,
    },
    subtitle: {
        fontSize: 16,
        color: theme.colors.textSecondary,
    },
    form: {
        width: '100%',
        maxWidth: 400,
        alignSelf: 'center',
    },
    inputGroup: {
        marginBottom: 20,
    },
    label: {
        fontSize: 14,
        fontWeight: 'bold',
        color: theme.colors.text,
        marginBottom: 8,
    },
    input: {
        backgroundColor: theme.colors.background,
        borderRadius: theme.borderRadius.m,
        padding: 12,
        fontSize: 16,
        borderWidth: 1,
        borderColor: theme.colors.border,
    },
    button: {
        backgroundColor: theme.colors.secondary, // Yellow for Primary Action here
        borderRadius: theme.borderRadius.m,
        padding: 16,
        alignItems: 'center',
        marginTop: 10,
        ...theme.shadows.small,
    },
    buttonText: {
        color: theme.colors.text, // Dark text on Yellow
        fontWeight: 'bold',
        fontSize: 16,
    },
    footer: {
        flexDirection: 'row',
        justifyContent: 'center',
        marginTop: 24,
    },
    footerText: {
        color: theme.colors.textSecondary,
        fontSize: 14,
    },
    link: {
        color: theme.colors.primary,
        fontWeight: 'bold',
        fontSize: 14,
    }
});

export default RegisterScreen;
