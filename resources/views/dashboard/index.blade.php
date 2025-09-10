@extends('layouts.dashboard')

@section('content')
<div class="absolute top-0 p-4 bg-[#536EEF] rounded-b-4xl shadow-md w-[950px] h-[200px]">
  <!-- Header -->
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#536EEF]">anu</h1>

    <!-- Profil di kanan -->
    <div class="flex items-center space-x-3">
      <!-- Info user -->
      <div class="text-right">
        <p class="text-sm text-white">john.doe@example.com</p>
        <p class="text-xs text-white">SuperAdmin</p>
      </div>
      <!-- Foto profil -->
      <img src="https://via.placeholder.com/40" alt="Profile" class="w-12 h-12 rounded-full shadow">
    </div>
  </div>
</div>

@endsection
