{{-- The order flow of the online shop, step by step, with links to the endpoints. --}}
@php($to = fn (string $page, string $endpoint) => route('api_docs.show', $page).'#'.$endpoint)
<div class="apd-card" id="shop-flow">
    <h5>Online shop, step by step</h5>
    <div class="table-responsive">
        <table class="apd-table">
            <thead><tr><th>Page in your shop</th><th>Call</th><th>What to do with the answer</th></tr></thead>
            <tbody>
            <tr>
                <td>1. Shop page</td>
                <td><a href="{{ $to('products', 'list-products') }}"><code>GET /shop/products</code></a></td>
                <td>Show the products. Build the filters from <a href="{{ $to('products', 'categories') }}">categories</a> and <a href="{{ $to('products', 'brands') }}">brands</a>.</td>
            </tr>
            <tr>
                <td>2. Product page</td>
                <td><a href="{{ $to('products', 'one-product') }}"><code>GET /shop/products/{id}</code></a></td>
                <td>Show the details, gallery and related products.</td>
            </tr>
            <tr>
                <td>3. Add to cart</td>
                <td><a href="{{ $to('cart', 'create-a-cart') }}"><code>POST /shop/cart</code></a> the first time, then <a href="{{ $to('cart', 'add-a-product') }}"><code>POST /shop/cart/{cart}/items</code></a></td>
                <td>Keep <code>key</code> in the browser. Show <code>count</code> on the cart icon.</td>
            </tr>
            <tr>
                <td>4. Cart page</td>
                <td><a href="{{ $to('cart', 'see-the-cart') }}"><code>GET /shop/cart/{cart}</code></a></td>
                <td>Show the lines and totals. <a href="{{ $to('cart', 'change-a-quantity') }}">Change</a> or <a href="{{ $to('cart', 'remove-a-product') }}">remove</a> products. Go on when <code>ready</code> is true.</td>
            </tr>
            <tr>
                <td>5. Checkout page</td>
                <td><a href="{{ $to('checkout-and-orders', 'checkout-choices') }}"><code>GET /shop/checkout</code></a></td>
                <td>Offer the delivery and payment methods, and ask for the customer's details.</td>
            </tr>
            <tr>
                <td>6. Place the order</td>
                <td><a href="{{ $to('checkout-and-orders', 'place-an-order') }}"><code>POST /shop/orders</code></a></td>
                <td>Keep <code>order.number</code> and <code>access_key</code>, and forget the cart key. If there is a <code>payment_url</code>, send the customer there; they come back to your <code>return_url</code>.</td>
            </tr>
            <tr>
                <td>7. Thank-you page</td>
                <td><a href="{{ $to('checkout-and-orders', 'order-status') }}"><code>GET /shop/orders/{number}</code></a></td>
                <td>Show the order and <code>paymentStatus</code>. If the payment failed, <a href="{{ $to('checkout-and-orders', 'pay-an-order-again') }}">pay again</a>.</td>
            </tr>
            <tr>
                <td>8. Order tracking</td>
                <td><a href="{{ $to('checkout-and-orders', 'track-an-order') }}"><code>POST /shop/orders/track</code></a></td>
                <td>Find an order by its number and email. The customer can <a href="{{ $to('checkout-and-orders', 'cancel-an-order') }}">cancel</a> it until the shop confirms it.</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
