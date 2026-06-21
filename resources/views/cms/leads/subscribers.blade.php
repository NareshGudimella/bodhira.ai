@extends('layouts.cms')
@section('title', 'Newsletter subscribers')
@section('sub', 'People who opted in from the public site')

@section('actions')
  <a href="{{ route('cms.subscribers.export') }}" class="btn btn-ghost"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
@endsection

@section('content')
<div class="flex items-center gap-2 mb-4">
  @foreach(['' => 'All', 'subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed', 'pending' => 'Pending'] as $v => $l)
    <a href="{{ route('cms.subscribers.index', array_filter(['status' => $v])) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium {{ request('status', '') === $v ? 'bg-brand-600 text-white' : 'bg-white border border-[#E6DED3] text-slate-600 hover:bg-[#FBF7F1]' }}">{{ $l }}</a>
  @endforeach
</div>

<div class="cms-card overflow-hidden">
  @if($subscribers->isEmpty())
    <div class="p-12 text-center text-slate-500"><i class="fa-solid fa-envelope-open-text text-2xl text-slate-300 mb-2 block"></i> No subscribers yet.</div>
  @else
    <table class="cms-tbl">
      <thead><tr><th>Email</th><th>Name</th><th>Status</th><th>Subscribed</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @foreach($subscribers as $s)
          <tr>
            <td class="font-medium text-ink-900">{{ $s->email }}</td>
            <td class="text-slate-500">{{ $s->name ?: '—' }}</td>
            <td><span class="pill {{ $s->status === 'subscribed' ? 'pill-on' : 'pill-off' }}">{{ $s->status }}</span></td>
            <td class="text-slate-500 text-xs">{{ $s->created_at->format('d M Y') }}</td>
            <td>
              <div class="flex items-center justify-end">
                <form method="POST" action="{{ route('cms.subscribers.destroy', $s) }}" onsubmit="return confirm('Remove this subscriber?')">@csrf @method('DELETE')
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
<div class="mt-4">{{ $subscribers->links() }}</div>
@endsection
