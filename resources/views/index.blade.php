@extends('layouts.app')

@section('title', 'Image Gallery')

@section('content')
<div class="space-y-8">
    <!-- Upload Section -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-upload mr-2 text-blue-600"></i>
            Upload Images
        </h2>

        <!-- Single Upload Form -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Single Image Upload</h3>
            <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Choose Image
                    </label>
                    <div class="flex items-center space-x-4">
                        <input 
                            type="file" 
                            name="image" 
                            accept="image/*" 
                            required
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer cursor-pointer"
                        >
                    </div>
                </div>

                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="keep_local_copy" 
                        id="keep_local_single" 
                        value="1"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <label for="keep_local_single" class="ml-2 block text-sm text-gray-700">
                        Keep local copy (after uploading to Cloudinary)
                    </label>
                </div>

                <div>
                    <button 
                        type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition"
                    >
                        <i class="fas fa-cloud-upload-alt mr-2"></i>
                        Upload to Cloudinary
                    </button>
                </div>
            </form>
        </div>

        <hr class="my-6">

        <!-- Multiple Upload Form -->
        {{-- <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Multiple Images Upload</h3>
            <form action="{{ route('images.store.multiple') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Choose Multiple Images
                    </label>
                    <input 
                        type="file" 
                        name="images[]" 
                        accept="image/*" 
                        multiple 
                        required
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 file:cursor-pointer cursor-pointer"
                    >
                </div>

                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="keep_local_copy" 
                        id="keep_local_multiple" 
                        value="1"
                        class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                    >
                    <label for="keep_local_multiple" class="ml-2 block text-sm text-gray-700">
                        Keep local copies (after uploading to Cloudinary)
                    </label>
                </div>

                <div>
                    <button 
                        type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition"
                    >
                        <i class="fas fa-cloud-upload-alt mr-2"></i>
                        Upload Multiple to Cloudinary
                    </button>
                </div>
            </form>
        </div> --}}

        <!-- Upload Info -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                <div class="text-sm text-blue-800">
                    <p class="font-semibold mb-1">Upload Process:</p>
                    <ol class="list-decimal list-inside space-y-1">
                        <li>Image is saved locally in <code class="bg-blue-100 px-1 rounded">storage/app/public/uploads</code></li>
                        <li>Image is uploaded to Cloudinary</li>
                        <li>Cloudinary URL is saved to database</li>
                        <li>Local copy is deleted (unless you check "Keep local copy")</li>
                    </ol>
                    <p class="mt-2">Maximum file size: <strong>10MB</strong> | Supported formats: JPEG, PNG, JPG, GIF, WebP</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    {{-- <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-images mr-2 text-purple-600"></i>
                Image Gallery
                <span class="ml-3 text-sm font-normal text-gray-500">({{ $images->total() }} total)</span>
            </h2>
        </div>

        @if($images->count() > 0)
            <!-- Grid Layout -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($images as $image)
                    <div class="group relative bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-xl transition duration-300">
                        <!-- Image -->
                        <a href="{{ route('images.show', $image) }}" class="block aspect-square overflow-hidden bg-gray-100">
                            <img 
                                src="{{ $image->cloudinary_url }}" 
                                alt="{{ $image->original_name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                                loading="lazy"
                            >
                        </a>

                        <!-- Info Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition duration-300">
                            <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                                <p class="text-sm font-medium truncate">{{ $image->original_name }}</p>
                                <p class="text-xs text-gray-300 mt-1">
                                    {{ number_format($image->file_size / 1024, 2) }} KB
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="p-3 bg-gray-50 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <a 
                                    href="{{ route('images.show', $image) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800 font-medium"
                                >
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                                
                                <form action="{{ route('images.destroy', $image) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?')">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit"
                                        class="text-xs text-red-600 hover:text-red-800 font-medium"
                                    >
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $images->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No images yet</h3>
                <p class="text-gray-500">Upload your first image to get started!</p>
            </div>
        @endif
    </div> --}}
</div>
@endsection