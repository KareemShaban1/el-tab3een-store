<!DOCTYPE html>
<html lang="ar" dir="rtl">
@include('frontend.store.layout.head')

<body>
	@if (session()->pull('clear_store_cart'))
	<script>
	window.__clearStoreCartPending = true;
	</script>
	@endif
	<!-- ===================== ANNOUNCEMENT BAR ===================== -->
	@php
	$appearance = $storeAppearance ?? \App\StorefrontSetting::defaultContent();
	$supportPhone = $appearance['support_phone'] ?? config('storefront.support_phone', '19900');
	$supportEmail = $appearance['support_email'] ?? config('storefront.support_email', 'info@eltab3een.com');
	$announceEnabled = (bool) ($appearance['announce_enabled'] ?? true);
	$announceText = trim((string) ($appearance['announce_text'] ?? ''));
	$announceLinkText = trim((string) ($appearance['announce_link_text'] ?? ''));
	$announceLinkUrl = $appearance['announce_link_url'] ?? route('store.products.index');
	$socialLinks = [
	'facebook' => ['label' => 'f', 'url' => data_get($appearance, 'social.facebook')],
	'linkedin' => ['label' => 'in', 'url' => data_get($appearance, 'social.linkedin')],
	'x' => ['label' => 'X', 'url' => data_get($appearance, 'social.x')],
	'youtube' => ['label' => '▶', 'url' => data_get($appearance, 'social.youtube')],
	'whatsapp' => ['label' => 'w', 'url' => data_get($appearance, 'social.whatsapp')],
	];
	@endphp
	<div class="announce">
		<div class="container">
			@if ($announceEnabled && $announceText !== '')
			<span>
				{{ $announceText }}
				@if ($announceLinkText !== '')
				<a href="{{ $announceLinkUrl }}">{{ $announceLinkText }}</a>
				@endif
			</span>
			@else
			<span></span>
			@endif
			<div class="announce-links">
				@foreach ($storeHeaderPages ?? [] as $headerPage)
				<a href="{{ $headerPage->url }}">{{ $headerPage->title }}</a>
				@endforeach
				<a href="{{ route('store.account.profile') }}">حسابي</a>
				@if (Route::has('repair-status'))
				<a
					href="{{ route('repair-status') }}">{{ __('storefront.repair_status.track_repair') }}</a>
				@endif
				@if ($supportPhone !== '')
				<a href="tel:{{ preg_replace('/\s+/', '', $supportPhone) }}"
					style="color:var(--accent);font-weight:700;">📞
					{{ $supportPhone }}</a>
				@endif
			</div>
		</div>
	</div>

	<!-- ===================== HEADER ===================== -->
	<header class="site-header">
		<div class="container">
			<div class="header-inner">

				<!-- Mobile menu trigger -->
				<button class="mob-menu-toggle h-action" style="display:none;padding:8px;"
					aria-label="القائمة">
					<svg fill="none" stroke="currentColor" stroke-width="2.2"
						viewBox="0 0 24 24">
						<path d="M3 12h18M3 6h18M3 18h18" />
					</svg>
				</button>

				<!-- Logo -->
				<a href="{{ route('welcome') }}" class="logo">
					<img src="{{ asset('img/logo.png') }}" alt="logo" class="logo-img" width="110" height="80">
					<!-- <div>
						<div class="logo-name">
							{{ $appearance['brand_name'] ?? 'التابعين' }}
							@if (! empty($appearance['brand_name_highlight']))
							<span>{{ $appearance['brand_name_highlight'] }}</span>
							@endif
						</div>
						@if (! empty($appearance['brand_name_en']))
						<div class="logo-sub">{{ $appearance['brand_name_en'] }}
						</div>
						@endif
					</div> -->
				</a>

				<!-- Search -->
				<script>
				window.__storeSearchSuggestUrl = @json($storeSearchSuggestUrl ?? '');
				</script>
				@unless(request()->routeIs('store.search'))
				<form class="header-search" id="store-header-search-form" method="GET"
					action="{{ route('store.products.index') }}">
					<!-- <select name="category_id" class="search-cat" aria-label="تصفية حسب القسم">
						<option value="">كل الأقسام</option>
						@foreach ($storeHeaderFeaturedCategories ?? [] as $cat)
							<option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
								{{ $cat->name }}
							</option>
						@endforeach
					</select> -->
					<div class="header-search-field">
						<input type="search" name="q" id="store-search-q"
							class="search-input" value="{{ request('q') }}"
							placeholder="ابحث عن منتج، ماركة أو فئة..."
							autocomplete="off" autocapitalize="off"
							spellcheck="false" aria-autocomplete="list"
							aria-controls="store-search-suggestions"
							aria-expanded="false">
						<div id="store-search-suggestions"
							class="store-search-suggestions" role="listbox"
							hidden></div>
					</div>
					<button type="submit" class="search-btn" aria-label="بحث">
						<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<circle cx="11" cy="11" r="8" />
							<path d="m21 21-4.35-4.35" />
						</svg>
					</button>
				</form>
				@endunless

				<!-- Actions -->
				<div class="header-actions">
					@auth('customer')
					<div class="account-dropdown">
						<button type="button" class="h-action account-toggle"
							aria-haspopup="true" aria-expanded="false">
							<svg fill="none" stroke="currentColor"
								stroke-width="1.9" viewBox="0 0 24 24">
								<path
									d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
								<circle cx="12" cy="7" r="4" />
							</svg>
							<span>{{ auth('customer')->user()->name }}</span>
						</button>
						<div class="account-menu" role="menu">
							<a href="{{ route('store.account.profile') }}">الملف
								الشخصي</a>
							<a
								href="{{ route('store.account.orders') }}">طلباتي</a>
							<form method="POST"
								action="{{ route('store.auth.logout') }}">
								@csrf
								<button type="submit">تسجيل
									خروج</button>
							</form>
						</div>
					</div>
					@else
					<a href="{{ route('store.auth.login.form', ['redirect' => url()->full()]) }}"
						class="h-action">
						<svg fill="none" stroke="currentColor" stroke-width="1.9"
							viewBox="0 0 24 24">
							<path
								d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
							<circle cx="12" cy="7" r="4" />
						</svg>
						<span>تسجيل دخول</span>
					</a>
					@endauth
					<!-- <button class="h-action" style="position:relative;">
						<svg fill="none" stroke="currentColor" stroke-width="1.9"
							viewBox="0 0 24 24">
							<path
								d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
						</svg>
						<span>المفضلة</span>
						<span class="h-badge wishlist-badge">3</span>
					</button> -->
					<button class="h-action" id="cart-open-btn"
						style="position:relative;">
						<svg fill="none" stroke="currentColor" stroke-width="1.9"
							viewBox="0 0 24 24">
							<path
								d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
							<line x1="3" y1="6" x2="21" y2="6" />
							<path d="M16 10a4 4 0 0 1-8 0" />
						</svg>
						<span>السلة</span>
						<span class="h-badge cart-badge">2</span>
					</button>
				</div>

			</div>
		</div>

		<!-- Main Nav -->
		<nav class="main-nav">
			<div class="container">
				<div class="nav-inner">

					<!-- Mega Menu Wrapper -->
					<div class="mega-wrap">
						<button class="nav-cats-btn" id="mega-toggle">
							<svg fill="none" stroke="currentColor"
								viewBox="0 0 24 24">
								<line x1="3" y1="12" x2="21" y2="12" />
								<line x1="3" y1="6" x2="21" y2="6" />
								<line x1="3" y1="18" x2="21" y2="18" />
							</svg>
							كل الأقسام
						</button>
						<div class="mega-menu" id="mega-menu">
							<div class="mega-sidebar" id="mega-sidebar">
								<div class="mega-sitem mega-sitem--loading"
									style="cursor:default;pointer-events:none;color:var(--muted);">
									جاري تحميل الأقسام…
								</div>
							</div>
							<div class="mega-content">
								<p class="mega-content-title"
									id="mega-content-title">
									المنتجات</p>
								<div class="mega-grid"
									id="mega-products-grid"></div>
								<a href="{{ route('store.products.index') }}"
									class="mega-view-all"
									id="mega-view-all"
									style="display:none;">عرض الكل
									في القسم ←</a>
							</div>
						</div>
					</div>

					<!-- Nav Links -->
					<!-- <div class="nav-links">
						<a href="#" class="nav-link active">🏠 الرئيسية</a>
						<a href="#" class="nav-link">🛒 المتجر</a>
						<a href="#" class="nav-link">📱 هواتف</a>
						<a href="#" class="nav-link">💻 لابتوب</a>
						<a href="#" class="nav-link">🎮 جيمنج</a>
						<a href="#" class="nav-link">🔌 إكسسوارات</a>
						<a href="#" class="nav-link nav-link-hot">🔥 العروض</a>
					</div> -->

				</div>
			</div>
		</nav>
	</header>

	<!-- ===================== MOBILE MENU ===================== -->
	<div class="mob-menu" id="mob-menu">
		<div class="mm-head">
			<span style="font-weight:700;font-size:.95rem;">القائمة الرئيسية</span>
			<button class="mm-close" id="mob-menu-close">✕</button>
		</div>
		<a href="{{ route('welcome') }}" class="mm-item">🏠 الرئيسية <span>›</span></a>
		<div id="mob-menu-categories">
			<div class="mm-item" style="pointer-events:none;color:var(--muted);">جاري تحميل الأقسام…
			</div>
		</div>
		<!-- <a href="{{ route('store.products.index') }}" class="mm-item">📦 كل المنتجات <span>›</span></a> -->
		<a href="{{ route('store.flash_deals.index') }}" class="mm-item"
			style="color:var(--accent);font-weight:700;">⚡ العروض السريعة
			<span>›</span></a>
	</div>

	<main class="page-wrap">
		<div class="container">
			@include('frontend.store.partials.flash_status')
		</div>

		@yield('content')
	</main>


	<!-- ===================== FOOTER ===================== -->
	<footer class="site-footer">
		<div class="container">
			<div class="footer-grid">
				<div>
					<div class="f-logo">
						<div class="logo-icon"
							style="width:40px;height:40px;font-size:1.1rem;">⚡
						</div>
						<div>
							<div class="logo-name" style="color:#fff;">
								{{ $appearance['brand_name'] ?? 'التابعين' }}
								@if (!
								empty($appearance['brand_name_highlight']))
								<span>{{ $appearance['brand_name_highlight'] }}</span>
								@endif
							</div>
							@if (! empty($appearance['brand_name_en']))
							<div class="logo-sub">
								{{ $appearance['brand_name_en'] }}</div>
							@endif
						</div>
					</div>
					@if (! empty($appearance['footer_desc']))
					<p class="f-desc">{{ $appearance['footer_desc'] }}</p>
					@endif
					@php
					$visibleSocial = collect($socialLinks)->filter(fn ($item) =>
					filled($item['url'] ?? null));
					@endphp
					@if ($visibleSocial->isNotEmpty())
					<div class="f-social">
						@foreach ($visibleSocial as $social)
						<a href="{{ $social['url'] }}" class="soc-btn"
							target="_blank"
							rel="noopener noreferrer">{{ $social['label'] }}</a>
						@endforeach
					</div>
					@endif
				</div>
				<div>
					<div class="f-col-title">روابط سريعة</div>
					<div class="f-links">
						<a href="{{ route('welcome') }}" class="f-link">الصفحة
							الرئيسية</a>
						<a href="{{ route('store.products.index') }}"
							class="f-link">المتجر</a>
						@foreach(($storeFooterPages[\App\StorePage::FOOTER_GROUP_QUICK_LINKS]
						?? collect()) as $footerPage)
						<a href="{{ $footerPage->url }}"
							class="f-link">{{ $footerPage->title }}</a>
						@endforeach
					</div>
				</div>
				<div>
					<div class="f-col-title">خدمة العملاء</div>
					<div class="f-links">
						@auth('customer')
						<a href="{{ route('store.account.profile') }}"
							class="f-link">حسابي</a>
						<a href="{{ route('store.account.orders') }}"
							class="f-link">تتبع طلبي</a>
						@else
						<a href="{{ route('store.auth.login.form', ['redirect' => url()->full()]) }}"
							class="f-link">حسابي</a>
						@endauth
						@foreach(($storeFooterPages[\App\StorePage::FOOTER_GROUP_CUSTOMER_SERVICE]
						?? collect()) as $footerPage)
						<a href="{{ $footerPage->url }}"
							class="f-link">{{ $footerPage->title }}</a>
						@endforeach
					</div>
				</div>
				<div>
					<div class="f-col-title">تواصل معنا</div>
					<div class="f-links">
						@if ($supportPhone !== '')
						<a href="tel:{{ preg_replace('/\s+/', '', $supportPhone) }}"
							class="f-link">📞 {{ $supportPhone }}</a>
						@endif
						@if ($supportEmail !== '')
						<a href="mailto:{{ $supportEmail }}" class="f-link">✉
							{{ $supportEmail }}</a>
						@endif
						@if (! empty($appearance['support_address']))
						<span class="f-link">📍
							{{ $appearance['support_address'] }}</span>
						@endif
						@if (! empty($appearance['support_hours']))
						<span class="f-link">🕐
							{{ $appearance['support_hours'] }}</span>
						@endif
						@if (! empty($appearance['support_badge']))
						<span class="f-link">🛡
							{{ $appearance['support_badge'] }}</span>
						@endif
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="f-copy">{{ $appearance['copyright_text'] ?? '' }}
				</div>
				@if (($storeFooterPages[\App\StorePage::FOOTER_GROUP_LEGAL] ??
				collect())->isNotEmpty())
				<div class="f-legal-links">
					@foreach (($storeFooterPages[\App\StorePage::FOOTER_GROUP_LEGAL] ??
					collect()) as $footerPage)
					<a href="{{ $footerPage->url }}"
						class="f-legal-link">{{ $footerPage->title }}</a>
					@endforeach
				</div>
				@endif
				<!-- <div class="pay-icons">
					<span class="pay-ic">VISA</span>
					<span class="pay-ic">MC</span>
					<span class="pay-ic">فودافون</span>
					<span class="pay-ic">فوري</span>
					<span class="pay-ic">كاش</span>
				</div> -->
			</div>
		</div>
	</footer>

	<!-- ===================== CART DRAWER ===================== -->
	<div class="cart-overlay" id="cart-overlay"></div>
	<div class="cart-drawer" id="cart-drawer">
		<div class="cd-header">
			<div class="cd-title">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
					viewBox="0 0 24 24">
					<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
					<line x1="3" y1="6" x2="21" y2="6" />
				</svg>
				سلة التسوق
			</div>
			<button class="cd-close" id="cart-close">✕</button>
		</div>
		<div class="cd-items" id="cart-items-list"></div>
		<div class="cd-footer">
			<div class="cd-total"><span>الإجمالي:</span><span id="cart-total-val">0 ج.م</span></div>
			<button class="cd-checkout">متابعة الشراء ←</button>
			<button class="cd-continue" id="cart-continue">متابعة التسوق</button>
		</div>
	</div>

	<!-- ===================== QUICK VIEW MODAL ===================== -->
	<div class="modal-overlay" id="modal-overlay">
		<div class="modal-box">
			<div class="modal-head">
				<div class="modal-title">عرض سريع للمنتج</div>
				<button class="modal-close" id="modal-close">✕</button>
			</div>
			<div class="modal-body" id="modal-body">
				<!-- filled by JS -->
			</div>
		</div>
	</div>

	<!-- ===================== MOBILE BOTTOM NAV ===================== -->
	<nav class="mob-nav">
		<div class="mob-nav-inner">
			<a href="{{ route('welcome') }}"
				class="mob-nav-item{{ request()->routeIs('welcome') ? ' active' : '' }}">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
					<polyline points="9 22 9 12 15 12 15 22" />
				</svg>
				الرئيسية
			</a>
			<a href="{{ route('store.search') }}"
				class="mob-nav-item{{ request()->routeIs('store.search') ? ' active' : '' }}">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<circle cx="11" cy="11" r="8" />
					<path d="m21 21-4.35-4.35" />
				</svg>
				بحث
			</a>
			<button class="mob-nav-item" id="mob-cart-btn" style="position:relative;">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
					<line x1="3" y1="6" x2="21" y2="6" />
				</svg>
				السلة
				<span class="h-badge cart-badge" style="top:2px;left:2px;">2</span>
			</button>
			<button class="mob-nav-item">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<path
						d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
				</svg>
				المفضلة
			</button>
			@auth('customer')
			<a class="mob-nav-item" href="{{ route('store.account.orders') }}">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
					<circle cx="12" cy="7" r="4" />
				</svg>
				حسابي
			</a>
			@else
			<a class="mob-nav-item"
				href="{{ route('store.auth.login.form', ['redirect' => url()->full()]) }}">
				<svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
					<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
					<circle cx="12" cy="7" r="4" />
				</svg>
				دخول
			</a>
			@endauth
		</div>
	</nav>

	<!-- Toast Container -->
	<div class="toast-container" id="toast-container"></div>

	@if (! empty($whatsapp['url']))
	<a href="{{ $whatsapp['url'] }}" class="store-whatsapp-fab" target="_blank" rel="noopener noreferrer"
		aria-label="{{ $whatsapp['label'] }}" title="{{ $whatsapp['label'] }}">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
			<path fill="currentColor"
				d="M16.04 3C9.4 3 4 8.37 4 14.96c0 2.11.55 4.16 1.6 5.97L4 29l8.28-2.16a12.1 12.1 0 0 0 3.76.59h.01c6.64 0 12.04-5.37 12.04-11.96C28.09 8.37 22.68 3 16.04 3zm0 21.85h-.01a10.04 10.04 0 0 1-5.12-1.4l-.37-.22-4.91 1.28 1.31-4.78-.24-.39a9.88 9.88 0 0 1-1.52-5.28c0-5.47 4.49-9.92 10.02-9.92 5.53 0 10.02 4.45 10.02 9.92-.01 5.47-4.5 9.91-10.18 9.91zm5.5-7.43c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.14-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.24-.58-.5-.5-.68-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.49s1.08 2.89 1.23 3.09c.15.2 2.12 3.23 5.14 4.53.72.31 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.07-.12-.27-.2-.57-.35z" />
		</svg>
	</a>
	<style>
	.store-whatsapp-fab {
		position: fixed;
		inset-inline-end: 22px;
		bottom: 22px;
		z-index: 9999;
		display: inline-flex;
		align-items: center;
		gap: 10px;
		min-height: 56px;
		padding: 0 18px 0 14px;
		border-radius: 999px;
		background: #25D366;
		color: #fff;
		text-decoration: none;
		box-shadow: 0 10px 28px rgba(37, 211, 102, .38);
		transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
		animation: store-whatsapp-fab-pulse 2s ease-out infinite;
	}

	.store-whatsapp-fab::before,
	.store-whatsapp-fab::after {
		content: '';
		position: absolute;
		inset: 0;
		border-radius: inherit;
		background: #25D366;
		z-index: -1;
		pointer-events: none;
		animation: store-whatsapp-fab-ring 2s ease-out infinite;
	}

	.store-whatsapp-fab::after {
		animation-delay: 1s;
	}

	.store-whatsapp-fab:hover,
	.store-whatsapp-fab:focus-visible {
		background: #1ebe57;
		color: #fff;
		transform: translateY(-2px);
		box-shadow: 0 14px 34px rgba(37, 211, 102, .45);
		outline: none;
		animation: none;
	}

	.store-whatsapp-fab:hover::before,
	.store-whatsapp-fab:hover::after,
	.store-whatsapp-fab:focus-visible::before,
	.store-whatsapp-fab:focus-visible::after {
		animation: none;
		opacity: 0;
	}

	.store-whatsapp-fab svg {
		width: 28px;
		height: 28px;
		flex-shrink: 0;
	}

	@keyframes store-whatsapp-fab-pulse {

		0%,
		100% {
			transform: scale(1);
			box-shadow: 0 10px 28px rgba(37, 211, 102, .38);
		}

		50% {
			transform: scale(1.05);
			box-shadow: 0 12px 32px rgba(37, 211, 102, .55);
		}
	}

	@keyframes store-whatsapp-fab-ring {
		0% {
			transform: scale(1);
			opacity: .55;
		}

		100% {
			transform: scale(1.55);
			opacity: 0;
		}
	}

	@media (prefers-reduced-motion: reduce) {

		.store-whatsapp-fab,
		.store-whatsapp-fab::before,
		.store-whatsapp-fab::after {
			animation: none;
		}
	}

	@media (max-width: 640px) {
		.store-whatsapp-fab {
			inset-inline-end: 16px;
			bottom: 75px;
			width: 56px;
			height: 56px;
			padding: 0;
			justify-content: center;
		}
	}
	</style>
	@endif

	<!-- ===================== JAVASCRIPT ===================== -->
	<script>
	/* ── State ── */
	const CART_STORAGE_KEY = 'store_cart_v1';
	let cart = [];
	let wishlist = new Set([3, 5]);
	const PRODUCTS = {};
	if (typeof window.__SSR_STORE_PRODUCTS__ === 'object' && window.__SSR_STORE_PRODUCTS__) {
		Object.assign(PRODUCTS, window.__SSR_STORE_PRODUCTS__);
	}
	const IS_CUSTOMER_AUTHED = "{{ auth('customer')->check() ? '1' : '0' }}" === "1";
	const STORE_LOGIN_URL = "{{ route('store.auth.login.form') }}";

	function storeLoginUrl(returnUrl) {
		const target = returnUrl || (window.location.pathname + window.location.search + window.location.hash);
		try {
			return STORE_LOGIN_URL + '?redirect=' + encodeURIComponent(target);
		} catch (e) {
			return STORE_LOGIN_URL;
		}
	}
	const STORE_CHECKOUT_URL = "{{ route('store.checkout') }}";
	const STORE_CHECKOUT_FORM_URL = "{{ route('store.checkout.form') }}";
	const STORE_CATEGORIES_URL = "{{ route('store.categories.index') }}";
	const STORE_PRODUCTS_URL = "{{ route('store.products.index') }}";
	const STORE_WELCOME_URL = "{{ route('welcome') }}";
	const STORE_FLASH_DEALS_URL = "{{ route('store.flash_deals.index', ['format' => 'json']) }}";
	const STORE_TAB3EEN_CATALOG_URL = "{{ route('store.tab3een.catalog') }}";
	const TAB3EEN_MSG = {
		stock_exceeded: @json(__('storefront.catalog.stock_exceeded')),
		out_of_stock: @json(__('storefront.catalog.out_of_stock')),
		stock_check_failed: @json(__('storefront.catalog.stock_check_failed')),
		price_unavailable: @json(__('storefront.catalog.price_unavailable')),
	};
	const STORE_PRODUCTS_INDEX_BASE = @json(rtrim(route('store.products.index'), '/'));
	const STORE_TAB3EEN_PRODUCTS_BASE = @json(rtrim(url('/store/tab3een/products'), '/'));
	const CATEGORY_PLACEHOLDER_URL = @json(asset('/img/default.png'));
	let megaMenuCategories = [];
	let tab3eenCatalogCache = null;
	let tab3eenCatalogFetchedAt = 0;

	function storefrontSlugify(name) {
		const raw = String(name || '').trim().toLowerCase();
		if (!raw) return 'product';
		const ascii = raw
			.replace(/[^a-z0-9\u0600-\u06FF]+/g, '-')
			.replace(/^-+|-+$/g, '');
		return ascii || 'product';
	}

	function storeProductShowUrl(id, name) {
		const param = storefrontSlugify(name) + '-' + String(id);
		return STORE_PRODUCTS_INDEX_BASE + '/' + encodeURIComponent(param);
	}

	function storeTab3eenProductShowUrl(id, name) {
		const param = storefrontSlugify(name) + '-' + String(id);
		return STORE_TAB3EEN_PRODUCTS_BASE + '/' + encodeURIComponent(param);
	}

	function saveCartToStorage() {
		try {
			localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
		} catch (e) {
			// ignore storage failures
		}
	}

	window.clearStoreCart = function() {
		cart = [];
		try {
			localStorage.removeItem(CART_STORAGE_KEY);
		} catch (e) {
			// ignore storage failures
		}
		if (typeof updateBadges === 'function') {
			updateBadges();
		}
		if (typeof renderCart === 'function') {
			renderCart();
		}
	};

	function loadCartFromStorage() {
		try {
			const raw = localStorage.getItem(CART_STORAGE_KEY);
			if (!raw) return;
			const parsed = JSON.parse(raw);
			if (!Array.isArray(parsed)) return;
			cart = parsed
				.filter(i => i && Number(i.id) > 0 && Number(i.variation_id) > 0 && Number(i.qty) > 0)
				.map(i => ({
					id: Number(i.id),
					variation_id: Number(i.variation_id),
					name: String(i.name || ''),
					price: Number(i.price || 0),
					qty: Math.max(1, Number(i.qty || 1)),
					img: String(i.img || ''),
					...(i.source ? {
						source: String(i.source)
					} : {})
				}));
		} catch (e) {
			cart = [];
		}
	}

	/* ── Helpers ── */
	const fmt = n => n.toLocaleString('ar-EG') + ' ج.م';

	function offerDiscountPercent(oldPrice, price) {
		const oldN = Number(oldPrice);
		const priceN = Number(price);
		if (!oldN || priceN === null || Number.isNaN(priceN) || oldN <= priceN) return 0;
		return Math.max(1, Math.round(((oldN - priceN) / oldN) * 100));
	}
	const $ = id => document.getElementById(id);
	const $$ = sel => document.querySelectorAll(sel);

	/* ── Toast ── */
	function toast(msg, type = 'success') {
		const icons = {
			success: '✅',
			error: '❌',
			warn: '⚠️'
		};
		const el = document.createElement('div');
		el.className = `toast ${type}`;
		el.innerHTML = `<span>${icons[type]||'✅'}</span><span>${msg}</span>`;
		$('toast-container').prepend(el);
		setTimeout(() => {
			el.style.opacity = '0';
			el.style.transform = 'translateY(12px)';
			el.style.transition = '.25s';
			setTimeout(() => el.remove(), 300);
		}, 3200);
	}

	/* ── Cart ── */
	function openCart() {
		$('cart-overlay').classList.add('open');
		$('cart-drawer').classList.add('open');
		renderCart();
	}

	function closeCart() {
		$('cart-overlay').classList.remove('open');
		$('cart-drawer').classList.remove('open');
	}

	function formatTab3eenMessage(template, requested, available) {
		return String(template)
			.replace(':requested', String(requested))
			.replace(':available', String(Math.floor(available)));
	}

	function resolveStockFromCatalog(catalog, productId, variationId) {
		for (const category of catalog) {
			for (const product of (category.products || [])) {
				if (Number(product.id) !== Number(productId)) {
					continue;
				}
				for (const variation of (product.variations || [])) {
					const vid = Number(variation.variation_id ?? variation.id ?? 0);
					if (vid === Number(variationId)) {
						return Number(variation.qty_available ?? variation
							.total_qty_available ?? 0);
					}
				}
			}
		}

		return null;
	}

	async function fetchTab3eenCatalog(force = false) {
		const now = Date.now();
		if (!force && tab3eenCatalogCache && (now - tab3eenCatalogFetchedAt) < 30000) {
			return tab3eenCatalogCache;
		}

		// Always use same-origin Laravel proxy to avoid browser CORS against servo.*.
		try {
			const res = await fetch(STORE_TAB3EEN_CATALOG_URL, {
				headers: {
					Accept: 'application/json',
				},
				credentials: 'same-origin',
			});
			if (!res.ok) {
				throw new Error('catalog proxy failed');
			}
			const body = await res.json();
			tab3eenCatalogCache = Array.isArray(body.data) ? body.data : [];
		} catch (e) {
			tab3eenCatalogCache = [];
		}

		tab3eenCatalogFetchedAt = Date.now();
		return tab3eenCatalogCache;
	}

	async function validateServoStock(productId, variationId, requestedQty) {
		try {
			const catalog = await fetchTab3eenCatalog(true);
			const available = resolveStockFromCatalog(catalog, productId, variationId);
			if (available === null) {
				return {
					ok: false,
					message: TAB3EEN_MSG.stock_check_failed,
				};
			}
			if (available < 1) {
				return {
					ok: false,
					message: TAB3EEN_MSG.out_of_stock,
					available,
				};
			}
			if (requestedQty > available) {
				return {
					ok: false,
					message: formatTab3eenMessage(TAB3EEN_MSG.stock_exceeded,
						requestedQty, available),
					available,
				};
			}

			return {
				ok: true,
				available,
			};
		} catch (e) {
			return {
				ok: false,
				message: TAB3EEN_MSG.stock_check_failed,
			};
		}
	}

	function addToCart(id, name, price, img, variationId = null, source = null) {
		const ex = cart.find(i => i.id === id);
		if (ex) {
			ex.qty++;
			if (source) {
				ex.source = source;
			}
		} else cart.push({
			id,
			variation_id: variationId || id,
			name,
			price,
			qty: 1,
			img: img ||
				`https://placehold.co/80x80/F8F9FC/2D294E?text=${encodeURIComponent(name.charAt(0))}`,
			...(source ? {
				source
			} : {})
		});
		saveCartToStorage();
		updateBadges();
		renderCart();
	}

	async function processCheckout() {
		if (!cart.length) {
			toast('السلة فارغة', 'warn');
			return;
		}
		if (!IS_CUSTOMER_AUTHED) {
			window.location.href = storeLoginUrl(STORE_CHECKOUT_FORM_URL);
			return;
		}
		window.location.href = STORE_CHECKOUT_FORM_URL;
	}

	function renderDynamicProducts(products) {
		const grid = $('dynamic-products-grid');
		if (!grid) return;
		if (!products.length) {
			grid.innerHTML =
				`<div class="prod-card"><div class="prod-info"><div class="prod-name">لا توجد منتجات متاحة حالياً</div></div></div>`;
			return;
		}

		grid.innerHTML = products.map((p, idx) => {
			const variations = Array.isArray(p.variations) ? p.variations : [];
			const defaultVariant = variations[0] || null;
			const defaultPrice = Number(defaultVariant ? defaultVariant.price_inc_tax : (p
				.min_price || p.price || 0));
			const defaultOld = defaultVariant && defaultVariant.old_price ?
				Number(defaultVariant.old_price) :
				(p.old_price ? Number(p.old_price) : null);
			const discountPct = offerDiscountPercent(defaultOld, defaultPrice);
			const saleBadge = discountPct > 0 ?
				`<span class="badge-disc" id="prod-disc-${p.id}">-${discountPct}%</span>` :
				`<span class="badge-disc" id="prod-disc-${p.id}" style="display:none;"></span>`;
			PRODUCTS[p.id] = {
				name: p.name,
				brand: p.brand || '',
				category: p.category || '',
				unit: '',
				price: defaultPrice,
				old: defaultOld && defaultOld > defaultPrice ? defaultOld :
					null,
				img: p.image_url,
				variation_id: defaultVariant ? Number(defaultVariant
					.variation_id) : (p.variation_id || p
					.id),
				variations
			};
			const variantsOptions = variations.map(v =>
				`<option value="${Number(v.variation_id)}" data-price="${Number(v.price_inc_tax)}" data-old-price="${v.old_price ? Number(v.old_price) : ''}">${(v.name || 'Default')} - ${fmt(Number(v.price_inc_tax))}</option>`
			).join('');
			const oldHtml = discountPct > 0 ?
				`<span class="price-was" id="prod-old-${p.id}">${fmt(defaultOld)}</span>` :
				`<span class="price-was" id="prod-old-${p.id}" style="display:none;"></span>`;
			return `
			<div class="prod-card">
				<div class="prod-img-wrap">
					<img class="prod-img" src="${p.image_url}" alt="${p.name}" width="600" height="600" loading="lazy" decoding="async">
					<div class="prod-badges">${saleBadge}${idx < 2 && discountPct < 1 ? '<span class="badge-new">جديد</span>' : ''}</div>
					<div class="prod-actions">
						<button class="pa-cart" data-id="${p.id}" data-name="${p.name}" data-price="${defaultPrice}" data-variation-id="${defaultVariant ? Number(defaultVariant.variation_id) : (p.variation_id || p.id)}">
							<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
								<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
								<line x1="3" y1="6" x2="21" y2="6" />
							</svg>
							أضف للسلة
						</button>
							
					</div>
				</div>
				<div class="prod-info">
					<div class="prod-brand">${p.brand || 'Brand'}</div>
					<div class="prod-name"><a href="${storeProductShowUrl(p.id, p.name)}" title="عرض تفاصيل المنتج">${p.name}</a></div>
					${variations.length ? `<div class="prod-variant-wrap"><select class="prod-variant" data-id="${p.id}">${variantsOptions}</select></div>` : ''}
					<div class="price-row"><span class="price-now" id="prod-price-${p.id}">${fmt(defaultPrice)}</span>${oldHtml}</div>
				</div>
			</div>`;
		}).join('');

		bindDynamicProductActions();
	}

	async function loadDynamicProducts() {
		try {
			const url = new URL(STORE_PRODUCTS_URL, window.location.origin);
			url.searchParams.set('featured', '1');
			const res = await fetch(url.toString(), {
				headers: {
					Accept: 'application/json',
				},
				credentials: 'same-origin',
			});
			const data = await res.json();
			if (data.success) {
				renderDynamicProducts(data.data || []);
			}
		} catch (e) {
			// no-op: keep page usable even if API fails
		}
	}

	function bindDynamicProductActions() {
		$$('.prod-variant').forEach(select => {
			select.onchange = () => {
				const productId = +(select.dataset.id || 0);
				const selectedOption = select.options[select
					.selectedIndex];
				const selectedVariationId = +(selectedOption?.value || 0);
				const selectedPrice = selectedOption?.dataset.price !==
					undefined && selectedOption?.dataset.price !==
					'' ?
					+(selectedOption.dataset.price) :
					null;
				const selectedHasPrice = selectedOption?.dataset
					.hasPrice === '1' ||
					(selectedPrice !== null && !Number.isNaN(
						selectedPrice));
				const selectedQty = +(selectedOption?.dataset
					.qtyAvailable ||
					selectedOption?.dataset
					.qty_available || 0);
				const btn = document.querySelector(
					`.pa-cart[data-id="${productId}"]`);
				if (btn) {
					btn.dataset.variationId = String(
						selectedVariationId ||
						productId);
					if (selectedHasPrice && selectedPrice !== null) {
						btn.dataset.price = String(
							selectedPrice);
						btn.disabled = false;
						btn.style.opacity = '';
						btn.style.cursor = '';
						btn.innerHTML =
							`<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg> أضف للسلة`;
					} else {
						btn.dataset.price = '';
						btn.disabled = true;
						btn.style.opacity = '0.65';
						btn.style.cursor = 'not-allowed';
						btn.textContent = 'السعر غير متاح';
					}
					btn.dataset.qtyAvailable = String(selectedQty ||
						0);
				}
				const priceEl = $(`prod-price-${productId}`);
				const oldEl = $(`prod-old-${productId}`);
				const selectedOld = selectedOption?.dataset.oldPrice ?
					Number(selectedOption.dataset.oldPrice) :
					null;
				const discountPct = offerDiscountPercent(selectedOld, selectedPrice);
				const discEl = $(`prod-disc-${productId}`);
				if (discEl) {
					if (discountPct > 0) {
						discEl.style.display = '';
						discEl.textContent = `-${discountPct}%`;
					} else {
						discEl.style.display = 'none';
						discEl.textContent = '';
					}
				}
				if (oldEl) {
					if (discountPct > 0) {
						oldEl.style.display = '';
						oldEl.textContent = fmt(selectedOld);
					} else {
						oldEl.style.display = 'none';
						oldEl.textContent = '';
					}
				}
				if (PRODUCTS[productId]) {
					PRODUCTS[productId].price = selectedPrice;
					PRODUCTS[productId].old = (selectedOld &&
						selectedPrice !== null &&
						selectedOld > selectedPrice
					) ? selectedOld : null;
				}
				if (priceEl) {
					priceEl.textContent = selectedHasPrice &&
						selectedPrice !== null ?
						fmt(selectedPrice) :
						'السعر غير متاح';
				}
			};
		});

		$$('.pa-cart').forEach(btn => {
			btn.onclick = async () => {
				const id = +btn.dataset.id;
				const name = btn.dataset.name;
				const price = +btn.dataset.price;
				const variationId = +(btn.dataset.variationId ||
					id);
				const source = btn.dataset.source || null;
				const img = PRODUCTS[id]?.img;

				if (source === 'servo') {
					if (!price || price <= 0) {
						toast(TAB3EEN_MSG.price_unavailable,
							'error');
						return;
					}
					const existing = cart.find(i => i
						.id === id);
					const requestedQty = (existing ?
							existing.qty : 0) +
						1;
					btn.disabled = true;
					const check = await validateServoStock(
						id, variationId,
						requestedQty);
					btn.disabled = false;
					if (!check.ok) {
						toast(check.message,
							'error');
						return;
					}
				}

				addToCart(id, name, price, img, variationId,
					source);
				toast(`تم إضافة "${name}" للسلة 🛒`);
				animBtn(btn);
			};
		});

		$$('.pa-wish').forEach(btn => {
			const id = +btn.dataset.wish;
			btn.onclick = () => toggleWish(id, btn);
		});

		$$('[data-quickview]').forEach(btn => {
			btn.onclick = () => openModal(+btn.dataset.quickview);
		});
	}

	function megaEsc(s) {
		return String(s)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function categoryIconByIndex(idx) {
		const icons = ['📱', '💻', '🎧', '🎮', '🏠', '📺', '⌚', '📷', '🔌', '🖨'];
		return icons[idx % icons.length];
	}

	async function fetchStoreCategoriesList() {
		try {
			const res = await fetch(STORE_CATEGORIES_URL, {
				headers: {
					Accept: 'application/json'
				},
				credentials: 'same-origin',
			});
			const data = await res.json();
			return data.success ? (data.data || []) : [];
		} catch (e) {
			return [];
		}
	}

	function servoCategoryDisplayName(c) {
		const categoryName = String(c.category_name || (c.category && c.category.name) || '').trim();
		const subName = String(c.sub_category_name || (c.sub_category && c.sub_category.name) || '').trim();
		if (categoryName) return categoryName;
		if (subName) return subName;
		return String(c.name || '').trim();
	}

	function servoMainCategoryImage(c) {
		const nested = c && c.category && typeof c.category === 'object' ?
			String(c.category.category_image || '').trim() : '';
		if (nested) return nested;
		return String((c && (c.category_image || c.image_url || c.image)) || '').trim();
	}

	function mainCategoryImageUrl(c) {
		if (c && c.source === 'servo') {
			return servoMainCategoryImage(c);
		}
		return String((c && (c.image_url || c.image)) || '').trim();
	}

	function subsFromServoRow(c) {
		if (Array.isArray(c.sub_categories) && c.sub_categories.length) {
			return c.sub_categories.map((sub) => ({
				id: Number(sub.id || 0),
				name: String(sub.name || '').trim(),
				count: Number(sub.count || 0),
				image_url: String(sub.image_url || sub.image || '').trim(),
			})).filter((sub) => sub.id > 0 && sub.name);
		}
		const name = String(c.sub_category_name || '').trim();
		const id = Number(c.sub_category_id || 0);
		if (id <= 0 || !name) return [];
		const products = Array.isArray(c.products) ? c.products : [];
		return [{
			id,
			name,
			count: products.length || Number(c.count || 0),
			image_url: String(c.image_url || c.image || '').trim(),
		}];
	}

	function mergeServoSubCategories(current, incoming, sumCounts) {
		const map = new Map((current || []).map((sub) => [sub.id, {
			...sub
		}]));
		(incoming || []).forEach((sub) => {
			const prev = map.get(sub.id);
			if (!prev) {
				map.set(sub.id, {
					...sub
				});
				return;
			}
			prev.count = sumCounts ? prev.count + Number(sub.count || 0) : Math.max(prev
				.count, Number(sub.count || 0));
			if (!prev.name) prev.name = sub.name;
			if (!prev.image_url) prev.image_url = sub.image_url || '';
		});
		return [...map.values()];
	}

	function normalizeServoCategoriesForGrid(catalog) {
		const groups = new Map();

		function upsertCategoryGroup(c, products, categoryId, categoryName) {
			const count = products.length || Number(c.count || 0);
			if (count <= 0) return;
			const key = categoryId > 0 ? 'category-' + categoryId : 'row-' + Number(c.id ||
				c.sub_category_id || 0);
			const rowForSubs = {
				...c,
				category_id: categoryId > 0 ? categoryId : c.category_id,
				category_name: categoryName || c.category_name,
				products,
			};
			const incomingSubs = subsFromServoRow(rowForSubs);
			const aggregatedSubs = Array.isArray(c.sub_categories) && c.sub_categories
				.length > 0;
			const existing = groups.get(key);
			const sortOrder = Number(c.sort_order ?? c.order ?? 0);
			const matchesRowCategory = categoryId > 0 && categoryId === Number(c.category_id || 0);
			const categoryImage = matchesRowCategory || aggregatedSubs ? servoMainCategoryImage(c) : '';
			const displayName = String(categoryName || '').trim() || servoCategoryDisplayName(rowForSubs);
			if (!existing) {
				groups.set(key, {
					id: categoryId > 0 ? categoryId :
						Number(c.id || c
							.sub_category_id ||
							0),
					name: displayName,
					count,
					order: sortOrder,
					category_image: categoryImage,
					image_url: categoryImage || String(c.image_url || c
						.image || ''),
					source: 'servo',
					sub_categories: incomingSubs,
					_productIds: products.map((p) => Number(p.id)).filter((id) => id > 0),
				});
				return;
			}
			const seen = new Set((existing._productIds || []).concat(products.map((p) =>
				Number(p.id))));
			existing._productIds = [...seen];
			existing.count = products.length ? seen.size : existing.count + count;
			existing.order = Math.min(Number(existing.order || 0), sortOrder);
			if (!existing.category_image && categoryImage) {
				existing.category_image = categoryImage;
			}
			if (!existing.image_url) {
				existing.image_url = categoryImage || String(c.image_url || c.image || '');
			}
			if (!existing.name && displayName) {
				existing.name = displayName;
			}
			existing.sub_categories = mergeServoSubCategories(existing.sub_categories,
				incomingSubs, !aggregatedSubs);
		}

		(catalog || []).forEach((c) => {
			const products = Array.isArray(c.products) ? c.products : [];
			const count = products.length || Number(c.count || 0);
			if (count <= 0) return;

			// Already regrouped by store/SSR — trust row category_id.
			if (Array.isArray(c.sub_categories) && c.sub_categories.length > 0) {
				upsertCategoryGroup(c, products, Number(c.category_id || 0), c.category_name || c.name);
				return;
			}

			// Raw Servo rows: split products by each product's category_id.
			if (products.length > 0) {
				const buckets = new Map();
				products.forEach((p) => {
					const pcid = Number(p.category_id || c.category_id || 0);
					const key = pcid > 0 ? String(pcid) : 'row';
					if (!buckets.has(key)) buckets.set(key, []);
					buckets.get(key).push(p);
				});
				buckets.forEach((bucketProducts, bucketKey) => {
					const categoryId = Number(bucketKey) || Number(c.category_id || 0);
					const first = bucketProducts[0] || {};
					const categoryName = String(first.category_name || c.category_name || c.name || '')
						.trim();
					upsertCategoryGroup(c, bucketProducts, categoryId, categoryName);
				});
				return;
			}

			upsertCategoryGroup(c, products, Number(c.category_id || 0), c.category_name || c.name);
		});

		return [...groups.values()]
			.map(({
				_productIds,
				...category
			}) => category)
			.filter((c) => c.id > 0 && c.name && c.count > 0);
	}

	async function fetchServoCategoriesList() {
		if (Array.isArray(window.__SSR_SERVO_CATEGORIES__)) {
			return normalizeServoCategoriesForGrid(window.__SSR_SERVO_CATEGORIES__);
		}
		try {
			const catalog = await fetchTab3eenCatalog();
			return normalizeServoCategoriesForGrid(catalog);
		} catch (e) {
			return [];
		}
	}

	function mergeStoreAndServoCategories(localCategories, servoCategories) {
		const local = (localCategories || []).map((c) => ({
			...c,
			source: 'local',
		}));
		return local.concat(servoCategories || []);
	}

	function categoryCardHref(c) {
		const u = new URL(STORE_PRODUCTS_URL, window.location.origin);
		u.searchParams.set('category_id', String(c.id));
		if (c.source === 'servo') {
			u.searchParams.set('source', 'servo');
		}
		return u.pathname + '?' + u.searchParams.toString();
	}

	function subCategoryCardHref(parent, sub) {
		const u = new URL(STORE_PRODUCTS_URL, window.location.origin);
		u.searchParams.set('category_id', String(parent.id));
		u.searchParams.set('sub_category_id', String(sub.id));
		if (parent.source === 'servo') {
			u.searchParams.set('source', 'servo');
		}
		return u.pathname + '?' + u.searchParams.toString();
	}

	function categoryGridKey(c) {
		return String(c.source || 'local') + '-' + Number(c.id || 0);
	}

	function categoryGridColumns() {
		if (window.matchMedia('(max-width: 1024px)').matches) return 3;
		return 6;
	}

	function closeHomeCategorySubs(grid, options = {}) {
		if (!grid) return;
		const animate = options.animate !== false;
		grid.querySelectorAll('.cat-card.is-open').forEach((card) => {
			card.classList.remove('is-open');
			card.setAttribute('aria-expanded', 'false');
		});
		grid.querySelectorAll('.cat-subs.is-mounted, .cat-subs.is-open').forEach((panel) => {
			if (panel._catsCloseTimer) {
				clearTimeout(panel._catsCloseTimer);
				panel._catsCloseTimer = null;
			}
			panel.classList.remove('is-open', 'is-animating');
			if (!animate) {
				panel.classList.remove('is-mounted');
				return;
			}
			panel._catsCloseTimer = setTimeout(() => {
				panel.classList.remove('is-mounted');
				panel._catsCloseTimer = null;
			}, 980);
		});
	}

	function placeCategorySubsAfterRow(grid, card, panel) {
		const cards = [...grid.querySelectorAll(':scope > .cat-card')];
		const index = cards.indexOf(card);
		if (index < 0) return;
		const cols = categoryGridColumns();
		const endIndex = Math.min(cards.length - 1, Math.floor(index / cols) * cols + (cols - 1));
		cards[endIndex].after(panel);
	}

	function prepareCategorySubsAnimation(panel) {
		const head = panel.querySelector('.cat-subs-head');
		const rows = [...panel.querySelectorAll('.cat-sub-row')];
		if (head) head.style.setProperty('--cat-stagger', '0');
		rows.forEach((row, index) => {
			row.style.setProperty('--cat-stagger', String(index + 1));
		});
		panel.classList.remove('is-animating');
		void panel.offsetWidth;
	}

	function openHomeCategorySubs(grid, card, panel) {
		placeCategorySubsAfterRow(grid, card, panel);
		prepareCategorySubsAnimation(panel);
		panel.classList.add('is-mounted');
		card.classList.add('is-open');
		card.setAttribute('aria-expanded', 'true');
		requestAnimationFrame(() => {
			requestAnimationFrame(() => {
				panel.classList.add('is-open', 'is-animating');
				const rows = panel.querySelectorAll(
					'.cat-sub-row').length;
				const settleMs = 220 + ((rows + 1) * 130) + 1000;
				if (panel._catsAnimTimer) clearTimeout(panel
					._catsAnimTimer);
				panel._catsAnimTimer = setTimeout(() => {
					panel.classList
						.remove(
							'is-animating'
						);
					panel._catsAnimTimer =
						null;
				}, settleMs);
			});
		});
	}

	function bindHomeCategoryAccordion(grid) {
		if (!grid || grid.dataset.accordionBound === '1') return;
		grid.dataset.accordionBound = '1';

		grid.addEventListener('click', (e) => {
			if (e.target.closest('.cat-sub-row, .cat-subs-head-all')) return;
			const card = e.target.closest('.cat-card');
			if (!card || !grid.contains(card)) return;
			const key = card.dataset.catKey || '';
			const panel = key ? grid.querySelector('.cat-subs[data-cat-key="' + key +
				'"]') : null;
			if (!panel) return;

			e.preventDefault();
			const wasOpen = card.classList.contains('is-open');
			closeHomeCategorySubs(grid, {
				animate: wasOpen
			});
			if (wasOpen) return;

			openHomeCategorySubs(grid, card, panel);
		});

		const onViewportChange = () => closeHomeCategorySubs(grid, {
			animate: false
		});
		const mqTablet = window.matchMedia('(max-width: 1024px)');
		if (mqTablet.addEventListener) mqTablet.addEventListener('change', onViewportChange);
		else mqTablet.addListener(onViewportChange);
	}

	function categoryMediaUrl(value) {
		const url = String(value || '').trim();
		return url !== '' ? url : CATEGORY_PLACEHOLDER_URL;
	}

	function categoryImageHtml(name, imageUrl, className) {
		const src = megaEsc(categoryMediaUrl(imageUrl));
		return `<img src="${src}" alt="${megaEsc(name || '')}" class="${className}" width="132" height="132" loading="lazy" decoding="async" data-category-img="1">`;
	}

	function bindCategoryImageFallback(root) {
		if (!root) return;
		root.querySelectorAll('img[data-category-img]').forEach((img) => {
			if (img.dataset.fallbackBound === '1') return;
			img.dataset.fallbackBound = '1';
			img.addEventListener('error', () => {
				if (img.dataset.fallbackApplied === '1') return;
				img.dataset.fallbackApplied = '1';
				img.src = CATEGORY_PLACEHOLDER_URL;
			});
		});
	}

	function renderDynamicCategories(categories) {
		const grid = $('dynamic-categories-grid');
		if (!grid) return;
		categories = sortCategoriesByOrder(categories);
		if (!categories.length) {
			grid.innerHTML = `<div class="cat-card"><div class="cat-name">لا توجد فئات متاحة</div></div>`;
			resetCategoriesAutoScroll(grid);
			return;
		}

		grid.innerHTML = categories.map((c) => {
			const href = categoryCardHref(c);
			const subs = (Array.isArray(c.sub_categories) ? c.sub_categories : [])
				.filter((sub) => sub && Number(sub.id) > 0 && String(sub.name || '')
					.trim() !== '');
			const categoryImage = mainCategoryImageUrl(c);
			const iconHtml = categoryImageHtml(c.name || '', categoryImage,
				'cat-icon-img');
			const key = categoryGridKey(c);
			const card = `
			<a href="${href}" class="cat-card${subs.length ? ' cat-card--has-subs' : ''}" data-cat-key="${key}"${subs.length ? ' aria-expanded="false"' : ''}>
				<div class="cat-icon cat-icon--image" style="background:#f8f9fc;">${iconHtml}</div>
				<div class="cat-name">${megaEsc(c.name || '')}</div>
				<div class="cat-count">+${Number(c.count || 0).toLocaleString('ar-EG')} منتج</div>
			</a>`;
			if (!subs.length) return card;

			const parentThumb = categoryImageHtml(c.name || '', categoryImage,
				'cat-subs-head-img');
			const head = `
				<div class="cat-subs-head">
					<div class="cat-subs-head-icon">${parentThumb}</div>
					<div class="cat-subs-head-meta">
						<div class="cat-subs-head-name">${megaEsc(c.name || '')}</div>
						<div class="cat-subs-head-count">+${Number(c.count || 0).toLocaleString('ar-EG')} منتج</div>
					</div>
					<a class="cat-subs-head-all" href="${href}">عرض الكل</a>
				</div>`;
			const rows = subs.map((sub) => `
				<a class="cat-sub-row" href="${subCategoryCardHref(c, sub)}">
					<span class="cat-sub-thumb">${categoryImageHtml(sub.name || '', sub.image_url || sub.image || '', 'cat-sub-img')}</span>
					<span class="cat-sub-name">${megaEsc(sub.name || '')}</span>
					<span class="cat-sub-count">${Number(sub.count || 0).toLocaleString('ar-EG')}</span>
				</a>`).join('');

			return card +
				`<div class="cat-subs" data-cat-key="${key}"><div class="cat-subs-inner">${head}<div class="cat-subs-list">${rows}</div></div></div>`;
		}).join('');
		bindCategoryImageFallback(grid);
		bindHomeCategoryAccordion(grid);
	}

	function resetCategoriesAutoScroll(grid) {
		if (!grid) return;
		if (grid._catsAutoScrollTimer) {
			clearInterval(grid._catsAutoScrollTimer);
			grid._catsAutoScrollTimer = null;
		}
		if (grid.dataset.autoScrollCloned === '1') {
			const cards = [...grid.querySelectorAll('.cat-card')];
			const half = Math.floor(cards.length / 2);
			cards.slice(half).forEach((c) => c.remove());
			grid.dataset.autoScrollCloned = '0';
			grid.scrollLeft = 0;
		}
	}

	function initCategoriesAutoScroll() {
		const grid = $('dynamic-categories-grid');
		if (!grid) return;

		resetCategoriesAutoScroll(grid);

		const mobile = window.matchMedia('(max-width:768px)').matches;
		if (!mobile) return;

		const cards = grid.querySelectorAll('.cat-card');
		if (cards.length < 2 || grid.scrollWidth <= grid.clientWidth + 2) return;

		grid.innerHTML += grid.innerHTML;
		grid.dataset.autoScrollCloned = '1';

		if (!grid._catsScrollListeners) {
			grid._catsScrollListeners = true;
			grid._catsScrollPaused = false;
			grid.addEventListener('mouseenter', () => {
				grid._catsScrollPaused = true;
			});
			grid.addEventListener('mouseleave', () => {
				grid._catsScrollPaused = false;
			});
			grid.addEventListener('touchstart', () => {
				grid._catsScrollPaused = true;
			}, {
				passive: true
			});
			grid.addEventListener('touchend', () => {
				grid._catsScrollPaused = false;
			}, {
				passive: true
			});
		}

		grid._catsAutoScrollTimer = setInterval(() => {
			if (!grid._catsScrollPaused) {
				grid.scrollLeft -= 1.2;
				if (grid.scrollLeft <= 0) grid.scrollLeft = grid.scrollWidth / 2;
			}
		}, 20);
	}

	function closeAllMegaCategoryGroups(side) {
		if (!side) return;
		side.querySelectorAll('.mega-cat-toggle').forEach((btn) => {
			btn.setAttribute('aria-expanded', 'false');
			btn.classList.remove('mega-cat-toggle--open', 'active');
			const list = btn.closest('.mega-cat-group')?.querySelector('.mega-sub-list');
			if (list) {
				if (list._megaAnimTimer) {
					clearTimeout(list._megaAnimTimer);
					list._megaAnimTimer = null;
				}
				list.classList.remove('is-open', 'is-animating');
			}
		});
	}

	function openMegaCategoryGroup(btn) {
		if (!btn) return;
		btn.setAttribute('aria-expanded', 'true');
		btn.classList.add('mega-cat-toggle--open', 'active');
		const list = btn.closest('.mega-cat-group')?.querySelector('.mega-sub-list');
		if (!list) return;

		const items = [...list.querySelectorAll('.mega-sub-item')];
		items.forEach((item, index) => {
			item.style.setProperty('--mega-stagger', String(index));
		});
		list.classList.remove('is-animating');
		void list.offsetWidth;
		list.classList.add('is-open', 'is-animating');
		if (list._megaAnimTimer) clearTimeout(list._megaAnimTimer);
		list._megaAnimTimer = setTimeout(() => {
			list.classList.remove('is-animating');
			list._megaAnimTimer = null;
		}, 120 + (items.length * 90) + 750);
	}

	function clearMegaSidebarActive(side) {
		if (!side) return;
		side.querySelectorAll('.mega-sitem.active, .mega-sub-item.active').forEach((el) => el.classList.remove(
			'active'));
	}

	function renderMegaMenuCategories(categories) {
		const side = $('mega-sidebar');
		if (!side) return;
		categories = sortCategoriesByOrder(categories);
		megaMenuCategories = categories;

		const allRow =
			`<div class="mega-sitem mega-sitem--all active" data-category-id="" data-source="" role="button" tabindex="0"><span class="mega-sitem-ico mega-sitem-ico--emoji" aria-hidden="true">📦</span><span>كل المنتجات</span></div>`;
		if (!categories.length) {
			side.innerHTML = allRow;
			loadMegaCategoryProducts('', 'كل المنتجات');
			return;
		}

		const rows = [allRow].concat(
			categories.map((c) => {
				const subs = Array.isArray(c.sub_categories) ? c.sub_categories : [];
				const name = megaEsc(c.name || '');
				const source = String(c.source || 'local');
				const categoryImage = mainCategoryImageUrl(c);
				const parentThumb = categoryImageHtml(c.name || '', categoryImage,
					'mega-cat-img');

				if (!subs.length) {
					return `<div class="mega-sitem" data-category-id="${Number(c.id)}" data-source="${megaEsc(source)}" role="button" tabindex="0"><span class="mega-sitem-ico">${parentThumb}</span><span class="mega-cat-name">${name}</span></div>`;
				}

				const parentLabel = `كل منتجات ${name}`;
				const subRows = subs.map((sub) => {
					const subImage = sub.image_url || sub
						.image || categoryImage;
					return `<button type="button" class="mega-sub-item" data-category-id="${Number(c.id)}" data-sub-category-id="${Number(sub.id)}" data-source="${megaEsc(source)}" data-category-label="${megaEsc(sub.name || '')}">
						<span class="mega-sub-thumb">${categoryImageHtml(sub.name || '', subImage, 'mega-sub-img')}</span>
						<span class="mega-sub-name">${megaEsc(sub.name || '')}</span>
					</button>`;
				}).join('');

				return `
				<div class="mega-cat-group">
					<button type="button" class="mega-sitem mega-cat-toggle" aria-expanded="false">
						<span class="mega-cat-label">
							<span class="mega-sitem-ico">${parentThumb}</span>
							<span class="mega-cat-name">${name}</span>
						</span>
						<span class="mega-chevron" aria-hidden="true">›</span>
					</button>
					<div class="mega-sub-list">
						<div class="mega-sub-list-inner">
							<button type="button" class="mega-sub-item mega-sub-item--parent" data-category-id="${Number(c.id)}" data-source="${megaEsc(source)}" data-category-label="${parentLabel}">
								<span class="mega-sub-thumb">${categoryImageHtml(c.name || '', categoryImage, 'mega-sub-img')}</span>
								<span class="mega-sub-name">${parentLabel}</span>
							</button>
							${subRows}
						</div>
					</div>
				</div>`;
			})
		);
		side.innerHTML = rows.join('');
		bindCategoryImageFallback(side);
		clearMegaSidebarActive(side);
		const allEl = side.querySelector('.mega-sitem--all');
		if (allEl) allEl.classList.add('active');
		loadMegaCategoryProducts('', 'كل المنتجات');
	}

	function closeAllMobCategoryGroups(wrap) {
		if (!wrap) return;
		wrap.querySelectorAll('.mm-cat-toggle').forEach((btn) => {
			btn.setAttribute('aria-expanded', 'false');
			btn.classList.remove('mm-cat-toggle--open');
			const list = btn.closest('.mm-cat-group')?.querySelector('.mm-sub-list');
			if (list) {
				if (list._mmAnimTimer) {
					clearTimeout(list._mmAnimTimer);
					list._mmAnimTimer = null;
				}
				list.classList.remove('is-open', 'is-animating');
			}
		});
	}

	function openMobCategoryGroup(btn) {
		if (!btn) return;
		btn.setAttribute('aria-expanded', 'true');
		btn.classList.add('mm-cat-toggle--open');
		const list = btn.closest('.mm-cat-group')?.querySelector('.mm-sub-list');
		if (!list) return;

		const items = [...list.querySelectorAll('.mm-sub-item')];
		items.forEach((item, index) => {
			item.style.setProperty('--mm-stagger', String(index));
		});
		list.classList.remove('is-animating');
		void list.offsetWidth;
		list.classList.add('is-open', 'is-animating');
		if (list._mmAnimTimer) clearTimeout(list._mmAnimTimer);
		list._mmAnimTimer = setTimeout(() => {
			list.classList.remove('is-animating');
			list._mmAnimTimer = null;
		}, 120 + (items.length * 90) + 750);
	}

	function sortCategoriesByOrder(categories) {
		return [...(categories || [])].sort((a, b) => {
			const ao = Number(a.order ?? a.sort_order ?? 0);
			const bo = Number(b.order ?? b.sort_order ?? 0);
			if (ao !== bo) return ao - bo;
			const af = Number(a.featured || 0);
			const bf = Number(b.featured || 0);
			if (af !== bf) return bf - af;
			return String(a.name || '').localeCompare(String(b.name || ''), 'ar');
		}).map((c) => ({
			...c,
			sub_categories: sortCategoriesByOrder(c.sub_categories || []),
		}));
	}

	function renderMobMenuCategories(categories) {
		const wrap = $('mob-menu-categories');
		if (!wrap) return;

		categories = sortCategoriesByOrder(categories);
		if (!categories.length) {
			wrap.innerHTML =
				`<div class="mm-item" style="pointer-events:none;color:var(--muted);">لا توجد أقسام متاحة</div>`;
			return;
		}

		wrap.innerHTML = categories.map((c) => {
			const subs = Array.isArray(c.sub_categories) ? c.sub_categories : [];
			const parentHref = categoryCardHref(c);
			const categoryImage = mainCategoryImageUrl(c);
			const parentThumb = categoryImageHtml(c.name || '', categoryImage,
				'mm-cat-img');

			if (!subs.length) {
				return `<a href="${parentHref}" class="mm-item mm-item--link">
					<span class="mm-cat-thumb">${parentThumb}</span>
					<span class="mm-cat-name">${megaEsc(c.name || '')}</span>
				</a>`;
			}

			const subLinks = subs.map((sub) => {
				const subImage = sub.image_url || sub.image ||
					categoryImage;
				return `<a href="${subCategoryCardHref(c, sub)}" class="mm-sub-item">
					<span class="mm-sub-thumb">${categoryImageHtml(sub.name || '', subImage, 'mm-sub-img')}</span>
					<span class="mm-sub-name">${megaEsc(sub.name || '')}</span>
				</a>`;
			}).join('');

			return `
			<div class="mm-cat-group">
				<button type="button" class="mm-item mm-cat-toggle" aria-expanded="false">
					<span class="mm-cat-label">
						<span class="mm-cat-thumb">${parentThumb}</span>
						<span class="mm-cat-name">${megaEsc(c.name || '')}</span>
					</span>
					<span class="mm-chevron" aria-hidden="true">›</span>
				</button>
				<div class="mm-sub-list">
					<div class="mm-sub-list-inner">
						<a href="${parentHref}" class="mm-sub-item mm-sub-item--all">
							<span class="mm-sub-thumb">${categoryImageHtml(c.name || '', categoryImage, 'mm-sub-img')}</span>
							<span class="mm-sub-name">كل منتجات ${megaEsc(c.name || '')}</span>
						</a>
						${subLinks}
					</div>
				</div>
			</div>`;
		}).join('');

		bindCategoryImageFallback(wrap);
	}

	function initMobMenuCategoryAccordion() {
		const wrap = $('mob-menu-categories');
		if (!wrap || wrap.dataset.accordionBound === '1') return;
		wrap.dataset.accordionBound = '1';

		wrap.addEventListener('click', (e) => {
			const btn = e.target.closest('.mm-cat-toggle');
			if (!btn || !wrap.contains(btn)) return;

			e.preventDefault();
			e.stopPropagation();

			const wasOpen = btn.getAttribute('aria-expanded') === 'true';
			closeAllMobCategoryGroups(wrap);
			if (!wasOpen) {
				openMobCategoryGroup(btn);
			}
		});
	}

	function syncMegaProductsIntoCatalog(items) {
		(items || []).forEach((p) => {
			const variations = Array.isArray(p.variations) ? p.variations : [];
			const def = variations[0];
			const price = def ? Number(def.price_inc_tax) : Number(p.min_price || p
				.price || 0);
			const old = def && def.old_price ? Number(def.old_price) : (p.old_price ?
				Number(p.old_price) : null);
			const vid = def ? Number(def.variation_id) : Number(p.variation_id || p.id);
			PRODUCTS[p.id] = {
				name: p.name,
				brand: p.brand || '',
				category: p.category || '',
				unit: '',
				price,
				old: old && old > price ? old : null,
				img: p.image_url,
				variation_id: vid,
				variations,
			};
		});
	}

	async function loadMegaCategoryProducts(categoryId, titleText, options = {}) {
		const grid = $('mega-products-grid');
		const title = $('mega-content-title');
		const viewAll = $('mega-view-all');
		if (!grid || !title) return;
		const source = String(options.source || '').trim();
		const subCategoryId = options.subCategoryId;
		title.textContent = titleText || 'المنتجات';
		grid.innerHTML =
			'<div class="mega-loading" style="grid-column:1/-1;text-align:center;padding:24px;color:var(--muted);font-weight:700;">جاري التحميل…</div>';
		if (viewAll) viewAll.style.display = 'none';

		const url = new URL(STORE_PRODUCTS_URL, window.location.origin);
		if (categoryId !== '' && categoryId !== null && !Number.isNaN(Number(categoryId))) {
			url.searchParams.set('category_id', String(categoryId));
		}
		if (subCategoryId !== '' && subCategoryId !== null && subCategoryId !== undefined && !Number.isNaN(
				Number(subCategoryId)) && Number(subCategoryId) > 0) {
			url.searchParams.set('sub_category_id', String(subCategoryId));
		}
		if (source === 'servo') {
			url.searchParams.set('source', 'servo');
		}
		const fetchUrl = url.pathname + (url.search ? '?' + url.searchParams.toString() : '');
		try {
			const res = await fetch(fetchUrl, {
				headers: {
					Accept: 'application/json',
					'X-Requested-With': 'XMLHttpRequest',
				},
				credentials: 'same-origin',
			});
			const json = await res.json();
			const items = json.success ? json.data || [] : [];
			syncMegaProductsIntoCatalog(items);
			if (!items.length) {
				grid.innerHTML =
					'<div class="mega-empty" style="grid-column:1/-1;text-align:center;padding:20px;color:var(--muted);">لا توجد منتجات في هذا القسم</div>';
			} else {
				grid.innerHTML = items
					.slice(0, 12)
					.map((p) => {
						const variations = Array.isArray(p.variations) ?
							p.variations : [];
						const def = variations[0];
						const price = Number(def ? def.price_inc_tax : p
							.min_price || p.price || 0);
						const old = def && def.old_price ? Number(def
							.old_price) : (p.old_price ?
							Number(p.old_price) : null);
						const img = String(p.image_url || '').replace(
							/"/g, '');
						const name = megaEsc(p.name || '');
						const pid = Number(p.id);
						const productSource = String(p.source ||
							source || '');
						const href = productSource === 'servo' ?
							storeTab3eenProductShowUrl(pid, name) :
							storeProductShowUrl(pid, name);
						const priceHtml = old && old > price ?
							`<span class="mega-pprice">${fmt(price)}</span> <span style="text-decoration:line-through;color:var(--light);font-size:.75rem;">${fmt(old)}</span>` :
							`<span class="mega-pprice">${fmt(price)}</span>`;
						return `<a href="${href}" class="mega-item mega-item--product">
						<div class="mega-pthumb"><img src="${img}" alt="${name}" width="120" height="120" loading="lazy" decoding="async"></div>
						<div class="mega-pmeta">
							<span class="mega-pname">${name}</span>
							${priceHtml}
						</div>
					</a>`;
					})
					.join('');
			}
			if (viewAll) {
				viewAll.setAttribute('href', fetchUrl);
				viewAll.style.display = items.length ? 'inline-flex' : 'none';
			}
		} catch (e) {
			grid.innerHTML =
				'<div class="mega-empty" style="grid-column:1/-1;text-align:center;padding:20px;color:var(--muted);">تعذر تحميل المنتجات</div>';
		}
	}

	async function loadDynamicCategories() {
		const [localCategories, servoCategories] = await Promise.all([
			fetchStoreCategoriesList(),
			fetchServoCategoriesList(),
		]);
		const categories = sortCategoriesByOrder(
			mergeStoreAndServoCategories(localCategories, servoCategories)
		);
		renderDynamicCategories(categories);
		renderMegaMenuCategories(categories);
		renderMobMenuCategories(categories);
	}

	function renderDynamicFlashDeals(deals, meta = {}) {
		const grid = $('dynamic-flash-grid');
		if (!grid) return;
		const viewAll = $('flash-view-all');
		const layout = grid.dataset.flashLayout || 'home';

		grid.classList.remove('flash-grid--single', 'flash-grid--multi', 'flash-grid--scroll', 'flash-grid--page');

		if (!deals.length) {
			if (viewAll && layout === 'home') viewAll.style.display = 'none';
			grid.innerHTML = `<div class="flash-card"><div class="flash-name">لا توجد عروض حالياً</div></div>`;
			return;
		}

		const entityEl = $('flash-entity-name');
		const entityName = meta.entity_name || deals[0]?.entity_name || '';
		if (entityEl) {
			entityEl.textContent = entityName ? entityName : '';
			entityEl.style.display = entityName ? '' : 'none';
		}

		const items = deals;
		if (layout === 'page') {
			grid.classList.add('flash-grid--page');
		} else if (items.length === 1) {
			grid.classList.add('flash-grid--single');
		} else if (items.length > 2) {
			grid.classList.add('flash-grid--scroll');
		} else {
			grid.classList.add('flash-grid--multi');
		}

		if (viewAll && layout === 'home') {
			viewAll.style.display = '';
		}

		grid.innerHTML = items.map((d, idx) => {
			const timerId = `flash-card-timer-${d.discount_id || 'x'}-${d.variation_id || d.id}-${idx}`;
			const endsAt = d.ends_at || '';
			const discountPct = offerDiscountPercent(d.old_price, d.price);
			return `
			<div class="flash-card" data-product-href="${storeProductShowUrl(d.id, d.name)}" role="link" tabindex="0">
				${discountPct > 0 ? `<span class="badge-disc" style="position:absolute;top:12px;inset-inline-end:12px;">-${discountPct}%</span>` : ''}
				<img class="flash-img" src="${d.image_url}" alt="${d.name}" width="240" height="200" loading="lazy" decoding="async">
				<div class="flash-name">${d.name}</div>
				${d.entity_name && d.entity_name !== d.name ? `<div class="flash-entity-chip">${d.entity_name}</div>` : ''}
				<div class="flash-prices">
					<span class="flash-now">${fmt(Number(d.price || 0))}</span>
					${d.old_price ? `<span class="flash-was">${fmt(Number(d.old_price))}</span>` : ''}
				</div>
				${endsAt ? `
				<div class="flash-card-timer" data-ends-at="${endsAt}">
					<span class="flash-card-timer-label">ينتهي خلال</span>
					<div class="timer flash-card-timer-clock">
						<div class="t-block"><span class="t-num" id="${timerId}-h">00</span><span class="t-lbl">س</span></div>
						<span class="t-sep">:</span>
						<div class="t-block"><span class="t-num" id="${timerId}-m">00</span><span class="t-lbl">د</span></div>
						<span class="t-sep">:</span>
						<div class="t-block"><span class="t-num" id="${timerId}-s">00</span><span class="t-lbl">ث</span></div>
					</div>
				</div>` : ''}
				<div class="flash-bar-wrap">
					<div class="flash-bar" style="width:${d.sold_pct}%"></div>
				</div>
				<div class="flash-sold">تم البيع ${d.sold_pct}% — باقي ${d.qty_left} قطعة!</div>
				<button type="button" class="flash-btn" data-flash-id="${d.id}" data-flash-name="${d.name}" data-flash-price="${Number(d.price || 0)}" data-flash-variation-id="${d.variation_id}">🛒 أضف للسلة</button>
			</div>
		`}).join('');

		$$('.flash-card-timer[data-ends-at]').forEach((timerWrap, idx) => {
			const endsAt = timerWrap.dataset.endsAt;
			const hEl = timerWrap.querySelector('.t-num');
			if (!hEl || !hEl.id) return;
			const baseId = hEl.id.replace(/-h$/, '');
			startCountdown(endsAt, {
				h: `${baseId}-h`,
				m: `${baseId}-m`,
				s: `${baseId}-s`
			});
		});

		$$('.flash-card[data-product-href]').forEach(card => {
			const goToProduct = () => {
				const href = card.dataset.productHref;
				if (href) window.location.href = href;
			};
			card.addEventListener('click', (e) => {
				if (e.target.closest('.flash-btn')) return;
				goToProduct();
			});
			card.addEventListener('keydown', (e) => {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					goToProduct();
				}
			});
		});

		$$('.flash-btn').forEach(btn => {
			btn.onclick = (e) => {
				e.preventDefault();
				e.stopPropagation();
				const id = +btn.dataset.flashId;
				const name = btn.dataset.flashName;
				const price = +btn.dataset.flashPrice;
				const variationId = +(btn.dataset.flashVariationId || id);
				const img = PRODUCTS[id]?.img;
				addToCart(id, name, price, img, variationId);
				toast(`تم إضافة "${name}" للسلة 🛒`);
				const orig = btn.textContent;
				btn.textContent = '✓ تمت الإضافة';
				btn.style.background = 'var(--success)';
				setTimeout(() => {
					btn.textContent = orig;
					btn.style.background = '';
				}, 1600);
			};
		});
	}

	async function loadDynamicFlashDeals() {
		const grid = $('dynamic-flash-grid');
		if (!grid) return;

		const applyDeals = (deals, meta = {}) => {
			(deals || []).forEach(d => {
				PRODUCTS[d.id] = {
					name: d.name,
					brand: d.brand || '',
					price: Number(d.price || 0),
					old: d.old_price ? Number(d.old_price) : null,
					img: d.image_url,
					variation_id: d.variation_id
				};
			});
			renderDynamicFlashDeals(deals || [], meta);
		};

		if (Array.isArray(window.__SSR_FLASH_DEALS__)) {
			if (window.__SSR_FLASH_PRODUCTS__ && typeof window.__SSR_FLASH_PRODUCTS__ === 'object') {
				Object.assign(PRODUCTS, window.__SSR_FLASH_PRODUCTS__);
			}
			applyDeals(window.__SSR_FLASH_DEALS__, window.__SSR_FLASH_META__ || {});
			return;
		}

		try {
			const res = await fetch(STORE_FLASH_DEALS_URL, {
				cache: 'no-store',
				headers: {
					'Accept': 'application/json'
				}
			});
			const data = await res.json();
			if (data.success) {
				applyDeals(data.data || [], {
					entity_name: data.entity_name || '',
					ends_at: data.ends_at || ''
				});
			}
		} catch (e) {
			// no-op
		}
	}

	function removeFromCart(id) {
		cart = cart.filter(i => i.id !== id);
		saveCartToStorage();
		updateBadges();
		renderCart();
		toast('تم حذف المنتج من السلة', 'warn');
	}

	function setCartItemQty(productId, variationId, qty) {
		const nextQty = Math.max(1, parseInt(qty, 10) || 1);
		const item = cart.find((row) => {
			if (variationId && Number(row.variation_id) === Number(variationId)) {
				return true;
			}

			return Number(row.id) === Number(productId);
		});
		if (!item) {
			return false;
		}
		item.qty = nextQty;
		saveCartToStorage();
		updateBadges();
		renderCart();
		return true;
	}

	function updateQty(id, d) {
		const i = cart.find(i => i.id === id);
		if (!i) {
			return;
		}

		const newQty = Math.max(1, i.qty + d);
		if (d > 0 && i.source === 'servo') {
			validateServoStock(i.id, i.variation_id, newQty).then(check => {
				if (!check.ok) {
					toast(check.message, 'error');
					return;
				}
				i.qty = newQty;
				saveCartToStorage();
				renderCart();
			});
			return;
		}

		i.qty = newQty;
		saveCartToStorage();
		renderCart();
	}

	function updateBadges() {
		const n = cart.reduce((s, i) => s + i.qty, 0);
		$$('.cart-badge').forEach(b => {
			b.textContent = n;
			b.style.display = n ? 'flex' : 'none';
		});
	}

	function renderCart() {
		const el = $('cart-items-list'),
			tot = $('cart-total-val');
		if (!el) return;
		if (!cart.length) {
			el.innerHTML =
				`<div style="text-align:center;padding:52px 24px;color:var(--muted)"><div style="font-size:3.5rem;margin-bottom:16px">🛒</div><p style="font-weight:700;color:var(--primary);margin-bottom:6px">السلة فارغة</p><p style="font-size:.85rem">أضف منتجاً للبدء</p></div>`;
			if (tot) tot.textContent = '0 ج.م';
			updateBadges();
			return;
		}
		el.innerHTML = cart.map(i => `
    <div class="cart-item">
      <img class="ci-img" src="${i.img}" alt="${i.name}" width="68" height="68" loading="lazy" decoding="async">
      <div class="ci-info">
        <div class="ci-name">${i.name}</div>
        <div class="ci-price">${fmt(i.price)}</div>
        <div class="ci-qty">
          <button class="qty-btn" onclick="updateQty(${i.id},-1)">−</button>
          <span class="qty-val">${i.qty}</span>
          <button class="qty-btn" onclick="updateQty(${i.id},1)">+</button>
        </div>
      </div>
      <button class="ci-remove" onclick="removeFromCart(${i.id})">✕</button>
    </div>`).join('');
		const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
		if (tot) tot.textContent = fmt(total);
		updateBadges();
	}

	/* ── Wishlist ── */
	function toggleWish(id, btn) {
		if (wishlist.has(id)) {
			wishlist.delete(id);
			if (btn) btn.textContent = '🤍';
			toast('تم الإزالة من المفضلة', 'warn');
		} else {
			wishlist.add(id);
			if (btn) btn.textContent = '❤️';
			toast('تم الإضافة للمفضلة! ❤️');
		}
		$$('.wishlist-badge').forEach(b => {
			b.textContent = wishlist.size;
			b.style.display = wishlist.size ? 'flex' : 'none';
		});
	}

	/* ── Quick View Modal ── */
	function modalEsc(s) {
		return String(s)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	let quickViewReq = 0;

	async function openModal(id) {
		const modalBody = $('modal-body');
		const overlay = $('modal-overlay');
		if (!modalBody || !overlay) return;
		const seq = ++quickViewReq;
		const detailUrl = storeProductShowUrl(id);

		modalBody.innerHTML =
			'<div style="grid-column:1/-1;text-align:center;padding:32px 16px;color:var(--muted);font-weight:700;">جاري التحميل…</div>';
		overlay.classList.add('open');
		document.body.style.overflow = 'hidden';

		try {
			const res = await fetch(detailUrl, {
				headers: {
					Accept: 'application/json',
					'X-Requested-With': 'XMLHttpRequest',
				},
				credentials: 'same-origin',
			});
			if (res.ok) {
				const json = await res.json();
				if (json.success && json.data && seq === quickViewReq) {
					const d = json.data;
					const vars = Array.isArray(d.variations) ? d.variations : [];
					const def = vars[0];
					const prev = PRODUCTS[id] || {};
					const defPrice = def ? Number(def.price_inc_tax) : Number(prev
						.price || 0);
					PRODUCTS[id] = {
						name: d.name,
						brand: d.brand || prev.brand || '',
						category: d.category || prev.category || '',
						sub_category: d.sub_category || prev
							.sub_category || '',
						unit: d.unit || prev.unit || '',
						price: defPrice,
						old: prev.old != null ? prev.old : null,
						img: d.image_url || prev.img || '',
						// stars: prev.stars || '⭐⭐⭐⭐⭐',
						// reviews: prev.reviews || 'متوفر',
						variation_id: def ? Number(def.variation_id) :
							Number(prev.variation_id || id),
						variations: vars.map((v) => ({
							variation_id: v
								.variation_id,
							name: v.name,
							price_inc_tax: Number(
								v
								.price_inc_tax
							),
							sku: v.sku !=
								null ?
								String(v
									.sku
								) :
								'',
							qty_available: Number(
								v
								.qty_available ||
								0
							),
						})),
					};
				}
			}
		} catch (e) {
			/* keep cached PRODUCTS[id] if any */
		}

		if (seq !== quickViewReq) return;

		const p = PRODUCTS[id];
		if (!p) {
			modalBody.innerHTML =
				'<div style="grid-column:1/-1;text-align:center;padding:28px 16px;color:var(--muted);">تعذر تحميل المنتج.</div>';
			return;
		}

		const variants = Array.isArray(p.variations) ? p.variations : [];
		const defaultVariant = variants[0] || {
			variation_id: p.variation_id || id,
			price_inc_tax: p.price,
			sku: '',
			qty_available: 0,
		};
		const variantOptions = variants
			.map((v) => {
				const vid = Number(v.variation_id);
				const pr = Number(v.price_inc_tax);
				const skuAttr = modalEsc(v.sku || '');
				const nm = modalEsc(v.name || 'Default');
				const q = Number(v.qty_available || 0);
				const oldPr = v.old_price ? Number(v.old_price) : '';
				return `<option value="${vid}" data-price="${pr}" data-old-price="${oldPr}" data-sku="${skuAttr}" data-qty="${q}">${nm} — ${fmt(pr)}</option>`;
			})
			.join('');

		const crumb = [p.brand, p.category, p.sub_category].filter((x) => String(x || '').trim()).join(
			' · ');
		const imgSrc = String(p.img || '').replace(/"/g, '');
		const unitLine = p.unit ?
			`<div style="font-size:.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;">الوحدة: ${modalEsc(p.unit)}</div>` :
			'';
		const quickNow = Number(defaultVariant.price_inc_tax || p.price);
		const quickOld = defaultVariant.old_price ? Number(defaultVariant.old_price) : (p.old || null);

		modalBody.innerHTML = `
    <img src="${imgSrc}" style="border-radius:12px;width:100%;aspect-ratio:1;object-fit:contain;background:var(--bg-soft);padding:16px;" alt="${modalEsc(p.name)}" width="400" height="400" loading="lazy" decoding="async">
    <div style="display:flex;flex-direction:column;justify-content:flex-start;gap:12px;">
      <div style="font-size:.78rem;font-weight:700;color:var(--accent);line-height:1.4;">${crumb ? modalEsc(crumb) : modalEsc('—')}</div>
      ${unitLine}
      <h3 style="font-size:1.2rem;font-weight:800;color:var(--primary);line-height:1.3;margin:0;">${modalEsc(p.name)}</h3>
      <div style="font-size:.875rem;">${p.stars} <span style="color:var(--muted);">(${modalEsc(p.reviews)} تقييم)</span></div>
      ${variants.length ? `<select id="quick-variant" style="width:100%;padding:9px 10px;border:1px solid var(--border);border-radius:8px;font-size:.85rem;">${variantOptions}</select>` : '<p style="margin:0;font-size:.85rem;color:var(--muted);">لا توجد خيارات متوفرة حالياً.</p>'}
      <div id="quick-meta-row" style="font-size:.8rem;color:var(--muted);display:flex;flex-wrap:wrap;gap:10px;"></div>
      <div style="display:flex;align-items:baseline;gap:10px;">
        <span id="quick-price" style="font-size:1.7rem;font-weight:900;color:var(--accent);">${fmt(quickNow)}</span>
        <span id="quick-old-price" style="color:var(--light);text-decoration:line-through;font-size:.9rem;${quickOld && quickOld > quickNow ? '' : 'display:none;'}">${quickOld && quickOld > quickNow ? fmt(quickOld) : ''}</span>
      </div>
      <button type="button" id="quick-add-btn" style="width:100%;padding:13px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-weight:700;font-size:.95rem;cursor:pointer;font-family:var(--font);margin-top:4px;transition:var(--t);">
        🛒 أضف للسلة
      </button>
      <a href="${detailUrl}" style="display:block;text-align:center;padding:11px 12px;border-radius:8px;font-weight:700;font-size:.9rem;text-decoration:none;background:var(--bg-soft);color:var(--primary);border:1px solid var(--border);">
        صفحة المنتج الكاملة ←
      </a>
    </div>`;

		const quickVariant = $('quick-variant');
		const quickPrice = $('quick-price');
		const metaRow = $('quick-meta-row');

		function syncQuickMeta() {
			if (!metaRow) return;
			if (!quickVariant) {
				metaRow.innerHTML = '';
				return;
			}
			const option = quickVariant.options[quickVariant.selectedIndex];
			const sku = option?.dataset?.sku || '—';
			const qty = option?.dataset?.qty ?? '0';
			metaRow.innerHTML =
				`<span>SKU: <strong style="color:var(--primary)">${sku}</strong></span><span>المخزون: <strong style="color:var(--primary)">${qty}</strong></span>`;
		}

		quickVariant?.addEventListener('change', () => {
			const option = quickVariant.options[quickVariant.selectedIndex];
			const price = +(option?.dataset.price || 0);
			const oldPrice = option?.dataset.oldPrice ? +(option.dataset
				.oldPrice) : 0;
			const quickOldEl = $('quick-old-price');
			if (quickPrice) quickPrice.textContent = fmt(price);
			if (quickOldEl) {
				if (oldPrice > price) {
					quickOldEl.style.display = '';
					quickOldEl.textContent = fmt(oldPrice);
				} else {
					quickOldEl.style.display = 'none';
					quickOldEl.textContent = '';
				}
			}
			syncQuickMeta();
		});
		syncQuickMeta();

		$('quick-add-btn')?.addEventListener('click', () => {
			const selectedVariationId = +(quickVariant ?
				quickVariant.value :
				defaultVariant.variation_id || p.variation_id ||
				id);
			const selectedPrice = +(
				quickVariant ?
				quickVariant.options[quickVariant.selectedIndex]
				?.dataset.price ||
				defaultVariant.price_inc_tax ||
				p.price :
				defaultVariant.price_inc_tax || p.price
			);
			addToCart(id, p.name, selectedPrice, p.img, selectedVariationId);
			toast('تم الإضافة للسلة! 🛒');
			closeModal();
		});
	}

	function closeModal() {
		$('modal-overlay').classList.remove('open');
		document.body.style.overflow = '';
	}

	/* ── Countdown ── */
	const __countdownTimers = {};

	function parseEndsAtMs(endsAt) {
		if (!endsAt) return null;
		if (typeof endsAt === 'number') return endsAt;
		const normalized = String(endsAt).trim().replace(' ', 'T');
		const ms = Date.parse(normalized);
		return Number.isFinite(ms) ? ms : null;
	}

	function startCountdown(endsAt, ids = {
		h: 't-h',
		m: 't-m',
		s: 't-s'
	}) {
		const key = [ids.h, ids.m, ids.s].join('|');
		if (__countdownTimers[key]) {
			clearTimeout(__countdownTimers[key]);
			delete __countdownTimers[key];
		}

		const end = parseEndsAtMs(endsAt);
		if (!end) return;

		function tick() {
			const rem = Math.max(0, end - Date.now());
			const h = Math.floor(rem / 3600000),
				m = Math.floor((rem % 3600000) / 60000),
				s = Math.floor((rem % 60000) / 1000);
			const p = n => String(n).padStart(2, '0');
			const th = $(ids.h),
				tm = $(ids.m),
				ts = $(ids.s);
			if (th) th.textContent = p(h);
			if (tm) tm.textContent = p(m);
			if (ts) ts.textContent = p(s);
			if (rem > 0) {
				__countdownTimers[key] = setTimeout(tick, 1000);
			}
		}
		tick();
	}

	/* ── Mega Menu ── */
	function initMegaMenu() {
		const btn = $('mega-toggle'),
			menu = $('mega-menu'),
			sidebar = $('mega-sidebar');
		if (!btn || !menu) return;
		btn.addEventListener('click', e => {
			e.stopPropagation();
			menu.classList.toggle('open');
		});
		document.addEventListener('click', e => {
			if (!menu.contains(e.target) && e.target !== btn) menu.classList.remove(
				'open');
		});
		sidebar?.addEventListener('click', (e) => {
			const subItem = e.target.closest('.mega-sub-item');
			if (subItem && sidebar.contains(subItem)) {
				e.preventDefault();
				const id = subItem.dataset.categoryId;
				const subId = subItem.dataset.subCategoryId;
				const source = subItem.dataset.source || '';
				const label = subItem.dataset.categoryLabel || subItem.textContent
					.trim();
				clearMegaSidebarActive(sidebar);
				subItem.classList.add('active');
				const toggle = subItem.closest('.mega-cat-group')?.querySelector(
					'.mega-cat-toggle');
				closeAllMegaCategoryGroups(sidebar);
				if (toggle) openMegaCategoryGroup(toggle);
				loadMegaCategoryProducts(id, label, {
					source,
					subCategoryId: subId,
				});
				return;
			}

			const toggle = e.target.closest('.mega-cat-toggle');
			if (toggle && sidebar.contains(toggle)) {
				e.preventDefault();
				const wasOpen = toggle.getAttribute('aria-expanded') === 'true';
				closeAllMegaCategoryGroups(sidebar);
				if (!wasOpen) {
					openMegaCategoryGroup(toggle);
				}
				return;
			}

			const item = e.target.closest('.mega-sitem');
			if (!item || item.classList.contains('mega-sitem--loading') || item.classList
				.contains('mega-cat-toggle')) {
				return;
			}

			e.preventDefault();
			clearMegaSidebarActive(sidebar);
			closeAllMegaCategoryGroups(sidebar);
			item.classList.add('active');
			const raw = item.dataset.categoryId;
			const source = item.dataset.source || '';
			const id = raw === undefined || raw === '' ? '' : Number(raw);
			let label = 'كل المنتجات';
			if (id !== '' && !Number.isNaN(id)) {
				const cat = megaMenuCategories.find((c) => Number(c.id) === id &&
					String(c.source || 'local') === String(source ||
						'local'));
				label = cat ? String(cat.name || '') : 'المنتجات';
			}
			loadMegaCategoryProducts(id === '' || Number.isNaN(id) ? '' : id, label, {
				source,
			});
		});
		sidebar?.addEventListener('keydown', (e) => {
			if (e.key !== 'Enter' && e.key !== ' ') return;
			const item = e.target.closest('.mega-sitem, .mega-sub-item');
			if (!item || item.classList.contains('mega-sitem--loading')) return;
			e.preventDefault();
			item.click();
		});
	}

	/* ── Hero Slider ── */
	function initHeroDots() {
		const slides = $$('.hero-slide');
		const dots = $$('.hero-dot');
		if (!slides.length) return;
		let cur = 0;
		const go = (i) => {
			if (!slides[i]) return;
			slides[cur]?.classList.remove('active');
			dots[cur]?.classList.remove('active');
			cur = i;
			slides[cur]?.classList.add('active');
			dots[cur]?.classList.add('active');
		};
		dots.forEach((d, i) => d.addEventListener('click', () => go(i)));
		if (slides.length > 1) {
			setInterval(() => go((cur + 1) % slides.length), 5000);
		}
	}

	/* ── Brands Auto-scroll ── */
	function initBrands() {
		const t = $('brands-track');
		if (!t) return;
		let paused = false;
		t.addEventListener('mouseenter', () => paused = true);
		t.addEventListener('mouseleave', () => paused = false);
		setInterval(() => {
			if (!paused) {
				t.scrollLeft -= 1.2;
				if (t.scrollLeft <= 0) t.scrollLeft = t.scrollWidth / 2;
			}
		}, 20);
	}

	/* ── Mobile Menu ── */
	function initMobMenu() {
		const tog = document.querySelector('.mob-menu-toggle'),
			menu = $('mob-menu'),
			cls = $('mob-menu-close'),
			overlay = $('mob-menu-overlay');
		const openMenu = () => {
			menu?.classList.add('open');
			overlay?.classList.add('open');
			document.body.style.overflow = 'hidden';
		};
		const closeMenu = () => {
			menu?.classList.remove('open');
			overlay?.classList.remove('open');
			document.body.style.overflow = '';
			closeAllMobCategoryGroups($('mob-menu-categories'));
		};
		tog?.addEventListener('click', openMenu);
		cls?.addEventListener('click', closeMenu);
		overlay?.addEventListener('click', closeMenu);
		menu?.addEventListener('click', (e) => {
			if (e.target.closest('a.mm-item, a.mm-sub-item')) closeMenu();
		});

		// Hard reset on load so menu never appears opened by default.
		closeMenu();
		initMobMenuCategoryAccordion();
	}

	/* ── Account dropdown (works on touch / mobile) ── */
	function initAccountDropdown() {
		const dropdown = document.querySelector('.account-dropdown');
		const toggle = dropdown?.querySelector('.account-toggle');
		if (!dropdown || !toggle) return;

		toggle.setAttribute('aria-haspopup', 'true');
		toggle.setAttribute('aria-expanded', 'false');

		toggle.addEventListener('click', (e) => {
			e.preventDefault();
			e.stopPropagation();
			const isOpen = dropdown.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		document.addEventListener('click', (e) => {
			if (!dropdown.contains(e.target)) {
				dropdown.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape') {
				dropdown.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ── Header search: autocomplete (categories + products) ── */
	function initStoreHeaderSearch() {
		const input = document.getElementById('store-search-q');
		const box = document.getElementById('store-search-suggestions');
		const form = document.getElementById('store-header-search-form');
		const url = window.__storeSearchSuggestUrl;
		if (!input || !box || !form || !url) return;

		let timer = null;

		function esc(s) {
			const d = document.createElement('div');
			d.textContent = s;
			return d.innerHTML;
		}

		function setOpen(open) {
			input.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		function hide() {
			box.hidden = true;
			box.innerHTML = '';
			setOpen(false);
		}

		function render(items) {
			if (!items.length) {
				hide();
				return;
			}
			box.innerHTML = items.map((r) => {
				let meta = 'منتج';
				if (r.type === 'category') meta = 'قسم';
				else if (r.source === 'servo') meta = 'منتج تابعين';
				const href = String(r.url || '').replace(/"/g, '&quot;');
				return (
					'<a class="store-search-item" role="option" href="' +
					href + '">' +
					'<span class="store-search-item-name">' + esc(r
						.name) + '</span>' +

					'</a>'
				);
			}).join('');
			box.hidden = false;
			setOpen(true);
		}

		function fetchSuggest() {
			clearTimeout(timer);
			const q = input.value.trim();
			if (q.length < 3) {
				hide();
				return;
			}
			timer = setTimeout(async () => {
				try {
					const res = await fetch(
						url + (url.includes('?') ?
							'&' : '?') + 'q=' +
						encodeURIComponent(q), {
							headers: {
								Accept: 'application/json',
								'X-Requested-With': 'XMLHttpRequest'
							},
							credentials: 'same-origin',
						}
					);
					const data = await res.json();
					render(Array.isArray(data.results) ? data
						.results : []);
				} catch (e) {
					hide();
				}
			}, 280);
		}

		input.addEventListener('input', fetchSuggest);
		input.addEventListener('focus', fetchSuggest);

		document.addEventListener('click', (e) => {
			if (!form.contains(e.target)) hide();
		});

		form.addEventListener('submit', () => {
			hide();
		});
	}

	/* ── Search page: live results via suggest API ── */
	function initStorePageSearch() {
		const input = document.getElementById('store-page-search-q');
		const box = document.getElementById('store-page-search-results');
		const hint = document.getElementById('store-page-search-hint');
		const form = document.getElementById('store-page-search-form');
		const url = window.__storeSearchSuggestUrl;
		if (!input || !box || !url) return;

		let timer = null;

		function esc(s) {
			const d = document.createElement('div');
			d.textContent = s;
			return d.innerHTML;
		}

		function setHint(text, loading) {
			if (!hint) return;
			hint.textContent = text || '';
			hint.classList.toggle('is-loading', !!loading);
		}

		function renderItem(r) {
			let meta = 'منتج';
			if (r.type === 'category') meta = 'قسم';
			else if (r.source === 'servo') meta = 'منتج تابعين';
			const href = String(r.url || '').replace(/"/g, '&quot;');
			return (
				'<a class="store-search-item" href="' + href + '">' +
				'<span class="store-search-item-name">' + esc(r.name) + '</span>' +

				'</a>'
			);
		}

		function render(items, q) {
			if (q.length < 3) {
				box.innerHTML = '';
				setHint('اكتب 3 أحرف على الأقل للبحث', false);
				return;
			}
			if (!items.length) {
				box.innerHTML =
					'<div class="search-page-empty">لا توجد نتائج لـ «' + esc(q) + '»</div>';
				setHint('', false);
				return;
			}

			const categories = items.filter((r) => r.type === 'category');
			const products = items.filter((r) => r.type === 'product');
			let html = '';

			if (categories.length) {
				html +=
					'<div class="search-page-group"><h2 class="search-page-group-title">الأقسام</h2>' +
					'<div class="search-page-list">' +
					categories.map(renderItem).join('') +
					'</div></div>';
			}
			if (products.length) {
				html +=
					'<div class="search-page-group"><h2 class="search-page-group-title">المنتجات</h2>' +
					'<div class="search-page-list">' +
					products.map(renderItem).join('') +
					'</div></div>';
			}

			const allUrl = @json(route('store.products.index')) +
				'?q=' + encodeURIComponent(q);
			const servoAllUrl = allUrl + '&source=servo';
			html +=
				'<a class="search-page-all-link" href="' + allUrl +
				'">عرض كل منتجات المتجر المطابقة ←</a>' +
				'<a class="search-page-all-link" href="' + servoAllUrl +
				'">عرض كل منتجات التابعين المطابقة ←</a>';

			box.innerHTML = html;
			setHint('', false);
		}

		async function fetchSuggest() {
			clearTimeout(timer);
			const q = input.value.trim();
			if (q.length < 3) {
				render([], q);
				return;
			}
			setHint('جاري البحث...', true);
			timer = setTimeout(async () => {
				try {
					const res = await fetch(
						url + (url.includes(
								'?'
							) ?
							'&' : '?'
						) +
						'q=' +
						encodeURIComponent(
							q), {
							headers: {
								Accept: 'application/json',
								'X-Requested-With': 'XMLHttpRequest',
							},
							credentials: 'same-origin',
						}
					);
					const data = await res.json();
					if (input.value.trim() !== q) return;
					render(Array.isArray(data.results) ?
						data.results : [],
						q);
				} catch (e) {
					if (input.value.trim() === q) {
						box.innerHTML =
							'<div class="search-page-empty">تعذر تحميل النتائج. حاول مرة أخرى.</div>';
						setHint('', false);
					}
				}
			}, 280);
		}

		input.addEventListener('input', fetchSuggest);
		form?.addEventListener('submit', (e) => {
			e.preventDefault();
			fetchSuggest();
		});

		if (input.value.trim().length >= 3) {
			fetchSuggest();
		}
	}

	/* ── Newsletter ── */
	function initNewsletter() {
		$('news-form')?.addEventListener('submit', e => {
			e.preventDefault();
			const v = $('news-email')?.value || '';
			if (!v.includes('@') || !v.includes('.')) {
				toast('بريد إلكتروني غير صحيح', 'error');
				return;
			}
			toast('تم الاشتراك بنجاح! شكراً لك 🎉');
			if ($('news-email')) $('news-email').value = '';
		});
	}

	/* ── Add to cart animation ── */
	function animBtn(btn) {
		const orig = btn.innerHTML;
		btn.innerHTML = '✓ تمت الإضافة';
		btn.style.background = 'var(--success)';
		setTimeout(() => {
			btn.innerHTML = orig;
			btn.style.background = '';
		}, 1600);
	}

	/* ── DOMContentLoaded ── */
	document.addEventListener('DOMContentLoaded', () => {
		loadCartFromStorage();

		if (window.__clearStoreCartPending) {
			window.clearStoreCart();
			window.__clearStoreCartPending = false;
		}

		/* Cart drawer open/close */
		$('cart-open-btn')?.addEventListener('click', openCart);
		$('mob-cart-btn')?.addEventListener('click', openCart);
		$('cart-close')?.addEventListener('click', closeCart);
		$('cart-continue')?.addEventListener('click', closeCart);
		$('cart-overlay')?.addEventListener('click', e => {
			if (e.target === $('cart-overlay')) closeCart();
		});

		/* Modal close */
		$('modal-close')?.addEventListener('click', closeModal);
		$('modal-overlay')?.addEventListener('click', e => {
			if (e.target === $('modal-overlay')) closeModal();
		});

		bindDynamicProductActions();
		loadDynamicProducts();

		loadDynamicCategories();
		loadDynamicFlashDeals();

		/* Init modules */
		initMegaMenu();
		initHeroDots();
		initBrands();
		let catsAutoScrollResizeTimer;
		window.addEventListener('resize', () => {
			clearTimeout(catsAutoScrollResizeTimer);
			catsAutoScrollResizeTimer = setTimeout(
				initCategoriesAutoScroll, 150);
		});
		initMobMenu();
		initAccountDropdown();
		initStoreHeaderSearch();
		initStorePageSearch();
		initNewsletter();
		updateBadges();
		renderCart();
		document.querySelector('.cd-checkout')?.addEventListener('click', processCheckout);

	});

	/* Expose for inline usage */
	window.startCountdown = startCountdown;
	window.updateQty = updateQty;
	window.setCartItemQty = setCartItemQty;
	window.removeFromCart = removeFromCart;
	window.addToCart = addToCart;
	window.validateServoStock = validateServoStock;
	window.getCartProductQty = function(id) {
		const item = cart.find(i => Number(i.id) === Number(id));
		return item ? Number(item.qty) : 0;
	};
	window.closeModal = closeModal;
	window.openModal = openModal;
	window.toast = toast;
	</script>

	@include('frontend.store.partials.visit_tracker')
</body>

</html>