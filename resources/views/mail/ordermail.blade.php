<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <div style="max-width:700px; margin:auto; background:#ffffff; padding:30px; border-radius:10px;">

        <h2 style="color:#333; margin-bottom:10px;">
            {{ $subject }}
        </h2>

        <p style="color:#555; line-height:1.6;">
            {{ $body }}
        </p>

        <table width="100%" cellpadding="10" cellspacing="0" 
               style="border-collapse: collapse; margin-top:20px;">

            <thead style="background:#343a40; color:#fff;">
                <tr>
                    <th align="left">ID</th>
                    <th align="left">Product</th>
                    <th align="left">Qty</th>
                    <th align="left">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($product_details as $key => $product)
                <tr style="border-bottom:1px solid #ddd;">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>₹{{ number_format($product->sub_total,2) }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>

        <p style="margin-top:30px; color:#777;">
            Thank you for shopping with us.
        </p>
    </div>
</body>
</html>