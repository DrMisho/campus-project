@extends('layouts.admin')

@section('title', 'Edit ' . $college->name . ' — EduVerity Admin')
@section('page_title', 'Edit College')

@section('header_actions')
    <a href="{{ route('colleges.show', $college->slug) }}" target="_blank" class="px-3.5 py-2 text-xs font-medium text-navy-900 border border-slate-300 hover:bg-slate-50 rounded-lg">
        Public Page &nearr;
    </a>
    <a href="{{ route('admin.colleges.index') }}" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Directory
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <form method="POST" action="{{ route('admin.colleges.update', $college) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.colleges._form', ['college' => $college])
    </form>

    {{-- Existing Campus Gallery Manager (Separate forms so nested form HTML is avoided) --}}
    @php $gallery = $college->getMedia('campus_gallery'); @endphp
    @if($gallery->isNotEmpty())
        <section class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Existing Campus Gallery Photos</h2>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($gallery as $media)
                    <div class="border border-slate-200 rounded-lg overflow-hidden bg-slate-50">
                        <img src="{{ $media->getUrl('thumb') }}" alt="Campus gallery item" class="w-full h-28 object-cover">
                        <div class="p-2 flex items-center justify-between text-xs">
                            <span class="truncate text-slate-600">{{ $media->file_name }}</span>
                            <form method="POST" action="{{ route('admin.colleges.media.destroy', [$college, $media]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold ml-2">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
