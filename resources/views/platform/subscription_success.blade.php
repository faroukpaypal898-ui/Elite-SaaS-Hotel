<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Successful - Elite SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 flex items-center justify-center min-h-screen">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden text-center p-10 border border-slate-100">
        <div class="w-20 h-20 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
        </div>
        
        <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Welcome Aboard!</h1>
        <p class="text-slate-500 mb-8">Your hotel has been successfully created with the <strong class="text-indigo-600">{{ $planName }}</strong> plan.</p>
        
        <div class="space-y-4">
            <a href="{{ route('dashboard') }}" class="block w-full py-4 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                Go to Your Dashboard
            </a>
            <a href="{{ route('platform.home') }}" class="block w-full py-4 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-slate-100 transition">
                Return to Home
            </a>
        </div>
    </div>

</body>
</html>
