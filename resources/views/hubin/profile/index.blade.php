@extends('layouts.hubin')

@section('title', 'Profil Hubin - SIPRAK')

@section('content')
    <x-guru.profile-view
        :user="$user"
        :action="route('hubin.profile.update')"
        role-label="Pokja Hubungan Industri (Hubin)"
        title="Profil Hubin"
    />
@endsection
