<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Kontak Masuk</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); color:#fff; }
        header{ padding:20px 40px; display:flex; justify-content:space-between; align-items:center }
        header h1{ color:#00eaff }
        .container{ padding:40px }
        h2{ color:#00eaff; margin-bottom:20px }
        .card{ background: rgba(255,255,255,0.06); padding:18px; border-radius:12px; margin-bottom:12px }
        .meta{ color:#aaa; font-size:13px; margin-top:8px }
        .btn{ display:inline-block; padding:8px 14px; background:#ff6b6b; color:#fff; border-radius:8px; text-decoration:none; border:none; cursor:pointer }
        .btn:disabled{ opacity:0.6 }
        form{ display:inline }
    </style>
</head>
<body>
<header>
    <h1>Admin</h1>
    <nav>
        <a href="/profil" style="color:#fff; text-decoration:none; margin-left:12px">Lihat Profil</a>
    </nav>
</header>

<div class="container">
    <h2>Kontak Masuk</h2>

    @if(session('success'))
        <div class="card" style="background: rgba(0,255,170,0.06); color:#bfffdc">{{ session('success') }}</div>
    @endif

    @if(isset($contacts) && count($contacts))
        @foreach($contacts as $contact)
            <div class="card">
                <strong>{{ $contact->name }}</strong> — {{ $contact->email }}
                <div style="margin-top:8px">{{ $contact->message }}</div>
                <div class="meta">Diterima: {{ $contact->created_at->format('d M Y H:i') }}</div>
                <div style="margin-top:10px">
                    <form action="{{ url('/admin/contact/'.$contact->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">Belum ada pesan masuk.</div>
    @endif

</div>

</body>
</html>
