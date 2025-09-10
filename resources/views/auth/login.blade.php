@extends('layouts.auth')

@section('content')
  <h2 class="text-2xl font-bold mb-6 text-center">Login SIKAWAN</h2>

  <!-- Form login -->
  <form method="POST" action="{{ route('login') }}" class="space-y-4">
      @csrf

      <!-- Email -->
      <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" type="email" name="email"
              class="mt-1 block w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500"
              required autofocus>
      </div>

      <!-- Password -->
      <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input id="password" type="password" name="password"
              class="mt-1 block w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500"
              required>
      </div>

      <!-- Remember me -->
      <div class="flex items-center">
          <input type="checkbox" name="remember" id="remember"
              class="h-4 w-4 text-blue-600 border-gray-300 rounded">
          <label for="remember" class="ml-2 block text-sm text-gray-900">
              Remember me
          </label>
      </div>

      <!-- Submit -->
      <button type="submit"
          class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
          Login
      </button>
  </form>
@endsection
