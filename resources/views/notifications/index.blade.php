@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container py-5" style="max-width:760px;">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color:#0f172a;">
                <i class="bi bi-bell-fill me-2" style="color:#6366f1;"></i>Notifications
            </h2>
            <p class="text-muted small mb-0 mt-1">
                @php $unread = $notifications->where('read_at', null)->count(); @endphp
                @if($unread > 0)
                    <span style="color:#6366f1;font-weight:600;">{{ $unread }} unread</span> &middot;
                @endif
                {{ $notifications->total() }} total
            </p>
        </div>

        @if($notifications->isNotEmpty())
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit"
                        class="btn rounded-3 fw-semibold px-4"
                        style="background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;border:none;box-shadow:0 4px 12px rgba(99,102,241,.3);">
                    <i class="bi bi-check2-all me-1"></i>Mark All Read
                </button>
            </form>
        @endif
    </div>

    {{-- Session Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notification List --}}
    @if($notifications->isEmpty())
        {{-- Empty State --}}
        <div class="card border-0 shadow-sm rounded-4 py-5">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width:80px;height:80px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);">
                        <i class="bi bi-bell-slash" style="font-size:2rem;color:#6366f1;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-2" style="color:#1e293b;">All caught up!</h4>
                <p class="text-muted mb-4">You have no notifications right now.<br>We'll let you know when something happens.</p>
                <a href="{{ route('auctions.index') }}" class="btn rounded-3 px-4"
                   style="background:#6366f1;color:#fff;border:none;">
                    <i class="bi bi-house me-1"></i>Browse Auctions
                </a>
            </div>
        </div>

    @else
        <div class="d-flex flex-column gap-3">
            @foreach($notifications as $notif)
                @php
                    $isUnread = is_null($notif->read_at);
                    $data = is_array($notif->data) ? $notif->data : (json_decode($notif->data, true) ?? []);
                    $icon  = $data['icon']    ?? 'bi-bell';
                    $title = $data['title']   ?? 'Notification';
                    $msg   = $data['message'] ?? '';
                    $url   = $data['url']     ?? null;
                @endphp

                <div class="card border-0 rounded-4 shadow-sm transition-card"
                     style="
                        {{ $isUnread ? 'background:linear-gradient(135deg,#eef2ff,#f5f3ff);border-left:4px solid #6366f1 !important;' : 'background:#fff;border-left:4px solid transparent !important;' }}
                        transition: box-shadow .2s;
                     ">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3">

                            {{-- Icon --}}
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                 style="width:44px;height:44px;
                                        background:{{ $isUnread ? 'linear-gradient(135deg,#6366f1,#818cf8)' : 'linear-gradient(135deg,#e2e8f0,#f1f5f9)' }};">
                                <i class="bi {{ $icon }}"
                                   style="font-size:1.1rem;color:{{ $isUnread ? '#fff' : '#94a3b8' }};"></i>
                            </div>

                            {{-- Content --}}
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
                                    <div>
                                        <h6 class="fw-bold mb-1 {{ $isUnread ? '' : 'text-muted' }}"
                                            style="{{ $isUnread ? 'color:#1e293b;' : '' }}">
                                            {{ $title }}
                                            @if($isUnread)
                                                <span class="ms-2 badge rounded-pill px-2 py-1"
                                                      style="background:#6366f1;color:#fff;font-size:.65rem;vertical-align:middle;">
                                                    NEW
                                                </span>
                                            @endif
                                        </h6>
                                        @if($msg)
                                            <p class="text-muted small mb-2 lh-base" style="max-width:520px;">
                                                {{ $msg }}
                                            </p>
                                        @endif
                                        <span class="text-muted" style="font-size:.75rem;">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $notif->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="d-flex gap-2 flex-shrink-0">
                                        @if($url)
                                            <a href="{{ $url }}"
                                               class="btn btn-sm rounded-3"
                                               style="background:#ede9fe;color:#6366f1;border:none;font-weight:600;">
                                                <i class="bi bi-arrow-right me-1"></i>View
                                            </a>
                                        @endif

                                        {{-- Delete --}}
                                        <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm rounded-3"
                                                    style="background:#fee2e2;color:#ef4444;border:none;"
                                                    title="Delete notification"
                                                    onclick="return confirm('Delete this notification?')">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top" style="border-color:#f1f5f9 !important;">
                <p class="text-muted small mb-0">
                    Showing {{ $notifications->firstItem() }}–{{ $notifications->lastItem() }}
                    of {{ $notifications->total() }} notifications
                </p>
                <div>
                    {{ $notifications->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif

</div>

<style>
    .transition-card:hover {
        box-shadow: 0 8px 25px rgba(99,102,241,.12) !important;
        transform: translateY(-1px);
    }
    .transition-card {
        transition: box-shadow .2s ease, transform .2s ease;
    }
</style>
@endsection
