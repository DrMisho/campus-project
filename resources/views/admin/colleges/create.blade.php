@extends('layouts.admin')

@section('title', 'Add New College — EduVerity Admin')
@section('page_title', 'Add New College')

@section('header_actions')
    <a href="{{ route('admin.colleges.index') }}" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Back to Directory
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.colleges.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.colleges._form', ['college' => new \App\Models\College()])
</form>
@endsection
