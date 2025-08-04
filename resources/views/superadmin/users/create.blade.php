<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New User | CAO</title> 

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pages/style.css') }}">

    @include('partials.header')
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row login-card shadow-lg bg-light custom-register-width">
            <div class="col-md-12 bg-white text-dark p-5">
                <div class="text-center mb-4">
                    <h2><b>Culture and Arts Office</b></h2>
                    <p class="login-box-msg">Add New User</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('failed'))
                    <div class="alert alert-danger">{{ session('failed') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('manage.users.store') }}" method="POST">
                    <input type="hidden" name="terms" value="agree">
                    
                    @csrf
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Full Name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" placeholder="Temporary Password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <select class="form-control" name="role" required>
                            <option value="" disabled selected>Select Role</option>
                            <option value="superadmin">Superadmin</option>
                            <option value="admin">Admin</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                    <div class="text-center mt-3 small text-dark">
                        <a href="{{ route('dashboard') }}" class="text-dark">← Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('partials.scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
