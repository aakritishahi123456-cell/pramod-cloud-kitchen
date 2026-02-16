import { MenuItem, Kitchen, Coupon } from './types';

export const INITIAL_KITCHEN: Kitchen = {
  id: 'k1',
  name: 'Main Kitchen Birendranagar',
  address: 'Near Mid-Western University',
  status: 'open'
};

export const SAMPLE_COUPONS: Coupon[] = [
  {
    id: 'c1',
    code: 'WELCOME50',
    discount_amount: 50,
    min_order_amount: 200,
    expiry_date: '2025-12-31',
    is_active: true
  },
  {
    id: 'c2',
    code: 'STUDENT100',
    discount_amount: 100,
    min_order_amount: 500,
    expiry_date: '2025-12-31',
    is_active: true
  }
];

// Ultra-realistic images with natural lighting and professional depth of field
export const INITIAL_MENU: any[] = [
  {
    id: 'm1',
    kitchen_id: 'k1',
    name: 'Special Chicken Biryani',
    description: 'Slow-cooked fragrant Basmati rice with tender marinated chicken, saffron, and caramelized onions. Served with spiced yogurt raita.',
    price: 350,
    image: 'https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&q=80&w=1200',
    category: 'Main Course',
    is_available: true
  },
  {
    id: 'm2',
    kitchen_id: 'k1',
    name: 'Buff Steamed Momo',
    description: 'Signature hand-crimped dumplings filled with juicy seasoned buffalo meat and mountain herbs. Served with charred tomato sesame dip.',
    price: 150,
    image: 'https://images.unsplash.com/photo-1534422298391-e4f8c170db06?auto=format&fit=crop&q=80&w=1200',
    category: 'Snacks',
    is_available: true
  },
  {
    id: 'm3',
    kitchen_id: 'k1',
    name: 'Veg Thakali Set',
    description: 'Authentic Nepali Thali featuring black lentils, seasonal organic greens, gundruk sandheko, and local steamed rice.',
    price: 280,
    image: 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&q=80&w=1200',
    category: 'Main Course',
    is_available: true
  },
  {
    id: 'm4',
    kitchen_id: 'k1',
    name: 'Chicken Sekuwa',
    description: 'Traditional charcoal-grilled chicken skewers marinated in mustard oil, wild pepper, and Himalayan herbs. Served with puffed rice and spicy tomato chutney.',
    price: 300,
    // Providing multiple realistic images for the gallery
    images: [
      'https://images.unsplash.com/photo-1598514983318-2914efbb5467?auto=format&fit=crop&q=90&w=1200', // Primary: Charcoal grill close-up
      'https://images.unsplash.com/photo-1626074353765-517a681e40be?auto=format&fit=crop&q=90&w=1200', // Detail: Charred meat texture
      'https://images.unsplash.com/photo-1615557960916-5f4791effe9d?auto=format&fit=crop&q=90&w=1200'  // Serving: Platter perspective
    ],
    category: 'Snacks',
    is_available: true
  },
  {
    id: 'm5',
    kitchen_id: 'k1',
    name: 'Sel Roti with Aloo Dum',
    description: 'Crispy fermented rice ring bread served with rich, spicy slow-cooked potato curry from the hills of Surkhet.',
    price: 120,
    image: 'https://images.unsplash.com/photo-1635345750051-3606992d9972?auto=format&fit=crop&q=80&w=1200',
    category: 'Breakfast',
    is_available: true
  },
  {
    id: 'm6',
    kitchen_id: 'k1',
    name: 'Iced Mint Lemonade',
    description: 'Zesty fresh-squeezed Surkheti lemons with muddled garden mint and a hint of local rock salt.',
    price: 90,
    image: 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&q=80&w=1200',
    category: 'Beverages',
    is_available: true
  }
];