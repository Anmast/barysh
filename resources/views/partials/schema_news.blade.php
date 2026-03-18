{{-- ============================================================
     resources/views/partials/schema_news.blade.php
     Подключать в news/show.blade.php перед @endsection
     ============================================================ --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "{{ $post->seo_title ?: $post->title }}",
  "description": "{{ $post->seo_description ?: $post->excerpt }}",
  "datePublished": "{{ $post->published_at?->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->author?->name ?? 'Редакция' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Барыш Online",
    "url": "{{ url('/') }}"
  },
  @if($post->cover_image)
  "image": {
    "@type": "ImageObject",
    "url": "{{ asset('storage/'.$post->cover_image) }}"
  },
  @endif
  "url": "{{ url()->current() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  }
}
</script>
