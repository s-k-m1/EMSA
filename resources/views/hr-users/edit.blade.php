@extends('layouts.app')

@section('title', 'Edit HR User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-modern">
            <div class="card-header">Edit HR User</div>
            <div class="card-body">
                <form action="{{ route('hr-users.update', $hrUser) }}" method="POST">
                    @csrf @method('PUT')
                    @include('hr-users._form', ['hrUser' => $hrUser])
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Update HR User</button>
                        <a href="{{ route('hr-users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
