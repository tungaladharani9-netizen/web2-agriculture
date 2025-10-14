// contexts/ListingsContext.tsx
import React, { createContext, useContext, useState, ReactNode } from 'react';

interface Listing {
  id: string;
  crop_type: string;
  quality: string;
  quantity: number;
  min_bid: number;
  highest_bid: number;
  highest_bidder: string | null;
  image_uri: string;
  farmer: string;
  created_at: string;
  is_fulfilled: boolean;
}

interface ListingsContextType {
  listings: Listing[];
  addListing: (listing: Omit<Listing, 'id' | 'highest_bid' | 'highest_bidder' | 'is_fulfilled' | 'created_at'>) => void;
  placeBid: (listingId: string, amount: number, bidder: string) => Promise<void>;
}

const ListingsContext = createContext<ListingsContextType | undefined>(undefined);

export const ListingsProvider: React.FC<{ children: ReactNode }> = ({ children }) => {
  const [listings, setListings] = useState<Listing[]>([]);

  const addListing = (newListingData: Omit<Listing, 'id' | 'highest_bid' | 'highest_bidder' | 'is_fulfilled' | 'created_at'>) => {
    const newListing: Listing = {
      ...newListingData,
      id: Date.now().toString(),
      highest_bid: 0,
      highest_bidder: null,
      is_fulfilled: false,
      created_at: new Date().toISOString()
    };
    
    setListings(prev => [newListing, ...prev]);
  };

  const placeBid = async (listingId: string, amount: number, bidder: string) => {
    setListings(prev => prev.map(listing => {
      if (listing.id === listingId && amount > listing.highest_bid) {
        return {
          ...listing,
          highest_bid: amount,
          highest_bidder: bidder
        };
      }
      return listing;
    }));
  };

  return (
    <ListingsContext.Provider value={{ listings, addListing, placeBid }}>
      {children}
    </ListingsContext.Provider>
  );
};

export const useListings = () => {
  const context = useContext(ListingsContext);
  if (context === undefined) {
    throw new Error('useListings must be used within a ListingsProvider');
  }
  return context;
};