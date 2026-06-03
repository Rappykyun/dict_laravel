@extends('layout')
@section('title', 'My Profile')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Profile Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('myprofile.update', $Profile->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    @if(@session('success'))
                        <div class="alert alert-success" id="alertMessage">
                            {{ session('success') }}
                        </div>
                    @endif
                        
                    <div class="col-md-6">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullname" name="name" value="{{ $Profile->name ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ $Profile->username ?? '' }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $Profile->email ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact" name="contact_number" value="{{ $Profile->contact_number ?? '' }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3">{{ $Profile->address ?? '' }}</textarea>
                </div>
                <hr>
                <h6 class="mb-3">Change Password</h6>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password">
                    </div>

                    <div class="col-md-4">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password">
                    </div>

                    <div class="col-md-4">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="new_password_confirmation">
                    </div>
                </div>

                <div class="text-end">
                    <button type="reset" class="btn btn-secondary">
                        Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
         <script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertBox = document.getElementById('alertMessage');
        if (alertBox) {
            setTimeout(function () {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertBox);
                bsAlert.close();
            }, 2500);
        }
    });
</script>
@endsection
