@extends('frontend.store.theme_layout')

@php
$flashDeals = collect($deals ?? []);
$flashMeta = [
	'entity_name' => (string) ($entity_name ?? ''),
	'ends_at' => (string) ($ends_at ?? ''),
];
$flashProductsSeed = $flashDeals->mapWithKeys(function ($deal) {
	$id = (int) ($deal['id'] ?? 0);

	return [
		$id => [
			'name' => (string) ($deal['name'] ?? ''),
			'brand' => (string) ($deal['brand'] ?? ''),
			'price' => (float) ($deal['price'] ?? 0),
			'old' => isset($deal['old_price']) && $deal['old_price'] !== null ? (float) $deal['old_price'] : null,
			'img' => (string) ($deal['image_url'] ?? ''),
			'variation_id' => (int) ($deal['variation_id'] ?? $id),
		],
	];
})->all();
@endphp

@section('content')
<script>
window.__SSR_FLASH_DEALS__ = @json($flashDeals->values());
window.__SSR_FLASH_META__ = @json($flashMeta);
window.__SSR_FLASH_PRODUCTS__ = @json($flashProductsSeed);
</script>

<section class="flash-section section flash-deals-page">
	<div class="container">
		<div class="flash-head">
			<div class="flash-title">
				<span class="flash-icon">⚡</span>
				<div class="flash-title-text">
					<span>كل العروض السريعة</span>
					@if (! empty($entity_name))
					<span class="flash-entity">{{ $entity_name }}</span>
					@endif
				</div>
			</div>
			<a href="{{ route('welcome') }}" class="flash-view-all">← الرئيسية</a>
		</div>
		<div class="flash-grid flash-grid--page" id="dynamic-flash-grid" data-flash-layout="page"></div>
	</div>
</section>
@endsection
