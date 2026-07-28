 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ $salary->month }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-200" id="payslip">
        <div class="flex justify-between items-center border-b pb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">Salary Payslip</h1>
                <p class="text-sm text-gray-500">Statement For Month: <strong class="text-gray-700">{{ $salary->month }}</strong></p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-black text-indigo-600">👑 COMPANY NAME</h2>
                <p class="text-xs text-gray-400">Sylhet, Bangladesh</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 my-6 text-sm text-gray-600">
            <div class="flex items-center space-x-4">
                <div class="shrink-0">
                    @if($salary->user && $salary->user->profile_image)
                        <img class="h-14 w-14 rounded-full object-cover border border-gray-300 shadow-sm" src="{{ asset('storage/' . $salary->user->profile_image) }}" alt="{{ $salary->user->name }}">
                    @else
                        <div class="h-14 w-14 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-lg shadow-sm">
                            {{ $salary->user ? strtoupper(substr($salary->user->name, 0, 1)) : '?' }}
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-base font-semibold text-gray-800">{{ $salary->user->name }}</p>
                    <p class="text-gray-500">{{ $salary->user->email }}</p>
                </div>
            </div>
            <div class="text-right flex flex-col justify-center">
                <p><strong>Receipt ID:</strong> #PAY-{{ $salary->id }}</p>
                <p><strong>Payment Date:</strong> {{ $salary->created_at->format('d M, Y') }}</p>
            </div>
        </div>

        <table class="min-w-full divide-y divide-gray-200 border text-sm text-left my-6">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-gray-600 font-semibold">Description</th>
                    <th class="px-4 py-2 text-right text-gray-600 font-semibold">Amount (৳)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-700">
                <tr>
                    <td class="px-4 py-3">Basic Salary</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format($salary->basic_salary) }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 text-emerald-600">Allowance / Bonus (+)</td>
                    <td class="px-4 py-3 text-right text-emerald-600">৳{{ number_format($salary->allowance) }}</td>
                </tr>
                <tr class="bg-gray-50 font-bold text-gray-900 border-t-2">
                    <td class="px-4 py-3 text-base">Net Paid Salary</td>
                    <td class="px-4 py-3 text-right text-base text-indigo-600">৳{{ number_format($salary->net_salary) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="flex justify-between items-center mt-12 border-t pt-6">
            <p class="text-xs text-gray-400">* This is a computer-generated document, no signature required.</p>
            <button onclick="window.print()" class="bg-gray-800 text-white text-xs px-4 py-2 rounded font-medium hover:bg-gray-950 no-print">🖨️ Print Payslip</button>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
        }
    </style>
</body>
</html>