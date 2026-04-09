import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import VectorIcon from 'react-native-vector-icons/MaterialIcons';

// Screens
import WebNavbar from '../components/WebNavbar';
import { View, Platform } from 'react-native';
import SplashScreen from '../screens/SplashScreen';
import CategorySelectionScreen from '../screens/CategorySelectionScreen';
import HomeScreen from '../screens/HomeScreen';
import ArticleDetailScreen from '../screens/ArticleDetailScreen';
import LoginScreen from '../screens/LoginScreen';
import RegisterScreen from '../screens/RegisterScreen';
import ProfileScreen from '../screens/ProfileScreen';

const Stack = createNativeStackNavigator();
const Tab = createBottomTabNavigator();

// Bottom Tab Navigator for Main Flow
function MainTabNavigator() {
    return (
        <Tab.Navigator
            screenOptions={({ route }) => ({
                tabBarIcon: ({ focused, color, size }) => {
                    let iconName;

                    if (route.name === 'HomeTab') {
                        iconName = 'home';
                    } else if (route.name === 'ProfileTab') {
                        iconName = 'person';
                    }

                    return <VectorIcon name={iconName} size={size} color={color} />;
                },
                tabBarActiveTintColor: '#E63946',
                tabBarInactiveTintColor: 'gray',
                headerShown: false,
                tabBarStyle: {
                    display: Platform.OS === 'web' ? 'none' : 'flex',
                    borderTopColor: '#DEE2E6',
                    elevation: 10,
                    height: 60,
                    paddingBottom: 8,
                    paddingTop: 8,
                }
            })}
        >
            <Tab.Screen
                name="HomeTab"
                component={HomeScreen}
                options={{ title: 'News' }}
            />
            <Tab.Screen
                name="ProfileTab"
                component={ProfileScreen}
                options={{ title: 'Profile' }}
            />
        </Tab.Navigator>
    );
}

// Root Stack Navigator
export default function AppNavigator({ navigationRef }) {
    return (
        <NavigationContainer ref={navigationRef}>
            <View style={{ flex: 1, backgroundColor: '#F8F9FA' }}>
                <WebNavbar />
                <Stack.Navigator initialRouteName="Splash" screenOptions={{ headerShown: false }}>
                    {/* Onboarding & Auth */}
                    <Stack.Screen name="Splash" component={SplashScreen} />
                    <Stack.Screen name="CategorySelection" component={CategorySelectionScreen} />
                    <Stack.Screen name="Login" component={LoginScreen} />
                    <Stack.Screen name="Register" component={RegisterScreen} />

                    {/* Main App */}
                    <Stack.Screen name="Main" component={MainTabNavigator} />

                    {/* Detail Screens */}
                    <Stack.Screen
                        name="ArticleDetail"
                        component={ArticleDetailScreen}
                        options={{
                            headerShown: true,
                            title: '',
                            headerTransparent: true,
                            headerTintColor: '#fff'
                        }}
                    />
                </Stack.Navigator>
            </View>
        </NavigationContainer>
    );
}
