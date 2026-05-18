<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Profile</h1>
    <p>Name: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>
    <a href="{{ route('supaadmin') }}">Dashboard</a>

    <form action="{{ route('update.admin_profile', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ $user->name }}">
        <input type="email" name="email" value="{{ $user->email }}">
        @php
            $authUser = auth()->user();
        @endphp

        @if ($authUser->role === 'superadmin' && $user->role === 'superadmin')
            <p><strong>Role:</strong> {{ $user->role }}</p>
        @else
            <select name="role">
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="superadmin" {{ $user->role === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
            </select>
        @endif
        <input type="password" name="password" placeholder="New Password (optional)">
        <input type="password" name="password_confirmation" placeholder="Confirm New Password (optional)">
        <button type="submit">Update Profile</button>

    </form>

    <form action="{{ route('delete.user', $user->id) }} " method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" style="background-color: red; color: white;"
            onclick="return confirm('Are You Sure?')">Delete Account</button>
    </form>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color:red; list-style: none;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>

</html>
