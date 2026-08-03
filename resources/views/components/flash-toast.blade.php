{{--
    Flash Session Toast - renders any flash messages as toasts.
    Include this once in your layout just before </body>.

    Supported session keys: success, error, warning, info
--}}

<div class="fixed top-4 right-4 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none">
    @foreach(['success', 'error', 'warning', 'info'] as $type)
        @if(session($type))
            <div class="pointer-events-auto">
                <x-toast :type="$type" :message="session($type)" />
            </div>
        @endif
    @endforeach
</div>
