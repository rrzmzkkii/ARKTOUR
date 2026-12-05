
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #090b14;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #101421;
            border-bottom: 1px solid #252b3d;
        }

        .brand {
            color: #8b5cf6;
            font-size: 25px;
            font-weight: 800;
        }

        .notification-card {
            background: #141827;
            border: 1px solid #293047;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .notification-unread {
            border-left: 4px solid #8b5cf6;
            background: #191b30;
        }

        .muted {
            color: #9ca3af;
        }

        .btn-main {
            background: #8b5cf6;
            color: white;
            border: none;
        }

        .btn-main:hover {
            background: #7c3aed;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand brand">
            ARKTOUR
        </a>

        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Home
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold">Notifikasi</h2>
            <p class="muted mb-0">
                Informasi terbaru mengenai turnamen yang kamu ikuti.
            </p>
        </div>

        @if ($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-main">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3 muted">
        {{ $unreadCount }} notifikasi belum dibaca
    </div>

    @forelse ($notifications as $notification)

        <div class="notification-card
            {{ $notification->read_at ? '' : 'notification-unread' }}">

            <div class="d-flex justify-content-between align-items-start gap-3">

                <div class="flex-grow-1">

                    <div class="d-flex align-items-center gap-2 mb-2">

                        <h5 class="fw-bold mb-0">
                            {{ $notification->title }}
                        </h5>

                        @if (!$notification->read_at)
                            <span class="badge bg-primary">
                                Baru
                            </span>
                        @endif

                    </div>

                    <p class="mb-2">
                        {{ $notification->message }}
                    </p>

                    <small class="muted">
                        {{ $notification->created_at->format('d M Y, H:i') }}
                    </small>

                    @if ($notification->link)
                        <div class="mt-3">
                            <a href="{{ $notification->link }}"
                                class="text-info text-decoration-none">
                                Lihat Detail →
                            </a>
                        </div>
                    @endif

                </div>

                @if (!$notification->read_at)
                    <form
                        action="{{ route('notifications.read', $notification->id) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="btn btn-outline-light btn-sm">
                            Tandai Dibaca
                        </button>
                    </form>
                @endif

            </div>
        </div>

    @empty

        <div class="notification-card text-center py-5">
            <h5>Belum Ada Notifikasi</h5>

            <p class="muted mb-0">
                Informasi pembayaran dan turnamen akan muncul di sini.
            </p>
        </div>

    @endforelse

    <div class="mt-4">
        {{ $notifications->links('pagination::bootstrap-5') }}
    </div>

</div>

</body>
</html>
