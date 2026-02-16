
import React, { useState } from 'react';
import { useApp } from '../store';

interface CartPageProps {
  onOrderPlaced: () => void;
}

const CartPage: React.FC<CartPageProps> = ({ onOrderPlaced }) => {
  const { cart, removeFromCart, updateCartQuantity, currentUser, placeOrder, applyCoupon, appliedCoupon, removeCoupon } = useApp();
  const [address, setAddress] = useState(currentUser?.address || '');
  const [couponCode, setCouponCode] = useState('');
  const [couponError, setCouponError] = useState('');

  const subtotal = cart.reduce((acc, curr) => acc + curr.item.price * curr.quantity, 0);
  const deliveryFee = 30;
  const discount = appliedCoupon ? appliedCoupon.discount_amount : 0;
  const total = Math.max(0, subtotal + deliveryFee - discount);

  const handlePlaceOrder = () => {
    if (!address.trim()) {
      alert('Please provide a specific delivery address (Hostel room, campus gate, etc)');
      return;
    }
    placeOrder(address);
    onOrderPlaced();
  };

  const handleApplyCoupon = () => {
    if (!couponCode.trim()) return;
    const result = applyCoupon(couponCode);
    if (!result.success) {
      setCouponError(result.message);
    } else {
      setCouponError('');
      setCouponCode('');
    }
  };

  if (cart.length === 0) {
    return (
      <div className="flex flex-col items-center justify-center py-24 animate-in fade-in duration-700">
        <div className="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-6 text-slate-300">
          <svg xmlns="http://www.w3.org/2000/svg" className="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
        </div>
        <h2 className="text-2xl font-bold text-slate-800">Hungry? Fill your cart.</h2>
        <p className="text-slate-500 mt-2 max-w-xs text-center font-medium">Add some fresh Biryani or Momos to start your order.</p>
      </div>
    );
  }

  return (
    <div className="max-w-5xl mx-auto py-4 animate-in slide-in-from-right-4 duration-500">
      <h2 className="text-3xl font-bold text-slate-800 mb-8 flex items-center gap-3 tracking-tighter">
        Review Order
        <span className="text-primary text-[11px] font-black uppercase tracking-widest bg-primary/10 px-4 py-1 rounded-full">
          {cart.length} ITEMS
        </span>
      </h2>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {/* Left: Cart Items & Address */}
        <div className="lg:col-span-8 space-y-8">
          <div className="bg-white rounded-card shadow-sm border border-slate-100 overflow-hidden">
            <div className="divide-y divide-slate-100">
              {cart.map(({ item, quantity }) => {
                // Find primary image or use the first one from the MenuItem's images array
                const primaryImg = item.images.find(img => img.is_primary) || item.images[0];
                return (
                  <div key={item.id} className="p-6 flex items-center gap-6 group">
                    <div className="relative overflow-hidden rounded-lg w-20 h-20 flex-shrink-0">
                      <img src={primaryImg?.image_path} className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt={item.name} />
                    </div>
                    <div className="flex-1 space-y-1">
                      <h4 className="font-bold text-slate-800 text-lg leading-tight tracking-tight">{item.name}</h4>
                      <p className="text-sm font-black text-primary">Rs. {item.price}</p>
                      <button 
                        onClick={() => removeFromCart(item.id)}
                        className="text-[10px] font-black text-red-400 hover:text-red-600 uppercase tracking-widest transition-colors"
                      >
                        Remove Item
                      </button>
                    </div>
                    
                    <div className="flex items-center gap-3 bg-slate-50 p-2 rounded-card border border-slate-100 shadow-inner">
                      <button 
                        onClick={() => updateCartQuantity(item.id, -1)}
                        className="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center font-black text-slate-600 hover:bg-slate-100 transition-colors"
                      >
                        -
                      </button>
                      <span className="w-6 text-center font-black text-slate-800 text-sm">{quantity}</span>
                      <button 
                        onClick={() => updateCartQuantity(item.id, 1)}
                        className="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center font-black text-slate-600 hover:bg-slate-100 transition-colors"
                      >
                        +
                      </button>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          <div className="bg-white rounded-card shadow-sm border border-slate-100 p-8 space-y-6">
            <h3 className="font-black text-slate-800 text-lg uppercase tracking-widest flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              </svg>
              Deliver to...
            </h3>
            <textarea
              className="w-full p-5 bg-slate-50 border border-slate-200 rounded-card focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none transition-all text-sm h-32 font-medium"
              placeholder="Be specific (e.g., Girls Hostel 2, Room 301, Near Mid-Western Gate)"
              value={address}
              onChange={(e) => setAddress(e.target.value)}
            />
            <div className="flex items-center gap-4 bg-secondary/10 p-5 rounded-card border border-secondary/20">
              <div className="w-10 h-10 rounded-full bg-secondary/20 flex items-center justify-center text-secondary-800">
                 <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                  <path fillRule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clipRule="evenodd" />
                </svg>
              </div>
              <div>
                <p className="text-[10px] text-secondary-900 font-black uppercase tracking-widest mb-0.5">Payment Method</p>
                <p className="text-sm font-black text-slate-700">Cash on Delivery</p>
              </div>
            </div>
          </div>
        </div>

        {/* Right: Summary Box */}
        <div className="lg:col-span-4 space-y-6">
          <div className="bg-white rounded-card shadow-sm border border-slate-100 p-8 sticky top-28 space-y-8">
            <h3 className="font-black text-slate-800 text-xs uppercase tracking-[0.2em] border-b border-slate-50 pb-4">Billing Details</h3>
            
            <div className="space-y-4">
              <div className="flex justify-between text-slate-500 font-bold text-xs uppercase tracking-widest">
                <span>Item Total</span>
                <span>Rs. {subtotal}</span>
              </div>
              <div className="flex justify-between text-slate-500 font-bold text-xs uppercase tracking-widest">
                <span>Delivery Fee</span>
                <span>Rs. {deliveryFee}</span>
              </div>
              
              {appliedCoupon && (
                <div className="flex justify-between text-green-600 font-black text-xs uppercase tracking-widest animate-in slide-in-from-left-2">
                  <span className="flex items-center gap-1">
                    Discount ({appliedCoupon.code})
                    <button onClick={removeCoupon} className="text-red-400 hover:text-red-600">
                      <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                  </span>
                  <span>- Rs. {discount}</span>
                </div>
              )}

              <div className="pt-6 border-t border-slate-100 flex justify-between font-black text-2xl text-slate-800 tracking-tighter">
                <span>Total</span>
                <span>Rs. {total}</span>
              </div>
            </div>

            {/* Coupon Section */}
            {!appliedCoupon ? (
              <div className="space-y-3 pt-4 border-t border-slate-50">
                <p className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Have a coupon?</p>
                <div className="flex gap-2">
                  <input
                    type="text"
                    placeholder="Enter code"
                    className="flex-1 bg-slate-50 border border-slate-200 rounded-card px-4 py-2 text-xs font-black uppercase tracking-widest focus:ring-4 focus:ring-primary/10 outline-none transition-all"
                    value={couponCode}
                    onChange={(e) => setCouponCode(e.target.value.toUpperCase())}
                  />
                  <button 
                    onClick={handleApplyCoupon}
                    className="bg-slate-800 text-white px-4 py-2 rounded-card text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 transition-colors"
                  >
                    Apply
                  </button>
                </div>
                {couponError && <p className="text-[10px] font-black text-red-400 uppercase tracking-widest mt-1">{couponError}</p>}
              </div>
            ) : (
              <div className="bg-green-50 border border-green-100 p-4 rounded-card animate-in fade-in zoom-in-95">
                 <p className="text-[10px] font-black text-green-700 uppercase tracking-widest">Coupon Applied!</p>
                 <p className="text-[9px] font-bold text-green-600 mt-1 uppercase tracking-widest">Rs. {discount} saved on this order.</p>
              </div>
            )}

            <button 
              onClick={handlePlaceOrder}
              className="w-full bg-primary text-white py-5 rounded-card font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:brightness-105 active:scale-95 transition-all flex items-center justify-center gap-3"
            >
              Confirm Order
              <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fillRule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clipRule="evenodd" />
              </svg>
            </button>
            
            <p className="text-[10px] text-center text-slate-400 font-bold uppercase tracking-widest leading-relaxed">
              Local Hyperlocal Service <br/> Freshly Prepared in Birendranagar
            </p>
          </div>
        </div>
      </div>
    </div>
  );
};

export default CartPage;
