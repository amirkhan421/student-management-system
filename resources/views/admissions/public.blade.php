<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admissions - Student Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; background: #F0F2FA; } </style>
</head>
<body class="min-h-screen">
    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-800">🎓 Student Management System</h1>
            <div class="flex gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">Login</a>
                    <a href="{{ route('register') }}" class="border border-indigo-500 text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-800">📝 Online Admissions</h2>
            <p class="text-gray-500 mt-2">Session 2026-2027 Now Open! Apply for your child's admission.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Apply for Admission</h3>
            
            <form method="POST" action="{{ route('admissions.apply') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Session *</label>
                        <select name="session" class="w-full rounded-lg border-gray-300" required>
                            <option value="">Select Session</option>
                            <option value="2026-2027">2026-2027</option>
                            <option value="2027-2028">2027-2028</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Class *</label>
                        <select name="class_id" class="w-full rounded-lg border-gray-300" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h4 class="font-bold text-gray-700 mb-3 border-b pb-2">👦 Child Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">First Name *</label><input type="text" name="first_name" class="w-full rounded-lg border-gray-300" required></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Last Name *</label><input type="text" name="last_name" class="w-full rounded-lg border-gray-300" required></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Date of Birth *</label><input type="date" name="dob" class="w-full rounded-lg border-gray-300" required></div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Gender *</label>
                        <select name="gender" class="w-full rounded-lg border-gray-300" required>
                            <option value="">Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Email</label><input type="email" name="email" class="w-full rounded-lg border-gray-300"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label><input type="text" name="phone" class="w-full rounded-lg border-gray-300"></div>
                    <div class="md:col-span-2"><label class="block text-sm font-semibold text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full rounded-lg border-gray-300"></textarea></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Photo</label><input type="file" name="photo" class="w-full rounded-lg border-gray-300" accept="image/*"></div>
                </div>

                <h4 class="font-bold text-gray-700 mb-3 border-b pb-2">👨‍👩‍👧 Parent Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Father Name *</label><input type="text" name="father_name" class="w-full rounded-lg border-gray-300" required></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Father Phone</label><input type="text" name="father_phone" class="w-full rounded-lg border-gray-300"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Mother Name</label><input type="text" name="mother_name" class="w-full rounded-lg border-gray-300"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1">Previous School</label><input type="text" name="previous_school" class="w-full rounded-lg border-gray-300"></div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl text-lg">
                    📝 Submit Application
                </button>
            </form>
        </div>
    </main>
</body>
</html>