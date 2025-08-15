@extends('layouts.client-dashboard')

@section('password-change')
<div class="card p-4">
    <h2 class="text-golden">Change Password</h2>
    <form>
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-golden">Update Password</button>
    </form>
</div>
@endsection
