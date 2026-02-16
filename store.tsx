import React, { createContext, useContext, useState, useMemo } from 'react';
import { User, MenuItem, Order, Rider, Kitchen, OrderStatus, Review, MenuItemImage, Offer, Coupon, Notification, StatusLog } from './types';
import { INITIAL_MENU, INITIAL_KITCHEN, SAMPLE_COUPONS } from './constants';

interface AppContextType {
  currentUser: User | null;
  setCurrentUser: (user: User | null) => void;
  menu: MenuItem[];
  addMenuItem: (item: any) => void;
  updateMenuItem: (id: string, updates: Partial<MenuItem> & { new_images?: string[] }) => void;
  toggleMenuItemAvailability: (id: string) => void;
  deleteMenuItem: (id: string) => void;
  orders: Order[];
  setOrders: React.Dispatch<React.SetStateAction<Order[]>>;
  riders: Rider[];
  kitchen: Kitchen;
  setKitchen: (k: Kitchen) => void;
  cart: { item: MenuItem; quantity: number; price_at_addition: number }[];
  addToCart: (item: MenuItem) => void;
  updateCartQuantity: (itemId: string, delta: number) => void;
  removeFromCart: (itemId: string) => void;
  clearCart: () => void;
  placeOrder: (address: string) => void;
  updateOrderStatus: (orderId: string, status: OrderStatus, riderId?: string) => void;
  reviews: Review[];
  addReview: (menuItemId: string, orderId: string, rating: number, comment: string) => void;
  deleteReview: (reviewId: string) => void;
  intendedItem: MenuItem | null;
  setIntendedItem: (item: MenuItem | null) => void;
  notifications: Notification[];
  clearNotifications: () => void;
  appliedCoupon: Coupon | null;
  applyCoupon: (code: string) => { success: boolean; message: string };
  removeCoupon: () => void;
}

const AppContext = createContext<AppContextType | undefined>(undefined);

const MOCK_REVIEWS: Review[] = [
  { id: 'rev-1', menu_item_id: 'm1', user_id: 'u-customer', rating: 5, comment: 'Best biryani in Surkhet! Fragrant and tender.', created_at: new Date(Date.now() - 86400000).toISOString(), user_name: 'Pramod Student' },
  { id: 'rev-2', menu_item_id: 'm1', user_id: 'u-customer', rating: 4, comment: 'Very good, but maybe a bit spicy for me.', created_at: new Date(Date.now() - 172800000).toISOString(), user_name: 'Regular Customer' },
];

export const AppProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [currentUser, setCurrentUser] = useState<User | null>(null);
  const [menu, setMenu] = useState<MenuItem[]>(INITIAL_MENU.map(m => ({
      ...m,
      short_description: m.description.substring(0, 80) + '...',
      full_description: m.description,
      spice_level: 'medium',
      is_veg: m.category === 'Breakfast' || m.name.includes('Veg'),
      images: m.images ? m.images.map((u: string, i: number) => ({ id: `img-${m.id}-${i}`, image_path: u, is_primary: i === 0, sort_order: i })) : [{ id: `img-${m.id}-0`, image_path: m.image, is_primary: true, sort_order: 0 }]
  })));
  const [orders, setOrders] = useState<Order[]>([]);
  const [reviews, setReviews] = useState<Review[]>(MOCK_REVIEWS);
  const [kitchen, setKitchen] = useState<Kitchen>(INITIAL_KITCHEN);
  const [cart, setCart] = useState<{ item: MenuItem; quantity: number; price_at_addition: number }[]>([]);
  const [intendedItem, setIntendedItem] = useState<MenuItem | null>(null);
  const [notifications, setNotifications] = useState<Notification[]>([]);
  const [appliedCoupon, setAppliedCoupon] = useState<Coupon | null>(null);
  
  const [riders] = useState<Rider[]>([
    { id: 'r1', name: 'Suresh Kumar', phone: '9840000001', bike_number: 'BHE 1 PA 2233', is_available: true },
    { id: 'r2', name: 'Dipendra Shah', phone: '9840000002', bike_number: 'BHE 2 PA 4455', is_available: true }
  ]);

  const menuWithStats = useMemo(() => {
    return menu.map(item => {
      const itemReviews = reviews.filter(r => r.menu_item_id === item.id);
      const avg = itemReviews.length > 0 ? itemReviews.reduce((s, r) => s + r.rating, 0) / itemReviews.length : 0;
      return { 
          ...item, 
          avg_rating: parseFloat(avg.toFixed(1)), 
          review_count: itemReviews.length,
          reviews: itemReviews
      };
    });
  }, [menu, reviews]);

  const addReview = (menuItemId: string, orderId: string, rating: number, comment: string) => {
    if (!currentUser) return;
    const newReview: Review = {
      id: `rev-${Date.now()}`,
      menu_item_id: menuItemId,
      user_id: currentUser.id,
      user_name: currentUser.name,
      rating,
      comment,
      created_at: new Date().toISOString()
    };
    setReviews(prev => [newReview, ...prev]);
    setOrders(prev => prev.map(o => o.id === orderId ? { ...o, has_review: true } : o));
  };

  const deleteReview = (reviewId: string) => {
      setReviews(prev => prev.filter(r => r.id !== reviewId));
  };

  const addMenuItem = (itemData: any) => {
    const id = `m-${Date.now()}`;
    const newItem = { ...itemData, id, images: itemData.new_images?.map((u: string, i: number) => ({ id: `img-${id}-${i}`, image_path: u, is_primary: i === 0, sort_order: i })) || [] };
    setMenu(prev => [...prev, newItem]);
  };

  const updateMenuItem = (id: string, updates: any) => {
    setMenu(prev => prev.map(m => m.id === id ? { ...m, ...updates } : m));
  };

  const deleteMenuItem = (id: string) => setMenu(prev => prev.filter(m => m.id !== id));
  const toggleMenuItemAvailability = (id: string) => setMenu(prev => prev.map(m => m.id === id ? { ...m, is_available: !m.is_available } : m));

  const addToCart = (item: MenuItem) => {
    setCart(prev => {
      const existing = prev.find(i => i.item.id === item.id);
      if (existing) return prev.map(i => i.item.id === item.id ? { ...i, quantity: i.quantity + 1 } : i);
      return [...prev, { item, quantity: 1, price_at_addition: item.price }];
    });
  };

  const updateCartQuantity = (itemId: string, delta: number) => {
    setCart(prev => prev.map(i => i.item.id === itemId ? { ...i, quantity: Math.max(1, i.quantity + delta) } : i));
  };

  const removeFromCart = (itemId: string) => setCart(prev => prev.filter(i => i.item.id !== itemId));
  const clearCart = () => setCart([]);

  const placeOrder = (address: string) => {
    if (!currentUser) return;
    const subtotal = cart.reduce((acc, curr) => acc + curr.item.price * curr.quantity, 0);
    const deliveryFee = 30;
    const discount = appliedCoupon ? appliedCoupon.discount_amount : 0;
    
    const timestamp = new Date().toISOString();
    const orderId = `ORD-${Math.floor(Math.random() * 9000) + 1000}`;
    const totalAmount = Math.max(0, subtotal + deliveryFee - discount);

    const newOrder: Order = {
      id: orderId,
      user_id: currentUser.id,
      total_amount: totalAmount,
      discount_amount: discount,
      coupon_code: appliedCoupon?.code,
      delivery_address: address,
      status: 'pending',
      created_at: timestamp,
      status_logs: [{ status: 'pending', timestamp }],
      items: cart.map(c => ({ id: Math.random().toString(), order_id: '', menu_item_id: c.item.id, quantity: c.quantity, price: c.item.price, name: c.item.name }))
    };
    
    setOrders(prev => [newOrder, ...prev]);
    clearCart();
    setAppliedCoupon(null);

    // 🚀 SIMULATE WHATSAPP NOTIFICATION TO ADMIN
    console.log(`[WHATSAPP API] To Admin (+977-ADMIN): 🔥 New Order #${orderId} received from ${currentUser.name}. Total: Rs. ${totalAmount}. Address: ${address}`);

    const newNotification: Notification = {
      id: `ntf-${Date.now()}`,
      user_id: currentUser.id,
      message: `Your order ${newOrder.id} has been placed successfully!`,
      created_at: new Date().toISOString()
    };
    setNotifications(prev => [newNotification, ...prev]);
  };

  const updateOrderStatus = (orderId: string, status: OrderStatus, riderId?: string) => {
    setOrders(prev => prev.map(o => {
      if (o.id === orderId) {
        const timestamp = new Date().toISOString();
        const logs = [...o.status_logs];
        if (!logs.some(l => l.status === status)) {
          logs.push({ status, timestamp });
        }
        return { 
          ...o, 
          status, 
          rider_id: riderId || o.rider_id,
          status_logs: logs
        };
      }
      return o;
    }));
  };

  const applyCoupon = (code: string) => {
    const coupon = SAMPLE_COUPONS.find(c => c.code === code && c.is_active);
    if (!coupon) return { success: false, message: 'Invalid coupon code' };
    
    const subtotal = cart.reduce((acc, curr) => acc + curr.item.price * curr.quantity, 0);
    if (subtotal < coupon.min_order_amount) {
      return { success: false, message: `Minimum order Rs. ${coupon.min_order_amount} required` };
    }
    
    setAppliedCoupon(coupon);
    return { success: true, message: 'Coupon applied!' };
  };

  const removeCoupon = () => setAppliedCoupon(null);
  const clearNotifications = () => setNotifications([]);

  return (
    <AppContext.Provider value={{
      currentUser, setCurrentUser, menu: menuWithStats, addMenuItem, updateMenuItem, toggleMenuItemAvailability, deleteMenuItem, orders, setOrders, 
      riders, kitchen, setKitchen, cart, addToCart, updateCartQuantity, removeFromCart, clearCart,
      placeOrder, updateOrderStatus, reviews, addReview, deleteReview, intendedItem, setIntendedItem,
      notifications, clearNotifications, appliedCoupon, applyCoupon, removeCoupon
    }}>
      {children}
    </AppContext.Provider>
  );
};

export const useApp = () => {
  const context = useContext(AppContext);
  if (!context) throw new Error('useApp must be used within AppProvider');
  return context;
};