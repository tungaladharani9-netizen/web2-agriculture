import { useWallet } from '@aptos-labs/wallet-adapter-react';
import React from 'react';

const ConnectWalletButton: React.FC = () => {
  const { connect, disconnect, account, connected, isLoading } = useWallet();

  const formatAddress = (address: string | undefined) => {
    if (!address) return '';
    return `${address.slice(0, 6)}...${address.slice(-4)}`;
  };

  const handleConnect = () => {
    if (window.aptos) {
      connect('Petra');
    } else {
      window.open('https://petra.app/', '_blank');
    }
  };

  const handleDisconnect = () => {
    disconnect();
  };

  return (
    <div style={{ padding: '10px' }}>
      {connected ? (
        <div style={{ display: 'flex', alignItems: 'center', gap: '10px', flexWrap: 'wrap' }}>
          <span style={{ fontSize: '14px', fontWeight: 'bold' }}>
            Connected: {formatAddress(account?.address)}
          </span>
          <button
            onClick={handleDisconnect}
            style={{
              padding: '8px 16px',
              backgroundColor: '#dc3545',
              color: 'white',
              border: 'none',
              borderRadius: '4px',
              cursor: 'pointer',
              fontSize: '14px'
            }}
          >
            Disconnect
          </button>
        </div>
      ) : (
        <div>
          <button
            onClick={handleConnect}
            disabled={isLoading}
            style={{
              padding: '10px 20px',
              backgroundColor: isLoading ? '#6c757d' : '#007bff',
              color: 'white',
              border: 'none',
              borderRadius: '5px',
              cursor: isLoading ? 'not-allowed' : 'pointer',
              fontSize: '16px',
              minWidth: '150px'
            }}
          >
            {isLoading ? (
              <span>Connecting...</span>
            ) : (
              <span>Connect Wallet</span>
            )}
          </button>
          
          {!window.aptos && (
            <div style={{
              marginTop: '10px',
              padding: '8px',
              backgroundColor: '#fff3cd',
              border: '1px solid #ffeaa7',
              borderRadius: '4px',
              fontSize: '12px'
            }}>
              <p>Petra wallet not detected. <a href="https://petra.app/" target="_blank" rel="noopener noreferrer" style={{color: '#007bff'}}>Install Petra Wallet</a></p>
            </div>
          )}
        </div>
      )}
    </div>
  );
};

export default ConnectWalletButton;
