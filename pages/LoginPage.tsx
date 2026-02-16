import React, { useState } from 'react';
import { useApp } from '../store';
import { UserRole } from '../types';

interface LoginPageProps {
  onSuccess: () => void;
}

const LoginPage: React.FC<LoginPageProps> = ({ onSuccess }) => {
  const { setCurrentUser, intendedItem, addToCart, setIntendedItem } = useApp();
  
  const [isRegistering, setIsRegistering] = useState(false);
  const [role, setRole] = useState<UserRole>('customer');
  
  // Form States
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [name, setName] = useState('');
  const [address, setAddress] = useState('');
  const [collegeName, setCollegeName] = useState('');
  
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);

    // Common Validation
    if (phone.length < 10) {
      setError('Please enter a 10-digit Nepali phone number.');
      return;
    }
    if (password.length < 4) {
      setError('Password must be at least 4 characters.');
      return;
    }

    if (isRegistering && !name.trim()) {
      setError('Please enter your full name.');
      return;
    }

    setIsLoading(true);

    // Simulate Network Latency
    setTimeout(() => {
      const userData = {
        id: `u-${role}-${Date.now()}`,
        name: isRegistering ? name : (role === 'admin' ? 'Admin Pramod' : 'Pramod Student'),
        phone: phone,
        role: role,
        address: isRegistering ? address : (role === 'admin' ? 'Birendranagar Hub HQ' : 'Mid-Western University Girls Hostel'),
        college_name: isRegistering ? collegeName : undefined
      };

      setCurrentUser(userData);

      // Fulfill auto-add logic for students
      if (role === 'customer' && intendedItem) {
        addToCart(intendedItem);
        setIntendedItem(null);
      }

      setIsLoading(false);
      onSuccess();
    }, 1000);
  };

  return (
    <div className="max-w-md mx-auto py-12 px-6 animate-in fade-in slide-in-from-bottom-6 duration-700">
      <div className="text-center mb-10 space-y-3">
        <h2 className="text-4xl font-black text-slate-800 tracking-tighter uppercase">
          {role === 'admin' ? 'Hub Control' : (isRegistering ? 'Join the Kitchen' : 'Welcome Back')}
        </h2>
        <p className="text-slate-400 font-bold uppercase text-[10px] tracking-[0.25em]">
            {role === 'admin' ? 'Administrator Login' : "Surkhet's Premier Cloud Kitchen"}
        </p>
      </div>

      <div className="bg-white p-10 rounded-[28px] shadow-2xl shadow-slate-200/50 border border-slate-100">
        <form onSubmit={handleSubmit} className="space-y-5">
          {isRegistering && (
            <div className="space-y-1.5 animate-in slide-in-from-top-2 duration-300">
              <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name</label>
              <input 
                type="text" 
                value={name}
                onChange={(e) => setName(e.target.value)}
                placeholder="John Doe"
                className="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl text-sm font-bold focus:ring-4 focus:ring-primary/10 focus:bg-white outline-none transition-all placeholder:text-slate-300"
              />
            </div>
          )}

          <div className="space-y-1.5">
            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Phone Number</label>
            <div className="relative group">
                <span className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 font-bold text-sm">+977</span>
                <input 
                    type="tel" 
                    value={phone}
                    onChange={(e) => setPhone(e.target.value.replace(/\D/g, '').slice(0, 10))}
                    placeholder="98XXXXXXXX"
                    className="w-full pl-16 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-xl text-sm font-bold focus:ring-4 focus:ring-primary/10 focus:bg-white outline-none transition-all placeholder:text-slate-200"
                />
            </div>
          </div>

          {!isRegistering && role === 'customer' && (
            <div className="text-right">
                <button type="button" className="text-[9px] font-black text-primary uppercase tracking-widest hover:underline">Forgot Password?</button>
            </div>
          )}

          <div className="space-y-1.5">
            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
            <input 
              type="password" 
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              placeholder="••••••••"
              className="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl text-sm font-bold focus:ring-4 focus:ring-primary/10 focus:bg-white outline-none transition-all placeholder:text-slate-200"
            />
          </div>

          {error && (
            <p className="text-[10px] font-black text-red-500 uppercase tracking-widest text-center animate-shake">
              {error}
            </p>
          )}

          <button 
            type="submit"
            disabled={isLoading}
            className={`w-full ${role === 'admin' ? 'bg-primary' : 'bg-slate-800'} text-white py-5 rounded-xl font-black text-[11px] uppercase tracking-[0.2em] shadow-xl transition-all flex items-center justify-center gap-3 active:scale-95`}
          >
            {isLoading ? (
                <div className="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
            ) : (
                <>
                    {role === 'admin' ? 'Access Dashboard' : (isRegistering ? 'Create Account' : 'Sign in to order')}
                    <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </>
            )}
          </button>
        </form>

        <div className="mt-8 pt-8 border-t border-slate-50 text-center space-y-4">
            {role === 'customer' ? (
                <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    {isRegistering ? 'Already have an account?' : 'New to Pramod Kitchen?'} 
                    <button 
                      type="button"
                      onClick={() => setIsRegistering(!isRegistering)}
                      className="text-primary font-black ml-1 hover:underline focus:outline-none"
                    >
                      {isRegistering ? 'Sign In Instead' : 'Create Account'}
                    </button>
                </p>
            ) : null}

            <button 
                type="button"
                onClick={() => {
                    setRole(role === 'customer' ? 'admin' : 'customer');
                    setIsRegistering(false);
                }}
                className="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] hover:text-slate-500 transition-colors"
            >
                {role === 'customer' ? 'Internal Staff Access' : 'Return to Customer Login'}
            </button>
        </div>
      </div>

      <p className="mt-12 text-center text-slate-300 font-black text-[9px] uppercase tracking-[0.3em]">
        Handcrafted for Birendranagar • Surkhet
      </p>
    </div>
  );
};

export default LoginPage;