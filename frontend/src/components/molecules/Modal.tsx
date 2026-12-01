import React from 'react';
import { cn } from '../../utils/cn';
import { X } from 'lucide-react';

interface ModalProps {
    isOpen: boolean;
    onClose: () => void;
    title?: string;
    children: React.ReactNode;
    className?: string;
}

export const Modal = ({ isOpen, onClose, title, children, className }: ModalProps) => {
    if (!isOpen) return null;

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity animate-in fade-in-0">
            <div
                className={cn(
                    'relative w-full max-w-lg transform rounded-lg bg-white p-6 shadow-xl transition-all animate-in zoom-in-95',
                    className
                )}
            >
                <div className="flex items-center justify-between mb-4">
                    {title && <h3 className="text-lg font-semibold leading-none tracking-tight">{title}</h3>}
                    <button
                        onClick={onClose}
                        className="rounded-sm opacity-70 ring-offset-white transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:ring-offset-2"
                    >
                        <X className="h-4 w-4" />
                        <span className="sr-only">Close</span>
                    </button>
                </div>
                <div className="mt-2">{children}</div>
            </div>
        </div>
    );
};
