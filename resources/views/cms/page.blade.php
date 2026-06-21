@extends('layouts.app')

@section('title', $page->meta_title ?: ($page->name.' — '.cms_setting('general.site_name', 'Bodhira.ai')))

@section('content')
    @foreach($page->activeSections as $section)
        @php $partial = 'cms.blocks.'.$section->type; @endphp
        @if(view()->exists($partial))
            @include($partial, ['s' => $section])
        @else
            @include('cms.blocks.rich_text', ['s' => $section])
        @endif
    @endforeach
@endsection
