// src/index.js
import React from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter } from "react-router-dom";
import App from './App';
import "./i18n-translation";
import "./assets/scss/style.scss";
import "./assets/scss/theme.scss";
import * as serviceWorkerRegistration from './serviceWorkerRegistration'; // Import the register function
import reportWebVitals from './reportWebVitals';

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(
  <BrowserRouter  basename="/shop">
    <App />
  </BrowserRouter>
);

// Register the service worker
serviceWorkerRegistration.unregister();

// If you want to start measuring performance in your app, pass a function
// to log results (for example: reportWebVitals(console.log))
// or send to an analytics endpoint. Learn more: https://bit.ly/CRA-vitals
reportWebVitals();
