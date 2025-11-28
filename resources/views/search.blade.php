@php use Illuminate\Support\Str; @endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kết quả tìm kiếm cho: {{ $query }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
        
        {{-- 
          LƯU Ý: Trang tìm kiếm này chưa có thanh header và nav.
          Chúng ta có thể copy/paste chúng từ home.blade.php 
          hoặc (tốt hơn) là tạo một file layout chung.
          Để đơn giản, tôi sẽ chỉ hiển thị kết quả.
        --}}
        <header class="w-full bg-white dark:bg-gray-800 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-bold text-lg text-gray-800 dark:text-white">
                            TRANG TIN TỨC
                        </a>
                    </div>
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300 underline">
                            Quay về Trang chủ
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">
                Kết quả tìm kiếm cho: <span class="text-indigo-600 dark:text-indigo-400">"{{ $query }}"</span>
            </h1>

            @if(isset($articles) && $articles->count() > 0)
                <div class="space-y-8">
                    @foreach ($articles as $article)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden group">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                <div class="flex flex-col md:flex-row">
                                    <div class="md:w-1/3">
                                        <img src="{{ $article->featured_image_url ?? 'https://via.placeholder.com/400x300?text=Tin+Tuc' }}" 
                                             alt="{{ $article->title }}" 
                                             class="w-full h-48 md:h-full object-cover">
                                    </div>
                                    <div class="p-6 md:w-2/3">
                                        <h3 class="text-2xl font-semibold text-gray-900 dark:text-white transition-colors duration-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                                            {{ $article->title }}
                                        </h3>
                                        <p class="text-gray-600 dark:text-gray-400 mt-2 text-sm">
                                            {{ Str::limit($article->excerpt, 150) }}
                                        </p>
                                        @if($article->author)
                                        <p class="text-sm text-gray-500 mt-4">
                                            Tác giả: {{ $article->author->full_name }}
                                        </p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{-- Thêm ?query={{$query}} để giữ từ khóa khi chuyển trang --}}
                    {{ $articles->appends(['query' => $query])->links() }}
                </div>

            @else
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Không tìm thấy bài viết nào phù hợp với từ khóa của bạn.
                </p>
            @endif
        </div>
        
    </body>
</html>