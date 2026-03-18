{{-- ============================================================
     resources/views/partials/schema_ad.blade.php
     Подключать в ads/show.blade.php перед @endsection
     ============================================================ --}}

@php
  // Определяем тип схемы в зависимости от типа объявления
  $schemaType = match($ad->ad_type) {
    'sell'    => 'Product',
    'buy'     => 'WantedAction',
    'rent'    => 'Product',
    'service' => 'Service',
    'give'    => 'Product',
    default   => 'Product',
  };

  // Доступность товара
  $availability = match($ad->ad_type) {
    'sell', 'give', 'rent' => 'https://schema.org/InStock',
    default => 'https://schema.org/PreOrder',
  };
@endphp

@if($ad->ad_type === 'rabota' || $ad->category?->slug === 'rabota')
{{-- Вакансия --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "JobPosting",
  "title": "{{ $ad->title }}",
  "description": "{{ e($ad->description) }}",
  "datePosted": "{{ $ad->created_at->toIso8601String() }}",
  "validThrough": "{{ $ad->expires_at?->toIso8601String() ?? now()->addDays(30)->toIso8601String() }}",
  "hiringOrganization": {
    "@type": "Organization",
    "name": "{{ $ad->contact_name }}"
  },
  "jobLocation": {
    "@type": "Place",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Барыш",
      "addressRegion": "Ульяновская область",
      "addressCountry": "RU"
    }
  }
  @if($ad->price)
  ,"baseSalary": {
    "@type": "MonetaryAmount",
    "currency": "RUB",
    "value": {
      "@type": "QuantitativeValue",
      "minValue": {{ $ad->price }},
      "unitText": "MONTH"
    }
  }
  @endif
}
</script>

@elseif($ad->ad_type === 'service')
{{-- Услуга в объявлении --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "{{ $ad->title }}",
  "description": "{{ e($ad->description) }}",
  "provider": {
    "@type": "Person",
    "name": "{{ $ad->contact_name }}"
    @if($ad->contact_phone)
    ,"telephone": "{{ $ad->contact_phone }}"
    @endif
  },
  "areaServed": {
    "@type": "City",
    "name": "Барыш"
  }
  @if($ad->price)
  ,"offers": {
    "@type": "Offer",
    "price": "{{ $ad->price }}",
    "priceCurrency": "RUB",
    "availability": "https://schema.org/InStock"
  }
  @endif
  @if($ad->images && count($ad->images) > 0)
  ,"image": "{{ asset('storage/'.$ad->images[0]) }}"
  @endif
}
</script>

@else
{{-- Товар / Продажа / Аренда --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "{{ $ad->title }}",
  "description": "{{ e($ad->description) }}",
  "url": "{{ url()->current() }}"
  @if($ad->images && count($ad->images) > 0)
  ,"image": [
    @foreach($ad->images as $i => $img)
      "{{ asset('storage/'.$img) }}"{{ !$loop->last ? ',' : '' }}
    @endforeach
  ]
  @endif
  ,"offers": {
    "@type": "Offer",
    "priceCurrency": "RUB",
    @if($ad->price)
    "price": "{{ $ad->price }}",
    @else
    "price": "0",
    @endif
    "availability": "{{ $availability }}",
    "validThrough": "{{ $ad->expires_at?->toIso8601String() ?? now()->addDays(30)->toIso8601String() }}",
    "seller": {
      "@type": "Person",
      "name": "{{ $ad->contact_name }}"
      @if($ad->contact_phone)
      ,"telephone": "{{ $ad->contact_phone }}"
      @endif
    }
  },
  "brand": {
    "@type": "Brand",
    "name": "Барыш Online"
  }
}
</script>
@endif
