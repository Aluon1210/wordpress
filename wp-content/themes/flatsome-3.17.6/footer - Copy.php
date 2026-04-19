<?php
/*
Template Name: Trang Gioi Thieu Custom
*/
get_header(); // Nếu muốn giữ Header của theme
?>
<!DOCTYPE html>
<html lang="vi">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>AZMedia - Đào Tạo Marketing Online Thực Chiến</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box
		}

		:root {
			--gold: #f0a500;
			--gold-dark: #c8880a;
			--black: #111;
			--dark: #1a1a1a;
			--gray: #f5f5f5;
			--text: #333;
			--text-light: #666;
			--white: #fff;
		}

		html {
			scroll-behavior: smooth
		}

		body {
			font-family: 'Segoe UI', Arial, sans-serif;
			color: var(--text);
			overflow-x: hidden
		}

		/* NAVBAR */
		nav {
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			z-index: 1000;
			background: rgba(255, 255, 255, 0.95);
			backdrop-filter: blur(10px);
			padding: 0 2rem;
			display: flex;
			align-items: center;
			justify-content: space-between;
			height: 64px;
			border-bottom: 1px solid #eee;
			transition: box-shadow .3s
		}

		nav.scrolled {
			box-shadow: 0 2px 20px rgba(0, 0, 0, .1)
		}

		.logo {
			font-size: 1.6rem;
			font-weight: 800;
			color: var(--gold);
			letter-spacing: -1px
		}

		.logo span {
			color: var(--black)
		}

		.nav-links {
			display: flex;
			gap: 2rem;
			list-style: none
		}

		.nav-links a {
			text-decoration: none;
			color: var(--text);
			font-size: .9rem;
			font-weight: 500;
			transition: color .3s;
			position: relative
		}

		.nav-links a::after {
			content: '';
			position: absolute;
			bottom: -4px;
			left: 0;
			width: 0;
			height: 2px;
			background: var(--gold);
			transition: width .3s
		}

		.nav-links a:hover {
			color: var(--gold)
		}

		.nav-links a:hover::after {
			width: 100%
		}

		.nav-cta {
			background: var(--gold);
			color: var(--white);
			border: none;
			padding: .6rem 1.4rem;
			border-radius: 6px;
			font-weight: 600;
			font-size: .9rem;
			cursor: pointer;
			transition: background .3s, transform .2s
		}

		.nav-cta:hover {
			background: var(--gold-dark);
			transform: translateY(-1px)
		}

		/* HERO */
		.hero {
			min-height: 100vh;
			background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
			display: flex;
			align-items: center;
			justify-content: center;
			text-align: center;
			padding: 6rem 2rem 4rem;
			position: relative;
			overflow: hidden
		}

		.hero::before {
			content: '';
			position: absolute;
			inset: 0;
			background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="1" fill="%23f0a500" opacity="0.3"/><circle cx="80" cy="40" r="1.5" fill="%23f0a500" opacity="0.2"/><circle cx="50" cy="80" r="1" fill="%23f0a500" opacity="0.3"/><circle cx="10" cy="70" r="0.8" fill="%23f0a500" opacity="0.2"/><circle cx="90" cy="80" r="1.2" fill="%23f0a500" opacity="0.25"/></svg>') repeat;
			animation: float-dots 20s linear infinite;
			opacity: .5
		}

		@keyframes float-dots {
			0% {
				background-position: 0 0
			}

			100% {
				background-position: 100px 100px
			}
		}

		.hero-content {
			position: relative;
			z-index: 1;
			max-width: 900px
		}

		.hero-badge {
			display: inline-block;
			background: rgba(240, 165, 0, .15);
			border: 1px solid rgba(240, 165, 0, .4);
			color: var(--gold);
			padding: .4rem 1.2rem;
			border-radius: 50px;
			font-size: .85rem;
			font-weight: 600;
			margin-bottom: 1.5rem;
			letter-spacing: .5px
		}

		.hero h1 {
			font-size: clamp(2rem, 5vw, 3.8rem);
			font-weight: 800;
			color: var(--white);
			line-height: 1.2;
			margin-bottom: 1.5rem
		}

		.hero h1 span {
			color: var(--gold)
		}

		.hero p {
			font-size: 1.1rem;
			color: rgba(255, 255, 255, .75);
			max-width: 650px;
			margin: 0 auto 2.5rem;
			line-height: 1.8
		}

		.hero-btns {
			display: flex;
			gap: 1rem;
			justify-content: center;
			flex-wrap: wrap
		}

		.btn-primary {
			background: var(--gold);
			color: var(--white);
			padding: .9rem 2.2rem;
			border-radius: 8px;
			font-weight: 700;
			font-size: 1rem;
			border: none;
			cursor: pointer;
			transition: all .3s;
			text-decoration: none;
			display: inline-block
		}

		.btn-primary:hover {
			background: var(--gold-dark);
			transform: translateY(-3px);
			box-shadow: 0 10px 30px rgba(240, 165, 0, .4)
		}

		.btn-outline {
			background: transparent;
			color: var(--white);
			padding: .9rem 2.2rem;
			border-radius: 8px;
			font-weight: 600;
			font-size: 1rem;
			border: 2px solid rgba(255, 255, 255, .3);
			cursor: pointer;
			transition: all .3s;
			text-decoration: none;
			display: inline-block
		}

		.btn-outline:hover {
			border-color: var(--white);
			background: rgba(255, 255, 255, .1)
		}

		.hero-stats {
			display: flex;
			gap: 3rem;
			justify-content: center;
			margin-top: 4rem;
			flex-wrap: wrap
		}

		.stat {
			text-align: center
		}

		.stat-num {
			font-size: 2.2rem;
			font-weight: 800;
			color: var(--gold)
		}

		.stat-label {
			font-size: .85rem;
			color: rgba(255, 255, 255, .6);
			margin-top: .2rem
		}

		/* SECTIONS */
		section {
			padding: 5rem 2rem
		}

		.container {
			max-width: 1100px;
			margin: 0 auto
		}

		.section-tag {
			font-size: .8rem;
			font-weight: 700;
			color: var(--gold);
			letter-spacing: 2px;
			text-transform: uppercase;
			margin-bottom: .6rem
		}

		.section-title {
			font-size: clamp(1.6rem, 3vw, 2.4rem);
			font-weight: 800;
			color: var(--black);
			margin-bottom: 1rem;
			line-height: 1.3
		}

		.section-sub {
			font-size: 1rem;
			color: var(--text-light);
			line-height: 1.8;
			max-width: 700px
		}

		/* QUESTION SECTION */
		.question-section {
			background: var(--white)
		}

		.question-intro {
			text-align: center;
			max-width: 800px;
			margin: 0 auto 4rem
		}

		.question-intro p {
			font-size: 1.05rem;
			line-height: 1.9;
			color: var(--text)
		}

		.two-boxes {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 2rem;
			margin-top: 2rem
		}

		.box-gold {
			border: 2px solid var(--gold);
			border-radius: 12px;
			padding: 2rem;
			font-size: 1rem;
			line-height: 1.8
		}

		.box-gold h3 {
			font-weight: 700;
			font-size: 1.1rem;
			margin-bottom: .8rem
		}

		/* ALL EXPERTS */
		.experts-section {
			background: var(--gray)
		}

		.experts-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 1.5rem;
			margin-top: 3rem
		}

		.expert-card {
			background: var(--white);
			border: 2px solid var(--gold);
			border-radius: 12px;
			padding: 1.5rem;
			font-size: .95rem;
			line-height: 1.8
		}

		/* BUDDHA QUOTE */
		.quote-section {
			background: var(--black);
			color: var(--white);
			text-align: center;
			padding: 4rem 2rem
		}

		.quote-section h2 {
			font-size: 1.2rem;
			color: rgba(255, 255, 255, .7);
			margin-bottom: 2rem
		}

		.quote-lines {
			display: flex;
			flex-direction: column;
			gap: .8rem
		}

		.quote-line {
			font-size: clamp(1.4rem, 3vw, 2rem);
			font-weight: 700;
			color: var(--gold)
		}

		/* MINDSET */
		.mindset-section {
			background: var(--white)
		}

		.mindset-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 4rem;
			align-items: center;
			margin-top: 3rem
		}

		.mindset-text h2 {
			font-size: 1.6rem;
			font-weight: 800;
			margin-bottom: 1.2rem
		}

		.mindset-text p {
			font-size: .95rem;
			line-height: 1.9;
			color: var(--text)
		}

		/* MISSION */
		.mission-section {
			background: var(--gray)
		}

		.mission-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 4rem;
			align-items: start;
			margin-top: 3rem
		}

		.mission-highlight {
			background: linear-gradient(135deg, #e91e8c, #f0a500);
			color: var(--white);
			padding: 1.2rem 1.5rem;
			border-radius: 10px;
			font-size: .95rem;
			line-height: 1.8;
			margin-bottom: 1.5rem;
			font-weight: 600
		}

		.mission-list {
			list-style: none;
			display: flex;
			flex-direction: column;
			gap: 1rem
		}

		.mission-list li {
			font-size: .95rem;
			line-height: 1.7;
			padding-left: 1.2rem;
			position: relative;
			color: var(--text)
		}

		.mission-list li::before {
			content: '—';
			position: absolute;
			left: 0;
			color: var(--gold);
			font-weight: 700
		}

		.mission-photos {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 1rem
		}

		.mission-photos .photo-box {
			background: #ddd;
			border-radius: 10px;
			height: 160px;
			overflow: hidden
		}

		.mission-photos .photo-box img {
			width: 100%;
			height: 100%;
			object-fit: cover
		}

		.mission-photos .photo-box.large {
			grid-column: 1/-1;
			height: 200px
		}

		/* AZM NAME */
		.name-section {
			background: var(--white)
		}

		.name-section .section-title {
			text-align: center
		}

		.azm-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 1.5rem;
			margin-top: 3rem
		}

		.azm-card {
			border: 2px solid var(--gold);
			border-radius: 14px;
			padding: 2rem;
			text-align: center
		}

		.azm-letter {
			font-size: 2.5rem;
			font-weight: 800;
			color: var(--gold);
			margin-bottom: .3rem
		}

		.azm-word {
			font-size: 1rem;
			font-weight: 600;
			color: var(--black);
			margin-bottom: 1rem
		}

		.azm-list {
			list-style: none;
			display: flex;
			flex-direction: column;
			gap: .5rem;
			text-align: left
		}

		.azm-list li {
			font-size: .88rem;
			color: var(--text);
			line-height: 1.6;
			padding-left: 1.2rem;
			position: relative
		}

		.azm-list li::before {
			content: '✓';
			position: absolute;
			left: 0;
			color: var(--gold);
			font-weight: 700
		}

		/* PROCESS */
		.process-section {
			background: var(--gray)
		}

		.process-steps {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 1rem;
			margin: 3rem 0 2rem;
			flex-wrap: wrap
		}

		.step-box {
			text-align: center;
			background: var(--white);
			border-radius: 50%;
			width: 100px;
			height: 100px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			border: 2px solid var(--gold);
			font-size: .8rem;
			font-weight: 700;
			color: var(--black)
		}

		.step-arrow {
			color: var(--gold);
			font-size: 1.5rem;
			font-weight: 700
		}

		.process-content {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 2rem;
			margin-top: 2rem
		}

		.process-text {
			font-size: .95rem;
			line-height: 1.8;
			color: var(--text)
		}

		.process-text h3 {
			font-weight: 800;
			font-size: 1.2rem;
			margin-bottom: 1rem
		}

		.napoleon-quote {
			background: var(--gold);
			color: var(--white);
			border-radius: 10px;
			padding: 1.2rem 1.5rem;
			font-size: 1rem;
			font-weight: 700;
			text-align: center;
			margin-top: 1.5rem;
			font-style: italic
		}

		/* VISION MISSION */
		.vm-section {
			background: var(--white)
		}

		.vm-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 0
		}

		.vm-col {
			padding: 3rem;
			border: 1px solid #eee
		}

		.vm-col:first-child {
			border-right: 3px solid var(--gold)
		}

		.vm-col h2 {
			font-size: 1.4rem;
			font-weight: 800;
			margin-bottom: 1.5rem;
			padding-bottom: .8rem;
			border-bottom: 2px solid var(--gold)
		}

		.vm-list {
			list-style: none;
			display: flex;
			flex-direction: column;
			gap: .8rem
		}

		.vm-list li {
			font-size: .9rem;
			line-height: 1.7;
			color: var(--text);
			padding-left: 1.2rem;
			position: relative
		}

		.vm-list li::before {
			content: '—';
			position: absolute;
			left: 0;
			color: var(--gold)
		}

		/* CORE VALUES */
		.values-section {
			background: var(--gray)
		}

		.value-block {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 4rem;
			align-items: center;
			margin-bottom: 5rem
		}

		.value-block.reverse {
			direction: rtl
		}

		.value-block.reverse>* {
			direction: ltr
		}

		.value-img {
			background: #ddd;
			border-radius: 14px;
			overflow: hidden;
			height: 280px
		}

		.value-img img {
			width: 100%;
			height: 100%;
			object-fit: cover
		}

		.value-tag {
			font-size: .75rem;
			font-weight: 700;
			color: var(--gold);
			letter-spacing: 2px;
			text-transform: uppercase;
			margin-bottom: .4rem
		}

		.value-title {
			font-size: 1.8rem;
			font-weight: 800;
			margin-bottom: 1rem
		}

		.value-text {
			font-size: .9rem;
			line-height: 1.9;
			color: var(--text)
		}

		.value-text p {
			margin-bottom: .8rem
		}

		/* DARK VALUE BLOCK */
		.value-dark {
			background: #2a2a2a;
			padding: 4rem 2rem;
			margin: 0
		}

		.value-dark .value-text {
			color: rgba(255, 255, 255, .8)
		}

		.value-dark .value-title {
			color: var(--white)
		}

		.value-dark .value-tag {
			color: var(--gold)
		}

		/* INNOVATION */
		.innovation-section {
			background: var(--white)
		}

		.innov-grid {
			display: grid;
			grid-template-columns: 1fr 2fr;
			gap: 4rem;
			align-items: center;
			margin-top: 3rem
		}

		.innov-title {
			font-size: 1.6rem;
			font-weight: 800;
			margin-bottom: 1.2rem
		}

		.innov-text {
			font-size: .9rem;
			line-height: 1.9;
			color: var(--text)
		}

		/* RESULT */
		.result-section {
			background: var(--gray)
		}

		.result-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 4rem;
			align-items: center;
			margin-top: 3rem
		}

		.result-text h2 {
			font-size: 1.6rem;
			font-weight: 800;
			margin-bottom: 1.2rem
		}

		.result-text p {
			font-size: .9rem;
			line-height: 1.9;
			color: var(--text);
			margin-bottom: .8rem
		}

		.person-img {
			background: #ddd;
			border-radius: 14px;
			overflow: hidden;
			height: 350px
		}

		.person-img img {
			width: 100%;
			height: 100%;
			object-fit: cover
		}

		/* FOOTER */
		footer {
			background: var(--black);
			color: rgba(255, 255, 255, .7);
			text-align: center;
			padding: 2.5rem;
			font-size: .9rem
		}

		footer strong {
			color: var(--gold)
		}

		/* SOCIAL SIDEBAR */
		.social-bar {
			position: fixed;
			left: 1rem;
			top: 50%;
			transform: translateY(-50%);
			z-index: 500;
			display: flex;
			flex-direction: column;
			gap: .6rem
		}

		.social-btn {
			width: 42px;
			height: 42px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--white);
			font-weight: 700;
			font-size: .8rem;
			text-decoration: none;
			transition: transform .3s, box-shadow .3s;
			cursor: pointer;
			border: none
		}

		.social-btn:hover {
			transform: scale(1.15);
			box-shadow: 0 4px 15px rgba(0, 0, 0, .3)
		}

		.fb {
			background: #1877f2
		}

		.msg {
			background: #0099ff
		}

		.zalo {
			background: #0068ff
		}

		.phone {
			background: #e53935
		}

		/* SCROLL REVEAL */
		.reveal {
			opacity: 0;
			transform: translateY(40px);
			transition: opacity .7s ease, transform .7s ease
		}

		.reveal.visible {
			opacity: 1;
			transform: translateY(0)
		}

		.reveal-left {
			opacity: 0;
			transform: translateX(-50px);
			transition: opacity .7s ease, transform .7s ease
		}

		.reveal-left.visible {
			opacity: 1;
			transform: translateX(0)
		}

		.reveal-right {
			opacity: 0;
			transform: translateX(50px);
			transition: opacity .7s ease, transform .7s ease
		}

		.reveal-right.visible {
			opacity: 1;
			transform: translateX(0)
		}

		.reveal-scale {
			opacity: 0;
			transform: scale(.85);
			transition: opacity .6s ease, transform .6s ease
		}

		.reveal-scale.visible {
			opacity: 1;
			transform: scale(1)
		}

		/* STAGGER */
		.stagger-1 {
			transition-delay: .1s
		}

		.stagger-2 {
			transition-delay: .2s
		}

		.stagger-3 {
			transition-delay: .3s
		}

		.stagger-4 {
			transition-delay: .4s
		}

		.stagger-5 {
			transition-delay: .5s
		}

		/* BACK TO TOP */
		#back-top {
			position: fixed;
			right: 1.5rem;
			bottom: 5rem;
			width: 42px;
			height: 42px;
			background: var(--gold);
			color: var(--white);
			border: none;
			border-radius: 50%;
			cursor: pointer;
			font-size: 1.2rem;
			display: none;
			align-items: center;
			justify-content: center;
			box-shadow: 0 4px 15px rgba(240, 165, 0, .4);
			transition: all .3s;
			z-index: 500
		}

		#back-top.show {
			display: flex
		}

		#back-top:hover {
			transform: translateY(-3px);
			background: var(--gold-dark)
		}

		/* CHAT BTN */
		.chat-btn {
			position: fixed;
			right: 1.5rem;
			bottom: 1.5rem;
			background: var(--gold);
			color: var(--white);
			border: none;
			border-radius: 50px;
			padding: .7rem 1.4rem;
			font-size: .85rem;
			font-weight: 600;
			cursor: pointer;
			box-shadow: 0 4px 20px rgba(240, 165, 0, .4);
			z-index: 500;
			transition: all .3s
		}

		.chat-btn:hover {
			background: var(--gold-dark);
			transform: translateY(-2px)
		}

		@media(max-width:768px) {

			.two-boxes,
			.experts-grid,
			.mission-grid,
			.azm-grid,
			.process-content,
			.vm-grid,
			.value-block,
			.value-block.reverse,
			.innov-grid,
			.result-grid,
			.mindset-grid {
				grid-template-columns: 1fr
			}

			.nav-links {
				display: none
			}

			.hero-stats {
				gap: 1.5rem
			}

			.mission-photos {
				grid-template-columns: 1fr
			}

			.process-steps {
				gap: .5rem
			}

			.step-box {
				width: 80px;
				height: 80px;
				font-size: .75rem
			}
		}
	</style>
</head>

<body>

	<!-- NAVBAR -->
	<!-- <nav id="navbar">
  <div class="logo">AZ<span>Media</span></div>
  <ul class="nav-links">
    <li><a href="#about">Về Chúng Tôi</a></li>
    <li><a href="#mission">Sứ Mệnh</a></li>
    <li><a href="#values">Giá Trị</a></li>
    <li><a href="#vision">Tầm Nhìn</a></li>
    <li><a href="#contact">Liên Hệ</a></li>
  </ul>
  <button class="nav-cta">Đăng Ký Ngay</button>
</nav> -->

	<!-- SOCIAL BAR -->
	<div class="social-bar">
		<a class="social-btn fb" href="#" title="Facebook">f</a>
		<a class="social-btn msg" href="#" title="Messenger">m</a>
		<a class="social-btn zalo" href="#" title="Zalo">Z</a>
		<a class="social-btn phone" href="#" title="Gọi điện">☎</a>
	</div>

	<!-- BACK TO TOP -->
	<button id="back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

	<!-- CHAT BUTTON -->
	<button class="chat-btn">💬 Chat với chúng tôi</button>

	<!-- HERO -->
	<section
		class="hero"
		id="home"
		style="
        background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9ypOvuWgg0A9_U3_z3RZWSwCuxttxzEgY1Q&s');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    ">
		<div class="hero-content">
			<div class="hero-badge reveal">ĐÀO TẠO MARKETING ONLINE THỰC CHIẾN</div>
			<h1 class="reveal stagger-1">Từ Nhỏ Bé Trở Thành<br><span>To Lớn Phi Thường</span></h1>
			<p class="reveal stagger-2">AZMedia là môi trường lý tưởng để bạn học tập, phát triển tư duy thành công, được đào tạo và dẫn dắt để hiện thực hóa ước mơ của mình.</p>
			<div class="hero-btns reveal stagger-3">
				<a href="#mission" class="btn-primary">Khám Phá Ngay</a>
				<a href="#about" class="btn-outline">Tìm Hiểu Thêm</a>
			</div>
			<div class="hero-stats">
				<div class="stat reveal stagger-3">
					<div class="stat-num">300+</div>
					<div class="stat-label">Doanh nghiệp được tư vấn</div>
				</div>
				<div class="stat reveal stagger-4">
					<div class="stat-num">1000+</div>
					<div class="stat-label">Bạn trẻ có cơ hội việc làm</div>
				</div>
				<div class="stat reveal stagger-5">
					<div class="stat-num">100+</div>
					<div class="stat-label">Chiến lược Marketing/năm</div>
				</div>
			</div>
		</div>
	</section>

	<!-- QUESTION SECTION -->
	<section class="question-section" id="about">
		<div class="container">
			<div class="question-intro reveal">
				<div class="section-tag">Có Bao Giờ Bạn Thắc Mắc?</div>
				<p style="font-size:1.05rem;line-height:2;font-weight:600;margin-bottom:1rem">Có những nhân vật từ tay trắng đã xây dựng được cơ nghiệp triệu đô trong khi vẫn chưa đến tuổi trung niên. Điển hình như Steve Jobs, Jack Ma, Elon Musk, Bill Gates, Tim Cook, Mark Zuckerberg... Điểm chung của các nhân vật nổi tiếng này là đều giỏi một chuyên môn, tập trung hết sức lực, tâm huyết cho sự nghiệp, đam mê của mình.</p>
				<p style="color:var(--text-light)">Vì rất nhiều người còn lại trên đời này làm việc siêng năng, cần cù nhưng cuộc đời vẫn không có thay đổi lớn lao cho đến cuối đời.</p>
			</div>
			<div class="two-boxes">
				<div class="box-gold reveal reveal-left">
					<h3>Điều gì đã làm cho những người thành công từ nhỏ bé trở thành to lớn phi thường?</h3>
				</div>
				<div class="box-gold reveal reveal-right">
					<h3>Cùng Đọc Qua Câu Chuyện Của AZMedia</h3>
					<p style="font-size:.9rem;line-height:1.8;color:var(--text-light)">Nhiều chuyên gia đã tham khảo câu chuyện của những người thành công, so sánh sự khác biệt của họ với những người bình thường còn lại và nhận ra những điểm mấu chốt. Vậy, công thức thành công của các triệu phú tự thân hay các tập đoàn to lớn là gì?</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ALL EXPERTS AGREE -->
	<section class="experts-section">
		<div class="container">
			<h2 class="section-title reveal">Tất Cả Các Chuyên Gia Đều Đồng Ý Với Nhau Cùng Một Quan Điểm.</h2>
			<div class="experts-grid">
				<div class="expert-card reveal stagger-1">
					<p>Đó chính là ở cách tư duy, thói quen và biết tận dụng sức mạnh của tri thức, công nghệ.</p>
				</div>
				<div class="expert-card reveal stagger-2">
					<p><strong>Làm sao để có được tư duy của người thành công?</strong><br><br>Làm sao để có được thói quen của người thành công?<br><br>Làm sao để tận dụng được sức mạnh công nghệ và tri thức một cách hiệu quả?</p>
				</div>
				<div class="expert-card reveal stagger-3">
					<p>AZMedia đã ra đời để giúp bạn giải quyết những câu hỏi trên, mở ra con đường để giúp bạn từ nhỏ bé trở thành to lớn phi thường.</p>
				</div>
			</div>
		</div>
	</section>



	<!-- MINDSET -->
	<section class="mindset-section">
		<div class="container">
			<div class="mindset-grid">
				<div class="mindset-text reveal reveal-left">
					<h2 class="section-title">Để Có Số Phận Tốt, Hãy Bắt Đầu Từ Thay Đổi Suy Nghĩ Tốt</h2>
					<p>Như vậy, để có số phận tốt như ước mơ của bạn thì phải có tính cách tốt. Để có tính cách tốt thì bạn phải có thói quen tốt. Để có thói quen tốt thì bạn phải có hành động tốt. Để có hành động tốt thì bạn phải có suy nghĩ tốt. Vậy, làm sao để có suy nghĩ tốt, lối suy nghĩ của người thành công để bạn có được số phận như mong muốn?</p>
				</div>
				<div class="reveal reveal-right" style="background-color:url('images/technology.jpg');border-radius:14px;overflow:hidden;min-height:280px;display:flex;align-items:center;justify-content:center">
					<div style="text-align:center;padding:2rem" style="background-color:url('images/technology.jpg');border-radius:14px;overflow:hidden;min-height:280px;display:flex;align-items:center;justify-content:center">
						<iframe width="560" height="315" src="https://www.youtube.com/embed/DnpQhawBx18?si=uU8CQXWcndo05MiV"
							title="YouTube video player" frameborder="0"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
							referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
					</div>
				</div>
			</div>
			<div style="margin-top:3rem;padding:2rem;background:var(--gray);border-radius:14px" class="reveal">
				<h3 style="font-size:1.2rem;font-weight:700;margin-bottom:1rem">Chắc Bạn Đã Từng Nghe Qua Câu Chuyện Mẹ Của Mạnh Từ 3 Lần Đổi Nhà</h3>
				<p style="font-size:.95rem;line-height:1.8;color:var(--text-light)">Để muốn cho con mình có được một môi trường tốt, gần bậc trí thức, bạn lành. Đúng vậy, sau nhiều bài học từ cổ nhân cho đến tấm gương của nhân vật thành công thời hiện đại, các chuyên gia đúc kết được để thay đổi một suy nghĩ theo hướng bạn mong muốn thì bạn phải có một môi trường tương ứng. Để có những suy nghĩ tốt, bạn phải tìm được môi trường phát triển tốt.</p>
			</div>
		</div>
	</section>

	<!-- MISSION -->
	<section class="mission-section" id="mission">
		<div class="container">
			<div class="section-tag reveal">Sứ Mệnh Của AZMedia</div>
			<div class="mission-grid">
				<div class="reveal reveal-left">
					<div class="mission-highlight">Nhiệm vụ ra đời của AZMedia chính là mang lại cho bạn một môi trường phát triển lý tưởng, một môi trường để bạn thành công, để bạn từ nhỏ bé thành vĩ đại, để doanh nghiệp từ bé nhỏ thành khổng lồ.</div>
					<p style="font-size:.95rem;margin-bottom:1.2rem;font-weight:600">Môi trường của AZMedia mang đến cho bạn bao gồm:</p>
					<ul class="mission-list">
						<li><strong>Thầy tốt:</strong> đội ngũ chuyên gia đào tạo khởi nghiệp, đào tạo nghề và chuyên gia trong lĩnh vực Marketing.</li>
						<li><strong>Bạn tốt:</strong> cộng đồng hội tụ những người chung ước mơ khởi nghiệp, khao khát vươn lên gồm câu lạc bộ khởi nghiệp.</li>
						<li><strong>Sách tốt:</strong> nguồn sách đa dạng về khởi nghiệp, kinh doanh, làm người cũng như cập nhật các kiến thức mới nhất mang tính chuyên sâu trong nhiều nghề nghiệp, trong Marketing.</li>
					</ul>
				</div>
				<div class="mission-photos reveal reveal-right">
					<div class="photo-box large"
						style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2021/03/chia-se-1024x767.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 250px; position: relative; overflow: hidden;">
						<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3);"></div>
						<div style="text-align: center; color: #fff; z-index: 1; position: relative;">
							<div style="font-size: 3rem;">👥</div>
							<p style="margin-top: .5rem; font-size: 1rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
								Không khí lớp học AZMedia</p>
						</div>
					</div>

					<!-- <div class="photo-box"
          style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2019/07/chuyen-doi-so-1.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
          <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.2);"></div>
          <div style="text-align: center; color: #fff; z-index: 1;">
            <div style="font-size: 2.5rem;"></div>
          </div>
        </div> -->

					<div class="photo-box"
						style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2021/03/day-600x338.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
						<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.2);"></div>
						<div style="text-align: center; color: #fff; z-index: 1;">
							<div style="font-size: 2.5rem;"></div>
						</div>
					</div>

					<div class="photo-box"
						style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2021/03/hop-1024x768.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
						<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4);"></div>
						<div style="text-align: center; color: #fff; z-index: 1;">
							<div style="font-size: 2.5rem;"></div>
							<p style="font-size: .85rem; margin-top: .3rem; font-weight: 800; color: #ffeb3b;"></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- AZM NAME MEANING -->
	<section class="name-section">
		<div class="container">
			<div class="section-tag reveal" style="text-align:center">Ý Nghĩa Cái Tên</div>
			<h2 class="section-title reveal" style="text-align:center">AZMedia Cho Bạn Một Môi Trường Để Có Tư Duy Thành Công</h2>
			<p class="section-sub reveal" style="text-align:center;margin:0 auto">AZMedia chính là môi trường lý tưởng để bạn có thể học tập, phát triển và được dẫn dắt, đồng hành để thực hiện ước mơ thay đổi chính mình, vươn đến thành công.</p>
			<div class="azm-grid">
				<div class="azm-card reveal stagger-1">
					<div class="azm-letter">A</div>
					<div class="azm-word">(Action)</div>
					<p style="font-size:.85rem;color:var(--text-light);margin-bottom:1rem">AZMedia muốn học viên "học lý thuyết để nắm rõ bản chất, hành động để thành công"</p>
					<ul class="azm-list">
						<li>Không hướng dẫn lý thuyết suông. Thực hành, ứng dụng chính là cách để thấm thấu kiến thức một cách tốt nhất.</li>
						<li>Không làm tốn thời gian của bạn, kiến thức cô đọng trong những gì hữu ích nhất.</li>
						<li>Huấn luyện chuẩn, hành động ngay.</li>
					</ul>
				</div>
				<div class="azm-card reveal stagger-2">
					<div class="azm-letter">Z</div>
					<div class="azm-word">(Zoom)</div>
					<p style="font-size:.85rem;color:var(--text-light);margin-bottom:1rem">Được hiểu là phóng to — tầm nhìn xa trông rộng, là sự phát triển, sự trưởng thành.</p>
					<ul class="azm-list">
						<li>Mang đến cho bạn lối tư duy của người thành công, thoát khỏi lối mòn tư duy thông thường.</li>
						<li>Tư vấn cho bạn giải pháp, chiến lược để phát triển lâu dài, bền vững.</li>
						<li>Giúp bạn rèn luyện những tố chất cần thiết để bạn sẵn sàng vươn mình, trưởng thành.</li>
					</ul>
				</div>
				<div class="azm-card reveal stagger-3">
					<div class="azm-letter">M</div>
					<div class="azm-word">(Media)</div>
					<p style="font-size:.85rem;color:var(--text-light);margin-bottom:1rem">Media là những kênh truyền tải thông tin hoặc các công cụ được sử dụng để lưu trữ và cung cấp thông tin hoặc dữ liệu.</p>
					<ul class="azm-list">
						<li>Media là người dẫn lối cho bạn vượt qua những ngã rẽ cuộc đời.</li>
						<li>Media là người lắng nghe khi bạn đưa ra quyết định.</li>
						<li>Media là người thầy thông thái giúp bạn khai phá bản thân.</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- PROCESS -->
	<section class="process-section">
		<div class="container">
			<h2 class="section-title reveal">Quy Trình Của Coach, Của AZMedia Cũng Giống Như Xây Dựng Một Công Trình</h2>
			<div class="process-steps">
				<div class="step-box reveal stagger-1">TƯ VẤN</div>
				<div class="step-arrow reveal stagger-1">→</div>
				<div class="step-box reveal stagger-2">THI CÔNG</div>
				<div class="step-arrow reveal stagger-2">→</div>
				<div class="step-box reveal stagger-3">GIÁM SÁT</div>
				<div class="step-arrow reveal stagger-3">→</div>
				<div class="step-box reveal stagger-4">ĐỒNG HÀNH</div>
			</div>
			<div class="process-content">
				<div class="process-text reveal reveal-left">
					<h3>Công Trình Của Chúng Tôi Chính Là Xây Dựng Doanh Nghiệp Của Bạn.</h3>
					<p>AZMedia là người dẫn đường thông thái, một công sư và sau cùng là một người bạn tri kỷ của bạn.</p>
					<p>Điểm cuối cùng, khi mỗi doanh nghiệp hiện thực hóa giấc mơ của mình thì giấc mơ của AZMedia cũng đã hoàn thành.</p>
					<p>AZMedia sẽ giúp bạn vạch rõ đâu là trận đánh, đâu là trận chiến. Và một khi đã "Xung trận thì chắc chắn phải thắng".</p>
					<div class="napoleon-quote">"Thua một trận đánh nhưng thắng một trận chiến" — Napoleon Bonaparte</div>
				</div>
				<div class="reveal reveal-right" style="background:linear-gradient(135deg,#1a1a1a,#333);border-radius:14px;min-height:280px;display:flex;align-items:center;justify-content:center">
					<div style="text-align:center;color:var(--white);padding:2rem">
						<div style="font-size:5rem;margin-bottom:1rem">⚔️</div>
						<p style="font-size:1rem;color:rgba(255,255,255,.7)">Chiến lược & Đồng hành</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- VISION & MISSION -->
	<section class="vm-section" id="vision">
		<div class="container">
			<div class="vm-grid reveal">
				<div class="vm-col">
					<h2>Tầm Nhìn Của AZMedia</h2>
					<ul class="vm-list">
						<li>Phục vụ cho hơn 300 doanh nghiệp lớn nhỏ. Mỗi năm AZMedia sẽ tư vấn, đào tạo, lên chiến lược Marketing cho hơn 100 doanh nghiệp.</li>
						<li>Mang đến cho hơn 1000 bạn trẻ cơ hội việc làm. Mỗi năm AZMedia sẽ đào tạo nghề và giới thiệu việc làm cho hơn 300 bạn trẻ.</li>
						<li>Đầu tư học viện chuyên nghiên cứu về khởi nghiệp, giải pháp doanh nghiệp, quản trị và Marketing trong tương lai.</li>
					</ul>
				</div>
				<div class="vm-col">
					<h2>Sứ Mệnh Của AZMedia</h2>
					<ul class="vm-list">
						<li>Thông qua đào tạo, tư vấn để khai mở tư duy, định hướng phát triển đúng đắn cho cá nhân và doanh nghiệp.</li>
						<li>Trang bị nghề nghiệp cho các bạn trẻ bao gồm các nghề hot, dễ kiếm việc làm và có cơ hội phát triển, nghề liên quan đến lĩnh vực Marketing.</li>
						<li>Dẫn dắt doanh nghiệp: đồng hành với doanh nghiệp để xây dựng hệ thống Marketing phát triển lâu dài, định hướng phát triển thương hiệu.</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- CORE VALUES -->
	<section class="values-section" id="values">
		<div class="container">
			<div class="section-tag reveal" style="text-align:center">Giá Trị Cốt Lõi Của AZMedia</div>
			<p class="section-sub reveal" style="text-align:center;margin:0 auto 4rem">AZMedia mang theo những phương châm sau làm giá trị cốt lõi để cống hiến cho cuộc đời.</p>

			<!-- Đạo Đức -->
			<div class="value-block">
				<div class="value-img reveal reveal-left" style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2019/07/cdx-1.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
					<div style="text-align:center">
						<div style="font-size:5rem"></div>
					</div>
				</div>
				<div class="reveal reveal-right">
					<div class="value-tag">Tố Chất Phải Có Đầu Tiên</div>
					<div class="value-title">Đạo Đức</div>
					<div class="value-text">
						<p>Với AZMedia, đạo đức được xem là giá trị cốt lõi ảnh hưởng đến danh tiếng công ty, là nền tảng cho sự phát triển bền vững. Chúng tôi luôn chân thành, mang lại giá trị thật, chất lượng thật cho đối tác học viên của mình.</p>
						<p>Chúng tôi luôn coi đạo đức nói chung và đạo đức trong kinh doanh nói riêng là kim chỉ nam cho các hoạt động mỗi ngày. Đảm bảo luôn sát cánh bên đối tác đồng hành, không bỏ rơi các đối tác dù trong hoàn cảnh khó khăn.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- TRI TUE - dark section -->
	<div class="value-dark">
		<div class="container">
			<div class="value-block">
				<div class="reveal reveal-left">
					<div class="value-tag">Tri Thức Là Sức Mạnh</div>
					<div class="value-title">Trí Tuệ</div>
					<div class="value-text">
						<p>Có câu "tri thức chính là sức mạnh" nên AZMedia không bao giờ tự mãn với kiến thức mình có. Chúng tôi luôn cập nhật, tìm hiểu sâu chuyên môn, ứng dụng khoa học công nghệ để nâng cao chất lượng đào tạo.</p>
						<p>AZMedia luôn để cao tinh thần dám nghĩ, dám làm và luôn là địa chỉ tin cậy của mọi đối tác, khách hàng.</p>
						<p>Chúng tôi luôn sống và làm việc theo tư duy của người thành công. AZMedia luôn nỗ lực tìm tòi, sáng tạo, tiếp thu những kiến thức mới để hoàn thành tốt sứ mệnh của mình.</p>
					</div>
				</div>
				<div class="value-img reveal reveal-left"
					style="background-image: url('https://cdn.thuvienphapluat.vn/phap-luat/2022-2/PH/260824/so-huu-tri-tue.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
					<div style="text-align:center">
						<div style="font-size:5rem"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- MOI TRUONG -->
	<section style="background:var(--white);padding:5rem 2rem">
		<div class="container">
			<div class="value-block">
				<div class="value-img reveal reveal-left"
					style="background-image: url('https://azmedia.com.vn/wp-content/uploads/elementor/thumbs/khoa-hoc-1-e1615437173924-p41mau7gffauis19fxictet1ldfxtrdepkyh1mpuwc.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
					<div style="text-align:center">
						<div style="font-size:5rem"></div>
					</div>
				</div>
				<div class="reveal reveal-right">
					<div class="value-tag">Nơi Để Chọn Bạn Đồng Hành</div>
					<div class="value-title">Môi Trường</div>
					<div class="value-text">
						<p>Có 3 thứ trong cuộc đời bạn: Bạn tốt của bạn là ai? Thầy giỏi của bạn là ai? Và sách của bạn? AZMedia luôn mong muốn tạo dựng một môi trường thầy + bạn + sách hiệu quả.</p>
						<p>AZMedia có sân chơi, câu lạc bộ ngoại khóa, thông qua các hoạt động ngoại khóa bạn sẽ được rèn luyện cả thể chất lẫn tinh thần. Hơn nữa, bạn còn có thể tìm cho mình được những người bạn hiền, bạn tốt, những người bạn đồng hành cùng chí hướng.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- TAN TAM - dark -->
	<div class="value-dark">
		<div class="container">
			<div class="value-block">
				<div class="reveal reveal-left">
					<div class="value-tag">Hết Lòng Và Trách Nhiệm</div>
					<div class="value-title">Tận Tâm</div>
					<div class="value-text">
						<p>AZMedia luôn đặt chữ tâm làm nền tảng. Tâm vốn là trái tim con người, mọi hoạt động đều phải xuất phát từ tâm. Đó là làm việc hết sức, hết lòng, làm việc bằng cái tâm, trách nhiệm với học viên lẫn đối tác.</p>
						<p>Với AZMedia tâm chính là gốc rễ của thành công "Có tâm ắt sẽ có tầm". Chúng tôi hiểu rằng, làm việc gì cũng cần phải có tình yêu, có đam mê mới có thể truyền tải được năng lượng đó vào mỗi hành động.</p>
					</div>
				</div>
				<div class="value-img reveal reveal-left"
					style="background-image: url('https://azmedia.com.vn/wp-content/uploads/elementor/thumbs/172b4572019ff1c1a88e-1-scaled-e1615437350997-p41mfgkw13mllrblgffbkqtmqknwo6pwcgfezlv6b0.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
					<div style="text-align:center">
						<div style="font-size:5rem"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- CAM KET -->
	<section style="background:var(--white);padding:5rem 2rem">
		<div class="container">
			<div style="max-width:700px;margin:0 auto">
				<div class="section-tag reveal" style="text-align:center">Phải Hoàn Thành Được Mục Tiêu</div>
				<h2 class="section-title reveal" style="text-align:center">Cam Kết</h2>
				<div class="reveal" style="font-size:.95rem;line-height:1.9;color:var(--text)">
					<p style="margin-bottom:1rem">Muốn hiểu được giá trị của sự cam kết thì bạn phải hiểu được giá trị của lòng tin. Trong kinh doanh và lẫn trong cuộc sống, chúng ta dễ dàng đặt ra những mục tiêu, những lời hứa hẹn và chúng ta cũng dễ dàng không thực hiện được điều hứa hẹn ấy. Thế là lòng tin ở nhau bị tổn giảm liên tục.</p>
					<p>Cam kết giúp bạn ý thức hơn trong việc giữ gìn lời hứa, tiến độ công việc. Có cam kết thì lòng tin mới giữ vững giá trị. Vì thế, khi bắt đầu một dự án, một công việc, một hành trình, AZMedia luôn cam kết với khách hàng, đối tác và những người bạn đồng hành.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- INNOVATION & RESULT -->
	<section class="result-section">
		<div class="container">
			<div class="result-grid">
				<div class="value-img reveal reveal-left"
					style="background-image: url('https://azmedia.com.vn/wp-content/uploads/2019/07/cdx-1.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; border-radius: 10px; min-height: 180px; position: relative; margin-top: 15px;">
					<div style="text-align:center">
						<div style="font-size:5rem"></div>
					</div>
				</div>
				<div class="reveal reveal-right">
					<div class="section-tag">Điều Tất Yếu Phải Đến</div>
					<h2 class="section-title">Kết Quả</h2>
					<div style="font-size:.95rem;line-height:1.9;color:var(--text)">
						<p style="margin-bottom:.8rem">AZMedia – Chúng tôi, những chuyên gia, mỗi người một hoàn cảnh, một cá tính khác nhau. Nhưng tất cả đều có một điểm chung duy nhất, đó là khát khao được cho đi.</p>
						<p style="margin-bottom:.8rem">AZMedia luôn cố gắng hết mình trong vai trò người dẫn đường, người bạn đáng tin cậy của mọi đối tác. Với những cam kết của mình, có thể nói chúng tôi đã, đang và sẽ luôn hướng đến mục tiêu phát triển bền vững.</p>
						<p>Với lời cam kết của mình, đội ngũ huấn luyện của AZMedia sẽ giúp các đối tác, khách hàng tiếp cận với hàng trăm chiến lược tạo ra lợi nhuận.</p>
					</div>
				</div>
			</div>
			<div style="margin-top:4rem" class="reveal">
				<div style="background:var(--white);border-radius:14px;padding:2.5rem">
					<h3 style="font-size:1.4rem;font-weight:800;margin-bottom:1.2rem">Truyền Thống Và Đổi Mới Sáng Tạo</h3>
					<p style="font-size:.95rem;line-height:1.9;color:var(--text)">Truyền thống trong một tổ chức không chỉ đơn thuần là những gì chúng ta đã trải qua, mà còn là một bức tranh phong phú về nguồn gốc mà chúng ta phát triển từ đó. Nó giúp chúng ta hiểu rõ hơn về những giá trị cốt lõi, những nguyên tắc và các tiêu chuẩn đã định hình nên bản sắc và văn hóa của tổ chức. Chúng ta biết rõ chúng ta là ai, nhưng bên cạnh đó, trong một thế giới đang thay đổi nhanh chóng, chúng ta không thể ngừng lại. Sự đổi mới và sáng tạo là những yếu tố thiết yếu giúp chúng ta thích ứng và phát triển hơn nữa.</p>
				</div>
			</div>
		</div>
	</section>



	<script>
		// Navbar scroll effect
		const nav = document.getElementById('navbar');
		window.addEventListener('scroll', () => {
			nav.classList.toggle('scrolled', window.scrollY > 50);
			const bt = document.getElementById('back-top');
			bt.classList.toggle('show', window.scrollY > 400);
		});

		// Scroll reveal
		const ro = new IntersectionObserver((entries) => {
			entries.forEach(e => {
				if (e.isIntersecting) e.target.classList.add('visible');
			});
		}, {
			threshold: 0.12,
			rootMargin: '0px 0px -50px 0px'
		});

		document.querySelectorAll('.reveal,.reveal-left,.reveal-right,.reveal-scale').forEach(el => ro.observe(el));

		// Counter animation
		function animateCounter(el, target, suffix) {
			let start = 0;
			const step = Math.ceil(target / 60);
			const timer = setInterval(() => {
				start += step;
				if (start >= target) {
					start = target;
					clearInterval(timer);
				}
				el.textContent = start + (suffix || '');
			}, 25);
		}

		const statsObserver = new IntersectionObserver((entries) => {
			entries.forEach(e => {
				if (e.isIntersecting) {
					const nums = e.target.querySelectorAll('.stat-num');
					nums.forEach(n => {
						const text = n.textContent;
						const match = text.match(/(\d+)(\+?)/);
						if (match) animateCounter(n, parseInt(match[1]), match[2] || '');
					});
					statsObserver.unobserve(e.target);
				}
			});
		}, {
			threshold: 0.5
		});

		const heroStats = document.querySelector('.hero-stats');
		if (heroStats) statsObserver.observe(heroStats);
	</script>
</body>

</html>



<?php get_footer(); // Nếu muốn giữ Footer của theme 
?>