<div style="font-family: sans-serif; color: #333; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 12px;">
    <h1 style="color: #FF9760; text-transform: uppercase; font-size: 24px; margin-bottom: 20px;">New Order #{{ $order->id }}</h1>
    
    <p>A new order has been placed in Birendranagar.</p>
    
    <div style="background: #F2F5F2; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->phone }})</p>
        <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
        <p><strong>Total Amount:</strong> Rs. {{ number_format($order->total_amount) }}</p>
    </div>

    <h3 style="margin-bottom: 10px;">Items:</h3>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->menuItem->name }} x {{ $item->quantity }}</li>
        @endforeach
    </ul>

    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; background: #333; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px;">Open Admin Dashboard</a>
</div>