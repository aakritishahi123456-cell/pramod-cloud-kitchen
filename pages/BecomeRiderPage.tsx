
import React, { useState } from 'react';

const BecomeRiderPage: React.FC = () => {
  const [formData, setFormData] = useState({
    name: '',
    phone: '',
    bike_number: '',
    area: ''
  });
  const [submitted, setSubmitted] = useState(false);
  const [errors, setErrors] = useState<any>({});

  const validate = () => {
    const newErrors: any = {};
    if (formData.name.length < 3) newErrors.name = "Name must be at least 3 characters.";
    if (!/^\d{10,}$/.test(formData.phone)) newErrors.phone = "Invalid phone number.";
    if (!formData.bike_number) newErrors.bike_number = "Bike number is required.";
    if (!formData.area) newErrors.area = "Please select an area.";
    return newErrors;
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const newErrors = validate();
    if (Object.keys(newErrors).length > 0) {
      setErrors(newErrors);
      return;
    }
    setSubmitted(true);
  };

  return (
    <div className="max-w-4xl mx-auto py-12 px-6">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div className="space-y-8">
                <h1 className="text-5xl font-black text-slate-800 tracking-tighter leading-[1.1]">
                    Ride with <br/><span className="text-primary underline decoration-secondary/30 decoration-8 underline-offset-4">Pramod Kitchen.</span>
                </h1>
                <p className="text-slate-500 text-lg font-medium leading-relaxed">
                    Join Birendranagar's fastest growing delivery fleet. Flexible hours, great pay, and a local team.
                </p>
                
                <div className="space-y-6">
                    <div className="flex items-start gap-4">
                        <div className="w-10 h-10 bg-secondary/20 rounded-card flex items-center justify-center text-secondary-800 flex-shrink-0">
                            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.407 2.67 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.407-2.67-1" /></svg>
                        </div>
                        <div>
                            <h4 className="font-black text-slate-800 uppercase text-xs tracking-widest">Weekly Payouts</h4>
                            <p className="text-sm text-slate-400 font-medium">Get paid every Sunday directly to your bank or eSewa.</p>
                        </div>
                    </div>
                    <div className="flex items-start gap-4">
                        <div className="w-10 h-10 bg-primary/10 rounded-card flex items-center justify-center text-primary flex-shrink-0">
                            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 className="font-black text-slate-800 uppercase text-xs tracking-widest">Flexible Hours</h4>
                            <p className="text-sm text-slate-400 font-medium">Choose when you want to deliver. Peak times are lunch and dinner.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div className="bg-white p-10 rounded-card border border-slate-100 shadow-2xl relative overflow-hidden">
                {submitted ? (
                    <div className="text-center space-y-6 py-12 animate-in zoom-in-95 duration-500">
                        <div className="w-20 h-20 bg-secondary/20 rounded-full flex items-center justify-center mx-auto text-secondary">
                            <svg className="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <h3 className="text-2xl font-black text-slate-800 tracking-tight">Application Sent!</h3>
                        <p className="text-slate-500 font-medium text-sm">Our fleet manager will call you within 24 hours to schedule an interview.</p>
                        <button onClick={() => setSubmitted(false)} className="text-[10px] font-black uppercase tracking-[0.2em] text-primary hover:underline">Send another application</button>
                    </div>
                ) : (
                    <>
                    <h3 className="text-xl font-black text-slate-800 uppercase tracking-tight mb-8">Join the Fleet</h3>
                    <form onSubmit={handleSubmit} className="space-y-6">
                        <div className="space-y-1.5">
                            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Full Name</label>
                            <input 
                                value={formData.name}
                                onChange={(e) => setFormData({...formData, name: e.target.value})}
                                type="text" 
                                className="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none"
                            />
                            {errors.name && <span className="text-[10px] text-red-500 font-bold uppercase">{errors.name}</span>}
                        </div>
                        <div className="space-y-1.5">
                            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Phone Number</label>
                            <input 
                                value={formData.phone}
                                onChange={(e) => setFormData({...formData, phone: e.target.value})}
                                type="tel" 
                                className="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none"
                            />
                            {errors.phone && <span className="text-[10px] text-red-500 font-bold uppercase">{errors.phone}</span>}
                        </div>
                        <div className="grid grid-cols-2 gap-4">
                            <div className="space-y-1.5">
                                <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Bike Number</label>
                                <input 
                                    value={formData.bike_number}
                                    onChange={(e) => setFormData({...formData, bike_number: e.target.value})}
                                    type="text" 
                                    className="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none"
                                />
                                {errors.bike_number && <span className="text-[10px] text-red-500 font-bold uppercase">{errors.bike_number}</span>}
                            </div>
                            <div className="space-y-1.5">
                                <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest">Primary Area</label>
                                <select 
                                    value={formData.area}
                                    onChange={(e) => setFormData({...formData, area: e.target.value})}
                                    className="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none"
                                >
                                    <option value="">Select Area</option>
                                    <option value="MWU Campus">MWU Campus</option>
                                    <option value="Birendranagar-12">Birendranagar-12</option>
                                    <option value="Airport Area">Airport Area</option>
                                    <option value="Kala Gaun">Kala Gaun</option>
                                </select>
                                {errors.area && <span className="text-[10px] text-red-500 font-bold uppercase">{errors.area}</span>}
                            </div>
                        </div>
                        
                        <button type="submit" className="w-full bg-slate-800 text-white py-4 rounded-card font-black text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-slate-800/20 hover:brightness-110 active:scale-95 transition-all">
                            Apply Now
                        </button>
                    </form>
                    </>
                )}
            </div>
        </div>
    </div>
  );
};

export default BecomeRiderPage;
