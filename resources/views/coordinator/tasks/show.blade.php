@extends('layouts.coordinator')

@section('title', $assignment->title . ' - Detail Tugas')
@section('breadcrumb', 'Detail Tugas & To-Do')

@section('content')
    <x-task-detail-manager :assignment="$assignment" :back-url="route('coordinator.tasks.index')" back-label="Kembali ke Daftar Tugas" />
@endsection
