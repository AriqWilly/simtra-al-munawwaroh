@extends('layouts.app', ['role' => $role, 'activeMenu' => 'dashboard', 'userName' => $userName])

@section('title', 'Dashboard - SIMTRA Al-Munawwaroh')
@section('breadcrumb', 'Dashboard')

@section('content')
    @include('dashboard.partials.' . $role, ['dashboard' => $dashboard])
@endsection
