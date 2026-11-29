@extends('layout.master')

@section('head')
    <style>
        .user-form-page { --user-purple: #7041a5; --user-purple-soft: #f0e9f8; --user-ink: #242136; --user-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .user-form-page .user-form-topbar, .user-form-page .user-form-card, .user-form-page .user-help-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .user-form-page .user-form-topbar { padding: 24px 28px; }
        .user-form-page .user-eyebrow { color: var(--user-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .user-form-page h1, .user-form-page h5 { color: var(--user-ink); }
        .user-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .user-form-page .user-meta { color: var(--user-muted); font-size: 13px; }
        .user-form-page .user-form-card { padding: 28px; }
        .user-form-page .user-section-title { align-items: center; display: flex; gap: 12px; }
        .user-form-page .user-section-number { align-items: center; background: var(--user-purple-soft); border-radius: 10px; color: var(--user-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .user-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .user-form-page .form-control, .user-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .user-form-page .form-control:focus, .user-form-page .form-select:focus { border-color: var(--user-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .user-form-page .field-hint { color: var(--user-muted); font-size: 11px; margin-top: 7px; }
        .user-form-page .user-primary { background: var(--user-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .user-form-page .user-primary:hover { background: #5d318f; color: #fff; }
        .user-form-page .user-help-card { padding: 22px; }
        .user-form-page .user-help-icon { align-items: center; background: var(--user-purple-soft); border-radius: 10px; color: var(--user-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .user-form-page .user-form-topbar, .user-form-page .user-form-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="user-form-page container-fluid px-3 px-lg-4 py-4">
        <div class="user-form-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="user-eyebrow mb-2">Access management / New user</div>
                    <h1 class="mb-2">Create user</h1>
                    <p class="user-meta mb-0">Add a new account with a name, email address and password.</p>
                </div>
                <a href="{{ route('users.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to users</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="user-form-card">
                    <div class="user-section-title mb-4"><span class="user-section-number">01</span><div><h5 class="mb-1">Account details</h5><p class="user-meta mb-0">Enter the sign-in information for this user.</p></div></div>
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. John Doe" required>
                                <div class="field-hint">The full name shown across the workspace.</div>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@company.com" required>
                                <div class="field-hint">Used to sign in. Each email can be used only once.</div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter a secure password" required>
                                <div class="field-hint">Use a strong password that is hard to guess.</div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn user-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Create user</button><a href="{{ route('users.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="user-help-card"><div class="d-flex gap-3 align-items-start"><div class="user-help-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="user-meta mb-0">Double-check the email address. The user will need it, along with the password you set, to sign in.</p></div></div></div></div>
        </div>
    </div>
@endsection