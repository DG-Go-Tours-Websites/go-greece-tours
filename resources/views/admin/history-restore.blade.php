@extends('admin.layout')
@section('title', 'Restore a version')
@section('heading', 'Restore a version')

@php
    $show = function ($v) {
        if ($v === null || $v === '') { return '(empty)'; }
        if (is_bool($v)) { return $v ? 'Yes' : 'No'; }
        if (is_array($v)) { return \Illuminate\Support\Str::limit(json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), 1200); }
        return \Illuminate\Support\Str::limit(strip_tags((string) $v), 600);
    };
    $targetLabel = $which === 'before' ? 'Version before the change' : 'Version after the change';
@endphp

@section('content')
<p class="mb-4"><a class="underline" href="{{ route('admin.history.show', $log) }}">&larr; Back to the entry</a></p>

<div class="mb-4 rounded-xl bg-white p-5 shadow">
    <p class="font-bold">{{ $plan['type'] }}: {{ $log->subject_label }}</p>
    <p class="mt-1 text-sm text-ink-soft">Going back to the version saved in the history entry of {{ $log->created_at?->format('d M Y, H:i') }} ({{ strtolower($targetLabel) }}). Tick what you want to bring back. The rest stays as it is now. Nothing changes until you confirm at the bottom.</p>
</div>

@if($plan['warnings'])
    <div class="mb-4 rounded-xl border-l-4 border-amber-500 bg-amber-50 p-4 text-sm" role="alert">
        <p class="font-bold">Please read</p>
        <ul class="mt-1 list-disc pl-5">@foreach($plan['warnings'] as $w)<li>{{ $w }}</li>@endforeach</ul>
    </div>
@endif

@if($errors->any())
    <div class="mb-4 rounded-xl border-l-4 border-red-600 bg-red-50 p-4 text-sm" role="alert"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('admin.history.restore', [$log, $which]) }}" class="space-y-4">
    @csrf
    <div class="overflow-x-auto rounded-xl bg-white shadow"><table class="w-full text-sm">
        <thead class="bg-gray-50 text-left"><tr><th class="p-3 w-10"></th><th class="p-3 w-48">Field</th><th class="p-3">Now</th><th class="p-3">{{ $targetLabel }}</th></tr></thead>
        <tbody>
        @php $any = false; @endphp
        @foreach($plan['rows'] as $field => $row)
            @continue(! $row['differs'])
            @php $any = true; @endphp
            <tr class="border-t align-top">
                <td class="p-3">@if($row['hidden'] || $row['locked'])@else<input type="checkbox" name="fields[]" value="{{ $field }}" checked aria-label="Restore {{ $row['label'] }}">@endif</td>
                <td class="p-3 font-bold">{{ $row['label'] }}</td>
                @if($row['hidden'])
                    <td class="p-3 text-ink-soft" colspan="2"><em>changed (value hidden). Secrets are never stored, so they cannot be restored.</em></td>
                @else
                    <td class="p-3 bg-red-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($row['current']) }}</pre></td>
                    <td class="p-3 bg-green-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($row['target']) }}</pre></td>
                @endif
            </tr>
        @endforeach
        @foreach($plan['groups'] as $group => $g)
            @continue(! $g['differs'])
            @php $any = true; @endphp
            <tr class="border-t align-top">
                <td class="p-3"><input type="checkbox" name="groups[]" value="{{ $group }}" checked aria-label="Restore {{ $g['label'] }}"></td>
                <td class="p-3 font-bold">{{ $g['label'] }}</td>
                <td class="p-3 bg-red-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($g['current']) }}</pre></td>
                <td class="p-3 bg-green-50"><pre class="whitespace-pre-wrap break-words font-sans">{{ $show($g['target']) }}</pre></td>
            </tr>
        @endforeach
        @unless($any)<tr><td class="p-6 text-ink-soft" colspan="4">Nothing differs: the item already matches this version.</td></tr>@endunless
        </tbody></table></div>

    @if($plan['slugConflict'])
        <div class="rounded-xl bg-white p-5 shadow">
            <label class="block text-sm font-bold" for="new_slug">That address (slug) is taken: "{{ $plan['slugConflict'] }}"</label>
            <p class="text-sm text-ink-soft">Another item already uses it. Type a new address for the restored one, or untick the Slug row above to keep the current one.</p>
            <input id="new_slug" name="new_slug" value="{{ old('new_slug') }}" class="field-input mt-2 w-full max-w-md" placeholder="new-address">
        </div>
    @endif

    <label class="flex items-start gap-2 rounded-xl bg-white p-5 shadow text-sm"><input type="checkbox" name="confirm" value="1" class="mt-1" required>
        <span>I confirm I want to restore the ticked items. This is saved as a new line in the History, so it can be undone the same way.</span></label>

    <div class="flex gap-3"><button class="btn btn-primary" @disabled(! $any)>Confirm and restore</button><a class="btn btn-outline" href="{{ route('admin.history.show', $log) }}">Cancel</a></div>
</form>
@endsection
