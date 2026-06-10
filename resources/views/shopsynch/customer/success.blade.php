<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Success | ShopSynch</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">
    <div class="max-w-md mx-auto min-h-screen bg-white flex flex-col items-center justify-center p-6 text-center shadow-lg">

        <!-- Success Animation/Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-3">Payment Successful!</h1>

        <p class="text-gray-500 mb-8 leading-relaxed">
            <span class="font-bold text-gray-800">Tayo's Kicks</span> has received your order and delivery details. You will receive an automated receipt via WhatsApp shortly.
        </p>

        <!-- Order Summary Card -->
        <div class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-8 text-left">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wide mb-3">Transaction Receipt</p>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Item:</span>
                    <span class="font-medium text-gray-900">AirForce 1 - Size 42</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Amount Paid:</span>
                    <span class="font-bold text-gray-900">₦47,500</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Ref:</span>
                    <span class="font-mono text-gray-900">SS-{{ strtoupper(substr(md5(uniqid()), 0, 8)) }}</span>
                </div>
            </div>
        </div>

        <!-- Deep Link to Return -->
        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold text-lg rounded-xl px-5 py-4 flex items-center justify-center gap-2 shadow-lg">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg>
            Return to WhatsApp
        </a>

        <!-- Secured Badge -->
        <div class="mt-8 flex items-center justify-center gap-1 text-xs text-gray-400">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            Secured by ShopSynch
        </div>

    </div>
</body>
</html>
