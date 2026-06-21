@extends('layouts.cms')
@section('title', 'Blog posts')
@section('sub', 'Write, schedule and publish articles')

@section('actions')
  <a href="{{ route('cms.posts.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New post</a>
@endsection

@section('content')
<div class="flex items-center gap-2 mb-4">
  @foreach(['' => 'All', 'published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Drafts'] as $v => $l)
    <a href="{{ route('cms.posts.index', array_filter(['status' => $v])) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium {{ request('status', '') === $v ? 'bg-brand-600 text-white' : 'bg-white border border-[#E6DED3] text-slate-600 hover:bg-[#FBF7F1]' }}">{{ $l }}</a>
  @endforeach
</div>

<div class="cms-card overflow-hidden">
  @if($posts->isEmpty())
    <div class="p-14 text-center text-slate-500"><i class="fa-solid fa-pen-nib text-2xl text-slate-300 mb-2 block"></i> No posts found.</div>
  @else
    <table class="cms-tbl">
      <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Published</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @foreach($posts as $post)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#FBF7F1] border border-[#ECE6DE] overflow-hidden shrink-0">
                  @if($post->cover_image_url)<img src="{{ $post->cover_image_url }}" class="w-full h-full object-cover" alt="">@endif
                </div>
                <div class="min-w-0">
                  <div class="font-medium text-ink-900 truncate">{{ $post->title }}</div>
                  @if($post->is_featured)<span class="pill pill-draft text-[10px]"><i class="fa-solid fa-star text-[8px]"></i> Featured</span>@endif
                </div>
              </div>
            </td>
            <td class="text-slate-500">{{ $post->category?->name ?? '—' }}</td>
            <td class="text-slate-500">{{ $post->author?->name ?? '—' }}</td>
            <td><span class="pill {{ $post->status === 'published' ? 'pill-pub' : 'pill-draft' }}">{{ $post->status }}</span></td>
            <td class="text-slate-500 text-xs">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
            <td>
              <div class="flex items-center justify-end gap-1.5">
                <a href="{{ route('cms.posts.edit', $post) }}" class="btn btn-ghost !px-2.5 !py-1.5"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="{{ route('cms.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')
                  <button class="btn btn-danger !px-2.5 !py-1.5"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
