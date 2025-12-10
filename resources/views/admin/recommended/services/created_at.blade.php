
{{-- ========================================================= --}}
{{-- FILE: resources/views/common/created_at.blade.php --}}
{{-- ========================================================= --}}

<span class="text-muted" title="{{ $row->created_at }}">
    {{ $row->created_at->format('d M, Y') }}
    <br>
    <small>{{ $row->created_at->format('h:i A') }}</small>
</span>
