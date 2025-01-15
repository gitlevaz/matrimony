@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @include($activeTemplate . 'sections.banner')
    @if ($sections->secs != null)
   {{-- {{ $sections}}  --}}
   <div class="container mx-auto bg-[#e1efee] py-4 px-2">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Box 1 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">100% ක්ම 
            ඔබගේ පෞගලිකත්වය සුරක්ෂිතයි.</h3>
        </div>
      </div>
  
      <!-- Box 2 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">100% ක්ම නොමිලයේම <span class="font-medium text-[#000000ce]">දැන්වීම පලකරගත හැකිවීම.</span></h3>
          <p class="text-[10px] text-[#000000ce] italic">*Free ads are available exclusively for residents currently residing in Sri Lanka</p>
        </div>
      </div>
  
      <!-- Box 3 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">මංගල යෝජනා <span class="font-medium text-[#000000ce]">සෙවීමට ගතවන කාලය 95% න්ම අඩුවීම.</span></h3>
        </div>
      </div>
  
      <!-- Box 4 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">මුද්දර කවර, මුද්දර, සහ තැපැල් <span class="font-medium text-[#000000ce]">ගාස්තු නොමැත.</span></h3>
        </div>
      </div>
  
      <!-- Box 5 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">පිළිතුරු ලැබෙන තෙක් <span class="font-medium text-[#000000ce]">මග බලා සිටිය යුතු නැත.</span></h3>
        </div>
      </div>
  
      <!-- Box 6 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">සිංහල සහ ඉංග්‍රීසි <span class="font-medium text-[#000000ce]">භාෂා දෙකෙන්ම දැන්වීම් පලකිරීමේ හැකියාව.</span></h3>
        </div>
      </div>
  
      <!-- Box 7 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">ලෝකයේ ඕනෑම තැනක <span class="font-medium text-[#000000ce]">සිට දැන්වීම් පලකිරීමේ සහ පිළිතුරු යොමු කිරීමේ හැකියාව.</span></h3>
        </div>
      </div>
  
      <!-- Box 8 -->
      <div class="bg-pink-100 p-4 rounded-lg shadow-lg flex items-start gap-4">
        <div class="icon icon--base icon--eclipse icon--md">
          <i class="fas fa-shield-alt text-[#000000ce] text-2xl"></i>
        </div>
        <div class="flex flex-col gap-2">
          <h3 class="font-bold text-[#003d35] text-[14px]">මංගල දැන්වීම් කිහිපයක් <span class="font-medium text-[#000000ce]">එකවර පලකිරීමේ හැකියාව.</span></h3>
        </div>
      </div>
    </div>
    
    <p class="text-center text-[10px] text-[#000000ce] italic mt-4">*Free ads are available exclusively for residents currently residing in Sri Lanka</p>
  </div>
  
  
  <!-- Optional: Tailwind CSS for styling -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

  @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
        @endforeach
    @endif
@endsection
