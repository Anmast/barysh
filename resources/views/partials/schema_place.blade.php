{{-- ============================================================
     resources/views/partials/schema_place.blade.php
     Подключать в places/show.blade.php перед @endsection
     ============================================================ --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "{{ $place->name }}",
  "description": "{{ $place->seo_description ?: $place->description }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ $place->address }}",
    "addressLocality": "Барыш",
    "addressRegion": "Ульяновская область",
    "addressCountry": "RU"
  },
  @if($place->phone)
  "telephone": "{{ $place->phone }}",
  @endif
  @if($place->website)
  "url": "{{ $place->website }}",
  @endif
  @if($place->lat && $place->lng)
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": {{ $place->lat }},
    "longitude": {{ $place->lng }}
  },
  @endif
  @if($place->cover_image)
  "image": "{{ asset('storage/'.$place->cover_image) }}",
  @endif
  "url": "{{ url()->current() }}"
}
</script>
