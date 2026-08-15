@extends('layouts.master')
@section('title', 'Profile')
@section('breadcrumb', 'Profile')
@section('breadcrumb-info', 'Edit profile')
@section('content')
    <div class="container">
        <form action="{{ route('admin.auth.user.update', $data->id) }}" method="POST" enctype="multipart/form-data">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.auth.user', $data->id) }}" form-title="Profile"
                :id="$data->id">
                @include('admin.user-profile.form', [
                    'data' => $data,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
