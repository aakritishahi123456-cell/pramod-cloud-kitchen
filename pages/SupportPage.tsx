
import React from 'react';

const SupportPage: React.FC = () => {
  return (
    <div className="max-w-4xl mx-auto py-16 px-6 space-y-16 animate-in fade-in duration-700">
        <div className="text-center space-y-4">
            <h1 className="text-5xl font-black text-slate-800 tracking-tighter">How can we help?</h1>
            <p className="text-slate-500 font-medium text-lg">Support for the Pramod Kitchen community in Birendranagar.</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div className="bg-white p-10 rounded-card border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all">
                <div className="w-12 h-12 bg-primary/10 text-primary rounded-card flex items-center justify-center">
                    <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                </div>
                <h3 className="text-xl font-black text-slate-800 uppercase tracking-tight">Call Support</h3>
                <p className="text-sm text-slate-500 leading-relaxed font-medium">Available during kitchen hours (10 AM - 9 PM) for urgent order changes or issues.</p>
                <a href="tel:+9779840000000" className="inline-block text-sm font-black text-primary uppercase tracking-widest">+977 9840 000000</a>
            </div>

            <div className="bg-white p-10 rounded-card border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all">
                <div className="w-12 h-12 bg-secondary/20 text-secondary-800 rounded-card flex items-center justify-center">
                    <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                </div>
                <h3 className="text-xl font-black text-slate-800 uppercase tracking-tight">WhatsApp Us</h3>
                <p className="text-sm text-slate-500 leading-relaxed font-medium">Message us for quick queries about the menu, catering, or your current order status.</p>
                <button className="inline-block text-sm font-black text-secondary-800 uppercase tracking-widest text-left">Open WhatsApp Chat</button>
            </div>
        </div>

        <div className="space-y-8">
            <h2 className="text-2xl font-black text-slate-800 tracking-tight text-center uppercase">Frequently Asked Questions</h2>
            <div className="grid gap-4">
                {[
                    {q: 'What are your delivery hours?', a: 'Our kitchen is active from 10:00 AM to 9:30 PM, seven days a week.'},
                    {q: 'Is there a minimum order amount?', a: 'No minimum order, but there is a standard delivery fee of Rs. 30 for all orders.'},
                    {q: 'Can I cancel my order?', a: 'Orders can be cancelled from your dashboard as long as the status is "Pending". Once preparation starts, cancellation is not possible.'},
                ].map((faq, i) => (
                    <div key={i} className="bg-white p-6 rounded-card border border-slate-100 shadow-sm">
                        <h4 className="font-black text-slate-800 text-sm mb-2 uppercase tracking-tight">{faq.q}</h4>
                        <p className="text-sm text-slate-500 font-medium">{faq.a}</p>
                    </div>
                ))}
            </div>
        </div>
    </div>
  );
};

export default SupportPage;
