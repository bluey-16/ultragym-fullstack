import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { ThemeProvider } from './state/ThemeContext';
import { AuthProvider } from './state/AuthContext';
import { NotificationProvider } from './state/NotificationContext';
import { ToastContainer } from './components/molecules/Toast';
import { DashboardLayout } from './layouts/DashboardLayout';
import { VerificationPage } from './modules/VerificationPage';

function App() {
  return (
    <BrowserRouter>
      <AuthProvider>
        <NotificationProvider>
          <ThemeProvider>
            <div className="min-h-screen bg-slate-50 font-sans text-slate-900">
              <ToastContainer />

              <Routes>
                {/* Public Route Mock */}
                <Route path="/login" element={<div>Login Page</div>} />

                {/* Protected Dashboard Routes */}
                <Route path="/" element={<DashboardLayout />}>
                  <Route index element={<VerificationPage />} />
                  <Route path="bookings" element={<div>Bookings Module Placeholder</div>} />
                </Route>

                {/* Fallback */}
                <Route path="*" element={<Navigate to="/" replace />} />
              </Routes>

            </div>
          </ThemeProvider>
        </NotificationProvider>
      </AuthProvider>
    </BrowserRouter>
  );
}

export default App;
