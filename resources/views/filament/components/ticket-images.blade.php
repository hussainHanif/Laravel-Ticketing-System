@php
    $images = $images ?? collect();
@endphp

@if($images->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($images as $image)
            <div class="relative group">
                <a 
                    href="{{ Storage::url($image->image_path) }}" 
                    target="_blank"
                    class="block aspect-square rounded-lg overflow-hidden border border-gray-200 hover:border-gray-300 transition-colors"
                >
                    <img 
                        src="{{ Storage::url($image->image_path) }}" 
                        alt="Ticket Image {{ $loop->iteration }}"
                        class="w-full h-full object-cover"
                        loading="lazy"
                    />
                </a>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-opacity flex items-center justify-center">
                    <span class="text-white opacity-0 group-hover:opacity-100 text-xs font-medium">
                        View Full Size
                    </span>
                </div>
            </div>
        @endforeach
    </div>
    <p class="text-sm text-gray-500 mt-2">
        {{ $images->count() }} {{ $images->count() === 1 ? 'image' : 'images' }} attached to this ticket
    </p>
@else
    <p class="text-sm text-gray-500">No images attached to this ticket.</p>
@endif

