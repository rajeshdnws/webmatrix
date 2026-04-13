@extends('layouts.web.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)

@section('content')
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-3xl font-bold mb-4">{{ $page->title }}</h1>
                    @if($page->excerpt)
                        <div class="mb-4 text-gray-600 dark:text-gray-400">{{ $page->excerpt }}</div>
                    @endif
                    <div class="prose dark:prose-invert">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection