@extends('layouts.auth')

@section('title', 'Konfirmasi kata sandi · CodeQuest')
@section('heading', 'Konfirmasi kata sandi')
@section('subheading', 'Halaman ini bisa mengubah akunmu. Masukkan kata sandimu dulu untuk melanjutkan.')

@section('form')
    <form method="POST" action="{{ route('password.confirm') }}" data-submit-once novalidate>
        @csrf

        @include('partials.form-input', [
            'name' => 'password',
            'type' => 'password',
            'label' => 'Kata sandi',
            'autocomplete' => 'current-password',
            'revealable' => true,
        ])

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2" data-loading-text="Memeriksa…">Lanjutkan</button>
    </form>

    <p class="cq-auth-switch"><a href="{{ route('learn') }}">Kembali belajar</a></p>
@endsection
