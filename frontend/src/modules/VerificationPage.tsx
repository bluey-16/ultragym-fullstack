import { useNotification } from '../state/NotificationContext';
import { useTheme } from '../state/ThemeContext';
import { Button } from '../components/atoms/Button';
import { Card, CardHeader, CardTitle, CardContent } from '../components/atoms/Card';
import { Input } from '../components/atoms/Input';

export function VerificationPage() {
    const { addNotification } = useNotification();
    const { setColors, branchName } = useTheme();

    return (
        <div className="space-y-6">
            <div className="flex items-center justify-between">
                <h2 className="text-2xl font-bold text-slate-800">Architecture Verification</h2>
                <Button onClick={() => addNotification({ title: 'System Healthy', type: 'success', message: 'Notifications are working!' })}>
                    Test Notification
                </Button>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Theme Engine</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <div className="p-4 rounded border bg-slate-50">
                            <p className="text-sm font-medium">Current Branch: <span className="text-primary">{branchName}</span></p>
                        </div>
                        <div className="flex gap-2">
                            <Button onClick={() => setColors({ primary: '#0ea5e9', accent: '#6366f1' })}>Sky Blue</Button>
                            <Button onClick={() => setColors({ primary: '#ec4899', accent: '#8b5cf6' })} variant="secondary">Pink Rose</Button>
                            <Button onClick={() => setColors({ primary: '#22c55e', accent: '#eab308' })} variant="outline">Emerald</Button>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Atomic Components</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <Input placeholder="Type something..." />
                        <div className="flex gap-2">
                            <Button size="sm">Small</Button>
                            <Button size="md">Medium</Button>
                            <Button size="lg">Large</Button>
                        </div>
                        <Button variant="danger" className="w-full">Critical Action</Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
