import React, { useState } from 'react';
import { useApp } from '../store';
import OrderStatusTimeline from '../components/OrderStatusTimeline';

const TrackOrderPage: React.FC = () => {
  const { orders, riders } = useApp();
  const [orderIdInput, setOrderIdInput] = useState('');
  const [foundOrder, setFoundOrder] = useState<any>(null);
  const [error, setError] = useState<string | null>(null);

  const handleTrack = (e: React.FormEvent) => {
    e.preventDefault();
    if (!orderIdInput.trim()) return;

    const searchTerm = orderIdInput.trim().toUpperCase();
    const order = orders.find(o => 
      o.id.toUpperCase() === searchTerm || 
      o.id.endsWith(searchTerm)
    );

    if (order) {
      setFoundOrder(order);
      setError(null);
    } else {
      setFoundOrder(null);
      setError(`We couldn't find order ${searchTerm}. Please check your receipt.`);
    }
  };

  const rider = foundOrder && foundOrder.rider_id ? riders.find(r => r.id === foundOrder.rider_id) : null;

  return (
    <div className="max-w-2xl mx-auto py-12 px-6 animate-in fade-in duration-700">
      <div className="text-center mb-12 space-y-4">
          <div className="inline-flex items-center gap-2 bg-secondary/10 px-4 py-1.5 rounded-full border border-secondary/20 mb-2">
            <span className="w-1.5 h-1.5 bg-secondary rounded-full animate-pulse"></span>
            <span className="text-[9px] font-black uppercase tracking-[0.2em] text-secondary-800">Live Logistics Feed</span>
          </div>
          <h1 className="text-5xl font-black text-slate-800 tracking-tighter">Your Food Journey</h1>
          <p className="text-slate-400 font-bold uppercase text-[10px] tracking-[0.3em]">Birendranagar • Surkhet Tracking System</p>
      </div>

      <div className="bg-white p-10 rounded-[28px] border border-slate-100 shadow-2xl shadow-slate-200/50">
          <form onSubmit={handleTrack} className="space-y-6">
              <div className="relative group">
                  <input 
                      type="text" 
                      value={orderIdInput}
                      onChange={(e) => setOrderIdInput(e.target.value)}
                      placeholder="Order ID (e.g. 1234)"
                      className="w-full pl-8 pr-28 py-6 bg-slate-50 border border-slate-100 rounded-[20px] text-xl font-black tracking-widest placeholder:font-bold placeholder:tracking-normal placeholder:text-slate-300 focus:ring-4 focus:ring-primary/10 focus:bg-white outline-none transition-all uppercase"
                  />
                  <button 
                      type="submit"
                      className="absolute right-3 top-3 bottom-3 bg-slate-800 text-white px-8 rounded-[14px] text-[10px] font-black uppercase tracking-widest hover:bg-primary transition-all shadow-xl shadow-slate-800/20 active:scale-95"
                  >
                      Track
                  </button>
              </div>

              {error && (
                  <p className="text-[10px] font-black text-red-500 uppercase tracking-widest text-center animate-in slide-in-from-top-2">{error}</p>
              )}
          </form>

          {foundOrder && (
              <div className="mt-12 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-700">
                  <div className="flex justify-between items-end border-b border-slate-50 pb-8">
                      <div>
                          <p className="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Live Order</p>
                          <h2 className="text-3xl font-black text-slate-800 tracking-tighter mt-1 uppercase">#{foundOrder.id}</h2>
                      </div>
                      <div className="text-right">
                          <p className="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Est. Delivery</p>
                          <p className="text-sm font-black text-primary uppercase mt-1">35-40 Minutes</p>
                      </div>
                  </div>

                  <OrderStatusTimeline orderId={foundOrder.id} />

                  <div className="bg-slate-50 p-6 rounded-[20px] border border-slate-100">
                      <h4 className="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Order Items</h4>
                      <div className="space-y-3">
                          {foundOrder.items.map((item: any) => (
                              <div key={item.id} className="flex justify-between items-center">
                                  <span className="text-xs font-bold text-slate-600 uppercase">{item.name} <span className="text-slate-300 ml-1">x {item.quantity}</span></span>
                                  <span className="text-xs font-black text-slate-800">Rs. {number_format(item.price * item.quantity)}</span>
                              </div>
                          ))}
                          <div className="pt-3 mt-3 border-t border-slate-200 flex justify-between items-center">
                              <span className="text-[10px] font-black text-slate-800 uppercase">Total to Pay (COD)</span>
                              <span className="text-lg font-black text-slate-800">Rs. {number_format(foundOrder.total_amount)}</span>
                          </div>
                      </div>
                  </div>

                  <div className="flex items-center gap-4 text-slate-300 justify-center pt-4">
                      <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                      <p className="text-[9px] font-black uppercase tracking-[0.3em]">Hyperlocal Encrypted Feed</p>
                  </div>
              </div>
          )}
      </div>

      <div className="mt-12 text-center">
          <p className="text-xs font-medium text-slate-400">Issues with tracking? <button onClick={() => window.location.href='tel:+9779840000000'} className="text-primary font-black uppercase tracking-widest ml-1 hover:underline">Contact Support</button></p>
      </div>
    </div>
  );
};

// Helper for formatting price within the component scope
function number_format(val: number) {
    return new Intl.NumberFormat().format(val);
}

export default TrackOrderPage;