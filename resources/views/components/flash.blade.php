@props(['types' => ['info','success','error'], 'timeout' => 8000])

<div x-data="{show:true}" x-show="show" x-init="setTimeout(()=> show = false, {{ $timeout }})" class="space-y-2">
    @if(session('info'))
        <div class="p-3 bg-blue-50 border border-blue-200 text-blue-800 rounded flex justify-between items-start">
            <div>{{ session('info') }}</div>
            <button @click.prevent="show = false" class="ml-4 text-blue-600">×</button>
        </div>
    @endif

    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-800 rounded flex justify-between items-start">
            <div>{{ session('success') }}</div>
            <button @click.prevent="show = false" class="ml-4 text-green-600">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 border border-red-200 text-red-800 rounded flex justify-between items-start">
            <div>{{ session('error') }}</div>
            <button @click.prevent="show = false" class="ml-4 text-red-600">×</button>
        </div>
    @endif
</div>
