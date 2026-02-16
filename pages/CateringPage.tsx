
import React from 'react';

const CateringPage: React.FC = () => {
  return (
    <div className="max-w-5xl mx-auto space-y-12 py-8 animate-in fade-in duration-700 pb-20">
      <header className="text-center space-y-4">
        <h1 className="text-4xl md:text-6xl font-black text-slate-800 tracking-tighter">
          Feeding the <br/><span className="text-primary underline decoration-secondary/30 decoration-8 underline-offset-4">Whole Group.</span>
        </h1>
        <p className="text-slate-500 font-bold uppercase text-[10px] tracking-[0.2em]">Catering & Group Orders for Surkhet</p>
      </header>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <section className="bg-white p-10 rounded-card shadow-sm border border-slate-100 flex flex-col justify-between">
          <div className="space-y-6">
            <h2 className="text-2xl font-black text-slate-800 tracking-tight">Hostel & Campus Parties</h2>
            <p className="text-slate-600 leading-relaxed font-medium">
              Celebrating a birthday in the girls' hostel? Having a department meeting at MWU? We specialize in bulk orders of Momos, Biryani, and Snacks.
            </p>
            <ul className="space-y-4 pt-4">
               {[
                 'Custom Menus Available',
                 'Scheduled Time-Slots',
                 'Bulk Pricing Discounts',
                 'Special Packaging for Freshness'
               ].map(item => (
                 <li key={item} className="flex items-center gap-3 text-sm font-bold text-slate-700">
                    <svg className="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" /></svg>
                    {item}
                 </li>
               ))}
            </ul>
          </div>
          <div className="pt-10">
             <a href="tel:+9779840000000" className="block text-center bg-primary text-white py-5 rounded-card font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:brightness-105 transition-all">
                Call Hub Manager
             </a>
          </div>
        </section>

        <section className="bg-slate-50 p-10 rounded-card border border-slate-200 space-y-8">
           <h3 className="font-black text-slate-800 text-lg uppercase tracking-tight">The Catering Menu</h3>
           <div className="space-y-6">
              {[
                { title: 'The Momo Feast', desc: '50+ Steamed or Jhol Momos with special Surkheti chutney.', price: 'Starting Rs. 700' },
                { title: 'Biryani Bucket', desc: 'Family-sized chicken biryani for 4-6 people.', price: 'Starting Rs. 1,200' },
                { title: 'The Thakali Tray', desc: 'Mini-buffet style veg/non-veg thakali sets.', price: 'Starting Rs. 1,500' }
              ].map((pack, idx) => (
                <div key={idx} className="bg-white p-6 rounded-card shadow-sm border border-slate-100 flex justify-between items-start group hover:border-primary/30 transition-colors">
                  <div>
                    <h4 className="font-black text-slate-800 uppercase text-sm">{pack.title}</h4>
                    <p className="text-xs text-slate-400 mt-1 font-medium">{pack.desc}</p>
                  </div>
                  <span className="text-[10px] font-black text-primary uppercase whitespace-nowrap">{pack.price}</span>
                </div>
              ))}
           </div>
           <p className="text-[10px] text-center text-slate-400 font-bold uppercase tracking-widest leading-relaxed">
             Minimum 24 hours notice required for large orders. <br/> Free delivery within Birendranagar Ring Road.
           </p>
        </section>
      </div>
    </div>
  );
};

export default CateringPage;
