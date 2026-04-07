import { AppRegistry } from 'react-native';
import App from './App';

// Hardcoded app name to avoid importing outside src/
const appName = "VishvaKannadaNaadi";

// Register the app
AppRegistry.registerComponent(appName, () => App);

// Run the app on web
AppRegistry.runApplication(appName, {
    initialProps: {},
    rootTag: document.getElementById('root'),
});
