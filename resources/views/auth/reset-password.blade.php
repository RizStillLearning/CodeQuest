{{-- Data comes from NewPasswordController: $token and $email from the emailed link. --}}
@extends('layouts.auth')

@section('title', 'Kata sandi baru · CodeQuest')
@section('heading', 'Buat kata sandi baru')
@section('subheading', 'Pilih kata sandi baru untuk akunmu, lalu masuk lagi.')

@section('form')
    <form method="POST" action="{{ route('password.store') }}" data-submit-once novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        @include('partials.form-input', [
            'name' => 'email',
            'type' => 'email',
            'label' => 'Email',
            'value' => $email,
            'autocomplete' => 'email',
            'inputmode' => 'email',
            'plainText' => true,
        ])

        @include('partials.form-input', [
            'name' => 'password',
            'type' => 'password',
            'label' => 'Kata sandi baru',
            'hint' => 'Minimal 8 karakter.',
            'autocomplete' => 'new-password',
            'minlength' => 8,
            'maxlength' => 72,
            'revealable' => true,
        ])

        @include('partials.form-input', [
            'name' => 'password_confirmation',
            'type' => 'password',
            'label' => 'Ulangi kata sandi baru',
            'autocomplete' => 'new-password',
            'maxlength' => 72,
            'revealable' => true,
        ])

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2" data-loading-text="Menyimpan…">Simpan kata sandi</button>
    </form>
@endsection
