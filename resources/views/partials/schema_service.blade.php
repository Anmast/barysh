{{-- ============================================================
     resources/views/partials/schema_service.blade.php
     Подключать в services/show.blade.php перед @endsection
     ============================================================ --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "{{ $service->seo_title ?: $service->title }}",
  "description": "{{ $service->seo_description ?: Str::limit(strip_tags($service->description), 160) }}",
  "url": "{{ url()->current() }}",
  "provider": {
    "@type": "LocalBusiness",
    "name": "{{ $service->contact_name }}",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Барыш",
      "addressRegion": "Ульяновская область",
      "addressCountry": "RU"
    }
    @if($service->contact_phone)
    ,"telephone": "{{ $service->contact_phone }}"
    @endif
    @if($service->contact_email)
    ,"email": "{{ $service->contact_email }}"
    @endif
    @if($service->website)
    ,"url": "{{ $service->website }}"
    @endif
  },
  "areaServed": {
    "@type": "City",
    "name": "Барыш",
    "containedInPlace": {
      "@type": "AdministrativeArea",
      "name": "Ульяновская область"
    }
  }
  @if($service->category)
  ,"serviceType": "{{ $service->category->name }}"
  @endif
  @if($service->images && count($service->images) > 0)
  ,"image": "{{ asset('storage/'.$service->images[0]) }}"
  @endif
}
</script>
