@extends('layouts.wali-kelas')

@section('title', 'Profil Wali Kelas - SIPRAK')

@section('content')
    <x-guru.profile-view
        :user="$user"
        :action="route('wali-kelas.profile.update')"
        role-label="Wali Kelas"
        title="Profil Wali Kelas"
    />
@endsection
