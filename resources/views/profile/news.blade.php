@extends('layouts.app')
@section('title', 'Предложенные новости')
@section('content')

<div style="padding-top:72px;">

  <section style="padding:32px 64px 0; background:var(--ink); color:var(--paper);">
    <div style="display:flex; align-items:center; gap:16px;">
      <a href="/profile" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.82rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">← Профиль</a>
      <h1 style="font-family:'Unbounded',sans-serif; font-size:1.1rem; font-weight:700;">Предложенные новости</h1>
    </div>

    <div style="display:flex; gap:0; overflow-x:auto; margin-top:20px; border-top:1px solid rgba(255,255,255,0.08);">
      @foreach(['all'=>'Все','pending'=>'На рассмотрении','approved'=>'Опубликованы','rejected'=>'Отклонены'] as $key => $label)
        <a href="?filter={{ $key }}" style="display:inline-flex; align-items:center; gap:6px; padding:14px 18px; font-size:0.73rem; font-weight:500; letter-spacing:0.05em; text-transform:uppercase; text-decoration:none; white-space:nowrap; border-bottom:2px solid {{ $filter===$key ? 'var(--accent)' : 'transparent' }}; color:{{ $filter===$key ? '#fff' : 'rgba(255,255,255,0.45)' }};">
          {{ $label }}
          @if(($counts[$key] ?? 0) > 0)
            <span style="background:rgba(255,255,255,0.15); padding:1px 7px; border-radius:10px; font-size:0.65rem;">{{ $counts[$key] }}</span>
          @endif
        </a>
      @endforeach
    </div>
  </section>

  <section style="padding:40px 64px; max-width:1000px; margin:0 auto;">

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
      <div style="font-size:0.82rem; color:var(--muted);">Найдено: {{ $submissions->total() }}</div>
      <a href="/news/submit" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.8rem; font-weight:500;"
        onmouseover="this.style.background='#b8511e'" onmouseout="this.style.background='var(--accent)'">
        + Предложить новость
      </a>
    </div>

    @forelse($submissions as $item)
      @php
        $statusMap = ['pending'=>['На рассмотрении','#fff3cd','#856404'],'approved'=>['Опубликовано','#d4edda','#155724'],'rejected'=>['Отклонено','#f8d7da','#721c24']];
        [$slabel,$sbg,$scolor] = $statusMap[$item->status] ?? [$item->status,'#e2e3e5','#383d41'];
      @endphp
      <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:20px 24px; margin-bottom:12px;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px; flex-wrap:wrap;">
          <div style="flex:1; min-width:0;">
            <div style="font-weight:500; font-size:0.95rem; margin-bottom:4px;">{{ $item->title }}</div>
            <div style="font-size:0.75rem; color:var(--muted);">
              {{ $item->category?->icon }} {{ $item->category?->name ?? 'Без категории' }}
              · {{ $item->created_at->format('d.m.Y') }}
            </div>
          </div>
          <span style="font-size:0.7rem; font-weight:600; padding:3px 10px; border-radius:10px; background:{{ $sbg }}; color:{{ $scolor }}; flex-shrink:0;">{{ $slabel }}</span>
        </div>

        @if($item->status === 'pending')
          <div style="margin-top:10px; padding:10px 14px; background:#fff8e1; border-radius:5px; font-size:0.78rem; color:#856404;">
            ⏳ Редактор рассматривает вашу новость
          </div>
        @endif

        @if($item->status === 'approved' && $item->publishedPost)
          <div style="margin-top:10px;">
            <a href="/news/{{ $item->publishedPost->category?->slug }}/{{ $item->publishedPost->slug }}"
              style="font-size:0.78rem; color:var(--accent); text-decoration:none;">
              → Читать опубликованную новость
            </a>
          </div>
        @endif

        @if($item->reject_reason)
          <div style="margin-top:10px; padding:10px 14px; background:#f8d7da; border-radius:5px; font-size:0.78rem; color:#721c24;">
            {{ $item->reject_reason }}
          </div>
        @endif
      </div>
    @empty
      <div style="padding:64px; text-align:center; background:var(--card); border:1px solid var(--border); border-radius:8px; color:var(--muted);">
        <div style="font-size:2.5rem; margin-bottom:12px;">💡</div>
        <p style="font-family:'Unbounded',sans-serif; font-size:0.85rem; font-weight:700; margin-bottom:8px;">Вы ещё не предлагали новости</p>
        <p style="font-size:0.82rem; margin-bottom:20px; max-width:320px; margin-left:auto; margin-right:auto;">Знаете что-то интересное о Барыше? Расскажите — редактор рассмотрит и опубликует.</p>
        <a href="/news/submit" style="display:inline-flex; align-items:center; gap:6px; padding:10px 20px; background:var(--accent); color:#fff; border-radius:6px; text-decoration:none; font-size:0.82rem;">+ Предложить новость</a>
      </div>
    @endforelse

    @if($submissions->hasPages())
      <div style="margin-top:24px;">{{ $submissions->links() }}</div>
    @endif

  </section>
</div>
@endsection
