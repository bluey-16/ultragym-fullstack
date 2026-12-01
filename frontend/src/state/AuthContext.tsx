import React, { createContext, useContext, useState } from 'react';

export type UserRole = 'super_admin' | 'branch_admin' | 'staff' | 'trainer' | 'member';

interface User {
    id: string;
    name: string;
    email: string;
    roles: UserRole[];
    branch_id?: string;
}

interface AuthContextType {
    user: User | null;
    login: (user: User) => void;
    logout: () => void;
    hasRole: (role: UserRole) => boolean;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
    const [user, setUser] = useState<User | null>(null);

    const login = (userData: User) => setUser(userData);
    const logout = () => setUser(null);

    const hasRole = (role: UserRole) => {
        return user?.roles?.includes(role) ?? false;
    };

    return (
        <AuthContext.Provider value={{ user, login, logout, hasRole }}>
            {children}
        </AuthContext.Provider>
    );
}

export function useAuth() {
    const context = useContext(AuthContext);
    if (context === undefined) {
        throw new Error('useAuth must be used within an AuthProvider');
    }
    return context;
}
