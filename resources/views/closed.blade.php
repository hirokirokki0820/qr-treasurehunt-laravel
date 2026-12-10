{{-- 受付の停止中に、入口のページへ出すお知らせ（ShowClosedNotice）。連絡先は載せない --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>新規受付を停止しました | QR宝探し</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen font-sans text-ink antialiased">
    <header class="border-b-2 border-ink bg-parchment-deep/70">
        <div class="mx-auto flex max-w-5xl items-center px-4 py-3">
            <p class="flex items-center gap-2 text-lg font-black tracking-wide"><x-chest class="h-8 w-8" />QR宝探し</p>
        </div>
    </header>

    <main class="mx-auto max-w-xl px-4 py-12 sm:py-16" data-closed-notice>
        <div class="card text-center">
            <x-chest class="mx-auto h-20 w-20" />
            <h1 class="mt-4 text-2xl font-black leading-tight sm:text-3xl">新規受付を停止しました</h1>
            <p class="mt-4 text-left">QR宝探し（kobapp）は、2026年12月10日に新規の受付を停止しました。これまでご覧いただき、ありがとうございました。</p>
            <p class="mt-3 text-left">今後は「こばっち村」のメンバーが無料で使えるアプリ・ツールとして、作り直していく予定です。</p>
            <a href="{{ $villageUrl }}" class="btn-primary mt-6 text-lg max-sm:w-full">こばっち村へ</a>
        </div>
    </main>
</body>
</html>
