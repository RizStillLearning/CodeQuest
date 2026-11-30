@extends('layouts.auth')

@section('title', 'Lupa kata sandi · CodeQuest')
@section('heading', 'Lupa kata sandi?')
@section('subheading', 'Tulis email akunmu. Kami kirim tautan untuk membuat kata sandi baru.')

@section('form')
    <form method="POST" action="{{ route('password.email') }}" data-submit-once novalidate>
        @csrf

        @include('partials.form-input', [
            'name' => 'email',
            'type' => 'email',
            'label' => 'Email',
            'autocomplete' => 'email',
            'inputmode' => 'email',
            'plainText' => true,
        ])

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2" data-loading-text="Mengirim…">Kirim tautan</button>
    </form>

    <p class="cq-auth-switch">Sudah ingat? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
