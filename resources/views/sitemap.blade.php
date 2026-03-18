<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

  {{-- Главная --}}
  <url>
    <loc>{{ url('/') }}</loc>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>

  {{-- Разделы сайта --}}
  @foreach(\App\Models\Section::where('is_active', true)->orderBy('sort_order')->get() as $section)
  <url>
    <loc>{{ url($section->url) }}</loc>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  @endforeach

  {{-- Категории новостей --}}
  @foreach(\App\Models\Category::ofType('news')->get() as $cat)
  <url>
    <loc>{{ url('/news/'.$cat->slug) }}</loc>
    <changefreq>daily</changefreq>
    <priority>0.7</priority>
  </url>
  @endforeach

  {{-- Категории объявлений --}}
  @foreach(\App\Models\Category::ofType('ads')->get() as $cat)
  <url>
    <loc>{{ url('/ads/'.$cat->slug) }}</loc>
    <changefreq>hourly</changefreq>
    <priority>0.6</priority>
  </url>
  @endforeach

  {{-- Категории мест --}}
  @foreach(\App\Models\Category::ofType('places')->get() as $cat)
  <url>
    <loc>{{ url('/places/'.$cat->slug) }}</loc>
    <changefreq>weekly</changefreq>
    <priority>0.6</priority>
  </url>
  @endforeach

  {{-- Категории услуг --}}
  @foreach(\App\Models\Category::ofType('services')->get() as $cat)
  <url>
    <loc>{{ url('/services/'.$cat->slug) }}</loc>
    <changefreq>weekly</changefreq>
    <priority>0.6</priority>
  </url>
  @endforeach

  {{-- Новости --}}
  @foreach($posts as $post)
  <url>
    <loc>{{ url('/news/' . ($post->category?->slug ?? 'news') . '/' . $post->slug) }}</loc>
    <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
  @endforeach

  {{-- Места --}}
  @foreach($places as $place)
  <url>
    <loc>{{ url('/places/' . $place->slug) }}</loc>
    <lastmod>{{ $place->updated_at->toAtomString() }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
  @endforeach

  {{-- Услуги --}}
  @foreach($services as $service)
  <url>
    <loc>{{ url('/services/' . $service->slug) }}</loc>
    <lastmod>{{ $service->updated_at->toAtomString() }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  @endforeach

  {{-- События --}}
  @foreach($events as $event)
  <url>
    <loc>{{ url('/events/' . $event->slug) }}</loc>
    <lastmod>{{ $event->updated_at->toAtomString() }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>
  @endforeach

</urlset>