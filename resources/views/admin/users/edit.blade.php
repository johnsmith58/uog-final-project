@extends('layouts.master')
@section('title', 'Patient')
@section('breadcrumb', 'Patient')
@section('breadcrumb-info', 'Edit Patient')
@section('content')
    <div class="container">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.users.show', $user->id) }}" form-title="Patient"
                :id="$user->id">
                @include('admin.users.form', [
                    'data' => $user,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
