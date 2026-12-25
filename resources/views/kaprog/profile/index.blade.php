@extends('layouts.kaprog')

@section('title', 'Profil Kepala Program - SIPRAK')

@section('content')
    <x-guru.profile-view
        :user="$user"
        :action="route('kaprog.profile.update')"
        role-label="Kepala Program Keahlian"
        title="Profil Kepala Program"
    />
@endsection
