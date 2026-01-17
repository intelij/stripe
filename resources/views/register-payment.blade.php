<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3 class="text-center mb-4">Register & Pay</h3>

    <div class="card col-md-6 mx-auto">
        <div class="card-body">
            <form method="POST" action="{{ route('register.checkout') }}">
                @csrf

                <input class="form-control mb-3" name="name" placeholder="Full Name" required>
                <input class="form-control mb-3" name="email" type="email" placeholder="Email" required>

                <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
                <input class="form-control mb-3" name="password_confirmation" type="password" placeholder="Confirm Password" required>

                <div class="alert alert-info">
                    Registration Fee: <strong>AUD 50</strong>
                </div>

                <button class="btn btn-success w-100">
                    Pay & Register
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
