import { useNotification, type Notification } from '../../state/NotificationContext';
import { cn } from '../../utils/cn';
import { X, CheckCircle, AlertCircle, Info, AlertTriangle } from 'lucide-react';

export const ToastContainer = () => {
    const { notifications, removeNotification } = useNotification();

    return (
        <div className="fixed bottom-4 right-4 z-50 flex flex-col gap-2 w-full max-w-sm">
            {notifications.map((notification) => (
                <Toast key={notification.id} notification={notification} onClose={() => removeNotification(notification.id)} />
            ))}
        </div>
    );
};

const Toast = ({ notification, onClose }: { notification: Notification; onClose: () => void }) => {
    const icons = {
        success: <CheckCircle className="h-5 w-5 text-green-500" />,
        error: <AlertCircle className="h-5 w-5 text-red-500" />,
        warning: <AlertTriangle className="h-5 w-5 text-yellow-500" />,
        info: <Info className="h-5 w-5 text-blue-500" />,
    };

    const borders = {
        success: 'border-l-green-500',
        error: 'border-l-red-500',
        warning: 'border-l-yellow-500',
        info: 'border-l-blue-500',
    };

    return (
        <div
            className={cn(
                'flex items-start gap-3 rounded-md bg-white p-4 shadow-lg border-l-4 border border-slate-200 transition-all animate-in slide-in-from-right-full',
                borders[notification.type]
            )}
        >
            <div className="shrink-0 pt-0.5">{icons[notification.type]}</div>
            <div className="flex-1">
                <h4 className="text-sm font-semibold text-slate-900">{notification.title}</h4>
                {notification.message && <p className="text-sm text-slate-600 mt-1">{notification.message}</p>}
            </div>
            <button onClick={onClose} className="shrink-0 text-slate-400 hover:text-slate-600">
                <X className="h-4 w-4" />
            </button>
        </div>
    );
};
