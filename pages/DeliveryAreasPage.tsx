
import React from 'react';

const DeliveryAreasPage: React.FC = () => {
  return (
    <div className="max-w-4xl mx-auto py-16 px-6 space-y-12 animate-in fade-in duration-700">
        <div className="text-center space-y-4">
            <h1 className="text-5xl font-black text-slate-800 tracking-tighter">Where we deliver.</h1>
            <p className="text-slate-500 font-medium text-lg">Hyperlocal coverage for the heart of Birendranagar, Surkhet.</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="bg-white p-8 rounded-card border border-slate-100 shadow-sm text-center space-y-4">
                <h4 className="text-[10px] font-black text-primary uppercase tracking-[0.2em]">Zone A</h4>
                <h3 className="text-lg font-black text-slate-800 uppercase">MWU Campus</h3>
                <p className="text-xs text-slate-500 font-medium">10-15 Min Delivery</p>
            </div>
            <div className="bg-white p-8 rounded-card border border-slate-100 shadow-sm text-center space-y-4">
                <h4 className="text-[10px] font-black text-secondary-800 uppercase tracking-[0.2em]">Zone B</h4>
                <h3 className="text-lg font-black text-slate-800 uppercase">Birendranagar-12</h3>
                <p className="text-xs text-slate-500 font-medium">15-25 Min Delivery</p>
            </div>
            <div className="bg-white p-8 rounded-card border border-slate-100 shadow-sm text-center space-y-4">
                <h4 className="text-[10px] font-black text-accent uppercase tracking-[0.2em]">Zone C</h4>
                <h3 className="text-lg font-black text-slate-800 uppercase">Airport Area</h3>
                <p className="text-xs text-slate-500 font-medium">25-35 Min Delivery</p>
            </div>
        </div>

        <div className="bg-slate-800 text-white p-12 rounded-card shadow-2xl space-y-6">
            <h2 className="text-3xl font-black tracking-tighter uppercase text-center">Outside our zone?</h2>
            <p className="text-slate-400 max-w-xl mx-auto text-center font-medium">
                We are currently expanding our fleet. If you're located near Dhuliyabit or Subbakuna, please call us directly for bulk orders.
            </p>
        </div>
    </div>
  );
};

export default DeliveryAreasPage;
