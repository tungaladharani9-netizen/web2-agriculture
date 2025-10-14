import { useState, useContext } from 'react';
import { useWalletContext } from '../contexts/WalletContext';
import { useListings } from '../contexts/ListingsContext';

export const BuyerMarketplace = () => {
  const { account, isConnected } = useWalletContext();
  const { listings, placeBid } = useListings();
  
  const [bidAmounts, setBidAmounts] = useState<{[key: string]: number}>({});
  const [isBidding, setIsBidding] = useState<{[key: string]: boolean}>({});

  // Get buyer address from wallet
  const buyerAddress = account?.address || account;

  // Filter out fulfilled listings and show only active ones
  const activeListings = listings.filter(listing => !listing.is_fulfilled);

  const handleBidChange = (listingId: string, amount: number) => {
    setBidAmounts(prev => ({
      ...prev,
      [listingId]: amount
    }));
  };

  const handlePlaceBid = async (listing: any) => {
    if (!buyerAddress || !isConnected) {
      alert('Please connect your wallet first');
      return;
    }

    const bidAmount = bidAmounts[listing.id] || 0;
    
    if (bidAmount <= listing.highest_bid) {
      alert(`Bid must be higher than current highest bid (${listing.highest_bid} APT)`);
      return;
    }

    if (bidAmount < listing.min_bid) {
      alert(`Bid must be at least the minimum bid (${listing.min_bid} APT)`);
      return;
    }

    setIsBidding(prev => ({ ...prev, [listing.id]: true }));
    
    try {
      await placeBid(listing.id, bidAmount, buyerAddress);
      alert('Bid placed successfully!');
      setBidAmounts(prev => ({
        ...prev,
        [listing.id]: 0
      }));
    } catch (error) {
      console.error('Error placing bid:', error);
      alert('Failed to place bid');
    } finally {
      setIsBidding(prev => ({ ...prev, [listing.id]: false }));
    }
  };

  if (!isConnected) {
    return (
      <div style={{ padding: '2rem', textAlign: 'center' }}>
        <h2>Buyer Marketplace</h2>
        <p>Please connect your wallet to view and bid on listings.</p>
      </div>
    );
  }

  return (
    <div style={{ padding: '2rem', maxWidth: '1200px', margin: '0 auto' }}>
      <h2>🛒 Buyer Marketplace</h2>
      <p style={{ color: '#666', marginBottom: '2rem' }}>
        Connected account: {buyerAddress?.slice(0, 8)}...{buyerAddress?.slice(-6)}
      </p>

      <div style={{ marginBottom: '2rem' }}>
        <h3>Available Listings ({activeListings.length})</h3>
        {activeListings.length === 0 ? (
          <p style={{ color: '#666', textAlign: 'center', padding: '2rem' }}>
            No active listings available. Check back later!
          </p>
        ) : (
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(300px, 1fr))', gap: '1.5rem' }}>
            {activeListings.map((listing) => (
              <div key={listing.id} style={{ 
                border: '2px solid #e0e0e0',
                padding: '1.5rem',
                borderRadius: '12px',
                background: 'white',
                boxShadow: '0 4px 12px rgba(0,0,0,0.1)'
              }}>
                {listing.image_uri && (
                  <img 
                    src={listing.image_uri} 
                    alt={listing.crop_type} 
                    style={{ 
                      width: '100%', 
                      height: '150px', 
                      objectFit: 'cover', 
                      borderRadius: '8px',
                      marginBottom: '1rem'
                    }} 
                  />
                )}
                
                <h4 style={{ margin: '0 0 0.5rem 0' }}>{listing.crop_type}</h4>
                <p><strong>Quality:</strong> {listing.quality}</p>
                <p><strong>Quantity:</strong> {listing.quantity} kg</p>
                <p><strong>Minimum Bid:</strong> {listing.min_bid} APT</p>
                <p><strong>Current Highest Bid:</strong> {listing.highest_bid} APT</p>
                <p><strong>Highest Bidder:</strong> {listing.highest_bidder ? `${listing.highest_bidder.slice(0, 8)}...` : 'None'}</p>
                <p><strong>Seller:</strong> {listing.farmer?.slice(0, 8)}...{listing.farmer?.slice(-6)}</p>
                
                <div style={{ marginTop: '1rem' }}>
                  <label htmlFor={`bid-${listing.id}`} style={{ display: 'block', marginBottom: '0.5rem', fontWeight: 'bold' }}>
                    Your Bid (APT):
                  </label>
                  <input
                    type="number"
                    id={`bid-${listing.id}`}
                    value={bidAmounts[listing.id] || ''}
                    onChange={(e) => handleBidChange(listing.id, parseFloat(e.target.value) || 0)}
                    min={listing.highest_bid + 0.01}
                    step="0.01"
                    style={{ 
                      width: '100%',
                      padding: '0.75rem',
                      border: '1px solid #ddd',
                      borderRadius: '4px',
                      marginBottom: '1rem'
                    }}
                    placeholder={`Min: ${Math.max(listing.min_bid, listing.highest_bid + 0.01)} APT`}
                  />
                  
                  <button 
                    onClick={() => handlePlaceBid(listing)}
                    disabled={!bidAmounts[listing.id] || bidAmounts[listing.id] <= listing.highest_bid || isBidding[listing.id]}
                    style={{
                      width: '100%',
                      padding: '0.75rem',
                      background: bidAmounts[listing.id] && bidAmounts[listing.id] > listing.highest_bid ? '#007bff' : '#ccc',
                      color: 'white',
                      border: 'none',
                      borderRadius: '6px',
                      cursor: (bidAmounts[listing.id] && bidAmounts[listing.id] > listing.highest_bid && !isBidding[listing.id]) ? 'pointer' : 'not-allowed',
                      fontWeight: 'bold'
                    }}
                  >
                    {isBidding[listing.id] ? '🔄 Placing Bid...' : '🎯 Place Bid'}
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};

export default BuyerMarketplace;