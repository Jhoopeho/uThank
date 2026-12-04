@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Lending Demo</title>

        <style>
            * {
                box-sizing: border-box;
            }

            body {
                min-height: 100vh;
                margin: 0;
                background: #f5f5f4;
                color: #1c1917;
                font-family: system-ui, sans-serif;
                line-height: 1.5;
            }

            header {
                background: #042f2e;
                color: #fff;
            }

            header > div {
                display: flex;
                max-width: 72rem;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin: 0 auto;
                padding: 1rem;
            }

            header span {
                font-size: 1.125rem;
                font-weight: 600;
                letter-spacing: -0.025em;
            }

            nav {
                display: flex;
                gap: 0.25rem;
            }

            nav a {
                border-radius: 0.5rem;
                color: inherit;
                padding: 0.5rem 1rem;
                text-decoration: none;
            }

            nav a:hover,
            nav a[aria-current="page"] {
                background: rgb(255 255 255 / 12%);
            }

            main {
                max-width: 72rem;
                margin: 0 auto;
                padding: 2rem 1rem;
            }

            a {
                color: #115e59;
            }

            h1,
            h2,
            p,
            dl,
            dd {
                margin-top: 0;
            }

            h1 {
                margin-bottom: 0;
                font-size: clamp(1.875rem, 4vw, 2.25rem);
                line-height: 1.2;
            }

            h2 {
                margin-bottom: 0;
                font-size: 1.5rem;
                line-height: 1.35;
            }

            p {
                margin-bottom: 0;
            }

            .flex {
                display: flex;
            }

            .flex-col {
                flex-direction: column;
            }

            .grid {
                display: grid;
            }

            .grid-cols-1 {
                grid-template-columns: minmax(0, 1fr);
            }

            .items-center {
                align-items: center;
            }

            .justify-between {
                justify-content: space-between;
            }

            .gap-3 {
                gap: 0.75rem;
            }

            .gap-4 {
                gap: 1rem;
            }

            .gap-5 {
                gap: 1.25rem;
            }

            .gap-8 {
                gap: 2rem;
            }

            .mx-auto {
                margin-inline: auto;
            }

            .max-w-6xl {
                max-width: 72rem;
            }

            .w-full {
                width: 100%;
            }

            .overflow-x-auto {
                overflow-x: auto;
            }

            .whitespace-nowrap {
                white-space: nowrap;
            }

            .rounded-xl {
                border-radius: 0.75rem;
            }

            .rounded-lg {
                border-radius: 0.5rem;
            }

            .border {
                border: 1px solid #e7e5e4;
            }

            .border-b {
                border-bottom: 1px solid #e7e5e4;
            }

            .bg-white {
                background: #fff;
            }

            .bg-stone-50 {
                background: #fafaf9;
            }

            .text-white {
                color: #fff;
            }

            .text-left {
                text-align: left;
            }

            .text-right {
                text-align: right;
            }

            .font-semibold {
                font-weight: 600;
            }

            .text-sm {
                font-size: 0.875rem;
            }

            .text-lg {
                font-size: 1.125rem;
            }

            .text-xl {
                font-size: 1.25rem;
            }

            .text-2xl {
                font-size: 1.5rem;
            }

            .text-3xl {
                font-size: 1.875rem;
            }

            .tracking-tight {
                letter-spacing: -0.025em;
            }

            .text-stone-600 {
                color: #57534e;
            }

            .text-stone-700 {
                color: #44403c;
            }

            .text-teal-800 {
                color: #115e59;
            }

            .tabular-nums {
                font-variant-numeric: tabular-nums;
            }

            .px-4 {
                padding-right: 1rem;
                padding-left: 1rem;
            }

            .px-5 {
                padding-right: 1.25rem;
                padding-left: 1.25rem;
            }

            .py-2 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            .py-3 {
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
            }

            .py-4 {
                padding-top: 1rem;
                padding-bottom: 1rem;
            }

            .py-8 {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .py-10 {
                padding-top: 2.5rem;
                padding-bottom: 2.5rem;
            }

            .p-5 {
                padding: 1.25rem;
            }

            .mt-1 {
                margin-top: 0.25rem;
            }

            .mt-2 {
                margin-top: 0.5rem;
            }

            .mt-4 {
                margin-top: 1rem;
            }

            .divide-y > :not(:first-child) {
                border-top: 1px solid #e7e5e4;
            }

            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                clip-path: inset(50%);
            }

            table {
                border-collapse: collapse;
            }

            th,
            td {
                padding: 0.75rem 1.25rem;
                text-align: left;
            }

            th {
                font-weight: 600;
            }

            tbody tr:hover {
                background: #fafaf9;
            }

            dl > div {
                min-width: 0;
            }

            dd {
                margin-bottom: 0;
                margin-left: 0;
            }

            time {
                white-space: nowrap;
            }

            nav[aria-label="Pagination Navigation"] {
                display: block;
                margin-top: 1.5rem;
            }

            nav[aria-label="Pagination Navigation"] > div:first-child {
                display: none;
            }

            nav[aria-label="Pagination Navigation"] > div:nth-child(2) {
                display: flex;
                width: 100%;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }

            nav[aria-label="Pagination Navigation"] > div:nth-child(2) > div:last-child > span {
                display: inline-flex;
                overflow: hidden;
                border-radius: 0.375rem;
                box-shadow: 0 1px 2px rgb(0 0 0 / 8%);
            }

            nav[aria-label="Pagination Navigation"] a,
            nav[aria-label="Pagination Navigation"] [aria-current="page"] > span,
            nav[aria-label="Pagination Navigation"] [aria-disabled="true"] > span,
            nav[aria-label="Pagination Navigation"] > div:first-child > span {
                display: inline-flex;
                min-width: 2.5rem;
                min-height: 2.5rem;
                align-items: center;
                justify-content: center;
                border: 1px solid #d6d3d1;
                background: #fff;
                color: #44403c;
                padding: 0.45rem 0.75rem;
                text-decoration: none;
            }

            nav[aria-label="Pagination Navigation"] a:hover {
                background: #f5f5f4;
            }

            nav[aria-label="Pagination Navigation"] [aria-current="page"] > span {
                background: #115e59;
                color: #fff;
            }

            nav[aria-label="Pagination Navigation"] [aria-disabled="true"] > span,
            nav[aria-label="Pagination Navigation"] > div:first-child > span {
                color: #a8a29e;
                cursor: not-allowed;
            }

            nav[aria-label="Pagination Navigation"] svg {
                display: block;
                width: 1.25rem;
                height: 1.25rem;
                flex: none;
            }

            nav[aria-label="Pagination Navigation"] p {
                color: #57534e;
                font-size: 0.875rem;
            }

            @media (min-width: 40rem) {
                header > div,
                main {
                    padding-right: 2rem;
                    padding-left: 2rem;
                }

                main {
                    padding-top: 3rem;
                    padding-bottom: 3rem;
                }

                [class~="sm:grid-cols-2"] {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 39.99rem) {
                nav[aria-label="Pagination Navigation"] > div:first-child {
                    display: flex;
                    justify-content: space-between;
                    gap: 1rem;
                }

                nav[aria-label="Pagination Navigation"] > div:nth-child(2) {
                    display: none;
                }
            }

            @media (min-width: 64rem) {
                [class~="lg:grid-cols-3"] {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }

            @media (prefers-color-scheme: dark) {
                body {
                    background: #0c0a09;
                    color: #f5f5f4;
                }

                a {
                    color: #99f6e4;
                }

                .bg-white {
                    background: #1c1917;
                }

                .bg-stone-50 {
                    background: #292524;
                }

                .border,
                .border-b,
                .divide-y > :not(:first-child) {
                    border-color: #44403c;
                }

                .text-stone-600 {
                    color: #a8a29e;
                }

                .text-stone-700 {
                    color: #d6d3d1;
                }

                .text-teal-800 {
                    color: #99f6e4;
                }

                nav[aria-label="Pagination Navigation"] a,
                nav[aria-label="Pagination Navigation"] [aria-disabled="true"] > span,
                nav[aria-label="Pagination Navigation"] > div:first-child > span {
                    border-color: #57534e;
                    background: #1c1917;
                    color: #d6d3d1;
                }

                nav[aria-label="Pagination Navigation"] a:hover {
                    background: #292524;
                }

                tbody tr:hover {
                    background: #292524;
                }
            }
        </style>
    </head>
    <body class="min-h-screen bg-stone-100 font-sans text-stone-900 antialiased dark:bg-stone-950 dark:text-stone-100">
        <header class="bg-teal-950 text-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-8">
                <span class="text-lg font-semibold tracking-tight">Lending Demo</span>

                <nav aria-label="Main navigation">
                    <a href="{{ route('debtors.index') }}"
                        @if (request()->routeIs('debtors.*')) aria-current="page" @endif
                        class="inline-flex rounded-lg px-4 py-2 text-sm font-semibold hover:bg-white/15 aria-[current=page]:bg-white/10">
                        Debtors
                    </a>
                    <a href="{{ route('loans.index') }}"
                        @if (request()->routeIs('loans.*')) aria-current="page" @endif
                        class="inline-flex rounded-lg px-4 py-2 text-sm font-semibold hover:bg-white/15 aria-[current=page]:bg-white/10">
                        Loans
                    </a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 sm:py-12">
            {{ $slot }}
        </main>
    </body>
</html>
