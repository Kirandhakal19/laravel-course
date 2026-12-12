<html>
<head>
    <title>Redirecting to eSewa...</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; background: #f7f9f5; }
        .btn { background: #60BB46; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px; border: none; cursor: pointer; font-weight: bold; margin-top: 20px; }
        .btn:hover { background: #4a9e35; }
    </style>
</head>
<body onload="document.forms['esewa_form'].submit()">

    <h2>Connecting to eSewa...</h2>
    <p>If you are not redirected automatically, please click the button below.</p>

    <form action="{{ $esewaUrl }}" method="POST" name="esewa_form">
        <input type="hidden" name="amount" value="{{ $amount }}">
        <input type="hidden" name="tax_amount" value="{{ $tax_amount }}">
        <input type="hidden" name="total_amount" value="{{ $total_amount }}">
        <input type="hidden" name="transaction_uuid" value="{{ $transaction_uuid }}">
        <input type="hidden" name="product_code" value="{{ $product_code }}">
        <input type="hidden" name="product_service_charge" value="{{ $product_service_charge }}">
        <input type="hidden" name="product_delivery_charge" value="{{ $product_delivery_charge }}">
        <input type="hidden" name="success_url" value="{{ $success_url }}">
        <input type="hidden" name="failure_url" value="{{ $failure_url }}">
        <input type="hidden" name="signed_field_names" value="{{ $signed_field_names }}">
        <input type="hidden" name="signature" value="{{ $signature }}">
        
        <!-- MANUAL BUTTON ADDED HERE -->
        <button type="submit" class="btn">Click Here to Pay with eSewa</button>
    </form>

</body>
</html>