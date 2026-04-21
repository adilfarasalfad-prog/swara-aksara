{{-- Only show device mode toggle in development/debug mode --}}
@if(auth()->check() && config('app.debug'))
<div class="fixed bottom-4 right-4 z-50 flex gap-2 text-xs hidden group-hover:flex" id="deviceToggle" style="display: none;">
    <!-- Current Mode Display -->
    <div class="bg-black text-white px-3 py-2 rounded-lg shadow-lg">
        <span class="font-semibold">Mode:</span>
        <span class="ml-1">
            @if(session('isMobile'))
                📱 Mobile
            @else
                🖥️ Desktop
            @endif
        </span>
    </div>

    <!-- Toggle Button -->
    <form action="{{ route('device.toggle') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg shadow-lg font-semibold">
            🔄 Toggle
        </button>
    </form>

    <!-- Set Desktop -->
    <form action="{{ route('device.set', 'desktop') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg shadow-lg font-semibold">
            🖥️ Desktop
        </button>
    </form>

    <!-- Set Mobile -->
    <form action="{{ route('device.set', 'mobile') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg shadow-lg font-semibold">
            📱 Mobile
        </button>
    </form>

    <!-- Auto Detect -->
    <form action="{{ route('device.set', 'auto') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-2 rounded-lg shadow-lg font-semibold">
            🤖 Auto
        </button>
    </form>
</div>

<script>
    // Show device toggle on keyboard shortcut (Ctrl+Shift+D)
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.shiftKey && e.code === 'KeyD') {
            const toggle = document.getElementById('deviceToggle');
            toggle.style.display = toggle.style.display === 'none' ? 'flex' : 'none';
        }
    });
</script>
@endif
