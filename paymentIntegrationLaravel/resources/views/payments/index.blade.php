<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Integration - Demo</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --text: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            padding: 2rem;
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: var(--text-muted);
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04), 0 0 0 1px var(--primary);
        }

        .product-card h2 {
            margin: 1rem 0;
            font-size: 1.5rem;
        }

        .product-card .price {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }

        .product-card .price span {
            font-size: 1rem;
            color: var(--text-muted);
            vertical-align: middle;
        }

        .product-card .description {
            color: var(--text-muted);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            border-radius: 0.75rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            margin-bottom: 0.5rem;
        }

        .btn-stripe {
            background-color: #635bff;
            color: white;
        }

        .btn-stripe:hover {
            background-color: #5851e0;
        }

        .btn-paypal {
            background-color: #ffc439;
            color: #111;
        }

        .btn-paypal:hover {
            background-color: #f2ba36;
        }

        .badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Premium Integrations</h1>
        <p class="subtitle">Select a product and payment gateway to continue.</p>

        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card">
                <span class="badge">Limited Offer</span>
                <h2>{{ $product->name }}</h2>
                <div class="price"><span>$</span>{{ $product->price }}</div>
                <p class="description">{{ $product->description }}</p>

                <form action="{{ route('payment.checkout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="gateway" value="stripe">
                    <button type="submit" class="btn btn-stripe">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M13.911 8.012c-1.03-.308-2.603-.592-2.603-1.011 0-.38.339-.494.88-.494.673 0 1.905.185 2.846.603V4.659c-.933-.296-2.038-.468-3.078-.468-1.928 0-3.5 1.054-3.5 2.872 0 2.21 1.956 2.622 3.511 3.085 1.054.308 2.05.592 2.05 1.071 0 .506-.525.684-1.121.684-.969 0-2.316-.395-3.32-.863v2.539c1.071.433 2.193.636 3.14.636 1.996 0 3.864-1.041 3.864-3.018 0-2.288-1.748-2.875-3.669-3.391zM20 2H4c-1.1 0-2 .89-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                        Pay with Stripe
                    </button>
                </form>

                <form action="{{ route('payment.checkout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="gateway" value="paypal">
                    <button type="submit" class="btn btn-paypal">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M7.076 21.337H2.47a.641.641 0 01-.633-.74L4.944 3.729C5.07 2.924 5.768 2.34 6.582 2.34H17.2c2.146 0 3.791.737 4.717 2.112.916 1.353 1.025 3.07.315 4.908l-.053.136c-.461 1.189-1.226 2.193-2.274 2.984-1.12.847-2.528 1.298-4.103 1.298H11.53c-.36 0-.67.243-.75.598l-1.378 6.13-.03.111a.634.634 0 01-.635.498H7.48a.635.635 0 01-.634-.738l.42-1.927a.631.631 0 01.633-.497h1.464c.36 0 .67-.243.75-.597l.45-1.977a.64.64 0 01.63-.498h3.9c1.373 0 2.454-.342 3.125-.992.65-.629 1.134-1.637 1.402-2.922.257-1.231.157-2.23-.298-2.97-.442-.716-1.304-1.1-2.56-1.1H7.838a.64.64 0 00-.632.535L3.92 18.005a.637.637 0 00.63.743h3.172c.36 0 .671-.243.75-.598l.42-1.85a.64.64 0 01.632-.497h1.464c.358 0 .668-.242.748-.596l.452-1.977a.639.639 0 01.63-.498h.83a.641.641 0 01.632.74l-.904 4.025a.641.641 0 01-.634.498H7.076z"/></svg>
                        Pay with PayPal
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
