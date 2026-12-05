<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	@php
	$seoPageTitle = $title ?? 'El Tab3een Store';
	$seoDesc = ! empty($metaDescription) ? e(strip_tags((string) $metaDescription)) : null;
	$seoImage = ! empty($seoOgImage) ? e((string) $seoOgImage) : null;
	$seoRobotsContent = ! empty($seoRobots) ? e(strip_tags((string) $seoRobots)) : null;
	$seoCanonicalUrl = ! empty($seoCanonical) ? e((string) $seoCanonical) : e(url()->current());
	$seoOgTypeValue = ! empty($seoOgType) ? e(strip_tags((string) $seoOgType)) : 'website';
	@endphp
	<title>{{ $seoPageTitle }}</title>
	@if ($seoDesc)
	<meta name="description" content="{{ $seoDesc }}">
	@endif
	@if ($seoRobotsContent)
	<meta name="robots" content="{{ $seoRobotsContent }}">
	@endif
	<link rel="canonical" href="{{ $seoCanonicalUrl }}">
	<meta property="og:type" content="{{ $seoOgTypeValue }}">
	<meta property="og:locale" content="ar_EG">
	<meta property="og:title" content="{{ e(strip_tags((string) $seoPageTitle)) }}">
	@if ($seoDesc)
	<meta property="og:description" content="{{ $seoDesc }}">
	@endif
	@if ($seoImage)
	<meta property="og:image" content="{{ $seoImage }}">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	@endif
	<meta property="og:url" content="{{ $seoCanonicalUrl }}">
	<meta name="twitter:card" content="{{ $seoImage ? 'summary_large_image' : 'summary' }}">
	<meta name="twitter:title" content="{{ e(strip_tags((string) $seoPageTitle)) }}">
	@if ($seoDesc)
	<meta name="twitter:description" content="{{ $seoDesc }}">
	@endif
	@if ($seoImage)
	<meta name="twitter:image" content="{{ $seoImage }}">
	@endif
	@if (! empty($jsonLd) && is_array($jsonLd))
	{!! \App\Utils\StorefrontStructuredData::scriptTags($jsonLd) !!}
	@endif
	@stack('meta')
	<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-16.png') }}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32.png') }}">
	<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('img/favicon-48.png') }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap"
		rel="stylesheet">
	<style>
	/* ============================================================
		DESIGN SYSTEM
		============================================================ */
	:root {
		--primary: #2D294E;
		--primary-light: #3d3868;
		--primary-dark: #1e1b35;
		--accent: #EA541A;
		--accent-dark: #c43e0e;
		--bg: #FFFFFF;
		--bg-soft: #F8F9FC;
		--text: #1a1a2e;
		--muted: #6b7280;
		--light: #9ca3af;
		--border: #e5e7eb;
		--success: #10b981;
		--warning: #f59e0b;
		--danger: #ef4444;
		--shadow-sm: 0 1px 4px rgba(45, 41, 78, .07);
		--shadow-md: 0 4px 20px rgba(45, 41, 78, .10);
		--shadow-lg: 0 10px 40px rgba(45, 41, 78, .14);
		--shadow-xl: 0 24px 64px rgba(45, 41, 78, .18);
		--r: 12px;
		--r-sm: 8px;
		--r-lg: 20px;
		--r-full: 9999px;
		--t: all .25s cubic-bezier(.4, 0, .2, 1);
		--font: 'Cairo', 'Tajawal', 'Noto Kufi Arabic', Tahoma, Arial, sans-serif;
	}

	/* ---- Reset ---- */
	*,
	*::before,
	*::after {
		box-sizing: border-box;
		margin: 0;
		padding: 0
	}

	html {
		direction: rtl;
		scroll-behavior: smooth;
		width: 100%;
		max-width: 100%;
		overflow-x: hidden;
	}

	body {
		font-family: var(--font);
		background: var(--bg);
		color: var(--text);
		line-height: 1.6;
		overflow-x: hidden;
		width: 100%;
		max-width: 100%;
		position: relative;
	}

	a {
		text-decoration: none;
		color: inherit;
		transition: var(--t)
	}

	img {
		max-width: 100%;
		display: block
	}

	ul {
		list-style: none
	}

	button {
		cursor: pointer;
		font-family: var(--font);
		border: none;
		outline: none
	}

	input,
	select {
		font-family: var(--font);
		outline: none
	}

	/* ---- Layout ---- */
	.container {
		max-width: 1280px;
		margin: 0 auto;
		padding: 0 24px
	}

	.section {
		padding: 72px 0
	}

	.section-sm {
		padding: 44px 0
	}

	/* ---- Buttons ---- */
	.btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		padding: 13px 26px;
		border-radius: var(--r-sm);
		font-weight: 700;
		font-size: .95rem;
		font-family: var(--font);
		transition: var(--t);
		cursor: pointer;
		border: 2px solid transparent;
		white-space: nowrap
	}

	.btn-primary {
		background: var(--accent);
		color: #fff;
		border-color: var(--accent)
	}

	.btn-primary:hover {
		background: var(--accent-dark);
		border-color: var(--accent-dark);
		transform: translateY(-2px);
		box-shadow: 0 8px 28px rgba(234, 84, 26, .38)
	}

	.btn-outline-light {
		background: transparent;
		color: #fff;
		border-color: rgba(255, 255, 255, .55)
	}

	.btn-outline-light:hover {
		background: #fff;
		color: var(--primary)
	}

	.btn-lg {
		padding: 15px 36px;
		font-size: 1rem
	}

	/* ---- Section headers ---- */
	.sec-head {
		margin-bottom: 40px
	}

	.sec-head-row {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		margin-bottom: 40px
	}

	.sec-title {
		font-size: 2rem;
		font-weight: 800;
		color: var(--primary);
		line-height: 1.2
	}

	.sec-title span {
		color: var(--accent)
	}

	.sec-sub {
		color: var(--muted);
		margin-top: 6px;
		font-size: .95rem
	}

	.view-all {
		color: var(--accent);
		font-weight: 700;
		font-size: .875rem;
		display: flex;
		align-items: center;
		gap: 5px;
		transition: var(--t);
		white-space: nowrap
	}

	.view-all:hover {
		gap: 9px
	}

	/* auth theme layout */
	.auth-card {
		max-width: 620px;
		margin: 0 auto;
		background: #fff;
		border: 1px solid var(--border);
		border-radius: var(--r);
		box-shadow: var(--shadow-md);
		padding: 24px;
	}

	.auth-title {
		margin: 0 0 8px;
		color: var(--primary);
		font-size: 28px;
	}

	.auth-sub {
		margin: 0 0 18px;
		color: var(--muted);
		font-size: 14px;
	}

	label {
		display: block;
		font-weight: 700;
		margin-bottom: 6px;
	}

	input {
		width: 100%;
		border: 1px solid var(--border);
		border-radius: var(--r-sm);
		padding: 11px 12px;
		margin-bottom: 14px;
		font-size: 14px;
	}

	.row {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 12px;
	}

	.actions {
		display: flex;
		gap: 8px;
		flex-wrap: wrap;
		margin-top: 6px;
	}

	.alert {
		padding: 10px 12px;
		border-radius: 8px;
		margin-bottom: 12px;
		font-size: 14px;
	}

	.alert.success {
		background: #dcfce7;
		color: #166534;
	}

	.alert.error {
		background: #fee2e2;
		color: #991b1b;
	}

	.auth-validation-summary {
		border: 1px solid #fecaca;
	}

	.auth-validation-summary__title {
		font-weight: 800;
		margin-bottom: 6px;
	}

	.auth-validation-summary__hint {
		margin: 0 0 8px;
		opacity: .95;
		font-size: 13px;
		line-height: 1.45;
	}

	.auth-validation-summary__list {
		margin: 0;
		padding-inline-start: 1.1rem;
		line-height: 1.55;
		font-size: 13px;
	}

	.auth-field-error {
		margin: -8px 0 14px;
		font-size: 13px;
		color: #991b1b;
		font-weight: 600;
		line-height: 1.4;
	}

	input.auth-input-error {
		border-color: #dc2626;
		box-shadow: 0 0 0 1px rgba(220, 38, 38, 0.15);
	}

	@media (max-width: 700px) {
		.row {
			grid-template-columns: 1fr;
		}

		.auth-title {
			font-size: 23px;
		}
	}


	/* ============================================================
   ANNOUNCEMENT BAR
   ============================================================ */
	.announce {
		background: var(--primary);
		color: rgba(255, 255, 255, .85);
		padding: 9px 0;
		font-size: .82rem
	}

	.announce .container {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px
	}

	.announce a {
		color: var(--accent);
		font-weight: 700
	}

	.announce-links {
		display: flex;
		gap: 18px
	}

	.announce-links a {
		color: rgba(255, 255, 255, .7);
		transition: var(--t)
	}

	.announce-links a:hover {
		color: #fff
	}

	/* ============================================================
   HEADER
   ============================================================ */
	.site-header {
		background: #fff;
		box-shadow: 0 2px 20px rgba(0, 0, 0, .055);
		position: sticky;
		top: 0;
		z-index: 90
	}

	.header-inner {
		display: flex;
		align-items: center;
		gap: 20px;
		padding: 14px 0
	}

	/* Logo */
	.logo {
		display: flex;
		align-items: center;
		gap: 11px;
		flex-shrink: 0
	}

	.logo-img {
		width: 110px;
		height: 80px;
		object-fit: contain;
		display: block;
	}

	.logo-icon {
		width: 46px;
		height: 46px;
		background: linear-gradient(135deg, var(--primary), var(--primary-light));
		border-radius: 11px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 1.35rem;
		color: #fff;
		box-shadow: 0 4px 14px rgba(45, 41, 78, .28);
		flex-shrink: 0
	}

	.logo-name {
		font-size: 1.05rem;
		font-weight: 800;
		color: var(--primary);
		line-height: 1.15
	}

	.logo-name span {
		color: var(--accent)
	}

	.logo-sub {
		font-size: .68rem;
		color: var(--light);
		font-weight: 500;
		letter-spacing: .3px
	}

	/* Search (overflow must be visible so the suggestions dropdown is not clipped) */
	.header-search {
		flex: 1;
		display: flex;
		background: var(--bg-soft);
		border: 2px solid var(--border);
		border-radius: var(--r-full);
		overflow: visible;
		position: relative;
		z-index: 100;
		transition: var(--t)
	}

	.header-search:focus-within {
		border-color: var(--accent);
		box-shadow: 0 0 0 4px rgba(234, 84, 26, .1)
	}

	.search-cat {
		padding: 0 14px;
		background: #eef0f5;
		border: none;
		border-left: 2px solid var(--border);
		color: var(--muted);
		font-size: .82rem;
		cursor: pointer;
		white-space: nowrap
	}

	.search-input {
		flex: 1;
		padding: 11px 18px;
		background: transparent;
		border: none;
		font-size: .93rem;
		color: var(--text);
		margin-bottom: 0 !important;
	}

	.search-input::placeholder {
		color: var(--light)
	}

	.search-btn {
		padding: 15px;
		background: var(--accent);
		border: none;
		color: #fff;
		cursor: pointer;
		transition: var(--t);
		display: flex;
		align-items: center;
		border-radius: 40px;
	}

	.search-btn:hover {
		background: var(--accent-dark)
	}

	.search-btn svg {
		width: 18px;
		height: 18px;
		stroke-width: 2.5
	}

	.header-search-field {
		flex: 1;
		position: relative;
		min-width: 0;
		display: flex;
		align-items: stretch;
	}

	.header-search-field .search-input {
		width: 100%;
	}

	.store-search-suggestions {
		position: absolute;
		top: calc(100% + 6px);
		right: 0;
		left: 0;
		z-index: 5000;
		background: #fff;
		border: 1px solid var(--border);
		border-radius: var(--r-sm);
		box-shadow: 0 12px 40px rgba(0, 0, 0, .12);
		max-height: 360px;
		overflow-y: auto;
		text-align: right;
	}

	.store-search-suggestions[hidden] {
		display: none !important;
	}

	a.store-search-item {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		padding: 10px 14px;
		font-size: .88rem;
		color: var(--text);
		text-decoration: none;
		border-bottom: 1px solid var(--border);
	}

	a.store-search-item:last-child {
		border-bottom: none;
	}

	a.store-search-item:hover {
		background: var(--bg-soft);
	}

	.store-search-item-meta {
		font-size: .72rem;
		color: var(--muted);
		flex-shrink: 0;
	}

	.store-search-item-name {
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	/* Header Actions */
	.header-actions {
		display: flex;
		align-items: center;
		gap: 2px;
		flex-shrink: 0
	}

	.h-action {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 2px;
		padding: 8px 11px;
		border-radius: var(--r-sm);
		color: var(--text);
		font-size: .7rem;
		font-weight: 600;
		transition: var(--t);
		background: none;
		border: none;
		cursor: pointer;
		font-family: var(--font);
		position: relative;
		white-space: nowrap
	}

	.h-action:hover {
		color: var(--accent);
		background: var(--bg-soft)
	}

	.h-action svg {
		width: 21px;
		height: 21px
	}

	.mob-menu-toggle {
		display: none;
	}

	.h-badge {
		position: absolute;
		top: 3px;
		left: 4px;
		background: var(--accent);
		color: #fff;
		font-size: .62rem;
		font-weight: 800;
		width: 17px;
		height: 17px;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		border: 2px solid #fff
	}

	.account-dropdown {
		position: relative;
		z-index: 230;
	}

	.account-toggle {
		min-width: 76px;
	}

	.account-menu {
		position: absolute;
		top: calc(100% + 8px);
		right: 0;
		min-width: 190px;
		background: #fff;
		border: 1px solid var(--border);
		border-radius: 12px;
		box-shadow: var(--shadow-md);
		padding: 6px;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transform: translateY(6px);
		transition: var(--t);
		z-index: 220;
	}

	.account-dropdown:hover .account-menu,
	.account-dropdown:focus-within .account-menu,
	.account-dropdown.is-open .account-menu {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
		transform: translateY(0);
	}

	@media (hover: none),
	(pointer: coarse) {

		/* Touch devices: rely on click toggle, not hover */
		.account-dropdown:hover .account-menu {
			opacity: 0;
			visibility: hidden;
			pointer-events: none;
			transform: translateY(6px);
		}

		.account-dropdown.is-open .account-menu,
		.account-dropdown:focus-within .account-menu {
			opacity: 1;
			visibility: visible;
			pointer-events: auto;
			transform: translateY(0);
		}
	}

	.account-menu a,
	.account-menu button {
		width: 100%;
		display: flex;
		align-items: center;
		gap: 8px;
		padding: 9px 10px;
		border-radius: 8px;
		border: none;
		background: transparent;
		color: var(--text);
		text-decoration: none;
		font-size: .82rem;
		font-weight: 700;
		font-family: var(--font);
		cursor: pointer;
		text-align: right;
	}

	.account-menu a:hover,
	.account-menu button:hover {
		background: var(--bg-soft);
		color: var(--accent);
	}

	/* ============================================================
   MAIN NAV
   ============================================================ */
	.main-nav {
		background: var(--primary);
		border-top: 1px solid rgba(255, 255, 255, .07)
	}

	.nav-inner {
		display: flex;
		align-items: stretch
	}

	/* All-categories button */
	.nav-cats-btn {
		display: flex;
		align-items: center;
		gap: 9px;
		padding: 13px 20px;
		background: var(--accent);
		color: #fff;
		font-weight: 700;
		font-size: .88rem;
		cursor: pointer;
		transition: var(--t);
		border: none;
		font-family: var(--font);
		white-space: nowrap;
		flex-shrink: 0
	}

	.nav-cats-btn:hover {
		background: var(--accent-dark)
	}

	.nav-cats-btn svg {
		width: 17px;
		height: 17px;
		stroke-width: 2.5
	}

	.nav-links {
		display: flex;
		align-items: stretch
	}

	.nav-link {
		display: flex;
		align-items: center;
		gap: 5px;
		padding: 13px 15px;
		color: rgba(255, 255, 255, .82);
		font-size: .86rem;
		font-weight: 500;
		transition: var(--t);
		white-space: nowrap;
		position: relative
	}

	.nav-link:hover {
		color: #fff;
		background: rgba(255, 255, 255, .07)
	}

	.nav-link.active {
		color: var(--accent)
	}

	.nav-link::after {
		content: '';
		position: absolute;
		bottom: 0;
		right: 0;
		left: 0;
		height: 2px;
		background: var(--accent);
		transform: scaleX(0);
		transition: var(--t)
	}

	.nav-link:hover::after,
	.nav-link.active::after {
		transform: scaleX(1)
	}

	.nav-link-hot {
		color: var(--accent) !important;
		font-weight: 700
	}

	/* Mega Menu */
	.mega-wrap {
		position: relative
	}

	.mega-menu {
		position: absolute;
		top: 100%;
		right: 0;
		width: 820px;
		background: #fff;
		box-shadow: var(--shadow-xl);
		border-radius: 0 0 var(--r) var(--r);
		display: none;
		z-index: 200;
		border-top: 3px solid var(--accent)
	}

	.mega-menu.open {
		display: flex
	}

	.mega-sidebar {
		width: 250px;
		background: var(--bg-soft);
		padding: 14px 0;
		border-left: 1px solid var(--border);
		flex-shrink: 0;
		overflow-y: auto;
		max-height: min(70vh, 560px);
	}

	.mega-sitem {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 12px 18px;
		font-size: .875rem;
		color: var(--text);
		cursor: pointer;
		transition: var(--t)
	}

	.mega-sitem:hover,
	.mega-sitem.active {
		color: var(--accent);
		background: #fff
	}

	.mega-content {
		flex: 1;
		padding: 24px
	}

	.mega-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 10px
	}

	.mega-content-title {
		font-size: .75rem;
		font-weight: 700;
		color: var(--muted);
		text-transform: uppercase;
		letter-spacing: .5px;
		margin: 0 0 14px;
		line-height: 1.35
	}

	.mega-view-all {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		margin-top: 14px;
		padding: 10px 14px;
		font-size: .82rem;
		font-weight: 800;
		color: var(--accent);
		text-decoration: none;
		border-radius: var(--r-sm);
		border: 1px solid rgba(234, 84, 26, .35);
		transition: var(--t)
	}

	.mega-view-all:hover {
		background: rgba(234, 84, 26, .08)
	}

	.mega-sitem-ico {
		width: 34px;
		height: 34px;
		border-radius: 10px;
		overflow: hidden;
		background: #fff;
		border: 1px solid #ececf3;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		line-height: 1;
		padding: 3px;
	}

	.mega-sitem-ico--emoji {
		font-size: 1.05rem;
		border: none;
		background: transparent;
		padding: 0;
	}

	.mega-cat-img,
	.mega-sub-img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		display: block;
	}

	.mega-cat-name,
	.mega-sub-name {
		min-width: 0;
		line-height: 1.35;
	}

	.mega-cat-group {
		border-bottom: 1px solid var(--border);
	}

	.mega-cat-toggle {
		width: 100%;
		border: none;
		background: transparent;
		text-align: inherit;
		font: inherit;
		justify-content: space-between;
	}

	.mega-cat-label {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		flex: 1;
		min-width: 0;
	}

	.mega-chevron {
		display: inline-flex;
		flex-shrink: 0;
		transition: transform .32s ease, color .32s ease;
		font-size: 1.1rem;
		color: var(--muted);
		margin-inline-start: 6px;
	}

	.mega-cat-toggle--open .mega-chevron {
		transform: rotate(90deg);
		color: var(--accent);
	}

	.mega-sub-list {
		display: grid;
		grid-template-rows: 0fr;
		opacity: 0;
		background: #fff;
		border-top: 1px solid transparent;
		transform: translateY(-6px);
		filter: blur(1px);
		transition: grid-template-rows .7s cubic-bezier(.16, 1, .3, 1), opacity .55s ease, border-color .4s ease, transform .7s cubic-bezier(.16, 1, .3, 1), filter .55s ease;
	}

	.mega-sub-list-inner {
		overflow: hidden;
		min-height: 0;
	}

	.mega-sub-list.is-open {
		grid-template-rows: 1fr;
		opacity: 1;
		border-top-color: var(--border);
		transform: translateY(0);
		filter: blur(0);
	}

	.mega-sub-item {
		display: flex;
		align-items: center;
		gap: 10px;
		width: 100%;
		border: none;
		background: transparent;
		text-align: inherit;
		padding: 10px 18px 10px 24px;
		font-size: .82rem;
		font-weight: 500;
		color: var(--text);
		cursor: pointer;
		transition: var(--t);
		border-bottom: 1px solid #f0f0f5;
		opacity: 0;
		transform: translateX(16px);
	}

	.mega-sub-list.is-open.is-animating .mega-sub-item {
		animation: mega-sub-cascade .75s cubic-bezier(.16, 1, .3, 1) forwards;
		animation-delay: calc(var(--mega-stagger, 0) * 90ms + 120ms);
	}

	.mega-sub-list.is-open:not(.is-animating) .mega-sub-item {
		opacity: 1;
		transform: none;
	}

	@keyframes mega-sub-cascade {
		0% {
			opacity: 0;
			transform: translateX(18px) translateY(6px);
			filter: blur(1.5px);
		}

		100% {
			opacity: 1;
			transform: none;
			filter: blur(0);
		}
	}

	.mega-sub-thumb {
		width: 28px;
		height: 28px;
		border-radius: 8px;
		overflow: hidden;
		background: var(--bg-soft);
		border: 1px solid #ececf3;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		padding: 2px;
	}

	.mega-sub-item:last-child {
		border-bottom: none;
	}

	.mega-sub-item--parent {
		font-weight: 700;
		color: var(--accent);
	}

	.mega-sub-item:hover,
	.mega-sub-item.active {
		background: var(--bg-soft);
		color: var(--accent);
	}

	@media (prefers-reduced-motion: reduce) {

		.mega-sub-list,
		.mega-chevron {
			transition: none;
		}

		.mega-sub-list.is-open.is-animating .mega-sub-item {
			animation: none;
			opacity: 1;
			transform: none;
			filter: none;
		}
	}

	.mega-item {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 11px 12px;
		border-radius: var(--r-sm);
		transition: var(--t);
		font-size: .855rem;
		color: var(--text)
	}

	.mega-item:hover {
		background: var(--bg-soft);
		color: var(--accent)
	}

	.mega-icon {
		width: 38px;
		height: 38px;
		border-radius: 8px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 1.15rem;
		flex-shrink: 0
	}

	.mega-item.mega-item--product {
		flex-direction: column;
		align-items: stretch;
		text-align: center;
		gap: 8px;
		padding: 10px 8px;
		text-decoration: none;
		border: 1px solid transparent
	}

	.mega-item.mega-item--product:hover {
		border-color: var(--border);
		background: #fff
	}

	.mega-pthumb {
		width: 100%;
		aspect-ratio: 1;
		background: var(--bg-soft);
		border-radius: 8px;
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: hidden
	}

	.mega-pthumb img {
		width: 78%;
		height: 78%;
		object-fit: contain
	}

	.mega-pmeta {
		display: flex;
		flex-direction: column;
		gap: 4px;
		min-width: 0;
		text-align: center
	}

	.mega-pname {
		font-size: .78rem;
		font-weight: 700;
		line-height: 1.3;
		color: var(--text);
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden
	}

	.mega-pprice {
		font-size: .8rem;
		font-weight: 800;
		color: var(--accent)
	}

	/* ============================================================
   HERO
   ============================================================ */
	.hero {
		background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 55%, #3d3868 100%);
		overflow: hidden;
		position: relative;
	}

	.hero::before {
		content: '';
		position: absolute;
		top: -15%;
		right: -5%;
		width: 580px;
		height: 580px;
		border-radius: 50%;
		background: rgba(255, 255, 255, .025);
		pointer-events: none
	}

	.hero::after {
		content: '';
		position: absolute;
		bottom: -20%;
		left: 5%;
		width: 320px;
		height: 320px;
		border-radius: 50%;
		background: rgba(234, 84, 26, .07);
		pointer-events: none
	}

	.hero-inner {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 40px;
		align-items: center;
		padding: 68px 0 60px;
		position: relative;
		z-index: 1
	}

	.hero-slides {
		position: relative;
	}

	.hero-slide {
		display: none;
	}

	.hero-slide.active {
		display: block;
	}

	.hero-dots-wrap {
		position: relative;
		z-index: 1;
		margin-top: -42px;
		padding-bottom: 24px;
	}

	/* Hero Content */
	.hero-content {
		color: #fff
	}

	.hero-badge {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		background: rgba(234, 84, 26, .18);
		color: var(--accent);
		padding: 6px 15px;
		border-radius: var(--r-full);
		font-size: .83rem;
		font-weight: 700;
		border: 1px solid rgba(234, 84, 26, .3);
		margin-bottom: 20px
	}

	.hero-title {
		font-size: 2.85rem;
		font-weight: 900;
		line-height: 1.18;
		margin-bottom: 18px
	}

	.hero-title span {
		color: var(--accent)
	}

	.hero-desc {
		font-size: 1rem;
		color: rgba(255, 255, 255, .72);
		margin-bottom: 34px;
		line-height: 1.85;
		max-width: 480px
	}

	.hero-actions {
		display: flex;
		gap: 14px;
		flex-wrap: wrap
	}

	.hero-stats {
		display: flex;
		gap: 30px;
		margin-top: 42px;
		padding-top: 34px;
		border-top: 1px solid rgba(255, 255, 255, .13)
	}

	.h-stat-num {
		font-size: 1.55rem;
		font-weight: 800;
		color: var(--accent)
	}

	.h-stat-lbl {
		font-size: .78rem;
		color: rgba(255, 255, 255, .55);
		margin-top: 2px
	}

	.hero-dots {
		display: flex;
		gap: 8px;
		margin-top: 28px
	}

	.hero-dot {
		width: 8px;
		height: 8px;
		border-radius: 50%;
		background: rgba(255, 255, 255, .28);
		cursor: pointer;
		transition: var(--t);
		border: none
	}

	.hero-dot.active {
		width: 26px;
		border-radius: 4px;
		background: var(--accent)
	}

	/* Hero Visual */
	.hero-visual {
		position: relative;
		display: flex;
		align-items: center;
		justify-content: center
	}

	.hero-glow {
		position: absolute;
		width: 380px;
		height: 380px;
		border-radius: 50%;
		background: rgba(255, 255, 255, .04);
		border: 1px solid rgba(255, 255, 255, .08)
	}

	.hero-img {
		width: 100%;
		max-width: 430px;
		filter: drop-shadow(0 24px 64px rgba(0, 0, 0, .45));
		animation: float 3.5s ease-in-out infinite;
		position: relative;
		z-index: 1
	}

	@keyframes float {

		0%,
		100% {
			transform: translateY(0)
		}

		50% {
			transform: translateY(-14px)
		}
	}

	/* Floating badges */
	.float-badge {
		position: absolute;
		background: #fff;
		border-radius: var(--r);
		padding: 11px 15px;
		box-shadow: var(--shadow-lg);
		display: flex;
		align-items: center;
		gap: 10px;
		font-size: .83rem;
		z-index: 2;
		animation: fbFloat 3s ease-in-out infinite
	}

	.fb1 {
		bottom: 14%;
		right: -18px;
		animation-delay: 0s
	}

	.fb2 {
		top: 12%;
		left: -18px;
		animation-delay: 1.6s
	}

	@keyframes fbFloat {

		0%,
		100% {
			transform: translateY(0) rotate(-1deg)
		}

		50% {
			transform: translateY(-9px) rotate(1deg)
		}
	}

	.fb-icon {
		width: 34px;
		height: 34px;
		border-radius: 8px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 1rem;
		flex-shrink: 0
	}

	.fb-strong {
		display: block;
		font-size: .88rem;
		font-weight: 700;
		color: var(--primary)
	}

	.fb-small {
		font-size: .72rem;
		color: var(--muted)
	}

	/* ============================================================
   CATEGORIES
   ============================================================ */
	.cats-section {
		background: var(--bg-soft);
		overflow: visible;
	}

	.cats-section .container {
		overflow: visible;
	}

	.cats-grid {
		display: grid;
		grid-template-columns: repeat(6, 1fr);
		gap: 18px
	}

	.cat-card {
		background: #fff;
		border-radius: var(--r);
		padding: 22px 14px;
		text-align: center;
		transition: var(--t);
		cursor: pointer;
		border: 2px solid transparent;
		box-shadow: var(--shadow-sm)
	}

	.cat-card:hover {
		border-color: var(--accent);
		transform: translateY(-6px);
		box-shadow: var(--shadow-lg)
	}

	@media (hover: none),
	(pointer: coarse) {

		.cat-card:hover,
		.cat-card:active {
			transform: none;
			border-color: transparent;
			box-shadow: var(--shadow-sm);
		}

		.cat-card:hover .cat-icon {
			transform: none;
		}
	}

	.cat-icon {
		width: 132px;
		height: 132px;
		border-radius: var(--r);
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 2.4rem;
		margin: 0 auto 14px;
		transition: var(--t)
	}

	.cat-icon--image {
		padding: 6px;
		overflow: hidden;
	}

	.cat-icon-img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		border-radius: calc(var(--r) - 4px);
	}

	.cat-card:hover .cat-icon {
		transform: scale(1.1)
	}

	.cat-name {
		font-weight: 700;
		font-size: .875rem;
		color: var(--text);
		margin-bottom: 4px
	}

	.cat-count {
		font-size: .72rem;
		color: var(--muted)
	}

	.cat-subs {
		display: none;
	}

	.cat-subs-inner {
		min-height: 0;
		overflow: hidden;
	}

	.cat-sub-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		width: 100%;
		padding: 12px 14px;
		border-bottom: 1px solid #ececf3;
		color: var(--text);
		font-weight: 600;
		font-size: .9rem;
		text-decoration: none;
		background: #fff;
	}

	.cat-sub-row:last-child {
		border-bottom: none;
	}

	.cat-sub-thumb {
		width: 88px;
		height: 88px;
		border-radius: 12px;
		background: var(--bg-soft);
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: hidden;
		flex-shrink: 0;
		padding: 5px;
	}

	.cat-sub-img {
		width: 100%;
		height: 100%;
		object-fit: contain;
	}

	.cat-sub-name {
		flex: 1;
		min-width: 0;
	}

	.cat-sub-count {
		flex-shrink: 0;
		font-size: .75rem;
		font-weight: 600;
		color: var(--muted);
	}

	.cat-sub-row--all {
		font-weight: 700;
		color: var(--primary);
	}

	.cat-subs-head {
		display: none;
	}

	.cat-subs-list {
		display: flex;
		flex-direction: column;
	}

	.cats-grid .cat-card--has-subs {
		transition: transform .38s cubic-bezier(.22, 1, .36, 1), box-shadow .38s ease, border-color .38s ease, background .38s ease;
	}

	.cats-grid .cat-card--has-subs.is-open {
		position: relative;
		z-index: 2;
		transform: scale(1.04);
		border-color: var(--accent);
		background: #fff;
		box-shadow: none;
	}

	.cats-grid .cat-card--has-subs.is-open:hover,
	.cats-grid .cat-card--has-subs.is-open:active {
		transform: scale(1.04);
		border-color: var(--accent);
		box-shadow: none;
	}

	.cats-grid .cat-card--has-subs.is-open .cat-icon {
		transform: scale(1.05);
		transition: transform .38s cubic-bezier(.22, 1, .36, 1);
	}

	.cats-grid .cat-subs {
		display: none;
		grid-column: 1 / -1;
		grid-template-rows: 0fr;
		opacity: 0;
		background: #fff;
		border: 1px solid transparent;
		border-radius: 14px;
		overflow: hidden;
		box-shadow: none;
		transform: translateY(-14px) scale(.985);
		filter: blur(2px);
	}

	.cats-grid .cat-subs.is-mounted {
		display: grid;
		transition: grid-template-rows .9s cubic-bezier(.16, 1, .3, 1), opacity .75s ease, transform .9s cubic-bezier(.16, 1, .3, 1), border-color .55s ease, box-shadow .55s ease, filter .75s ease;
	}

	.cats-grid .cat-subs.is-open {
		grid-template-rows: 1fr;
		opacity: 1;
		border-color: var(--border);
		box-shadow: var(--shadow-sm);
		transform: translateY(0) scale(1);
		filter: blur(0);
	}

	.cats-grid .cat-subs .cat-subs-inner {
		display: flex;
		flex-direction: column;
		background: #fff;
	}

	.cats-grid .cat-subs-head {
		display: flex;
		align-items: center;
		gap: 14px;
		padding: 14px 16px 12px;
		border-bottom: 1px solid #ececf3;
		background: var(--bg-soft);
		opacity: 0;
		transform: translateY(-12px) scale(.96);
	}

	.cats-grid .cat-subs.is-animating .cat-subs-head,
	.cats-grid .cat-subs.is-animating .cat-sub-row {
		animation: cat-sub-cascade 1s cubic-bezier(.16, 1, .3, 1) forwards;
		animation-delay: calc(var(--cat-stagger, 0) * 130ms + 220ms);
	}

	.cats-grid .cat-subs-head-icon {
		width: 112px;
		height: 112px;
		border-radius: 14px;
		background: #fff;
		border: 1px solid var(--border);
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: hidden;
		flex-shrink: 0;
		padding: 6px;
	}

	.cats-grid .cat-subs-head-img {
		width: 100%;
		height: 100%;
		object-fit: contain;
	}

	.cats-grid .cat-subs-head-meta {
		flex: 1;
		min-width: 0;
	}

	.cats-grid .cat-subs-head-name {
		font-weight: 800;
		font-size: 1rem;
		color: var(--text);
		line-height: 1.3;
		margin-bottom: 4px;
	}

	.cats-grid .cat-subs-head-count {
		font-size: .78rem;
		font-weight: 600;
		color: var(--muted);
	}

	.cats-grid .cat-subs-head-all {
		flex-shrink: 0;
		font-size: .8rem;
		font-weight: 700;
		color: var(--accent);
		text-decoration: none;
		padding: 8px 10px;
		border-radius: 999px;
		background: #fff;
		border: 1px solid var(--border);
	}

	.cats-grid .cat-subs-list {
		display: grid;
		grid-template-columns: repeat(6, minmax(0, 1fr));
		gap: 12px;
		padding: 14px;
		background: #fff;
	}

	.cats-grid .cat-subs-list .cat-sub-row {
		flex-direction: column;
		align-items: center;
		justify-content: flex-start;
		gap: 8px;
		text-align: center;
		padding: 14px 10px;
		border: 1px solid #ececf3;
		border-radius: 12px;
		background: #fff;
		opacity: 0;
		transform: translateY(16px) scale(.96);
		filter: blur(1.5px);
		transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease, background .2s ease;
	}

	.cats-grid .cat-subs.is-open:not(.is-animating) .cat-subs-list .cat-sub-row {
		opacity: 1;
		transform: none;
		filter: none;
	}

	.cats-grid .cat-subs.is-open:not(.is-animating) .cat-subs-head {
		opacity: 1;
		transform: none;
	}

	.cats-grid .cat-subs-list .cat-sub-row:hover {
		border-color: var(--accent);
		box-shadow: var(--shadow-sm);
		transform: translateY(-2px);
	}

	.cats-grid .cat-subs-list .cat-sub-row:last-child {
		border-bottom: 1px solid #ececf3;
	}

	.cats-grid .cat-subs-list .cat-sub-thumb {
		width: 96px;
		height: 96px;
		margin: 0 auto;
	}

	.cats-grid .cat-subs-list .cat-sub-name {
		flex: none;
		width: 100%;
		font-size: .82rem;
		line-height: 1.35;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	.cats-grid .cat-subs-list .cat-sub-count {
		font-size: .7rem;
	}

	@keyframes cat-sub-cascade {
		0% {
			opacity: 0;
			transform: translateY(18px) scale(.94);
			filter: blur(2px);
		}

		60% {
			opacity: 1;
			filter: blur(0);
		}

		100% {
			opacity: 1;
			transform: translateY(0) scale(1);
			filter: blur(0);
		}
	}

	@media (max-width: 1024px) {
		.cats-grid .cat-subs-list {
			grid-template-columns: repeat(3, minmax(0, 1fr));
		}
	}

	@media (prefers-reduced-motion: reduce) {

		.cats-grid .cat-card--has-subs,
		.cats-grid .cat-card--has-subs.is-open .cat-icon,
		.cats-grid .cat-subs.is-mounted {
			transition: none;
		}

		.cats-grid .cat-card--has-subs.is-open {
			transform: none;
		}

		.cats-grid .cat-subs.is-animating .cat-subs-head,
		.cats-grid .cat-subs.is-animating .cat-sub-row {
			animation: none;
			opacity: 1;
			transform: none;
			filter: none;
		}
	}

	/* ============================================================
   PRODUCTS GRID
   ============================================================ */
	.products-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 22px
	}

	.prod-card {
		background: #fff;
		border-radius: var(--r);
		overflow: hidden;
		box-shadow: var(--shadow-sm);
		border: 1px solid #f0f0f8;
		transition: var(--t);
		position: relative
	}

	.prod-card:hover {
		box-shadow: var(--shadow-lg);
		transform: translateY(-7px);
		border-color: transparent
	}

	.prod-img-wrap {
		position: relative;
		overflow: hidden;
		background: var(--bg-soft);
		aspect-ratio: 1;
		display: flex;
		align-items: center;
		justify-content: center
	}

	.prod-img-link {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		height: 100%;
		text-decoration: none;
		color: inherit
	}

	.prod-img {
		width: 80%;
		aspect-ratio: 1;
		object-fit: contain;
		transition: transform .4s ease
	}

	.prod-card:hover .prod-img {
		transform: scale(1.07)
	}

	.prod-info .pa-cart {
		width: 100%;
		flex: none;
		margin-bottom: 8px
	}

	/* Badges */
	.prod-badges {
		position: absolute;
		top: 11px;
		right: 11px;
		display: flex;
		flex-direction: column;
		gap: 5px;
		z-index: 1
	}

	.badge-disc {
		background: var(--accent);
		color: #fff;
		font-size: .7rem;
		font-weight: 800;
		padding: 3px 9px;
		border-radius: var(--r-full)
	}

	.badge-new {
		background: var(--success);
		color: #fff;
		font-size: .7rem;
		font-weight: 800;
		padding: 3px 9px;
		border-radius: var(--r-full)
	}

	.badge-hot {
		background: var(--warning);
		color: #fff;
		font-size: .7rem;
		font-weight: 800;
		padding: 3px 9px;
		border-radius: var(--r-full)
	}

	/* Quick actions (slide up) */
	.prod-actions {
		position: absolute;
		bottom: -52px;
		right: 0;
		left: 0;
		padding: 10px 12px;
		background: #fff;
		display: flex;
		gap: 7px;
		transition: var(--t);
		z-index: 2
	}

	.prod-card:hover .prod-actions {
		bottom: 0
	}

	.pa-cart {
		flex: 1;
		padding: 9px 6px;
		background: var(--accent);
		color: #fff;
		border: none;
		border-radius: var(--r-sm);
		font-size: .8rem;
		font-weight: 700;
		cursor: pointer;
		font-family: var(--font);
		transition: var(--t);
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 5px
	}

	.pa-cart:hover {
		background: var(--accent-dark)
	}

	.pa-icon {
		width: 34px;
		height: 34px;
		flex-shrink: 0;
		border: none;
		border-radius: var(--r-sm);
		background: var(--bg-soft);
		color: var(--muted);
		cursor: pointer;
		transition: var(--t);
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: .95rem
	}

	.pa-icon:hover {
		background: var(--primary);
		color: #fff
	}

	.pa-wish:hover {
		background: #fee2e2;
		color: var(--danger)
	}

	/* Info */
	.prod-info {
		padding: 14px 16px
	}

	.prod-brand {
		font-size: .72rem;
		color: var(--muted);
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: .4px;
		margin-bottom: 5px
	}

	.prod-name {
		font-size: .91rem;
		font-weight: 600;
		color: var(--text);
		margin-bottom: 9px;
		line-height: 1.4;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden
	}

	.prod-name a {
		color: inherit;
		text-decoration: none
	}

	.prod-name a:hover {
		color: var(--accent)
	}

	.stars-row {
		display: flex;
		align-items: center;
		gap: 5px;
		margin-bottom: 9px;
		font-size: .82rem
	}

	.stars {
		color: var(--warning)
	}

	.rev-count {
		color: var(--light);
		font-size: .75rem
	}

	.price-row {
		display: flex;
		align-items: center;
		gap: 9px;
		flex-wrap: wrap
	}

	.price-now {
		font-size: 1.12rem;
		font-weight: 800;
		color: var(--accent)
	}

	.price-was {
		font-size: .82rem;
		color: var(--light);
		text-decoration: line-through
	}

	select.prod-variant {
		width: 100%;
		padding: 7px 9px;
		border: 1px solid var(--border);
		border-radius: 8px;
		font-size: .78rem;
		font-family: var(--font);
		background: #fff;
		color: var(--text);
		font-weight: 600
	}

	/* ============================================================
   FLASH DEALS
   ============================================================ */
	.flash-section {
		background: var(--primary)
	}

	.flash-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 16px;
		flex-wrap: wrap;
		margin-bottom: 30px
	}

	.flash-timer-wrap {
		display: flex;
		align-items: center;
		gap: 14px;
		flex-wrap: wrap;
	}

	.flash-timer-label {
		color: rgba(255, 255, 255, .6);
		font-size: .85rem;
	}

	.flash-title {
		font-size: 1.75rem;
		font-weight: 800;
		color: #fff;
		display: flex;
		align-items: center;
		gap: 11px
	}

	.flash-title-text {
		display: flex;
		flex-direction: column;
		gap: 4px;
		line-height: 1.2;
	}

	.flash-entity {
		display: block;
		font-size: .95rem;
		font-weight: 600;
		color: rgba(255, 255, 255, .82);
	}

	.flash-entity-chip {
		display: inline-block;
		margin-bottom: 8px;
		padding: 3px 10px;
		border-radius: 999px;
		background: rgba(234, 84, 26, .18);
		border: 1px solid rgba(234, 84, 26, .35);
		color: #ffd7c2;
		font-size: .72rem;
		font-weight: 700;
	}

	.flash-card-timer {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 6px;
		margin: 0 0 12px;
	}

	.flash-card-timer-label {
		font-size: .68rem;
		font-weight: 600;
		color: rgba(255, 255, 255, .65);
	}

	.flash-card-timer-clock {
		justify-content: center;
		gap: 4px;
	}

	.flash-card-timer .t-block {
		padding: 4px 7px;
		min-width: 36px;
	}

	.flash-card-timer .t-num {
		font-size: .95rem;
	}

	.flash-card-timer .t-lbl {
		font-size: .52rem;
	}

	.flash-card-timer .t-sep {
		font-size: .95rem;
	}

	.flash-icon {
		font-size: 1.85rem;
		animation: pulse 1.6s ease-in-out infinite
	}

	@keyframes pulse {

		0%,
		100% {
			transform: scale(1)
		}

		50% {
			transform: scale(1.22)
		}
	}

	.timer {
		display: flex;
		align-items: center;
		gap: 7px
	}

	.t-block {
		background: rgba(255, 255, 255, .1);
		border: 1px solid rgba(255, 255, 255, .18);
		border-radius: var(--r-sm);
		padding: 7px 13px;
		text-align: center;
		min-width: 54px
	}

	.t-num {
		font-size: 1.35rem;
		font-weight: 800;
		color: #fff;
		display: block;
		line-height: 1
	}

	.t-lbl {
		font-size: .62rem;
		color: rgba(255, 255, 255, .55);
		margin-top: 2px;
		display: block
	}

	.t-sep {
		color: var(--accent);
		font-size: 1.4rem;
		font-weight: 800
	}

	.flash-view-all {
		color: #fff;
		font-weight: 700;
		font-size: .875rem;
		display: inline-flex;
		align-items: center;
		gap: 5px;
		transition: var(--t);
		white-space: nowrap;
		opacity: .92;
	}

	.flash-view-all:hover {
		gap: 9px;
		opacity: 1;
		color: var(--accent);
	}

	.flash-scroll {
		overflow-x: auto;
		overflow-y: hidden;
		-webkit-overflow-scrolling: touch;
		scrollbar-width: thin;
		scrollbar-color: rgba(255, 255, 255, .35) transparent;
		padding-bottom: 6px;
		margin-inline: 0;
	}

	.flash-scroll::-webkit-scrollbar {
		height: 6px;
	}

	.flash-scroll::-webkit-scrollbar-thumb {
		background: rgba(255, 255, 255, .35);
		border-radius: 999px;
	}

	.flash-grid {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 18px
	}

	.flash-grid.flash-grid--single {
		grid-template-columns: minmax(0, 420px);
		justify-content: center;
	}

	.flash-grid.flash-grid--multi {
		grid-template-columns: repeat(2, minmax(0, 1fr));
	}

	.flash-grid.flash-grid--scroll {
		display: flex;
		flex-wrap: nowrap;
		gap: 16px;
		width: max-content;
		min-width: 100%;
	}

	.flash-grid.flash-grid--scroll .flash-card {
		flex: 0 0 auto;
		width: min(280px, 78vw);
	}

	.flash-grid.flash-grid--page {
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: 18px;
		width: 100%;
	}

	.flash-deals-page {
		min-height: 50vh;
	}

	.flash-card {
		background: rgba(255, 255, 255, .06);
		border: 1px solid rgba(255, 255, 255, .11);
		border-radius: var(--r);
		padding: 20px;
		text-align: center;
		transition: var(--t);
		cursor: pointer;
		position: relative
	}

	.flash-card:hover {
		background: rgba(255, 255, 255, .1);
		transform: translateY(-4px)
	}

	.flash-img {
		height: 200px;
		width: 100%;
		max-width: 240px;
		object-fit: contain;
		margin: 0 auto 14px;
		display: block
	}

	.flash-grid.flash-grid--single .flash-img {
		height: 260px;
		max-width: 320px;
	}

	.flash-name {
		color: #fff;
		font-size: .875rem;
		font-weight: 600;
		margin-bottom: 10px;
		line-height: 1.4;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden
	}

	.flash-prices {
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 9px;
		margin-bottom: 12px
	}

	.flash-now {
		color: var(--accent);
		font-size: 2rem;
		font-weight: 800
	}

	.flash-was {
		color: rgba(255, 255, 255, .45);
		font-size: 1.5rem;
		text-decoration: line-through
	}

	.flash-bar-wrap {
		background: rgba(255, 255, 255, .13);
		height: 5px;
		border-radius: 3px;
		overflow: hidden;
		margin-bottom: 5px
	}

	.flash-bar {
		height: 100%;
		background: var(--accent);
		border-radius: 3px
	}

	.flash-sold {
		font-size: .7rem;
		color: rgba(255, 255, 255, .55)
	}

	.flash-btn {
		width: 100%;
		padding: 9px;
		background: var(--accent);
		color: #fff;
		border: none;
		border-radius: var(--r-sm);
		font-weight: 700;
		font-size: .82rem;
		cursor: pointer;
		margin-top: 12px;
		transition: var(--t);
		font-family: var(--font)
	}

	.flash-btn:hover {
		background: var(--accent-dark)
	}

	/* ============================================================
   BRANDS
   ============================================================ */
	.brands-section {
		background: var(--bg-soft)
	}

	.brands-track {
		display: flex;
		gap: 16px;
		overflow-x: auto;
		padding-bottom: 4px;
		scrollbar-width: none
	}

	.brands-track::-webkit-scrollbar {
		display: none
	}

	.brand-tile {
		flex-shrink: 0;
		background: #fff;
		border: 1px solid var(--border);
		border-radius: var(--r);
		padding: 18px 30px;
		display: flex;
		align-items: center;
		justify-content: center;
		min-width: 140px;
		height: 76px;
		transition: var(--t);
		font-size: 1.05rem;
		font-weight: 800;
		color: var(--light)
	}

	.brand-tile:hover {
		border-color: var(--accent);
		color: var(--primary);
		transform: translateY(-3px);
		box-shadow: var(--shadow-md)
	}

	/* ============================================================
   OFFER BANNER
   ============================================================ */
	.offer-banner {
		background: linear-gradient(135deg, var(--accent) 0%, #ff7640 100%);
		border-radius: var(--r-lg);
		padding: 50px 52px;
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 36px;
		align-items: center;
		position: relative;
		overflow: hidden
	}

	.offer-banner::before {
		content: '';
		position: absolute;
		top: -55%;
		left: -15%;
		width: 420px;
		height: 420px;
		background: rgba(255, 255, 255, .055);
		border-radius: 50%;
		pointer-events: none
	}

	.offer-banner::after {
		content: '';
		position: absolute;
		bottom: -40%;
		right: -8%;
		width: 300px;
		height: 300px;
		background: rgba(255, 255, 255, .04);
		border-radius: 50%;
		pointer-events: none
	}

	.offer-content {
		color: #fff;
		position: relative;
		z-index: 1
	}

	.offer-tag {
		display: inline-block;
		background: rgba(255, 255, 255, .2);
		color: #fff;
		padding: 4px 14px;
		border-radius: var(--r-full);
		font-size: .78rem;
		font-weight: 800;
		margin-bottom: 16px;
		letter-spacing: .5px
	}

	.offer-title {
		font-size: 2.1rem;
		font-weight: 900;
		line-height: 1.2;
		margin-bottom: 12px
	}

	.offer-desc {
		font-size: .93rem;
		color: rgba(255, 255, 255, .84);
		margin-bottom: 28px;
		line-height: 1.75
	}

	.offer-btns {
		display: flex;
		gap: 12px;
		flex-wrap: wrap
	}

	.btn-dark {
		background: var(--primary);
		color: #fff;
		border-color: var(--primary)
	}

	.btn-dark:hover {
		background: var(--primary-light);
		transform: translateY(-2px);
		box-shadow: var(--shadow-md)
	}

	.btn-white-outline {
		background: transparent;
		color: #fff;
		border-color: rgba(255, 255, 255, .5)
	}

	.btn-white-outline:hover {
		background: #fff;
		color: var(--accent)
	}

	.offer-visual {
		display: flex;
		justify-content: center;
		align-items: center;
		position: relative;
		z-index: 1
	}

	.offer-visual img {
		max-height: 210px;
		filter: drop-shadow(0 20px 44px rgba(0, 0, 0, .3));
		animation: float 3.5s ease-in-out infinite 1s
	}

	/* ============================================================
   TESTIMONIALS
   ============================================================ */
	.testi-section {
		background: var(--bg-soft)
	}

	.testi-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 22px
	}

	.testi-card {
		background: #fff;
		border-radius: var(--r);
		padding: 28px;
		box-shadow: var(--shadow-sm);
		border: 1px solid #f0f0f8;
		transition: var(--t)
	}

	.testi-card:hover {
		box-shadow: var(--shadow-md);
		transform: translateY(-3px)
	}

	.testi-q {
		font-size: 2.4rem;
		color: var(--accent);
		opacity: .28;
		line-height: 1;
		margin-bottom: 8px
	}

	.testi-text {
		color: var(--muted);
		font-size: .875rem;
		line-height: 1.85;
		margin-bottom: 20px
	}

	.testi-author {
		display: flex;
		align-items: center;
		gap: 11px
	}

	.testi-av {
		width: 42px;
		height: 42px;
		border-radius: 50%;
		background: linear-gradient(135deg, var(--primary), var(--accent));
		display: flex;
		align-items: center;
		justify-content: center;
		color: #fff;
		font-weight: 800;
		font-size: .95rem;
		flex-shrink: 0
	}

	.testi-name {
		font-weight: 700;
		font-size: .875rem;
		color: var(--text)
	}

	.testi-loc {
		font-size: .72rem;
		color: var(--muted);
		margin-top: 2px
	}

	/* ============================================================
   NEWSLETTER
   ============================================================ */
	.news-section {
		background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
		padding: 72px 0;
		text-align: center
	}

	.news-title {
		font-size: 1.95rem;
		font-weight: 800;
		color: #fff;
		margin-bottom: 10px
	}

	.news-sub {
		color: rgba(255, 255, 255, .65);
		margin-bottom: 34px;
		font-size: .95rem
	}

	.news-form {
		display: flex;
		max-width: 460px;
		margin: 0 auto;
		background: #fff;
		border-radius: var(--r-full);
		overflow: hidden;
		box-shadow: var(--shadow-xl)
	}

	.news-input {
		flex: 1;
		padding: 13px 22px;
		border: none;
		background: transparent;
		font-size: .93rem;
		font-family: var(--font);
		color: var(--text)
	}

	.news-input::placeholder {
		color: var(--light)
	}

	.news-btn {
		padding: 13px 26px;
		background: var(--accent);
		color: #fff;
		border: none;
		font-weight: 700;
		cursor: pointer;
		font-family: var(--font);
		font-size: .88rem;
		transition: var(--t);
		white-space: nowrap
	}

	.news-btn:hover {
		background: var(--accent-dark)
	}

	/* ============================================================
   FOOTER
   ============================================================ */
	.site-footer {
		background: var(--primary-dark);
		color: rgba(255, 255, 255, .75);
		padding: 60px 0 0
	}

	.footer-grid {
		display: grid;
		grid-template-columns: 2fr 1fr 1fr 1fr;
		gap: 44px;
		margin-bottom: 48px
	}

	.f-logo {
		display: flex;
		align-items: center;
		gap: 11px;
		margin-bottom: 16px
	}

	.f-desc {
		font-size: .855rem;
		line-height: 1.85;
		color: rgba(255, 255, 255, .55);
		margin-bottom: 20px
	}

	.f-social {
		display: flex;
		gap: 9px
	}

	.soc-btn {
		width: 34px;
		height: 34px;
		border-radius: 50%;
		background: rgba(255, 255, 255, .07);
		display: flex;
		align-items: center;
		justify-content: center;
		color: rgba(255, 255, 255, .55);
		font-size: .85rem;
		transition: var(--t);
		cursor: pointer;
		font-weight: 700;
		text-decoration: none
	}

	.soc-btn:hover {
		background: var(--accent);
		color: #fff
	}

	.f-col-title {
		font-size: .95rem;
		font-weight: 700;
		color: #fff;
		margin-bottom: 18px
	}

	.f-links {
		display: flex;
		flex-direction: column;
		gap: 9px
	}

	.f-link {
		font-size: .845rem;
		color: rgba(255, 255, 255, .55);
		transition: var(--t)
	}

	.f-link:hover {
		color: var(--accent);
		padding-right: 4px
	}

	.footer-bottom {
		border-top: 1px solid rgba(255, 255, 255, .07);
		padding: 20px 0;
		display: flex;
		align-items: center;
		justify-content: space-between
	}

	.f-copy {
		font-size: .78rem;
		color: rgba(255, 255, 255, .35)
	}

	.pay-icons {
		display: flex;
		gap: 7px
	}

	.pay-ic {
		background: rgba(255, 255, 255, .09);
		border-radius: 5px;
		padding: 4px 9px;
		font-size: .72rem;
		color: rgba(255, 255, 255, .55);
		font-weight: 700
	}

	/* ============================================================
   CART DRAWER
   ============================================================ */
	.cart-overlay {
		position: fixed;
		inset: 0;
		background: rgba(0, 0, 0, .52);
		z-index: 300;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: var(--t);
		backdrop-filter: blur(5px);
		width: 100vw;
		max-width: 100vw;
	}

	.cart-overlay.open {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}

	.cart-drawer {
		position: fixed;
		top: 0;
		left: 0;
		width: 390px;
		height: 100vh;
		background: #fff;
		z-index: 310;
		transform: translateX(-105%);
		visibility: hidden;
		pointer-events: none;
		transition: transform .35s cubic-bezier(.4, 0, .2, 1);
		display: flex;
		flex-direction: column;
		box-shadow: var(--shadow-xl);
		max-width: 100vw;
	}

	.cart-drawer.open {
		transform: translateX(0);
		visibility: visible;
		pointer-events: auto;
	}

	.cd-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 18px 22px;
		border-bottom: 1px solid var(--border)
	}

	.cd-title {
		font-size: 1.05rem;
		font-weight: 700;
		color: var(--primary);
		display: flex;
		align-items: center;
		gap: 8px
	}

	.cd-close {
		width: 32px;
		height: 32px;
		border-radius: 50%;
		background: var(--bg-soft);
		border: none;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		color: var(--muted);
		font-size: 1rem;
		transition: var(--t)
	}

	.cd-close:hover {
		background: var(--danger);
		color: #fff
	}

	.cd-items {
		flex: 1;
		overflow-y: auto;
		padding: 18px 22px
	}

	.cart-item {
		display: flex;
		gap: 13px;
		padding: 14px 0;
		border-bottom: 1px solid #f5f5fa
	}

	.ci-img {
		width: 68px;
		height: 68px;
		border-radius: var(--r-sm);
		object-fit: contain;
		background: var(--bg-soft);
		padding: 6px;
		flex-shrink: 0
	}

	.ci-info {
		flex: 1;
		min-width: 0
	}

	.ci-name {
		font-size: .875rem;
		font-weight: 600;
		margin-bottom: 4px;
		line-height: 1.35
	}

	.ci-price {
		font-size: .92rem;
		font-weight: 800;
		color: var(--accent)
	}

	.ci-qty {
		display: flex;
		align-items: center;
		gap: 7px;
		margin-top: 7px
	}

	.qty-btn {
		width: 24px;
		height: 24px;
		border-radius: 50%;
		border: 1px solid var(--border);
		background: #fff;
		cursor: pointer;
		font-size: .95rem;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: var(--t);
		color: var(--text);
		font-family: var(--font)
	}

	.qty-btn:hover {
		border-color: var(--accent);
		color: var(--accent)
	}

	.qty-val {
		font-weight: 700;
		font-size: .875rem;
		min-width: 18px;
		text-align: center
	}

	.ci-remove {
		background: none;
		border: none;
		color: var(--light);
		cursor: pointer;
		font-size: .8rem;
		transition: var(--t);
		align-self: flex-start;
		padding: 3px
	}

	.ci-remove:hover {
		color: var(--danger)
	}

	.cd-footer {
		padding: 18px 22px;
		border-top: 1px solid var(--border)
	}

	.cd-total {
		display: flex;
		justify-content: space-between;
		font-size: 1.05rem;
		font-weight: 800;
		color: var(--primary);
		margin-bottom: 14px
	}

	.cd-checkout {
		width: 100%;
		padding: 13px;
		background: var(--accent);
		color: #fff;
		border: none;
		border-radius: var(--r-sm);
		font-weight: 700;
		font-size: .95rem;
		cursor: pointer;
		font-family: var(--font);
		transition: var(--t);
		margin-bottom: 8px
	}

	.cd-checkout:hover {
		background: var(--accent-dark)
	}

	.cd-continue {
		width: 100%;
		padding: 11px;
		background: transparent;
		color: var(--muted);
		border: 1px solid var(--border);
		border-radius: var(--r-sm);
		font-weight: 600;
		font-size: .875rem;
		cursor: pointer;
		font-family: var(--font);
		transition: var(--t)
	}

	.cd-continue:hover {
		border-color: var(--primary);
		color: var(--primary)
	}

	/* ============================================================
   TOAST
   ============================================================ */
	.toast-container {
		position: fixed;
		bottom: 22px;
		left: 22px;
		z-index: 500;
		display: flex;
		flex-direction: column;
		gap: 9px
	}

	.toast {
		display: flex;
		align-items: center;
		gap: 11px;
		background: #fff;
		border-radius: var(--r);
		padding: 13px 17px;
		box-shadow: var(--shadow-xl);
		min-width: 270px;
		border-right: 4px solid var(--success);
		animation: toastIn .3s ease;
		font-size: .875rem;
		font-weight: 500
	}

	.toast.error {
		border-color: var(--danger)
	}

	.toast.warn {
		border-color: var(--warning)
	}

	@keyframes toastIn {
		from {
			transform: translateY(18px);
			opacity: 0
		}

		to {
			transform: translateY(0);
			opacity: 1
		}
	}

	/* ============================================================
   QUICK VIEW MODAL
   ============================================================ */
	.modal-overlay {
		position: fixed;
		inset: 0;
		background: rgba(0, 0, 0, .62);
		z-index: 400;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: var(--t);
		backdrop-filter: blur(7px);
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 20px;
		width: 100vw;
		max-width: 100vw;
		overflow: hidden;
	}

	.modal-overlay.open {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}

	.modal-box {
		background: #fff;
		border-radius: var(--r-lg);
		max-width: 780px;
		width: 100%;
		max-height: 90vh;
		overflow-y: auto;
		transform: scale(.92);
		transition: transform .3s cubic-bezier(.4, 0, .2, 1)
	}

	.modal-overlay.open .modal-box {
		transform: scale(1)
	}

	.modal-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 18px 22px;
		border-bottom: 1px solid var(--border)
	}

	.modal-title {
		font-size: 1.05rem;
		font-weight: 700;
		color: var(--primary)
	}

	.modal-close {
		width: 32px;
		height: 32px;
		border-radius: 50%;
		background: var(--bg-soft);
		border: none;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		color: var(--muted);
		transition: var(--t)
	}

	.modal-close:hover {
		background: var(--danger);
		color: #fff
	}

	.modal-body {
		padding: 24px;
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 24px
	}

	@media (max-width: 640px) {
		.modal-body {
			grid-template-columns: 1fr;
		}
	}

	/* ============================================================
   MOBILE BOTTOM NAV
   ============================================================ */
	.mob-nav {
		display: none;
		position: fixed;
		bottom: 0;
		right: 0;
		left: 0;
		background: #fff;
		border-top: 1px solid var(--border);
		z-index: 200;
		box-shadow: 0 -4px 20px rgba(0, 0, 0, .08)
	}

	.mob-nav-inner {
		display: flex
	}

	.mob-nav-item {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 3px;
		padding: 9px 4px 7px;
		color: var(--light);
		font-size: .64rem;
		font-weight: 700;
		cursor: pointer;
		transition: var(--t);
		background: none;
		border: none;
		font-family: var(--font);
		position: relative
	}

	.mob-nav-item:hover,
	.mob-nav-item.active {
		color: var(--accent)
	}

	.mob-nav-item svg {
		width: 21px;
		height: 21px
	}

	/* ============================================================
   MOBILE MENU (side panel)
   ============================================================ */
	.mob-menu {
		position: fixed;
		top: 0;
		right: 0;
		width: 290px;
		height: 100vh;
		background: #fff;
		z-index: 450;
		transform: translateX(110%);
		visibility: hidden;
		pointer-events: none;
		transition: transform .35s cubic-bezier(.4, 0, .2, 1);
		overflow-y: auto;
		overflow-x: hidden;
		box-shadow: var(--shadow-xl);
		max-width: 100vw;
	}

	.mob-menu.open {
		transform: translateX(0);
		visibility: visible;
		pointer-events: auto;
	}

	.mob-menu-overlay {
		position: fixed;
		inset: 0;
		background: rgba(0, 0, 0, .45);
		opacity: 0;
		visibility: hidden;
		transition: var(--t);
		z-index: 440;
	}

	.mob-menu-overlay.open {
		opacity: 1;
		visibility: visible;
	}

	.mm-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 18px 20px;
		background: var(--primary);
		color: #fff
	}

	.mm-close {
		background: rgba(255, 255, 255, .12);
		border: none;
		color: #fff;
		width: 32px;
		height: 32px;
		border-radius: 50%;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 1rem
	}

	.mm-item {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 13px 20px;
		border-bottom: 1px solid #f5f5fa;
		font-size: .9rem;
		font-weight: 500;
		cursor: pointer;
		transition: var(--t)
	}

	.mm-item:hover {
		background: var(--bg-soft);
		color: var(--accent)
	}

	.mm-item--link {
		justify-content: flex-start;
		gap: 10px;
	}

	.mm-cat-group {
		border-bottom: 1px solid #f5f5fa;
	}

	.mm-cat-toggle {
		width: 100%;
		border: none;
		background: transparent;
		text-align: inherit;
		font: inherit;
		color: inherit;
	}

	.mm-cat-label {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		min-width: 0;
	}

	.mm-cat-thumb,
	.mm-sub-thumb {
		flex: 0 0 auto;
		width: 36px;
		height: 36px;
		border-radius: 10px;
		overflow: hidden;
		background: #f8f9fc;
		border: 1px solid #ececf3;
		display: inline-flex;
		align-items: center;
		justify-content: center;
	}

	.mm-sub-thumb {
		width: 30px;
		height: 30px;
		border-radius: 8px;
	}

	.mm-cat-img,
	.mm-sub-img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		display: block;
	}

	.mm-cat-name,
	.mm-sub-name {
		min-width: 0;
		line-height: 1.35;
	}

	.mm-chevron {
		display: inline-flex;
		transition: transform .32s ease, color .32s ease;
		font-size: 1.1rem;
		color: var(--muted);
	}

	.mm-cat-toggle--open .mm-chevron {
		transform: rotate(90deg);
		color: var(--accent);
	}

	.mm-sub-list {
		display: grid;
		grid-template-rows: 0fr;
		opacity: 0;
		background: var(--bg-soft);
		border-top: 1px solid transparent;
		transform: translateY(-6px);
		filter: blur(1px);
		transition: grid-template-rows .7s cubic-bezier(.16, 1, .3, 1), opacity .55s ease, border-color .4s ease, transform .7s cubic-bezier(.16, 1, .3, 1), filter .55s ease;
	}

	.mm-sub-list-inner {
		overflow: hidden;
		min-height: 0;
	}

	.mm-sub-list.is-open {
		grid-template-rows: 1fr;
		opacity: 1;
		border-top-color: #ececf3;
		transform: translateY(0);
		filter: blur(0);
	}

	.mm-sub-list .mm-sub-item {
		opacity: 0;
		transform: translateX(16px);
	}

	.mm-sub-list.is-open.is-animating .mm-sub-item {
		animation: mm-sub-cascade .75s cubic-bezier(.16, 1, .3, 1) forwards;
		animation-delay: calc(var(--mm-stagger, 0) * 90ms + 120ms);
	}

	.mm-sub-list.is-open:not(.is-animating) .mm-sub-item {
		opacity: 1;
		transform: none;
	}

	@keyframes mm-sub-cascade {
		0% {
			opacity: 0;
			transform: translateX(18px) translateY(6px);
			filter: blur(1.5px);
		}

		100% {
			opacity: 1;
			transform: none;
			filter: blur(0);
		}
	}

	@media (prefers-reduced-motion: reduce) {

		.mm-sub-list,
		.mm-chevron {
			transition: none;
		}

		.mm-sub-list.is-open.is-animating .mm-sub-item {
			animation: none;
			opacity: 1;
			transform: none;
			filter: none;
		}
	}

	.mm-sub-item {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 11px 20px 11px 28px;
		font-size: .85rem;
		font-weight: 500;
		color: var(--text);
		border-bottom: 1px solid #ececf3;
		transition: var(--t);
	}

	.mm-sub-item:last-child {
		border-bottom: none;
	}

	.mm-sub-item:hover {
		background: #fff;
		color: var(--accent);
	}

	.mm-sub-item--all {
		font-weight: 700;
		color: var(--primary);
	}

	/* ============================================================
   RESPONSIVE
   ============================================================ */
	@media(max-width:1024px) {
		.cats-grid {
			grid-template-columns: repeat(3, 1fr)
		}

		.products-grid {
			grid-template-columns: repeat(3, 1fr)
		}

		.testi-grid {
			grid-template-columns: repeat(2, 1fr)
		}

		.footer-grid {
			grid-template-columns: 1fr 1fr;
			gap: 30px
		}

		.flash-grid,
		.flash-grid.flash-grid--multi {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}

		.flash-grid.flash-grid--single {
			grid-template-columns: minmax(0, 360px);
			justify-content: center;
		}

		.flash-grid.flash-grid--page {
			grid-template-columns: repeat(3, minmax(0, 1fr));
		}

		.flash-grid.flash-grid--scroll .flash-card {
			width: min(260px, 70vw);
		}

		.hero-title {
			font-size: 2.3rem
		}

		.offer-banner {
			grid-template-columns: 1fr
		}
	}

	@media(max-width:768px) {
		.container {
			padding: 0 12px;
		}

		.announce .container {
			flex-direction: column;
			gap: 5px;
			text-align: center
		}

		.header-inner {
			flex-wrap: wrap;
			gap: 10px;
			align-items: center
		}

		.mob-menu-toggle {
			display: inline-flex !important;
			align-items: center;
			justify-content: center;
			order: 1;
			flex: 0 0 auto;
		}

		.logo {
			order: 2;
			flex: 1;
			min-width: 0;
		}

		.logo-img {
			width: 110px;
			height: 55px;
			object-fit: cover;
		}

		.header-actions {
			order: 3;
			width: auto;
			margin-inline-start: auto;
			justify-content: flex-end;
			overflow: visible;
			padding-bottom: 0;
			-ms-overflow-style: none;
			scrollbar-width: none;
		}

		.header-actions::-webkit-scrollbar {
			display: none;
		}

		.site-header,
		.header-inner {
			overflow: visible;
		}

		.account-menu {
			right: 0;
			left: auto;
			min-width: 180px;
		}

		.header-search {
			order: 4;
			width: 100%;
			flex: 0 0 100%;
		}

		.search-cat {
			display: none
		}

		.main-nav {
			display: none
		}

		.hero-inner {
			grid-template-columns: 1fr;
			text-align: center;
			padding: 18px 0 14px;
			gap: 12px;
		}

		.hero-dots-wrap {
			margin-top: -6px;
			padding-bottom: 10px;
			text-align: center;
		}

		.hero-visual {
			display: none
		}

		.hero-badge {
			margin-bottom: 8px;
			padding: 4px 10px;
			font-size: .72rem;
		}

		.hero-title {
			font-size: 1.35rem;
			line-height: 1.25;
			margin-bottom: 8px;
		}

		.hero-desc {
			font-size: .86rem;
			line-height: 1.55;
			margin-bottom: 12px;
			max-width: none;
		}

		.hero-actions {
			gap: 8px;
		}

		.hero-actions .btn {
			padding: 9px 16px;
			font-size: .85rem;
		}

		.hero-actions,
		.hero-stats {
			justify-content: center
		}

		.flash-section.section {
			padding: 22px 0;
		}

		.flash-head {
			flex-direction: row;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			margin-bottom: 16px;
		}

		.flash-title {
			font-size: 1.2rem;
			justify-content: flex-start;
		}

		.flash-title-text {
			align-items: flex-start;
			text-align: start;
		}

		.flash-view-all {
			font-size: .8rem;
		}

		.flash-entity {
			font-size: .82rem;
		}

		.flash-icon {
			font-size: 1.35rem;
		}

		.flash-grid,
		.flash-grid.flash-grid--multi {
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px;
		}

		.flash-grid.flash-grid--single {
			grid-template-columns: 1fr;
		}

		.flash-grid.flash-grid--page {
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px;
		}

		.flash-grid.flash-grid--scroll .flash-card {
			width: min(240px, 72vw);
		}

		.flash-card-timer .t-block {
			padding: 3px 5px;
			min-width: 30px;
		}

		.flash-card-timer .t-num {
			font-size: .82rem;
		}

		.flash-card-timer .t-lbl {
			font-size: .48rem;
		}

		.flash-card {
			padding: 12px 10px;
		}

		.flash-img {
			height: 140px;
			max-width: 180px;
			margin-bottom: 8px;
		}

		.flash-grid.flash-grid--single .flash-img {
			height: 180px;
			max-width: 220px;
		}

		.flash-name {
			font-size: .78rem;
			margin-bottom: 6px;
			min-height: 2.6em;
		}

		.flash-now {
			font-size: 1rem;
		}

		.flash-was {
			font-size: 0.8rem;
		}

		.flash-sold {
			font-size: .62rem;
		}

		.flash-btn {
			padding: 8px 6px;
			font-size: .74rem;
			margin-top: 8px;
		}

		.cats-scroll {
			overflow: visible;
			margin-inline: 0;
			padding: 0;
			width: auto;
			max-width: 100%;
		}

		.cats-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 10px;
			width: 100%;
			min-width: 0;
			margin: 0;
			padding: 0;
		}

		.cats-grid .cat-card {
			width: auto;
			min-width: 0;
			max-width: none;
			padding: 14px 8px;
			touch-action: manipulation;
			-webkit-user-drag: none;
			user-select: none;
			transform: none;
			transition: transform .38s cubic-bezier(.22, 1, .36, 1), box-shadow .38s ease, border-color .38s ease, background .38s ease, padding .38s ease;
		}

		.cats-grid .cat-icon {
			width: 112px;
			height: 112px;
			font-size: 2.1rem;
			margin-bottom: 12px;
		}

		.cats-grid .cat-subs .cat-sub-thumb {
			width: 76px;
			height: 76px;
		}

		.cats-grid .cat-card:hover,
		.cats-grid .cat-card:active {
			transform: none;
		}

		.cats-grid .cat-card:hover .cat-icon {
			transform: none;
		}

		.cats-grid .cat-name {
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
			line-height: 1.35;
			min-height: 2.7em;
		}

		.cats-grid .cat-subs-list {
			display: flex;
			flex-direction: column;
			gap: 0;
			padding: 0;
		}

		.cats-grid .cat-subs-list .cat-sub-row {
			flex-direction: row;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			text-align: start;
			padding: 12px 14px;
			border: none;
			border-bottom: 1px solid #ececf3;
			border-radius: 0;
			box-shadow: none;
			transform: translateX(18px) scale(.97);
		}

		.cats-grid .cat-subs-list .cat-sub-row:hover {
			border-color: transparent;
			border-bottom-color: #ececf3;
			box-shadow: none;
			transform: none;
			background: var(--bg-soft);
		}

		.cats-grid .cat-subs-list .cat-sub-row:last-child {
			border-bottom: none;
		}

		.cats-grid .cat-subs-list .cat-sub-thumb {
			width: 76px;
			height: 76px;
			margin: 0;
		}

		.cats-grid .cat-subs-list .cat-sub-name {
			flex: 1;
			width: auto;
			font-size: .9rem;
			display: block;
			-webkit-line-clamp: unset;
			overflow: visible;
		}

		.cats-grid .cat-subs.is-animating .cat-subs-list .cat-sub-row {
			animation-name: cat-sub-cascade-mobile;
		}

		@keyframes cat-sub-cascade-mobile {
			0% {
				opacity: 0;
				transform: translateX(22px) translateY(8px) scale(.94);
				filter: blur(2px);
			}

			60% {
				opacity: 1;
				filter: blur(0);
			}

			100% {
				opacity: 1;
				transform: translateX(0) translateY(0) scale(1);
				filter: blur(0);
			}
		}

		.products-grid {
			grid-template-columns: repeat(2, 1fr)
		}

		.testi-grid {
			grid-template-columns: 1fr
		}

		.footer-grid {
			grid-template-columns: 1fr
		}

		.mob-nav {
			display: block
		}

		body {
			padding-bottom: 62px
		}

		.hero-badge,
		.hero-dots {
			justify-content: center;
			display: flex
		}

		.section,
		.news-section {
			padding: 44px 0
		}

		.sec-title {
			font-size: 1.6rem
		}

		.offer-banner {
			padding: 32px 24px
		}

		.offer-title {
			font-size: 1.65rem
		}
	}

	@media(max-width:480px) {
		.container {
			padding: 0 8px;
		}

		.hero-inner {
			padding: 14px 10px 10px;
		}

		.hero-title {
			font-size: 1.2rem;
		}

		.hero-desc {
			font-size: .8rem;
			margin-bottom: 10px;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		.flash-section.section {
			padding: 16px 0;
		}

		.flash-img {
			height: 120px;
			max-width: 160px;
		}

		.flash-grid.flash-grid--single .flash-img {
			height: 160px;
			max-width: 200px;
		}

		.site-header .container {
			padding-inline: 10px;
		}

		.header-inner {
			gap: 8px;
			padding: 10px 0;
		}

		.logo {
			gap: 8px;
		}

		.logo-icon {
			width: 38px;
			height: 38px;
			font-size: 1.05rem;
		}

		.logo-name {
			font-size: .88rem;
			line-height: 1.15;
		}

		.logo-sub {
			display: none;
		}

		.header-search {
			margin-top: 10px;
			border-width: 1px;
		}

		.search-input {
			padding: 10px 12px;
			font-size: .84rem;
			margin: 0 auto;
		}

		.search-btn {
			padding: 11px 13px;
		}

		.search-btn svg {
			width: 15px;
			height: 15px;
		}

		.h-action {
			padding: 6px 7px;
		}

		.cats-grid {
			gap: 8px;
			margin-inline: 0;
			padding-inline: 0;
		}

		.cats-scroll {
			margin-inline: 0;
			padding-inline: 0;
		}

		.cats-grid .cat-card {
			width: auto;
			min-width: 0;
			max-width: none;
			padding: 12px 6px;
		}

		.cats-grid .cat-icon {
			width: 100px;
			height: 100px;
			font-size: 1.9rem;
			margin-bottom: 10px;
		}

		.cats-grid .cat-subs .cat-sub-thumb {
			width: 72px;
			height: 72px;
		}

		.cats-grid .cat-name {
			font-size: .78rem;
		}

		.cats-grid .cat-count {
			font-size: .66rem;
		}

		/* Two products per row on small phones; scale down card copy so it fits */
		.products-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px 8px
		}

		.prod-info {
			padding: 8px 10px
		}

		.prod-brand {
			font-size: .62rem;
			margin-bottom: 3px;
			letter-spacing: .2px
		}

		.prod-name {
			font-size: .78rem;
			margin-bottom: 6px;
			line-height: 1.35
		}

		.stars-row {
			font-size: .65rem;
			margin-bottom: 6px;
			gap: 3px
		}

		.rev-count {
			font-size: .62rem
		}

		.price-now {
			font-size: .92rem
		}

		.price-row {
			gap: 4px
		}

		.prod-actions {
			padding: 6px 8px;
			gap: 4px
		}

		.pa-cart {
			font-size: clamp(.58rem, 2.6vw, .68rem);
			padding: 6px 4px;
			gap: 3px;
			min-width: 0
		}

		.pa-cart svg {
			width: 12px;
			height: 12px;
			flex-shrink: 0
		}

		.pa-icon {
			width: 28px;
			height: 28px;
			font-size: .8rem
		}

		.prod-badges {
			top: 6px;
			right: 6px;
			gap: 4px
		}

		.badge-new,
		.badge-disc,
		.badge-hot {
			font-size: .58rem;
			padding: 2px 6px
		}

		.prod-variant-wrap {
			margin-bottom: 6px
		}

		select.prod-variant {
			font-size: .64rem;
			padding: 5px 6px;
			border-radius: 6px
		}

		.cart-drawer {
			width: 100%
		}

		.h-action span {
			display: none
		}

		.mob-menu {
			width: min(85vw, 320px);
		}
	}
	</style>

	@stack('styles')
</head>