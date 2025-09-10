<aside class="w-64 h-screen text-zinc-500 flex flex-col shadow-xl">
 <div class="p-4">
    <h1 class="text-xl font-bold">SIKAWAN</h1>
  </div>
 
 <nav class="flex-1 p-4 space-y-2">
 <a href="{{ route('dashboard.index') }}"
       class="flex items-center gap-2 p-2 rounded transition hover:text-[#536EEF]">
    <img>
    Dasboard
 </a>


<a href="#"
     class="flex items-center gap-2 p-2 rounded transition hover:text-[#536EEF]">
    <!--<img src="https://via.placeholder.com/20" alt="icon">-->
    Master
  </a>

  <!-- Dropdown menu -->
  <div
    class="absolute left-0 hidden w-40 bg-white rounded shadow-md group-hover:block">
    <a href="{{ route('dashboard.index') }}"
       class="block px-4 py-2 text-sm hover:bg-gray-100">Dashboard</a>
    <a href="#"
       class="block px-4 py-2 text-sm hover:bg-gray-100">Users</a>
    <a href="#"
       class="block px-4 py-2 text-sm hover:bg-gray-100">Settings</a>
  </div>


 <a href="{{ route('dashboard.index') }}"
       class="flex items-center gap-2 p-2 rounded transition hover:text-[#536EEF]">
    <img>
    Kepegawaian
 </a>


 <a href="{{ route('dashboard.index') }}"
       class="flex items-center gap-2 p-2 rounded transition hover:text-[#536EEF]">
    <img>
    Presensi
 </a>
 </nav>

</aside>