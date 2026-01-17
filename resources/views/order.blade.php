<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Checkout - Single Product</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="Sample Product" required>
                        </div>

                        <div class="mb-3">
                            <label for="unit_price" class="form-label">Unit Price (AUD)</label>
                            <input type="number" name="unit_price" class="form-control" value="15" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="discount_type" class="form-label">Discount Type</label>
                            <select name="discount_type" class="form-select">
                                <option value="flat">Flat (AUD)</option>
                                <option value="percent">Percentage (%)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="discount" class="form-label">Discount (AUD)</label>
                            <input type="number" name="discount" class="form-control" value="0" min="0">
                        </div>

                        <div class="mb-3">
                            <label for="shipping" class="form-label">Shipping Charge (AUD)</label>
                            <input type="number" name="shipping" class="form-control" value="0" min="0">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Proceed to Stripe Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
