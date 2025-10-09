<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Authorize</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="font-family: system-ui; max-width: 560px; margin: 40px auto;">
    <h2>Authorize “{{ $client->name ?? 'Client' }}”</h2>
    <p>Hi {{ $user->name ?? $user->email }}, aplikasi ini meminta akses:</p>
    <ul>
        @forelse($scopes as $scope)
            <li>{{ $scope->description ?? $scope->id }}</li>
        @empty
            <li><em>Tidak ada scope khusus</em></li>
        @endforelse
    </ul>

    <div style="display:flex; gap:12px; margin-top:20px;">
        {{-- APPROVE --}}
        <form method="POST" action="{{ route('passport.authorizations.approve') }}">
            @csrf
            <input type="hidden" name="state" value="{{ $request->state }}">
            <input type="hidden" name="client_id" value="{{ $client->id }}">
            <input type="hidden" name="auth_token" value="{{ $authToken }}">
            <button type="submit">Authorize</button>
        </form>

        {{-- DENY --}}
        <form method="POST" action="{{ route('passport.authorizations.deny') }}">
            @csrf
            @method('DELETE')
            <input type="hidden" name="state" value="{{ $request->state }}">
            <input type="hidden" name="client_id" value="{{ $client->id }}">
            <input type="hidden" name="auth_token" value="{{ $authToken }}">
            <button type="submit">Deny</button>
        </form>
    </div>
</body>

</html>
