export type UserRole = 'customer' | 'admin' | 'rider';

export interface User {
  id: string;
  name: string;
  phone: string;
  role: UserRole;
  address: string;
  college_name?: string;
}

export interface MenuItemImage {
  id: string;
  image_path: string;
  thumbnail_path?: string;
  is_primary: boolean;
  sort_order: number;
}

export interface Offer {
  id: string;
  menu_item_id: string;
  discount_type: 'percent' | 'fixed';
  discount_value: number;
  start_date: string;
  end_date: string;
  is_active: boolean;
}

export interface Review {
  id: string;
  menu_item_id: string;
  user_id: string;
  rating: number; 
  comment?: string;
  created_at: string;
  user_name?: string; // For display convenience
}

export interface MenuItem {
  id: string;
  kitchen_id: string;
  name: string;
  short_description: string;
  full_description: string;
  ingredients?: string;
  price: number;
  category: string;
  is_available: boolean;
  is_veg: boolean;
  spice_level: 'mild' | 'medium' | 'hot';
  allergens?: string;
  images: MenuItemImage[];
  current_offer?: Offer;
  avg_rating?: number;
  review_count?: number;
  reviews?: Review[];
}

export type OrderStatus = 
  | 'pending'
  | 'preparing'
  | 'assigned'
  | 'accepted'
  | 'delivering'
  | 'completed'
  | 'cancelled';

export interface StatusLog {
  status: OrderStatus;
  timestamp: string;
}

export interface OrderItem {
  id: string;
  order_id: string;
  menu_item_id: string;
  quantity: number;
  price: number;
  name: string; 
}

export interface Order {
  id: string;
  user_id: string;
  total_amount: number;
  discount_amount: number;
  coupon_code?: string;
  delivery_address: string;
  status: OrderStatus;
  rider_id?: string;
  created_at: string;
  items: OrderItem[];
  has_review?: boolean;
  status_logs: StatusLog[];
}

export interface Rider {
  id: string;
  name: string;
  phone: string;
  bike_number: string;
  is_available: boolean;
}

export interface Kitchen {
  id: string;
  name: string;
  address: string;
  status: 'open' | 'closed';
}

// Added Coupon and Notification interfaces
export interface Coupon {
  id: string;
  code: string;
  discount_amount: number;
  min_order_amount: number;
  expiry_date: string;
  is_active: boolean;
}

export interface Notification {
  id: string;
  user_id: string;
  message: string;
  created_at: string;
}