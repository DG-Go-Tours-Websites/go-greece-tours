@extends('admin.layout')
@section('title', 'History entry')
@section('heading', 'History entry')

@php
    $show = function ($v) {
        if ($v === null || $v === '') { return '(empty)'; }
        if (is_bool($v)) { return $v ? 'Yes' : 'No'; }
        if (is_array($v)) { return \Illuminate\Support\Str::limit(json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), 1200); }
        return \Illuminate\Support\Str::limit(strip_tags((string) $v), 600);
    };
@endphp

@section('content')
<p class="mb-4"><a class="underline" href="{{ route('admin.history.index') }}">&larr; Back to History</a></p>

<div class="mb-4 rounded-xl bg-white p-5 shadow">
    <p class="font-bold">{{ $log->summary }}</p>
    <p class="mt-1 text-sm text-ink-soft">{{ $log->created_at?->format('d M Y, H:i') }} by {{ $log->user_name ?: $log->user_email }} &middot; {{ $log->actionLabel() }} &middot; {{ $log->subject_type }}</p>
    @if($restoredFrom)<p class="mt-1 text-sm">This was a restore of <a class="underline" href="{{ route('admin.history.show', $restoredFrom) }}">the entry of {{ $restoredFrom->created_at?->format('d M Y, H:i') }}</a>.</p>@endif
    @if($can)
        <div class="mt-4 flex flex-wrap gap-3">
            @if($canAfter)<a class="btn btn-primary btn-sm" href="{{ route('admin.history.restore.form', [$log, 'after']) }}">Restore this version</a>@endif
            @if($canBefore)<a class="btn {{ $canAfter ? 'btn-outline' : 'btn-primary' }} btn-sm" href="{{ route('admin.history.restore.form', [$log, 'before']) }}">{{ $before && $log->action === 'deleted' || $log->action === 'trashed' ? 'Restore this version (as it was before it was deleted)' : 'Restore the version before this change' }}</a>@endif
        </div>
    @else
        <p class="mt-3 text-sm text-ink-soft">Only Administrators can restore a version.</p>
    @endif
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow"><table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3 w-48">Field</th><th class="p-3">Before</th><th class="p-3">After</th></tr></thead>
    <tbody>
    @forelse($diff as $field => [$old, $new])
        @php $name = str_starts_with($field, 'related.') ? (\App\Services\History\Versions::groups($log->subject_class)[substr($field, 8)] ?? substr($field, 8)) : str_replace('_', ' ', $field); @endphp
        <tr class="border-t align-top">
            <td class="p-3 font-bold">{{ ucfirst($name) }}</td>
            @if(\App\Services\History\Versions::isFingerprint($old) || \App\Services\History\Versions::isFingerprint($new))
                <td class="p-3 text-ink-soft" colspan="2"><em>changed (value hidden)</em></td>
            @else
                <td class="p-3 bg-red-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($old) }}</pre></td>
                <td class="p-3 bg-green-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($new) }}</pre></td>
            @endif
        </tr>
    @empty
        <tr><td class="p-6 text-ink-soft" colspan="3">{{ $before || $after ? 'No field differences were recorded.' : 'No snapshot was saved for this entry.' }}</td></tr>
    @endforelse
    </tbody></table></div>
@endsection
