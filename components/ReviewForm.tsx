import React, { useState } from 'react';
import { useApp } from '../store';
import { Order } from '../types';

interface ReviewFormProps {
  order: Order;
  onSuccess: () => void;
}

const ReviewForm: React.FC<ReviewFormProps> = ({ order, onSuccess }) => {
  const { addReview } = useApp();
  const [selectedItemIndex, setSelectedItemIndex] = useState(0);
  const [rating, setRating] = useState(0);
  const [comment, setComment] = useState('');
  const [hover, setHover] = useState(0);

  const currentItem = order.items[selectedItemIndex];

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (rating === 0) return;

    addReview(currentItem.menu_item_id, order.id, rating, comment);

    if (selectedItemIndex < order.items.length - 1) {
        setSelectedItemIndex(prev => prev + 1);
        setRating(0);
        setComment('');
    } else {
        onSuccess();
    }
  };

  return (
    <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2">
      <div className="text-center">
        {/* Fixed invalid class property by replacing it with className */}
        <p className="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Item {selectedItemIndex + 1} of {order.items.length}</p>
        <h4 className="text-lg font-black text-slate-800 uppercase tracking-tight">{currentItem.name}</h4>
      </div>

      <form onSubmit={handleSubmit} className="space-y-8">
        <div className="flex items-center justify-center gap-2">
          {[1, 2, 3, 4, 5].map((star) => (
            <button
              key={star}
              type="button"
              className="focus:outline-none transition-transform hover:scale-110 p-1"
              onClick={() => setRating(star)}
              onMouseEnter={() => setHover(star)}
              onMouseLeave={() => setHover(0)}
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                className={`h-10 w-10 ${
                  (hover || rating) >= star ? 'text-yellow-400 fill-current' : 'text-slate-200 fill-none'
                }`}
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth={1.5}
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                />
              </svg>
            </button>
          ))}
        </div>

        <div className="space-y-2">
          <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest block text-center">Share your thoughts</label>
          <textarea
            value={comment}
            onChange={(e) => setComment(e.target.value)}
            className="w-full p-4 bg-slate-50 border border-slate-100 rounded-[16px] text-xs font-medium focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all h-24 resize-none"
            placeholder="Was it tasty? How was the spice level?"
          />
        </div>

        <button
          type="submit"
          disabled={rating === 0}
          className={`w-full py-4 rounded-card text-[11px] font-black uppercase tracking-[0.2em] transition-all shadow-xl ${rating > 0 ? 'bg-slate-800 text-white shadow-slate-800/20 hover:brightness-110' : 'bg-slate-100 text-slate-300 cursor-not-allowed'}`}
        >
          {selectedItemIndex < order.items.length - 1 ? 'Next Item' : 'Submit Feedback'}
        </button>
      </form>
    </div>
  );
};

export default ReviewForm;