import React, { useEffect, useState } from 'react';
import { useApp } from '../store';
import { OrderStatus } from '../types';

interface OrderStatusTimelineProps {
  orderId: string;
}

const OrderStatusTimeline: React.FC<OrderStatusTimelineProps> = ({ orderId }) => {
  const { orders } = useApp();
  const [lastRefreshed, setLastRefreshed] = useState(new Date());
  
  const order = orders.find(o => o.id === orderId);

  useEffect(() => {
    const interval = setInterval(() => {
      setLastRefreshed(new Date());
    }, 10000);
    return () => clearInterval(interval);
  }, [orderId]);

  if (!order) return null;

  const steps: { status: OrderStatus; label: string; icon: React.ReactNode }[] = [
    { 
      status: 'pending', 
      label: 'Order Received',
      icon: <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
    },
    { 
      status: 'preparing', 
      label: 'Preparation',
      icon: <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
    },
    { 
      status: 'assigned', 
      label: 'Rider Assigned',
      icon: <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
    },
    { 
      status: 'delivering', 
      label: 'Delivering',
      icon: <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M13 10V3L4 14h7v7l9-11h-7z" />
    },
    { 
      status: 'completed', 
      label: 'Completed',
      icon: <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
    }
  ];

  const statusRank = {
    'pending': 1,
    'preparing': 2,
    'assigned': 3,
    'accepted': 3,
    'delivering': 4,
    'completed': 5,
    'cancelled': 0
  };

  const currentRank = statusRank[order.status] ?? 1;

  return (
    <div className="space-y-8 py-4 animate-in fade-in duration-700">
      <div className="relative">
        {/* Background Connector Line */}
        <div className="absolute left-6 top-2 bottom-2 w-0.5 bg-slate-100 hidden sm:block"></div>
        <div className="absolute left-6 top-2 bottom-2 w-0.5 bg-slate-100 block sm:hidden"></div>

        <div className="space-y-12 relative">
          {steps.map((step, idx) => {
            const stepRank = idx + 1;
            const isCompleted = currentRank >= stepRank;
            const isCurrent = currentRank === stepRank;
            const logEntry = order.status_logs.find(l => l.status === step.status);
            
            return (
              <div key={step.status} className="flex items-start gap-6 group">
                {/* Icon Container */}
                <div className="relative z-10">
                  <div 
                    className={`w-12 h-12 rounded-full flex items-center justify-center transition-all duration-700 ${
                      isCurrent 
                        ? 'bg-primary text-white shadow-xl shadow-primary/30 scale-110' 
                        : isCompleted 
                        ? 'bg-secondary text-slate-800' 
                        : 'bg-white border-2 border-slate-100 text-slate-200'
                    }`}
                  >
                    {isCurrent && (
                      <div className="absolute inset-0 rounded-full bg-primary animate-ping opacity-25"></div>
                    )}
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      {step.icon}
                    </svg>
                  </div>
                </div>

                {/* Content */}
                <div className="flex-1 pt-1">
                  <div className="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                    <h4 className={`text-xs font-black uppercase tracking-widest ${
                      isCompleted ? 'text-slate-800' : 'text-slate-300'
                    }`}>
                      {step.label}
                    </h4>
                    
                    {isCurrent ? (
                      <span className="text-[10px] font-black text-primary uppercase mt-1 sm:mt-0 animate-pulse tracking-widest">
                        Live Tracking...
                      </span>
                    ) : isCompleted && logEntry ? (
                      <span className="text-[10px] font-bold text-slate-400 uppercase mt-1 sm:mt-0 tracking-widest">
                        {new Date(logEntry.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                      </span>
                    ) : null}
                  </div>
                  
                  {isCurrent && step.status === 'preparing' && (
                    <div className="mt-4 bg-slate-50 border border-slate-100 p-4 rounded-xl max-w-sm animate-in slide-in-from-left-2">
                       <p className="text-[10px] font-medium text-slate-500 leading-relaxed italic">
                         "Our chef is carefully crafting your meal with local spices. Hang tight!"
                       </p>
                    </div>
                  )}

                  {isCompleted && step.status === 'assigned' && order.rider_id && (
                     <div className="mt-4 flex items-center gap-3 bg-secondary/10 px-4 py-3 rounded-xl border border-secondary/20 max-w-xs animate-in slide-in-from-left-2">
                        <div className="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-[10px] font-black uppercase">
                            {order.rider_id.charAt(0)}
                        </div>
                        <div>
                            <p className="text-[10px] font-black text-slate-800 uppercase leading-none">Rider Dispatched</p>
                            <p className="text-[9px] font-bold text-secondary-800 uppercase tracking-widest mt-1">Order assigned</p>
                        </div>
                     </div>
                  )}
                </div>
              </div>
            );
          })}
        </div>
      </div>

      <div className="pt-8 border-t border-slate-100 flex justify-between items-center">
        <div className="flex items-center gap-2">
          <div className="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
          <span className="text-[9px] font-black text-slate-400 uppercase tracking-widest">Live Status Update</span>
        </div>
        <span className="text-[9px] font-bold text-slate-300 uppercase tracking-widest">
          Refreshed: {lastRefreshed.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' })}
        </span>
      </div>
    </div>
  );
};

export default OrderStatusTimeline;