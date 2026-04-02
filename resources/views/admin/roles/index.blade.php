@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">Roles and Permissions</div>
        <div class="card-body">
            <div class="row">
                @foreach ($roles as $role)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="h5">{{ $role->name }}</h2>
                                <ul class="mb-0">
                                    @forelse ($role->permissions as $permission)
                                        <li>{{ $permission->name }}</li>
                                    @empty
                                        <li>No permissions assigned.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
