@extends('admin.layout')

@section('page_title', 'About Page Settings')

@section('admin_content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">About Page Settings</h1>
            <p class="mt-2 text-sm text-gray-700">Manage the content displayed on the About Us page, including the title, subtitle, and main story paragraphs.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-8">
        <div class="bg-white p-6 rounded-lg shadow ring-1 ring-gray-900/5">
            <form action="{{ route('admin.about_settings.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                    <div class="sm:col-span-6">
                        <label for="subtitle" class="block text-sm font-medium leading-6 text-gray-900">Subtitle (Optional)</label>
                        <div class="mt-2">
                            <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $setting->subtitle ?? '') }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Appears in small text above the main title.</p>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Title</label>
                        <div class="mt-2">
                            <input type="text" name="title" id="title" value="{{ old('title', $setting->title ?? '') }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Short Description (Optional)</label>
                        <div class="mt-2">
                            <textarea name="description" id="description" rows="2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('description', $setting->description ?? '') }}</textarea>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Appears directly below the main title.</p>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="paragraph_1" class="block text-sm font-medium leading-6 text-gray-900">Paragraph 1</label>
                        <div class="mt-2">
                            <textarea name="paragraph_1" id="paragraph_1" rows="4" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('paragraph_1', $setting->paragraph_1 ?? '') }}</textarea>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">The first main paragraph of your story.</p>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="paragraph_2" class="block text-sm font-medium leading-6 text-gray-900">Paragraph 2</label>
                        <div class="mt-2">
                            <textarea name="paragraph_2" id="paragraph_2" rows="4" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('paragraph_2', $setting->paragraph_2 ?? '') }}</textarea>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">The second main paragraph of your story.</p>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-end gap-x-6">
                    <button type="submit" class="rounded-md bg-terracotta-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta-600 transition-colors">Edit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
