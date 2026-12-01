import { useState } from 'react';
import { useAuth } from '../state/AuthContext';
import { useTheme } from '../state/ThemeContext';
import { Button } from '../components/atoms/Button';
import { LogOut, Menu, User, Settings, LayoutDashboard, CreditCard, Calendar } from 'lucide-react';
import { cn } from '../utils/cn';
import { Link, Outlet } from 'react-router-dom';

export function DashboardLayout() {
    const { user, logout } = useAuth();
    const { colors, setBranchName } = useTheme();
    const [sidebarOpen, setSidebarOpen] = useState(true);

    // Mock navigation based on "roles"
    const navItems = [
        { label: 'Dashboard', icon: LayoutDashboard, path: '/' },
        { label: 'Bookings', icon: Calendar, path: '/bookings' },
        { label: 'Payments', icon: CreditCard, path: '/payments' },
        { label: 'Settings', icon: Settings, path: '/settings' },
    ];

    return (
        <div className="flex h-screen bg-slate-50">
            {/* Sidebar */}
            <aside
                className={cn(
                    'fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0',
                    !sidebarOpen && '-translate-x-full'
                )}
                style={{ backgroundColor: colors.primary }}
            >
                <div className="flex h-16 items-center justify-center border-b border-white/10 px-6">
                    <h1 className="text-xl font-bold tracking-tight">UltraGym</h1>
                </div>
                <nav className="space-y-1.5 p-4">
                    {navItems.map((item) => (
                        <Link
                            key={item.path}
                            to={item.path}
                            className="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 transition-colors"
                        >
                            <item.icon className="h-5 w-5" />
                            {item.label}
                        </Link>
                    ))}
                </nav>
                <div className="absolute bottom-4 left-4 right-4">
                    <div className="flex items-center gap-3 rounded-md bg-white/10 p-3 mb-2">
                        <User className="h-8 w-8 rounded-full bg-white/20 p-1.5" />
                        <div className="overflow-hidden">
                            <p className="truncate text-sm font-medium">{user?.name || 'Guest User'}</p>
                            <p className="truncate text-xs text-white/70">{user?.roles?.[0] || 'Visitor'}</p>
                        </div>
                    </div>
                    <Button variant="danger" size="sm" className="w-full" onClick={logout}>
                        <LogOut className="mr-2 h-4 w-4" /> Sign Out
                    </Button>
                </div>
            </aside>

            {/* Main Content */}
            <div className="flex flex-1 flex-col overflow-hidden">
                <header className="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6 shadow-sm">
                    <Button variant="ghost" size="sm" onClick={() => setSidebarOpen(!sidebarOpen)} className="lg:hidden">
                        <Menu className="h-5 w-5" />
                    </Button>
                    <div className="flex items-center gap-4">
                        <span className="text-sm font-medium text-slate-600">Branch: </span>
                        <select
                            className="rounded-md border border-slate-300 px-3 py-1.5 text-sm"
                            onChange={(e) => setBranchName(e.target.value)}
                        >
                            <option>UltraGym Global</option>
                            <option>Downtown Branch</option>
                            <option>Uptown Branch</option>
                        </select>
                    </div>
                </header>
                <main className="flex-1 overflow-y-auto p-6">
                    <Outlet />
                </main>
            </div>
        </div>
    );
}
