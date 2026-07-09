@extends('layouts.app')
@section('title', 'My Account')
@section('page-title', 'Account Management')

@section('sidebar')
    @if ($guard === 'admin')
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>Manage Users
        </a>
        <a href="{{ route('admin.classes.index') }}"
           class="{{ request()->routeIs('admin.classes*') ? 'active' : '' }}">
            <i class="bi bi-building me-2"></i>Classes
        </a>
        <a href="{{ route('admin.students.index') }}"
           class="{{ request()->routeIs('admin.students*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard me-2"></i>Students
        </a>
    @elseif ($guard === 'teacher')
        <a href="{{ route('teacher.dashboard') }}"
           class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="{{ route('teacher.students.index') }}"
           class="{{ request()->routeIs('teacher.students*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard me-2"></i>Students
        </a>
        <a href="{{ route('teacher.progress.index') }}"
           class="{{ request()->routeIs('teacher.progress*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow me-2"></i>Progress
        </a>
    @else
        <a href="{{ route('parent.dashboard') }}"
           class="{{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="{{ route('parent.progress.index') }}"
           class="{{ request()->routeIs('parent.progress*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow me-2"></i>Progress
        </a>
    @endif
@endsection

@section('content')
@php $pic = $user->profile_picture ? asset('storage/'.$user->profile_picture) : null; @endphp

<div class="row g-4 justify-content-center">

    {{-- Profile Card --}}
    <div class="col-md-4">
        <div class="card p-4 text-center">
            @if ($pic)
                <img src="{{ $pic }}" class="rounded-circle mx-auto mb-3"
                    style="width:120px;height:120px;object-fit:cover;">
            @else
                <div class="mx-auto mb-3 rounded-circle bg-light d-flex align-items-center
                            justify-content-center border" style="width:120px;height:120px;font-size:3rem;">
                    👤
                </div>
            @endif
            <h5 class="mb-1">{{ $user->admin_name ?? $user->teacher_name ?? $user->parent_name }}</h5>
            <span class="badge bg-primary mb-3">{{ ucfirst($guard) }}</span>

            <table class="table table-borderless table-sm text-start">
                <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                @if ($guard !== 'admin')
                    <tr><th>Phone</th><td>{{ $user->phone_number ?? '-' }}</td></tr>
                @endif
                @if ($guard === 'parent')
                    <tr><th>Relationship</th><td>{{ $user->relationship ?? '-' }}</td></tr>
                    <tr><th>Address</th><td>{{ $user->address ?? '-' }}</td></tr>
                    <tr><th>Emergency</th>
                        <td>{{ $user->emergency_contact_name ?? '-' }}
                            @if($user->emergency_contact_phone)
                                <br><small>{{ $user->emergency_contact_phone }}</small>
                            @endif
                        </td>
                    </tr>
                @endif
            </table>

            <button class="btn btn-primary w-100 mt-2" onclick="toggleEdit()">
                ✏ Edit Profile
            </button>
        </div>
    </div>

    {{-- Edit Form (hidden by default) --}}
    <div class="col-md-7" id="editPanel" style="display:none;">
        <div class="card p-4">
            <h5 class="mb-4">Edit Profile</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" name="profile_picture" class="form-control" accept="image/jpeg,image/png">
                    <small class="text-muted">JPG or PNG, max 2MB</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $user->admin_name ?? $user->teacher_name ?? $user->parent_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                </div>

                @if ($guard !== 'admin')
                <div class="mb-3">
                    <label class="form-label">Phone Number <small class="text-muted">(10-12 digits)</small></label>
                    <input type="text" name="phone_number" class="form-control"
                        value="{{ old('phone_number', $user->phone_number) }}">
                </div>
                @endif

                @if ($guard === 'parent')
                <hr><h6 class="mb-3">Additional Information</h6>
                <div class="mb-3">
                    <label class="form-label">Relationship to Student</label>
                    <select name="relationship" class="form-select">
                        <option value="">Select</option>
                        @foreach (['Father','Mother','Guardian','Grandparent','Other'] as $r)
                            <option value="{{ $r }}"
                                {{ old('relationship', $user->relationship) === $r ? 'selected' : '' }}>
                                {{ $r }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" class="form-control"
                            value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Emergency Contact Phone</label>
                        <input type="text" name="emergency_contact_phone" class="form-control"
                            value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}">
                    </div>
                </div>
                @endif

                <hr>
                <div class="mb-3">
                    <label class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Min 8 chars, 1 uppercase, 1 number">
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary w-50" onclick="toggleEdit()">Cancel</button>
                    <button type="submit" class="btn btn-primary w-50">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->any())
<script>
    // Auto-open edit panel if there are validation errors
    document.getElementById('editPanel').style.display = 'block';
</script>
@endif
@endsection

@section('scripts')
<script>
function toggleEdit() {
    const panel = document.getElementById('editPanel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}
</script>
@endsection
