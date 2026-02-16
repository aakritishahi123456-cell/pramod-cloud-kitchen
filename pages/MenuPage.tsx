import React, { useState, useEffect, useMemo } from 'react';
import { useApp } from '../store';
import { MenuItem } from '../types';

const ProductDetailModal: React.FC<{ item: MenuItem; onClose: () => void; onIntended: (item: MenuItem) => void }> = ({ item, onClose, onIntended }) => {
  const { addToCart, kitchen, currentUser } = useApp();
  const [activeImageIndex, setActiveImageIndex] = useState(0);

  const sortedImages = [...item.images].sort((a, b) => {
    if (a.is_primary) return -1;
    if (b.is_primary) return 1;
    return a.sort_order - b.sort_order;
  });

  const handleAction = () => {
    if (!currentUser) {
      onIntended(item);
    } else {
      addToCart(item);
      onClose();
    }
  };

  const discountedPrice = useMemo(() => {
    if (!item.current_offer) return item.price;
    if (item.current_offer.discount_type === 'percent') {
      return item.price - (item.price * item.current_offer.discount_value / 100);
    }
    return Math.max(0, item.price - item.current_offer.discount_value);
  }, [item]);

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
      <div className="bg-white w-full max-w-4xl rounded-card shadow-2xl overflow-hidden flex flex-col md:flex-row animate-in zoom-in-95 duration-300">
        <div className="md:w-1/2 bg-slate-100 relative group border-r border-slate-50">
          <div className="aspect-[4/3] md:aspect-square relative overflow-hidden">
             <img 
               src={sortedImages[activeImageIndex]?.image_path} 
               className="w-full h-full object-cover transition-all duration-700" 
               alt={item.name} 
             />
             {item.current_offer && (
               <div className="absolute top-6 left-6 bg-[#FF9760] text-white px-4 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-xl animate-bounce">
                  {item.current_offer.discount_type === 'percent' ? `${item.current_offer.discount_value}% OFF` : `SAVE Rs. ${item.current_offer.discount_value}`}
               </div>
             )}
             {sortedImages.length > 1 && (
               <>
                <button 
                  onClick={() => setActiveImageIndex(prev => (prev === 0 ? sortedImages.length - 1 : prev - 1))}
                  className="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity"
                >
                  <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button 
                  onClick={() => setActiveImageIndex(prev => (prev === sortedImages.length - 1 ? 0 : prev + 1))}
                  className="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity"
                >
                  <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M9 5l7 7-7 7" /></svg>
                </button>
               </>
             )}
          </div>
          <div className="p-4 flex gap-2 overflow-x-auto no-scrollbar">
            {sortedImages.map((img, idx) => (
              <button 
                key={img.id}
                onClick={() => setActiveImageIndex(idx)}
                className={`w-16 h-16 rounded-[8px] overflow-hidden border-2 flex-shrink-0 transition-all ${activeImageIndex === idx ? 'border-primary shadow-lg' : 'border-transparent opacity-60'}`}
              >
                <img src={img.thumbnail_path || img.image_path} className="w-full h-full object-cover" alt={`${item.name} view ${idx + 1}`} />
              </button>
            ))}
          </div>
        </div>

        <div className="md:w-1/2 p-8 md:p-12 flex flex-col justify-between">
          <div>
            <div className="flex justify-between items-start mb-4">
              <span className="bg-primary/10 text-primary px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">{item.category}</span>
              <button onClick={onClose} className="text-slate-300 hover:text-slate-600 transition-colors">
                <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>
            <h2 className="text-3xl md:text-4xl font-black text-slate-800 tracking-tighter mb-4">{item.name}</h2>
            <p className="text-slate-500 font-medium leading-relaxed mb-8">{item.full_description}</p>
            <div className="bg-slate-50 p-6 rounded-[12px] border border-slate-100 shadow-inner">
               <div className="flex justify-between items-center mb-1">
                 <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Price per Plate</span>
                 <div className="text-right">
                    {item.current_offer && (
                      <span className="text-xs font-bold text-slate-400 line-through mr-2">Rs. {item.price}</span>
                    )}
                    <span className="text-2xl font-black text-slate-800">Rs. {discountedPrice}</span>
                 </div>
               </div>
               <p className="text-[9px] font-bold text-slate-400 uppercase tracking-widest">+ Rs. 30 Delivery Fee (Standard)</p>
            </div>
          </div>
          <div className="pt-8">
            <button
              disabled={!item.is_available || kitchen.status === 'closed'}
              onClick={handleAction}
              className={`w-full py-5 rounded-card font-black text-[12px] uppercase tracking-[0.2em] transition-all flex items-center justify-center gap-3 shadow-xl ${
                item.is_available && kitchen.status === 'open' 
                ? 'bg-[#FF9760] text-white hover:brightness-105 shadow-[#FF9760]/20' 
                : 'bg-slate-100 text-slate-300 cursor-not-allowed'
              }`}
            >
              <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
              {kitchen.status === 'closed' ? 'Closed' : (item.is_available ? 'Add to my Basket' : 'Out of Stock')}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

interface MenuPageProps {
  onNavigate: (view: string) => void;
}

const MenuPage: React.FC<MenuPageProps> = ({ onNavigate }) => {
  const { menu, addToCart, kitchen, currentUser, setIntendedItem } = useApp();
  const [searchTerm, setSearchTerm] = useState('');
  const [debouncedSearch, setDebouncedSearch] = useState('');
  const [activeCategory, setActiveCategory] = useState<string>('All');
  const [selectedProduct, setSelectedProduct] = useState<MenuItem | null>(null);

  useEffect(() => {
    const handler = setTimeout(() => {
      setDebouncedSearch(searchTerm);
    }, 500);
    return () => clearTimeout(handler);
  }, [searchTerm]);

  const categories = ['All', ...Array.from(new Set(menu.map(m => m.category)))];

  const filteredMenu = menu.filter(item => {
    const matchesSearch = item.name.toLowerCase().includes(debouncedSearch.toLowerCase());
    const matchesCategory = activeCategory === 'All' || item.category === activeCategory;
    return matchesSearch && matchesCategory;
  });

  const offerItems = menu.filter(m => m.current_offer && m.is_available);

  const handleAddToCart = (item: MenuItem) => {
    if (!currentUser) {
      setIntendedItem(item);
      onNavigate('login');
    } else {
      addToCart(item);
    }
  };

  return (
    <div className="space-y-12 animate-in fade-in duration-700 pb-20">
      {/* 🚀 PREMIUM HERO SECTION */}
      <section className="relative bg-white rounded-[24px] md:rounded-[40px] overflow-hidden shadow-2xl border border-slate-100 min-h-[500px] flex items-center justify-center text-center p-8 md:p-20 hero-mesh">
        <div className="hidden lg:block absolute top-12 left-12 w-48 h-48 animate-float pointer-events-none opacity-95">
           <img src="https://images.unsplash.com/photo-1534422298391-e4f8c170db06?auto=format&fit=crop&q=90&w=400" className="rounded-full shadow-2xl border-[6px] border-white rotate-[-15deg] object-cover" alt="Ultra Realistic Momo" />
        </div>
        <div className="hidden lg:block absolute top-20 right-16 w-52 h-52 animate-float-fast pointer-events-none opacity-95">
           <img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&q=90&w=400" className="rounded-full shadow-2xl border-[6px] border-white rotate-[15deg] object-cover" alt="Ultra Realistic Biryani" />
        </div>

        {/* Content */}
        <div className="relative z-10 max-w-4xl space-y-8 animate-in slide-in-from-bottom-8 duration-1000">
          <div className="inline-flex items-center gap-2 bg-secondary/20 px-5 py-2 rounded-full border border-secondary/40 backdrop-blur-md shadow-sm">
             <span className="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(34,197,94,0.6)]"></span>
             <span className="text-[10px] font-black uppercase tracking-[0.2em] text-slate-800">Kitchen is active in Birendranagar</span>
          </div>

          <h1 className="text-6xl md:text-8xl font-black text-slate-800 tracking-tighter leading-[0.9] drop-shadow-sm">
            Better food for <br/>
            <span className="text-primary italic drop-shadow-none">more people.</span>
          </h1>

          <p className="text-slate-500 text-lg md:text-2xl font-medium max-w-xl mx-auto leading-relaxed">
            Experience the gold standard of cloud kitchens. Fresh, honest, and hyperlocal flavors delivered within 35 minutes.
          </p>

          <div className="flex flex-col sm:flex-row items-center justify-center gap-6 pt-6">
            <button 
              onClick={() => window.scrollTo({ top: 800, behavior: 'smooth' })}
              className="bg-slate-800 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-slate-800/30 hover:scale-105 hover:bg-slate-700 active:scale-95 transition-all group flex items-center gap-3"
            >
              Order Online
              <svg className="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </button>
            <div className="flex items-center gap-4 px-6 py-2 bg-white/40 backdrop-blur-sm rounded-full border border-white/60">
               <div className="text-left">
                  <p className="text-[11px] font-black text-slate-800 uppercase tracking-tighter leading-none">4.9/5 Average Rating</p>
                  <p className="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">Join 2,500+ daily foodies</p>
               </div>
            </div>
          </div>
        </div>
      </section>

      {/* Filter bar */}
      <div className="sticky top-[72px] z-40 bg-surface/95 backdrop-blur-xl py-6 border-b border-slate-200/40">
        <div className="flex flex-col md:flex-row gap-6">
          <div className="flex-1 relative group">
            <div className="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
              <svg className="h-5 w-5 text-slate-300 group-focus-within:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <input
              type="text"
              placeholder="Hungry for something specific?"
              className="w-full pl-14 pr-6 py-4 bg-white border border-slate-200 rounded-card text-sm font-medium focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all shadow-sm group-hover:border-slate-300"
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
            />
          </div>
          <div className="md:w-80 relative">
             <select
              value={activeCategory}
              onChange={(e) => setActiveCategory(e.target.value)}
              className="w-full pl-6 pr-14 py-4 bg-white border border-slate-200 rounded-card text-[12px] font-black uppercase tracking-widest text-slate-800 focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all shadow-sm appearance-none cursor-pointer hover:border-slate-300"
             >
                {categories.map(cat => (
                  <option key={cat} value={cat}>{cat} Selection</option>
                ))}
             </select>
             <div className="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none text-slate-400">
               <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                 <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M19 9l-7 7-7-7" />
               </svg>
             </div>
          </div>
        </div>
      </div>

      {filteredMenu.length > 0 ? (
        <section className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10 animate-in fade-in duration-500">
          {filteredMenu.map(item => {
            const primaryImg = item.images.find(img => img.is_primary) || item.images[0];
            
            const discountedPrice = item.current_offer?.discount_type === 'percent' 
                ? item.price - (item.price * item.current_offer.discount_value / 100)
                : item.price - (item.current_offer?.discount_value || 0);

            return (
              <div key={item.id} className="bg-white rounded-card overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col group border border-slate-100/60">
                <div 
                  onClick={() => setSelectedProduct(item)}
                  className="aspect-[4/3] overflow-hidden relative bg-slate-100 cursor-pointer"
                >
                  <img 
                    src={primaryImg?.image_path} 
                    alt={item.name} 
                    loading="lazy"
                    className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 grayscale-[0.05] group-hover:grayscale-0" 
                  />
                  
                  {/* Grid Item Offer Badge */}
                  {item.current_offer && (
                    <div className="absolute top-4 left-4 bg-primary text-white px-3 py-1 rounded font-black text-[9px] uppercase tracking-widest shadow-xl">
                        {item.current_offer.discount_type === 'percent' ? `${item.current_offer.discount_value}% OFF` : `Rs. ${item.current_offer.discount_value} OFF`}
                    </div>
                  )}

                  {!item.is_available && (
                    <div className="absolute inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center">
                      <span className="bg-white text-slate-900 px-6 py-2.5 rounded-card text-[10px] font-black uppercase tracking-[0.2em] shadow-xl">Offline</span>
                    </div>
                  )}
                  <div className="absolute top-4 right-4">
                     <span className="bg-white/80 backdrop-blur-md text-slate-800 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm border border-white/40">
                       {item.category}
                     </span>
                  </div>
                </div>
                <div className="p-8 flex-1 flex flex-col">
                  <div className="flex justify-between items-start mb-4">
                    <h3 onClick={() => setSelectedProduct(item)} className="font-black text-slate-800 text-lg leading-tight group-hover:text-primary transition-colors tracking-tight cursor-pointer">
                      {item.name}
                    </h3>
                    <div className="text-right">
                       {item.current_offer && (
                         <span className="text-[10px] font-bold text-slate-400 line-through block leading-none">Rs.{item.price}</span>
                       )}
                       <span className="font-black text-slate-900 text-base">Rs.{discountedPrice}</span>
                    </div>
                  </div>
                  <p className="text-slate-400 text-xs font-medium leading-relaxed mb-8 flex-1">
                    {item.short_description}
                  </p>
                  <button
                    disabled={!item.is_available || kitchen.status === 'closed'}
                    onClick={() => handleAddToCart(item)}
                    className={`w-full py-4 rounded-card font-black text-[11px] uppercase tracking-[0.2em] transition-all flex items-center justify-center gap-2 shadow-lg shadow-slate-100 ${
                      item.is_available && kitchen.status === 'open' 
                      ? 'bg-secondary text-slate-800 hover:brightness-95 hover:shadow-secondary/30 active:scale-95' 
                      : 'bg-slate-100 text-slate-300 cursor-not-allowed'
                    }`}
                  >
                    <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    {kitchen.status === 'closed' ? 'Closed' : (item.is_available ? 'Add to Basket' : 'Unavailable')}
                  </button>
                </div>
              </div>
            );
          })}
        </section>
      ) : (
        <div className="py-40 text-center bg-white rounded-card border-2 border-dashed border-slate-200 animate-in fade-in zoom-in-95 duration-500">
          <h3 className="font-black text-slate-800 text-xl tracking-tight uppercase">No results found</h3>
          <p className="text-slate-400 text-sm mt-2 font-medium">Try searching for Biryani or Momo</p>
        </div>
      )}

      {selectedProduct && (
        <ProductDetailModal item={selectedProduct} onClose={() => setSelectedProduct(null)} onIntended={handleAddToCart} />
      )}
    </div>
  );
};

export default MenuPage;