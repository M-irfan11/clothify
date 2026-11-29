@extends('layout.master')

@section('head')
    <style>
        .user-view-page { --user-purple: #7041a5; --user-purple-soft: #f0e9f8; --user-ink: #242136; --user-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .user-view-page .user-view-topbar, .user-view-page .user-view-card, .user-view-page .user-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .user-view-page .user-view-topbar { padding: 24px 28px; }
        .user-view-page .user-eyebrow { color: var(--user-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .user-view-page h1, .user-view-page h5 { color: var(--user-ink); }
        .user-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .user-view-page .user-meta { color: var(--user-muted); font-size: 13px; }
        .user-view-page .user-view-card { padding: 28px; }
        .user-view-page .user-section-title { align-items: center; display: flex; gap: 12px; }
        .user-view-page .user-section-icon { align-items: center; background: var(--user-purple-soft); border-radius: 10px; color: var(--user-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        .user-view-page .user-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .user-view-page .user-field-label { color: var(--user-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .user-view-page .user-field-value { color: var(--user-ink); font-size: 15px; font-weight: 700; word-break: break-word; }
        .user-view-page .user-chip { background: var(--user-purple-soft); border-radius: 999px; color: var(--user-purple); display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 11px; }
        .user-view-page .user-side-card { padding: 22px; }
        .user-view-page .user-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        .user-view-page .user-primary { background: var(--user-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .user-view-page .user-primary:hover { background: #5d318f; color: #fff; }
        @media (max-width: 767.98px) { .user-view-page .user-view-topbar, .user-view-page .user-view-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="user-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="user-view-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="user-eyebrow mb-2">Access management / User details</div><h1 class="mb-2">{{ $user->name }}</h1><p class="user-meta mb-0">Review the account information for user #{{ $user->id }}.</p></div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('users.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to users</a><a href="{{ route('users.edit', $user->id) }}" class="btn user-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit user</a></div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="user-view-card">
                    <div class="user-section-title mb-4"><div class="user-section-icon"><span class="material-symbols-rounded">person</span></div><div><h5 class="mb-1">Account overview</h5><p class="user-meta mb-0">The current details for this user account.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="user-field"><div class="user-field-label mb-2">Name</div><div class="user-field-value">{{ $user->name }}</div><div class="user-meta mt-1">Display name in the workspace</div></div></div>
                        <div class="col-md-6"><div class="user-field"><div class="user-field-label mb-2">Email</div><div class="user-field-value">{{ $user->email }}</div><div class="user-meta mt-1">Used to sign in</div></div></div>
                        <div class="col-md-6"><div class="user-field"><div class="user-field-label mb-2">User ID</div><div class="user-chip">#{{ $user->id }}</div><div class="user-meta mt-2">Unique account reference</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('users.edit', $user->id) }}" class="btn user-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update user</a></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="user-side-card mb-4"><div class="d-flex gap-3 align-items-start"><div class="user-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="user-meta">Created {{ $user->created_at?->format('M d, Y · h:i A') }}</div><div class="user-meta mt-1">Updated {{ $user->updated_at?->format('M d, Y · h:i A') }}</div></div></div></div>
                <div class="user-side-card"><h5 class="mb-2">Need to change this?</h5><p class="user-meta mb-3">Edit the name or email address when the account details change.</p><a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-dark btn-sm mb-0">Open edit form</a></div>
            </div>
        </div>
    </div>
@endsection