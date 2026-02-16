
import React, { useState } from 'react';
import { useApp } from '../store';

interface LayoutProps {
  children: React.ReactNode;
  activeView: string;
  onNavigate: (view: string) => void;
}

const Layout: React.FC<LayoutProps> = ({ children, activeView, onNavigate }) => {
  const { currentUser, cart, setCurrentUser, notifications, clearNotifications } = useApp();
  const [showNotifications, setShowNotifications] = useState(false);

  const cartCount = cart.reduce((acc, curr) => acc + curr.quantity, 0);
  
  // Filter notifications for current user
  const userNotifications = notifications.filter(n => n.user_id === currentUser?.id);

  return (
    <div className="min-h-screen flex flex-col font-sans">
      {/* Website Navigation Header */}
      <nav className="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm px-6 py-4 flex items-center justify-between border-b border-accent/20">
        <div className="flex items-center gap-3 cursor-pointer group" onClick={() => onNavigate('home')}>
          <div className="w-10 h-10 bg-primary rounded-card flex items-center justify-center text-white font-black text-xl shadow-md shadow-primary/20 group-hover:scale-105 transition-transform">P</div>
          <div>
            <h1 className="text-xl font-black leading-none text-slate-800 tracking-tighter">PRAMOD KITCHEN</h1>
            <p className="text-[9px] text-accent font-black tracking-[0.2em] uppercase mt-0.5">Birendranagar • Surkhet</p>
          </div>
        </div>

        <div className="flex items-center gap-6">
          <div className="hidden md:flex items-center gap-6">
            <button 
              onClick={() => onNavigate('home')}
              className={`text-xs font-black uppercase tracking-widest transition-colors ${activeView === 'home' ? 'text-primary' : 'text-slate-400 hover:text-slate-600'}`}
            >
              Order Online
            </button>
            <button 
              onClick={() => onNavigate('story')}
              className={`text-xs font-black uppercase tracking-widest transition-colors ${activeView === 'story' ? 'text-primary' : 'text-slate-400 hover:text-slate-600'}`}
            >
              Our Story
            </button>
            <button 
              onClick={() => onNavigate('catering')}
              className={`text-xs font-black uppercase tracking-widest transition-colors ${activeView === 'catering' ? 'text-primary' : 'text-slate-400 hover:text-slate-600'}`}
            >
              Catering
            </button>
          </div>
          
          <div className="flex items-center gap-3 border-l border-slate-100 pl-6">
            {currentUser && (
              <div className="relative">
                <button 
                  onClick={() => setShowNotifications(!showNotifications)}
                  className="p-2.5 text-slate-600 hover:bg-slate-50 rounded-card transition-colors relative"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                  </svg>
                  {userNotifications.length > 0 && (
                    <span className="absolute top-2 right-2 bg-red-500 w-2.5 h-2.5 rounded-full border-2 border-white"></span>
                  )}
                </button>

                {showNotifications && (
                  <div className="absolute right-0 mt-3 w-80 bg-white rounded-card shadow-2xl border border-slate-100 py-4 z-[60] animate-in fade-in slide-in-from-top-2">
                    <div className="px-6 pb-3 border-b border-slate-50 flex justify-between items-center">
                      <h3 className="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Activity Log</h3>
                      {userNotifications.length > 0 && (
                        <button onClick={clearNotifications} className="text-[9px] font-black uppercase tracking-widest text-primary hover:underline">Clear</button>
                      )}
                    </div>
                    <div className="max-h-64 overflow-y-auto no-scrollbar">
                      {userNotifications.length === 0 ? (
                        <div className="px-6 py-8 text-center">
                          <p className="text-[10px] font-bold text-slate-300 uppercase tracking-widest">No recent updates</p>
                        </div>
                      ) : (
                        userNotifications.map(n => (
                          <div key={n.id} className="px-6 py-4 hover:bg-slate-50 border-b border-slate-50 last:border-0 group cursor-default">
                             <div className="flex gap-3">
                                <div className="mt-1 w-1.5 h-1.5 rounded-full bg-primary flex-shrink-0"></div>
                                <div>
                                  <p className="text-[11px] font-medium text-slate-600 leading-relaxed">{n.message}</p>
                                  <p className="text-[9px] font-black text-slate-300 uppercase tracking-widest mt-1">
                                    {new Date(n.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} • Via System
                                  </p>
                                </div>
                             </div>
                          </div>
                        ))
                      )}
                    </div>
                  </div>
                )}
              </div>
            )}

            {currentUser?.role === 'customer' && (
              <button 
                onClick={() => onNavigate('cart')}
                className="relative p-2.5 text-slate-600 hover:bg-slate-50 rounded-card transition-colors"
              >
                <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                {cartCount > 0 && (
                  <span className="absolute top-1 right-1 bg-primary text-white text-[10px] font-black h-5 w-5 flex items-center justify-center rounded-full border-2 border-white shadow-sm">
                    {cartCount}
                  </span>
                )}
              </button>
            )}

            {currentUser ? (
              <div className="flex items-center gap-3">
                <button 
                  onClick={() => onNavigate('dashboard')}
                  className="bg-slate-50 text-slate-700 px-4 py-2 rounded-card text-xs font-black uppercase tracking-widest hover:bg-slate-100 transition-all border border-slate-200"
                >
                  Dashboard
                </button>
                <button 
                  onClick={() => { setCurrentUser(null); onNavigate('home'); setShowNotifications(false); }}
                  className="text-xs text-red-400 hover:text-red-500 font-bold p-2"
                  title="Logout"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                </button>
              </div>
            ) : (
              <button 
                onClick={() => onNavigate('login')}
                className="bg-slate-800 text-white px-6 py-2.5 rounded-card text-xs font-black uppercase tracking-widest shadow-lg shadow-slate-800/20 hover:brightness-110 active:scale-95 transition-all"
              >
                Sign In
              </button>
            )}
          </div>
        </div>
      </nav>

      {/* Main Content Area */}
      <main className="flex-1 max-w-7xl mx-auto w-full px-6 py-8">
        {children}
      </main>

      {/* Professional Website Footer */}
      <footer className="bg-white border-t border-accent/20 pt-16 pb-12 px-6">
        <div className="max-w-7xl mx-auto">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div className="space-y-4">
              <h4 className="text-sm font-black uppercase tracking-[0.2em] text-slate-800">Pramod Kitchen</h4>
              <p className="text-slate-500 text-sm leading-relaxed font-medium">
                Serving the students and residents of Birendranagar with authentic, freshly prepared meals from our cloud kitchen.
              </p>
              <div className="flex gap-4 pt-2">
                <a href="#" aria-label="Facebook" className="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-primary transition-colors cursor-pointer">
                  <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
                <a href="#" aria-label="Instagram" className="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-primary transition-colors cursor-pointer">
                  <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
              </div>
            </div>
            
            <div>
              <h4 className="text-xs font-black uppercase tracking-[0.2em] text-slate-800 mb-6">Explore</h4>
              <ul className="space-y-3">
                <li><button onClick={() => onNavigate('home')} aria-label="Order Online" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Order Online</button></li>
                <li><button onClick={() => onNavigate('story')} aria-label="Our Story" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Our Story</button></li>
                <li><button onClick={() => onNavigate('catering')} aria-label="Catering" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Catering</button></li>
                <li><button onClick={() => onNavigate('support')} aria-label="Support" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Support</button></li>
              </ul>
            </div>

            <div>
              <h4 className="text-xs font-black uppercase tracking-[0.2em] text-slate-800 mb-6">Service</h4>
              <ul className="space-y-3">
                <li><button onClick={() => onNavigate('track-order')} aria-label="Track Order" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Track Order</button></li>
                <li><button onClick={() => onNavigate('payment-faq')} aria-label="Payment FAQ" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Payment FAQ</button></li>
                <li><button onClick={() => onNavigate('delivery-areas')} aria-label="Delivery Areas" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer">Delivery Areas</button></li>
                <li><button onClick={() => onNavigate('become-rider')} aria-label="Become a Rider" className="text-sm font-bold text-slate-500 hover:text-primary transition-colors cursor-pointer underline decoration-primary decoration-2 underline-offset-4">Become a Rider</button></li>
              </ul>
            </div>

            <div>
              <h4 className="text-xs font-black uppercase tracking-[0.2em] text-slate-800 mb-6">Contact Us</h4>
              <ul className="space-y-3 text-sm font-medium text-slate-500">
                <li className="flex items-start gap-2">
                  <svg className="w-4 h-4 text-primary mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                  Birendranagar-12, Near MWU Campus Gate
                </li>
                <li className="flex items-center gap-2">
                  <svg className="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                  +977 9840 000000
                </li>
              </ul>
            </div>
          </div>

          <div className="pt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
              © 2024 Pramod Cloud Kitchen. Developed in Birendranagar.
            </p>
            <div className="flex gap-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
              <button className="hover:text-slate-600">Privacy</button>
              <button className="hover:text-slate-600">Terms</button>
              <button className="hover:text-slate-600">Site Map</button>
            </div>
          </div>
        </div>
      </footer>
    </div>
  );
};

export default Layout;
