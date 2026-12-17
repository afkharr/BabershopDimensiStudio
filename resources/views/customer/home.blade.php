@extends('Layouts.customer.app')
@section('title', $studio->nama_studio ?? 'Dimensi Studio')
@section('meta', $studio->deskripsi ?? 'Dimensi Studio, tempat untuk menemukan gaya dan pengalaman grooming yang lebih personal.')
@section('body-class', 'is-home')

@push('styles')
    <style>
        /* ===== DEMENSI STUDIO · CUSTOMER HOME ===== */
        .wrap {
            padding-left: 6.5vw;
            padding-right: 6.5vw
        }

        .label {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 10px;
            letter-spacing: .2em;
            text-transform: uppercase;
            margin-bottom: 34px
        }

        .label:before {
            content: "";
            width: 34px;
            height: 1px;
            background: currentColor
        }

        .label span {
            opacity: .6
        }

        .it,
        .sec-title em,
        .cta-title em {
            font-family: var(--serif);
            font-style: italic;
            font-weight: 500
        }

        .sec-title {
            font-size: clamp(40px, 6.2vw, 92px);
            line-height: .96;
            letter-spacing: -.055em;
            font-weight: 500;
            margin: 0
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 100svh;
            padding: 140px 6.5vw 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background: radial-gradient(ellipse at 78% 45%, rgba(216, 255, 101, .1), transparent 45%), var(--ink)
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            pointer-events: none
        }

        .grid-lines {
            position: absolute;
            inset: 0;
            background: linear-gradient(var(--line-l) 1px, transparent 1px) 0 0/100% 25%, linear-gradient(90deg, var(--line-l) 1px, transparent 1px) 0 0/12.5% 100%;
            opacity: .35;
            mask-image: radial-gradient(ellipse at 70% 50%, #000, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at 70% 50%, #000, transparent 70%)
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1.25fr .75fr;
            align-items: center;
            gap: 4vw
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 30px;
            font-size: 10px;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: var(--gray)
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 0 0 rgba(216, 255, 101, .6);
            animation: ping 2.4s infinite
        }

        @keyframes ping {
            70% {
                box-shadow: 0 0 0 10px transparent
            }

            100% {
                box-shadow: 0 0 0 0 transparent
            }
        }

        .hero-title {
            margin: 0;
            font-size: clamp(54px, 9.4vw, 150px);
            line-height: .88;
            letter-spacing: -.065em;
            font-weight: 600
        }

        .hero-title .l {
            display: block
        }

        .hero-title .it {
            color: var(--lime);
            letter-spacing: -.05em
        }

        .hero-lead {
            max-width: 400px;
            margin: 34px 0 38px;
            color: #a3a29b;
            font-size: 14px;
            line-height: 1.9
        }

        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center
        }

        .hero-foot {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid var(--line-l);
            font-size: 9px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gray)
        }

        .scroll-cue {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .scroll-cue i {
            width: 46px;
            height: 1px;
            background: var(--lime);
            transform-origin: left;
            animation: cue 2.2s var(--ease) infinite
        }

        @keyframes cue {
            0% {
                transform: scaleX(0)
            }

            60% {
                transform: scaleX(1)
            }

            100% {
                transform: scaleX(1);
                opacity: 0
            }
        }

        .orb {
            position: absolute;
            right: -10%;
            top: 8%;
            width: clamp(280px, 46vw, 700px);
            aspect-ratio: 1;
            border-radius: 50%;
            border: 1px solid rgba(216, 255, 101, .16);
            box-shadow: inset 0 0 120px rgba(216, 255, 101, .05)
        }

        /* 3D stage */
        .stage {
            position: relative;
            height: min(62vh, 560px);
            min-height: 420px;
            transform-style: preserve-3d
        }

        .layer {
            position: absolute;
            transform-style: preserve-3d
        }

        .layer>* {
            will-change: transform
        }

        .l-ring {
            inset: 6% 2% 6% 8%
        }

        .l-ring>i {
            display: block;
            width: 100%;
            height: 100%;
            border: 1px solid rgba(216, 255, 101, .3);
            border-radius: 50%;
            transform: rotateX(62deg) rotateZ(-24deg)
        }

        .l-back {
            left: 14%;
            top: 8%;
            width: 62%;
            height: 84%
        }

        .l-back>i {
            display: block;
            height: 100%;
            border: 1px solid var(--line-l);
            border-radius: 6px;
            background: linear-gradient(160deg, rgba(255, 255, 255, .06), rgba(255, 255, 255, 0));
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            transform: translateZ(-30px)
        }

        .l-main {
            left: 24%;
            top: 14%;
            width: 56%
        }

        .portrait {
            position: relative;
            aspect-ratio: 4/5;
            border-radius: 6px;
            overflow: hidden;
            background: #1d1d1a;
            border: 1px solid var(--line-l);
            box-shadow: 0 40px 80px rgba(0, 0, 0, .5)
        }

        .portrait img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(.85) contrast(1.05)
        }

        .portrait:after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 55%, rgba(16, 16, 15, .9))
        }

        .portrait .mono,
        .ph {
            display: grid;
            place-items: center;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 30%, #3c3c36, #1b1b19 70%);
            color: rgba(245, 244, 239, .14);
            font: italic 500 clamp(80px, 12vw, 170px)/1 var(--serif)
        }

        .portrait figcaption {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 16px;
            z-index: 2
        }

        .portrait figcaption small {
            display: block;
            font-size: 9px;
            letter-spacing: .2em;
            color: var(--lime);
            margin-bottom: 6px
        }

        .portrait figcaption strong {
            font-size: 18px;
            font-weight: 500;
            letter-spacing: -.02em
        }

        .chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 99px;
            border: 1px solid var(--line-l);
            background: rgba(24, 24, 22, .72);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            font-size: 10px;
            letter-spacing: .14em;
            text-transform: uppercase;
            white-space: nowrap
        }

        .chip b {
            color: var(--lime);
            font-weight: 600
        }

        .l-c1 {
            left: 0;
            top: 22%
        }

        .l-c2 {
            right: 0;
            bottom: 12%
        }

        .float {
            animation: float 7s ease-in-out infinite
        }

        .l-c2 .float {
            animation-delay: -3s
        }

        @keyframes float {
            50% {
                transform: translateY(-10px)
            }
        }

        .vtag {
            right: 4%;
            top: 8%;
            writing-mode: vertical-rl;
            font-size: 9px;
            letter-spacing: .34em;
            color: var(--gray)
        }

        /* marquee */
        .marquee {
            overflow: hidden;
            background: var(--lime);
            color: var(--ink);
            padding: 18px 0;
            white-space: nowrap
        }

        .marquee-track {
            display: inline-flex;
            gap: 48px;
            animation: marquee 32s linear infinite;
            font-size: clamp(18px, 2.4vw, 30px);
            letter-spacing: -.03em;
            font-weight: 600
        }

        .marquee-track span {
            display: inline-flex;
            align-items: center;
            gap: 48px
        }

        .marquee-track span:after {
            content: "✳";
            font-size: .7em
        }

        @keyframes marquee {
            to {
                transform: translateX(-50%)
            }
        }

        /* INTRO */
        .intro {
            background: var(--ivory);
            color: var(--ink);
            padding: 150px 0 160px
        }

        .intro-title {
            max-width: 1100px;
            margin: 0;
            font-size: clamp(34px, 5.8vw, 86px);
            line-height: 1.06;
            letter-spacing: -.05em;
            font-weight: 500
        }

        .intro-title em {
            color: #6f6f67
        }

        .intro-grid {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 8vw;
            align-items: start;
            margin-top: 90px
        }

        .intro-card {
            position: relative;
            aspect-ratio: 4/5;
            max-width: 380px;
            border-radius: 6px;
            background: var(--ink);
            color: var(--ivory);
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(16, 16, 15, .22);
            margin-top: 40px
        }

        .intro-card:before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mx, 70%) var(--my, 20%), rgba(216, 255, 101, .28), transparent 55%)
        }

        .intro-card>* {
            position: relative
        }

        .intro-card .big {
            font: italic 500 clamp(110px, 14vw, 200px)/.8 var(--serif);
            color: var(--lime)
        }

        .intro-card small {
            font-size: 9px;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #a3a29b
        }

        .intro-card p {
            margin: 10px 0 0;
            font-size: 22px;
            letter-spacing: -.03em;
            line-height: 1.2
        }

        .intro-side p {
            max-width: 430px;
            margin: 0 0 50px;
            color: #5f5f58;
            font-size: 14px;
            line-height: 2
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            margin: 0;
            border-top: 1px solid var(--line)
        }

        .facts div {
            padding: 22px 18px 0 0
        }

        .facts dt {
            font-size: 9px;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #85857e
        }

        .facts dd {
            margin: 10px 0 0;
            font-size: clamp(22px, 2.6vw, 34px);
            letter-spacing: -.05em;
            font-weight: 500
        }

        /* BARBERS */
        .barbers {
            padding: 140px 0 150px;
            background: var(--ink);
            border-radius: 28px 28px 0 0;
            margin-top: -28px;
            position: relative
        }

        .sec-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 40px;
            margin-bottom: 64px
        }

        .sec-head h2 em {
            color: var(--lime)
        }

        .sec-head p {
            max-width: 290px;
            margin: 0;
            color: var(--gray);
            font-size: 13px;
            line-height: 1.9
        }

        .barber-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 250px));
            gap: 26px;
            justify-content: start;
            perspective: 1200px
        }

        .barber-card {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 18px
        }

        .b-photo {
            position: relative;
            aspect-ratio: 4/5;
            overflow: hidden;
            border-radius: 6px;
            background: #1b1b19;
            border: 1px solid var(--line-l);
            transition: border-color .4s
        }

        .b-photo img,
        .b-photo .ph {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s var(--ease), filter .6s
        }

        .b-photo .ph {
            font-size: 96px
        }

        .b-photo:after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 60%, rgba(16, 16, 15, .55));
            pointer-events: none
        }

        .b-photo:before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 2;
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(216, 255, 101, .2), transparent 50%);
            opacity: 0;
            transition: opacity .4s;
            pointer-events: none
        }

        .barber-card:hover .b-photo {
            border-color: rgba(216, 255, 101, .55)
        }

        .barber-card:hover .b-photo:before {
            opacity: 1
        }

        .barber-card:hover .b-photo img {
            transform: scale(1.07);
            filter: saturate(1.05)
        }

        .b-num {
            position: absolute;
            top: 12px;
            left: 14px;
            z-index: 3;
            font-size: 9px;
            letter-spacing: .2em;
            color: var(--lime)
        }

        .b-info {
            display: flex;
            flex-direction: column;
            gap: 6px
        }

        .b-info h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 500;
            letter-spacing: -.04em
        }

        .b-role {
            font-size: 9px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gray)
        }

        .b-desc {
            margin: 4px 0 0;
            color: #8f8e87;
            font-size: 12px;
            line-height: 1.7;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden
        }

        .avail {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            align-self: flex-start;
            margin-top: 8px;
            padding: 7px 12px;
            border-radius: 99px;
            border: 1px solid var(--line-l);
            font-size: 9px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #d0d0c8
        }

        .avail i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gray)
        }

        .avail.on i {
            background: var(--lime);
            box-shadow: 0 0 10px var(--lime);
            animation: ping 2.4s infinite
        }

        .barber-empty {
            grid-column: 1/-1;
            color: var(--gray);
            font-size: 13px
        }

        /* EXPERIENCE */
        .exp {
            background: var(--ivory);
            color: var(--ink);
            padding: 150px 0 160px;
            position: relative;
            overflow: hidden
        }

        .exp-bg {
            position: absolute;
            right: -4vw;
            top: 6%;
            font: italic 500 clamp(260px, 40vw, 640px)/.8 var(--serif);
            color: transparent;
            -webkit-text-stroke: 1px rgba(16, 16, 15, .12);
            pointer-events: none;
            user-select: none
        }

        .exp-grid {
            position: relative;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 7vw;
            align-items: start
        }

        .exp-text {
            position: sticky;
            top: 130px
        }

        .exp-text .sec-title em {
            color: #6f6f67
        }

        .exp-text p {
            max-width: 400px;
            margin: 34px 0 0;
            color: #5f5f58;
            font-size: 14px;
            line-height: 2
        }

        .stack {
            display: grid;
            gap: 22px;
            perspective: 1100px
        }

        .step {
            position: relative;
            display: grid;
            grid-template-columns: 70px 1fr;
            gap: 24px;
            padding: 34px;
            border-radius: 8px;
            background: var(--ink);
            color: var(--ivory);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .06);
            box-shadow: 0 30px 60px rgba(16, 16, 15, .18)
        }

        .step:nth-child(2) {
            margin-left: 5vw
        }

        .step:nth-child(3) {
            margin-left: 2vw
        }

        .spot:before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(420px circle at var(--x, 80%) var(--y, 0%), rgba(216, 255, 101, .16), transparent 60%);
            pointer-events: none
        }

        .step>* {
            position: relative
        }

        .step .n {
            font: italic 500 44px/1 var(--serif);
            color: var(--lime)
        }

        .step h3 {
            margin: 0 0 10px;
            font-size: 26px;
            letter-spacing: -.045em;
            font-weight: 500
        }

        .step p {
            margin: 0;
            color: #a3a29b;
            font-size: 13px;
            line-height: 1.85
        }

        .step .bar {
            display: block;
            height: 1px;
            background: var(--lime);
            margin-top: 24px;
            opacity: .6
        }

        /* VISIT */
        .visit {
            background: var(--ink);
            padding: 150px 0
        }

        .visit-grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 5vw;
            align-items: stretch
        }

        .visit-copy {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 46px
        }

        .addr {
            max-width: 440px;
            margin: 30px 0 0;
            color: #b4b3ac;
            font-size: 16px;
            line-height: 1.8;
            letter-spacing: -.01em
        }

        .visit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px
        }

        .map-panel {
            position: relative;
            min-height: 340px;
            border-radius: 8px;
            border: 1px solid var(--line-l);
            overflow: hidden;
            background: linear-gradient(var(--line-l) 1px, transparent 1px) 0 0/48px 48px, linear-gradient(90deg, var(--line-l) 1px, transparent 1px) 0 0/48px 48px, #141412;
            display: block
        }

        .map-panel:before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 55% 48%, rgba(216, 255, 101, .2), transparent 45%)
        }

        .pin {
            position: absolute;
            left: 55%;
            top: 48%;
            width: 22px;
            height: 22px;
            margin: -11px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 0 10px rgba(216, 255, 101, .15), 0 0 0 26px rgba(216, 255, 101, .07)
        }

        .map-panel span {
            position: absolute;
            left: 22px;
            bottom: 20px;
            font-size: 9px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #d0d0c8
        }

        .map-open-link {
            position: absolute;
            right: 16px;
            bottom: 14px;
            z-index: 2;
            padding: 9px 13px;
            border: 1px solid rgba(216, 255, 101, .45);
            border-radius: 99px;
            background: rgba(16, 16, 15, .88);
            color: var(--lime);
            font-size: 9px;
            letter-spacing: .14em;
            text-transform: uppercase;
            text-decoration: none
        }

        .map-open-link:hover {
            background: var(--lime);
            color: var(--ink)
        }

        .hours-card {
            margin-top: 22px;
            border: 1px solid var(--line-l);
            border-radius: 8px;
            padding: 28px;
            display: grid;
            gap: 22px;
            background: #141412
        }

        .hours-main {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap
        }

        .hours-main small,
        .hours-row small {
            display: block;
            font-size: 9px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gray);
            margin-bottom: 10px
        }

        .hours-main strong {
            font-size: clamp(30px, 4vw, 52px);
            letter-spacing: -.06em;
            font-weight: 500
        }

        .now {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 9px;
            letter-spacing: .16em;
            text-transform: uppercase;
            padding: 8px 13px;
            border-radius: 99px;
            border: 1px solid var(--line-l);
            color: #b4b3ac
        }

        .now i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gray)
        }

        .now.is-open {
            color: var(--lime);
            border-color: rgba(216, 255, 101, .4)
        }

        .now.is-open i {
            background: var(--lime);
            box-shadow: 0 0 10px var(--lime)
        }

        .hours-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--line-l)
        }

        .hours-row strong {
            font-weight: 500;
            font-size: 14px
        }

        /* CTA */
        .cta {
            padding: 0 2.2vw 2.2vw;
            background: var(--ink)
        }

        .cta-box {
            position: relative;
            background: var(--lime);
            color: var(--ink);
            border-radius: 18px;
            padding: clamp(70px, 11vw, 160px) 6vw;
            text-align: center;
            overflow: hidden
        }

        .cta-box:before {
            content: "";
            position: absolute;
            width: 70vw;
            aspect-ratio: 1;
            left: 50%;
            top: 50%;
            translate: -50% -50%;
            border: 1px solid rgba(16, 16, 15, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 8vw rgba(16, 16, 15, .03), 0 0 0 16vw rgba(16, 16, 15, .025)
        }

        .cta-box>* {
            position: relative
        }

        .cta .label {
            justify-content: center
        }

        .cta-title {
            margin: 0 0 30px;
            font-size: clamp(46px, 9vw, 140px);
            line-height: .9;
            letter-spacing: -.065em;
            font-weight: 600
        }

        .cta-sub {
            max-width: 420px;
            margin: 0 auto 44px;
            font-size: 14px;
            line-height: 1.9;
            color: #3b4020
        }

        .cta-link {
            display: block;
            margin-top: 26px;
            font-size: 10px;
            letter-spacing: .16em;
            text-transform: uppercase;
            border-bottom: 1px solid;
            width: max-content;
            margin-inline: auto
        }

        /* TABLET */
        @media(max-width:1000px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 30px
            }

            .hero {
                padding-top: 120px
            }

            .stage {
                min-height: 380px;
                height: 48vh;
                max-width: 520px;
                margin: 10px auto 0;
                width: 100%
            }

            .intro,
            .exp,
            .visit {
                padding: 110px 0
            }

            .barbers {
                padding: 110px 0
            }

            .intro-grid {
                grid-template-columns: 1fr;
                gap: 50px;
                margin-top: 60px
            }

            .intro-card {
                margin: 0;
                max-width: 320px
            }

            .exp-grid,
            .visit-grid {
                grid-template-columns: 1fr;
                gap: 50px
            }

            .exp-text {
                position: static
            }

            .step:nth-child(n) {
                margin-left: 0
            }

            .barber-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        /* MOBILE: own composition, not a shrunk desktop */
        @media(max-width:640px) {

            .wrap,
            .hero {
                padding-left: 5vw;
                padding-right: 5vw
            }

            .hero {
                padding-top: 104px;
                padding-bottom: 26px
            }

            .hero-title {
                font-size: clamp(50px, 16vw, 76px);
                letter-spacing: -.06em
            }

            .hero-lead {
                font-size: 13px;
                margin: 24px 0 28px
            }

            .hero-cta .btn {
                width: 100%;
                justify-content: space-between
            }

            .hero-cta .btn-ghost {
                justify-content: center
            }

            .stage {
                min-height: 330px;
                height: 330px
            }

            .l-main {
                left: 20%;
                width: 62%
            }

            .l-c1 {
                top: 6%
            }

            .l-c2 {
                bottom: 2%
            }

            .vtag {
                display: none
            }

            .chip {
                font-size: 9px;
                padding: 10px 13px
            }

            .hero-foot {
                margin-top: 34px
            }

            .hero-foot span:first-child {
                display: none
            }

            .sec-head {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                margin-bottom: 40px
            }

            .sec-title {
                font-size: clamp(38px, 12vw, 56px)
            }

            .intro-title {
                font-size: clamp(30px, 9.4vw, 46px)
            }

            .facts {
                grid-template-columns: 1fr 1fr
            }

            .facts div:last-child {
                grid-column: 1/-1
            }

            .barber-grid {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 16px;
                margin: 0 -5vw;
                padding: 0 5vw 10px;
                scrollbar-width: none
            }

            .barber-grid::-webkit-scrollbar {
                display: none
            }

            .barber-card {
                flex: 0 0 68%;
                scroll-snap-align: start
            }

            .step {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 26px
            }

            .step .n {
                font-size: 34px
            }

            .hours-card {
                padding: 22px
            }

            .cta {
                padding: 0 3vw 3vw
            }

            .cta-box {
                border-radius: 12px
            }

            .cta .btn {
                width: 100%;
                justify-content: space-between
            }
        }
    

        /* RESPONSIVE PATCH ONLY
           Mempertahankan desain asli, 3D, animasi, hover, markup, dan logic Blade.
           Aturan berikut hanya menyesuaikan layout pada tablet dan layar HP. */

        @media (max-width: 640px) {
            .wrap {
                padding-left: 5vw;
                padding-right: 5vw;
            }

            .hero-inner,
            .intro-grid,
            .exp-grid,
            .visit-grid {
                min-width: 0;
            }

            .hero {
                min-height: auto;
                min-height: 100svh;
                gap: 28px;
            }

            .hero-inner {
                grid-template-columns: minmax(0, 1fr);
            }

            .hero-inner > div:first-child,
            .hero-lead,
            .sec-head > div,
            .sec-head p,
            .intro-side,
            .exp-text,
            .visit-copy {
                min-width: 0;
                max-width: 100%;
            }

            .eyebrow,
            .label {
                font-size: 9px;
                letter-spacing: .14em;
                gap: 10px;
            }

            .label {
                margin-bottom: 24px;
            }

            .label:before {
                flex: 0 0 24px;
                width: 24px;
            }

            .hero-title {
                font-size: clamp(46px, 13.5vw, 70px);
                line-height: .94;
                overflow-wrap: anywhere;
            }

            .hero-lead {
                line-height: 1.75;
            }

            .hero-cta {
                width: 100%;
            }

            .hero-cta .btn,
            .cta .btn {
                max-width: 100%;
                box-sizing: border-box;
            }

            /* Stage 3D asli tetap dipakai; hanya ukurannya disesuaikan */
            .stage {
                width: 100%;
                max-width: 420px;
                min-height: 300px;
                height: clamp(300px, 82vw, 360px);
                margin: 0 auto;
                overflow: visible;
            }

            .l-main {
                left: 21%;
                top: 12%;
                width: 59%;
            }

            .l-back {
                left: 12%;
                top: 7%;
                width: 65%;
                height: 84%;
            }

            .l-ring {
                inset: 7% 1% 7% 5%;
            }

            .l-c1 {
                left: 0;
                top: 8%;
            }

            .l-c2 {
                right: 0;
                bottom: 3%;
            }

            .chip {
                max-width: 72vw;
                white-space: normal;
                font-size: 8px;
                line-height: 1.4;
                padding: 9px 11px;
            }

            .hero-foot {
                gap: 12px;
                font-size: 8px;
                letter-spacing: .12em;
            }

            .scroll-cue {
                gap: 8px;
            }

            .scroll-cue i {
                width: 28px;
            }

            .marquee {
                padding: 13px 0;
            }

            .marquee-track,
            .marquee-track span {
                gap: 24px;
            }

            .intro,
            .barbers,
            .exp,
            .visit {
                padding-top: 76px;
                padding-bottom: 82px;
            }

            .intro-title {
                font-size: clamp(30px, 8.8vw, 44px);
                line-height: 1.08;
                overflow-wrap: anywhere;
            }

            .intro-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 34px;
                margin-top: 42px;
            }

            .intro-card {
                width: min(100%, 300px);
                max-width: 100%;
                box-sizing: border-box;
                aspect-ratio: 4 / 5;
                padding: 24px;
            }

            .intro-card .big {
                font-size: clamp(100px, 30vw, 160px);
            }

            .facts {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .facts div {
                min-width: 0;
                padding-right: 12px;
            }

            .facts div:last-child {
                grid-column: 1 / -1;
            }

            .sec-head {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
                margin-bottom: 34px;
            }

            .sec-title {
                font-size: clamp(36px, 10.5vw, 54px);
                line-height: .98;
                overflow-wrap: anywhere;
            }

            /* Barber cards tampil utuh di HP, bukan terpotong di sisi layar */
            .barber-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 30px;
                width: 100%;
                margin: 0;
                padding: 0;
                overflow: visible;
                perspective: 1200px;
            }

            .barber-card {
                width: 100%;
                min-width: 0;
                flex: initial;
                scroll-snap-align: unset;
            }

            .b-photo {
                width: 100%;
                aspect-ratio: 4 / 4.6;
            }

            .b-info,
            .b-info h3,
            .b-desc {
                min-width: 0;
                max-width: 100%;
                overflow-wrap: anywhere;
            }

            .b-role,
            .avail {
                letter-spacing: .1em;
                font-size: 8px;
            }

            .avail {
                max-width: 100%;
                box-sizing: border-box;
                white-space: normal;
                line-height: 1.4;
            }

            .step {
                grid-template-columns: 42px minmax(0, 1fr);
                gap: 16px;
                padding: 22px;
            }

            .step h3 {
                font-size: clamp(21px, 6vw, 26px);
            }

            .step p {
                overflow-wrap: anywhere;
            }

            .exp-bg {
                right: -12vw;
                font-size: 55vw;
            }

            .visit-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 34px;
            }

            .addr {
                font-size: 14px;
                overflow-wrap: anywhere;
            }

            .visit-actions {
                width: 100%;
            }

            .visit-actions .btn {
                max-width: 100%;
                box-sizing: border-box;
            }

            .map-panel {
                min-height: 260px;
            }

            .map-open-link {
                right: 10px;
                bottom: 10px;
                padding: 8px 10px;
                font-size: 8px;
            }

            .hours-card {
                padding: 18px;
                gap: 18px;
            }

            .hours-row {
                gap: 14px;
                flex-wrap: wrap;
            }

            .hours-row > div {
                min-width: 0;
            }

            .hours-row strong {
                font-size: 12px;
                overflow-wrap: anywhere;
            }

            .cta {
                padding: 0 3vw 3vw;
            }

            .cta-box {
                padding: 58px 6vw;
            }

            .cta-title {
                font-size: clamp(40px, 11.5vw, 64px);
                line-height: .96;
                overflow-wrap: anywhere;
            }

            .cta-sub {
                font-size: 13px;
                margin-bottom: 30px;
            }

            .cta-link {
                max-width: 100%;
                font-size: 9px;
                letter-spacing: .1em;
                text-align: center;
                overflow-wrap: anywhere;
            }
        }

        @media (max-width: 380px) {
            .hero {
                padding-top: 96px;
            }

            .hero-title {
                font-size: clamp(42px, 12.5vw, 50px);
            }

            .stage {
                min-height: 270px;
                height: 290px;
            }

            .chip {
                max-width: 68vw;
                font-size: 7px;
                padding: 8px 9px;
            }

            .sec-title {
                font-size: 35px;
            }

            .step {
                grid-template-columns: 1fr;
                gap: 10px;
                padding: 20px;
            }

            .hours-main strong {
                font-size: 28px;
            }

            .hours-row {
                flex-direction: column;
            }

            .hours-row > div:last-child {
                text-align: left !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            /* Tidak mematikan animasi asli; preferensi aksesibilitas tetap dihormati
               oleh browser untuk animasi sistem, sementara efek halaman dipertahankan. */
        }

    </style>
@endpush

@section('content')
    @php
        $open = substr((string) ($studio?->jam_buka ?? '10:00:00'), 0, 5);
        $close = substr((string) ($studio?->jam_tutup ?? '22:00:00'), 0, 5);
        $interval = (int) ($studio?->interval_booking ?? 60);
        $studioName = $studio->nama_studio ?? 'Dimensi Studio';
        $wa = preg_replace('/\D+/', '', (string) ($studio?->no_whatsapp ?? ''));
        if ($wa && str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $lead = $barbers->first(fn($b) => $b->photo) ?? $barbers->first();
        $leadName = $lead?->user?->name ?? null;
    @endphp

    {{-- HERO --}}
    <section class="hero" id="top">
        <div class="hero-bg" aria-hidden="true"><span class="orb" data-parallax=".35"></span><span
                class="grid-lines"></span></div>
        <div class="hero-inner">
            <div>
                <p class="eyebrow" data-hero-in><i class="dot"></i>{{ $studioName }} · The appointment experience</p>
                <h1 class="hero-title"><span class="l" data-split="hero">Your Style.</span><span class="l it"
                        data-split="hero">Our Craft.</span></h1>
                <p class="hero-lead" data-hero-in>Bukan sekadar potong rambut. Sebuah pengalaman untuk menemukan gaya,
                    karakter, dan detail yang paling cocok dengan dirimu.</p>
                <div class="hero-cta" data-hero-in>
                    <a class="btn btn-lime" data-magnetic href="{{ route('booking.create') }}">Book your appointment <b
                            aria-hidden="true">↗</b></a>
                    <a class="btn btn-ghost" href="#barbers">Meet the barbers</a>
                </div>
            </div>

            <div class="stage" data-stage aria-hidden="true">
                <div class="layer l-ring" data-depth=".3"><i></i></div>
                <div class="layer l-back" data-depth=".6"><i></i></div>
                <div class="layer l-main" data-depth="1">
                    <figure class="portrait" style="margin:0">
                        @if($lead && $lead->photo)
                            <img src="{{ asset('storage/' . $lead->photo) }}" alt="" width="520" height="650"
                                fetchpriority="high">
                        @else
                            <div class="mono">D.</div>
                        @endif
                        <figcaption>
                            <small>{{ $leadName ? 'BARBER · ' . strtoupper($studioName) : 'HAIR STUDIO' }}</small><strong>{{ $leadName ?? 'Precision in every detail' }}</strong>
                        </figcaption>
                    </figure>
                </div>
                <div class="layer l-c1" data-depth="1.5">
                    <div class="chip float"><i class="dot"></i>Daily <b>{{ $open }}–{{ $close }}</b></div>
                </div>
                <div class="layer l-c2" data-depth="1.2">
                    <div class="chip float"><b>{{ $barbers->count() }}</b> barbers · live booking</div>
                </div>
                <div class="layer vtag" data-depth=".4"><span>EST. PEKANBARU</span></div>
            </div>
        </div>
        <div class="hero-foot" data-hero-in><span>Precision in every detail</span><span class="scroll-cue">Scroll to explore
                <i></i></span></div>
    </section>

    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
            @for($i = 0; $i < 2; $i++)
                <span>Precision</span><span>Character</span><span>Detail</span><span>Craft</span><span>Your
                    style</span><span>Our craft</span>
            @endfor
        </div>
    </div>

    {{-- STUDIO --}}
    <section class="intro" id="about" data-lift>
        <div class="wrap">
            <div class="label" data-reveal><span>01</span> The studio</div>
            <h2 class="intro-title" data-scrub-words>A place where <em>style meets character.</em> A studio made for
                <em>your own character.</em></h2>
            <div class="intro-grid">
                <div class="intro-card" data-tilt="7" data-reveal>
                    <small>Hair studio · Pekanbaru</small>
                    <span class="big" aria-hidden="true">D.</span>
                    <p>Come calm.<br>Leave sharper.</p>
                </div>
                <div class="intro-side" data-stagger>
                    <p>{{ $studio->deskripsi ?? 'Dimensi Studio menghadirkan ruang grooming yang mengutamakan kenyamanan, ketelitian, dan hasil yang sesuai dengan karakter setiap pelanggan.' }}
                    </p>
                    <dl class="facts">
                        <div>
                            <dt>Barbers</dt>
                            <dd>{{ str_pad($barbers->count(), 2, '0', STR_PAD_LEFT) }}</dd>
                        </div>
                        <div>
                            <dt>Open daily</dt>
                            <dd>{{ $open }}–{{ $close }}</dd>
                        </div>
                        <div>
                            <dt>Slot length</dt>
                            <dd>{{ $interval }} min</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- BARBERS (real data from the Barber model) --}}
    <section class="barbers" id="barbers">
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <div class="label" data-reveal><span>02</span> The people behind the craft</div>
                    <h2 class="sec-title" data-split>Meet our <em>barbers.</em></h2>
                </div>
                <p data-reveal>Setiap barber punya karakter dan pendekatan sendiri. Pilih orang yang menemani pengalaman
                    grooming kamu.</p>
            </div>
            <div class="barber-grid">
                @forelse($barbers as $barber)
                    @php
                        $bName = $barber->user->name ?? 'Dimensi Barber';
                        $bPhoto = $barber->photo ? asset('storage/' . $barber->photo) : null;
                        $on = $barber->status === 'aktif';
                    @endphp
                    <article class="barber-card" data-tilt="8" data-reveal>
                        <div class="b-photo" data-clip>
                            <span class="b-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            @if($bPhoto)<img src="{{ $bPhoto }}" alt="Foto {{ $bName }}" loading="lazy" width="500"
                                height="625">
                            @else<div class="ph" aria-hidden="true">{{ strtoupper(mb_substr($bName, 0, 1)) }}</div>@endif
                        </div>
                        <div class="b-info">
                            <span class="b-role">Barber · {{ $studioName }}</span>
                            <h3>{{ $bName }}</h3>
                            <p class="b-desc">
                                {{ $barber->description ?: 'Detail, presisi, dan perhatian pada setiap potongan.' }}</p>
                            <span
                                class="avail {{ $on ? 'on' : '' }}"><i></i>{{ $on ? 'Available for booking' : ($barber->status === 'cuti' ? 'Sedang cuti' : 'Tidak tersedia') }}</span>
                        </div>
                    </article>
                @empty
                    <p class="barber-empty">Profil barber akan segera tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- EXPERIENCE --}}
    <section class="exp" id="experience">
        <span class="exp-bg" aria-hidden="true" data-parallax=".25">D.</span>
        <div class="wrap exp-grid">
            <div class="exp-text">
                <div class="label" data-reveal><span>03</span> The experience</div>
                <h2 class="sec-title" data-split>More than <em>a haircut.</em></h2>
                <p data-reveal>Pengalaman yang baik dimulai dari hal sederhana: waktu yang teratur, ruang yang nyaman, dan
                    perhatian pada setiap detail. Datang dengan tenang. Pulang dengan gaya yang lebih mencerminkan dirimu.
                </p>
            </div>
            <div class="stack">
                <article class="step spot" data-fan data-tilt="4"><span class="n">01</span>
                    <div>
                        <h3>Reserve &amp; arrive</h3>
                        <p>Pilih tanggal, barber, dan jam yang benar-benar tersedia. Tanpa antre panjang, tanpa
                            menebak-nebak.</p><span class="bar" data-draw></span>
                    </div>
                </article>
                <article class="step spot" data-fan data-tilt="4"><span class="n">02</span>
                    <div>
                        <h3>Talk, then cut</h3>
                        <p>Barber mendengar dulu gaya yang kamu inginkan, lalu mengerjakannya dengan teliti dan terukur.</p>
                        <span class="bar" data-draw></span>
                    </div>
                </article>
                <article class="step spot" data-fan data-tilt="4"><span class="n">03</span>
                    <div>
                        <h3>Finish with intent</h3>
                        <p>Finishing yang rapi supaya hasilnya terasa cocok dan mudah dirawat setelah keluar dari studio.
                        </p><span class="bar" data-draw></span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- LOCATION & HOURS (from StudioSetting) --}}
    <section class="visit" id="visit">
        <div class="wrap visit-grid">
            <div class="visit-copy">
                <div>
                    <div class="label" data-reveal><span>04</span> Visit the studio</div>
                    <h2 class="sec-title" data-split>Find us. <em>Come in.</em></h2>
                    <p class="addr" data-reveal>
                        {{ !empty($studio?->alamat) ? $studio->alamat : 'Alamat lengkap studio akan ditampilkan di sini setelah diisi melalui Pengaturan Studio.' }}
                    </p>
                </div>
                <div class="visit-actions" data-reveal>
                    @if(!empty($studio?->alamat))
                        <a class="btn btn-ghost"
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($studio->alamat) }}"
                            target="_blank" rel="noopener">Open in Maps ↗</a>
                    @endif
                    @if($wa)
                        <a class="btn btn-ghost" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp ↗</a>
                    @endif
                </div>
            </div>
            <div data-reveal>
                <div class="map-panel">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6273346313533!2d101.43485737472344!3d0.5606130994338945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ad1c13466c91%3A0x23e734df1ad85f0!2sDimensi.evo%20Hair%20Studio!5e0!3m2!1sen!2sid!4v1797256359550!5m2!1sen!2sid"
                        title="Lokasi Dimensi.evo Hair Studio di Google Maps"
                        width="600"
                        height="450"
                        style="border:0; width:100%; height:100%; position:absolute; inset:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                    <a class="map-open-link"
                       href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6273346313533!2d101.43485737472344!3d0.5606130994338945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ad1c13466c91%3A0x23e734df1ad85f0!2sDimensi.evo%20Hair%20Studio!5e0!3m2!1sen!2sid!4v1797256359550!5m2!1sen!2sid"
                       target="_blank"
                       rel="noopener"
                       aria-label="Buka Dimensi.evo Hair Studio di Google Maps">
                        <span>Open map ↗</span>
                    </a>
                </div>
                <div class="hours-card">
                    <div class="hours-main">
                        <div><small>Opening hours · daily</small><strong>{{ $open }} — {{ $close }}</strong></div>
                        <span class="now" data-open-now data-open="{{ $open }}" data-close="{{ $close }}"><i></i><span>Open
                                hours</span></span>
                    </div>
                    <div class="hours-row">
                        <div><small>Booking slots</small><strong>Every {{ $interval }} minutes</strong></div>
                        <div style="text-align:right"><small>Timezone</small><strong>WIB</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BOOKING CTA --}}
    <section class="cta" id="book">
        <div class="cta-box">
            <div class="label" data-reveal><span>05</span> Your next appointment</div>
            <h2 class="cta-title" data-split>Your next <em>look starts here.</em></h2>
            <p class="cta-sub" data-reveal>Sudah mengenal studio dan barber kami? Lanjutkan ke kalender untuk memilih
                tanggal, barber, dan jam yang tersedia.</p>
            <a class="btn btn-ink" data-magnetic data-reveal href="{{ route('booking.create') }}">Book your appointment <b
                    aria-hidden="true">↗</b></a>
            <a class="cta-link" href="{{ route('booking.track') }}">Sudah booking? Track your reservation</a>
        </div>
    </section>
@endsection