@props([
    'lines' => 3,       // number of skeleton rows
    'type'  => 'text',  // text | card | table-row | product-card
])

@if($type === 'product-card')
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden animate-pulse">
        <div class="w-full aspect-square bg-gray-200"></div>
        <div class="p-4 space-y-3">
            <div class="h-4 bg-gray-200 rounded-full w-3/4"></div>
            <div class="h-3 bg-gray-100 rounded-full w-1/2"></div>
            <div class="h-5 bg-gray-200 rounded-full w-1/3 mt-2"></div>
        </div>
    </div>

@elseif($type === 'table-row')
    @for($i = 0; $i < $lines; $i++)
        <tr class="animate-pulse border-b border-gray-100">
            <td class="px-6 py-4"><div class="h-4 bg-gray-200 rounded-full w-3/4"></div></td>
            <td class="px-6 py-4"><div class="h-4 bg-gray-100 rounded-full w-1/2"></div></td>
            <td class="px-6 py-4"><div class="h-4 bg-gray-200 rounded-full w-2/3"></div></td>
            <td class="px-6 py-4"><div class="h-6 bg-gray-100 rounded-full w-20"></div></td>
            <td class="px-6 py-4"><div class="h-4 bg-gray-200 rounded-full w-16"></div></td>
        </tr>
    @endfor

@elseif($type === 'card')
    <div class="bg-white rounded-2xl border border-gray-100 p-6 animate-pulse space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gray-200"></div>
            <div class="flex-1 space-y-2">
                <div class="h-4 bg-gray-200 rounded-full w-3/4"></div>
                <div class="h-3 bg-gray-100 rounded-full w-1/2"></div>
            </div>
        </div>
        @for($i = 0; $i < $lines; $i++)
            <div class="h-3 bg-gray-100 rounded-full {{ $i % 2 === 0 ? 'w-full' : 'w-4/5' }}"></div>
        @endfor
    </div>

@else {{-- text --}}
    <div class="space-y-3 animate-pulse">
        @for($i = 0; $i < $lines; $i++)
            <div class="h-4 bg-gray-200 rounded-full {{ $i === $lines - 1 ? 'w-3/5' : 'w-full' }}"></div>
        @endfor
    </div>
@endif
