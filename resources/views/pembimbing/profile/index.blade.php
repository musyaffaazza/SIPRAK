@extends('layouts.pembimbing')

@section('title', 'Profil Pembimbing PKL - SIPRAK')

@section('content')
    <x-guru.profile-view
        :user="$user"
        :action="route('pembimbing.profile.update')"
        role-label="Guru Pembimbing PKL"
        title="Profil Pembimbing PKL"
        :signature-enabled="false"
    />
@endsection
