
import React, { useState } from 'react';
import { AppProvider, useApp } from './store';
import Layout from './components/Layout';
import MenuPage from './pages/MenuPage';
import LoginPage from './pages/LoginPage';
import CartPage from './pages/CartPage';
import DashboardPage from './pages/DashboardPage';
import StoryPage from './pages/StoryPage';
import CateringPage from './pages/CateringPage';
import SupportPage from './pages/SupportPage';
import TrackOrderPage from './pages/TrackOrderPage';
import PaymentFaqPage from './pages/PaymentFaqPage';
import DeliveryAreasPage from './pages/DeliveryAreasPage';
import BecomeRiderPage from './pages/BecomeRiderPage';

const AppContent: React.FC = () => {
  const [view, setView] = useState('home');
  const { currentUser } = useApp();

  const renderView = () => {
    switch (view) {
      case 'home': return <MenuPage onNavigate={setView} />;
      case 'login': return <LoginPage onSuccess={() => setView('home')} />;
      case 'cart': return <CartPage onOrderPlaced={() => setView('dashboard')} />;
      case 'dashboard': return <DashboardPage />;
      case 'story': return <StoryPage />;
      case 'catering': return <CateringPage />;
      case 'support': return <SupportPage />;
      case 'track-order': return <TrackOrderPage />;
      case 'payment-faq': return <PaymentFaqPage />;
      case 'delivery-areas': return <DeliveryAreasPage />;
      case 'become-rider': return <BecomeRiderPage />;
      default: return <MenuPage onNavigate={setView} />;
    }
  };

  return (
    <Layout activeView={view} onNavigate={setView}>
      {renderView()}
    </Layout>
  );
};

const App: React.FC = () => {
  return (
    <AppProvider>
      <AppContent />
    </AppProvider>
  );
};

export default App;
