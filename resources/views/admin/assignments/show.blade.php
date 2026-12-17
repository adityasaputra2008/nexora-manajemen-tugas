@extends('layouts.admin')

@section('title', $assignment->title . ' - Detail Tugas')
@section('breadcrumb', 'Detail Tugas & To-Do')

@section('content')
    <x-task-detail-manager :assignment="$assignment" :back-url="route('admin.assignments.index')" back-label="Kembali ke Seluruh Penugasan" />
@endsection
