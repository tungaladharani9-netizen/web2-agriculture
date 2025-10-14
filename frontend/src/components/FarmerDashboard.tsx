// components/FarmerDashboard.tsx
import React, { useState } from 'react';
import { useWalletContext } from '../contexts/WalletContext';
import { useListings } from '../contexts/ListingsContext';

interface NewListing {
  crop_type: string;
  quality: string;
  quantity: number | '';
  min_bid: number | '';
  image_uri: string;
}

const FarmerDashboard: React.FC = () => {
  const { account, isConnected } = useWalletContext();
  const { listings, addListing } = useListings();
  
  const [newListing, setNewListing] = useState<NewListing>({
    crop_type: '',
    quality: '',
    quantity: '',
    min_bid: '',
    image_uri: ''
  });

  const [isCreating, setIsCreating] = useState(false);

  // Get farmer address from wallet
  const farmerAddress = account?.address || account;

  // Filter farmer's own listings
  const farmerListings = listings.filter(listing => listing.farmer === farmerAddress);

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const { name, value } = e.target;
    setNewListing({
      ...newListing,
      [name]: name === 'quantity' || name === 'min_bid' ? (value === '' ? '' : Number(value)) : value
    });
  };

  const handleCreateListing = async () => {
    if (!isConnected || !farmerAddress) {
      alert('Please connect your wallet first');
      return;
    }

    if (!newListing.crop_type || !newListing.quality || newListing.quantity === '' || newListing.min_bid === '') {
      alert('Please fill in all required fields');
      return;
    }

    setIsCreating(true);

    try {
      // Add the new listing to the shared context
      addListing({
        crop_type: newListing.crop_type,
        quality: newListing.quality,
        quantity: Number(newListing.quantity),
        min_bid: Number(newListing.min_bid),
        image_uri: newListing.image_uri || 'https://images.unsplash.com/photo-1505842381624-c6b0579625a5',
        farmer: farmerAddress
      });

      // Reset form
      setNewListing({
        crop_type: '',
        quality: '',
        quantity: '',
        min_bid: '',
        image_uri: ''
      });

      alert('Listing created successfully! It will now appear in the marketplace.');
    } catch (error) {
      console.error('Error creating listing:', error);
      alert('Failed to create listing');
    } finally {
      setIsCreating(false);
    }
  };

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 2
    }).format(amount);
  };

  if (!isConnected) {
    return (
      <div style={{ padding: '2rem', textAlign: 'center' }}>
        <h2>Farmer Dashboard</h2>
        <p>Please connect your wallet to create and manage listings.</p>
      </div>
    );
  }

  return (
    <div style={{ padding: '2rem', maxWidth: '1200px', margin: '0 auto', fontFamily: 'Arial, sans-serif' }}>
      <header style={{ marginBottom: '2rem', textAlign: 'center' }}>
        <h1 style={{ color: '#2e7d32', fontSize: '2.5rem', marginBottom: '0.5rem' }}>Farmer Dashboard</h1>
        <p style={{ color: '#666', fontSize: '1.2rem' }}>
          Connected account: {farmerAddress?.slice(0, 8)}...{farmerAddress?.slice(-6)}
        </p>
      </header>

      {/* Stats Overview */}
      <div style={{ 
        display: 'grid', 
        gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', 
        gap: '1.5rem', 
        marginBottom: '3rem' 
      }}>
        <div style={{ padding: '1.5rem', backgroundColor: '#e8f5e9', borderRadius: '8px', textAlign: 'center' }}>
          <h3 style={{ color: '#2e7d32', marginBottom: '0.5rem' }}>Active Listings</h3>
          <p style={{ fontSize: '2rem', fontWeight: 'bold' }}>{farmerListings.length}</p>
        </div>
        <div style={{ padding: '1.5rem', backgroundColor: '#e8f5e9', borderRadius: '8px', textAlign: 'center' }}>
          <h3 style={{ color: '#2e7d32', marginBottom: '0.5rem' }}>Total Quantity</h3>
          <p style={{ fontSize: '2rem', fontWeight: 'bold' }}>
            {farmerListings.reduce((total, listing) => total + listing.quantity, 0)} kg
          </p>
        </div>
        <div style={{ padding: '1.5rem', backgroundColor: '#e8f5e9', borderRadius: '8px', textAlign: 'center' }}>
          <h3 style={{ color: '#2e7d32', marginBottom: '0.5rem' }}>Total Value</h3>
          <p style={{ fontSize: '2rem', fontWeight: 'bold' }}>
            {formatCurrency(farmerListings.reduce((total, listing) => total + (listing.quantity * listing.min_bid), 0))}
          </p>
        </div>
      </div>

      {/* Create Listing Form - Keep your existing form code here */}
      <div style={{ 
        marginBottom: '3rem', 
        padding: '2rem', 
        border: '1px solid #ddd', 
        borderRadius: '8px', 
        backgroundColor: '#f8f9fa' 
      }}>
        <h3 style={{ marginBottom: '1.5rem', color: '#2e7d32' }}>Create New Listing</h3>
        <form onSubmit={(e) => { e.preventDefault(); handleCreateListing(); }} style={{ display: 'flex', flexDirection: 'column', gap: '1.5rem' }}>
          {/* Your form fields here (crop_type, quality, quantity, min_bid, image_uri) */}
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1.5rem' }}>
            {/* Crop Type */}
            <div style={{ display: 'flex', flexDirection: 'column' }}>
              <label htmlFor="crop_type" style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>
                Crop Type *
              </label>
              <input
                type="text"
                id="crop_type"
                name="crop_type"
                value={newListing.crop_type}
                onChange={handleInputChange}
                required
                style={{ padding: '0.75rem', border: '1px solid #ddd', borderRadius: '4px' }}
                placeholder="e.g., Wheat, Corn, Soybeans"
              />
            </div>

            {/* Quality */}
            <div style={{ display: 'flex', flexDirection: 'column' }}>
              <label htmlFor="quality" style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>
                Quality Grade *
              </label>
              <input
                type="text"
                id="quality"
                name="quality"
                value={newListing.quality}
                onChange={handleInputChange}
                required
                style={{ padding: '0.75rem', border: '1px solid #ddd', borderRadius: '4px' }}
                placeholder="e.g., Premium, Grade A, Organic"
              />
            </div>

            {/* Quantity */}
            <div style={{ display: 'flex', flexDirection: 'column' }}>
              <label htmlFor="quantity" style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>
                Quantity (kg) *
              </label>
              <input
                type="number"
                id="quantity"
                name="quantity"
                value={newListing.quantity || ''}
                onChange={handleInputChange}
                required
                min="1"
                style={{ padding: '0.75rem', border: '1px solid #ddd', borderRadius: '4px' }}
                placeholder="Enter quantity in kilograms"
              />
            </div>

            {/* Minimum Bid */}
            <div style={{ display: 'flex', flexDirection: 'column' }}>
              <label htmlFor="min_bid" style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>
                Minimum Bid (APT) *
              </label>
              <input
                type="number"
                id="min_bid"
                name="min_bid"
                value={newListing.min_bid || ''}
                onChange={handleInputChange}
                required
                min="0.01"
                step="0.01"
                style={{ padding: '0.75rem', border: '1px solid #ddd', borderRadius: '4px' }}
                placeholder="Enter minimum bid amount"
              />
            </div>

            {/* Image URL */}
            <div style={{ display: 'flex', flexDirection: 'column', gridColumn: '1 / -1' }}>
              <label htmlFor="image_uri" style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>
                Image URL
              </label>
              <input
                type="url"
                id="image_uri"
                name="image_uri"
                value={newListing.image_uri}
                onChange={handleInputChange}
                style={{ padding: '0.75rem', border: '1px solid #ddd', borderRadius: '4px' }}
                placeholder="https://example.com/image.jpg"
              />
            </div>
          </div>

          <button 
            type="submit"
            disabled={!newListing.crop_type || !newListing.quality || newListing.quantity <= 0 || newListing.min_bid <= 0 || isCreating}
            style={{
              padding: '0.75rem 1.5rem',
              background: (!newListing.crop_type || !newListing.quality || newListing.quantity <= 0 || newListing.min_bid <= 0) ? '#ccc' : '#4CAF50',
              color: 'white',
              border: 'none',
              borderRadius: '4px',
              cursor: (!newListing.crop_type || !newListing.quality || newListing.quantity <= 0 || newListing.min_bid <= 0) ? 'not-allowed' : 'pointer',
              fontWeight: 'bold',
              alignSelf: 'flex-start'
            }}
          >
            {isCreating ? 'Creating Listing...' : 'Create Listing'}
          </button>
        </form>
      </div>

      {/* Your Listings */}
      <div>
        <h2 style={{ marginBottom: '1.5rem', color: '#2e7d32' }}>Your Listings</h2>
        
        {farmerListings.length === 0 ? (
          <div style={{ textAlign: 'center', padding: '2rem' }}>
            <p>You haven't created any listings yet. Create your first listing!</p>
          </div>
        ) : (
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(300px, 1fr))', gap: '1.5rem' }}>
            {farmerListings.map((listing) => (
              <div key={listing.id} style={{ 
                border: '1px solid #ddd', 
                borderRadius: '8px', 
                overflow: 'hidden',
                backgroundColor: 'white',
                boxShadow: '0 2px 4px rgba(0,0,0,0.1)'
              }}>
                <div style={{ height: '200px', overflow: 'hidden' }}>
                  <img 
                    src={listing.image_uri} 
                    alt={listing.crop_type}
                    style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                  />
                </div>
                <div style={{ padding: '1.5rem' }}>
                  <h3 style={{ marginBottom: '0.5rem', color: '#2e7d32' }}>{listing.crop_type}</h3>
                  <p style={{ marginBottom: '0.5rem', color: '#666' }}>Quality: {listing.quality}</p>
                  <p style={{ marginBottom: '0.5rem' }}>Quantity: {listing.quantity} kg</p>
                  <p style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>Min Bid: {listing.min_bid} APT</p>
                  <p style={{ marginBottom: '0.5rem', fontWeight: 'bold' }}>Highest Bid: {listing.highest_bid} APT</p>
                  <p style={{ marginBottom: '0.5rem', fontSize: '0.9rem', color: '#888' }}>
                    Highest Bidder: {listing.highest_bidder ? `${listing.highest_bidder.slice(0, 8)}...` : 'None'}
                  </p>
                  <p style={{ fontSize: '0.9rem', color: '#888' }}>Listed on: {new Date(listing.created_at).toLocaleDateString()}</p>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};

export default FarmerDashboard;