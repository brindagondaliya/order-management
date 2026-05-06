<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Thank you for your order!</h1>
    
    <p>Dear {{ $order->user->name }},</p>
    
    <p>Your order has been placed successfully.</p>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>Order ID</th>
            <th>Total Price</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>#{{ $order->id }}</td>
            <td>₹{{ $order->total_price }}</td>
            <td>{{ $order->status }}</td>
        </tr>
    </table>

    <h3>Order Items:</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₹{{ $item->price }}</td>
        </tr>
        @endforeach
    </table>

    <p>Thank you for shopping with us!</p>
</body>
</html>