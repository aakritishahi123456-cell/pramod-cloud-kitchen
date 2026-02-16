
import React from 'react';

const PaymentFaqPage: React.FC = () => {
  return (
    <div className="max-w-4xl mx-auto py-16 px-6 space-y-12 animate-in fade-in duration-700">
        <div className="text-center space-y-4">
            <h1 className="text-5xl font-black text-slate-800 tracking-tighter">Payments.</h1>
            <p className="text-slate-500 font-medium text-lg">Simple, transparent billing for students.</p>
        </div>

        <div className="bg-white rounded-card border border-slate-100 shadow-sm overflow-hidden">
            <div className="bg-slate-50 p-8 border-b border-slate-100 flex items-center gap-6">
                <div className="w-16 h-16 bg-secondary/20 rounded-full flex items-center justify-center text-secondary-800">
                    <svg className="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <div>
                    <h3 className="text-xl font-black text-slate-800 uppercase tracking-tight">Cash on Delivery</h3>
                    <p className="text-sm text-slate-500 font-medium">Our primary payment method for all local deliveries.</p>
                </div>
            </div>
            <div className="p-8 space-y-8">
                <div className="space-y-4">
                    <h4 className="text-sm font-black text-slate-800 uppercase tracking-widest">How it works</h4>
                    <p className="text-sm text-slate-500 leading-relaxed font-medium">
                        When your rider arrives, you can pay the total amount in cash. Please try to have the exact change ready, especially for deliveries to hostel gates.
                    </p>
                </div>
                <div className="space-y-4">
                    <h4 className="text-sm font-black text-slate-800 uppercase tracking-widest">Coming Soon: eSewa & Khalti</h4>
                    <p className="text-sm text-slate-500 leading-relaxed font-medium">
                        We are currently integrating with local digital wallets to make your payment process even smoother. Stay tuned for updates!
                    </p>
                </div>
            </div>
        </div>
    </div>
  );
};

export default PaymentFaqPage;
