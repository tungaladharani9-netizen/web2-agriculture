import { useState } from 'react';
import { Navbar } from './components/Navbar';
import { BuyerMarketplace } from './components/BuyerMarketplace';
import  FarmerDashboard  from './components/FarmerDashboard';
import { WalletProvider } from './contexts/WalletContext';
import { ListingsProvider } from './contexts/ListingsContext';
import './App.css';

function App() {
  const [activeTab, setActiveTab] = useState<'marketplace' | 'dashboard'>('marketplace');

  return (
    <WalletProvider>
      <ListingsProvider> {/* Add ListingsProvider here */}
        <div>
          <Navbar />
          <div style={{ padding: '1rem' }}>
            <div style={{ marginBottom: '1rem', display: 'flex', gap: '1rem' }}>
              <button 
                onClick={() => setActiveTab('marketplace')}
                style={{ 
                  padding: '0.75rem 1.5rem', 
                  background: activeTab === 'marketplace' ? '#007bff' : '#f8f9fa', 
                  color: activeTab === 'marketplace' ? 'white' : '#007bff',
                  border: '1px solid #007bff',
                  borderRadius: '6px',
                  cursor: 'pointer',
                  fontWeight: 'bold',
                  transition: 'all 0.2s'
                }}
              >
                🛒 Marketplace
              </button>
              <button 
                onClick={() => setActiveTab('dashboard')}
                style={{ 
                  padding: '0.75rem 1.5rem', 
                  background: activeTab === 'dashboard' ? '#28a745' : '#f8f9fa', 
                  color: activeTab === 'dashboard' ? 'white' : '#28a745',
                  border: '1px solid #28a745',
                  borderRadius: '6px',
                  cursor: 'pointer',
                  fontWeight: 'bold',
                  transition: 'all 0.2s'
                }}
              >
                👨‍🌾 Farmer Dashboard
              </button>
            </div>
            
            {activeTab === 'marketplace' ? <BuyerMarketplace /> : <FarmerDashboard />}
          </div>
        </div>
      </ListingsProvider> {/* Close ListingsProvider here */}
    </WalletProvider>
  );
}

export default App;