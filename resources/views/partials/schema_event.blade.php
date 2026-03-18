{{-- ============================================================
     resources/views/partials/schema_event.blade.php
     Подключать в events/show.blade.php перед @endsection
     ============================================================ --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "{{ $event->seo_title ?: $event->title }}",
  "description": "{{ $event->seo_description ?: Str::limit(strip_tags($event->description), 160) }}",
  "startDate": "{{ $event->starts_at->toIso8601String() }}",
  @if($event->ends_at)
  "endDate": "{{ $event->ends_at->toIso8601String() }}",
  @endif
  "location": {
    "@type": "Place",
    "name": "{{ $event->location }}",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Барыш",
      "addressRegion": "Ульяновская область",
      "addressCountry": "RU"
    }
  },
  @if($event->cover_image)
  "image": "{{ asset('storage/'.$event->cover_image) }}",
  @endif
  "organizer": {
    "@type": "Organization",
    "name": "Барыш Online",
    "url": "{{ url('/') }}"
  },
  @if(!$event->is_free)
  "offers": {
    "@type": "Offer",
    "price": "{{ $event->price }}",
    "priceCurrency": "RUB",
    "availability": "https://schema.org/InStock"
  },
  @endif
  "url": "{{ url()->current() }}"
}
</script>