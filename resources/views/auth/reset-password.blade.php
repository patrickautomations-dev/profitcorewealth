@extends('layouts.guest')

@section('title', 'Set New Password · Profitcorewealth')

@section('content')
<h2 class="pv-title">Set a new password</h2>
<p class="pv-mut pv-sub">Choose a strong password you haven't used before.</p>

<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <label class="pv-label" for="email">Email address</label>
    <input class="pv-input" id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required>
    @error('email')<div class="pv-err">{{ $message }}</div>@enderror
    <label class="pv-label" for="password" style="margin-top:16px">New password</label>
    <input class="pv-input" id="password" type="password" name="password" required autofocus autocomplete="new-password" placeholder="Minimum 8 characters">
    @error('password')<div class="pv-err">{{ $message }}</div>@enderror
    <label class="pv-label" for="password_confirmation" style="margin-top:16px">Confirm new password</label>
    <input class="pv-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
    <button class="wf-btn wf-btn-primary wf-btn-block" type="submit" style="margin-top:22px">Reset password</button>
</form>
@endsection