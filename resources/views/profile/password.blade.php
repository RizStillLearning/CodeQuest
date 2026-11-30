{{-- Data comes from PasswordController. Opened from the profile page. --}}
@extends('layouts.app')

@section('title', 'Ganti kata sandi · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-password-title">
        <div class="container">
            <div class="cq-profile">
                <div>
                    <a href="{{ route('profile.edit') }}" class="cq-back-link">
                        <i class="pixelart-icons-font-arrow-left" aria-hidden="true"></i> Profil
                    </a>

                    <div class="cq-card">
                        <h1 id="cq-password-title">Ganti kata sandi</h1>
                        <p>Masukkan kata sandimu saat ini, lalu pilih kata sandi baru.</p>

                        <form method="POST" action="{{ route('password.update') }}" data-submit-once novalidate>
                            @csrf
                            @method('PUT')

                            @include('partials.form-input', [
                                'name' => 'current_password',
                                'type' => 'password',
                                'label' => 'Kata sandi saat ini',
                                'autocomplete' => 'current-password',
                                'revealable' => true,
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

                            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan…">Ganti kata sandi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
