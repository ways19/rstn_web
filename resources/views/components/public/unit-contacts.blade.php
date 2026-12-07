@props([
    'placement',
    'title' => null,
    'variant' => 'bar', // 'bar' (standalone box) or 'inline' (button row)
])

@php
    $items = $siteContact['contacts_by_placement'][$placement] ?? [];
@endphp

@if(!empty($items))
    @if($variant === 'inline')
        @foreach($items as $contact)
            <a href="{{ $contact['href'] }}"
               @if($contact['is_external']) target="_blank" rel="noopener noreferrer" @endif
               class="inline-flex items-center gap-2 px-4 py-3 rounded-xl font-bold text-xs sm:text-sm shadow-sm transition {{ $contact['type'] === 'whatsapp' ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-[#007b83] hover:bg-[#005b64] text-white' }}">
                @if($contact['type'] === 'whatsapp')
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                @elseif($contact['type'] === 'phone')
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                @elseif($contact['type'] === 'email')
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                @else
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                @endif
                <span>{{ $contact['label'] }}: {{ $contact['value'] }}</span>
            </a>
        @endforeach
    @else
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-2xs space-y-3">
            @if($title)
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ $title }}</h3>
            @endif
            <div class="flex flex-wrap gap-2.5">
                @foreach($items as $contact)
                    <a href="{{ $contact['href'] }}"
                       @if($contact['is_external']) target="_blank" rel="noopener noreferrer" @endif
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs font-bold transition {{ $contact['type'] === 'whatsapp' ? 'bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border-emerald-200' : 'bg-slate-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border-slate-200' }}">
                        @if($contact['type'] === 'whatsapp')
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                        @elseif($contact['type'] === 'phone')
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        @elseif($contact['type'] === 'email')
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        @else
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        @endif
                        <span>{{ $contact['label'] }}: {{ $contact['value'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endif
