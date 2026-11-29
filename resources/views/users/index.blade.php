@extends('layout.master')

@section('head')
    <style>
        .user-page { --user-purple: #7041a5; --user-purple-soft: #f0e9f8; --user-ink: #242136; --user-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .user-page .user-topbar, .user-page .user-card, .user-page .user-stat { border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .user-page .user-topbar { background: #fff; padding: 24px 28px; }
        .user-page .user-eyebrow { color: var(--user-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .user-page h1, .user-page h5, .user-page .user-value { color: var(--user-ink); }
        .user-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .user-page .user-meta { color: var(--user-muted); font-size: 13px; }
        .user-page .user-status { background: #fff3d9; border-radius: 999px; color: #966500; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        .user-page .user-primary { background: var(--user-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .user-page .user-primary:hover { background: #5d318f; color: #fff; }
        .user-page .user-stat { background: #fff; min-height: 112px; padding: 18px 20px; }
        .user-page .user-stat-icon { align-items: center; background: var(--user-purple-soft); border-radius: 11px; color: var(--user-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .user-page .user-label { color: var(--user-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .user-page .user-value { font-size: 22px; font-weight: 700; }
        .user-page .user-card { background: #fff; overflow: hidden; }
        .user-page .user-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .user-page .user-table-wrap { overflow-x: auto; }
        .user-page .user-table { min-width: 680px; }
        .user-page .user-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--user-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .user-page .user-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .user-page .user-table tbody tr:last-child td { border-bottom: 0; }
        .user-page .user-table tbody tr:hover { background: #fcfaff; }
        .user-page .user-name { color: var(--user-ink); font-weight: 700; }
        .user-page .user-sub { color: var(--user-muted); font-size: 11px; }
        .user-page .user-avatar { align-items: center; background: var(--user-purple-soft); border-radius: 11px; color: var(--user-purple); display: inline-flex; flex-shrink: 0; font-size: 13px; font-weight: 700; height: 38px; justify-content: center; width: 38px; }
        .user-page .user-chip { background: #f4f1f8; border-radius: 7px; color: #5f5870; display: inline-block; font-size: 12px; padding: 6px 10px; }
        .user-page .user-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .user-page .user-action:hover { background: var(--user-purple-soft); color: var(--user-purple); }
        .user-page .user-empty { color: var(--user-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .user-page .user-topbar { padding: 20px; } .user-page .user-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
    </style>
@endsection

@section('content')
    <div class="user-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif

        <div class="user-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="user-eyebrow mb-2">Access management</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">User Library</h1><span class="user-status">Active workspace</span></div>
                    <p class="user-meta mb-0 mt-2">Manage user accounts, email addresses and access for your workspace.</p>
                </div>
                <a href="{{ route('users.create') }}" class="btn user-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add user</a>
            </div>
        </div>

        @php
            $isPaginated = $users instanceof \Illuminate\Pagination\AbstractPaginator;
            $userItems = $isPaginated ? $users->getCollection() : collect($users);
            $userCount = $isPaginated ? $users->total() : $userItems->count();
            $domainCount = $userItems->map(fn ($u) => \Illuminate\Support\Str::after((string) $u->email, '@'))->filter()->unique()->count();
            $latestUser = $userItems->sortByDesc('id')->first();
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4"><div class="user-stat d-flex align-items-center gap-3"><div class="user-stat-icon"><span class="material-symbols-rounded">group</span></div><div><div class="user-label">Total users</div><div class="user-value">{{ number_format($userCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-4"><div class="user-stat d-flex align-items-center gap-3"><div class="user-stat-icon"><span class="material-symbols-rounded">alternate_email</span></div><div><div class="user-label">Email domains</div><div class="user-value">{{ number_format($domainCount) }}</div></div></div></div>
            <div class="col-sm-12 col-xl-4"><div class="user-stat d-flex align-items-center gap-3"><div class="user-stat-icon"><span class="material-symbols-rounded">person_add</span></div><div><div class="user-label">Latest user</div><div class="user-value" style="font-size: 17px;">{{ $latestUser->name ?? '—' }}</div></div></div></div>
        </div>

        <div class="user-card">
            <div class="user-card-header"><div><h5 class="mb-1">Account records</h5><p class="user-meta mb-0">{{ number_format($userCount) }} accounts in your workspace</p></div>@if ($isPaginated)<div class="user-meta">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</div>@endif</div>
            <div class="user-table-wrap">
                <table class="table user-table align-items-center mb-0">
                    <thead><tr><th>ID</th><th>User</th><th>Email</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td><span class="user-chip">#{{ $user->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="user-avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                        <div><a class="user-name d-block" href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a><span class="user-sub">User account</span></div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('users.show', $user->id) }}" class="user-action me-1" title="View" aria-label="View user"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="user-action me-1" title="Edit" aria-label="Edit user"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="user-action" title="Delete" aria-label="Delete user" onclick="return confirm('Are you sure you want to delete this user?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="user-empty text-center">No users found. Add your first user account to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($isPaginated && $users->hasPages())<div class="border-top px-4 py-3">{{ $users->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection