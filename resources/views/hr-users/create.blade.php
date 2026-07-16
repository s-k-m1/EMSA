@extends('layouts.app')

@section('title', 'Add HR User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-modern">
            <div class="card-header">HR User Details</div>
            <div class="card-body">
                <form action="{{ route('hr-users.store') }}" method="POST">
                    @csrf
                    @include('hr-users._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Create HR User</button>
                        <a href="{{ route('hr-users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
