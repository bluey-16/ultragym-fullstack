import React, { createContext, useContext, useEffect, useState } from 'react';

interface ThemeColors {
    primary: string;
    accent: string;
}

interface ThemeContextType {
    colors: ThemeColors;
    setColors: (colors: ThemeColors) => void;
    branchName: string;
    setBranchName: (name: string) => void;
}

const ThemeContext = createContext<ThemeContextType | undefined>(undefined);

export function ThemeProvider({ children }: { children: React.ReactNode }) {
    const [colors, setColors] = useState<ThemeColors>({
        primary: '#0ea5e9', // Default Sky 500
        accent: '#6366f1',  // Default Indigo 500
    });
    const [branchName, setBranchName] = useState('UltraGym Global');

    useEffect(() => {
        const root = document.documentElement;
        root.style.setProperty('--primary-color', colors.primary);
        root.style.setProperty('--accent-color', colors.accent);
    }, [colors]);

    return (
        <ThemeContext.Provider value={{ colors, setColors, branchName, setBranchName }}>
            {children}
        </ThemeContext.Provider>
    );
}

export function useTheme() {
    const context = useContext(ThemeContext);
    if (context === undefined) {
        throw new Error('useTheme must be used within a ThemeProvider');
    }
    return context;
}
