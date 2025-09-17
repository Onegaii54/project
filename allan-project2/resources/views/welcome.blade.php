<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue + Laravel</title>
    @vite('resources/js/app.js')
    <style>
        body{
            font-family: Arial, sans-serif;
            padding: 250px;
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
      <h2 class="text-2xl font-bold text-center mb-4">🔐 Login</h2>

      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-left font-medium">Email</label>
          <input
            v-model="email"
            type="email"
            required
            class="w-full border rounded px-3 py-2 mt-1"
          />
        </div>

        <div class="mb-4">
          <label class="block text-left font-medium">Password</label>
          <input
            v-model="password"
            type="password"
            required
            class="w-full border rounded px-3 py-2 mt-1"
          />
        </div>

        <v-btn
            color="primary"
            variant="outlined"
            prepend-icon="mdi-lock">
            Login
        </v-btn>
    </div>
  </div>
    <h1 style="color: red;">🔥 If you see this, Blade is loading!</h1>

    <div id="app"></div>

</body>
</html>
