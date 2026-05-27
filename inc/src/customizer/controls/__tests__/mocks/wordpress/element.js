/**
 * Mock for @wordpress/element
 * Re-exports React hooks and utilities
 */

import React from 'react';

// Re-export React hooks and utilities
export const useState = React.useState;
export const useEffect = React.useEffect;
export const useCallback = React.useCallback;
export const useMemo = React.useMemo;
export const useRef = React.useRef;
export const useContext = React.useContext;
export const createElement = React.createElement;
export const Fragment = React.Fragment;
export const Component = React.Component;

// Re-export React for createRoot compatibility
export default React;

