{{-- Data comes from ProfileController. Account settings: name and email, a link to change the password, and deleting the account. --}}
@extends('layouts.app')

@section('title', 'Profil · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-profile-title">
        <div class="container">
            <div class="cq-section-head">
                <span class="cq-kicker">Akun</span>
                <h1 id="cq-profile-title">Profil</h1>
                <p>Ubah nama, email, atau kata sandimu.</p>
            </div>

            <div class="cq-profile">
                <div class="cq-card">
                    <h2>Informasi profil</h2>
                    <form method="POST" action="{{ route('profile.update') }}" data-submit-once novalidate>
                        @csrf
                        @method('PATCH')

                        @include('partials.form-input', [
                            'name' => 'name',
                            'label' => 'Nama',
                            'value' => $user->name,
                            'autocomplete' => 'name',
                            'maxlength' => 100,
                        ])

                        @include('partials.form-input', [
                            'name' => 'email',
                            'type' => 'email',
                            'label' => 'Email',
                            'value' => $user->email,
                            'autocomplete' => 'email',
                            'inputmode' => 'email',
                            'maxlength' => 255,
                            'plainText' => true,
                        ])

                        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan…">Simpan profil</button>
                    </form>
                </div>

                <div class="cq-card">
                    <h2>Kata sandi</h2>
                    <p>Kamu perlu kata sandi saat ini untuk menggantinya.</p>
                    <a href="{{ route('password.edit') }}" class="btn btn-primary">
                        <i class="pixelart-icons-font-lock" aria-hidden="true"></i> Ganti kata sandi
                    </a>
                </div>

                <div class="cq-card">
                    <h2>Hapus akun</h2>
                    <p>Semua progres, XP, diskusi, dan balasanmu di forum ikut terhapus, dan tidak bisa dikembalikan.</p>
                    <form method="POST" action="{{ route('profile.destroy') }}" data-submit-once novalidate>
                        @csrf
                        @method('DELETE')

                        <div class="form-check">
                            <input id="field-confirm_delete" name="confirm_delete" type="checkbox" value="1" required
                                   @class(['form-check-input', 'is-invalid' => $errors->has('confirm_delete')])
                                   @error('confirm_delete') aria-invalid="true" aria-describedby="field-confirm_delete-error" @enderror>
                            <label class="form-check-label" for="field-confirm_delete">Saya mengerti progres dan XP-ku akan hilang</label>
                        </div>
                        @error('confirm_delete')
                            <div class="invalid-feedback d-block" id="field-confirm_delete-error">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn cq-btn-outline mt-4" data-loading-text="Menghapus…">
                            <i class="pixelart-icons-font-trash" aria-hidden="true"></i> Hapus akunku
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
