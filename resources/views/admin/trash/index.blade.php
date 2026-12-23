@extends('admin.layout')
@section('title', 'Trash')
@section('heading', 'Trash')

@section('content')
<p class="mb-4 max-w-3xl text-ink-soft">Items deleted in the admin wait here for {{ $days }} days and are then removed for good. Restore brings one back as it was. Enquiries are never put in the Trash. Packages also have their own Trash tab on the packages list.</p>

@if($errors->any())<div class="mb-4 rounded-xl border-l-4 border-red-600 bg-red-50 p-4 text-sm" role="alert"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<div class="overflow-x-auto rounded-xl bg-white shadow"><table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Item</th><th class="p-3">Type</th><th class="p-3 whitespace-nowrap">Deleted</th><th class="p-3 whitespace-nowrap">Removed for good on</th><th class="p-3"></th></tr></thead>
    <tbody>@forelse($items as $i)
        <tr class="border-t align-top">
            <td class="p-3 font-bold">{{ $i['name'] }}</td>
            <td class="p-3">{{ $i['label'] }}</td>
            <td class="p-3 whitespace-nowrap">{{ $i['deleted_at']->format('d M Y, H:i') }}</td>
            <td class="p-3 whitespace-nowrap">{{ $i['purge_at']->format('d M Y') }}</td>
            <td class="p-3">
                <form method="post" action="{{ route('admin.trash.restore', [$i['type'], $i['model']->id]) }}" class="flex flex-wrap items-center gap-2">@csrf
                    @if($errors->has('new_slug') && (int) old('trash_id') === $i['model']->id)<input name="new_slug" class="field-input" placeholder="new-address" aria-label="New address (slug)">@endif
                    <input type="hidden" name="trash_id" value="{{ $i['model']->id }}">
                    <button class="btn btn-outline btn-sm">Restore</button>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.trash.delete', [$i['type'], $i['model']->id]) }}">Delete permanently</a>
                </form>
            </td>
        </tr>
    @empty<tr><td colspan="5" class="p-6 text-ink-soft">The Trash is empty.</td></tr>@endforelse</tbody></table></div>
@endsection
