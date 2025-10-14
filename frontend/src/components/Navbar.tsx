import React, { useEffect, useState } from 'react';

declare global {
  interface Window {
    aptos?: any;
    petra?: any;
  }
}

export const Navbar = () => {
  const [isInstalled, setIsInstalled] = useState(false);
  const [isConnected, setIsConnected] = useState(false);
  const [account, setAccount] = useState<any>(null);
  const [isLoading, setIsLoading] = useState(false);

  useEffect(() => {
    checkWallet();
    const interval = setInterval(checkWallet, 1000);
    return () => clearInterval(interval);
  }, []);

  const checkWallet = async () => {
    const installed = !!(window.aptos || window.petra);
    setIsInstalled(installed);
    
    if (installed) {
      try {
        const wallet = window.aptos || window.petra;
        const connected = await wallet.isConnected();
        setIsConnected(connected);
        
        if (connected) {
          const acc = await wallet.account();
          setAccount(acc);
        }
      } catch (error) {
        console.error('Error checking wallet:', error);
      }
    }
  };

  const handleConnect = async () => {
    if (!isInstalled) {
      window.open('https://petra.app/', '_blank');
      return;
    }

    setIsLoading(true);
    try {
      const wallet = window.aptos || window.petra;
      await wallet.connect();
      const acc = await wallet.account();
      setAccount(acc);
      setIsConnected(true);
    } catch (error) {
      console.error('Error connecting:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const handleDisconnect = async () => {
    setIsLoading(true);
    try {
      const wallet = window.aptos || window.petra;
      await wallet.disconnect();
      setAccount(null);
      setIsConnected(false);
    } catch (error) {
      console.error('Error disconnecting:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const formatAddress = (addr: any) => {
    if (!addr) return '';
    const address = typeof addr === 'string' ? addr : addr.address;
    return `${address.slice(0, 6)}...${address.slice(-4)}`;
  };

  return (
    <nav style={{
      padding: '1rem',
      backgroundColor: '#f8f9fa',
      borderBottom: '1px solid #e9ecef',
      display: 'flex',
      justifyContent: 'space-between',
      alignItems: 'center'
    }}>
      <div style={{ fontSize: '1.5rem', fontWeight: 'bold' }}>AgriConnect</div>
      
      <div style={{ display: 'flex', alignItems: 'center', gap: '1rem' }}>
        {!isInstalled && (
          <div style={{
            padding: '0.5rem',
            backgroundColor: '#fff3cd',
            border: '1px solid #ffeaa7',
            borderRadius: '4px',
            fontSize: '0.75rem'
          }}>
            <a href="https://petra.app/" target="_blank" rel="noopener noreferrer">
              Install Petra Wallet
            </a>
          </div>
        )}
        
        {isConnected ? (
          <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
            <span>✅ Connected: {formatAddress(account)}</span>
            <button onClick={handleDisconnect} disabled={isLoading}>
              {isLoading ? 'Disconnecting...' : 'Disconnect'}
            </button>
          </div>
        ) : (
          <button onClick={handleConnect} disabled={isLoading || !isInstalled}>
            {isLoading ? 'Connecting...' : isInstalled ? 'Connect Wallet' : 'Install Wallet'}
          </button>
        )}
      </div>
    </nav>
  );
};