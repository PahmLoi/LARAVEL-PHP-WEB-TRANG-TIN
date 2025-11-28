{{-- Thêm dòng này để dùng hàm rút gọn văn bản (Str::limit) --}}
@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    {{-- 
      PHẦN NÀY LÀ SLOT HEADER CỦA DASHBOARD
      Chúng ta có thể giữ nguyên tiêu đề "Dashboard" 
      Hoặc bạn có thể đổi thành "Trang chủ"
    --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Trang Chủ') }}
        </h2>
    </x-slot>

    {{-- Chúng ta chèn thanh nav (copy từ home.blade.php) vào đây --}}
    <nav class="w-full bg-white dark:bg-gray-700 shadow-md z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-12">
                <div class="flex space-x-6">
                    @if(isset($categories) && $categories->count() > 0)
                        @foreach($categories as $category)
                            <a href="#" class="font-semibold text-gray-700 dark:text-gray-200 hover:text-indigo-500 dark:hover:text-indigo-400 transition-colors uppercase text-sm">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @endif
                </div>

                <div>
                    <form action="{{ route('search') }}" method="GET">
                        <input 
                            type="text" 
                            name="query" 
                            placeholder="Tìm kiếm..." 
                            class="rounded-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white py-1 px-3 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            required
                        >
                    </form>
                </div>
            </div>
        </div>
    </nav>
    {{-- 
      Đây là nội dung chính (giống hệt home.blade.php)
      Chúng ta giữ padding 'py-12' chuẩn của Dashboard 
    --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(isset($articles) && $articles->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <main class="lg:col-span-2">

                        @php $heroArticle = $articles->first(); @endphp

                        <article class="mb-8 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-xl overflow-hidden group">
                            <a href="{{ route('articles.show', $heroArticle->slug) }}">
                                <img src="{{ $heroArticle->featured_image_url ?? 'https://via.placeholder.com/800x450?text=Hero+Post' }}" 
                                     alt="{{ $heroArticle->title }}" 
                                     class="w-full h-auto object-cover rounded-lg mb-4 transition-transform duration-300 ease-in-out group-hover:scale-105">

                                @if($heroArticle->categories->isNotEmpty())
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-indigo-900 dark:text-indigo-300 mb-2">
                                        {{ $heroArticle->categories->first()->name }}
                                    </span>
                                @endif

                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white transition-colors duration-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                                    {{ $heroArticle->title }}
                                </h1>
                                <p class="text-lg text-gray-600 dark:text-gray-400 mt-2">
                                    {{ $heroArticle->excerpt }}
                                </p>
                                @if($heroArticle->author)
                                <p class="text-sm text-gray-500 mt-3">
                                    <span class="font-medium">{{ $heroArticle->author->full_name }}</span> - {{ $heroArticle->published_at->format('d/m/Y') }}
                                </p>
                                @endif
                            </a>
                        </article>

                        <hr class="border-gray-300 dark:border-gray-700 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
                            Mới nhất
                        </h2>

                        @php $otherArticles = $articles->skip(1); @endphp

                        @if($otherArticles->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach ($otherArticles as $article)
                                    <article class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden group">
                                        <a href="{{ route('articles.show', $article->slug) }}">
                                            <div>
                                                <img src="{{ $article->featured_image_url ?? 'https://via.placeholder.com/400x300?text=Tin+Tuc' }}" 
                                                     alt="{{ $article->title }}" 
                                                     class="w-full h-48 object-cover transition-transform duration-300 ease-in-out group-hover:scale-105">
                                            </div>
                                            <div class="p-5">
                                                @if($article->categories->isNotEmpty())
                                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-indigo-900 dark:text-indigo-300 mb-2">
                                                        {{ $article->categories->first()->name }}
                                                    </span>
                                                @endif
                                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white transition-colors duration-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                                                    {{ $article->title }}
                                                </h3>
                                                <p class="text-gray-600 dark:text-gray-400 mt-2 text-sm">
                                                    {{ Str::limit($article->excerpt, 100) }}
                                                </p>
                                            </div>
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600 dark:text-gray-400">Không có bài viết nào khác.</p>
                        @endif

                        <div class="mt-12">
                            {{ $articles->links() }}
                        </div>
                    </main>

                    <aside class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-28">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-indigo-500 pb-2">
                                Chuyên Mục
                            </h3>
                            <ul class="space-y-3">
                                @if(isset($categories) && $categories->count() > 0)
                                    @foreach($categories as $category)
                                        <li>
                                            <a href="#" class="flex justify-between items-center text-gray-700 dark:text-gray-300 font-medium hover:text-indigo-600 dark:hover:text-indigo-400">
                                                <span>{{ $category->name }}</span>
                                                <span class="text-xs bg-gray-200 dark:bg-gray-700 px-2 py-0.5 rounded-full">{{ $category->articles_count }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mt-8 sticky top-64">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-indigo-500 pb-2">
                                Đọc Nhiều
                            </h3>
                            <ul class="space-y-4">
                                @foreach($articles->take(3) as $key => $article)
                                <li>
                                    <a href="{{ route('articles.show', $article->slug) }}" class="flex items-center group">
                                        <div class="text-3xl font-bold text-gray-300 dark:text-gray-600 mr-4">0{{ $key + 1 }}</div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 dark:text-gray-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                                                {{ $article->title }}
                                            </h4>
                                            <p class="text-sm text-gray-500">{{ $article->published_at->format('d/m/Y') }}</p>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </aside>

                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        Chào mừng bạn! Hiện tại chưa có bài viết nào.
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>