{{-- ============================================================
     resources/views/partials/breadcrumbs.blade.php
     Универсальные хлебные крошки
     Использование: @include('partials.breadcrumbs', ['items' => [...]])

     Пример вызова:
     @include('partials.breadcrumbs', ['items' => [
       ['title' => 'Новости', 'url' => '/news'],
       ['title' => $post->category?->name, 'url' => '/news/'.$post->category?->slug],
       ['title' => $post->title],
     ]])
     ============================================================ --}}

@if(isset($items) && count($items) > 1)
<nav style="padding: 12px 64px; background: var(--paper); border-bottom: 1px solid var(--border);" aria-label="Хлебные крошки">
  <ol style="display:flex; align-items:center; gap:6px; list-style:none; flex-wrap:wrap; font-size:0.78rem; color:var(--muted);">
    <li>
      <a href="/" style="color:var(--muted); text-decoration:none; transition:color 0.2s;"
         onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted)'">
        Главная
      </a>
    </li>
    @foreach($items as $item)
      <li style="display:flex; align-items:center; gap:6px;">
        <span style="opacity:0.4;">›</span>
        @if(isset($item['url']) && !$loop->last)
          <a href="{{ $item['url'] }}" style="color:var(--muted); text-decoration:none; transition:color 0.2s;"
             onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted)'">
            {{ $item['title'] }}
          </a>
        @else
          <span style="color:var(--ink); font-weight:500;">{{ Str::limit($item['title'], 50) }}</span>
        @endif
      </li>
    @endforeach
  </ol>
</nav>

{{-- Schema.org для хлебных крошек --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Главная",
      "item": "{{ url('/') }}"
    }
    @foreach($items as $i => $item)
    ,{
      "@type": "ListItem",
      "position": {{ $i + 2 }},
      "name": "{{ $item['title'] }}"
      @if(isset($item['url']))
      ,"item": "{{ url($item['url']) }}"
      @endif
    }
    @endforeach
  ]
}
</script>
@endif
