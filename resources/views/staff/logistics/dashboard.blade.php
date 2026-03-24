{{-- resources/views/staff/logistics/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logistics Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Logistics</h1>
        <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
        </form>
    </div>
    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Today's Routes</h2><p class="text-3xl mt-2">12</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Vehicles Available</h2><p class="text-3xl mt-2">4</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Drivers On Duty</h2><p class="text-3xl mt-2">8</p></div>
    </div>
</body>
</html>
