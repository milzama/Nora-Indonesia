@extends('admin.layout')

@section('page_title', 'Page Headers')

@section('admin_content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Page Headers</h1>
            <p class="mt-2 text-sm text-gray-700">Manage the title, subtitle, and description for various pages.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                
                <div class="space-y-10">
                    @foreach($pages as $pageKey => $pageLabel)
                    @php
                        $header = $headers->get($pageKey);
                    @endphp
                    <div class="bg-white p-6 rounded-lg shadow ring-1 ring-gray-900/5">
                        <h2 class="text-lg font-medium text-gray-900 mb-6">{{ $pageLabel }}</h2>
                        <form action="{{ route('admin.page_headers.update', $pageKey) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                                <div class="sm:col-span-6">
                                    <label for="subtitle_{{ $pageKey }}" class="block text-sm font-medium leading-6 text-gray-900">Subtitle (Optional)</label>
                                    <div class="mt-2">
                                        <input type="text" name="subtitle" id="subtitle_{{ $pageKey }}" value="{{ old('subtitle', $header->subtitle ?? '') }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                    </div>
                                </div>

                                <div class="sm:col-span-6">
                                    <label for="title_{{ $pageKey }}" class="block text-sm font-medium leading-6 text-gray-900">Title</label>
                                    <div class="mt-2">
                                        <input type="text" name="title" id="title_{{ $pageKey }}" value="{{ old('title', $header->title ?? '') }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                                    </div>
                                </div>

                                <div class="sm:col-span-6">
                                    <label for="description_{{ $pageKey }}" class="block text-sm font-medium leading-6 text-gray-900">Description (Optional)</label>
                                    <div class="mt-2">
                                        <textarea name="description" id="description_{{ $pageKey }}" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('description', $header->description ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex items-center justify-end gap-x-6">
                                <button type="submit" class="rounded-md bg-terracotta-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta-600 transition-colors">Edit</button>
                            </div>
                        </form>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
