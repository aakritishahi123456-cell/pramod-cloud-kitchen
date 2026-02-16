import React, { useState, useMemo } from 'react';
import { useApp } from '../store';
import { Order, OrderStatus, MenuItem, Review } from '../types';
import OrderStatusTimeline from '../components/OrderStatusTimeline';
import ReviewForm from '../components/ReviewForm';

const StatusBadge: React.FC<{ status: OrderStatus }> = ({ status }) => {
  const colors = {
    pending: 'bg-yellow-100 text-yellow-700',
    assigned: 'bg-blue-100 text-blue-700',
    accepted: 'bg-blue-100 text-blue-700',
    delivering: 'bg-purple-100 text-purple-700',
    completed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700'
  };
  return (
    <span className={`px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider ${colors[status]}`}>
      {status}
    </span>
  );
};

const DashboardPage: React.FC = () => {
  const { 
    currentUser, orders, riders, updateOrderStatus, 
    menu, toggleMenuItemAvailability, deleteMenuItem, kitchen, setKitchen,
    reviews, deleteReview
  } = useApp();
  
  const [adminTab, setAdminTab] = useState<'orders' | 'menu' | 'reviews'>('orders');
  const [customerTab, setCustomerTab] = useState<'ongoing' | 'completed'>('ongoing');
  const [reviewOrder, setReviewOrder] = useState<Order | null>(null);

  if (currentUser?.role === 'customer') {
    const ongoingStatuses = ['pending', 'assigned', 'delivering', 'accepted'];
    const filteredOrders = orders.filter(o => o.user_id === currentUser.id && (customerTab === 'ongoing' ? ongoingStatuses.includes(o.status) : !ongoingStatuses.includes(o.status)));

    return (
      <div className="max-w-4xl mx-auto space-y-8 animate-in fade-in duration-500 pb-12">
        <header className="border-b border-accent/20 pb-6 flex justify-between items-end">
          <div>
            <h2 className="text-3xl font-black text-slate-800 tracking-tight">My Orders</h2>
            <p className="text-xs font-bold text-accent uppercase tracking-widest mt-1">Order History & Status</p>
          </div>
        </header>
        <div className="flex gap-6 border-b border-slate-200 mb-6">
          <button onClick={() => setCustomerTab('ongoing')} className={`pb-4 px-1 text-[11px] font-black uppercase tracking-[0.2em] relative ${customerTab === 'ongoing' ? 'text-primary' : 'text-slate-400'}`}>Ongoing {customerTab === 'ongoing' && <div className="absolute bottom-0 left-0 w-full h-1 bg-primary rounded-full"></div>}</button>
          <button onClick={() => setCustomerTab('completed')} className={`pb-4 px-1 text-[11px] font-black uppercase tracking-[0.2em] relative ${customerTab === 'completed' ? 'text-primary' : 'text-slate-400'}`}>Completed {customerTab === 'completed' && <div className="absolute bottom-0 left-0 w-full h-1 bg-primary rounded-full"></div>}</button>
        </div>
        <div className="grid gap-4">
            {filteredOrders.map(order => (
                <div key={order.id} className="bg-white p-6 rounded-card shadow-sm border border-slate-100 space-y-4">
                    <div className="flex justify-between items-center">
                      <span className="font-black text-slate-800 text-lg tracking-tighter">{order.id}</span>
                      <StatusBadge status={order.status} />
                    </div>
                    {customerTab === 'completed' && !order.has_review && (
                        <div className="pt-4 border-t border-slate-50 flex justify-between items-center">
                            <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">How was the food?</p>
                            <button onClick={() => setReviewOrder(order)} className="bg-secondary text-slate-800 px-6 py-2.5 rounded-lg text-[10px] font-black uppercase tracking-widest hover:brightness-95 transition-all">Review Order</button>
                        </div>
                    )}
                </div>
            ))}
        </div>
        {reviewOrder && (
          <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
             <div className="w-full max-w-md bg-white rounded-card p-8 relative shadow-2xl">
                <button onClick={() => setReviewOrder(null)} className="absolute top-4 right-4 text-slate-400 hover:text-slate-800">
                    <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
                {/* Fixed invalid class property by replacing it with className */}
                <h3 className="text-xl font-black text-slate-800 tracking-tight uppercase mb-6 text-center">Review your Meal</h3>
                <ReviewForm order={reviewOrder} onSuccess={() => setReviewOrder(null)} />
             </div>
          </div>
        )}
      </div>
    );
  }

  if (currentUser?.role === 'admin') {
    return (
      <div className="max-w-6xl mx-auto space-y-10 animate-in fade-in duration-500 pb-12">
        <header className="flex justify-between items-end border-b border-accent/20 pb-8">
          <div>
            <h2 className="text-4xl font-black text-slate-800 tracking-tighter">Kitchen Admin</h2>
            <p className="text-slate-500 font-bold text-xs uppercase tracking-[0.2em] mt-2">Birendranagar Main Hub Control</p>
          </div>
        </header>

        <div className="flex gap-8 border-b border-slate-200">
          <button onClick={() => setAdminTab('orders')} className={`pb-4 px-2 text-xs font-black uppercase tracking-[0.2em] relative ${adminTab === 'orders' ? 'text-primary' : 'text-slate-400'}`}>Orders{adminTab === 'orders' && <div className="absolute bottom-0 left-0 w-full h-1.5 bg-primary rounded-full"></div>}</button>
          <button onClick={() => setAdminTab('reviews')} className={`pb-4 px-2 text-xs font-black uppercase tracking-[0.2em] relative ${adminTab === 'reviews' ? 'text-primary' : 'text-slate-400'}`}>Reviews{adminTab === 'reviews' && <div className="absolute bottom-0 left-0 w-full h-1.5 bg-primary rounded-full"></div>}</button>
        </div>

        {adminTab === 'reviews' && (
          <div className="bg-white rounded-card border border-slate-100 overflow-hidden shadow-sm">
             <div className="overflow-x-auto">
                <table className="w-full text-left">
                  <thead className="bg-slate-50 text-slate-500 font-black uppercase text-[10px] tracking-[0.2em]"><tr className="border-b border-slate-100"><th className="px-8 py-5">Customer</th><th className="px-8 py-5">Dish</th><th className="px-8 py-5">Rating</th><th className="px-8 py-5">Comment</th><th className="px-8 py-5">Action</th></tr></thead>
                  <tbody className="divide-y divide-slate-100">
                     {reviews.map(review => {
                        const item = menu.find(m => m.id === review.menu_item_id);
                        return (
                          <tr key={review.id} className="hover:bg-slate-50/50 transition-colors">
                            <td className="px-8 py-6 font-black text-slate-800 text-xs uppercase">{review.user_name}</td>
                            <td className="px-8 py-6 font-bold text-slate-600 text-xs uppercase">{item?.name || 'Deleted Dish'}</td>
                            <td className="px-8 py-6">
                                <div className="flex text-yellow-400">
                                    {[...Array(5)].map((_, i) => (
                                        <svg key={i} className={`w-3 h-3 ${i < review.rating ? 'fill-current' : 'text-slate-200 fill-current'}`} viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    ))}
                                </div>
                            </td>
                            <td className="px-8 py-6 text-sm text-slate-500 italic max-w-xs truncate">{review.comment}</td>
                            <td className="px-8 py-6 text-right">
                               {/* Fixed invalid class property by replacing it with className */}
                               <button onClick={() => deleteReview(review.id)} className="text-red-400 hover:text-red-600 p-2"><svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </td>
                          </tr>
                        );
                     })}
                  </tbody>
                </table>
             </div>
          </div>
        )}
      </div>
    );
  }

  return null;
};

export default DashboardPage;